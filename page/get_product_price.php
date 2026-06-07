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

// Lấy product_id từ tham số URL
$product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;

// Truy vấn để lấy giá sản phẩm
$sql = "SELECT price FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

$data = array();
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $data['price'] = $row['price'];
} else {
    $data['price'] = 0; // Nếu không tìm thấy sản phẩm
}

// Trả về dữ liệu dưới dạng JSON
header('Content-Type: application/json');
echo json_encode($data);

$stmt->close();
$conn->close();
?>