<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Employees</title>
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
                <div class="text-2xl font-bold mb-4">Quản lý Nhân Viên</div>
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <input type="text" class="bg-gray-800 text-gray-400 rounded-full pl-10 pr-4 py-2 focus:outline-none" placeholder="Search...">
                        <i class="fas fa-search absolute left-3 top-2.5 text-gray-400"></i>
                    </div>
                    <div class="flex space-x-2">
                        <button class="bg-orange-600 text-white px-4 py-2 rounded" onclick="openCreateEmployeeModal()">+ Thêm nhân viên</button>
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
            <div class="text-lg font-semibold mb-2">Nhân Viên</div>
            <div class="text-gray-400 mb-6">Quản lý Nhân viên của trang wed và các quyền.</div>

            <div class="flex justify-between items-center mb-4">

            </div>
            <div class="bg-gray-800 rounded-lg overflow-hidden">
                <table class="min-w-full text-left">
                    <thead class="bg-gray-700">
                        <tr>
                            <th class="py-8 px-9">Tên nhân viên </th>
                            <th class="py-8 px-9">Vai trò</th>
                            <th class="py-8 px-9">Phòng Ban</th>
                            <th class="py-8 px-9">Số Điện Thoại</th>
                            <th class="py-3 px-9">Trạng thái</th>
                            <th class="py-3 px-9">Ngày tạo</th>
                            <th class="py-4 px-10">Thao tác</th>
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

                        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["create"])) {
                            $name = $_POST["name"];
                            $email = $_POST["email"];
                            $role = $_POST["role"];
                            $department = $_POST["department"];
                            $phone = $_POST["phone"];
                            $status = $_POST["status"];

                            $sql = "INSERT INTO employees (name, email, role, department, phone, status) VALUES ('$name', '$email', '$role', '$department', '$phone', '$status')";

                            if ($conn->query($sql) === TRUE) {
                                echo "<div class='bg-green-500 text-white p-2 rounded mb-4'>Thêm Nhân Viên Thành Công</div>";
                            } else {
                                echo "<div class='bg-red-500 text-white p-2 rounded mb-4'>Lỗi thêm nhân viên: " . $conn->error . "</div>";
                            }
                        }

                        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update"])) {
                            $id = $_POST["id"];
                            $name = $_POST["name"];
                            $email = $_POST["email"];
                            $role = $_POST["role"];
                            $department = $_POST["department"];
                            $phone = $_POST["phone"];
                            $status = $_POST["status"];

                            $sql = "UPDATE employees SET name='$name', email='$email', role='$role', department='$department', phone='$phone', status='$status' WHERE id=$id";

                            if ($conn->query($sql) === TRUE) {
                                echo "<div class='bg-green-500 text-white p-2 rounded mb-4'>Cập Nhật Nhân Viên Thành Công</div>";
                            } else {
                                echo "<div class='bg-red-500 text-white p-2 rounded mb-4'>Lỗi cập nhật nhân viên: " . $conn->error . "</div>";
                            }
                        }

                        if (isset($_GET["delete"])) {
                            $id = $_GET["delete"];
                            $sql = "DELETE FROM employees WHERE id=$id";

                            if ($conn->query($sql) === TRUE) {
                                echo "<div class='bg-green-500 text-white p-2 rounded mb-4'>Xóa Nhân Viên Thành Công</div>";
                            } else {
                                echo "<div class='bg-red-500 text-white p-2 rounded mb-4'>Lỗi xóa nhân viên: " . $conn->error . "</div>";
                            }
                        }


                        // Truy vấn dữ liệu
                        $sql = "SELECT * FROM employees";
                        $result = $conn->query($sql);

                        if (!$result) {
                            die("Lỗi SQL: " . $conn->error);
                        }


                        if ($result->num_rows > 0) {
                            // Hiển thị dữ liệu
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr class='border-b border-gray-700'>";
                                echo "<td class='py-5 px-10'><div>" . $row["name"] . "</div><div class='text-gray-400 text-sm'>" . $row["email"] . "</div></td>";
                                echo "<td class='py-5 px-9'><span class='bg-" . $row["role_color"] . "-600 text-white px-2 py-1 rounded-full text-sm'>" . $row["role"] . "</span></td>";
                                echo "<td class='py-5 px-9'>" . $row["department"] . "</td>";
                                echo "<td class='py-5 px-9'>" . $row["phone"] . "</td>";
                                echo "<td class='py-5 px-9'><span class='bg-" . $row["status_color"] . "-600 text-white px-2 py-1 rounded-full text-sm'>" . $row["status"] . "</span></td>";
                                echo "<td class='py-5 px-9'>" . $row["created_at"] . "</td>";
                                echo "<td class='py-2 px-9 flex space-x-3'>
                                <a href='#' onclick='openEditEmployeeModal(" . $row["id"] . ")'>
                                    <i class='fas fa-pen text-gray-400 hover:text-white cursor-pointer mr-2'></i>
                                </a>
                                <a href='?delete=" . $row["id"] . "' onclick='return confirm(\"Bạn có chắc chắn muốn xóa sản phẩm này?\")'>
                                    <i class='fas fa-trash text-red-600 hover:text-red-800 cursor-pointer mr-2'></i>
                                </a>
                                </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' class='py-2 text-center'>No data available</td></tr>";
                        }

                        $conn->close();
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Form thêm nhân viên -->
    <div id="createEmployeeModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeCreateEmployeeModal()">&times;</span>
            <h2 class="text-xl font-bold mb-4">Thêm Nhân Viên</h2>
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Họ và Tên</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="text" name="name" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Chức Vụ</label>
                    <select class="bg-gray-700 text-white rounded-lg w-full p-2" name="role" required>
                        <option value="Quản lý">Quản lý</option>
                        <option value="Nhân viên kinh doanh">Nhân viên kinh doanh</option>
                        <option value="Kế toán">Kế toán</option>
                        <option value="Nhân viên kho">Nhân viên kho</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Email</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="text" name="email" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Phòng ban</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="text" name="department" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">SDT</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="text" name="phone" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Trạng thái</label>
                    <select class="bg-gray-700 text-white rounded-lg w-full p-2" name="status" required>
                        <option value="Hoạt Động">Đang làm việc</option>
                        <option value="Tạm ngưng">Đã nghỉ việc</option>
                    </select>
                </div>
                <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-full" type="submit" name="create">Thêm Nhân Viên</button>
            </form>
        </div>
    </div>

    <!-- Form chỉnh sửa nhân viên -->
    <div id="editEmployeeModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeEditEmployeeModal()">&times;</span>
            <h2 class="text-xl font-bold mb-4">Chỉnh sửa Nhân Viên</h2>
            <form method="POST" action="" enctype="multipart/form-data">
                <input type="hidden" name="id" id="edit-id">
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Họ và Tên</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="text" name="name" id="edit-name" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Chức Vụ</label>
                    <select class="bg-gray-700 text-white rounded-lg w-full p-2" name="role" id="edit-role" required>
                        <option value="Quản lý">Quản lý</option>
                        <option value="Nhân viên kinh doanh">Nhân viên kinh doanh</option>
                        <option value="Kế toán">Kế toán</option>
                        <option value="Nhân viên kho">Nhân viên kho</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Phòng Ban</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="text" name="department" id="edit-department" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">SDT</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="text" name="email" id="edit-email" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Số Điện Thoại</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="text" name="phone" id="edit-phone" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Trạng thái</label>
                    <select class="bg-gray-700 text-white rounded-lg w-full p-2" name="status" id="edit-status" required>
                        <option value="Hoạt Đông">Đang làm việc</option>
                        <option value="Tạm ngưng">Đã nghỉ việc</option>
                    </select>
                </div>
                <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-full" type="submit" name="update">Cập nhật</button>
            </form>
        </div>
    </div>


    <script>
        // Mở modal thêm nhân viên
        function openCreateEmployeeModal() {
            document.getElementById("createEmployeeModal").style.display = "block";
        }

        // Đóng modal thêm nhân viên
        function closeCreateEmployeeModal() {
            document.getElementById("createEmployeeModal").style.display = "none";
        }

        // Mở modal chỉnh sửa nhân viên
        function openEditEmployeeModal(id) {
            // Gọi API để lấy thông tin nhân viên
            fetch(`get_employees.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data && Object.keys(data).length > 0) {
                        // Điền thông tin vào modal chỉnh sửa
                        document.getElementById("edit-id").value = data.id;
                        document.getElementById("edit-name").value = data.name;
                        document.getElementById("edit-email").value = data.email;
                        document.getElementById("edit-role").value = data.role;
                        document.getElementById("edit-department").value = data.department;
                        document.getElementById("edit-phone").value = data.phone;
                        document.getElementById("edit-status").value = data.status;


                        document.getElementById("editEmployeeModal").style.display = "block"; // Mở modal
                    } else {
                        console.error('Không tìm thấy dữ liệu nhân viên với ID đã cho');
                    }
                })
                .catch(error => console.error('Lỗi khi tải dữ liệu nhân viên:', error));
        }

        // Đóng modal chỉnh sửa nhân viên
        function closeEditEmployeeModal() {
            document.getElementById("editEmployeeModal").style.display = "none";
        }

        // In danh sách nhân viên
        function printEmployeeList() {
            window.print();
        }

        // Đóng modal khi nhấn bên ngoài
        window.onclick = function(event) {
            var editModal = document.getElementById("editEmployeeModal");
            var createModal = document.getElementById("createEmployeeModal");

            if (event.target == editModal) {
                closeEditEmployeeModal();
            }
            if (event.target == createModal) {
                closeCreateEmployeeModal();
            }
        };

        function reloadPage() {
            window.location.href = 'Products.php';
        }
    </script>
</body>

</html>