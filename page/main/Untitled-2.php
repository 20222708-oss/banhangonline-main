<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "blog_dbb";

// Kết nối database
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Lấy dữ liệu từ form
$customer_id = isset($_POST['customer_id']) ? intval($_POST['customer_id']) : 0;
$product_id = intval($_POST['product_id']);
$quantity = intval($_POST['quantity']);
$total_price = floatval($_POST['total_price']);
$full_name = $_POST['full_name'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$order_date = date("Y-m-d H:i:s");

// Kiểm tra nếu có customer_id mới lưu
if ($customer_id > 0) {
    $stmt = $conn->prepare("INSERT INTO orders (customer_id, product_id, quantity, total_price, full_name, phone, address, order_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiidssss", $customer_id, $product_id, $quantity, $total_price, $full_name, $phone, $address, $order_date);
    
    if ($stmt->execute()) {
        echo "Đặt hàng thành công!";
        header("Location: success.php"); // Chuyển hướng sau khi đặt hàng
    } else {
        echo "Lỗi đặt hàng: " . $stmt->error;
    }
    $stmt->close();
} else {
    echo "Bạn cần đăng nhập để đặt hàng!";
}

$conn->close();
?>
