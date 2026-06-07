<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Product Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />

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
                <h1 class="text-3xl font-bold">Quản lý sản phẩm</h1>
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <input type="text" id="searchInput" placeholder="Tìm kiếm..." class="bg-gray-700 text-white py-2 px-4 rounded w-96">

                    </div>
                    <div class="flex space-x-2">
                        <button class="bg-blue-600 text-white px-4 py-2 rounded" onclick="openCreateModal()">+ Thêm mới</button>
                        <button class="bg-yellow-600 text-white px-4 py-2 rounded" onclick="printList()">+ In danh sách</button>
                        <a href="export_excel.php?table=products">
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
                    <h2 class="text-xl font-bold">Sản phẩm</h2>
                    <div class="flex items-center">

                    </div>
                    <div class="flex space-x-2">
                        <button onclick="searchOrders()" class="bg-orange-600 text-white px-4 py-2 rounded">+ Lọc Thông Tin</button>
                        <button onclick="reloadPage()" class="bg-red-700 text-white px-4 py-2 rounded">+ Tải Lại</button>
                    </div>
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
                            $dbname = "blog_dbb";

                            $conn = new mysqli($servername, $username, $password, $dbname);

                            // Kiểm tra kết nối
                            if ($conn->connect_error) {
                                die("Connection failed: " . $conn->connect_error);
                            }

                            // Thêm Khách Hàng Mới
                            if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["create"])) {
                                $name = $_POST["name"];
                                $category = $_POST["category"];
                                $price = $_POST["price"];
                                $stock = $_POST["stock"];
                                $status = $_POST["status"];
                                $image = $_FILES["image"]["name"];

                                // Upload image
                                if ($image) {
                                    $target_dir = "uploads/";
                                    $target_file = $target_dir . basename($image);
                                    move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
                                } else {
                                    $target_file = "";
                                }


                                $sql = "INSERT INTO products (name, category, price, stock, status, image) VALUES ('$name', '$category', '$price', '$stock', '$status', '$target_file')";

                                if ($conn->query($sql) === TRUE) {
                                    echo "<div class='bg-green-500 text-white p-2 rounded mb-4'>Thêm Sản Phẩm Thành Công</div>";
                                } else {
                                    echo "<div class='bg-red-500 text-white p-2 rounded mb-4'> Lỗi thêm sản phẩm: " . $conn->error . "</div>";
                                }
                            }

                            // Cập nhật sản phẩm  
                            if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update"])) {
                                $id = $_POST["id"];
                                $name = $_POST["name"];
                                $category = $_POST["category"];
                                $price = $_POST["price"];
                                $stock = $_POST["stock"];
                                $status = $_POST["status"];
                                $image = $_FILES["image"]["name"];

                                // Upload image
                                if ($image) {
                                    $target_dir = "uploads/";
                                    $target_file = $target_dir . basename($image);
                                    move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
                                } else {
                                    $target_file = $_POST["existing_image"];
                                }


                                $sql = "UPDATE products SET name='$name', category='$category', price='$price', stock='$stock', status='$status', image='$target_file' WHERE id=$id";

                                if ($conn->query($sql) === TRUE) {
                                    echo "<div class='bg-green-500 text-white p-2 rounded mb-4'>Cập Nhật Sản Phẩm Thành Công</div>";
                                } else {
                                    echo "<div class='bg-red-500 text-white p-2 rounded mb-4'>Lỗi Update thất bại: " . $conn->error . "</div>";
                                }
                            }

                            // Xóa bài viết
                            if (isset($_GET["delete"])) {
                                $id = $_GET["delete"];
                                $sql = "DELETE FROM products WHERE id=$id";

                                if ($conn->query($sql) === TRUE) {
                                    echo "<div class='bg-green-500 text-white p-2 rounded mb-4'>Xóa Sản Phẩm Thành Công</div>";
                                } else {
                                    echo "<div class='bg-red-500 text-white p-2 rounded mb-4'>Lỗi Xóa Sản PhẩmPhẩm: " . $conn->error . "</div>";
                                }
                            }

                            $search = isset($_GET['query']) ? $_GET['query'] : '';

                            // Truy vấn dữ liệu sản phẩm
                            $sql = "SELECT id, name, category, price, stock, status, image FROM products";

                            // Nếu có từ khóa tìm kiếm, thêm điều kiện vào truy vấn
                            if (!empty($search)) {
                                $sql .= " WHERE name LIKE '%$search%' 
              OR price LIKE '%$search%' 
              OR stock LIKE '%$search%' 
              OR status LIKE '%$search%'  
              OR category LIKE '%$search%'"; // Sửa 'categories.name' thành 'category' nếu cần
                            }

                            $result = $conn->query($sql);

                            if (!$result) {
                                die("Lỗi SQL: " . $conn->error);
                            }

                            if ($result->num_rows > 0) {
                                // Hiển thị dữ liệu sản phẩm
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr class='border-t border-gray-700'>
            <td class='py-2 px-4 flex items-center'>
                <img alt='{$row['name']} image' class='w-12 h-12 mr-2 rounded' src='{$row['image']}' width='40' height='40'/>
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
            <td class='py-2 px-4 flex space-x-4'>
                <a href='#' onclick='openEditModal(" . $row["id"] . ")'>
                    <i class='fas fa-pen text-gray-400 hover:text-white cursor-pointer mr-2'></i>
                </a>
                <a href='?delete=" . $row["id"] . "' onclick='return confirm(\"Bạn có chắc chắn muốn xóa sản phẩm này?\")'>
                    <i class='fas fa-trash text-red-600 hover:text-red-800 cursor-pointer mr-2'></i>
                </a>
            </td>
        </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5' class='py-2 px-4 text-center'>Không có sản phẩm nào</td></tr>";
                            }

                            // Đóng kết nối
                            $conn->close();
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- Tạo form -->
    <div id="createModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeCreateModal()">&times;</span>
            <h2 class="text-xl font-bold mb-4">Thêm Sản Phẩm</h2>
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2"> Tên Sản Phẩm</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="text" name="name" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Phân Loại</label>
                    <select class="bg-gray-700 text-white rounded-lg w-full p-2" type="text" name="category" required>
                        <option value="Thực phẩm">Thực phẩm</option>
                        <option value="Đồ uống">Đồ uống</option>
                        <option value="Hóa phẩm">Hóa phẩm</option>
                        <option value="Đồ gia dụng">Đồ gia dụng</option>
                        <option value="Đồ gia dụng">Đồ gia dụng</option>
                        <option value="Điện tử">Điện tử</option>
                        <option value="Đồ dùng học tập">Đồ dùng học tập</option>
                        <option value="Mỹ phẩm">Mỹ phẩm</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Giá Cả </label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="text" name="price" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Tồn Kho </label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="text" name="stock" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Trạng thái</label>
                    <select class="bg-gray-700 text-white rounded-lg w-full p-2" name="status" required>
                        <option value="Còn Hàng">Còn Hàng</option>
                        <option value="Hết Hàng">Hết Hàng</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Chọn Ảnh</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="file" name="image" required>
                </div>
                <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-full" type="submit" name="create">Tạo sản phẩm</button>
            </form>
        </div>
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
                    <label class="block text-gray-400 mb-2">Phân Loại</label>
                    <select class="bg-gray-700 text-white rounded-lg w-full p-2" name="category" id="edit-category" required>
                        <option value="Thực phẩm">Thực phẩm</option>
                        <option value="Đồ uống">Đồ uống</option>
                        <option value="Hóa phẩm">Hóa phẩm</option>
                        <option value="Đồ gia dụng">Đồ gia dụng</option>
                        <option value="Đồ gia dụng">Đồ gia dụng</option>
                        <option value="Điện tử">Điện tử</option>
                        <option value="Đồ dùng học tập">Đồ dùng học tập</option>
                        <option value="Mỹ phẩm">Mỹ phẩm</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Giá</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="text" name="price" id="edit-price" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Tồn kho</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="text" name="stock" id="edit-stock" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Trạng thái</label>
                    <select class="bg-gray-700 text-white rounded-lg w-full p-2" name="status" id="edit-status" required>
                        <option value="Còn Hàng">Còn Hàng</option>
                        <option value="Hết Hàng">Hết Hàng</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Hình ảnh</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="file" name="image">
                    <input type="hidden" name="existing_image" id="edit-existing_image">
                    <img id="edit-image-preview" src="" alt="Article Image" class="w-16 h-16 object-cover rounded mt-2">
                </div>
                <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-full" type="submit" name="update">Cập nhật</button>
            </form>
        </div>
    </div>


    

    <script>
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
            fetch(`get_data.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data && Object.keys(data).length > 0) {
                        // Điền thông tin vào các trường trong modal
                        document.getElementById("edit-id").value = data.id;
                        document.getElementById("edit-name").value = data.name;
                        document.getElementById("edit-category").value = data.category;
                        document.getElementById("edit-price").value = data.price;
                        document.getElementById("edit-stock").value = data.stock;
                        document.getElementById("edit-status").value = data.status;
                        document.getElementById("edit-existing_image").value = data.image;
                        document.getElementById("edit-image-preview").src = data.image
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

        // Hàm ẩn/hiện form tìm kiếm
        function toggleSearch() {
            const searchForm = document.getElementById('searchForm');
            searchForm.style.display = (searchForm.style.display === 'none') ? 'block' : 'none';
        }

        // Hàm tải lại trang
        function reloadPage() {
            window.location.href = window.location.pathname;
        }

        function searchOrders() {
            // Lấy giá trị từ ô nhập
            var query = document.getElementById('searchInput').value;

            // Chuyển hướng đến trang hiện tại với tham số tìm kiếm
            window.location.href = "?query=" + encodeURIComponent(query);
        }

        function reloadPage() {
            window.location.href = 'Products.php';
        }
    </script>
</body>

</html>