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

// Kiểm tra xem có dữ liệu POST không
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Lấy dữ liệu từ biểu mẫu
    $title = $_POST['title'];
    $author = $_POST['author'];
    $category_id = $_POST['category_id'];
    $content = $_POST['content'];
    $image = $_FILES['image']["name"]; // Đường dẫn hình ảnh mới

    // Xử lý hình ảnh
    if ($image) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($image);
        
        // Kiểm tra loại tệp
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($imageFileType, $allowed_types)) {
            // Di chuyển tệp vào thư mục uploads
            if (!move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                echo "Lỗi khi tải lên hình ảnh.";
                exit();
            }
        } else {
            echo "Chỉ cho phép các định dạng hình ảnh: JPG, JPEG, PNG, GIF.";
            exit();
        }
    } else {
        echo "Vui lòng chọn hình ảnh.";
        exit();
    }

    // Cập nhật bài viết trong cơ sở dữ liệu
    $stmt = $conn->prepare("INSERT INTO articles (title, author, category_id, content, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiss", $title, $author, $category_id, $content, $target_file);

    // Thực thi câu lệnh
    if ($stmt->execute()) {
        // Nếu thêm thành công, chuyển hướng đến danh sách bài viết với thông báo thành công
        header("Location: articles_list.php?message=Bài viết đã được thêm thành công.");
        exit();
    } else {
        // Nếu có lỗi, hiển thị thông báo lỗi
        echo "<div class='bg-red-500 text-white p-2 rounded mb-4'>Lỗi thêm bài viết: " . $stmt->error . "</div>";
    }

    // Đóng prepared statement
    $stmt->close();
}

// Đóng kết nối
$conn->close();
?>