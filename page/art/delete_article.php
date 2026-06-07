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

// Lấy id từ tham số URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0; // Thay đổi từ article_id thành id

// Kiểm tra xem id có hợp lệ không
if ($id > 0) {
    // Truy vấn để xóa bài viết
    $stmt = $conn->prepare("DELETE FROM articles WHERE id = ?");
    $stmt->bind_param("i", $id); // Sử dụng id

    if ($stmt->execute()) {
        // Chuyển hướng về trang danh sách bài viết với thông báo thành công
        header("Location: articles_list.php?message=Bài viết đã được xóa thành công.");
        exit();
    } else {
        echo "Lỗi khi xóa bài viết: " . $stmt->error; // In ra lỗi cụ thể
    }

    $stmt->close();
} else {
    echo "ID bài viết không hợp lệ."; // Thông báo nếu id không hợp lệ
}

$conn->close();
?>