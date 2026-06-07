<?php
session_start();
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password']; 

    // Mã hóa mật khẩu nhập vào bằng MD5
    $hashedPassword = md5($password);

    // Truy vấn lấy user theo username và password MD5
    $stmt = $conn->prepare("SELECT customer_id, avatar FROM customers WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $hashedPassword);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Lưu thông tin vào session
        $_SESSION['customer_id'] = $user['customer_id'];
        $_SESSION['username'] = $username;

        // Kiểm tra avatar có tồn tại không
        $avatarPath = "../" . $user['avatar'];
        if (!empty($user['avatar']) && file_exists("../" . $avatarPath)) {
            $_SESSION['avatar'] = $avatarPath; // Avatar từ database
        } else {
            $_SESSION['avatar'] = "uploads/poster.jpg"; // Avatar mặc định
        }

        echo "success"; // Trả về success để xử lý Ajax
    } else {
        echo "Sai tài khoản hoặc mật khẩu!";
    }

    $stmt->close();
}
$conn->close();
?>
