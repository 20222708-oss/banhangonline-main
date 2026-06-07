<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Payments</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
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
                <a href="#" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-box mr-3"></i> Products
                </a>
                <a href="#" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-shopping-cart mr-3"></i> Orders
                </a>
                <a href="#" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-users mr-3"></i> Customers
                </a>
                <a href="#" class="flex items-center p-2 text-gray-400 bg-gray-700 text-white rounded">
                    <i class="fas fa-credit-card mr-3"></i> Payments
                </a>
                <div class="text-gray-500 mt-4 mb-2">CONTENT</div>
                <a href="#" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-file-alt mr-3"></i> Articles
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
                <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center mr-3">A</div>
                <div>
                    <div class="font-bold">Admin User</div>
                    <div class="text-sm">admin@example.com</div>
                </div>
            </div>
        </div>
        <!-- Main Content -->
        <div class="flex-1 p-6">
            <div class="text-2xl font-bold mb-4">Quản lý thanh toán</div>
            <div class="text-lg font-semibold mb-2">Thanh toán</div>
            <div class="text-gray-400 mb-6">Quản lý các giao dịch thanh toán của cửa hàng.</div>
            <div class="flex justify-between items-center mb-4">
                <div class="relative">
                    <input type="text" placeholder="Tìm kiếm..." class="bg-gray-800 text-gray-400 rounded-full pl-10 pr-4 py-2 focus:outline-none">
                    <i class="fas fa-search absolute left-3 top-2.5 text-gray-400"></i>
                </div>
                <button class="bg-gray-700 text-white px-4 py-2 rounded-full flex items-center">
                    <i class="fas fa-file-export mr-2"></i> Xuất báo cáo
                </button>
            </div>
            <div class="bg-gray-800 rounded-lg overflow-hidden">
                <table class="min-w-full text-left">
                    <thead class="bg-gray-700">
                        <tr>
                            <th class="py-3 px-4">Mã đơn hàng</th>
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
                        $dbname = "blog_db";

                        $conn = new mysqli($servername, $username, $password, $dbname);

                        // Kiểm tra kết nối
                        if ($conn->connect_error) {
                            die("Kết nối thất bại: " . $conn->connect_error);
                        }

                        // Truy vấn dữ liệu
                        $sql = "SELECT 
                            p.order_id, 
                            c.name AS customer_name, 
                            p.amount,
                            p.payment_method, 
                            p.status,
                            p.payment_date
                        FROM payments p
                        JOIN orders o ON p.order_id = o.order_id
                        JOIN customers c ON o.customer_id = c.customer_id
                        ORDER BY p.payment_date DESC
                        LIMIT 10;";


                        $result = $conn->query($sql);

                        if (!$result) {
                            die("Lỗi SQL: " . $conn->error);
                        }

                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo "<tr class='border-b border-gray-700'>";
                                echo "<td class='py-3 px-4'>" . $row["order_id"] . "</td>";
                                echo "<td class='py-3 px-4'>" . $row["customer_name"] . "</td>";
                                echo "<td class='py-3 px-4'>" . number_format($row["amount"], 0, ',', '.') . " ₫</td>";
                                echo "<td class='py-3 px-4'>" . $row["payment_method"] . "</td>";
                                echo "<td class='py-3 px-4'><span class='bg-" . 
                                    ($row["status"] == "Hoàn thành" ? "green" : ($row["status"] == "Chờ xử lý" ? "yellow" : "brown")) . 
                                    "-600 text-white px-2 py-1 rounded-full text-sm'>" . $row["status"] . "</span></td>";
                                echo "<td class='py-3 px-4'>" . date('d/m/Y H:i', strtotime($row["payment_date"])) . "</td>";
                                echo "<td class='py-3 px-4 flex space-x-2'>";
                                echo "<i class='fas fa-pen text-gray-400 hover:text-white cursor-pointer'></i>";
                                echo "<i class='fas fa-trash text-red-500 hover:text-red-700 cursor-pointer'></i>";
                                echo "<i class='fas fa-print text-gray-400 hover:text-white cursor-pointer'></i>";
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
</body>
</html>