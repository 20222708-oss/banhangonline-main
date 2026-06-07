<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "blog_dbb";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;

$sql = "SELECT name, category, price, image FROM products WHERE category_id = $category_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo '<div class="bg-white p-4 rounded-md shadow-md">';
        echo '<img src="' . $row["image"] . '" alt="' . $row["name"] . '" class="w-full h-40 object-cover mb-4">';
        echo '<h4 class="text-lg font-bold">' . $row["name"] . '</h4>';
        echo '<p>' . $row["category"] . '</p>';
        echo '<p class="text-green-600 font-bold">' . number_format($row["price"], 0, ',', '.') . ' ₫</p>';
        echo '</div>';
    }
} else {
    echo "Không tìm thấy sản phẩm nào.";
}

$conn->close();
?>
