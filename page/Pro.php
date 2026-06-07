<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body class="bg-gray-900 text-white">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-gray-800 p-4">
            <div class="text-2xl font-bold mb-8">Admin</div>
            <nav class="space-y-2">
                <a href="#" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-tachometer-alt mr-3"></i> Dashboard
                </a>
                <div class="text-gray-500 mt-4 mb-2">MAIN</div>
                <a href="#" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-box mr-3"></i> Products
                </a>
                <a href="#" class="flex items-center p-2 text-white bg-gray-700 rounded">
                    <i class="fas fa-shopping-cart mr-3"></i> Orders
                </a>
                <a href="#" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-users mr-3"></i> Customers
                </a>
                <a href="#" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-credit-card mr-3"></i> Payments
                </a>
                <div class="text-gray-500 mt-4 mb-2">CONTENT</div>
                <a href="#" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-newspaper mr-3"></i> Articles
                </a>
                <a href="#" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-star mr-3"></i> Reviews
                </a>
                <div class="text-gray-500 mt-4 mb-2">ADMIN</div>
                <a href="#" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-user-cog mr-3"></i> Employees
                </a>
                <a href="#" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-cog mr-3"></i> Settings
                </a>
            </nav>
            <div class="mt-auto flex items-center p-2 text-gray-400">
                <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center text-white mr-3">A</div>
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
                        <input type="text" class="bg-gray-800 text-gray-400 rounded-full pl-10 pr-4 py-2 focus:outline-none" placeholder="Search...">
                        <i class="fas fa-search absolute left-3 top-2.5 text-gray-400"></i>
                    </div>
                    <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="openModal()">Thêm đơn hàng</button>
                    <button class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded" onclick="exportExcel()">Xuất file Excel</button>
                    <button class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded" onclick="printList()">In danh sách</button>
                    <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="sendEmail()">Gửi Email</button>
                    <i class="fas fa-bell text-gray-400"></i>
                    <i class="fas fa-cog text-gray-400"></i>
                </div>
            </div>
            <div class="bg-gray-800 p-4 rounded-lg">
                <h2 class="text-2xl font-bold mb-2">Đơn hàng</h2>
                <p class="text-gray-400 mb-4">Quản lý đơn hàng của khách hàng.</p>
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-gray-800 text-gray-400">
                        <thead>
                            <tr>
                                <th class="py-2 px-4 text-left">Mã đơn hàng</th>
                                <th class="py-2 px-4 text-left">Khách hàng</th>
                                <th class="py-2 px-4 text-left">Tổng tiền</th>
                                <th class="py-2 px-4 text-left">Trạng thái</th>
                                <th class="py-2 px-4 text-left">Ngày đặt</th>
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

                            // Truy vấn dữ liệu
                            $sql = "SELECT * FROM orders";
                            $result = $conn->query($sql);

                            if ($result->num_rows > 0) {
                                // Hiển thị dữ liệu
                                while($row = $result->fetch_assoc()) {
                                    echo "<tr class='border-t border-gray-700'>";
                                    echo "<td class='py-2 px-4'>" . $row["order_id"] . "</td>";
                                    echo "<td class='py-2 px-4'>" . $row["customer_name"] . "</td>";
                                    echo "<td class='py-2 px-4'>" . $row["total_amount"] . " ₫</td>";
                                    echo "<td class='py-2 px-4'><span class='bg-" . getStatusColor($row["status"]) . "-500 text-white px-2 py-1 rounded'>" . $row["status"] . "</span></td>";
                                    echo "<td class='py-2 px-4'>" . $row["order_date"] . "</td>";
                                    echo "<td class='py-2 px-4 flex space-x-2'>";
                                    echo "<i class='fas fa-pen text-gray-400 hover:text-white cursor-pointer'></i>";
                                    echo "<i class='fas fa-trash text-red-500 hover:text-red-700 cursor-pointer'></i>";
                                    echo "<i class='fas fa-print text-gray-400 hover:text-white cursor-pointer'></i>";
                                    echo "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='6' class='py-2 px-4 text-center'>No orders found</td></tr>";
                            }

                            $conn->close();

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
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div id="orderModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center hidden">
        <div class="bg-gray-800 p-6 rounded-lg w-1/3">
            <h2 class="text-2xl font-bold mb-4">Thêm đơn hàng</h2>
            <form id="orderForm">
                <div class="mb-4">
                    <label for="orderId" class="block text-gray-400">Mã đơn hàng</label>
                    <input type="text" id="orderId" class="w-full bg-gray-700 text-white rounded px-4 py-2 focus:outline-none">
                </div>
                <div class="mb-4">
                    <label for="customerName" class="block text-gray-400">Khách hàng</label>
                    <input type="text" id="customerName" class="w-full bg-gray-700 text-white rounded px-4 py-2 focus:outline-none">
                </div>
                <div class="mb-4">
                    <label for="totalAmount" class="block text-gray-400">Tổng tiền</label>
                    <input type="text" id="totalAmount" class="w-full bg-gray-700 text-white rounded px-4 py-2 focus:outline-none">
                </div>
                <div class="mb-4">
                    <label for="status" class="block text-gray-400">Trạng thái</label>
                    <select id="status" class="w-full bg-gray-700 text-white rounded px-4 py-2 focus:outline-none">
                        <option value="Đã giao">Đã giao</option>
                        <option value="Đang xử lý">Đang xử lý</option>
                        <option value="Chờ xử lý">Chờ xử lý</option>
                        <option value="Đang giao">Đang giao</option>
                        <option value="Đã hủy">Đã hủy</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label for="orderDate" class="block text-gray-400">Ngày đặt</label>
                    <input type="datetime-local" id="orderDate" class="w-full bg-gray-700 text-white rounded px-4 py-2 focus:outline-none">
                </div>
                <div class="flex justify-end space-x-4">
                    <button type="button" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="closeModal()">Hủy</button>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Lưu</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal() {
            document.getElementById('orderModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('orderModal').classList.add('hidden');
        }

        document.getElementById('orderForm').addEventListener('submit', function(event) {
            event.preventDefault();
            // Thêm mã để lưu đơn hàng mới
            alert('Đơn hàng đã được thêm');
            closeModal();
        });

        function exportExcel() {
            window.location.href = 'export_excel.php';
        }

        function printList() {
            alert("In danh sách");
            // Thêm mã để in danh sách
        }

        function sendEmail() {
            alert("Gửi Email");
            // Thêm mã để gửi email
        }
    </script>
</body>
</html>