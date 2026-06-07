<?php
// Bật hiển thị lỗi
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'C:/xampp/htdocs/blog/PHPMailer/src/Exception.php';
require 'C:/xampp/htdocs/blog/PHPMailer/src/PHPMailer.php';
require 'C:/xampp/htdocs/blog/PHPMailer/src/SMTP.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"));

if (isset($data->email) && isset($data->message)) {
    $email = $data->email;
    $message = $data->message;

    $mail = new PHPMailer(true);
    try {
        // Cấu hình máy chủ
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Thay đổi thành máy chủ SMTP của bạn
        $mail->SMTPAuth = true;
        $smtpUsername = getenv('SMTP_USERNAME');
        $smtpPassword = getenv('SMTP_PASSWORD');
        if (!$smtpUsername || !$smtpPassword) {
            throw new Exception('Thiếu cấu hình SMTP_USERNAME hoặc SMTP_PASSWORD.');
        }
        $mail->Username = $smtpUsername;
        $mail->Password = $smtpPassword;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Hoặc PHPMailer::ENCRYPTION_SMTPS
        $mail->Port = 587; // Cổng SMTP (587 cho TLS, 465 cho SSL)

        // Người gửi và người nhận
        $mail->setFrom($smtpUsername, 'Admin');
        $mail->addAddress($email); // Thêm địa chỉ email người nhận

        // Nội dung email
        $mail->isHTML(true); // Đặt định dạng email là HTML
        $mail->Subject = 'Thông điệp từ hệ thống quản lý khách hàng';
        $mail->Body    = nl2br(htmlspecialchars($message)); // Chuyển đổi dòng mới thành <br> và bảo vệ HTML

        // Gửi email
        $mail->send();
        echo json_encode(['message' => 'Email đã được gửi thành công!']);
    } catch (Exception $e) {
        // Hiển thị thông báo lỗi chi tiết
        echo json_encode(['message' => 'Lỗi khi gửi email: ' . $mail->ErrorInfo]);
    }
} else {
    echo json_encode(['message' => 'Thiếu thông tin email hoặc tin nhắn.']);
}
?>
