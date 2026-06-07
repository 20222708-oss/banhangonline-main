<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "blog_dbb"; // Thay đổi tên cơ sở dữ liệu nếu cần

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Kiểm tra xem customer_id có được truyền vào không
if (isset($_GET['customer_id'])) {
    $id = $_GET['customer_id'];

    // Sử dụng Prepared Statement để bảo mật
    $stmt = $conn->prepare("SELECT * FROM customers WHERE customer_id = ?");
    $stmt->bind_param("i", $id); // "i" cho integer
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo json_encode($row); // Trả về dữ liệu dưới dạng JSON
    } else {
        echo json_encode([]); // Trả về mảng rỗng nếu không có dữ liệu
    }

    $stmt->close(); // Đóng Prepared Statement
} else {
    // Nếu không có customer_id, trả về thông báo lỗi
    echo json_encode(['error' => 'No customer_id provided']);
}

$conn->close(); // Đóng kết nối
?>