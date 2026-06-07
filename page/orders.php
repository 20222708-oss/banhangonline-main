<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        .modal {
            display: none;
            /* Ẩn modal khi chưa kích hoạt */
            position: fixed;
            /* Cố định vị trí trên màn hình */
            z-index: 50;
            /* Đảm bảo modal hiển thị trên cùng */
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            /* Kích hoạt cuộn nếu nội dung dài */
            background-color: rgba(0, 0, 0, 0.5);
            /* Nền tối mờ */
        }

        .modal-content {
            background-color: #1a202c;
            /* Màu nền tối */
            margin: 15% auto;
            /* Đẩy modal xuống giữa trang */
            padding: 20px;
            border: 1px solid #888;
            /* Viền nhẹ */
            width: 80%;
            max-width: 500px;
            /* Giới hạn chiều rộng tối đa */
            border-radius: 8px;
            /* Bo tròn góc */
        }
    </style>
</head>

<body class="bg-gray-900 text-white">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-gray-800 h-screen flex flex-col p-4">
            <div class="text-2xl font-bold mb-6">Admin</div>
            <nav class="space-y-2 flex-1">
                <a href="#" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-tachometer-alt mr-3"></i> Dashboard
                </a>
                <div class="text-gray-400 uppercase text-xs mt-4 mb-2">Management</div>
                <a href="Products.php" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-box mr-3"></i> Products
                </a>
                <a href="orders.php" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-shopping-cart mr-3"></i> Orders
                </a>
                <a href="Customers.php" class="flex items-center p-2 text-white bg-gray-700 rounded">
                    <i class="fas fa-users mr-3"></i> Customers
                </a>
                <a href="Payment.php" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-credit-card mr-3"></i> Payments
                </a>
                <div class="text-gray-400 uppercase text-xs mt-4 mb-2">Content</div>
                <a href="Articles.php" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-newspaper mr-3"></i> Articles
                </a>
                <a href="#" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-star mr-3"></i> Reviews
                </a>
                <div class="text-gray-400 uppercase text-xs mt-4 mb-2">Admin</div>
                <a href="Employees.php" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-user-cog mr-3"></i> Employees
                </a>
                <a href="#" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-cog mr-3"></i> Settings
                </a>
            </nav>
            <div class="mt-4 flex items-center p-2 text-gray-400">
                <div class="bg-blue-500 rounded-full w-10 h-10 flex items-center justify-center text-white mr-3">A</div>
                <div>
                    <div class="font-bold">Admin User</div>
                    <div class="text-sm">admin@example.com</div>
                </div>
            </div>
        </div>
        <!-- Main Content -->
        <div class="flex-1 p-6">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold">Quản lý đơn hàng</h1>
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <input type="text" id="searchInput" placeholder="Tìm kiếm..." class="bg-gray-700 text-white py-2 px-4 rounded w-96">
                    </div>
                    <div class="flex space-x-2">
                        <button class="bg-blue-600 text-white px-4 py-2 rounded" onclick="openCreateOrderModal()">+ Thêm mới</button>
                        <button class="bg-yellow-600 text-white px-4 py-2 rounded" onclick="printList()">+ In danh sách</button>
                        <a href="export_excel.php?table=orders">
                            <button class="bg-orange-600 text-white px-4 py-2 rounded">+ Xuất Báo Cáo</button>
                        </a>
                        <button class="bg-orange-600 text-white px-4 py-2 rounded">+ Báo Lỗi</button>
                    </div>
                    <i class="fas fa-bell text-gray-400"></i>
                    <i class="fas fa-cog text-gray-400"></i>
                </div>
            </div>
            <div class="bg-gray-800 p-4 rounded-lg">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold">Khách hàng</h2>
                    <div class="flex space-x-2">
                        <button class="bg-yellow-600 text-white px-4 py-2 rounded" onclick="searchArticles()">+ Lọc Thông Tin</button>
                        <button class="bg-orange-600 text-white px-4 py-2 rounded" onclick="reloadPage()">+ Tải Lại</button>
                    </div>
                </div>
                <p class="text-gray-400 mb-4">Quản lý đơn hàng của khách hàng.</p>

                <div class="overflow-x-auto">
                    <table class="min-w-full bg-gray-800 text-gray-400">
                        <thead>
                            <tr>
                                <th class="py-3 px-5 text-left">Mã đơn hàng</th>
                                <th class="py-2 px-4 text-left">Id sản phẩm</th>
                                <th class="py-2 px-4 text-left">Khách hàng</th>
                                <th class="py-2 px-4 text-left">Tổng tiền</th>
                                <th class="py-2 px-4 text-left">Số Lượng</th>
                                <th class="py-2 px-4 text-left">Ngày đặt</th>
                                <th class="py-2 px-4 text-left">Trạng thái</th>
                                <th class="py-2 px-4 text-left">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Kết nối đến cơ sở dữ liệu
                            $servername = "localhost";
                            $username = "root";
                            $password = "";
                            $dbname = "blog_dbb";

                            $conn = new mysqli($servername, $username, $password, $dbname);

                            // Kiểm tra kết nối
                            if ($conn->connect_error) {
                                die("Connection failed: " . $conn->connect_error);
                            }




                            // Xóa bài viết
                            if (isset($_GET["delete_order"])) {
                                $order_id = intval($_GET["delete_order"]);
                                $stmt = $conn->prepare("DELETE FROM orders WHERE order_id = ?");
                                $stmt->bind_param("i", $order_id);

                                if ($stmt->execute()) {
                                    echo "<div class='bg-green-500 text-white p-2 rounded mb-4'>Xóa Đơn Hàng Thành Công</div>";
                                } else {
                                    echo "<div class='bg-red-500 text-white p-2 rounded mb-4'>Lỗi xóa đơn hàng: " . $stmt->error . "</div>";
                                }

                                $stmt->close();
                            }

                            $search = isset($_GET['query']) ? $_GET['query'] : '';

                            // Truy vấn dữ liệu
                            $sql = "SELECT orders.*, customers.name AS customer_name, orders.order_id AS id, orders.status 
        FROM orders 
        JOIN customers ON orders.customer_id = customers.customer_id";


                            if (!empty($search)) {
                                $sql .= " WHERE orders.order_id LIKE '%$search%' 
              OR orders.total_amount LIKE '%$search%' 
              OR orders.quantity LIKE '%$search%' 
              OR orders.status LIKE '%$search%'  
              OR customers.name LIKE '%$search%'";
                            }

                            $result = $conn->query($sql);

                            if (!$result) {
                                die("Lỗi SQL: " . $conn->error);
                            }

                            if ($result->num_rows > 0) {
                                // Hiển thị dữ liệu
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr class='border-t border-gray-700'>";
                                    echo "<td class='py-3 px-4'>" . $row["order_id"] . "</td>";
                                    echo "<td class='py-3 px-4'>" . $row["product_id"] . "</td>"; // Hiển thị product_id
                                    echo "<td class='py-3 px-4'>" . $row["customer_name"] . "</td>";
                                    echo "<td class='py-3 px-4'>" . $row["total_amount"] . " ₫</td>";
                                    echo "<td class='py-3 px-4'>" . $row["quantity"] . "</td>"; // Hiển thị quantity
                                    echo "<td class='py-3 px-4'>" . $row["order_date"] . "</td>";
                                    echo "<td class='py-3 px-4'><span class='bg-" . getStatusColor($row["status"]) . "-500 text-white px-2 py-1 rounded-full text-sm'>" . $row["status"] . "</span></td>";
                                    echo "<td class='py-2 px-4 flex space-x-2'>";
                                    echo "<a href='#' onclick='openEditOrderModal(" . $row["order_id"] . ")'><i class='fas fa-pen text-gray-400 hover:text-white cursor-pointer'></i></a>";
                                    echo "<a href='order/delete_order.php?order_id=" . $row["order_id"] . "' onclick='return confirm(\"Bạn có chắc chắn muốn xóa đơn hàng này?\")'><i class='fas fa-trash text-red-500 hover:text-red-700 cursor-pointer'></i></a>";
                                    echo "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='6' class='py-2 px-4 text-center'>No orders found</td></tr>";
                            }

                            $conn->close();

                            function getStatusColor($status)
                            {
                                switch ($status) {
                                    case 'Đã giao':
                                        return 'green';
                                    case 'Đang xử lý':
                                        return 'blue';
                                    case 'Chờ xử lý':
                                        return 'yellow';
                                    case 'Đang giao':
                                        return 'blue';
                                    case 'Đã hủy':
                                        return 'red';
                                    default:
                                        return 'gray';
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    
    <!-- Modal Thêm Đơn Hàng -->
    <div id="createOrderModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeCreateOrderModal()">&times;</span>
            <h2 class="text-xl font-bold mb-4">Thêm Đơn Hàng</h2>
            <form id="createOrderForm">
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Customer ID</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="number" name="customer_id" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Product ID</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="number" name="product_id" id="product_id" required oninput="calculateTotal()">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Quantity</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="number" name="quantity" id="quantity" required oninput="calculateTotal()">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Tổng Tiền</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="text" id="total_price" name="total_amount" readonly>
                </div>
                <button type="button" onclick="submitCreateOrder()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-full">Tạo Đơn Hàng</button>
            </form>
        </div>
    </div>

    <!-- Form tìm kiếm (ẩn mặc định) -->
    <div id="searchForm" style="display: none;" class="mb-4">
        <form action="" method="GET" class="flex space-x-2">
            <input type="text" name="query" placeholder="Nhập từ khóa tìm kiếm..." value="<?= htmlspecialchars($_GET['query'] ?? '') ?>" class="bg-gray-700 text-white rounded-lg p-2">
            <button type="submit" class="bg-blue-600 text-white p-2 rounded">Tìm</button>
        </form>
    </div>

    <!-- Modal Chỉnh Sửa Đơn Hàng -->
    <div id="editOrderModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeEditOrderModal()">&times;</span>
            <h2 class="text-xl font-bold mb-4">Chỉnh Sửa Đơn Hàng</h2>
            <form id="editOrderForm">
                <input type="hidden" name="order_id" id="edit-order-id">
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Customer ID</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="number" name="customer_id" id="edit-customer-id" required oninput="fetchCustomerName()">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Tên Khách Hàng</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="text" id="edit-customer-name" readonly>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Product ID</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="number" name="product_id" id="edit-product-id" required oninput="calculateEditTotal()">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Quantity</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="number" name="quantity" id="edit-quantity" required oninput="calculateEditTotal()">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Tổng Tiền</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="text" id="edit-total-price" name="total_amount" readonly>
                </div>
                <button type="button" onclick="submitEditOrder()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-full">Cập Nhật Đơn Hàng</button>
            </form>
        </div>
    </div>

    <script>
        function openCreateOrderModal() {
            document.getElementById("createOrderModal").style.display = "block"; // Mở modal
        }

        // Đóng modal thêm đơn hàng
        function closeCreateOrderModal() {
            document.getElementById("createOrderModal").style.display = "none"; // Đóng modal
        }

        function openEditOrderModal(orderId) {
            // Gọi API để lấy thông tin đơn hàng
            fetch(`get_order.php?order_id=${orderId}`)
                .then(response => response.json())
                .then(data => {
                    if (data && data.length > 0) {
                        const order = data[0]; // Lấy thông tin đơn hàng đầu tiên
                        document.getElementById("edit-order-id").value = order.order_id;
                        document.getElementById("edit-customer-id").value = order.customer_id;
                        document.getElementById("edit-product-id").value = order.product_id;
                        document.getElementById("edit-quantity").value = order.quantity;
                        document.getElementById("edit-total-price").value = order.total_amount;

                        // Gọi hàm để lấy tên khách hàng dựa trên customer_id
                        fetchCustomerName(); // Gọi hàm này để cập nhật tên khách hàng

                        document.getElementById("editOrderModal").style.display = "block"; // Mở modal
                    } else {
                        console.error('No data found for the given order_id');
                    }
                })
                .catch(error => console.error('Error fetching order:', error));
        }

        function closeEditOrderModal() {
            document.getElementById("editOrderModal").style.display = "none"; // Đóng modal
        }

        // Đóng modal chỉnh sửa khách hàng
        function closeEditModal() {
            document.getElementById("editModal").style.display = "none"; // Đóng modal
        }

        window.onclick = function(event) {
            var modal = document.getElementById("editModal");
            if (event.target == modal) {
                closeCreateModal();
            }
        }

        function printList() {
            window.print();
        }

        window.onclick = function(event) {
            var modal = document.getElementById("createModal");
            if (event.target == modal) {
                closeCreateModal();
            }
        }

        function calculateEditTotal() {
            const productId = document.getElementById("edit-product-id").value;
            const quantity = document.getElementById("edit-quantity").value;

            if (productId && quantity) {
                // Gọi API để lấy giá sản phẩm
                fetch(`get_product_price.php?product_id=${productId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data && data.price) {
                            const price = data.price;
                            const total = price * quantity;
                            document.getElementById("edit-total-price").value = total.toFixed(2); // Hiển thị tổng tiền
                        } else {
                            document.getElementById("edit-total-price").value = "0.00"; // Nếu không có giá
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching product price:', error);
                        document.getElementById("edit-total-price").value = "0.00"; // Nếu có lỗi
                    });
            } else {
                document.getElementById("edit-total-price").value = "0.00"; // Nếu không có productId hoặc quantity
            }
        }

        function fetchCustomerName() {
            const customerId = document.getElementById("edit-customer-id").value;

            if (customerId) {
                fetch(`get_customer_info.php?customer_id=${customerId}`)
                    .then(response => response.json())
                    .then(data => {
                        document.getElementById("edit-customer-name").value = data.name || ''; // Hiển thị tên khách hàng
                    })
                    .catch(error => {
                        console.error('Error fetching customer info:', error);
                        document.getElementById("edit-customer-name").value = ''; // Nếu có lỗi, xóa tên
                    });
            } else {
                document.getElementById("edit-customer-name").value = ''; // Nếu không có customerId, xóa tên
            }
        }

        function submitEditOrder() {
            const formData = new FormData(document.getElementById("editOrderForm"));

            // Gửi dữ liệu bằng AJAX
            fetch('update_order.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert("Đơn hàng đã được cập nhật thành công!");
                        closeEditOrderModal(); // Đóng modal
                        // Có thể thêm mã để làm mới danh sách đơn hàng hoặc cập nhật

                        // Có thể thêm mã để làm mới danh sách đơn hàng hoặc cập nhật giao diện
                    } else {
                        alert("Lỗi: " + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert("Đã xảy ra lỗi khi cập nhật đơn hàng.");
                });
        }

        function calculateTotal() {
            const productId = document.getElementById("product_id").value;
            const quantity = document.getElementById("quantity").value;

            if (productId && quantity) {
                // Gọi API để lấy giá sản phẩm
                fetch(`get_product_price.php?product_id=${productId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data && data.price) {
                            const price = data.price;
                            const total = price * quantity;
                            document.getElementById("total_price").value = total.toFixed(2); // Hiển thị tổng tiền
                        } else {
                            document.getElementById("total_price").value = "0.00"; // Nếu không có giá
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching product price:', error);
                        document.getElementById("total_price").value = "0.00"; // Nếu có lỗi
                    });
            } else {
                document.getElementById("total_price").value = "0.00"; // Nếu không có productId hoặc quantity
            }
        }

        function submitCreateOrder() {
            // Lấy dữ liệu từ biểu mẫu
            const formData = new FormData(document.getElementById("createOrderForm"));

            // Gửi dữ liệu bằng AJAX
            fetch('add_order.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert("Đơn hàng đã được tạo thành công!");
                        closeCreateOrderModal(); // Đóng modal
                        // Có thể thêm mã để làm mới danh sách đơn hàng hoặc cập nhật giao diện
                    } else {
                        alert("Lỗi: " + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert("Đã xảy ra lỗi khi tạo đơn hàng.");
                });
        }

        function toggleDetails() {
            var details = document.getElementById("customer-details");
            var icon = document.getElementById("chevron-icon");
            if (details.classList.contains("hidden")) {
                details.classList.remove("hidden");
                icon.classList.remove("fa-chevron-down");
                icon.classList.add("fa-chevron-up");
            } else {
                details.classList.add("hidden");
                icon.classList.remove("fa-chevron-up");
                icon.classList.add("fa-chevron-down");
            }
        }

        function deleteOrder(orderId) {
            if (confirm("Bạn có chắc chắn muốn xóa đơn hàng này?")) {
                fetch(`order/delete_order.php?order_id=${orderId}`)
                    .then(response => {
                        if (response.ok) {
                            // Nếu xóa thành công, làm mới danh sách đơn hàng
                            location.reload(); // Hoặc bạn có thể cập nhật giao diện mà không làm mới trang
                        } else {
                            alert("Đã xảy ra lỗi khi xóa đơn hàng.");
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert("Đã xảy ra lỗi khi xóa đơn hàng.");
                    });
            }
        }

        function searchArticles() {
            // Lấy giá trị từ ô nhập
            var query = document.getElementById('searchInput').value;

            // Chuyển hướng đến trang hiện tại với tham số tìm kiếm
            window.location.href = "?query=" + encodeURIComponent(query);
        }

        function reloadPage() {
            window.location.href = 'orders.php';
        }

        function getStatusColor($status) {
            switch ($status) {
                case 'Đã giao':
                    return 'green';
                case 'Đang xử lý':
                    return 'blue';
                case 'Chờ xử lý':
                    return 'yellow';
                case 'Đang giao':
                    return 'blue';
                case 'Đã hủy':
                    return 'red';
                default:
                    return 'gray';
            }
        }
    </script>

</body>

</html>