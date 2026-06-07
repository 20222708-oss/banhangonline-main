<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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
                <h1 class="text-2xl font-bold">Quản lý bài viết</h1>
                <div class="flex space-x-2">
                    <button class="bg-blue-600 text-white px-4 py-2 rounded" onclick="openAddArticleModal()"> + Viết bài mới</button>
                    <button class="bg-yellow-600 text-white px-4 py-2 rounded" onclick="printList()"> + In Danh Sách</button>
                    <a href="export_excel.php?table=articles">
                        <button class="bg-orange-600 text-white px-4 py-2 rounded"> + Xuất Báo Cáo</button>
                    </a>
                    <button class="bg-orange-600 text-white px-4 py-2 rounded"> + Báo Lỗi</button>
                </div>
            </div>
            <div class="bg-gray-800 p-4 rounded-lg">
                <h2 class="text-xl font-semibold mb-4">Bài viết</h2>
                <p class="text-gray-400 mb-6">Quản lý nội dung và bài viết trên website.</p>
                <div class="flex justify-between items-center mb-4">
                    <div class="flex items-center space-x-4">
                        <input type="text" id="searchInput" placeholder="Tìm kiếm..." class="bg-gray-700 text-white py-2 px-4 rounded w-96">
                        <button onclick="searchArticles()" class="bg-blue-600 text-white py-2 px-4 rounded">🔍 Tìm</button>
                    </div>
                    <div class="flex items-center space-x-4">
                        <button onclick="reloadPage()" class="bg-gray-600 text-white p-2 px-4 rounded">🔄 Tải lại</button>
                        <button class="bg-gray-600 text-white p-3 px-4 rounded"><i class="fas fa-search"></i></button>
                        <button class="bg-gray-600 text-white p-3 px-4 rounded"><i class="fas fa-bell"></i></button>
                    </div>
                </div>
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-gray-400">
                            <th class="py-2">Hình Ảnh</th>
                            <th class="py-2">Tiêu đề</th>
                            <th class="py-2">Danh mục</th>
                            <th class="py-2">Tác giả</th>
                            <th class="py-2">Trạng thái</th>
                            <th class="py-2">Ngày đăng</th>
                            <th class="py-2">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Kết nối đến cơ sở dữ liệu
                        $conn = new mysqli('localhost', 'root', '', 'blog_dbb');

                        // Kiểm tra kết nối
                        if ($conn->connect_error) {
                            die("Kết nối thất bại: " . $conn->connect_error);
                        }


                        // Cập nhật bài viết khi nhấn nút
                        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update"])) {
                            $id = $_POST["id"];
                            $title = $_POST["title"];
                            $author = $_POST["author"];
                            $category_id = $_POST["category_id"];
                            $content = $_POST["content"] ?? '';
                            $status = $_POST['status'];
                            $image = $_FILES["image"]["name"] ?? '';

                            // Kiểm tra nếu ID bị rỗng
                            if (empty($id)) {
                                die("Lỗi: ID bài viết không hợp lệ.");
                            }

                            // Xử lý tệp
                            if ($image) {
                                $target_dir = "uploads/"; // Đảm bảo đường dẫn đúng
                                $target_file = $target_dir . basename($image);

                                if (!move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                                    die("Lỗi tải file lên: " . $_FILES["image"]["error"]);
                                }
                                $image = $target_file;
                            } else {
                                $image = $_POST["existing_image"] ?? $image;
                            }

                            // Cập nhật dữ liệu vào database
                            $sql  = $conn->prepare("UPDATE articles SET title=?, author=?, category_id=?, content=?,status=?, image=? WHERE id=?");
                            $sql->bind_param("ssisssi", $title, $author, $category_id, $content,$status, $image, $id);

                            if ($sql->execute()) {
                                echo "<script>alert('Cập nhật bài viết thành công.'); window.location.href='articles_list.php';</script>";
                                exit;
                            } else {
                                echo "<div class='bg-red-500 text-white p-2 rounded mb-4'>Lỗi cập nhật: " . $sql->error . "</div>";
                            }

                            $sql->close();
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

                        // Lấy từ khóa tìm kiếm nếu có
                        $search = isset($_GET['query']) ? $_GET['query'] : '';

                        // Tạo câu truy vấn SQL
                        $sql = "SELECT articles.*, categories.name AS category_name 
                        FROM articles 
                        JOIN categories ON articles.category_id = categories.category_id";

                        if (!empty($search)) {
                            $sql .= " WHERE title LIKE '%$search%' 
                            OR author LIKE '%$search%' 
                            OR content LIKE '%$search%' 
                            OR status LIKE '%$search%' 
                            OR content LIKE '%$search%' 
                            OR categories.name LIKE '%$search%'";
                        }

                        $result = $conn->query($sql);

                        // Hiển thị dữ liệu
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr class='border-t border-gray-700'>";
                                echo "<td class='py-2 px-4 flex items-center'><img class='w-12 h-12 mr-2 rounded' src='{$row['image']}' width='40' height='40'/></td>";
                                echo "<td class='py-2'>" . $row["title"] . "</td>";
                                echo "<td class='py-2'>" . $row["category_name"] . "</td>";
                                echo "<td class='py-2'>" . $row["author"] . "</td>";
                                echo "<td class='py-2'><span class='bg-" . ($row["status"] == 'Đã đăng' ? 'green' : 'gray') . "-600 text-white py-1 px-2 rounded'>" . $row["status"] . "</span></td>";
                                echo "<td class='py-2'>" . ($row["publish_date"] ? date("d/m/Y", strtotime($row["publish_date"])) : 'Chưa đăng') . "</td>";
                                echo "<td class='py-2 px-3 flex space-x-2'>
                        <a href='#' onclick='openEditArticleModal(" . $row["id"] . ")'>
                            <i class='fas fa-pen text-gray-400 hover:text-white cursor-pointer mr-2'></i>
                        </a>
                        <a href='#' onclick='deleteArticle(" . $row["id"] . ")' class='text-red-600 hover:text-red-800 cursor-pointer mr-2'>
                            <i class='fas fa-trash'></i>
                        </a>
                        </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' class='py-2 text-center'>Không có bài viết nào</td></tr>";
                        }

                        // Đóng kết nối
                        $conn->close();
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Form tìm kiếm (ẩn mặc định) -->
    <div id="searchForm" style="display: none;" class="mb-4">
        <form action="" method="GET" class="flex space-x-2">
            <input type="text" name="query" placeholder="Nhập từ khóa tìm kiếm..." value="<?= htmlspecialchars($_GET['query'] ?? '') ?>" class="bg-gray-700 text-white rounded-lg p-2">
            <button type="submit" class="bg-blue-600 text-white p-2 rounded">Tìm</button>
        </form>
    </div>

    <!-- Form Thêm Bài Viết Mới -->
    <div id="addArticleModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeAddArticleModal()">&times;</span>
            <h2 class="text-xl font-bold mb-4">Thêm Bài Viết Mới</h2>
            <form action="add_article.php" method="POST" enctype="multipart/form-data">
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Tiêu đề</label>
                    <input type="text" name="title" placeholder="Tiêu đề" required class="bg-gray-700 text-white rounded-lg w-full p-2">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Tác giả</label>
                    <input type="text" name="author" placeholder="Tác giả" required class="bg-gray-700 text-white rounded-lg w-full p-2">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Danh mục</label>
                    <select name="category_id" required class="bg-gray-700 text-white rounded-lg w-full p-2">
                        <option value="1">Danh mục 1</option>
                        <option value="2">Danh mục 2</option>
                        <option value="1">Danh mục 1</option>
                        <option value="2">Danh mục 2</option>
                        <option value="1">Danh mục 1</option>
                        <option value="2">Danh mục 2</option>
                        <option value="1">Danh mục 1</option>
                        <option value="2">Danh mục 2</option>
                        <!-- Thêm các tùy chọn khác nếu cần -->
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Nội dung</label>
                    <textarea name="content" placeholder="Nội dung" required class="bg-gray-700 text-white rounded-lg w-full p-2"></textarea>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Hình ảnh</label>
                    <input type="file" name="image" accept="image/*" required class="bg-gray-700 text-white rounded-lg w-full p-2">
                </div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded">Thêm Bài Viết</button>
            </form>
        </div>
    </div>
    <!-- Modal Chỉnh Sửa Bài Viết -->
    <div id="editArticleModal" class="modal" style="display:none;">
        <div class="modal-content">
            <span class="close" onclick="closeEditArticleModal()">&times;</span>
            <h2 class="text-xl font-bold mb-4">Chỉnh Sửa Bài Viết</h2>
            <form action="" method="POST" enctype="multipart/form-data"> <!-- Đường dẫn đến edit_article.php -->
                <input type="hidden" name="id" id="edit-article-id"> <!-- Sử dụng id -->
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Tiêu đề</label>
                    <input type="text" name="title" id="edit-title" placeholder="Tiêu đề" required class="bg-gray-700 text-white rounded-lg w-full p-2" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Tác giả</label>
                    <input type="text" name="author" id="edit-author" placeholder="Tác giả" required class="bg-gray-700 text-white rounded-lg w-full p-2" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Danh mục</label>
                    <select name="category_id" id="edit-category-id" required class="bg-gray-700 text-white rounded-lg w-full p-2" required>
                        <option value="1">Danh mục 1</option>
                        <option value="2">Danh mục 2</option>
                        <option value="3">Danh mục 3</option>
                        <option value="1">Danh mục 1</option>
                        <option value="2">Danh mục 2</option>
                        <option value="3">Danh mục 3</option>
                        <option value="1">Danh mục 1</option>
                        <option value="2">Danh mục 2</option>
                        <option value="3">Danh mục 3</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Nội dung</label>
                    <textarea name="content" id="edit-content" placeholder="Nội dung" required class="bg-gray-700 text-white rounded-lg w-full p-2"></textarea>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Trạng Thái</label>
                    <select name="status" id="edit-status" required class="bg-gray-700 text-white rounded-lg w-full p-2">
                        <option value="Đã đăng">Đã Đăng</option>
                        <option value="Nháp">Nháp</option>
                     
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Hình ảnh</label>
                    <input class="bg-gray-700 text-white rounded-lg w-full p-2" type="file" name="image">
                    <input type="hidden" name="existing_image" id="edit-existing_image">
                    <img id="edit-image-preview" src="" alt="Article Image" class="w-16 h-16 object-cover rounded mt-2">
                </div>
                <button type="submit" name="update" class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded">Cập Nhật Bài Viết</button>
            </form>
        </div>
    </div>

    <script>
        function openEditArticleModal(id) {
            // Gọi API để lấy thông tin bài viết
            fetch(`art/get_article.php?id=${id}`) // Đảm bảo đường dẫn đúng
                .then(response => response.json())
                .then(data => {
                    if (data) {
                        document.getElementById("edit-article-id").value = data.id; // Sử dụng id
                        document.getElementById("edit-title").value = data.title;
                        document.getElementById("edit-author").value = data.author;
                        document.getElementById("edit-category-id").value = data.category_id;
                        document.getElementById("edit-content").value = data.content;
                        document.getElementById("edit-status").value = data.status;
                        document.getElementById("edit-existing_image").value = data.image;
                        document.getElementById("edit-image-preview").src = data.image
                        document.getElementById("editArticleModal").style.display = "block"; // Mở modal
                    } else {
                        console.error('No data found for the given article_id');
                    }
                })
                .catch(error => console.error('Error fetching article:', error));
        }

        function closeEditArticleModal() {
            document.getElementById("editArticleModal").style.display = "none"; // Đóng modal
        }


        function deleteArticle(id) { // Thay đổi từ articleId thành id
            if (confirm("Bạn có chắc chắn muốn xóa bài viết này?")) {
                fetch(`art/delete_article.php?id=${id}`) // Sử dụng id
                    .then(response => {
                        if (response.ok) {
                            location.reload(); // Làm mới trang sau khi xóa thành công
                        } else {
                            alert("Đã Xóa Bài Viết.");
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert("Đã xảy ra lỗi khi xóa bài viết.");
                    });
            }
        }


        function openAddArticleModal() {
            document.getElementById("addArticleModal").style.display = "block"; // Mở modal thêm bài viết
        }


        function closeAddArticleModal() {
            document.getElementById("addArticleModal").style.display = "none"; // Đóng modal
        }


        window.onclick = function(event) {
            var modal = document.getElementById("editArticleModal");
            if (event.target == modal) {
                closeCreateModal();
            }
        }

        function printList() {
            window.print();
        }

        window.onclick = function(event) {
            var modal = document.getElementById("addArticleModal");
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

        function searchArticles() {
            const query = document.getElementById("searchInput").value;
            window.location.href = `articles.php?query=${encodeURIComponent(query)}`;
        }

        function reloadPage() {
            window.location.href = 'articles.php';
        }
    </script>

</body>

</html>