<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Ký - Cửa Hàng Giày Online</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-box">
            <h1>👠 Đăng Ký Tài Khoản</h1>
            <?php if (!empty($error)): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
            <?php if (!empty($success)): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
            <form method="POST" class="form">
                <div class="form-group"><label for="full_name">Họ Tên:</label><input type="text" id="full_name" name="full_name" required></div>
                <div class="form-group"><label for="email">Email:</label><input type="email" id="email" name="email" required></div>
                <div class="form-group"><label for="username">Tên Đăng Nhập:</label><input type="text" id="username" name="username" required></div>
                <div class="form-group"><label for="password">Mật Khẩu:</label><input type="password" id="password" name="password" required></div>
                <div class="form-group"><label for="password_confirm">Xác Nhận Mật Khẩu:</label><input type="password" id="password_confirm" name="password_confirm" required></div>
                <button type="submit" class="btn btn-primary">Đăng Ký</button>
            </form>
            <p class="auth-link">Đã có tài khoản? <a href="<?= BASE_URL ?>/login.php">Đăng nhập tại đây</a></p>
        </div>
    </div>
</body>
</html>
