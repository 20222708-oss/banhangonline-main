<?php
$servername = "localhost";
$username = "root"; // Tài khoản mặc định của XAMPP
$password = ""; // Mật khẩu mặc định của XAMPP là rỗng
$dbname = "blog_db";

// Kết nối database
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
?>
