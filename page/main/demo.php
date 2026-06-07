<?php
require 'db.php';

$customer_id = 2; // Chọn customer_id = 2

// Truy vấn lấy avatar từ database
$stmt = $conn->prepare("SELECT avatar FROM customers WHERE customer_id = ?");
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $avatarPath = "../" . $user['avatar'];

    // Kiểm tra xem file có tồn tại không
    if (!empty($user['avatar']) && file_exists($avatarPath)) {
        echo '<img src="' . $avatarPath . '" class="w-10 h-10 rounded-full" alt="Avatar">';
    } else {
        echo '<img src="../uploads/default-avatar.jpg" class="w-10 h-10 rounded-full" alt="Avatar">'; // Ảnh mặc định
    }
} else {
    echo "Không tìm thấy user có customer_id = 2.";
}

$stmt->close();
$conn->close();
?>
