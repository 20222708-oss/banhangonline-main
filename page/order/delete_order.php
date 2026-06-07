<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "blog_dbb"; // Thay đổi tên cơ sở dữ liệu của bạn

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Lấy order_id từ tham số URL
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

// Kiểm tra order_id hợp lệ
if ($order_id > 0) {
    // Kiểm tra xem đơn hàng có chi tiết đơn hàng không
    $stmt_check = $conn->prepare("SELECT COUNT(*) FROM chitietdonhang WHERE order_id = ?");
    $stmt_check->bind_param("i", $order_id);
    $stmt_check->execute();
    $stmt_check->bind_result($count);
    $stmt_check->fetch();
    $stmt_check->close();

    if ($count > 0) {
        // Nếu có chi tiết đơn hàng, cần xóa trước
        $stmt_delete_details = $conn->prepare("DELETE FROM chitietdonhang WHERE order_id = ?");
        $stmt_delete_details->bind_param("i", $order_id);
        $stmt_delete_details->execute();
        $stmt_delete_details->close();
    }

    // Tiếp tục xóa đơn hàng
    $stmt = $conn->prepare("DELETE FROM orders WHERE order_id = ?");
    $stmt->bind_param("i", $order_id);

    if ($stmt->execute()) {
        // Chuyển hướng về trang danh sách đơn hàng với thông báo thành công
        header("Location: orders_list.php?message=Đơn hàng đã được xóa thành công.");
        exit();
    } else {
        echo "Lỗi khi xóa đơn hàng: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "ID đơn hàng không hợp lệ.";
}

$conn->close();
?>
