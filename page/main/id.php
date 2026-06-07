<?php
if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];
    $query = "SELECT * FROM products WHERE product_id = '$product_id'";
    $result = mysqli_query($conn, $query);
    $product = mysqli_fetch_assoc($result);
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_id = $_POST['customer_id'];
    $quantity = $_POST['quantity'];
    $total_amount = $product['price'] * $quantity;
    $status = "Chờ xử lý";
    $order_date = date("Y-m-d H:i:s");

    // Lưu vào bảng orders
    $insert_order = "INSERT INTO orders (customer_id, total_amount, status, order_date, quantity, product_id) 
                     VALUES ('$customer_id', '$total_amount', '$status', '$order_date', '$quantity', '$product_id')";
    if (mysqli_query($conn, $insert_order)) {
        $order_id = mysqli_insert_id($conn);

        // Xử lý thanh toán
        $payment_method = $_POST['payment_method'];
        $payment_status = "Chờ xử lý";
        $payment_date = date("Y-m-d H:i:s");
        $customer_name = $_POST['customer_name'];

        // Lưu vào bảng payments
        $insert_payment = "INSERT INTO payments (order_id, customer_name, amount, payment_method, status, payment_date) 
                           VALUES ('$order_id', '$customer_name', '$total_amount', '$payment_method', '$payment_status', '$payment_date')";
        if (mysqli_query($conn, $insert_payment)) {
            echo "Thanh toán thành công!";
        } else {
            echo "Lỗi khi thanh toán: " . mysqli_error($conn);
        }
    } else {
        echo "Lỗi khi đặt hàng: " . mysqli_error($conn);
    }
}
?>