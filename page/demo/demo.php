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
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý đơn hàng và thanh toán</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
</head>
<body class="bg-gray-100 p-4">
    <div class="container mx-auto">
        <h1 class="text-2xl font-bold mb-4">Quản lý đơn hàng và thanh toán</h1>

        <!-- Điều hướng -->
        <div class="mb-4">
            <a href="order_management.php" class="text-blue-500 hover:underline">Đặt Hàng</a> |
            <a href="payment.php" class="text-blue-500 hover:underline">Thanh Toán</a> |
            <a href="payment_history.php" class="text-blue-500 hover:underline">Lịch Sử Thanh Toán</a>
        </div>

        <!-- Nội dung chính -->
        <div id="content">
            <h2 class="text-xl font-semibold mb-2">Danh sách Thanh toán</h2>
            <table class="table-auto w-full border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="border px-4 py-2">Mã Đơn hàng</th>
                        <th class="border px-4 py-2">Tên Khách hàng</th>
                        <th class="border px-4 py-2">Số tiền</th>
                        <th class="border px-4 py-2">Phương thức Thanh toán</th>
                        <th class="border px-4 py-2">Trạng thái</th>
                        <th class="border px-4 py-2">Ngày Thanh toán</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT p.order_id, c.name AS customer_name, p.amount, p.payment_method, p.status, p.payment_date
                            FROM payments p
                            JOIN orders o ON p.order_id = o.order_id
                            JOIN customers c ON o.customer_id = c.customer_id
                            ORDER BY p.payment_date DESC";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td class='border px-4 py-2'>{$row['order_id']}</td>
                                    <td class='border px-4 py-2'>{$row['customer_name']}</td>
                                    <td class='border px-4 py-2'>{$row['amount']}</td>
                                    <td class='border px-4 py-2'>{$row['payment_method']}</td>
                                    <td class='border px-4 py-2'>{$row['status']}</td>
                                    <td class='border px-4 py-2'>{$row['payment_date']}</td>
                                </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' class='border px-4 py-2 text-center'>Không có thanh toán nào</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
