<?php
$page_title = 'Quản Lý Đơn Hàng';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
    require_once __DIR__ . '/../config/app.php';
    $extra_styles = '<link rel="stylesheet" href="' . BASE_URL . '/assets/css/admin.css">';
}
require_once '../config/Database.php';
require_once '../includes/helper.php';

requireAdmin();



$db = new Database();
$conn = $db->connect();

$message = '';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $order_id = intval($_POST['order_id']);
    $status = $_POST['status'];

    $stmt = $conn->prepare('UPDATE orders SET status = ? WHERE id = ?');
    $stmt->bind_param('si', $status, $order_id);
    if ($stmt->execute()) {
        $message = 'Cập nhật trạng thái thành công';
    }
    $stmt->close();
}

// Handle delete (only allow deleting completed or cancelled orders)
if (isset($_GET['action'], $_GET['id']) && $_GET['action'] === 'delete') {
    $order_id = intval($_GET['id']);
    // fetch status
    $stmt = $conn->prepare('SELECT status FROM orders WHERE id = ?');
    $stmt->bind_param('i', $order_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $status = $row['status'];
        if (in_array($status, ['completed', 'cancelled'])) {
            $stmt->close();
            $del = $conn->prepare('DELETE FROM orders WHERE id = ?');
            $del->bind_param('i', $order_id);
            if ($del->execute()) {
                $message = 'Xóa đơn hàng thành công';
            } else {
                $message = 'Xóa thất bại';
            }
            $del->close();
        } else {
            $message = 'Chỉ được xóa đơn đã hoàn thành hoặc đã hủy';
            $stmt->close();
        }
    } else {
        $message = 'Đơn hàng không tồn tại';
        $stmt->close();
    }
}

// Get all orders
$orders = $conn->query('SELECT o.id, o.user_id, u.username, o.total_price, o.status, o.created_at 
                        FROM orders o 
                        JOIN users u ON o.user_id = u.id 
                        ORDER BY o.created_at DESC')->fetch_all(MYSQLI_ASSOC);

$db->disconnect();
?>
<?php if (!isset($extra_styles)) { require_once __DIR__ . '/../config/app.php'; $extra_styles = '<link rel="stylesheet" href="' . BASE_URL . '/assets/css/admin.css">'; } ?>
<?php include '../includes/header.php'; ?>

<div class="admin-container">
    <?php include __DIR__ . '/admin_sidebar.php'; ?>

    <div class="admin-content">
        <h1>Quản Lý Đơn Hàng</h1>

        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Người Dùng</th>
                    <th>Tổng Tiền</th>
                    <th>Trạng Thái</th>
                    <th>Ngày Tạo</th>
                    <th>Hành Động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>#<?php echo $order['id']; ?></td>
                        <td><?php echo htmlspecialchars($order['username']); ?></td>
                        <td><?php echo number_format($order['total_price'], 0, ',', '.'); ?> đ</td>
                        <td>
                            <form method="POST" class="inline-form">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <select name="status" onchange="this.form.submit()">
                                    <option value="pending" <?php echo $order['status'] === 'pending' ? 'selected' : ''; ?>>Chờ Xử Lý</option>
                                    <option value="completed" <?php echo $order['status'] === 'completed' ? 'selected' : ''; ?>>Hoàn Thành</option>
                                    <option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>>Hủy</option>
                                </select>
                            </form>
                        </td>
                        <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                        <td>
                            <a href="order-detail.php?id=<?php echo $order['id']; ?>" class="btn btn-small">Xem Chi Tiết</a>
                            <?php if (in_array($order['status'], ['completed','cancelled'])): ?>
                                <a href="?action=delete&id=<?php echo $order['id']; ?>" class="btn btn-danger btn-small" onclick="return confirm('Xác nhận xóa đơn hàng?')">Xóa</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
