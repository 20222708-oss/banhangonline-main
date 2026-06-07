<?php
include 'db.php';

$message = ""; // Lưu thông báo

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    // Xử lý tải ảnh
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/"; // Thư mục lưu ảnh
        $imageName = basename($_FILES["image"]["name"]);
        $targetFilePath = $targetDir . $imageName;
        $imageFileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
        $allowTypes = ['jpg', 'png', 'jpeg', 'gif'];

        if (in_array($imageFileType, $allowTypes)) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
                // Thêm vào database
                $stmt = $conn->prepare("INSERT INTO posts (title, content, image) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $title, $content, $targetFilePath);

                if ($stmt->execute()) {
                    $message = "✅ Thêm bài viết thành công! <a href='index.php'>Xem bài viết</a>";
                } else {
                    $message = "❌ Lỗi khi thêm bài viết: " . $conn->error;
                }
                $stmt->close();
            } else {
                $message = "❌ Lỗi khi tải ảnh lên.";
            }
        } else {
            $message = "❌ Chỉ chấp nhận file JPG, JPEG, PNG, GIF.";
        }
    } else {
        $message = "❌ Vui lòng chọn ảnh.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Admin - Thêm bài viết</title>
</head>
<body>
    <h2>Thêm bài viết</h2>
    <?php if ($message) echo "<p style='color:red;'>$message</p>"; ?>
    
    <form method="POST" enctype="multipart/form-data">
        <label>Tiêu đề:</label><br>
        <input type="text" name="title" required><br>

        <label>Nội dung:</label><br>
        <textarea name="content" required></textarea><br>

        <label>Ảnh:</label><br>
        <input type="file" name="image" required><br>
        
        <button type="submit">Thêm bài viết</button>
    </form>
</body>
</html>
