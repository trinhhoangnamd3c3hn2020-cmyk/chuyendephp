<?php
require_once 'models/User.php';
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../config/Mailer.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    /* ======================
        HIỂN THỊ FORM
    ====================== */

    public function showLogin() {
        include 'views/auth/login.php';
    }

    public function showRegister() {
        include 'views/auth/register.php';
    }

    public function showForgotPassword() {
        include 'views/auth/forgot_password.php';
    }

    /* ======================
        LOGIN
    ====================== */

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

            $login    = trim($_POST['username']); // username OR email
            $password = $_POST['password'];

            if (empty($login) || empty($password)) {
                $error = "Vui lòng nhập đầy đủ thông tin!";
                include 'views/auth/login.php';
                return;
            }

            $user = $this->userModel->login($login, $password);

            if ($user) {
                // Lưu session user
                $_SESSION['user'] = $user;
                // Lưu id riêng để các phần khác (checkout) tham chiếu
                $_SESSION['user_id'] = $user['id'];

                // Lưu role riêng để routing admin kiểm tra
                $_SESSION['role'] = $user['role'];

                // Tương thích với hệ thống admin cũ: đặt khóa 'admin'
                if ($user['role'] === 'admin') {
                    $_SESSION['admin'] = true;
                }

                // Tạo session id mới để tránh session fixation
                session_regenerate_id(true);

                // Phân quyền
                if ($user['role'] === 'admin') {
                    header('Location: index.php?page=admin');
                } else {
                    header('Location: index.php?page=home');
                }
                exit;
            } else {
                $error = "Tên đăng nhập hoặc mật khẩu không đúng!";
                include 'views/auth/login.php';
            }
        }
    }

    /* ======================
        REGISTER
    ====================== */

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->userModel->username   = $_POST['username'];
            $this->userModel->email      = $_POST['email'];
            $this->userModel->password   = $_POST['password'];
            $this->userModel->full_name  = $_POST['full_name'];
            $this->userModel->phone      = $_POST['phone'];
            $this->userModel->address    = $_POST['address'];

            if ($this->userModel->register()) {
                header('Location: index.php?page=login&success=1');
                exit;
            } else {
                $error = "Đăng ký thất bại!";
                include 'views/auth/register.php';
            }
        }
    }

    /* ======================
        FORGOT PASSWORD WITH OTP
    ====================== */

    public function forgotPassword() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email']);
            error_log("DEBUG forgotPassword: Processing for email: $email");
            
            if (empty($email)) {
                $error = "Vui lòng nhập email!";
                include 'views/auth/forgot_password.php';
                return;
            }

            $user = $this->userModel->getUserByEmail($email);
            
            if (!$user) {
                error_log("DEBUG forgotPassword: Email not found: $email");
                $error = "Email không tồn tại trong hệ thống!";
                include 'views/auth/forgot_password.php';
                return;
            }

            // Tạo OTP
            error_log("DEBUG forgotPassword: Generating OTP for: $email");
            $otp = $this->userModel->generateOTP($email);
            
            if ($otp) {
                error_log("DEBUG forgotPassword: OTP generated successfully: $otp");
                
                // Gửi OTP qua email
                $subject = "Mã OTP đặt lại mật khẩu";
                $message = "Xin chào " . htmlspecialchars($user['full_name'] ?? 'bạn') . ",<br><br>";
                $message .= "Bạn đã yêu cầu đặt lại mật khẩu. Mã OTP của bạn là:<br><br>";
                $message .= "<h2 style='color: #007bff; font-weight: bold;'>" . $otp . "</h2><br>";
                $message .= "Mã này có hiệu lực trong 15 phút. Vui lòng không chia sẻ mã này với bất kỳ ai.<br><br>";
                $message .= "Nếu bạn không yêu cầu đặt lại mật khẩu, vui lòng bỏ qua email này.";
                
                error_log("DEBUG forgotPassword: Sending email to: $email");                
                if ($this->sendEmail($email, $user['full_name'] ?? '', $subject, $message)) {
                    // Lưu email vào session để sử dụng ở bước xác thực OTP
                    if (session_status() === PHP_SESSION_NONE) {
                        session_start();
                    }
                    $_SESSION['reset_email'] = $email;
                    error_log("DEBUG forgotPassword: Session reset_email set to: $email");
                    
                    // Chuyển hướng tới trang xác minh OTP
                    error_log("DEBUG forgotPassword: Redirecting to verify-otp page");
                    header('Location: index.php?page=verify-otp');
                    exit;
                } else {
                    // Gửi mail thất bại
                    error_log("DEBUG forgotPassword: Failed to send email to $email");
                    $error = "Không thể gửi email. Vui lòng kiểm tra lại cấu hình email hoặc liên hệ quản trị viên.";
                    include 'views/auth/forgot_password.php';
                }
            } else {
                error_log("DEBUG forgotPassword: Failed to generate OTP");
                $error = "Có lỗi xảy ra, vui lòng thử lại.";
                include 'views/auth/forgot_password.php';
            }
        }
    }

    /* ======================
        VERIFY OTP
    ====================== */

    public function showVerifyOTP() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['reset_email'])) {
            header('Location: index.php?page=forgot-password');
            exit;
        }

        include 'views/auth/verify_otp.php';
    }

    public function verifyOTP() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['reset_email'])) {
            header('Location: index.php?page=forgot-password');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_SESSION['reset_email'];
            $otp = trim($_POST['otp']);
            
            if (empty($otp)) {
                $error = "Vui lòng nhập mã OTP!";
                include 'views/auth/verify_otp.php';
                return;
            }

            if ($this->userModel->verifyOTP($email, $otp)) {
                // OTP hợp lệ, chuyển tới trang đặt lại mật khẩu
                $_SESSION['otp_verified'] = true;
                header('Location: index.php?page=reset-password');
                exit;
            } else {
                $error = "Mã OTP không hợp lệ hoặc đã hết hạn!";
                include 'views/auth/verify_otp.php';
            }
        }
    }

    /* ======================
        RESET PASSWORD (OTP)
    ====================== */

    public function resetPassword() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Kiểm tra đã xác thực OTP chưa
        if (!isset($_SESSION['otp_verified']) || !isset($_SESSION['reset_email'])) {
            header('Location: index.php?page=forgot-password');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_SESSION['reset_email'];
            $password = $_POST['password'];
            $confirmPassword = $_POST['confirm_password'];

            if (empty($password) || empty($confirmPassword)) {
                $error = "Vui lòng nhập đầy đủ mật khẩu!";
                include 'views/auth/reset_password_otp.php';
                return;
            }

            if (strlen($password) < 6) {
                $error = "Mật khẩu phải có ít nhất 6 ký tự!";
                include 'views/auth/reset_password_otp.php';
                return;
            }

            if ($password !== $confirmPassword) {
                $error = "Mật khẩu xác nhận không khớp!";
                include 'views/auth/reset_password_otp.php';
                return;
            }

            $newHash = password_hash($password, PASSWORD_DEFAULT);
            
            if ($this->userModel->resetPasswordByEmail($email, $newHash)) {
                // Xóa session reset
                unset($_SESSION['reset_email']);
                unset($_SESSION['otp_verified']);
                
                header('Location: index.php?page=login&reset=success');
                exit;
            } else {
                $error = "Có lỗi xảy ra khi cập nhật mật khẩu, vui lòng thử lại.";
                include 'views/auth/reset_password_otp.php';
            }
        } else {
            include 'views/auth/reset_password_otp.php';
        }
    }

    /* ======================
        CHANGE PASSWORD
    ====================== */

    public function changePassword() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Bắt buộc đăng nhập mới được đổi mật khẩu
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $message = '';
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $currentPassword = $_POST['current_password'];
            $newPassword = $_POST['new_password'];
            $confirmPassword = $_POST['confirm_password'];
            $userId = $_SESSION['user_id'];

            $user = $this->userModel->getUserById($userId);

            if (!$user || !password_verify($currentPassword, $user['password'])) {
                $error = "Mật khẩu hiện tại không đúng.";
            } elseif (strlen($newPassword) < 6) {
                $error = "Mật khẩu mới phải có ít nhất 6 ký tự.";
            } elseif ($newPassword !== $confirmPassword) {
                $error = "Mật khẩu xác nhận không khớp.";
            } else {
                $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
                if ($this->userModel->updatePassword($userId, $newHash)) {
                    $message = "Đổi mật khẩu thành công!";
                } else {
                    $error = "Có lỗi xảy ra, vui lòng thử lại.";
                }
            }
        }
        include 'views/auth/change_password.php';
    }

    /* ======================
        LOGOUT
    ====================== */

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
        header('Location: index.php?page=home');
        exit;
    }

    private function sendEmail($to, $name, $subject, $message) {
        return Mailer::send($to, $name, $subject, $message);
    }
}
