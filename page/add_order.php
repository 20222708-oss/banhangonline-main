<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "blog_dbb"; // Thay đổi tên cơ sở dữ liệu của bạn

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Connection failed: ' . $conn->connect_error]));
}

// Lấy dữ liệu từ POST
$customer_id = intval($_POST['customer_id']);
$product_id = intval($_POST['product_id']);
$quantity = intval($_POST['quantity']);
$total_amount = floatval($_POST['total_amount']); // Lấy tổng tiền từ biểu mẫu

// Thêm đơn hàng vào cơ sở dữ liệu
$stmt = $conn->prepare("INSERT INTO orders (customer_id, product_id, quantity, total_amount) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iiid", $customer_id, $product_id, $quantity, $total_amount);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>