<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Product Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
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
                <a href="#" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-credit-card mr-3"></i> Payments
                </a>
                <div class="text-gray-400 uppercase text-xs mt-4 mb-2">Content</div>
                <a href="#" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-newspaper mr-3"></i> Articles
                </a>
                <a href="#" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
                    <i class="fas fa-star mr-3"></i> Reviews
                </a>
                <div class="text-gray-400 uppercase text-xs mt-4 mb-2">Admin</div>
                <a href="#" class="flex items-center p-2 text-gray-400 hover:bg-gray-700 hover:text-white rounded">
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
            <h1 class="text-3xl font-bold">Quản lý sản phẩm</h1>
            <div class="flex items-center">
                <input class="bg-gray-800 text-white p-2 rounded mr-4" placeholder="Search..." type="text"/>
                <i class="fas fa-search text-gray-400"></i>
            </div>
        </div>
        <div class="bg-gray-800 p-4 rounded-lg">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold">Sản phẩm</h2>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">+ Thêm mới</button>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-gray-800">
                    <thead>
                    <tr class="text-left text-gray-400">
                        <th class="py-2 px-4">Sản phẩm</th>
                        <th class="py-2 px-4">Giá</th>
                        <th class="py-2 px-4">Tồn kho</th>
                        <th class="py-2 px-4">Trạng thái</th>
                        <th class="py-2 px-4">Thao tác</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    // Kết nối đến cơ sở dữ liệu
                    $servername = "localhost";
                    $username = "root";
                    $password = "";
                    $dbname = "blog_db";

                    $conn = new mysqli($servername, $username, $password, $dbname);

                    // Kiểm tra kết nối
                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }

                    // Truy vấn dữ liệu sản phẩm
                    $sql = "SELECT name, category, price, stock, status, image FROM products";
                    $result = $conn->query($sql);
                    
                    if (!$result) {
                        die("Lỗi SQL: " . $conn->error);
                    }

                    if ($result->num_rows > 0) {
                        // Hiển thị dữ liệu sản phẩm
                        while($row = $result->fetch_assoc()) {
                            echo "<tr class='border-t border-gray-700'>
                                    <td class='py-2 px-4 flex items-center'>
                                        <img alt='{$row['name']} image' class='w-10 h-10 mr-2' src='{$row['image']}' width='40' height='40'/>
                                        <div>
                                            <div>{$row['name']}</div>
                                            <div class='text-gray-400 text-sm'>{$row['category']}</div>
                                        </div>
                                    </td>
                                    <td class='py-2 px-4'>{$row['price']} ₫</td>
                                    <td class='py-2 px-4'>{$row['stock']}</td>
                                    <td class='py-2 px-4'>
                                        <span class='bg-green-600 text-white px-2 py-1 rounded'>{$row['status']}</span>
                                    </td>
                                    <td class='py-2 px-4 flex items-center'>
                                        <i class='fas fa-pen text-gray-400 hover:text-white cursor-pointer mr-2'></i>
                                        <i class='fas fa-trash text-red-600 hover:text-red-800 cursor-pointer mr-2'></i>
                                        <i class='fas fa-print text-gray-400 hover:text-white cursor-pointer'></i>
                                    </td>
                                </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' class='py-2 px-4 text-center'>Không có sản phẩm nào</td></tr>";
                    }

                    $conn->close();
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>