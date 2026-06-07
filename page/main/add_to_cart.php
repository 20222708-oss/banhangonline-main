<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_id = $_POST['id'];
    $product_name = $_POST['name'];
    $product_image = $_POST['image'];
    $product_category = $_POST['category'];
    $product_price = $_POST['price'];

    // Kiểm tra xem sản phẩm đã có trong giỏ chưa
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $product_id) {
            $item['quantity'] += 1; // Nếu đã có, tăng số lượng
            $found = true;
            break;
        }
    }

    if (!$found) {
        $_SESSION['cart'][] = [
            'id' => $product_id,
            'name' => $product_name,
            'image' => $product_image,
            'category' => $product_category,
            'price' => $product_price,
            'quantity' => 1
        ];
    }

    echo json_encode(['success' => true, 'cart_count' => count($_SESSION['cart'])]);
}
?>
