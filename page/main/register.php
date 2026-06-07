<?php
$servername = "localhost"; // Hoặc địa chỉ server
$username = "root"; // Tên tài khoản MySQL
$password = ""; // Mật khẩu MySQL
$dbname = "blog_dbb"; // Tên database 

// Kết nối MySQL
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die(json_encode(["success" => false, "message" => "Lỗi kết nối Database"]));
}

// Nhận dữ liệu từ JavaScript
$username = $_POST["username"];
$password = $_POST["password"];
$hashed_password = md5($password); // Mã hóa mật khẩu

// Kiểm tra username đã tồn tại chưa
$sql_check = "SELECT * FROM customers WHERE username = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("s", $username);
$stmt_check->execute();
$result_check = $stmt_check->get_result();

if ($result_check->num_rows > 0) {
    echo json_encode(["success" => false, "message" => "Username đã tồn tại"]);
    exit();
}

// Lấy ID lớn nhất hiện có, rồi cộng thêm 1
$sql_get_max_id = "SELECT MAX(customer_id) as max_id FROM customers";
$result_max_id = $conn->query($sql_get_max_id);
$row = $result_max_id->fetch_assoc();
$new_id = $row["max_id"] ? $row["max_id"] + 1 : 100;

// Lưu khách hàng mới vào Database
$sql = "INSERT INTO customers (customer_id, username, password) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iss", $new_id, $username, $hashed_password);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "customer_id" => $new_id]);
} else {
    echo json_encode(["success" => false, "message" => "Lỗi khi lưu dữ liệu"]);
}

$conn->close();
?>

