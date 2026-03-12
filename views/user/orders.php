<?php
$status_text = [
    'pending' => 'Chờ Xử Lý',
    'completed' => 'Hoàn Thành',
    'cancelled' => 'Hủy'
];
?>
<div class="orders-container">
    <h1>📋 Đơn Hàng Của Tôi</h1>
    <?php if (!empty($order_details)): ?>
        <?php $order_note = isset($order_details['notes']) && trim((string)($order_details['notes'] ?? '')) !== '' ? $order_details['notes'] : 'không'; ?>
        <div class="order-detail-view invoice-print-area">
            <h2>Chi Tiết Đơn Hàng #<?= $order_details['id'] ?></h2>
            <div class="order-info">
                <div class="info-section">
                    <h3>Thông Tin Đơn Hàng</h3>
                    <table class="info-table">
                        <tr><td><strong>Mã Đơn Hàng:</strong></td><td>#<?= $order_details['id'] ?></td></tr>
                        <tr><td><strong>Trạng Thái:</strong></td><td><span class="status status-<?= $order_details['status'] ?>"><?= $status_text[$order_details['status']] ?? $order_details['status'] ?></span></td></tr>
                        <tr><td><strong>Ngày Tạo:</strong></td><td><?= date('d/m/Y H:i', strtotime($order_details['created_at'])) ?></td></tr>
                        <tr><td><strong>Tổng Tiền:</strong></td><td><?= number_format($order_details['total_price'], 0, ',', '.') ?> đ</td></tr>
                    </table>
                </div>
                <div class="info-section">
                    <h3>Thông Tin Khách Hàng</h3>
                    <table class="info-table">
                        <tr><td><strong>Tên Người Dùng:</strong></td><td><?= htmlspecialchars($order_details['username'] ?? '') ?></td></tr>
                        <tr><td><strong>Email:</strong></td><td><?= htmlspecialchars($order_details['email'] ?? '') ?></td></tr>
                        <tr><td><strong>Số Điện Thoại:</strong></td><td><?= htmlspecialchars($order_details['phone_number'] ?? '') ?></td></tr>
                        <tr><td><strong>Địa Chỉ Giao Hàng:</strong></td><td><?= htmlspecialchars($order_details['shipping_address'] ?? '') ?></td></tr>
                        <tr><td><strong>Ghi Chú:</strong></td><td><?= htmlspecialchars($order_note) ?></td></tr>
                    </table>
                </div>
            </div>
            <h3>Các Sản Phẩm Trong Đơn</h3>
            <table class="order-items-table">
                <thead>
                    <tr><th>ID Sản Phẩm</th><th>Tên Sản Phẩm</th><th>Thương Hiệu</th><th>Số Lượng</th><th>Giá</th><th>Thành Tiền</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($order_details['items'] as $item): ?>
                        <tr>
                            <td>#<?= (int)$item['product_id'] ?></td>
                            <td><?= htmlspecialchars($item['name'] ?? '') ?></td>
                            <td><?= htmlspecialchars($item['brand'] ?? '-') ?></td>
                            <td><?= (int)$item['quantity'] ?></td>
                            <td><?= number_format($item['price'], 0, ',', '.') ?> đ</td>
                            <td><?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?> đ</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="order-detail-actions">
                <a href="<?= BASE_URL ?>/user/orders.php" class="btn btn-outline">Quay Lại</a>
                <button type="button" class="btn btn-primary" onclick="window.print();" id="btnPrintInvoice">In Hóa Đơn</button>
            </div>
        </div>
        <style media="print">
            body * { visibility: hidden; }
            .invoice-print-area, .invoice-print-area * { visibility: visible; }
            .invoice-print-area { position: absolute; left: 0; top: 0; width: 100%; }
            .order-detail-actions { display: none !important; }
        </style>
    <?php else: ?>
        <?php if (empty($orders)): ?>
            <p class="no-orders">Bạn chưa có đơn hàng nào</p>
            <a href="<?= BASE_URL ?>/user/products.php" class="btn btn-primary">Mua Sắm Ngay</a>
        <?php else: ?>
            <table class="orders-table">
                <thead>
                    <tr><th>ID</th><th>Tổng Tiền</th><th>Trạng Thái</th><th>Ngày Tạo</th><th>Hành Động</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>#<?= $order['id'] ?></td>
                            <td><?= number_format($order['total_price'], 0, ',', '.') ?> đ</td>
                            <td><span class="status status-<?= $order['status'] ?>"><?= $status_text[$order['status']] ?? $order['status'] ?></span></td>
                            <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                            <td>
                                <a href="<?= BASE_URL ?>/user/orders.php?id=<?= $order['id'] ?>" class="btn btn-small">Xem Chi Tiết</a>
                                <?php if ($order['status'] === 'completed'): ?>
                                    <a
                                        href="<?= BASE_URL ?>/user/orders.php?delete_id=<?= $order['id'] ?>"
                                        class="btn btn-small btn-danger"
                                        onclick="return confirm('Bạn có chắc muốn xóa đơn hàng đã hoàn thành này?');"> Xóa </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    <?php endif; ?>
</div>
