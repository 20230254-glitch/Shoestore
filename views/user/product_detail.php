<div style="margin-bottom:10px;">
    <a href="javascript:history.back()" class="back-link" 
    style="display:inline-flex;align-items:center;gap:4px;color:#333;text-decoration:none;">
        <span style="font-size:18px;">←</span>
        <span>Quay lại</span>
    </a>
</div>
<div class="product-wrap">
    <div class="product-media">
        <div class="media-frame">
            <img src="<?= BASE_URL ?>/assets/images/<?= $product['image'] ?: '1.jpg' ?>" alt="<?= htmlspecialchars($product['name']) ?>">
        </div>
    </div>
    <div class="product-detail-info">
        <h1><?= htmlspecialchars($product['name']) ?></h1>
        <div>Thương hiệu: <b><?= $product['brand'] ?></b></div>
        <div class="rating">⭐ <?= $rating['avg_star'] ?? 0 ?>/5 (<?= $rating['total'] ?? 0 ?> đánh giá)</div>
        <div class="price"><?= number_format($product['price']) ?> đ</div>
        <div style="margin-top:8px;">
            <?php if ($available_stock > 0): ?><strong>Còn hàng:</strong> <?= $available_stock ?> sản phẩm
            <?php else: ?><strong style="color:#c33;">Hết hàng</strong><?php endif; ?>
        </div>
        <?php if ($message): ?><div style="margin-top:8px;"><?= $message ?></div><?php endif; ?>
        <form method="POST">
            <p>Size</p>
            <div class="option-group">
                <?php foreach ($sizes as $s): ?><button type="button" class="option-btn size-btn" data-value="<?= $s['size'] ?>"><?= $s['size'] ?></button><?php endforeach; ?>
            </div>
            <input type="hidden" name="size" id="size">
            <p>Màu</p>
            <div class="option-group">
                <?php foreach ($colors as $c): ?><button type="button" class="option-btn color-btn" data-value="<?= $c['color'] ?>"><?= $c['color'] ?></button><?php endforeach; ?>
            </div>
            <input type="hidden" name="color" id="color">
            <div class="quantity-control">
                <label>Số lượng</label>
                <div class="qty-row">
                    <button type="button" class="qty-btn qty-decrease">−</button>
                    <input type="number" name="quantity" value="1" min="1" max="<?= $available_stock ?>" class="quantity-input">
                    <button type="button" class="qty-btn qty-increase">+</button>
                </div>
            </div>
            <br>
            <div>
                <button type="submit" class="btn-add-cart btn btn-primary" <?= $available_stock <= 0 ? 'disabled' : '' ?>><i>🛒</i> Thêm vào giỏ hàng</button>
                <button type="submit" name="checkout_now" value="1" class="btn-checkout-now btn btn-success" <?= $available_stock <= 0 ? 'disabled' : '' ?>><i>💳</i> Thanh toán</button>
            </div>
        </form>
    </div>
</div>
<div class="product-description" style="margin-top:18px;">
    <h1 style="font-size:40px;color:#3498db;font-weight:bold;margin-bottom:10px;">Mô tả sản phẩm</h1>
    <div 
    style="background:#fff;color:#111;padding:12px;border:1px solid #ddd;border-radius:6px;">
        <div class="rendered-content" style="margin-top:8px;"><?= $product['description'] ?? '' ?></div>
    </div>
</div>
<script>
document.addEventListener('click', function(e){
    if (!e.target) return;
    if (e.target.classList.contains('qty-decrease') || e.target.classList.contains('qty-increase')) {
        var row = e.target.closest('.qty-row');
        if (!row) return;
        var input = row.querySelector('.quantity-input');
        var min = parseInt(input.getAttribute('min')||1,10) || 1;
        var max = parseInt(input.getAttribute('max')||Infinity,10) || Infinity;
        var val = parseInt(input.value||0,10) || 0;
        if (e.target.classList.contains('qty-decrease')) val = Math.max(min, val - 1);
        else val = Math.min(max, val + 1);
        input.value = val;
    }
});
</script>
