<?php
$page_title = 'Chỉnh Sửa Người Dùng';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../config/Database.php';
require_once '../includes/helper.php';

requireAdmin();

$db = new Database();
$conn = $db->connect();

$user_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($user_id <= 0) {
    header('Location: users.php');
    exit;
}

// Load user
$stmt = $conn->prepare('SELECT id, username, email, full_name, phone, status, role FROM users WHERE id = ?');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    header('Location: users.php');
    exit;
}

// Prevent editing admins through this form
if ($user['role'] !== 'user') {
    header('Location: users.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $status = $_POST['status'] === 'active' ? 'active' : 'inactive';

    // Basic validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Email không hợp lệ';
    } else {
        $role = 'user';
        $stmt = $conn->prepare('UPDATE users SET email = ?, full_name = ?, phone = ?, status = ? WHERE id = ? AND role = ?');
        $stmt->bind_param('ssssis', $email, $full_name, $phone, $status, $user_id, $role);
        if ($stmt->execute()) {
            $stmt->close();
            $db->disconnect();
            header('Location: users.php?updated=1');
            exit;
        } else {
            $message = 'Cập nhật thất bại';
        }
    }
}

$db->disconnect();
?>
<?php
require_once __DIR__ . '/../config/app.php';
if (!isset($extra_styles)) { $extra_styles = '<link rel="stylesheet" href="' . BASE_URL . '/assets/css/admin.css">'; }
?>
<?php include '../includes/header.php'; ?>

<div class="admin-container">
    <?php include __DIR__ . '/admin_sidebar.php'; ?>

    <div class="admin-content">
        <h1>Chỉnh Sửa Người Dùng</h1>

        <?php if ($message): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <form method="POST" class="form">
            <div class="form-group">
                <label>Tên đăng nhập</label>
                <input type="text" value="<?= htmlspecialchars($user['username']) ?>" disabled>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>

            <div class="form-group">
                <label>Họ Tên</label>
                <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>">
            </div>

            <div class="form-group">
                <label>Số điện thoại</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>">
            </div>

            <div class="form-group">
                <label>Trạng thái</label>
                <select name="status">
                    <option value="active" <?= $user['status']==='active'? 'selected' : '' ?>>Kích hoạt</option>
                    <option value="inactive" <?= $user['status']==='inactive'? 'selected' : '' ?>>Vô hiệu</option>
                </select>
            </div>

            <div class="form-actions">
                <button class="btn btn-primary">Lưu</button>
                <a href="users.php" class="btn btn-outline">Hủy</a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
