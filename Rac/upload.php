<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"];
    $content = $_POST["content"];

    // Xử lý upload ảnh
    $target_dir = "";
    $imageFileType = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
    $image_name = uniqid() . "." . $imageFileType; // Đổi tên ảnh tránh trùng
    $target_file = $target_dir . $image_name;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        // Lưu vào database
        $sql = "INSERT INTO posts (title, content, image) VALUES ('$title', '$content', '$image_name')";
        if ($conn->query($sql) === TRUE) {
            header("Location: index.php");
        } else {
            echo "Lỗi: " . $conn->error;
        }
    } else {
        echo "Lỗi upload file!";
    }
}

$conn->close();
?>
