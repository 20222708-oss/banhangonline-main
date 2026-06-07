<?php
$conn = new mysqli('localhost', 'root', '', 'blog_dbb');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT name, category, price, image FROM products";
$result = $conn->query($sql);
?>

<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
    <?php
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo '<div class="bg-white p-4 rounded-md shadow-md">';
            echo '<img src="' . $row["image"] . '" alt="' . $row["name"] . '" class="w-full h-40 object-cover mb-4">';
            echo '<h4 class="text-lg font-bold">' . $row["name"] . '</h4>';
            echo '<p>' . $row["category"] . '</p>';
            echo '<p class="text-green-600 font-bold">' . number_format($row["price"], 0, ',', '.') . 'đ</p>';
            echo '<div class="flex justify-between items-center mt-4">';
            echo '<button class="bg-white text-green-600 p-2 rounded-md border border-green-600">Xem chi tiết</button>';
            echo '<button class="bg-green-600 text-white p-2 rounded-md"><i class="fas fa-cart-plus"></i> Thêm</button>';
            echo '</div>';
            echo '</div>';
        }
    } else {
        echo "0 results";
    }
    $conn->close();
    ?>
</div>
