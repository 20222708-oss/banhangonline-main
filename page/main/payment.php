<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "blog_dbb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Lấy dữ liệu từ URL (GET) hoặc form (POST)
$productId = isset($_GET['id']) ? intval($_GET['id']) : (isset($_POST['product_id']) ? intval($_POST['product_id']) : 0);
$quantity = isset($_GET['quantity']) ? intval($_GET['quantity']) : (isset($_POST['quantity']) ? intval($_POST['quantity']) : 1);

if ($productId > 0) {
    // Truy vấn sản phẩm
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $productId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $productName = htmlspecialchars($row['name']);
        $price = htmlspecialchars($row['price']);
        $totalPrice = $price * $quantity;
    } else {
        die("Sản phẩm không tồn tại.");
    }
    $stmt->close();
} else {
    die("Không tìm thấy sản phẩm.");
}

$conn->close();
?>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Page</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>

<body class="bg-gray-100">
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

                    <button class="bg-white text-green-600 p-2 py-2 rounded-md">
                        <i class="fas fa-shopping-cart"></i> Giỏ hàng <span class="text-red-500">(0)</span>
                    </button>

                    <?php if (isset($_SESSION['customer_id'])): ?>
                        <img src="../<?php echo $_SESSION['avatar']; ?>" class="w-10 h-10 rounded-full" alt="Avatar">
                        <b><span class="text-white"><?php echo $_SESSION['username']; ?></span></b>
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
    <main class="container mx-auto px-4 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 bg-white p-6 rounded shadow-sm">
                <h2 class="text-xl font-semibold mb-4">Thông Tin đặt hàng</h2>
                <form class="grid grid-cols-1 md:grid-cols-2 gap-4" id="customerForm" action="process_order.php" method="POST">
                    <?php if (isset($_SESSION['customer_id'])): ?>
                        <input type="hidden" name="customer_id" value="<?php echo $_SESSION['customer_id']; ?>">
                    <?php endif; ?>
                    <input type="hidden" name="product_id" value="<?php echo $productId; ?>">
                    <input type="hidden" name="quantity" value="<?php echo $quantity; ?>">
                    <input type="hidden" name="total_price" value="<?php echo $totalPrice; ?>">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nhập tên khách hàng</label>
                        <input type="text" name="name" class="mt-1 block w-full border rounded px-3 py-2" placeholder="First Last" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nhập email</label>
                        <input type="text" name="email" class="mt-1 block w-full border rounded px-3 py-2" placeholder="Please enter your floor/unit number">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Số điện thoại</label>
                        <input type="text" name="phone" class="mt-1 block w-full border rounded px-3 py-2" placeholder="Please enter your phone number" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Địa chỉ</label>
                        <input type="text" name="address" class="mt-1 block w-full border rounded px-3 py-2" placeholder="Please choose your province" required>
                    </div>
                    <!--<div>
                        <label class="block text-sm font-medium text-gray-700">Thời gian</label>
                        <input type="date" name="registation_date" class="mt-1 block w-full border rounded px-3 py-2" placeholder="Please choose your district" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Ward</label>
                        <input type="text" name="ward" class="mt-1 block w-full border rounded px-3 py-2" placeholder="Please choose your ward" required>
                    </div>-->
                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Select a label for effective delivery:</label>
                        <div class="flex space-x-4">
                            <label class="flex items-center space-x-2 border rounded px-4 py-2">
                                <input type="radio" name="label" value="OFFICE" required>
                                <i class="fas fa-building"></i>
                                <span>OFFICE</span>
                            </label>
                            <label class="flex items-center space-x-2 border rounded px-4 py-2">
                                <input type="radio" name="label" value="HOME" required>
                                <i class="fas fa-home"></i>
                                <span>HOME</span>
                            </label>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button onclick="saveCustomer()" class="bg-teal-500 text-white px-6 py-2 rounded">SAVE</button>
                    </div>
                </form>
            </div>
            <form action="process_order.php" id="orderForm" method="POST">
                <div class="bg-white p-6 rounded shadow-sm">
                    <h2 class="text-xl font-semibold mb-4">Select payment method</h2>
                    <form action="update_payment.php" method="POST">
                        <input type="hidden" name="product_id" value="<?php echo $productId; ?>">
                        <input type="hidden" name="quantity" value="<?php echo $quantity; ?>">
                        <input type="submit" value="Thanh toán">
                    </form>

                    <div class="space-y-4">
                        <div class="flex items-center space-x-2">
                            <input type="radio" id="cod" name="payment_method" value="Chuyển khoản" required>
                            <label for="cod" class="flex items-center space-x-2">
                                <i class="fas fa-money-bill-wave"></i>
                                <span>Chuyển khoản</span>
                            </label>
                        </div>
                        <div class="flex items-center space-x-2">
                            <input type="radio" id="zalopay_wallet" name="payment_method" value="Ví điện tử" required>
                            <label for="zalopay_wallet" class="flex items-center space-x-2">
                                <i class="fas fa-wallet"></i>
                                <span>Ví điện tử</span>
                            </label>
                        </div>
                        <div class="flex items-center space-x-2">
                            <input type="radio" id="cash" name="payment_method" value="Tiền mặt" required>
                            <label for="cash" class="flex items-center space-x-2">
                                <i class="fas fa-wallet"></i>
                                <span>Tiền mặt</span>
                            </label>
                        </div>
                    </div>

                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700">Voucher</label>
                        <div class="flex space-x-2 mt-1">
                            <input type="text" id="voucher_code" class="block w-full border rounded px-3 py-2" placeholder="Enter Voucher Code">
                            <button type="button" class="bg-teal-500 text-white px-4 py-2 rounded" onclick="applyVoucher()">APPLY</button>
                           
                        </div>
                    </div>

                    <div class="mt-4">
                        <h3 class="text-lg font-semibold">Order Summary</h3>
                        <div class="flex justify-between text-sm mt-2">
                            <span>Tên Sản Phẩm</span>
                            <span><?= $productName ?></span>
                            <input type="hidden" name="product_name" value="<?= $productName ?>">
                        </div>
                        <div class="flex justify-between text-sm mt-2">
                            <span>Giá</span>
                            <span>$<?= number_format($price, 2) ?></span>
                            <input type="hidden" name="price" value="<?= $price ?>">
                        </div>
                        <div class="flex justify-between text-sm mt-2">
                            <span>Số lượng</span>
                            <span><?= $quantity ?></span>
                            <input type="hidden" name="quantity" value="<?= $quantity ?>">
                        </div>

                        <div class="flex justify-between text-lg font-semibold mt-4">
                            <span>Total:</span>
                            <span class="text-orange-500" id="total_amount" data-total="<?= $totalPrice ?>">
                                <?= number_format($totalPrice, 2) ?> vnđ
                            </span>
                            <input type="hidden" name="total_amount" value="<?= $totalPrice ?>">
                        </div>

                    </div>

                    <div class="mt-4">
                        <button onclick="proceedToPayment()" class="bg-orange-500 text-white w-full py-2 rounded">PROCEED TO PAYMENT</button>
                    </div>
                </div>
            </form>

        </div>
    </main>
    <script>
        function viewProduct(productId) {
            window.location.href = "payment.php?id=" + productId;
        }

        function saveCustomer() {
            let formData = new FormData(document.getElementById("customerForm"));
            formData.append("action", "save");

            fetch("process_order.php", {
                method: "POST",
                body: formData
            }).then(response => response.text()).then(data => {
                alert(data); // Hiển thị thông báo sau khi lưu khách hàng
            });
        }

        const voucherList = [{
                code: "ABC10",
                type: "percent",
                value: 10
            },
            {
                code: "DISCOUNT50",
                type: "money",
                value: 50000
            }
        ];

        function applyVoucher() {
            let code = document.getElementById("voucher_code").value.trim();
            let totalElement = document.getElementById("total_amount");
            let totalAmount = parseFloat(totalElement.getAttribute("data-total")); // Lấy giá trị gốc

            let voucher = voucherList.find(v => v.code === code);
            if (!voucher) {
                alert("Mã giảm giá không hợp lệ!");
                return;
            }

            let discount = 0;
            if (voucher.type === "percent") {
                discount = (voucher.value / 100) * totalAmount;
            } else if (voucher.type === "money") {
                discount = voucher.value;
            }

            let newTotal = Math.max(0, totalAmount - discount); // Không để giá âm
            totalElement.innerText = newTotal.toLocaleString("vi-VN") + " vnđ"; // Cập nhật giao diện
            document.querySelector("input[name='total_amount']").value = newTotal;
        }






        function proceedToPayment() {
            let formData = new FormData(document.getElementById("orderForm"));
            formData.append("action", "proceed_to_payment");

            fetch("process_order.php", {
                method: "POST",
                body: formData
            }).then(response => response.text()).then(data => {
                alert(data); // Hiển thị thông báo sau khi lưu đơn hàng
            });
        }


        document.getElementById("orderForm").addEventListener("submit", function(event) {
            let selectedMethod = document.querySelector('input[name="payment_method"]:checked');
            if (!selectedMethod) {
                event.preventDefault();
                alert("Vui lòng chọn phương thức thanh toán.");
            }
        });

        document.querySelector('form[action="process_order.php"]').addEventListener('submit', function(event) {
            document.getElementById('full_name').value = document.querySelector('input[name="full_name"]').value;
            document.getElementById('floor_unit_number').value = document.querySelector('input[name="floor_unit_number"]').value;
            document.getElementById('phone_number').value = document.querySelector('input[name="phone_number"]').value;
            document.getElementById('province').value = document.querySelector('input[name="province"]').value;
            document.getElementById('district').value = document.querySelector('input[name="district"]').value;
            document.getElementById('ward').value = document.querySelector('input[name="ward"]').value;
            document.getElementById('label').value = document.querySelector('input[name="label"]:checked').value;
            document.getElementById('payment_method').value = document.querySelector('input[name="payment_method"]:checked').value;
            document.getElementById('voucher_code').value = document.querySelector('input[name="voucher_code"]').value;
        });
    </script>
</body>

</html>