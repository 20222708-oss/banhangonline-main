<?php
include 'db.php';

$sql = "SELECT * FROM posts ORDER BY created_at DESC";
$result = $conn->query($sql);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Website Demo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
        }
        .product-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }
        .product-card {
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 15px;
            margin: 10px;
            width: 300px;
            box-shadow: 2px 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            background-color: #f9f9f9;
        }
        .product-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
        }
        .product-title {
            font-size: 18px;
            font-weight: bold;
            margin: 10px 0;
        }
        .product-content {
            font-size: 14px;
            color: #555;
            word-wrap: break-word;
        }
        .product-date {
            font-size: 12px;
            color: gray;
        }
        a {
            text-decoration: none;
            color: white;
            background-color: #007bff;
            padding: 10px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <h2>Danh sách bài viết</h2>
    <a href="admin.php">Thêm bài viết mới</a>
    <hr>
    <div class="product-container">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $imagePath = !empty($row['image']) ? '' . htmlspecialchars($row['image']) : 'demo.png';

                echo "<div class='product-card'>";
                echo "<img class='product-img' src='" . $imagePath . "' alt='Ảnh bài viết'>";
                echo "<div class='product-title'>" . htmlspecialchars($row['title']) . "</div>";
                echo "<div class='product-content'>" . nl2br(htmlspecialchars($row['content'])) . "</div>";
                echo "<div class='product-date'>Ngày đăng: " . htmlspecialchars($row['created_at']) . "</div>";
                echo "</div>";
            }
        } else {
            echo "<p>Chưa có bài viết nào!</p>";
        }
        $conn->close();
        ?>
    </div>
</body>
</html>
