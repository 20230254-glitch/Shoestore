<div class="hero-slider">
    <div class="slide active" style="background-image: url('<?= BASE_URL ?>/assets/images/1.jpg');">
        <div class="hero-content">
            <h1>Cửa Hàng Giày Online</h1>
            <p>Khám phá những mẫu giày mới nhất 2025</p>
            <a href="<?= BASE_URL ?>/user/products.php" class="btn btn-primary">Xem Sản Phẩm</a>
        </div>
    </div>
    <div class="slide" style="background-image: url('<?= BASE_URL ?>/assets/images/2.jpg');">
        <div class="hero-content">
            <h1>Sale Lớn Cuối Tháng</h1>
            <p>Giảm giá đến 50% cho nhiều mẫu hot</p>
            <a href="<?= BASE_URL ?>/user/products.php" class="btn btn-primary">Mua Ngay</a>
        </div>
    </div>
    <div class="slide" style="background-image: url('<?= BASE_URL ?>/assets/images/3.jpg');">
        <div class="hero-content">
            <h1>Giày Chính Hãng</h1>
            <p>Cam kết 100% chất lượng – đổi trả dễ dàng</p>
            <a href="<?= BASE_URL ?>/user/products.php" class="btn btn-primary">Khám Phá</a>
        </div>
    </div>
</div>

<section class="home-categories">
    <h2>Danh Mục Nổi Bật</h2>
    <div class="category-grid">
        <a href="<?= BASE_URL ?>/user/products.php?category=1" class="category-card">
            <img src="<?= BASE_URL ?>/assets/images/4.jpg" alt=""><span>Giày Nam</span>
        </a>
        <a href="<?= BASE_URL ?>/user/products.php?category=2" class="category-card">
            <img src="<?= BASE_URL ?>/assets/images/5.jpg" alt=""><span>Giày Nữ</span>
        </a>
        <a href="<?= BASE_URL ?>/user/products.php?category=3" class="category-card">
            <img src="<?= BASE_URL ?>/assets/images/6.jpg" alt=""><span>Giày Thể Thao</span>
        </a>
        <a href="<?= BASE_URL ?>/user/products.php?category=4" class="category-card">
            <img src="<?= BASE_URL ?>/assets/images/7.jpg" alt=""><span>Giày Công Sở</span>
        </a>
    </div>
</section>

<section class="products-section">
    <h2>Giày Nổi Bật</h2>
    <div class="products-grid">
        <?php foreach ($products as $product): ?>
            <div class="product-card">
                <a class="product-image" href="<?= BASE_URL ?>/user/product-detail.php?id=<?= $product['id'] ?>">
                    <?php if (!empty($product['image'])): ?>
                        <img src="<?= BASE_URL ?>/assets/images/<?= $product['image'] ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                    <?php else: ?>
                        <img src="<?= BASE_URL ?>/assets/images/ảnh1.jpg" alt="Giày">
                    <?php endif; ?>
                    <div class="price-badge"><?= number_format($product['price'], 0, ',', '.') ?> đ</div>
                </a>
                <div class="product-info">
                    <h3><?= htmlspecialchars($product['name']) ?></h3>
                    <p class="author"><?= htmlspecialchars($product['brand']) ?></p>
                </div>
                <div class="product-footer">
                    <a href="<?= BASE_URL ?>/user/product-detail.php?id=<?= $product['id'] ?>" class="btn btn-outline">Thêm vào giỏ</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="home-banner">
    <div class="banner-content">
        <h2>🔥 SALE CUỐI MÙA 🔥</h2>
        <p>Giảm đến <strong>50%</strong> cho nhiều mẫu giày hot</p>
        <a href="<?= BASE_URL ?>/user/products.php" class="btn btn-primary">Xem Ngay</a>
    </div>
</section>

<section class="home-articles-cta">
    <h2>📚 Góc Bài Viết & Tin Tức</h2>
    <p>Cập nhật xu hướng giày mới, mẹo chọn size, cách bảo quản giày</p>
    <a href="<?= BASE_URL ?>/user/article.php" class="btn btn-outline">Xem Bài Viết</a>
</section>

<section class="why-us">
    <h2>Tại Sao Chọn Cửa Hàng Chúng Tôi?</h2>
    <div class="why-grid">
        <div class="why-item"><h3>👟 Giày Chính Hãng</h3><p>Cam kết 100% hàng chính hãng, đầy đủ bảo hành.</p></div>
        <div class="why-item"><h3>🚚 Giao Hàng Nhanh</h3><p>Giao hàng toàn quốc, nhận hàng – thanh toán.</p></div>
        <div class="why-item"><h3>💰 Giá Tốt</h3><p>Giá cạnh tranh, nhiều chương trình khuyến mãi.</p></div>
        <div class="why-item"><h3>🔄 Đổi Trả Dễ Dàng</h3><p>Đổi trả trong 7 ngày nếu sản phẩm lỗi.</p></div>
    </div>
</section>
