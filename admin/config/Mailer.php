<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../../vendor/autoload.php';

class Mailer {
    public static function send($to, $name, $subject, $content) {
        $mail = new PHPMailer(true);
        try {
            // --- START: BẬT LOG CHI TIẾT ĐỂ DEBUG ---
            // Ghi lại toàn bộ giao tiếp với server mail, rất hữu ích để tìm lỗi
            // $mail->SMTPDebug = 2; // 0 = off, 1 = client messages, 2 = client and server messages
            // $mail->Debugoutput = function($str, $level) {
            //     $logFile = __DIR__ . '/../email_debug.log';
            //     file_put_contents($logFile, date('Y-m-d H:i:s') . "\t" . trim($str) . "\n", FILE_APPEND);
            // };
            // --- END: BẬT LOG CHI TIẾT ---

            error_log("DEBUG Mailer: Attempting to send email to: $to");
            
            // --- CẤU HÌNH GMAIL ---
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            
            // Email và Mật khẩu ứng dụng của bạn
            $mail->Username   = 'trinhhoangnamd3.c3hn2020@gmail.com'; 
            $mail->Password   = 'uocyypuxqhyzksed'; 
            
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            $mail->CharSet    = 'UTF-8';

            // Fix lỗi SSL trên Localhost (XAMPP)
            $mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );

            // Thiết lập người gửi
            $mail->setFrom($mail->Username, 'Shop Linh Kiện Điện Thoại');
            
            // Thiết lập người nhận
            $mail->addAddress($to, $name);

            // Nội dung email
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $content;

            $mail->send();
            error_log("DEBUG Mailer: Email sent successfully to: $to");
            return true;
        } catch (Exception $e) {
            $logFile = __DIR__ . '/../email_debug.log';
            error_log("Mailer Error: " . $mail->ErrorInfo); // Ghi lỗi ra error_log của PHP
            file_put_contents($logFile, "[" . date('Y-m-d H:i:s') . "] Mailer Error: " . $mail->ErrorInfo . "\n", FILE_APPEND); // Vẫn ghi ra file log cũ
            return false;
        }
    }
}