<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siêu Thị Xanh</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="st.css">

</head>

<body class="bg-gray-100">
    <?php session_start(); ?>
    <header class="bg-green-600 p-4">
        <div class="container mx-auto flex justify-between items-center">
            <div class="text-white text-lg font-bold">
                <i class="fas fa-store"></i> Siêu Thị Xanh
            </div>
            <div class="flex items-center space-x-2">
                <input type="text" placeholder="Tìm kiếm sản phẩm..." class="p-2 rounded-md w-80 h-10">

                <div class="flex gap-2">
                    <button class="bg-white text-green-600 p-2 py-2 rounded-md w-25 ">
                        <i class="fas fa-search"></i> Tìm
                    </button>

                    <button id="cart-button" class="bg-green-600 text-white p-2 rounded-md" onclick="openCart()">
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
                        <button class="open-modal-btn bg-white text-green-600 p-2 py-2 rounded-md" onclick="openRegisterModal()">
                            Đăng ký
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>


    <main class="container mx-auto mt-4">
        <div class="bg-green-500 text-white p-6 rounded-md text-center">
            <h2 class="text-2xl font-bold">Khuyến Mãi Tháng Này</h2>
            <p>Giảm giá đến 30% cho các sản phẩm thực phẩm tươi sống!</p>
            <button class="bg-white text-green-600 p-2 rounded-md mt-4">Xem ngay</button>
        </div>
        <section class="mt-8">
            <h3 class="text-xl font-bold mb-4"><i class="fas fa-list"></i> Danh mục sản phẩm</h3>
            <div class="flex space-x-4 overflow-x-auto">
                <button class="category-btn bg-white p-4 rounded-md shadow-md flex items-center space-x-2" data-id="1">
                    <i class="fas fa-carrot text-green-600"></i>
                    <span>Rau củ quả</span>
                </button>
                <button class="category-btn bg-white p-4 rounded-md shadow-md flex items-center space-x-2" data-id="2">
                    <i class="fas fa-egg text-red-600"></i>
                    <span>Thịt, cá, trứng</span>
                </button>
                <button class="category-btn bg-white p-4 rounded-md shadow-md flex items-center space-x-2" data-id="3">
                    <i class="fas fa-apple-alt text-red-600"></i>
                    <span>Trái cây</span>
                </button>
                <button class="category-btn bg-white p-4 rounded-md shadow-md flex items-center space-x-2" data-id="4">
                    <i class="fas fa-glass-whiskey text-blue-600"></i>
                    <span>Sữa, bánh kẹo</span>
                </button>
                <button class="category-btn bg-white p-4 rounded-md shadow-md flex items-center space-x-2" data-id="2">
                    <i class="fas fa-utensils text-pink-600"></i>
                    <span>Đồ uống</span>
                </button>
                <button class="category-btn bg-white p-4 rounded-md shadow-md flex items-center space-x-2" data-id="6">
                    <i class="fas fa-snowflake text-blue-600"></i>
                    <span>Đồ đông lạnh</span>
                </button>
                <button class="category-btn bg-white p-4 rounded-md shadow-md flex items-center space-x-2" data-id="7">
                    <i class="fas fa-pepper-hot text-red-600"></i>
                    <span>Gia vị</span>
                </button>
            </div>

            <!-- Nơi hiển thị danh sách sản phẩm -->
            <div id="product-list" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 mt-4"></div>

        </section>
        <section class="mt-8">
            <h3 class="text-xl font-bold mb-4"><i class="fas fa-box"></i> Sản phẩm</h3>
            <div class="flex space-x-4 mb-4">
                <button class="bg-white p-2 rounded-md shadow-md">Nổi bật</button>
                <button class="bg-white p-2 rounded-md shadow-md">Khuyến mãi</button>
                <button class="bg-white p-2 rounded-md shadow-md">Mới nhất</button>
                <button class="bg-white p-2 rounded-md shadow-md">Bán chạy</button>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                <?php
                $conn = new mysqli('localhost', 'root', '', 'blog_dbb');
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }
                $sql = "SELECT id, name, category, price, image FROM products";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '<div class="bg-white p-4 rounded-md shadow-md">';
                        echo '<a href="show.php?id=' . $row["id"] . '">';
                        echo '<img src="../' . $row["image"] . '" alt="' . $row["name"] . '" class="w-full h-40 object-cover mb-4">';
                        echo '<h4 class="text-lg font-bold">' . $row["name"] . '</h4>';
                        echo '<p>' . $row["category"] . '</p>';
                        echo '<p class="text-green-600 font-bold">' . number_format($row["price"], 0, ',', '.') . 'đ</p>';
                        echo '</a>';
                        echo '<div class="flex justify-between items-center mt-4">';
                        echo '<button onclick="viewProduct(' . $row["id"] . ')" class="bg-white text-green-600 p-2 rounded-md border border-green-600">Xem chi tiết</button>';
                        echo '<button class="add-to-cart bg-green-600 text-white p-2 rounded-md" 
    data-id="' . $row["id"] . '" 
    data-name="' . $row["name"] . '" 
    data-price="' . $row["price"] . '" 
    data-image="' . $row["image"] . '">
    <i class="fas fa-cart-plus"></i> Thêm
</button>';


                        echo '</div>';
                        echo '</div>';
                    }
                } else {
                    echo "0 results";
                }
                $conn->close();
                ?>
            </div>
        </section>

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

        <!-- Modal Đăng Nhập / Đăng Ký -->
        <div id="loginModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeModal()">&times;</span>

                <div class="modal-container">
                    <!-- Cột bên trái chứa hình ảnh -->
                    <div class="left">
                        <img src="poster.jpg" alt="Hình ảnh đăng nhập">
                    </div>

                    <!-- Cột bên phải chứa form đăng nhập -->
                    <div class="right text-lg">
                        <b>
                            <h1>Đăng Nhập</h1>
                        </b>
                        <form action="login.php" method="POST">
                            <div class="input-group">
                                <label>Email</label>
                                <input type="email" name="email" id="username" placeholder=" Nhập email của bạn" required>
                            </div>
                            <div class="input-group">
                                <label>Mật khẩu</label>
                                <input type="password" name="password" id="password" placeholder=" Nhập mật khẩu" required>
                            </div>
                            <button type="submit" class="btn" onclick="login()">Đăng Nhập</button>
                            <p class="switch">Chưa có tài khoản? <a href="#" onclick="register()" >Đăng ký ngay</a></p>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Đăng Ký -->
        <div id="registerModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeRegisterModal()">&times;</span>

                <div class="modal-container">
                    <div class="left">
                        <img src="poster.jpg" alt="Hình ảnh đăng ký">
                    </div>
                    <div class="right text-lg">
                        <h1><b>Đăng Ký</b></h1>
                        <form id="register-form">
                            <div class="input-group">
                                <label>Username</label>
                                <input type="text" id="register-username" name="username" placeholder="Nhập username" required>
                            </div>
                            <div class="input-group">
                                <label>Mật khẩu</label>
                                <input type="password" id="register-password" name="password" placeholder="Nhập mật khẩu" required>
                            </div>
                            <div class="input-group">
                                <label>Xác nhận mật khẩu</label>
                                <input type="password" id="confirm-password" name="confirmPassword" placeholder="Nhập lại mật khẩu" required>
                            </div>
                            <button  class="btn" onclick="register()">Đăng Ký</button>
                            <p id="register-error" style="color: red; display: none;"></p>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <script src="script.js"></script>
</body>

</html>