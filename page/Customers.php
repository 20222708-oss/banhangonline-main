<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Management</title>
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
        <div class="w-64 bg-gray-800 h-screen flex flex-col p-4">
            <div class="text-2xl font-bold mb-6">Admin</div>
            <nav class="space-y-2 flex-1">
                <a href="dasbad/dasbard.php" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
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
                <h1 class="text-2xl font-bold">Quản lý khách hàng</h1>
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <input type="text" id="searchInput" placeholder="Tìm kiếm..." class="bg-gray-700 text-white py-2 px-4 rounded w-96">
                    </div>
                    <div class="flex space-x-2">
                        <button class="bg-blue-600 text-white px-4 py-2 rounded" onclick="openCreateModal()">+ Thêm mới</button>
                        <button class="bg-yellow-600 text-white px-4 py-2 rounded" onclick="printList()">+ In danh sách</button>
                        <a href="export_excel.php?table=customers">
                            <button class="bg-orange-600 text-white px-4 py-2 rounded">Xuất Báo Cáo</button>
                        </a>
                        <button class="bg-orange-600 text-white px-4 py-2 rounded" onclick="openEmailModal()">Gửi Gmail</button>
                    </div>
                    <i class="fas fa-bell text-gray-400"></i>
                    <i class="fas fa-sync-alt text-gray-400"></i>
                </div>
            </div>
            <div class="bg-gray-800 p-4 rounded-lg">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold">Khách hàng</h2>
                    <div class="flex space-x-2">
                        <button onclick="searchCustomer()" class="bg-orange-600 text-white px-4 py-2 rounded">+ Lọc Thông Tin</button>
                        <button onclick="reloadPage()" class="bg-red-700 text-white px-4 py-2 rounded">+ Tải Lại</button>
                    </div>
                </div>
                <p class="text-gray-400 mb-4">Quản lý thông tin khách hàng của cửa hàng.</p>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-gray-400">
                                <th class="py-2">Khách hàng</th>
                                <th class="py-2">Số điện thoại</th>
                                <th class="py-2">Đơn hàng</th>
                                <th class="py-2">Tổng chi tiêu</th>
                                <th class="py-2">Trạng thái</th>
                                <th class="py-2">Ngày đăng ký</th>
                                <th class="py-2">Địa Chỉ</th>
                                <th class="py-2">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Kết nối cơ sở dữ liệu
                            $servername = "localhost";
                            $username = "root";
                            $password = "";
                            $dbname = "blog_dbb";

                            // Tạo kết nối
                            $conn = new mysqli($servername, $username, $password, $dbname);

                            // Kiểm tra kết nối
                            if ($conn->connect_error) {
                                die("Connection failed: " . $conn->connect_error);
                            }


                            // Thêm Khách Hàng Mới
                            if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["create"])) {
                                $name = $_POST["name"];
                                $email = $_POST["email"];
                                $phone = $_POST["phone"];
                                $address = $_POST["address"];
                                $status = $_POST["status"];
                                $date = $_POST["registration_date"];


                                $sql = "INSERT INTO customers (name, email, phone, address, status, registration_date) VALUES ('$name', '$email', '$phone', '$address', '$status', '$date')";

                                if ($conn->query($sql) === TRUE) {
                                    echo "<div class='bg-green-500 text-white p-2 rounded mb-4'>Thêm Khách Hàng Thành Công</div>";
                                } else {
                                    echo "<div class='bg-red-500 text-white p-2 rounded mb-4'> Lỗi thêm Khách Hàng: " . $conn->error . "</div>";
                                }
                            }

                            // Cập nhật khách hàng 
                            if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update"])) {
                                $id = $_POST["id"];
                                $name = $_POST["name"];
                                $email = $_POST["email"];
                                $phone = $_POST["phone"];
                                $address = $_POST["address"];
                                $status = $_POST["status"];
                                $date = $_POST["registration_date"];


                                $sql = "UPDATE customers SET name='$name', email='$email', phone='$phone', address='$address', status='$status', registration_date='$date' WHERE customer_id=$id";

                                if ($conn->query($sql) === TRUE) {
                                    echo "<div class='bg-green-500 text-white p-2 rounded mb-4'>Cập Nhật Khách Hàng Thành Công</div>";
                                } else {
                                    echo "<div class='bg-red-500 text-white p-2 rounded mb-4'>Lỗi Update thất bại: " . $conn->error . "</div>";
                                }
                            }

                            // Xóa bài viết
                            if (isset($_GET["delete"])) {
                                $id = $_GET["delete"];
                                $sql = "DELETE FROM customers WHERE customer_id=$id";

                                if ($conn->query($sql) === TRUE) {
                                    echo "<div class='bg-green-500 text-white p-2 rounded mb-4'>Xóa Sản Khách HàngHàng</div>";
                                } else {
                                    echo "<div class='bg-red-500 text-white p-2 rounded mb-4'>Lỗi Xóa Khách Hàng : " . $conn->error . "</div>";
                                }
                            }

                            $search = isset($_GET['query']) ? $_GET['query'] : '';

                            // Truy vấn dữ liệu
                            $sql = "SELECT 
    customers.customer_id AS id, 
    customers.name, 
    customers.email, 
    customers.phone, 
    COUNT(orders.order_id) AS orders, 
    COALESCE(SUM(orders.total_amount), 0) AS total_amount, 
    customers.status,
    customers.address, 
    customers.registration_date 
