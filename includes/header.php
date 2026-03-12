<?php
$search = $search ?? '';
$category_id = $category_id ?? 0;
require_once __DIR__ . '/helper.php';
if (!defined('BASE_URL')) require_once __DIR__ . '/../config/app.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Cửa Hàng Giày Online</title>
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>/assets/favicon.png">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <?php echo $extra_styles ?? ''; ?>
</head>
<body>
    <nav class="navbar">
        <div class="container navbar-container">
            <div class="navbar-brand">
                <a href="<?= BASE_URL ?>/index.php">SHOES STORE</a>
            </div>
            <aside class="sidebars">
                <div class="filter-group">
                    <form method="GET" action="<?= BASE_URL ?>/user/products.php" class="search-form">
                        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Tìm kiếm giày...">
                        <input type="hidden" name="category" value="<?= $category_id ?? 0 ?>">
                        <button type="submit">Tìm</button>
                    </form>
                </div>
            </aside>
            <button class="navbar-toggle" aria-expanded="false" aria-controls="navbarMenu" aria-label="Mở menu">
                <i class="fa fa-bars"></i>
            </button>
            <ul id="navbarMenu" class="navbar-menu">
                <li><a href="<?= BASE_URL ?>/index.php"><i class="fa-solid fa-house"></i> Trang Chủ</a></li>
                <li><a href="<?= BASE_URL ?>/user/products.php"><i class="fa-solid fa-shoe-prints"></i> Sản Phẩm</a></li>
                <?php if (isLoggedIn()): ?>
                    <?php if (isAdmin()): ?>
                        <li><a href="<?= BASE_URL ?>/admin/index.php"><i class="fa-solid fa-gear"></i> Quản Lý</a></li>
                    <?php endif; ?>
                    <li><a href="<?= BASE_URL ?>/user/cart.php"><i class="fa-solid fa-cart-shopping"></i> Giỏ Hàng</a></li>
                    <li><a href="<?= BASE_URL ?>/user/orders.php"><i class="fa-solid fa-box"></i> Đơn Hàng</a></li>
                    <li><a href="<?= BASE_URL ?>/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Đăng Xuất</a></li>
                <?php else: ?>
                    <li><a href="<?= BASE_URL ?>/login.php"><i class="fa-solid fa-right-to-bracket"></i> Đăng Nhập</a></li>
                    <li><a href="<?= BASE_URL ?>/register.php"><i class="fa-solid fa-user-plus"></i> Đăng Ký</a></li>
                <?php endif; ?>
                <li><span><i class="fa-solid fa-user"></i> <?= htmlspecialchars($_SESSION['username'] ?? ''); ?></span></li>
            </ul>
        </div>
    </nav>
    <main class="container">
