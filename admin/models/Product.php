<?php
require_once __DIR__ . '/../config/database.php';

class Product {
    private $conn;
    private $table = 'products';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function getAllProducts($limit = null) {
        $query = "SELECT p.*, p.is_promo, p.discount_percent, p.promo_category_id, c.name as category_name, pc.name as promo_category_name 
                  FROM " . $this->table . " p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  LEFT JOIN promo_categories pc ON p.promo_category_id = pc.id 
                  ORDER BY p.created_at DESC";
        
        if ($limit) {
            $query .= " LIMIT :limit";
        }
        
        $stmt = $this->conn->prepare($query);
        
        if ($limit) {
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getPromotionProducts($limit = 8) {
        $query = "SELECT p.*, p.is_promo, p.discount_percent, p.promo_category_id, c.name as category_name, pc.name as promo_category_name 
                  FROM " . $this->table . " p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  LEFT JOIN promo_categories pc ON p.promo_category_id = pc.id 
                  WHERE p.is_promo = 1 
                  ORDER BY p.created_at DESC 
                  LIMIT :limit";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getProductsPaginated($page = 1, $itemsPerPage = 10) {
        $offset = ($page - 1) * $itemsPerPage;
        
        $query = "SELECT p.*, p.promo_category_id, c.name as category_name, pc.name as promo_category_name 
              FROM " . $this->table . " p 
              LEFT JOIN categories c ON p.category_id = c.id 
              LEFT JOIN promo_categories pc ON p.promo_category_id = pc.id 
              ORDER BY p.created_at DESC 
              LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $itemsPerPage, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    public function countAllProducts() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total'];
    }

    public function getAllCategories() {
        $query = "SELECT * FROM categories ORDER BY name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getProductsByCategory($categoryId, $limit = null) {
        $query = "SELECT p.*, p.promo_category_id, c.name as category_name, pc.name as promo_category_name 
                  FROM " . $this->table . " p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  LEFT JOIN promo_categories pc ON p.promo_category_id = pc.id 
                  WHERE p.category_id = :category_id 
                  ORDER BY p.created_at DESC";
        
        if ($limit) {
            $query .= " LIMIT :limit";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':category_id', $categoryId, PDO::PARAM_INT);
        if ($limit) {
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getProductsShopPaginated($page = 1, $itemsPerPage = 12) {
        $offset = ($page - 1) * $itemsPerPage;
        
        $query = "SELECT p.*, p.promo_category_id, c.name as category_name, pc.name as promo_category_name 
              FROM " . $this->table . " p 
              LEFT JOIN categories c ON p.category_id = c.id 
              LEFT JOIN promo_categories pc ON p.promo_category_id = pc.id 
              ORDER BY p.created_at DESC 
              LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $itemsPerPage, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    public function getProductsByCategoryPaginated($categoryId, $page = 1, $itemsPerPage = 12) {
        $offset = ($page - 1) * $itemsPerPage;
        
        $query = "SELECT p.*, p.promo_category_id, c.name as category_name, pc.name as promo_category_name 
              FROM " . $this->table . " p 
              LEFT JOIN categories c ON p.category_id = c.id 
              LEFT JOIN promo_categories pc ON p.promo_category_id = pc.id 
              WHERE p.category_id = :category_id 
              ORDER BY p.created_at DESC 
              LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':category_id', $categoryId, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $itemsPerPage, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    public function countProductsByCategory($categoryId) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE category_id = :category_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':category_id', $categoryId, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total'];
    }

    public function getProductById($id) {
        // Basic product + category name + promo category name (do NOT assume category promo columns exist)
        $query = "SELECT p.*, p.promo_category_id, c.name as category_name, pc.name as promo_category_name 
                  FROM " . $this->table . " p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  LEFT JOIN promo_categories pc ON p.promo_category_id = pc.id 
                  WHERE p.id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $row = $stmt->fetch();

        // If product found and category exists, attempt to read category promo fields safely
        if ($row && !empty($row['category_id'])) {
            try {
                $check1 = $this->conn->query("SHOW COLUMNS FROM categories LIKE 'is_promo'")->fetch();
                $check2 = $this->conn->query("SHOW COLUMNS FROM categories LIKE 'discount_percent'")->fetch();
                if ($check1 && $check2) {
                    $stmt2 = $this->conn->prepare("SELECT is_promo, discount_percent FROM categories WHERE id = :id LIMIT 1");
                    $stmt2->bindParam(':id', $row['category_id'], PDO::PARAM_INT);
                    $stmt2->execute();
                    $catPromo = $stmt2->fetch();
                    if ($catPromo) {
                        $row['category_is_promo'] = isset($catPromo['is_promo']) ? $catPromo['is_promo'] : 0;
                        $row['category_discount_percent'] = isset($catPromo['discount_percent']) ? $catPromo['discount_percent'] : 0;
                    }
                }
            } catch (Exception $e) {
                // If any error (e.g., columns missing), silently ignore and return base data
            }
        }

        return $row;
    }

    public function getRelatedProducts($category_id, $exclude_id = null, $limit = 4) {
        $query = "SELECT p.*, p.promo_category_id, c.name as category_name, pc.name as promo_category_name 
                  FROM " . $this->table . " p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  LEFT JOIN promo_categories pc ON p.promo_category_id = pc.id 
                  WHERE p.category_id = :category_id";

        if ($exclude_id) {
            $query .= " AND p.id != :exclude_id";
        }

        $query .= " ORDER BY p.created_at DESC LIMIT :limit";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':category_id', $category_id, PDO::PARAM_INT);
        if ($exclude_id) {
            $stmt->bindParam(':exclude_id', $exclude_id, PDO::PARAM_INT);
        }
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function createProduct($data) {
        $query = "INSERT INTO " . $this->table . " 
                  (name, description, note, price, image, category_id, stock_quantity, is_promo, discount_percent, promo_category_id) 
                  VALUES (:name, :description, :note, :price, :image, :category_id, :stock_quantity, :is_promo, :discount_percent, :promo_category_id)";
        
        $stmt = $this->conn->prepare($query);
        return $stmt->execute($data);
    }

    public function updateProduct($id, $data) {
        $query = "UPDATE " . $this->table . " 
                  SET name = :name, description = :description, note = :note, price = :price, 
                      image = :image, category_id = :category_id, stock_quantity = :stock_quantity, 
                      is_promo = :is_promo, discount_percent = :discount_percent, promo_category_id = :promo_category_id 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        // Đảm bảo :id đã được thêm vào $data array
        if (!isset($data[':id'])) {
            $data[':id'] = $id;
        }
        return $stmt->execute($data);
    }

    public function deleteProduct($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function searchProducts($keyword, $page = 1, $limit = 10) {
        $offset = ($page - 1) * $limit;
        $sql = "SELECT p.*, p.promo_category_id, c.name as category_name, pc.name as promo_category_name 
                FROM " . $this->table . " p 
                LEFT JOIN categories c ON p.category_id = c.id 
                LEFT JOIN promo_categories pc ON p.promo_category_id = pc.id 
                WHERE p.name LIKE :keyword OR p.description LIKE :keyword 
                ORDER BY p.created_at DESC
                LIMIT :limit OFFSET :offset";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':keyword', "%$keyword%");
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countSearchProducts($keyword) {
        $sql = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE name LIKE :keyword OR description LIKE :keyword";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':keyword', "%$keyword%");
        $stmt->execute();
        $row = $stmt->fetch();
        return $row['total'];
    }
}
?>
