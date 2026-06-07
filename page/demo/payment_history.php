<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "blog_dbb";

// Kết nối cơ sở dữ liệu
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Lấy danh sách lịch sử thanh toán
$sql = "SELECT p.payment_id, o.order_id, pr.name, p.amount, p.payment_method, p.status, p.payment_date FROM payments p JOIN orders o ON p.order_id = o.order_id JOIN products pr ON o.product_id = pr.product_id ORDER BY p.payment_date DESC";
$payments = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Lịch Sử Thanh Toán</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
</head>
<body class="bg-gray-100 p-4">
    <div class="container mx-auto">
        <h1 class="text-2xl font-bold mb-4">Lịch Sử Thanh Toán</h1>

        <!-- Điều hướng -->
        <div class="mb-4">
            <a href="order_management.php" class="text-blue-500 hover:underline">Đặt Hàng</a> |
            <a href="paymentsss.php" class="text-blue-500 hover:underline">Thanh Toán</a> |
            <a href="payment_history.php" class="text-blue-500 hover:underline">Lịch Sử Thanh Toán</a>
        </div>

        <!-- Bảng Lịch sử thanh toán -->
        <table class="min-w-full bg-white shadow-md rounded">
            <thead>
                <tr>
                    <th class="py-2 px-4 border">Mã Thanh Toán</th>
                    <th class="py-2 px-4 border">Mã Đơn</th>
                    <th class="py-2 px-4 border">Sản Phẩm</th>
                    <th class="py-2 px-4 border">Số Tiền</th>
                    <th class="py-2 px-4 border">Phương Thức</th>
                    <th class="py-2 px-4 border">Trạng Thái</th>
                    <th class="py-2 px-4 border">Ngày Thanh Toán</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $payments->fetch_assoc()) { ?>
                <tr>
                    <td class="py-2 px-4 border"><?php echo $row['payment_id']; ?></td>
                    <td class="py-2 px-4 border"><?php echo $row['order_id']; ?></td>
                    <td class="py-2 px-4 border"><?php echo $row['name']; ?></td>
                    <td class="py-2 px-4 border"><?php echo $row['amount']; ?> VND</td>
                    <td class="py-2 px-4 border"><?php echo $row['payment_method']; ?></td>
                    <td class="py-2 px-4 border"><?php echo $row['status']; ?></td>
                    <td class="py-2 px-4 border"><?php echo $row['payment_date']; ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
