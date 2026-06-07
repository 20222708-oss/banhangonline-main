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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Tạo đơn hàng mới
    $sql = "INSERT INTO orders (customer_id, total_amount, order_date) VALUES (1, 0, NOW())";
    if ($conn->query($sql) === TRUE) {
        $order_id = $conn->insert_id;

        // Thêm chi tiết đơn hàng
        $total_amount = 0;
        foreach ($_POST['quantity'] as $product_id => $quantity) {
            if ($quantity > 0) {
                $sql = "SELECT price FROM products WHERE id = $product_id";
                $result = $conn->query($sql);
                $row = $result->fetch_assoc();
                $price = $row['price'];
                $amount = $price * $quantity;
                $total_amount += $amount;

                $sql = "INSERT INTO chitietdonhang (order_id, product_id, quantity, price) VALUES ($order_id, $product_id, $quantity, $price)";
                $conn->query($sql);
            }
        }

        // Cập nhật tổng tiền vào bảng orders
        $sql = "UPDATE orders SET total_amount = $total_amount WHERE order_id = $order_id";
        $conn->query($sql);

        // Lưu order_id vào session để sử dụng ở trang thanh toán
        $_SESSION['order_id'] = $order_id;

        // Chuyển hướng đến trang thanh toán
        header("Location: paymentss.php");
        exit();
    } else {
        echo "Lỗi khi tạo đơn hàng: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Đặt Hàng</title>
</head>
<body>
    <h2>Đặt Hàng</h2>
    <form method="POST" action="">
        <table border="1">
            <tr>
                <th>Tên Sản Phẩm</th>
                <th>Giá</th>
                <th>Số Lượng</th>
            </tr>
            <?php
            $sql = "SELECT * FROM products";
            $result = $conn->query($sql);
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['name'] . "</td>";
                echo "<td>" . $row['price'] . "</td>";
                echo "<td><input type='number' name='quantity[" . $row['id'] . "]' min='0' value='0' class='border p-1 rounded'></td>";
                echo "</tr>";
            }
            ?>
        </table>
        <br>
        <input type="submit" value="Đặt Đơn">
    </form>
</body>
</html>
