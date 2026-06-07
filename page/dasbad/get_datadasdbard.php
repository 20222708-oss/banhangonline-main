<?php
// Kết nối database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "blog_dbb";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Lấy doanh thu theo ngày, tháng, năm
$type = $_GET['type'] ?? 'year';
$date_format = ($type == 'day') ? '%Y-%m-%d' : (($type == 'week') ? '%Y-%u' : (($type == 'month') ? '%Y-%m' : '%Y'));
$sql = "SELECT DATE_FORMAT(payment_date, '$date_format') as period, SUM(amount) as revenue 
        FROM payments WHERE status='Hoàn thành' GROUP BY period ORDER BY period";
$result = $conn->query($sql);
$revenue_data = [];
while ($row = $result->fetch_assoc()) {
    $revenue_data[] = $row;
}

// Lấy trạng thái đơn hàng
$sql = "SELECT status, COUNT(*) as total FROM orders GROUP BY status";
$result = $conn->query($sql);
$order_status = [];
while ($row = $result->fetch_assoc()) {
    $order_status[] = $row;
}

$conn->close();
echo json_encode(["revenue" => $revenue_data, "status" => $order_status]);
?>
