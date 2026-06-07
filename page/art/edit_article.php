<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "blog_dbb"; // Đổi thành tên database của bạn

// Bật hiển thị lỗi
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Lấy ID bài viết từ URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    if (empty($id)) {
        die("Lỗi: ID bài viết không hợp lệ.");
    }

    // Lấy thông tin bài viết từ CSDL
    $stmt = $conn->prepare("SELECT title, author, category_id, content, image FROM articles WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($title, $author, $category_id, $content, $image);
    $stmt->fetch();
    $stmt->close();
}

// Cập nhật bài viết khi nhấn nút
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update"])) {
    echo "<pre>";
    print_r($_POST);
    print_r($_FILES);
    echo "</pre>";
    
    $id = $_POST["id"];
    $title = $_POST["title"];
    $author = $_POST["author"];
    $category_id = $_POST["category_id"];
    $content = $_POST["content"] ?? '';
    $image = $_FILES["image"]["name"] ?? '';

    // Kiểm tra nếu ID bị rỗng
    if (empty($id)) {
        die("Lỗi: ID bài viết không hợp lệ.");
    }

    // Xử lý tệp
    if ($image) {
        $target_dir = "uploads/"; // Đảm bảo đường dẫn đúng
        $target_file = $target_dir . basename($file);

        if (!move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            die("Lỗi tải file lên: " . $_FILES["image"]["error"]);
        }
        $image = $target_file;
    } else {
        $image = $_POST["existing_image"] ?? $image;
    }

    // Cập nhật dữ liệu vào database
    $sql  = $conn->prepare("UPDATE articles SET title=?, author=?, category_id=?, content=?, image=? WHERE id=?");
    $sql->bind_param("ssissi", $title, $author, $category_id, $content, $image, $id);

    if ($sql->execute()) {
        echo "<script>alert('Cập nhật bài viết thành công.'); window.location.href='articles_list.php';</script>";
        exit;
    } else {
        echo "<div class='bg-red-500 text-white p-2 rounded mb-4'>Lỗi cập nhật: " . $sql->error . "</div>";
    }

    $stmt->close();
}

$conn->close();
?>
