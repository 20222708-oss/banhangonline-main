<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "blog_dbb";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Kiểm tra xem action là "save" hay "proceed_to_payment"
if (isset($_POST['action']) && $_POST['action'] == "save") {
    // 🌟 LƯU THÔNG TIN KHÁCH HÀNG
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $email = $_POST['email'];

    // Kiểm tra nếu khách hàng chưa tồn tại thì thêm mới
    if (isset($_SESSION['customer_id'])) {
        $customer_id = $_SESSION['customer_id'];

        // Cập nhật thông tin khách hàng nếu cần
        $stmt = $conn->prepare("UPDATE customers SET name = ?, phone = ?, address = ?, email = ? WHERE customer_id = ?");
        $stmt->bind_param("ssssi", $name, $phone, $address, $email, $customer_id);
        $stmt->execute();
        $stmt->close();

        echo "Thông tin khách hàng đã được cập nhật! Mã khách hàng: $customer_id";
    } else {
        echo "Lỗi: Không tìm thấy khách hàng!";
    }
    exit;
}

if (isset($_POST['action']) && $_POST['action'] == "proceed_to_payment") {
    // 🌟 LƯU THÔNG TIN ĐƠN HÀNG & THANH TOÁN
    if (!isset($_SESSION['customer_id'])) {
        die("Lỗi: Chưa có thông tin khách hàng.");
    }

    $customer_id = $_SESSION['customer_id'];
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);
    $total_amount = floatval($_POST['total_amount']);
    
    if (empty($_POST['payment_method'])) {
        die("Hãy chọn phương thức thanh toán.");
    }
    $payment_method = $_POST['payment_method'];
    $status = "Chờ xử lý";

    $stmt = $conn->prepare("SELECT id FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 0) {
        die("Lỗi: Sản phẩm không tồn tại!");
    }
    $stmt->close();

    // Lưu đơn hàng
    $stmt = $conn->prepare("INSERT INTO orders (customer_id, product_id, quantity, total_amount, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iiids", $customer_id, $product_id, $quantity, $total_amount, $status);
    $stmt->execute();
    $order_id = $stmt->insert_id;
    $stmt->close();

    // Lưu thông tin thanh toán
    $stmt = $conn->prepare("INSERT INTO payments (order_id, payment_method, status) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $order_id, $payment_method, $status);
    $stmt->execute();
    $stmt->close();

    $conn->close();

    echo "Đơn hàng và thanh toán đã được lưu!";
    exit;
}
