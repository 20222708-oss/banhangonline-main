<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "blog_dbb"; // Thay đổi tên cơ sở dữ liệu của bạn

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Lấy order_id từ tham số URL
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

// Truy vấn dữ liệu
if ($order_id > 0) {
    $sql = "SELECT orders.*, customers.name AS customer_name
            FROM orders 
            JOIN customers ON orders.customer_id = customers.customer_id
            WHERE orders.order_id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $order_id);
} else {
    $sql = "SELECT orders.*, customers.name AS customer_name
            FROM orders 
            JOIN customers ON orders.customer_id = customers.customer_id";
    
    $stmt = $conn->prepare($sql);
}

// Thực hiện truy vấn
$stmt->execute();
$result = $stmt->get_result();

$data = array();
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

// Trả về dữ liệu dưới dạng JSON
header('Content-Type: application/json');
echo json_encode($data);

$stmt->close();
$conn->close();
?>