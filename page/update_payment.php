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
    // Lấy dữ liệu từ form
    $payment_id = $_POST["payment_id"];
    $customer_name = $_POST["customer_name"];
    $amount = $_POST["amount"];
    $payment_method = $_POST["payment_method"];
    $status = $_POST["status"];
    $payment_date = $_POST["payment_date"];
    
    // Sử dụng Prepared Statement để bảo mật
    $stmt = $conn->prepare("UPDATE payments SET amount=?, payment_method=?, status=?, payment_date=? WHERE payment_id=?");
    $stmt->bind_param("idsisi",  $amount, $payment_method, $status, $payment_date, $payment_id); // "i" cho integer, "d" cho double, "s" cho string

    if ($stmt->execute()) {
        echo "Cập nhật thành công";
    } else {
        echo "Lỗi: " . $stmt->error;
    }

    $stmt->close(); // Đóng Prepared Statement
}
$conn->close();
?>