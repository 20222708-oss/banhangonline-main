<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "blog_dbb"; // Thay đổi tên cơ sở dữ liệu nếu cần

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Kiểm tra xem có tham số 'table' không
if (isset($_GET['table'])) {
    $table = $_GET['table'];

    // Khai báo biến cho tiêu đề cột và truy vấn
    $columns = [];
    $sql = "";

    // Xác định bảng và cột tương ứng
    switch ($table) {
        case 'customers':
            $sql = "SELECT * FROM customers";
            $columns = ['customer_id', 'name', 'email', 'phone', 'address', 'status', 'registration_date'];
            break;
        case 'orders':
            $sql = "SELECT * FROM orders";
            $columns = ['order_id', 'customer_id', 'total_amount', 'order_date', 'status'];
            break;
        case 'products':
            $sql = "SELECT * FROM products";
            $columns = ['id', 'name', 'price', 'status', 'category', 'stock',];
            break;
        case 'articles':
            $sql = "SELECT * FROM articles";
            $columns = ['id', 'title', 'author', 'status', 'publish_date', 'content'];
            break;
        // Thêm các bảng khác nếu cần
        default:
            echo "Bảng không hợp lệ.";
            exit;
    }

    // Thực hiện truy vấn
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Thiết lập tiêu đề cho tệp Excel
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="' . $table . '_report.xls"');

        // Xuất tiêu đề cột
        echo implode("\t", $columns) . "\n";

        // Xuất dữ liệu
        while ($row = $result->fetch_assoc()) {
            $data = [];
            foreach ($columns as $column) {
                $data[] = $row[$column];
            }
            echo implode("\t", $data) . "\n";
        }
    } else {
        echo "Không có dữ liệu để xuất.";
    }
} else {
    echo "Không có bảng để xuất.";
}

$conn->close();
?>