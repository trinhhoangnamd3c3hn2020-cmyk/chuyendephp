<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../vendor/autoload.php';
require_once 'models/Product.php';
require_once 'models/User.php';
require_once 'models/Order.php';
require_once 'models/PromoCategory.php';
require_once __DIR__ . '/../config/Mailer.php';

class AdminController {
    private $productModel;
    private $userModel;
    private $orderModel;
    private $promoModel;

    public function __construct() {
        $this->productModel = new Product();
        $this->userModel = new User();
        $this->orderModel = new Order();
        $this->promoModel = new PromoCategory();
    }

    /* ======================
        AUTH ADMIN
    ====================== */

    public function logout() {
        session_destroy();
        header("Location: index.php?page=login");
        exit;
    }

    private function checkAdmin() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header("Location: index.php?page=login");
            exit;
        }
    }

    /* ======================
        DASHBOARD
    ====================== */

    public function dashboard() {
        $this->checkAdmin();

        // Pagination setup
        $itemsPerPage = 10;
        $currentPage = isset($_GET['product_page']) ? (int)$_GET['product_page'] : 1;
        if ($currentPage < 1) $currentPage = 1;

        $products = $this->productModel->getProductsPaginated($currentPage, $itemsPerPage);
        $totalProducts = $this->productModel->countAllProducts();
        $totalPages = ceil($totalProducts / $itemsPerPage);
        
        // Get categories
        $categories = $this->productModel->getAllCategories();
        // Add a special option for uncategorized promo products, which is handled by a value of -1.
        // This makes it appear in the "Add Product" and "Edit Product" modals' category dropdown.
        $categories[] = ['id' => -1, 'name' => 'Sản phẩm khuyến mãi (Không danh mục)'];
        $promoCategories = $this->promoModel->getAll();

        $users    = $this->userModel->getAllUsers();
        $orders   = $this->orderModel->getAllOrders();

        // Compute basic statistics
        $stats = [
            'total_products' => $totalProducts,
            'total_users' => count($users),
            'total_orders' => count($orders),
            'total_revenue' => 0
        ];

        foreach ($orders as $o) {
            if (isset($o['total_amount'])) {
                $stats['total_revenue'] += $o['total_amount'];
            }
        }

        // Prepare 7-day chart data (labels, revenue, order counts)
        $days = 7;
        $labels = [];
        $revenueMap = [];
        $ordersMap = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $day = date('Y-m-d', strtotime("-{$i} days"));
            $labels[] = $day;
            $revenueMap[$day] = 0;
            $ordersMap[$day] = 0;
        }

        foreach ($orders as $o) {
            if (empty($o['created_at'])) continue;
            $d = date('Y-m-d', strtotime($o['created_at']));
            if (isset($revenueMap[$d])) {
                $revenueMap[$d] += (float)($o['total_amount'] ?? 0);
                $ordersMap[$d] += 1;
            }
        }

        $chartData = [
            'labels' => $labels,
            'revenue' => array_values($revenueMap),
            'orders' => array_values($ordersMap)
        ];

        include 'views/admin/dashboard.php';
    }

    /* ======================
        PRODUCTS PAGE
    ====================== */
    
    public function productsPage() {
        $this->checkAdmin();

        // Pagination setup
        $itemsPerPage = 20;
        $currentPage = isset($_GET['product_page']) ? (int)$_GET['product_page'] : 1;
        if ($currentPage < 1) $currentPage = 1;

        $products = $this->productModel->getProductsPaginated($currentPage, $itemsPerPage);
        $totalProducts = $this->productModel->countAllProducts();
        $totalPages = ceil($totalProducts / $itemsPerPage);
        
        $categories = $this->productModel->getAllCategories();
        // Add a special option for uncategorized promo products, which is handled by a value of -1.
        // This makes it appear in the "Add Product" and "Edit Product" modals' category dropdown.
        $categories[] = ['id' => -1, 'name' => 'Sản phẩm khuyến mãi (Không danh mục)'];
        $promoCategories = $this->promoModel->getAll();

        include 'views/admin/products.php';
    }

    /* ======================
        CUSTOMERS PAGE
    ====================== */
    
    public function customersPage() {
        $this->checkAdmin();

        $users = $this->userModel->getAllUsers();

        include 'views/admin/customers.php';
    }

    /* ======================
        ORDERS PAGE
    ====================== */
    
    public function ordersPage() {
        $this->checkAdmin();

        $orders = $this->orderModel->getAllOrders();

        include 'views/admin/orders.php';
    }

    public function updateCategoryPromos() {
        $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['categories'])) {
            $cats = json_decode($_POST['categories'], true);
            require_once __DIR__ . '/../config/database.php';
            $db = new Database();
            $conn = $db->connect();
            if (!$conn) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'DB connection error']);
                return;
            }

            $stmt = $conn->prepare("UPDATE categories SET is_promo = :is_promo, discount_percent = :discount_percent WHERE id = :id");
            $okAll = true;
            foreach ($cats as $id => $data) {
                $is = !empty($data['is_promo']) ? 1 : 0;
                $dp = isset($data['discount_percent']) ? (int)$data['discount_percent'] : 0;
                try {
                    $stmt->execute([':is_promo' => $is, ':discount_percent' => $dp, ':id' => $id]);
                } catch (Exception $e) {
                    $okAll = false;
                }
            }

            header('Content-Type: application/json');
            echo json_encode(['success' => $okAll]);
        }
    }

    public function products() {
        $this->checkAdmin();

        // Pagination setup
        $itemsPerPage = 10;
        $currentPage = isset($_GET['p']) ? (int)$_GET['p'] : 1;
        if ($currentPage < 1) $currentPage = 1;

        $products = $this->productModel->getProductsPaginated($currentPage, $itemsPerPage);
        $totalProducts = $this->productModel->countAllProducts();
        $totalPages = ceil($totalProducts / $itemsPerPage);
        
        // Get categories for the form
        $categories = $this->productModel->getAllCategories();
        $promoCategories = $this->promoModel->getAll();

        include 'views/admin/products.php';
    }

    /* ======================
        PRODUCT CRUD
    ====================== */

    public function addProduct() {
        $this->checkAdmin();
        if ($_POST) {
            // Debug logging (keep for now)
            $tmpDir = __DIR__ . '/../tmp';
            if (!is_dir($tmpDir)) mkdir($tmpDir, 0777, true);
            $logFile = $tmpDir . '/add_product_debug.txt';
            $log = "--- " . date('Y-m-d H:i:s') . " ---\n";
            $log .= "POST: " . print_r($_POST, true) . "\n";
            $log .= "FILES: " . print_r($_FILES, true) . "\n";
            file_put_contents($logFile, $log, FILE_APPEND);

            // Server-side validation
            $required = ['name', 'price', 'stock_quantity'];
            foreach ($required as $r) {
                if (!isset($_POST[$r]) || $_POST[$r] === '') {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => false, 'message' => 'Thiếu trường bắt buộc: ' . $r]);
                    return;
                }
            }
            if (!is_numeric($_POST['price']) || $_POST['price'] < 0) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Giá không hợp lệ']);
                return;
            }

            $image = (isset($_FILES['image']) && $_FILES['image']['error'] === 0) ? $this->uploadImage($_FILES['image']) : null;

            // Determine category_id and is_promo status
            $categoryId = null;
            $isPromo = 0;
            $promoCategoryId = null;

            if (isset($_POST['category_id']) && $_POST['category_id'] !== '') {
                $postedCategoryId = (int)$_POST['category_id'];
                if ($postedCategoryId === -1) {
                    // Special case: "Sản phẩm khuyến mãi (Không danh mục)"
                    $isPromo = 1;
                    $categoryId = null;
                    $promoCategoryId = (isset($_POST['promo_category_id']) && $_POST['promo_category_id'] !== '') ? (int)$_POST['promo_category_id'] : null;
                } else {
                    // Regular category
                    $categoryId = $postedCategoryId;
                    $isPromo = 0;
                    $promoCategoryId = null;
                }
            }

            $data = [
                ':name' => $_POST['name'],
                ':description' => isset($_POST['description']) ? $_POST['description'] : '',
                ':note' => isset($_POST['note']) ? $_POST['note'] : null,
                ':price' => $_POST['price'],
                ':image' => $image,
                ':category_id' => $categoryId,
                ':stock_quantity' => $_POST['stock_quantity'],
                ':is_promo' => $isPromo,
                ':discount_percent' => isset($_POST['discount_percent']) ? (int)$_POST['discount_percent'] : 0,
                ':promo_category_id' => $promoCategoryId
            ];

            header('Content-Type: application/json');
            try {
                $ok = $this->productModel->createProduct($data);
                $logResult = "Result: " . ($ok ? 'OK' : 'FAILED') . "\n\n";
                file_put_contents($logFile, $logResult, FILE_APPEND);
                if ($ok) {
                    echo json_encode(['success' => true, 'message' => 'Thêm sản phẩm thành công']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Thêm sản phẩm thất bại']);
                }
            } catch (Exception $e) {
                file_put_contents($logFile, "Exception: " . $e->getMessage() . "\n\n", FILE_APPEND);
                echo json_encode(['success' => false, 'message' => 'Lỗi server: ' . $e->getMessage()]);
            }
        }
    }

    public function updateProduct() {
        $this->checkAdmin();

        if ($_POST && isset($_POST['id'])) {
            $id = $_POST['id'];
            $currentProduct = $this->productModel->getProductById($id);

            if (!$currentProduct) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Sản phẩm không tồn tại.']);
                return;
            }

            // Determine new category_id, is_promo status, and promo_category_id
            $categoryId = null;
            $isPromo = 0;
            $promoCategoryId = null;

            if (isset($_POST['category_id']) && $_POST['category_id'] !== '') {
                $postedCategoryId = (int)$_POST['category_id'];
                if ($postedCategoryId === -1) {
                    // Special case: "Sản phẩm khuyến mãi (Không danh mục)"
                    $isPromo = 1;
                    $categoryId = null;
                    $promoCategoryId = (isset($_POST['promo_category_id']) && $_POST['promo_category_id'] !== '') ? (int)$_POST['promo_category_id'] : null;
                } else {
                    // Regular category
                    $categoryId = $postedCategoryId;
                    $isPromo = 0;
                    $promoCategoryId = null;
                }
            }

            $data = [
                ':name' => $_POST['name'],
                ':description' => isset($_POST['description']) ? $_POST['description'] : '',
                ':note' => isset($_POST['note']) ? $_POST['note'] : null,
                ':price' => $_POST['price'],
                ':image' => (isset($_FILES['image']) && $_FILES['image']['size'] > 0) ? $this->uploadImage($_FILES['image']) : $_POST['current_image'],
                ':category_id' => $categoryId,
                ':stock_quantity' => $_POST['stock_quantity'],
                ':is_promo' => $isPromo,
                ':discount_percent' => isset($_POST['discount_percent']) ? (int)$_POST['discount_percent'] : 0,
                ':promo_category_id' => $promoCategoryId,
                ':id' => $id
            ];

            header('Content-Type: application/json');
            try {
                $ok = $this->productModel->updateProduct($id, $data);
                echo json_encode(['success' => $ok, 'message' => $ok ? 'Cập nhật thành công' : 'Cập nhật thất bại']);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()]);
            }
        }
    }

    // Return product JSON for admin edit
    public function getProduct() {
        $this->checkAdmin();
        if (isset($_GET['id'])) {
            $product = $this->productModel->getProductById($_GET['id']);
            header('Content-Type: application/json');
            echo json_encode($product);
        }
    }

    public function deleteProduct() {
        $this->checkAdmin();

        if (isset($_POST['id'])) {
            header('Content-Type: application/json');
            $ok = $this->productModel->deleteProduct($_POST['id']);
            echo json_encode(['success' => $ok, 'message' => $ok ? 'Xóa thành công' : 'Xóa thất bại']);
        }
    }

    /* ======================
        USER
    ====================== */

    public function deleteUser() {
        $this->checkAdmin();

        if (isset($_POST['id'])) {
            header('Content-Type: application/json');
            $ok = $this->userModel->deleteUser($_POST['id']);
            echo json_encode(['success' => $ok, 'message' => $ok ? 'Xóa user thành công' : 'Xóa user thất bại']);
        }
    }

    /* ======================
        ORDER
    ====================== */

    public function deleteOrder() {
        $this->checkAdmin();

        if (isset($_POST['id'])) {
            header('Content-Type: application/json');
            $ok = $this->orderModel->deleteOrder($_POST['id']);
            echo json_encode(['success' => $ok, 'message' => $ok ? 'Xóa đơn hàng thành công' : 'Xóa đơn hàng thất bại']);
        }
    }

    public function updateOrderStatus() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Không có quyền']);
            exit;
        }
        
        if (isset($_POST['id']) && isset($_POST['status'])) {
            header('Content-Type: application/json');
            $id = $_POST['id'];
            $status = $_POST['status'];
            
            // Validate status values
            $validStatuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
            if (!in_array($status, $validStatuses)) {
                echo json_encode(['success' => false, 'message' => 'Trạng thái không hợp lệ']);
                exit;
            }
            
            $ok = $this->orderModel->updateStatus($id, $status);
            echo json_encode(['success' => $ok, 'message' => $ok ? 'Cập nhật thành công' : 'Cập nhật thất bại']);
        } else {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Hệ thống yêu cầu ID và trạng thái']);
        }
    }

    /* ======================
        UPLOAD
    ====================== */

    private function uploadImage($file) {
        if ($file['error'] === 0) {
            // Đường dẫn phải trỏ về thư mục assets ở gốc, không phải trong admin.
            // Sử dụng __DIR__ để có đường dẫn tuyệt đối, tránh lỗi.
            $dir = __DIR__ . "/../../assets/images/products/";
            if (!is_dir($dir)) {
                mkdir($dir, 0777, true);
            }

            $fileName = time() . "_" . basename($file['name']);
            move_uploaded_file($file['tmp_name'], $dir . $fileName);

            return $fileName;
        }
        return null;
    }

    /* ======================
        FORGOT PASSWORD
    ====================== */

    public function forgotPassword() {
        $message = '';
        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
            $email = trim($_POST['email']);
            
            require_once __DIR__ . '/../config/database.php';
            $db = new Database();
            $conn = $db->connect();
            
            $stmt = $conn->prepare("SELECT id, name FROM users WHERE email = :email");
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                $token = bin2hex(random_bytes(32));
                
                $update = $conn->prepare("UPDATE users SET reset_token = :token, reset_token_expiry = DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE id = :id");
                $update->execute([
                    ':token' => $token,
                    ':id' => $user['id']
                ]);

                // Tạo link reset
                $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
                $resetLink = "$protocol://$_SERVER[HTTP_HOST]$_SERVER[PHP_SELF]?page=admin&action=resetPassword&token=$token";
                
                $subject = "Yêu cầu đặt lại mật khẩu";
                $body = "Xin chào " . ($user['name'] ?? 'Admin') . ",<br><br>Bạn đã yêu cầu đặt lại mật khẩu. Vui lòng nhấn vào link dưới đây để tiếp tục:<br><br><a href='$resetLink'>$resetLink</a><br><br>Link này có hiệu lực trong 1 giờ.<br>Nếu bạn không yêu cầu, vui lòng bỏ qua email này.";
                
                $this->sendEmail($email, $subject, $body);
                
                $message = "Đã gửi hướng dẫn đặt lại mật khẩu vào email của bạn. Vui lòng kiểm tra (cả mục spam).";
            } else {
                $error = "Email không tồn tại trong hệ thống.";
            }
        }
        include 'views/admin/forgot_password.php';
    }

    public function resetPassword() {
        $token = $_GET['token'] ?? $_POST['token'] ?? '';
        $error = '';
        $message = '';

        require_once __DIR__ . '/../config/database.php';
        $db = new Database();
        $conn = $db->connect();

        // Kiểm tra token
        $stmt = $conn->prepare("SELECT id FROM users WHERE reset_token = :token AND reset_token_expiry > NOW()");
        $stmt->execute([':token' => $token]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            $error = "Link đặt lại mật khẩu không hợp lệ hoặc đã hết hạn.";
        } elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
            $password = $_POST['password'];
            $confirm = $_POST['confirm_password'];

            if ($password !== $confirm) {
                $error = "Mật khẩu xác nhận không khớp.";
            } else {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $update = $conn->prepare("UPDATE users SET password = :password, reset_token = NULL, reset_token_expiry = NULL WHERE id = :id");
                $update->execute([
                    ':password' => $hashed,
                    ':id' => $user['id']
                ]);
                
                // Chuyển hướng về trang login
                header("Location: index.php?page=login&message=password_reset_success");
                exit;
            }
        }

        include 'views/admin/reset_password.php';
    }

    private function sendEmail($to, $subject, $message) {
        Mailer::send($to, 'Admin', $subject, $message);
    }
}
