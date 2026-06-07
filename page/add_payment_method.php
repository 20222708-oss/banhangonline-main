<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "blog_dbb";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $payment_method = $_POST["payment_method"];

    // Kiểm tra xem phương thức đã tồn tại chưa
    $stmt = $conn->prepare("SELECT * FROM payments WHERE payment_method = ?");
    $stmt->bind_param("s", $payment_method);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "Phương thức thanh toán đã tồn tại.";
    } else {
        // Thêm phương thức mới vào ENUM
        $sql = "ALTER TABLE payments MODIFY payment_method ENUM('Tiền mặt', 'Chuyển khoản', 'Ví điện tử', '$payment_method') NOT NULL";
        if ($conn->query($sql) === TRUE) {
            echo "Thêm phương thức thanh toán thành công.";
        } else {
            echo "Lỗi: " . $conn->error;
        }
    }

    $stmt->close();
}
$conn->close();
?>