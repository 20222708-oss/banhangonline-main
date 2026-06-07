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

// Lấy danh sách đơn hàng chưa thanh toán
$sql = "SELECT o.order_id, p.name, o.quantity, p.price, (o.quantity * p.price) AS total_amount FROM orders o JOIN products p ON o.product_id = p.id WHERE o.order_id NOT IN (SELECT order_id FROM payments)";
$orders = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thanh Toán</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
</head>
<body class="bg-gray-100 p-4">
    <div class="container mx-auto">
        <h1 class="text-2xl font-bold mb-4">Thanh Toán</h1>

        <!-- Điều hướng -->
        <div class="mb-4">
            <a href="order_management.php" class="text-blue-500 hover:underline">Đặt Hàng</a> |
            <a href="paymentss.php" class="text-blue-500 hover:underline">Thanh Toán</a> |
            <a href="payment_history.php" class="text-blue-500 hover:underline">Lịch Sử Thanh Toán</a>
        </div>

        <!-- Danh sách Đơn hàng cần thanh toán -->
        <table class="min-w-full bg-white shadow-md rounded mb-4">
            <thead>
                <tr>
                    <th class="py-2 px-4 border">Mã Đơn</th>
                    <th class="py-2 px-4 border">Sản Phẩm</th>
                    <th class="py-2 px-4 border">Số Lượng</th>
                    <th class="py-2 px-4 border">Đơn Giá</th>
                    <th class="py-2 px-4 border">Tổng Tiền</th>
                    <th class="py-2 px-4 border">Hành Động</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $orders->fetch_assoc()) { ?>
                <tr>
                    <td class="py-2 px-4 border"><?php echo $row['order_id']; ?></td>
                    <td class="py-2 px-4 border"><?php echo $row['name']; ?></td>
                    <td class="py-2 px-4 border"><?php echo $row['quantity']; ?></td>
                    <td class="py-2 px-4 border"><?php echo $row['price']; ?> VND</td>
                    <td class="py-2 px-4 border"><?php echo $row['total_amount']; ?> VND</td>
                    <td class="py-2 px-4 border">
                        <form method="POST" action="process_payment.php">
                            <input type="hidden" name="order_id" value="<?php echo $row['order_id']; ?>">
                            <button type="submit" class="bg-green-500 text-white px-2 py-1 rounded">Thanh Toán</button>
                        </form>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
