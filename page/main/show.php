<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Page</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="st.css">
    
</head>

<body class="bg-gray-100">
    <?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "blog_dbb";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Kết nối thất bại: " . $conn->connect_error);
    }

    if (isset($_GET['id'])) {
        $productId = $_GET['id'];
        $sql = "SELECT * FROM products WHERE id = $productId";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
        } else {
            echo "Không có sản phẩm nào";
        }
    } else {
        echo "Không tìm thấy ID sản phẩm";
    }

    $conn->close();
    ?>
    <?php session_start(); ?>
    <header class="bg-green-600 p-4">
        <div class="container mx-auto flex justify-between items-center">
            <div class="text-white text-lg font-bold">
                <a href="Home.php"><i class="fas fa-store"></i> Siêu Thị Xanh</a>
            </div>
            <div class="flex items-center space-x-2">
                <input type="text" placeholder="Tìm kiếm sản phẩm..." class="p-2 rounded-md w-80 h-10">

                <div class="flex gap-2">
                    <button class="bg-white text-green-600 p-2 py-2 rounded-md">
                        <i class="fas fa-search"></i> Tìm
                    </button>

                    <button id="cart-button" class="bg-black-600 text-white p-2 rounded-md" onclick="openCart()">
                        <i class="fas fa-shopping-cart"></i> Giỏ Hàng (<span id="cart-count">0</span>)
                    </button>

                    <?php if (isset($_SESSION['customer_id'])): ?>
                        <img src="../<?php echo $_SESSION['avatar']; ?>" class="w-10 h-10 rounded-full" alt="Avatar">
                        <b><button class="bg-white text-green-600 p-2 rounded-md border border-green-600 w-36 h-10"><?php echo $_SESSION['username']; ?></button></b>
                        <a href="logout.php" class="bg-red-500 text-white p-2 rounded-md">Đăng xuất</a>
                    <?php else: ?>
                        <button class="open-modal-btn bg-white text-green-600 p-2 py-2 rounded-md" onclick="openModal()">
                            Đăng nhập
                        </button>
                        <button class="open-modal-btn bg-white text-green-600 p-2 py-2 rounded-md" onclick="openModal()">
                            Đăng ký
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>
    <!--<nav class="bg-white shadow mt-2">
        <div class="container mx-auto px-4 py-2 flex space-x-4">
            <a href="#" class="text-gray-700">Categories</a>
            <a href="#" class="text-gray-700">baby three</a>
            <a href="#" class="text-gray-700">vinamilk</a>
            <a href="#" class="text-gray-700">Tao Fashion</a>
            <a href="#" class="text-gray-700">LazMall</a>
            <a href="#" class="text-gray-700">Vouchers</a>
            <a href="#" class="text-gray-700">Top Up & eCoupon</a>
            <a href="#" class="text-gray-700">LazGlobal</a>
        </div>
    </nav>-->
    <main class="container mx-auto px-4 py-6">
        <div class="flex flex-col lg:flex-row">
            <div class="lg:w-2/3 bg-white p-4 shadow">
                <div class="flex flex-col lg:flex-row">
                    <div class="lg:w-1/2">
                        <img src="../<?php echo $row['image']; ?>" alt="Product image" class="w-full" width="300" height="400">
                    </div>
                    <div class="lg:w-1/2 lg:pl-4">
                        <div class="bg-red-500 text-white p-2 text-center font-bold">Flash SALE</div>
                        <h1 class="text-xl font-bold mt-2"><?php echo $row['name']; ?></h1>
                        <div class="flex items-center mt-2">
                            <div class="text-yellow-500">
                                <?php
                                for ($i = 0; $i < floor($row['rating']); $i++) {
                                    echo '<i class="fas fa-star"></i>';
                                }
                                if ($row['rating'] - floor($row['rating']) > 0) {
                                    echo '<i class="fas fa-star-half-alt"></i>';
                                }
                                ?>
                            </div>
                            <span class="ml-2 text-gray-600">Đánh giá <?php echo $row['reviews']; ?> | <?php echo $row['questions']; ?> Phản hồi</span>
                        </div>
                        <div class="text-gray-600 mt-2">Phân Loại: <?php echo $row['category']; ?> | More Breakfast Cereals & Spreads from <?php echo $row['category']; ?></div>
                        <div class="text-orange-500 text-2xl font-bold mt-2">₫ <?php echo number_format($row['price'], 0, ',', '.'); ?></div>
                        <div class="text-gray-500 line-through">₫ <?php echo number_format($row['old_price'], 0, ',', '.'); ?></div>
                        <div class="text-red-500 font-bold">-<?php echo $row['discount']; ?>%</div>
                        <div class="bg-yellow-200 p-2 mt-2">
                            <span class="text-red-500 font-bold">SALE</span> 3 BƯNG NỒ - LƯU ĐẠI THANH TOÁN TỚI 1.5 TRIỆU
                        </div>
                        <div class="flex items-center mt-4">
                            <button class="bg-gray-100 text-gray-600 px-4 py-2 rounded">-</button>
                            <input type="number" id="quantity_<?= $row['id'] ?>" value="1" class="w-20 text-center border rounded" min="1">
                            <button class="bg-gray-100 text-gray-600 px-4 py-2 rounded">+</button>
                        </div>
                        <div class="flex items-center mt-2 space-x-4">

                            
                            <button type="button" onclick="viewProduct(<?= $row['id'] ?>)"
                                class="bg-orange-500 text-white px-6 py-3 rounded text-lg">
                                Buy Now
                            </button>

                            <button class="bg-gray-300 text-gray-700 px-6 py-3 rounded ml-2 text-lg">Add to Cart</button>
                        </div>

                    </div>
                </div>
            </div>
            <div class="lg:w-1/3 bg-white p-4 shadow mt-4 lg:mt-0 lg:ml-4">
                <div class="text-gray-700 font-bold">Delivery Options</div>
                <div class="mt-2">
                    <div class="flex items-center justify-between">
                        <div>Hồ Chí Minh, Quận 1, Phường Phạm Ngũ Lão</div>
                        <a href="#" class="text-blue-500">CHANGE</a>
                    </div>
                    <div class="mt-2">
                        <div class="flex items-center justify-between">
                            <div>Standard</div>
                            <div>₫ 19,600</div>
                        </div>
                        <div class="text-gray-500">Guaranteed by 19 Mar</div>
                    </div>
                    <div class="mt-2">
                        <div class="flex items-center justify-between">
                            <div>Deliver to collection point</div>
                            <div>₫ 19,600</div>
                        </div>
                        <div class="text-gray-500">Guaranteed by 19 Mar</div>
                    </div>
                    <div class="mt-2">
                        <div class="flex items-center justify-between">
                            <div>Cash on Delivery Available</div>
                        </div>
                    </div>
                </div>
                <div class="text-gray-700 font-bold mt-4">Return & Warranty</div>
                <div class="mt-2">
                    <div>This item is non-returnable</div>
                    <div class="text-gray-500">12 Months Invoice</div>
                </div>
                <div class="mt-4">
                    <img src="https://storage.googleapis.com/a1aa/image/D1nQoc9jzoioDprn9ZIx7h_0gXtQrDccLg0g83Ti7DU.jpg" alt="QR code for Lazada app" class="w-24 h-24" width="100" height="100">
                </div>
            </div>
        </div>

        <!-- Modal Giỏ Hàng -->
        <div id="cart-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center">
            <div class="bg-white w-96 p-4 rounded-lg shadow-lg">
                <h2 class="text-lg font-bold mb-4">Giỏ Hàng</h2>
                <div id="cart-items" class="max-h-60 overflow-auto"></div>
                <p class="font-bold text-right mt-4">Tổng: <span id="cart-total">0</span>đ</p>
                <div class="flex justify-between mt-4">
                    <button id="clear-cart" class="bg-red-500 text-white px-4 py-2 rounded">Xóa Hết</button>
                    <button id="checkout" class="bg-blue-500 text-white px-4 py-2 rounded">Thanh Toán</button>
                    <button id="close-cart" class="bg-gray-500 text-white px-4 py-2 rounded" onclick="closeCart()">Đóng</button>
                </div>
            </div>
        </div>
    </main>

    <script src="ss.js"></script>
    <script src="script.js"></script>
</body>

</html>