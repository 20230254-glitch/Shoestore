<?php
require_once __DIR__ . '/../config/app.php';
$page_title = 'Quản Lý Người Dùng';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$extra_styles = '<link rel="stylesheet" href="' . BASE_URL . '/assets/css/admin.css">';
require_once __DIR__ . '/../config/Database.php';
require_once '../includes/helper.php';

requireAdmin();



$db = new Database();
$conn = $db->connect();

$message = '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Handle delete
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $user_id = intval($_GET['id']);
    if ($user_id !== $_SESSION['user_id']) { // Can't delete self
        $stmt = $conn->prepare('DELETE FROM users WHERE id = ? AND role = ?');
        $role = 'user';
        $stmt->bind_param('is', $user_id, $role);
        if ($stmt->execute()) {
            $message = 'Xóa người dùng thành công';
        }
        $stmt->close();
    } else {
        $message = 'Không thể xóa tài khoản của chính mình';
    }
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'])) {
    $user_id = intval($_POST['user_id']);
    $status = $_POST['status'];

    $stmt = $conn->prepare('UPDATE users SET status = ? WHERE id = ?');
    $stmt->bind_param('si', $status, $user_id);
    if ($stmt->execute()) {
        $message = 'Cập nhật trạng thái thành công';
    }
    $stmt->close();
}

// Get users (with optional search)
if ($search !== '') {
    $stmt = $conn->prepare('SELECT id, username, email, full_name, phone, status, created_at 
                            FROM users 
                            WHERE role = "user" 
                              AND (username LIKE ? OR email LIKE ? OR full_name LIKE ? OR phone LIKE ?)
                            ORDER BY created_at DESC');
    $like = '%' . $search . '%';
    $stmt->bind_param('ssss', $like, $like, $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
    $users = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} else {
    $result = $conn->query('SELECT id, username, email, full_name, phone, status, created_at 
                            FROM users WHERE role = "user" 
                            ORDER BY created_at DESC');
    $users = $result->fetch_all(MYSQLI_ASSOC);
}

$db->disconnect();
?>
<?php if (!isset($extra_styles)) { require_once __DIR__ . '/../config/app.php'; $extra_styles = '<link rel="stylesheet" href="' . BASE_URL . '/assets/css/admin.css">'; } ?>
<?php include '../includes/header.php'; ?>

<div class="admin-container">
    <?php include __DIR__ . '/admin_sidebar.php'; ?>

    <div class="admin-content">
        <h1>Quản Lý Người Dùng</h1>

        <?php if (isset($_GET['updated'])): ?>
            <div class="alert alert-success">Cập nhật người dùng thành công.</div>
        <?php endif; ?>

        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <div class="user-search" style="margin: 10px 0 20px; display: flex; justify-content: flex-end;">
            <form method="GET"
                  class="form"
                  style="background:#f8f9fc;border:1px solid #e0e3eb;border-radius:999px;padding:4px 8px;max-width:420px;width:100%;display:flex;gap:8px;align-items:center;box-shadow:0 1px 2px rgba(15,23,42,0.06);">
                <span style="color:#6b7280;font-size:14px;padding-left:4px;">🔍</span>
                <input
                    type="text"
                    name="search"
                    placeholder="Tìm kiếm theo tên, email hoặc SĐT..."
                    value="<?php echo htmlspecialchars($search); ?>"
                    style="flex:1;padding:6px 8px;border:none;background:transparent;outline:none;font-size:14px;"
                >
                <button type="submit" class="btn btn-secondary btn-small" style="border-radius:999px;padding:6px 14px;font-size:13px;">
                    Tìm kiếm
                </button>
                <?php if ($search !== ''): ?>
                    <a href="users.php" class="btn btn-light btn-small" style="border-radius:999px;padding:6px 14px;font-size:13px;">
                        Xóa lọc
                    </a>
                <?php endif; ?>
            </form>
        </div>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên Đăng Nhập</th>
                    <th>Email</th>
                    <th>Tên Đầy Đủ</th>
                    <th>Trạng Thái</th>
                    <th>Ngày Tạo</th>
                    <th>Hành Động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                        <td>
                            <form method="POST" class="inline-form">
                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                <select name="status" onchange="this.form.submit()">
                                    <option value="active" <?php echo $user['status'] === 'active' ? 'selected' : ''; ?>>Kích Hoạt</option>
                                    <option value="inactive" <?php echo $user['status'] === 'inactive' ? 'selected' : ''; ?>>Vô Hiệu</option>
                                </select>
                            </form>
                        </td>
                        <td><?php echo date('d/m/Y', strtotime($user['created_at'])); ?></td>
                        <td>
                            <a href="users_edit.php?id=<?php echo $user['id']; ?>" class="btn btn-small">Sửa</a>
                            <a href="?action=delete&id=<?php echo $user['id']; ?>" onclick="return confirm('Bạn chắc chứ?')" class="btn btn-small btn-danger">Xóa</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
