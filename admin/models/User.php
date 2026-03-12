<?php
require_once __DIR__ . '/../config/database.php';

class User {
    private $conn;
    private $table = 'users';

    // 🔹 KHAI BÁO THUỘC TÍNH (FIX GẠCH ĐỎ)
    public $username;
    public $email;
    public $password;
    public $full_name;
    public $phone;
    public $address;
    public $role;

    public function __construct() {
        $this->conn = (new Database())->connect();
    }

    /* =========================
        LOGIN (ADMIN + USER)
    ========================= */
    public function login($login, $password) {
        $sql = "SELECT * FROM {$this->table}
                WHERE username = :login OR email = :login";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':login', $login);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    /* =========================
        REGISTER USER
    ========================= */
    public function register() {
        // Kiểm tra tồn tại username hoặc email trước khi insert
        $checkSql = "SELECT id FROM {$this->table} WHERE username = :username OR email = :email LIMIT 1";
        $checkStmt = $this->conn->prepare($checkSql);
        $checkStmt->execute([
            ':username' => $this->username,
            ':email'    => $this->email
        ]);

        if ($checkStmt->fetch()) {
            // Đã tồn tại username hoặc email
            return false;
        }

        $sql = "INSERT INTO {$this->table}
                (username, email, password, full_name, phone, address, role)
                VALUES (:username, :email, :password, :full_name, :phone, :address, 'user')";

        $stmt = $this->conn->prepare($sql);

        try {
            return $stmt->execute([
                ':username'  => $this->username,
                ':email'     => $this->email,
                ':password'  => password_hash($this->password, PASSWORD_DEFAULT),
                ':full_name' => $this->full_name,
                ':phone'     => $this->phone,
                ':address'   => $this->address
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    /* =========================
        ADMIN: LẤY USER
    ========================= */
    public function getAllUsers() {
        $sql = "SELECT * FROM {$this->table}
                WHERE role = 'user'
                ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* =========================
        ADMIN: XÓA USER
    ========================= */
    public function deleteUser($id) {
        $sql = "DELETE FROM {$this->table}
                WHERE id = :id AND role = 'user'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /* =========================
        CHANGE PASSWORD
    ========================= */
    public function getUserById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updatePassword($id, $newPasswordHash) {
        $sql = "UPDATE {$this->table} SET password = :password WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':password', $newPasswordHash);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /* =========================
        FORGOT PASSWORD
    ========================= */
    public function getUserByEmail($email) {
        $sql = "SELECT * FROM {$this->table} WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createResetToken($userId, $token, $expires) {
        // Tạo bảng reset_tokens nếu chưa tồn tại
        $createTableSql = "CREATE TABLE IF NOT EXISTS reset_tokens (
            id INT PRIMARY KEY AUTO_INCREMENT,
            user_id INT NOT NULL,
            token VARCHAR(255) NOT NULL UNIQUE,
            expires_at DATETIME NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES {$this->table}(id) ON DELETE CASCADE
        )";
        $this->conn->exec($createTableSql);

        // Xóa token cũ của user
        $deleteSql = "DELETE FROM reset_tokens WHERE user_id = :user_id";
        $deleteStmt = $this->conn->prepare($deleteSql);
        $deleteStmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $deleteStmt->execute();

        // Thêm token mới
        // Sử dụng NOW() của MySQL để đảm bảo đồng bộ múi giờ khi kiểm tra
        $sql = "INSERT INTO reset_tokens (user_id, token, expires_at) VALUES (:user_id, :token, DATE_ADD(NOW(), INTERVAL 1 HOUR))";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':token', $token);
        return $stmt->execute();
    }

    public function getUserByResetToken($token) {
        $sql = "SELECT u.* FROM {$this->table} u
                JOIN reset_tokens rt ON u.id = rt.user_id
                WHERE rt.token = :token AND rt.expires_at > NOW()
                LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':token', $token);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updatePasswordByResetToken($token, $newPasswordHash) {
        // Lấy user từ token
        $user = $this->getUserByResetToken($token);
        if (!$user) {
            return false;
        }

        $userId = $user['id'];

        // Update password
        $sql = "UPDATE {$this->table} SET password = :password WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':password', $newPasswordHash);
        $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
        $result = $stmt->execute();

        // Xóa token sau khi sử dụng
        if ($result) {
            $deleteSql = "DELETE FROM reset_tokens WHERE token = :token";
            $deleteStmt = $this->conn->prepare($deleteSql);
            $deleteStmt->bindParam(':token', $token);
            $deleteStmt->execute();
        }

        return $result;
    }

    /* =========================
        OTP PASSWORD RESET
    ========================= */
    public function generateOTP($email) {
        error_log("DEBUG generateOTP: Starting for email: $email");
        
        // Xóa OTP cũ (nếu còn hợp lệ)
        $deleteSql = "DELETE FROM password_resets WHERE email = :email";
        $deleteStmt = $this->conn->prepare($deleteSql);
        $deleteStmt->bindParam(':email', $email);
        $deleteStmt->execute();

        // Tạo OTP ngẫu nhiên 6 chữ số
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        error_log("DEBUG generateOTP: Generated OTP: $otp");
        
        // Lưu OTP với thời hạn 15 phút
        $sql = "INSERT INTO password_resets (email, otp, expires_at, is_used)
                VALUES (:email, :otp, DATE_ADD(NOW(), INTERVAL 15 MINUTE), 0)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':otp', $otp);
        
        if ($stmt->execute()) {
            error_log("DEBUG generateOTP: OTP saved to database");
            return $otp;
        }
        error_log("DEBUG generateOTP: Failed to save OTP to database");
        return false;
    }

    public function verifyOTP($email, $otp) {
        // Kiểm tra OTP hợp lệ, chưa hết hạn, và chưa sử dụng
        $sql = "SELECT id FROM password_resets
                WHERE email = :email 
                AND otp = :otp 
                AND is_used = 0 
                AND expires_at > NOW()
                LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':otp', $otp);
        $stmt->execute();
        
        if ($stmt->fetch()) {
            // Đánh dấu OTP đã sử dụng
            $updateSql = "UPDATE password_resets SET is_used = 1 
                         WHERE email = :email AND otp = :otp";
            $updateStmt = $this->conn->prepare($updateSql);
            $updateStmt->bindParam(':email', $email);
            $updateStmt->bindParam(':otp', $otp);
            $updateStmt->execute();
            
            return true;
        }
        return false;
    }

    public function resetPasswordByEmail($email, $newPasswordHash) {
        // Cập nhật mật khẩu từ email
        $sql = "UPDATE {$this->table} SET password = :password WHERE email = :email";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':password', $newPasswordHash);
        $stmt->bindParam(':email', $email);
        $result = $stmt->execute();

        // Xóa tất cả OTP của email này
        if ($result) {
            $deleteSql = "DELETE FROM password_resets WHERE email = :email";
            $deleteStmt = $this->conn->prepare($deleteSql);
            $deleteStmt->bindParam(':email', $email);
            $deleteStmt->execute();
        }

        return $result;
    }
}
