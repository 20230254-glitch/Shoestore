<?php
$request_uri = $_SERVER['REQUEST_URI'];
$current_file = basename($_SERVER['PHP_SELF']);
if (!defined('BASE_URL')) require_once __DIR__ . '/../config/app.php';
?>
<div class="admin-sidebar">
    <h2>🔧 Quản Lý</h2>
    <nav class="admin-menu">
        <ul>
            <li>
                <a href="<?= BASE_URL ?>/admin/index.php" class="<?= (strpos($request_uri, '/admin/index.php') !== false && strpos($request_uri, '/articles') === false) ? 'admin-link active' : 'admin-link' ?>">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li>
                <a href="<?= BASE_URL ?>/admin/statistics.php" class="<?= strpos($request_uri, '/admin/statistics.php') !== false ? 'admin-link active' : 'admin-link' ?>">
                    <i class="fa-solid fa-chart-pie"></i>
                    <span>Thống Kê</span>
                </a>
            </li>

            <li>
                <a href="<?= BASE_URL ?>/admin/products.php" class="<?= strpos($request_uri, '/admin/products.php') !== false ? 'admin-link active' : 'admin-link' ?>">
                    <i class="fa-solid fa-shoe-prints"></i>
                    <span>Giày</span>
                </a>
            </li>

            <li>
                <a href="<?= BASE_URL ?>/admin/orders.php" class="<?= strpos($request_uri, '/admin/orders.php') !== false ? 'admin-link active' : 'admin-link' ?>">
                    <i class="fa-solid fa-receipt"></i>
                    <span>Đơn Hàng</span>
                </a>
            </li>

            <li>
                <a href="<?= BASE_URL ?>/admin/users.php" class="<?= strpos($request_uri, '/admin/users.php') !== false ? 'admin-link active' : 'admin-link' ?>">
                    <i class="fa-solid fa-users"></i>
                    <span>Người Dùng</span>
                </a>
            </li>

            <li>
                <a href="<?= BASE_URL ?>/admin/categories.php" class="<?= strpos($request_uri, '/admin/categories.php') !== false ? 'admin-link active' : 'admin-link' ?>">
                    <i class="fa-solid fa-list"></i>
                    <span>Danh Mục</span>
                </a>
            </li>

            <li>
                <a href="<?= BASE_URL ?>/admin/articles/index.php" class="<?= strpos($request_uri, '/admin/articles') !== false ? 'admin-link active' : 'admin-link' ?>">
                    <i class="fa-solid fa-newspaper"></i>
                    <span>Bài Viết</span>
                </a>
            </li>
        </ul>
    </nav>
</div>
