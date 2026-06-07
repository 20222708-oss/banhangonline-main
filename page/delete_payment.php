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
    $payment_id = $_POST["payment_id"];
    
    $sql = "DELETE FROM payments WHERE payment_id='$payment_id'";
    if ($conn->query($sql) === TRUE) {
        echo "Xóa thành công";
    } else {
        echo "Lỗi: " . $conn->error;
    }
}
$conn->close();
?>