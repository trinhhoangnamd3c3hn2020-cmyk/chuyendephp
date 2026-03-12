<?php
require_once __DIR__ . '/../config/database.php';

class Order {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function createOrder($userId, $totalAmount, $cartItems) {
        try {
            $this->conn->beginTransaction();

            // 1. Chèn vào bảng orders
            $query = "INSERT INTO orders (user_id, total_amount, status) VALUES (:user_id, :total, 'pending')";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([
                ':user_id' => $userId,
                ':total' => $totalAmount
            ]);
            $orderId = $this->conn->lastInsertId();

            // 2. Chèn vào bảng order_items
            $queryItem = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                          VALUES (:order_id, :product_id, :quantity, :price)";
            $stmtItem = $this->conn->prepare($queryItem);

            foreach ($cartItems as $item) {
                $stmtItem->execute([
                    ':order_id' => $orderId,
                    ':product_id' => $item['id'],
                    ':quantity' => $item['quantity'],
                    ':price' => isset($item['effective_price']) ? $item['effective_price'] : $item['price']
                ]);
                
                // Cập nhật số lượng tồn kho
                $updateStock = "UPDATE products SET stock_quantity = stock_quantity - :qty WHERE id = :id";
                $stStock = $this->conn->prepare($updateStock);
                $stStock->execute([':qty' => $item['quantity'], ':id' => $item['id']]);
                
                // Cập nhật số lượng đã bán
                $updateSold = "UPDATE products SET sold_quantity = sold_quantity + :qty WHERE id = :id";
                $stSold = $this->conn->prepare($updateSold);
                $stSold->execute([':qty' => $item['quantity'], ':id' => $item['id']]);
            }

            $this->conn->commit();
            return $orderId;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    public function getAllOrders() {
        $query = "SELECT o.*, u.full_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC";
        return $this->conn->query($query)->fetchAll();
    }

    public function deleteOrder($id) {
        try {
            $this->conn->beginTransaction();

            // Xóa order_items trước
            $query = "DELETE FROM order_items WHERE order_id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            // Xóa order
            $query = "DELETE FROM orders WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $result = $stmt->execute();

            $this->conn->commit();
            return $result;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    public function updateStatus($id, $status) {
        try {
            $query = "UPDATE orders SET status = :status, updated_at = NOW() WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $result = $stmt->execute([':status' => $status, ':id' => $id]);
            return $result;
        } catch (Exception $e) {
            error_log("Error updating order status: " . $e->getMessage());
            return false;
        }
    }

    public function getOrdersByUserId($userId) {
        $query = "SELECT * FROM orders WHERE user_id = :user_id ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getOrderDetails($orderId) {
        $query = "SELECT oi.*, p.name as product_name, p.image as product_image 
                  FROM order_items oi 
                  JOIN products p ON oi.product_id = p.id 
                  WHERE oi.order_id = :order_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':order_id', $orderId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
