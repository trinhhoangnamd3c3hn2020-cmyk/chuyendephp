<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'models/Product.php';
require_once 'models/Order.php';

// Load Composer autoload for PHPMailer
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../config/Mailer.php'; // Load file Mailer mới

class CartController {
    private $productModel;
    private $orderModel;

    public function __construct() {
        $this->productModel = new Product();
        $this->orderModel = new Order();
    }

    public function index() {
        $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
        $cartItems = [];
        $total = 0;

        foreach ($cart as $productId => $quantity) {
            $product = $this->productModel->getProductById($productId);
            if ($product) {
                $product['quantity'] = $quantity;
                // determine applicable discount percent: product-level overrides category-level
                $percent = 0;
                if (!empty($product['discount_percent']) && (int)$product['discount_percent'] > 0 && !empty($product['is_promo'])) {
                    $percent = (int)$product['discount_percent'];
                } elseif (!empty($product['category_is_promo']) && (int)$product['category_discount_percent'] > 0) {
                    $percent = (int)$product['category_discount_percent'];
                }
                if ($percent > 0) {
                    $discountedPrice = $product['price'] - round($product['price'] * $percent / 100);
                } else {
                    $discountedPrice = $product['price'];
                }
                $product['effective_price'] = $discountedPrice;
                $product['applied_discount_percent'] = $percent;
                $product['subtotal'] = $discountedPrice * $quantity;
                $total += $product['subtotal'];
                $cartItems[] = $product;
            }
        }

        include 'views/cart/index.php';
    }

    public function addToCart() {
        if ($_POST && isset($_POST['product_id']) && isset($_POST['quantity'])) {
            $productId = $_POST['product_id'];
            $quantity = (int)$_POST['quantity'];

            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }

            if (isset($_SESSION['cart'][$productId])) {
                $_SESSION['cart'][$productId] += $quantity;
            } else {
                $_SESSION['cart'][$productId] = $quantity;
            }

            // Check for AJAX request
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => true,
                    'message' => 'Đã thêm sản phẩm vào giỏ hàng!',
                    'cart_count' => count($_SESSION['cart'])
                ]);
                exit;
            }

            header('Location: index.php?page=cart');
        }
    }

    public function updateCart() {
        if ($_POST && isset($_POST['quantities'])) {
            foreach ($_POST['quantities'] as $productId => $quantity) {
                if ($quantity <= 0) {
                    unset($_SESSION['cart'][$productId]);
                } else {
                    $_SESSION['cart'][$productId] = (int)$quantity;
                }
            }
        }
        header('Location: index.php?page=cart');
    }

    public function removeFromCart() {
        if (isset($_GET['id'])) {
            $productId = $_GET['id'];
            unset($_SESSION['cart'][$productId]);
        }
        header('Location: index.php?page=cart');
    }

    public function checkout() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            return;
        }

        $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
        if (empty($cart)) {
            header('Location: index.php?page=cart');
            return;
        }

        $cartItems = [];
        $total = 0;

        foreach ($cart as $productId => $quantity) {
            $product = $this->productModel->getProductById($productId);
            if ($product) {
                $product['quantity'] = $quantity;
                // apply promo same as in index()
                $percent = 0;
                if (!empty($product['discount_percent']) && (int)$product['discount_percent'] > 0 && !empty($product['is_promo'])) {
                    $percent = (int)$product['discount_percent'];
                } elseif (!empty($product['category_is_promo']) && (int)$product['category_discount_percent'] > 0) {
                    $percent = (int)$product['category_discount_percent'];
                }
                if ($percent > 0) {
                    $discountedPrice = $product['price'] - round($product['price'] * $percent / 100);
                } else {
                    $discountedPrice = $product['price'];
                }
                $product['effective_price'] = $discountedPrice;
                $product['applied_discount_percent'] = $percent;
                $product['subtotal'] = $discountedPrice * $quantity;
                $total += $product['subtotal'];
                $cartItems[] = $product;
            }
        }

        if ($_POST) {
            // Xử lý đặt hàng
            $orderId = $this->orderModel->createOrder($_SESSION['user_id'], $total, $cartItems);
            if ($orderId) {
                // Gửi email xác nhận
                $emailTo = isset($_POST['email']) ? $_POST['email'] : (isset($_SESSION['user']['email']) ? $_SESSION['user']['email'] : '');
                $fullName = isset($_POST['full_name']) ? $_POST['full_name'] : (isset($_SESSION['user']['full_name']) ? $_SESSION['user']['full_name'] : 'Khách hàng');
                
                if (!empty($emailTo)) {
                    $this->sendConfirmationEmail($emailTo, $fullName, $orderId, $total, $cartItems);
                }

                unset($_SESSION['cart']);
                header('Location: index.php?page=order-success&id=' . $orderId);
                return;
            }
            $error = "Có lỗi xảy ra khi tạo đơn hàng. Vui lòng thử lại.";
        }

        include 'views/cart/checkout.php';
    }

    private function sendConfirmationEmail($to, $name, $orderId, $total, $items) {
        // LOG DEBUG: Ghi lại quá trình gửi mail vào file email_debug.log để kiểm tra
        $logFile = __DIR__ . '/../email_debug.log';
        $logMsg = "\n[" . date('Y-m-d H:i:s') . "] Bắt đầu gửi mail đơn hàng #$orderId tới $to\n";

        // 1. Chuẩn bị nội dung Email (HTML)
        $subject = "Xác nhận đơn hàng #" . $orderId . " - Shop Linh Kiện Điện Thoại";

        // Tạo nội dung HTML cho email
        $message = '
        <html>
        <head>
            <title>Xác nhận đơn hàng</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { width: 100%; max-width: 600px; margin: 0 auto; border: 1px solid #ddd; padding: 20px; }
                .header { background-color: #0d6efd; color: #fff; padding: 10px; text-align: center; }
                table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                th, td { border-bottom: 1px solid #ddd; padding: 10px; text-align: left; }
                th { background-color: #f8f9fa; }
                .total { font-size: 18px; font-weight: bold; color: #0d6efd; text-align: right; margin-top: 20px; }
                .footer { margin-top: 30px; font-size: 12px; color: #777; text-align: center; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h2>Cảm ơn bạn đã đặt hàng!</h2>
                </div>
                <p>Xin chào <strong>' . htmlspecialchars($name) . '</strong>,</p>
                <p>Đơn hàng <strong>#' . $orderId . '</strong> của bạn đã được đặt thành công. Chúng tôi sẽ sớm liên hệ để giao hàng.</p>
                
                <table>
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>SL</th>
                            <th>Giá</th>
                        </tr>
                    </thead>
                    <tbody>';
        
        foreach ($items as $item) {
            $message .= '
                        <tr>
                            <td>' . htmlspecialchars($item['name']) . '</td>
                            <td>' . $item['quantity'] . '</td>
                            <td>' . number_format($item['subtotal']) . ' VNĐ</td>
                        </tr>';
        }

        $message .= '
                    </tbody>
                </table>
                
                <div class="total">Tổng cộng: ' . number_format($total) . ' VNĐ</div>
                
                <div class="footer">
                    <p>Mọi thắc mắc xin vui lòng liên hệ hotline: 1900 xxxx</p>
                </div>
            </div>
        </body>
        </html>';

        // Gọi hàm gửi mail chung.
        // $to: Là email khách hàng (thay đổi theo từng đơn hàng)
        // $name: Tên khách hàng
        Mailer::send($to, $name, $subject, $message);
    }
}
?>
