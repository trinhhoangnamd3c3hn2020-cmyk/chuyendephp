<?php
// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Autoload controllers
function loadController($page) {
    $controllerFile = 'controlllers/' . ucfirst($page) . 'Controller.php';
    if (file_exists($controllerFile)) {
        require_once $controllerFile;
        return true;
    }
    return false;
}

// Routing
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

try {
switch($page) {
    case 'home':
        loadController('home');
        $controller = new HomeController();
        $controller->index();
        break;
        
    case 'products':
        loadController('product');
        $controller = new ProductController();
        $controller->index();
        break;
        
    case 'promo':
        loadController('product');
        $controller = new ProductController();
        $controller->promo();
        break;
        
    case 'product-detail':
        loadController('product');
        $controller = new ProductController();
        $controller->detail();
        break;
        
    case 'login':
        loadController('auth');
        $controller = new AuthController();
        if ($action == 'login') {
            $controller->login();
        } else {
            $controller->showLogin();
        }
        break;
        
    case 'register':
        loadController('auth');
        $controller = new AuthController();
        if ($action == 'register') {
            $controller->register();
        } else {
            $controller->showRegister();
        }
        break;
        
    case 'change-password':
        loadController('auth');
        $controller = new AuthController();
        $controller->changePassword();
        break;
        
    case 'logout':
        loadController('auth');
        $controller = new AuthController();
        $controller->logout();
        break;
        
    case 'forgot-password':
        loadController('auth');
        $controller = new AuthController();
        if ($action == 'forgot-password') {
            $controller->forgotPassword();
        } else {
            $controller->showForgotPassword();
        }
        break;
        
    case 'verify-otp':
        loadController('auth');
        $controller = new AuthController();
        if ($action == 'verify-otp') {
            $controller->verifyOTP();
        } else {
            $controller->showVerifyOTP();
        }
        break;
        
    case 'reset-password':
        loadController('auth');
        $controller = new AuthController();
        $controller->resetPassword();
        break;
        
    case 'cart':
            loadController('cart');
            $controller = new CartController();
            switch ($action) {
                case 'add':
                    $controller->addToCart();
                    break;
                case 'update':
                    $controller->updateCart();
                    break;
                case 'remove':
                    $controller->removeFromCart();
                    break;
                default:
                    $controller->index();
                    break;
            }
        break;
        
    case 'checkout':
        loadController('cart');
        $controller = new CartController();
        $controller->checkout();
        break;

    case 'profile':
        loadController('user');
        $controller = new UserController();
        
        // Handle actions for user controller
        switch($action) {
            case 'delete-order':
                $controller->deleteOrder();
                break;
            default:
                $controller->profile();
                break;
        }
        break;

    case 'order-success':
        // Simple success page after placing an order
        include 'views/checkout/success.php';
        break;
        
    case 'admin':
        // Khởi session và gọi các action của AdminController
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        // Nếu role chưa được lưu riêng, thử lấy từ session user
        if (!isset($_SESSION['role']) && isset($_SESSION['user']['role'])) {
            $_SESSION['role'] = $_SESSION['user']['role'];
        }

        // Cho phép truy cập chức năng quên mật khẩu không cần đăng nhập
        if ($action === 'forgotPassword' || $action === 'resetPassword') {
            loadController('admin');
            $controller = new AdminController();
            if ($action === 'forgotPassword') $controller->forgotPassword();
            if ($action === 'resetPassword') $controller->resetPassword();
            break;
        }

        // Kiểm tra quyền admin
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header('Location: index.php?page=login');
            break;
        }

        loadController('admin');
        $controller = new AdminController();

        // Các action admin (phù hợp với admin/assets/js/main.js)
        switch ($action) {
            case 'products':
                $controller->productsPage();
                break;
            case 'customers':
                $controller->customersPage();
                break;
            case 'orders':
                $controller->ordersPage();
                break;
            case 'add-product':
                $controller->addProduct();
                break;
            case 'get-product':
                $controller->getProduct();
                break;
            case 'update-product':
                $controller->updateProduct();
                break;
            case 'delete-product':
                $controller->deleteProduct();
                break;
            case 'delete-user':
                $controller->deleteUser();
                break;
            case 'delete-order':
                $controller->deleteOrder();
                break;
            case 'update-order-status':
                $controller->updateOrderStatus();
                break;
            default:
                $controller->dashboard();
                break;
        }
        break;
        
    default:
        loadController('home');
        $controller = new HomeController();
        $controller->index();
        break;
}
} catch (Throwable $e) {
    // Catch fatal errors like calling methods on null (due to DB connection failure)
    if (strpos($e->getMessage(), 'prepare() on null') !== false) {
        die("<div style='color:red; padding:20px; border:1px solid red; margin:20px; font-family:sans-serif;'>
                <h3>Lỗi kết nối cơ sở dữ liệu!</h3>
                <p>Không thể kết nối đến MySQL. Vui lòng kiểm tra XAMPP và đảm bảo module MySQL đang chạy (Start).</p>
                <p>Chi tiết kỹ thuật: " . htmlspecialchars($e->getMessage()) . "</p>
             </div>");
    }
    throw $e;
}
?>
