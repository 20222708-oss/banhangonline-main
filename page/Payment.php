<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Payments</title>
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
    <div class="flex">
        <!-- Sidebar -->
        <div class="w-64 bg-gray-800 h-screen p-4">
            <div class="text-2xl font-bold mb-6">Admin</div>
            <nav class="space-y-2">
                <a href="#" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-tachometer-alt mr-3"></i> Dashboard
                </a>
                <div class="text-gray-500 mt-4 mb-2">MAIN</div>
                <a href="Products.php" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-box mr-3"></i> Products
                </a>
                <a href="orders.php" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-shopping-cart mr-3"></i> Orders
                </a>
                <a href="Customers.php" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-users mr-3"></i> Customers
                </a>
                <a href="Payment.php" class="flex items-center p-2 text-gray-400 bg-gray-700 text-white rounded">
                    <i class="fas fa-credit-card mr-3"></i> Payments
                </a>
                <div class="text-gray-500 mt-4 mb-2">CONTENT</div>
                <a href="Articles.php" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-file-alt mr-3"></i> Articles
                </a>
                <a href="#" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-star mr-3"></i> Reviews
                </a>
                <div class="text-gray-500 mt-4 mb-2">ADMIN</div>
                <a href="Employees.php" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-user-cog mr-3"></i> Employees
                </a>
                <a href="#" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-cog mr-3"></i> Settings
                </a>
            </nav>
            <div class="mt-auto flex items-center p-2 text-gray-400">
                <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center mr-3">A</div>
                <div>
                    <div class="font-bold">Admin User</div>
                    <div class="text-sm">admin@example.com</div>
                </div>
            </div>
        </div>
        <!-- Main Content -->
        <div class="flex-1 p-6">
            <div class="flex justify-between items-center mb-6">
                <div class="text-2xl font-bold mb-4">Quản lý thanh toán</div>
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <input type="text" class="bg-gray-800 text-gray-400 rounded-full pl-10 pr-4 py-2 focus:outline-none" placeholder="Search...">
                        <i class="fas fa-search absolute left-3 top-2.5 text-gray-400"></i>
                    </div>
                    <div class="flex space-x-2">
                        <button class="bg-yellow-600 text-white px-4 py-2 rounded" onclick="printList()">+ In danh sách</button>
                        <a href="export_excel.php?table=payment">
                            <button class="bg-orange-600 text-white px-4 py-2 rounded">+ Xuất Báo Cáo</button>
                        </a>
                        <button class="bg-orange-600 text-white px-4 py-2 rounded">+ Báo Lỗi</button>
                    </div>
                    <i class="fas fa-bell text-gray-400"></i>
                    <i class="fas fa-cog text-gray-400"></i>
                </div>
            </div>
            <div class="flex justify-between items-center mb-4">
                <div class="relative">
                    <input type="text" id="searchInput" placeholder="Tìm kiếm..." class="bg-gray-700 text-white py-2 px-4 rounded w-96">
                    <button onclick="searchPayment()" class="bg-gray-600 text-white p-3 px-4 rounded"><i class="fas fa-search"></i></button>
                    <button onclick="reloadPage()" class="bg-gray-600 text-white p-2 px-4 rounded">🔄 Tải lại</button>
                </div>
                <div class="flex space-x-2">
                    <button class="bg-gray-700 text-blue px-4 py-2 rounded-full flex items-center" onclick="openAddPaymentMethodModal()">
                        <i class="fas fa-file-export mr-2" ></i> Thêm phương thức
                    </button>
                    <button class="bg-gray-700 text-yellow px-4 py-2 rounded-full flex items-center">
                        <i class="fas fa-file-export mr-2"></i> In danh sách
                    </button>
                    <button class="bg-gray-700 text-orange px-4 py-2 rounded-full flex items-center">
                        <i class="fas fa-file-export mr-2"></i> Xuất báo cáo
                    </button>
                    <button class="bg-gray-700 text-orange px-4 py-2 rounded-full flex items-center">
                        <i class="fas fa-file-export mr-2"></i> Xuất báo cáo
                    </button>
                </div>
            </div>
            <div class="bg-gray-800 rounded-lg overflow-hidden">
                <table class="min-w-full text-left">
                    <thead class="bg-gray-700">
                        <tr>
                            <th class="py-8 px-10">Mã đơn hàng</th>
                            <th class="py-3 px-4">Khách hàng</th>
                            <th class="py-3 px-4">Số tiền</th>
                            <th class="py-3 px-4">Phương thức</th>
                            <th class="py-3 px-4">Trạng thái</th>
                            <th class="py-3 px-4">Ngày thanh toán</th>
                            <th class="py-3 px-4">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Kết nối cơ sở dữ liệu
                        $servername = "localhost";
                        $username = "root";
                        $password = "";
                        $dbname = "blog_dbb";

                        $conn = new mysqli($servername, $username, $password, $dbname);

                        // Kiểm tra kết nối
                        if ($conn->connect_error) {
                            die("Kết nối thất bại: " . $conn->connect_error);
                        }


                        if (isset($_GET["delete"])) {
                            $id = $_GET["delete"];
                            $sql = "DELETE FROM payments WHERE payment_id=$id";

                            if ($conn->query($sql) === TRUE) {
                                echo "<div class='bg-green-500 text-white p-2 rounded mb-4'>Xóa Sản Khách HàngHàng</div>";
                            } else {
                                echo "<div class='bg-red-500 text-white p-2 rounded mb-4'>Lỗi Xóa Khách Hàng : " . $conn->error . "</div>";
                            }
                        }

                        $search = isset($_GET['query']) ? $_GET['query'] : '';

                        // Truy vấn dữ liệu
                        $sql = "SELECT
    p.payment_id AS id,  
    p.order_id, 
    c.name AS customer_name, 
    p.amount,
    p.payment_method, 
    p.status,
    p.payment_date
