<?php
// Kết nối cơ sở dữ liệu
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "blog_dbb";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Truy vấn lấy danh sách đơn hàng
$sqlOrders = "SELECT o.order_id, c.name AS customer_name, o.order_date, o.total_amount, o.status
              FROM Orders o
              JOIN Customers c ON o.customer_id = c.customer_id";
$resultOrders = $conn->query($sqlOrders);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Danh sách Đơn hàng</title>
    <style>
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .details-table {
            margin-left: 40px;
            margin-top: 10px;
            width: 90%;
        }

        .no-details {
            text-align: center;
            color: red;
        }
    </style>
</head>

<body>
    <h2 style="text-align: center;">Danh sách Đơn hàng</h2>
    <table>
        <tr>
            <th>Mã Đơn hàng</th>
            <th>Tên Khách hàng</th>
            <th>Ngày Đặt</th>
            <th>Tổng tiền</th>
            <th>Trạng thái</th>
        </tr>
        <?php
        if ($resultOrders->num_rows > 0) {
            while ($order = $resultOrders->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($order['order_id']) . "</td>";
                echo "<td>" . htmlspecialchars($order['customer_name']) . "</td>";
                echo "<td>" . htmlspecialchars($order['order_date']) . "</td>";
                echo "<td>" . number_format($order['total_amount'], 0, ',', '.') . " ₫</td>";
                echo "<td>" . htmlspecialchars($order['status']) . "</td>";
                echo "</tr>";

                // Lấy chi tiết đơn hàng theo order_id
                $order_id = $order['order_id'];
                $sqlDetails = "SELECT p.name AS product_name, p.category, od.quantity, od.price
                               FROM chitietdonhang od
                               JOIN Products p ON od.product_id = p.id
                               WHERE od.order_id = $order_id";
                $resultDetails = $conn->query($sqlDetails);

                if ($resultDetails && $resultDetails->num_rows > 0) {
                    echo "<tr><td colspan='5'>";
                    echo "<table class='details-table'>";
                    echo "<tr>
                            <th>Tên sản phẩm</th>
                            <th>Phân loại</th>
                            <th>Số lượng</th>
                            <th>Giá</th>
                          </tr>";
                    while ($detail = $resultDetails->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($detail['product_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($detail['category']) . "</td>";
                        echo "<td>" . htmlspecialchars($detail['quantity']) . "</td>";
                        echo "<td>" . number_format($detail['price'], 0, ',', '.') . " ₫</td>";
                        echo "</tr>";
                    }
                    echo "</table>";
                    echo "</td></tr>";
                } else {
                    echo "<tr><td colspan='5' class='no-details'>Không có chi tiết đơn hàng</td></tr>";
                }
            }
        } else {
            echo "<tr><td colspan='5' style='text-align: center;'>Không có đơn hàng nào</td></tr>";
        }
        ?>
    </table>
</body>

</html>

<?php
$conn->close();
?>
