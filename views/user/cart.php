<div class="cart-container">
    <h1>🛒 Giỏ Hàng</h1>
    <?php if (empty($cart_items)): ?>
        <p class="empty-cart">Giỏ hàng của bạn trống</p>
        <a href="<?= BASE_URL ?>/user/products.php" class="btn btn-primary">Tiếp tục mua sắm</a>
        <div style="margin-bottom:10px;">
                <a href="javascript:history.back()" class="back-link" 
                style="display:inline-flex;align-items:center;gap:4px;color:#333;text-decoration:none;">
                <span style="font-size:18px;">←</span>
                <span>Quay lại</span>
                </a>
            </div>
    <?php else: ?>
        <form method="POST" action="<?= BASE_URL ?>/user/checkout.php">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th><input type="checkbox" id="select_all" onclick="document.querySelectorAll('input[name=\'selected_keys[]\']').forEach(cb=>cb.checked=this.checked)"></th>
                        <th>Sản phẩm</th><th>Size</th><th>Màu</th><th>Giá</th><th>Số lượng</th><th>Thành tiền</th><th>Xóa</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_items as $key => $item): ?>
                        <?php
                        $stmt = $conn->prepare("SELECT name, price FROM products WHERE id = ?");
                        $stmt->bind_param("i", $item['product_id']);
                        $stmt->execute();
                        $product = $stmt->get_result()->fetch_assoc();
                        $stmt->close();
                        if (!$product) continue;
                        $subtotal = $product['price'] * $item['quantity'];
                        $total_price += $subtotal;
                        ?>
                        <tr>
                            <td><input type="checkbox" name="selected_keys[]" value="<?= htmlspecialchars($key) ?>"></td>
                            <td><?= htmlspecialchars($product['name']) ?></td>
                            <td><?= htmlspecialchars($item['size']) ?></td>
                            <td><?= htmlspecialchars($item['color']) ?></td>
                            <td><?= number_format($product['price'], 0, ',', '.') ?> đ</td>
                            <td><?= $item['quantity'] ?></td>
                            <td><?= number_format($subtotal, 0, ',', '.') ?> đ</td>
                            <td><a href="<?= BASE_URL ?>/user/remove_from_cart.php?key=<?= urlencode($key) ?>" class="btn btn-small btn-danger">X</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="cart-summary">
                <h3>Tổng tiền: <strong><?= number_format($total_price, 0, ',', '.') ?> đ</strong></h3>
                <button type="submit" name="selected_checkout" class="btn btn-primary">Thanh toán mục đã chọn</button>
                <a href="<?= BASE_URL ?>/user/products.php" class="btn btn-outline">Mua thêm</a>
            </div>
            <div style="margin-bottom:10px;">
                <a href="javascript:history.back()" class="back-link" 
                style="display:inline-flex;align-items:center;gap:4px;color:#333;text-decoration:none;">
                <span style="font-size:18px;">←</span>
                <span>Quay lại</span>
                </a>
            </div>
        </form>
    <?php endif; ?>
</div>
