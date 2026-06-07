<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "blog_dbb"; // Thay đổi tên cơ sở dữ liệu của bạn

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Lấy dữ liệu từ cơ sở dữ liệu
$sql = "SELECT * FROM articles"; // Thay đổi tên bảng nếu cần
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Lặp qua từng hàng dữ liệu
    while ($row = $result->fetch_assoc()) {
        // Kiểm tra xem trường hình ảnh có tồn tại và không rỗng
        if (isset($row['image']) && !empty($row['image'])) {
            $imagePath = '' . $row['image']; // Đường dẫn đến hình ảnh

            // Kiểm tra xem tệp hình ảnh có tồn tại không
            if (file_exists($imagePath)) {
                echo "<img src='$imagePath' alt='Hình Ảnh Bài Viết' style='width: 100px; height: 100px;'>";
            } else {
                echo "<div class='bg-red-500 text-white p-2 rounded mb-4'>Lỗi: Hình ảnh không tồn tại tại đường dẫn: $imagePath</div>";
            }
        } else {
            echo "<div class='bg-red-500 text-white p-2 rounded mb-4'>Lỗi: Không có hình ảnh cho bài viết này.</div>";
        }
    }
} else {
    echo "<div class='bg-yellow-500 text-black p-2 rounded mb-4'>Không có bài viết nào.</div>";
}

// Đóng kết nối
$conn->close();
?>