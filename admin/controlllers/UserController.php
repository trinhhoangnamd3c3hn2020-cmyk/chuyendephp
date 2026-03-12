<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'models/User.php';
require_once 'models/Order.php';

class UserController {
    private $userModel;
    private $orderModel;

    public function __construct() {
        $this->userModel = new User();
        $this->orderModel = new Order();
    }

    private function requireLogin() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }
    }

    public function profile() {
        $this->requireLogin();

        $userId = $_SESSION['user_id'];
        $user = $this->userModel->getUserById($userId);
        $orders = $this->orderModel->getOrdersByUserId($userId);

        // For each order, get its details
        if ($orders) {
            foreach ($orders as &$order) { // use reference to modify array directly
                $order['details'] = $this->orderModel->getOrderDetails($order['id']);
            }
        }

        include 'views/user/profile.php';
    }

    public function deleteOrder() {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
            header('Content-Type: application/json');
            
            $orderId = $_POST['id'];
            $userId = $_SESSION['user_id'];
            
            // Verify that the order belongs to the current user
            $order = $this->orderModel->getOrdersByUserId($userId);
            $orderExists = false;
            
            foreach ($order as $o) {
                if ($o['id'] == $orderId) {
                    $orderExists = true;
                    break;
                }
            }
            
            if (!$orderExists) {
                echo json_encode(['success' => false, 'message' => 'Đơn hàng không tồn tại']);
                exit;
            }
            
            $ok = $this->orderModel->deleteOrder($orderId);
            echo json_encode(['success' => $ok, 'message' => $ok ? 'Xóa đơn hàng thành công' : 'Xóa đơn hàng thất bại']);
            exit;
        }
    }
}