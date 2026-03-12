<div class="admin-container">
    <div class="admin-sidebar">
        <h2>🔧 Quản Lý</h2>
        <nav class="admin-menu">
            <ul>
                <li><a href="<?= BASE_URL ?>/admin/index.php" class="admin-link active"><i class="fa-solid fa-chart-line"></i><span>Dashboard</span></a></li>
                <li><a href="<?= BASE_URL ?>/admin/statistics.php" class="admin-link"><i class="fa-solid fa-chart-pie"></i><span>Thống Kê</span></a></li>
                <li><a href="<?= BASE_URL ?>/admin/products.php" class="admin-link"><i class="fa-solid fa-shoe-prints"></i><span>Giày</span></a></li>
                <li><a href="<?= BASE_URL ?>/admin/orders.php" class="admin-link"><i class="fa-solid fa-receipt"></i><span>Đơn Hàng</span></a></li>
                <li><a href="<?= BASE_URL ?>/admin/users.php" class="admin-link"><i class="fa-solid fa-users"></i><span>Người Dùng</span></a></li>
                <li><a href="<?= BASE_URL ?>/admin/categories.php" class="admin-link"><i class="fa-solid fa-list"></i><span>Danh Mục</span></a></li>
                <li><a href="<?= BASE_URL ?>/admin/articles/index.php" class="admin-link"><i class="fa-solid fa-newspaper"></i><span>Bài Viết</span></a></li>
        </nav>
    </div>
    <div class="admin-content">
        <h1>Dashboard</h1>
        <div class="stats-grid">
            <div class="stat-card"><h3>Tổng Người Dùng</h3><p class="stat-number"><?= $total_users ?></p></div>
            <div class="stat-card"><h3>Tổng Sản Phẩm</h3><p class="stat-number"><?= $total_products ?></p></div>
            <div class="stat-card"><h3>Tổng Đơn Hàng</h3><p class="stat-number"><?= $total_orders ?></p></div>
            <div class="stat-card"><h3>Doanh Thu</h3><p class="stat-number"><?= number_format($total_revenue, 0, ',', '.') ?> đ</p></div>
        </div>
        <div class="admin-links">
            <a href="<?= BASE_URL ?>/admin/statistics.php" class="btn btn-primary">Xem Chi Tiết Thống Kê</a>
            <a href="<?= BASE_URL ?>/admin/products.php" class="btn btn-primary">Quản Lý Sản Phẩm</a>
            <a href="<?= BASE_URL ?>/admin/orders.php" class="btn btn-primary">Quản Lý Đơn Hàng</a>
            <a href="<?= BASE_URL ?>/admin/users.php" class="btn btn-primary">Quản Lý Người Dùng</a>
        </div>
    </div>
</div>
