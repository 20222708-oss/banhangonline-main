<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>
        Dashboard
    </title>
    <script src="https://cdn.tailwindcss.com">
    </script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body class="bg-gray-900 text-white">
    <?php
    // Kết nối cơ sở dữ liệu
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "blog_dbb";

    $conn = new mysqli($servername, $username, $password, $dbname);

    // Kiểm tra kết nối
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Khởi tạo biến
    $total_revenue = 0;
    $orders = 0;
    $customers = 0;
    $products = 0;

    // Truy vấn tổng doanh thu
    $sql = "SELECT SUM(amount) as total_revenue FROM payments WHERE status = 'Hoàn thành'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $total_revenue = $row['total_revenue'] ?? 0;
    }


    // Truy vấn tổng đơn hàng
    $sql = "SELECT COUNT(*) as total_orders FROM orders";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $orders = $row['total_orders'] ?? 0;
    }

    // Truy vấn tổng khách hàng
    $sql = "SELECT COUNT(*) as total_customers FROM customers";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $customers = $row['total_customers'] ?? 0;
    }

    // Truy vấn tổng sản phẩm
    $sql = "SELECT COUNT(*) as total_products FROM products";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $products = $row['total_products'] ?? 0;
    }

    // Đóng kết nối
    $conn->close();
    ?>

    <div class="flex">
        <!-- Sidebar -->
        <div class="w-64 bg-gray-800 h-screen flex flex-col p-4">
            <div class="text-2xl font-bold mb-6">Admin</div>
            <nav class="space-y-2 flex-1">
                <a href="dasbard.php" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-tachometer-alt mr-3"></i> Dashboard
                </a>
                <div class="text-gray-400 uppercase text-xs mt-4 mb-2">Management</div>
                <a href="../Products.php" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-box mr-3"></i> Products
                </a>
                <a href="../orders.php" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-shopping-cart mr-3"></i> Orders
                </a>
                <a href="../Customers.php" class="flex items-center p-2 text-white bg-gray-700 rounded">
                    <i class="fas fa-users mr-3"></i> Customers
                </a>
                <a href="../Payment.php" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-credit-card mr-3"></i> Payments
                </a>
                <div class="text-gray-400 uppercase text-xs mt-4 mb-2">Content</div>
                <a href="../Articles.php" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-newspaper mr-3"></i> Articles
                </a>
                <a href="#" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-star mr-3"></i> Reviews
                </a>
                <div class="text-gray-400 uppercase text-xs mt-4 mb-2">Admin</div>
                <a href="../Employees.php" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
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
                <h1 class="text-3xl font-bold">
                    Bộ điều khiển
                </h1>
                <div class="relative">
                    <input class="bg-gray-800 text-gray-400 rounded-full pl-10 pr-4 py-2 focus:outline-none" placeholder="Search..." type="text" />
                    <i class="fas fa-search absolute left-3 top-2.5 text-gray-400">
                    </i>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                <div class="bg-blue-800 p-4 rounded-lg">
                    <div class="text-gray-400">
                        Tổng doanh thu
                    </div>
                    <div class="text-3xl font-bold">
                        <?php echo   number_format($total_revenue, 2) . "VND"; ?>
                    </div>
                    <div class="text-green-500">
                        ↑ 12.5% hơn tháng trước
                    </div>
                </div>
                <div class="bg-purple-800 p-4 rounded-lg">
                    <div class="text-gray-400">
                        Đơn hàng
                    </div>
                    <div class="text-3xl font-bold">
                        <?php echo $orders; ?>
                    </div>
                    <div class="text-green-500">
                        ↑ 8.2% hơn tháng trước
                    </div>
                </div>
                <div class="bg-orange-800 p-4 rounded-lg">
                    <div class="text-gray-400">
                        Khách hàng
                    </div>
                    <div class="text-3xl font-bold">
                        <?php echo $customers; ?>
                    </div>
                    <div class="text-green-500">
                        ↑ 15.3% hơn tháng trước
                    </div>
                </div>
                <div class="bg-green-800 p-4 rounded-lg">
                    <div class="text-gray-400">
                        Sản phẩm
                    </div>
                    <div class="text-3xl font-bold">
                        <?php echo $products; ?>
                    </div>
                    <div class="text-red-500">
                        ↓ 2.1% hơn tháng trước
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-2 lg:grid-cols-2 gap-4">
                <div class="bg-gray-800 p-4 rounded-lg">
                    <div class="flex justify-between items-center mb-2">
                        <div class="text-gray-400">Báo cáo doanh thu</div>
                        <div class="flex space-x-2">
                            <button onclick="loadCharts('day')" class="bg-gray-700 text-white px-2 py-1 rounded-full">Ngày</button>
                            <button onclick="loadCharts('week')" class="bg-gray-700 text-white px-2 py-1 rounded-full">Tuần</button>
                            <button onclick="loadCharts('month')" class="bg-gray-700 text-white px-2 py-1 rounded-full">Tháng</button>
                            <button onclick="loadCharts('year')" class="bg-blue-600 text-white px-2 py-1 rounded-full">Năm</button>
                        </div>
                    </div>
                    <div class="chart-container">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>

                <div class="bg-gray-800 p-2 rounded-lg w-4/5  h-200">
                    <div class="text-gray-100 mb-4">Trạng thái đơn hàng</div>
                    <canvas id="orderStatusChart" class= " w-1/2  h-100"></canvas>
                </div>
            </div>


        </div>
    </div>

    <script src="chart.js" defer></script>

</body>

</html>