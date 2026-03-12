<style>
.products-list .product-footer .btn.btn-outline { display:inline-block; background:transparent !important; color:#ee4d2d !important; border:2px solid #ee4d2d !important; }
.products-list .product-footer .btn.btn-outline:hover { background: linear-gradient(90deg,#ee4d2d,#ff7a53) !important; color:#fff !important; }
</style>
<div class="products-page">
    <aside class="sidebar">
        <h3>Lọc Giày</h3>
        <div class="filter-group">
            <label>Tìm kiếm</label>
            <form method="GET" class="search-form">
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="🔍 Tìm kiếm giày...">
                <input type="hidden" name="category" value="<?= $category_id ?>">
                <button type="submit">Tìm</button>
            </form>
        </div>
        <div class="filter-group">
            <label>Danh mục</label>
            <ul class="category-list">
                <li><a href="?search=<?= urlencode($search) ?>" class="<?= $category_id === 0 ? 'active' : '' ?>">Tất cả</a></li>
                <?php foreach ($categories as $cat): ?>
                    <li><a href="?category=<?= $cat['id'] ?>&search=<?= urlencode($search) ?>" class="<?= $category_id == $cat['id'] ? 'active' : '' ?>"><?= htmlspecialchars($cat['name']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </aside>
    <main class="products-list">
        <?php if (empty($products)): ?>
            <p class="no-products">Không tìm thấy sản phẩm.</p>
        <?php else: ?>
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <a class="product-image" href="<?= BASE_URL ?>/user/product-detail.php?id=<?= $product['id'] ?>">
                            <img src="<?= BASE_URL ?>/assets/images/<?= $product['image'] ?: 'anh1.jpg' ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                            <div class="price-badge"><?= number_format($product['price'], 0, ',', '.') ?> đ</div>
                        </a>
                        <div class="product-info">
                            <h3><?= htmlspecialchars($product['name']) ?></h3>
                            <p class="author"><?= htmlspecialchars($product['brand']) ?></p>
                            <?php if (($product['quantity'] ?? 0) > 0): ?><span class="stock-status">Còn hàng</span>
                            <?php else: ?><span class="stock-status out-of-stock">Hết hàng</span><?php endif; ?>
                        </div>
                        <div class="product-footer">
                            <div class="price"><?= number_format($product['price'], 0, ',', '.') ?> đ</div>
                            <a href="<?= BASE_URL ?>/user/product-detail.php?id=<?= $product['id'] ?>" class="btn btn-outline">Thêm vào giỏ</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php if ($total_pages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?><a class="page-btn" href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>&category=<?= $category_id ?>">← Trang trước</a><?php endif; ?>
                    <span class="current-page">Trang <?= $page ?> / <?= $total_pages ?></span>
                    <?php if ($page < $total_pages): ?><a class="page-btn" href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>&category=<?= $category_id ?>">Xem tiếp →</a><?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </main>
</div>