FROM customers
LEFT JOIN orders ON customers.customer_id = orders.customer_id
GROUP BY customers.customer_id";

                            // Nếu có từ khóa tìm kiếm, thêm điều kiện vào truy vấn
                            if (!empty($search)) {
                                $sql .= " HAVING customers.address LIKE '%$search%' 
    OR customers.name LIKE '%$search%' 
    OR customers.phone LIKE '%$search%' 
    OR customers.status LIKE '%$search%'  
    OR COALESCE(SUM(orders.total_amount), 0) LIKE '%$search%'";
                            }

                            $result = $conn->query($sql); // Thực hiện truy vấn và gán kết quả cho biến $result


                            if ($result->num_rows > 0) {
                                // Hiển thị dữ liệu
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr class='border-t border-gray-700'>";
                                    echo "<td class='py-2'><div>" . htmlspecialchars($row["name"]) . "</div><div class='text-gray-400 text-sm'>" . htmlspecialchars($row["email"]) . "</div></td>";
                                    echo "<td class='py-2'>" . htmlspecialchars($row["phone"]) . "</td>";
                                    echo "<td class='py-2'>" . htmlspecialchars($row["orders"]) . "</td>";
                                    echo "<td class='py-2'>" . number_format($row["total_amount"], 0, ',', '.') . " ₫</td>";
                                    echo "<td class='py-2'><span class='px-2 py-1 rounded-full text-xs " .
                                        ($row["status"] == "Hoạt động" ? "bg-green-600 text-white" : "bg-gray-600 text-white") . "'>" .
                                        ($row["status"] == "Hoạt động" ? "Hoạt động" : "Không hoạt động") .
                                        "</span></td>";
                                    echo "<td class='py-2'>" . date("d/m/Y", strtotime($row["registration_date"])) . "</td>";
                                    echo "<td class='py-2'>" . htmlspecialchars($row["address"]) . "</td>";
                                    echo "<td class='py-2 flex space-x-3'>
                                            <a href='#' onclick='openEditModal(" . $row["id"] . ")'>
                                                <i class='fas fa-pen text-gray-400 hover:text-white cursor-pointer mr-2'></i>
                                            </a>
                                            <a href='?delete=" . $row["id"] . "' onclick='return confirm(\"Bạn có chắc chắn muốn xóa khách hàng này?\")'>
                                                <i class='fas fa-trash text-red-600 hover:text-red-800 cursor-pointer mr-2'></i>
                                            </a>
                                            
                                        </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='8' class='py-2 text-center text-gray-400'>Không có dữ liệu</td></tr>";
                            }

                            $conn->close();
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    <!-- Tạo ra bề nổi -->
    <div id="createModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeCreateModal()">&times;</span>
            <h2 class="text-xl font-bold mb-4">Thêm Khách Hàng</h2>
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2"> Tên Khách Hàng</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="text" name="name" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">email</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="text" name="email" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Số Điện Thoại</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="text" name="phone" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Trạng thái</label>
                    <select class="bg-gray-700 text-white rounded-lg w-full p-2" name="status" required>
                        <option value="Đã đăng">Hoạt Đông</option>
                        <option value="Bản nháp">Không Hoạt Động</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Ngày Đăng Ký</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="date" name="registration_date" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Địa Chỉ</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="text" name="address" required>
                </div>
                <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-full" type="submit" name="create">Tạo bài viết</button>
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

    <!-- Chinh sua be noi -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeEditModal()">&times;</span>
            <h2 class="text-xl font-bold mb-4">Chỉnh sửa khách hàng</h2>
            <form method="POST" action="" enctype="multipart/form-data">
                <input type="hidden" name="id" id="edit-id">
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Tên </label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="text" name="name" id="edit-name" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Email</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="text" name="email" id="edit-email" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">SDT</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="text" name="phone" id="edit-phone" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Địa Chỉ</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="text" name="address" id="edit-address" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Trạng thái</label>
                    <select class="bg-gray-700 text-white rounded-lg w-full p-2" name="status" id="edit-status" required>
                        <option value="Hoạt động">Hoạt Động</option>
                        <option value="Không hoạt động">Không Hoạt Động</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Ngày đăng</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="date" name="registration_date" id="edit-registration_date">
                </div>
                <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-full" type="submit" name="update">Cập nhật</button>
            </form>
        </div>
    </div>


    <!-- Modal Gửi Email -->
    <div id="emailModal" class="modal" style="display: none;">
        <div class="modal-content">
            <span class="close" onclick="closeEmailModal()">&times;</span>
            <h2 class="text-xl font-bold mb-4">Gửi Email</h2>
            <div id="customerList">
                <!-- Danh sách khách hàng sẽ được thêm vào đây bằng JavaScript -->
            </div>
            <textarea id="emailMessage" class="bg-gray-700 text-white rounded-lg w-full p-2" rows="4" placeholder="Nhập tin nhắn của bạn ở đây..."></textarea>
            <button class="bg-blue-600 text-white px-4 py-2 rounded mt-4" onclick="sendEmail()">Gửi Email</button>
        </div>
    </div>

    <script>
        // Mở modal thêm khách hàng
        function openCreateModal() {
            document.getElementById("createModal").style.display = "block"; // Mở modal
        }

        // Đóng modal thêm khách hàng
        function closeCreateModal() {
            document.getElementById("createModal").style.display = "none"; // Đóng modal
        }

        // Mở modal chỉnh sửa khách hàng
        function openEditModal(id) {
            // Gọi API để lấy thông tin khách hàng
            fetch(`get_customer.php?customer_id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data && Object.keys(data).length > 0) {
                        // Điền thông tin vào các trường trong modal
                        document.getElementById("edit-id").value = data.customer_id;
                        document.getElementById("edit-name").value = data.name;
                        document.getElementById("edit-email").value = data.email;
                        document.getElementById("edit-phone").value = data.phone;
                        document.getElementById("edit-address").value = data.address;
                        document.getElementById("edit-status").value = data.status;
                        document.getElementById("edit-registration_date").value = data.registration_date;
                        document.getElementById("editModal").style.display = "block"; // Mở modal
                    } else {
                        console.error('No data found for the given customer_id');
                    }
                })
                .catch(error => console.error('Error fetching customer:', error));
        }

        // Đóng modal chỉnh sửa khách hàng
        function closeEditModal() {
            document.getElementById("editModal").style.display = "none"; // Đóng modal
        }

        window.onclick = function(event) {
            var modal = document.getElementById("createModal");
            if (event.target == modal) {
                closeCreateModal();
            }
        }

        function printList() {
            window.print();
        }



        function openEmailModal() {
            fetch('get_customers.php') // Tạo tệp get_customers.php để lấy danh sách khách hàng
                .then(response => response.json())
                .then(data => {
                    const customerList = document.getElementById('customerList');
                    customerList.innerHTML = ''; // Xóa danh sách cũ
                    data.forEach(customer => {
                        const customerItem = document.createElement('div');
                        customerItem.innerHTML = `
                    <input type="radio" name="customer" value="${customer.email}" id="customer-${customer.id}">
                    <label for="customer-${customer.id}">${customer.name} (${customer.email})</label>
                `;
                        customerList.appendChild(customerItem);
                    });
                    document.getElementById("emailModal").style.display = "block"; // Mở modal
                })
                .catch(error => console.error('Error fetching customers:', error));
        }

        function closeEmailModal() {
            document.getElementById("emailModal").style.display = "none"; // Đóng modal
        }

        function sendEmail() {
            const selectedCustomer = document.querySelector('input[name="customer"]:checked');
            const message = document.getElementById('emailMessage').value;

            if (selectedCustomer) {
                const email = selectedCustomer.value;

                // Gửi yêu cầu POST đến tệp xử lý gửi email
                fetch('send_email.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            email: email,
                            message: message
                        })
                    })
                    .then(response => {
                        if (!response.ok) {
                            return response.text().then(text => {
                                throw new Error(text);
                            });
                        }
                        return response.json();
                    })
                    .then(data => {
                        alert(data.message); // Hiển thị thông báo
                        closeEmailModal(); // Đóng modal
                    })
                    .catch(error => {
                        console.error('Error sending email:', error);
                        alert('Có lỗi xảy ra khi gửi email: ' + error.message); // Hiển thị thông báo lỗi chi tiết
                    });
            } else {
                alert('Vui lòng chọn một khách hàng để gửi email.');
            }
        }

        function searchCustomer() {
            // Lấy giá trị từ ô nhập
            var query = document.getElementById('searchInput').value;

            // Chuyển hướng đến trang hiện tại với tham số tìm kiếm
            window.location.href = "?query=" + encodeURIComponent(query);
        }

        function reloadPage() {
            window.location.href = 'Customers.php';
        }
    </script>
</body>

</html>