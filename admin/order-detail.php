<?php
require_once __DIR__ . '/../config/app.php';
$page_title = 'Chi Tiết Đơn Hàng';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$extra_styles = '<link rel="stylesheet" href="' . BASE_URL . '/assets/css/admin.css">';
require_once __DIR__ . '/../config/Database.php';
require_once '../includes/helper.php';

requireAdmin();

$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($order_id <= 0) {
    header('Location: orders.php');
    exit;
}

$db = new Database();
$conn = $db->connect();

// Get order details
$stmt = $conn->prepare('SELECT o.id, o.user_id, u.username, u.email, u.phone, u.address, 
                               o.total_price, o.status, o.shipping_address, o.phone_number, 
                               o.notes, o.created_at 
                        FROM orders o 
                        JOIN users u ON o.user_id = u.id 
                        WHERE o.id = ?');
$stmt->bind_param('i', $order_id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();
$stmt->close();

if (!$order) {
    header('Location: orders.php');
    exit;
}

// Get order items
$stmt = $conn->prepare('SELECT oi.id, oi.product_id, p.name, p.brand, oi.quantity, oi.price 
                        FROM order_items oi 
                        JOIN products p ON oi.product_id = p.id 
                        WHERE oi.order_id = ?');
$stmt->bind_param('i', $order_id);
$stmt->execute();
$items_result = $stmt->get_result();
$items = $items_result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$db->disconnect();
?>
<?php if (!isset($extra_styles)) { require_once __DIR__ . '/../config/app.php'; $extra_styles = '<link rel="stylesheet" href="' . BASE_URL . '/assets/css/admin.css">'; } ?>
<?php include '../includes/header.php'; ?>

<div class="admin-container">
    <?php include __DIR__ . '/admin_sidebar.php'; ?>

    <div class="admin-content">
        <h1>Chi Tiết Đơn Hàng #<?php echo $order['id']; ?></h1>

        <div class="order-detail">
            <div class="detail-section">
                <h3>Thông Tin Đơn Hàng</h3>
                <table class="detail-table">
                    <tr>
                        <td><strong>Mã Đơn Hàng:</strong></td>
                        <td>#<?php echo $order['id']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Trạng Thái:</strong></td>
                        <td>
                            <?php 
                            $status_text = '';
                            $status_class = '';
                            switch ($order['status']) {
                                case 'pending':
                                    $status_text = 'Chờ Xử Lý';
                                    $status_class = 'status-pending';
                                    break;
                                case 'completed':
                                    $status_text = 'Hoàn Thành';
                                    $status_class = 'status-completed';
                                    break;
                                case 'cancelled':
                                    $status_text = 'Hủy';
                                    $status_class = 'status-cancelled';
                                    break;
                            }
                            ?>
                            <span class="status-badge <?php echo $status_class; ?>"><?php echo $status_text; ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Ngày Tạo:</strong></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Tổng Tiền:</strong></td>
                        <td><strong style="color: red;"><?php echo number_format($order['total_price'], 0, ',', '.'); ?> đ</strong></td>
                    </tr>
                </table>
            </div>

            <div class="detail-section">
                <h3>Thông Tin Khách Hàng</h3>
                <table class="detail-table">
                    <tr>
                        <td><strong>Tên Người Dùng:</strong></td>
                        <td><?php echo htmlspecialchars($order['username']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Email:</strong></td>
                        <td><?php echo htmlspecialchars($order['email']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Số Điện Thoại:</strong></td>
                        <td><?php echo htmlspecialchars($order['phone_number']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Địa Chỉ Giao Hàng:</strong></td>
                        <td><?php echo htmlspecialchars($order['shipping_address']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Ghi Chú:</strong></td>
                        <td><?php echo htmlspecialchars($order['notes'] ?? 'Không có'); ?></td>
                    </tr>
                </table>
            </div>

            <div class="detail-section">
                <h3>Các Sản Phẩm Trong Đơn</h3>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID Sản Phẩm</th>
                            <th>Tên Sản Phẩm</th>
                            <th>Thương Hiệu</th>
                            <th>Số Lượng</th>
                            <th>Giá</th>
                            <th>Thành Tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                        <tr>
                            <td>#<?php echo $item['product_id']; ?></td>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td><?php echo htmlspecialchars($item['brand']); ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td><?php echo number_format($item['price'], 0, ',', '.'); ?> đ</td>
                            <td><strong><?php echo number_format($item['quantity'] * $item['price'], 0, ',', '.'); ?> đ</strong></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="action-buttons">
                <a href="orders.php" class="btn btn-secondary">← Quay Lại</a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
