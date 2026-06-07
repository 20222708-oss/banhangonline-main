<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập / Đăng Ký</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <div class="container">
        <!-- Cột bên trái chứa hình ảnh -->
        <div class="left">
            <img src="login-image.jpg" alt="Hình ảnh đăng nhập">
        </div>

        <!-- Cột bên phải chứa form đăng nhập -->
        <div class="right">
            <h2>Đăng Nhập</h2>
            <form action="Login.php" method="POST">
                <div class="input-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Nhập email của bạn" required>
                </div>
                <div class="input-group">
                    <label>Mật khẩu</label>
                    <input type="password" name="password" placeholder="Nhập mật khẩu" required>
                </div>
                <button type="submit" class="btn">Đăng Nhập</button>
                <p class="switch">Chưa có tài khoản? <a href="register.html">Đăng ký ngay</a></p>
            </form>
        </div>
    </div>

</body>
</html>
