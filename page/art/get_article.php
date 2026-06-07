<?php
// Thông tin kết nối cơ sở dữ liệu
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

// Lấy id từ tham số URL


// Kiểm tra xem id có hợp lệ không
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    // Truy vấn để lấy bài viết theo id
    $stmt = $conn->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->bind_param("i", $id); // Ràng buộc tham số
    $stmt->execute(); // Thực thi truy vấn
    $result = $stmt->get_result(); // Lấy kết quả

    if ($result->num_rows > 0) {
        $article = $result->fetch_assoc(); // Trả về thông tin bài viết dưới dạng mảng
        echo json_encode($article); // Trả về dữ liệu dưới dạng JSON
    } else {
        echo json_encode(null); // Không tìm thấy bài viết
    }

    $stmt->close(); // Đóng câu lệnh
} else {
    echo json_encode(null); // ID không hợp lệ
}

$conn->close(); // Đóng kết nối
?>