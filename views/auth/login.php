<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập - Cửa Hàng Giày Online</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-box">
            <h1>👠 Đăng Nhập</h1>
            <?php if (!empty($error)): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
            <form method="POST" class="form">
                <div class="form-group">
                    <label for="username">Tên Đăng Nhập:</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="password">Mật Khẩu:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary">Đăng Nhập</button>
            </form>
            <p class="auth-link">Chưa có tài khoản? <a href="<?= BASE_URL ?>/register.php">Đăng ký tại đây</a></p>
            <div class="test-credentials">
                <p><strong>Tài khoản thử nghiệm:</strong></p>
                <p>Admin: username: <code>admin</code> | password: <code>123456</code></p>
                <p>User: username: <code>user1</code> | password: <code>123456</code></p>
            </div>
        </div>
    </div>
</body>
</html>