FROM payments p
JOIN orders o ON p.order_id = o.order_id
JOIN customers c ON o.customer_id = c.customer_id";

                        if (!empty($search)) {
                            $sql .= " WHERE c.name LIKE ? 
    OR p.amount LIKE ? 
    OR p.payment_method LIKE ? 
    OR p.status LIKE ? 
    OR p.payment_date LIKE ? 
    OR o.order_id LIKE ?";
                        }

                        // Thực hiện Prepared Statement
                        $stmt = $conn->prepare($sql);

                        // Tạo tham số tìm kiếm
                        $searchParam = "%$search%";

                        // Nếu không có tìm kiếm, chỉ cần thực hiện truy vấn mà không có tham số
                        if (!empty($search)) {
                            $stmt->bind_param("ssssss", $searchParam, $searchParam, $searchParam, $searchParam, $searchParam, $searchParam);
                        }

                        $stmt->execute();
                        $result = $stmt->get_result();

                        if (!$result) {
                            die("Lỗi SQL: " . $conn->error);
                        }

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr class='border-b border-gray-700'>";
                                echo "<td class='py-3 px-4'>" . $row["order_id"] . "</td>";
                                echo "<td class='py-3 px-4'>" . $row["customer_name"] . "</td>";
                                echo "<td class='py-3 px-4'>" . number_format($row["amount"], 0, ',', '.') . " ₫</td>";
                                echo "<td class='py-3 px-4'>" . $row["payment_method"] . "</td>";
                                echo "<td class='py-3 px-4'><span class='bg-" .
                                    ($row["status"] == "Hoàn thành" ? "green" : ($row["status"] == "Chờ xử lý" ? "yellow" : "brown")) .
                                    "-600 text-white px-2 py-1 rounded-full text-sm'>" . $row["status"] . "</span></td>";
                                echo "<td class='py-3 px-4'>" . date('d/m/Y H:i', strtotime($row["payment_date"])) . "</td>";
                                echo "<td class='py-3 px-4 flex space-x-4'>";
                                echo "<a href='?delete=" . $row["id"] . "' onclick='return confirm(\"Bạn có chắc chắn muốn xóa đơn hàng này?\")'><i class='fas fa-trash text-red-500 hover:text-red-700 cursor-pointer'></i></a>";
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' class='py-3 px-4 text-center'>Không có thanh toán nào</td></tr>";
                        }


                        $conn->close();
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <div id="editOrderModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeEditOrderModal()">&times;</span>
            <h2 class="text-xl font-bold mb-4">Chỉnh Sửa Thanh Toán</h2>
            <form id="editOrderForm" action="update_payment.php" method="POST">
                <input type="hidden" name="payment_id" id="edit-payment_id">
                <input type="hidden" name="order_id" id="edit-order-id">
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Tên Khách Hàng</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="text" name="customer_name" id="edit-customer_name" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Số tiền</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="number" name="amount" id="edit-amount" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Phương Thức Thanh Toán</label>
                    <select class="bg-gray-700 text-white rounded-lg w-full p-2" name="payment_method" id="edit-payment_method" required>
                        <option value="Chuyển khoản">Chuyển khoản</option>
                        <option value="Ví điện tử">Ví điện tử</option>
                        <option value="Tiền mặt">Tiền mặt</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Trạng thái</label>
                    <select class="bg-gray-700 text-white rounded-lg w-full p-2" name="status" id="edit-status" required>
                        <option value="Hoàn thành">Hoàn thành</option>
                        <option value="Chờ xử lý">Chờ xử lý</option>
                        <option value="Đã hủy">Đã hủy</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Ngày Thanh Toán</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="date" name="payment_date" id="edit-payment_date" required>
                </div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-full">Cập Nhật</button>
            </form>
        </div>
    </div>
    <!-- #region -->
    <div id="addPaymentMethodModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeAddPaymentMethodModal()">&times;</span>
            <h2 class="text-xl font-bold mb-4">Thêm Phương Thức Thanh Toán</h2>
            <form id="addPaymentMethodForm" action="add_payment_method.php" method="POST">
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Tên Phương Thức</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="text" name="payment_method" required>
                </div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-full">Thêm</button>
            </form>
        </div>
    </div>

    <script>
        function openEditOrderModal(payment_id) {
            fetch(`get_payment.php?payment_id=${payment_id}`)
                .then(response => response.json())
                .then(data => {
                    if (data && data.length > 0) {
                        const payment = data[0]; // Lấy đối tượng đầu tiên
                        document.getElementById("edit-payment_id").value = payment.payment_id; // Đảm bảo payment_id tồn tại
                        document.getElementById("edit-order-id").value = payment.order_id;
                        document.getElementById("edit-customer_name").value = payment.customer_name;
                        document.getElementById("edit-amount").value = payment.amount;
                        document.getElementById("edit-payment_method").value = payment.payment_method;
                        document.getElementById("edit-status").value = payment.status;
                        document.getElementById("edit-payment_date").value = payment.payment_date;
                        document.getElementById("editOrderModal").style.display = "block"; // Hiển thị modal
                    } else {
                        console.error('No data found for the given payment_id');
                    }
                })
                .catch(error => console.error('Error fetching payment:', error));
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

        function deletePayment() {
            let paymentId = document.getElementById("edit-payment_id").value;
            if (confirm("Bạn có chắc chắn muốn xóa?")) {
                fetch("delete_payment.php", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/x-www-form-urlencoded"
                        },
                        body: "payment_id=" + paymentId
                    })
                    .then(response => response.text())
                    .then(data => {
                        alert(data);
                        location.reload();
                    });
            }
        }

        function searchPayment() {
            // Lấy giá trị từ ô nhập
            var query = document.getElementById('searchInput').value;

            // Chuyển hướng đến trang hiện tại với tham số tìm kiếm
            window.location.href = "?query=" + encodeURIComponent(query);
        }

        function reloadPage() {
            window.location.href = 'Payment.php';
        }


        function openAddPaymentMethodModal() {
            console.log("Modal is opening");
            document.getElementById("addPaymentMethodModal").style.display = "block"; // Hiển thị modal
        }

        function closeAddPaymentMethodModal() {
            document.getElementById("addPaymentMethodModal").style.display = "none";
        }

        // Đóng modal khi nhấn bên ngoài
        window.onclick = function(event) {
            var modal = document.getElementById("addPaymentMethodModal");
            if (event.target == modal) {
                closeAddPaymentMethodModal();
            }
        }
    </script>
</body>

</html>