<?php
$page_title = 'Quản Lý Bài Viết';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../includes/helper.php';

requireAdmin();

$db = new Database();
$conn = $db->connect();

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($search !== '') {
    $stmt = $conn->prepare("
        SELECT id, title, status, created_at 
        FROM articles
        WHERE title LIKE ?
        ORDER BY created_at DESC
    ");
    $like = '%' . $search . '%';
    $stmt->bind_param('s', $like);
    $stmt->execute();
    $result = $stmt->get_result();
    $articles = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} else {
    $result = $conn->query("
        SELECT id, title, status, created_at 
        FROM articles
        ORDER BY created_at DESC
    ");
    $articles = $result->fetch_all(MYSQLI_ASSOC);
}
$db->disconnect();

if (!defined('BASE_URL')) require_once __DIR__ . '/../../config/app.php';
if (!isset($extra_styles)) { $extra_styles = '<link rel="stylesheet" href="' . BASE_URL . '/assets/css/admin.css">'; }

include __DIR__ . '/../../includes/header.php';
?>

<div class="admin-container">
    <?php include __DIR__ . '/../admin_sidebar.php'; ?>

    <div class="admin-content">
        <h2>📝 Quản Lý Bài Viết</h2>

        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:16px;flex-wrap:wrap;">
            <a href="create.php" class="btn btn-primary">+ Thêm Bài Viết</a>

            <div class="article-search" style="flex:1;display:flex;justify-content:flex-end;">
                <form method="GET"
                      style="background:#f8f9fc;border:1px solid #e0e3eb;border-radius:999px;padding:4px 8px;max-width:420px;width:100%;display:flex;gap:8px;align-items:center;box-shadow:0 1px 2px rgba(15,23,42,0.06);">
                    <span style="color:#6b7280;font-size:14px;padding-left:4px;">🔍</span>
                    <input
                        type="text"
                        name="search"
                        placeholder="Tìm kiếm theo tiêu đề bài viết..."
                        value="<?= htmlspecialchars($search) ?>"
                        style="flex:1;padding:6px 8px;border:none;background:transparent;outline:none;font-size:14px;"
                    >
                    <button type="submit" class="btn btn-secondary btn-small" style="border-radius:999px;padding:6px 14px;font-size:13px;">
                        Tìm kiếm
                    </button>
                    <?php if ($search !== ''): ?>
                        <a href="index.php" class="btn btn-light btn-small" style="border-radius:999px;padding:6px 14px;font-size:13px;">
                            Xóa lọc
                        </a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <table class="admin-table">
            <tr>
                <th>Tiêu đề</th>
                <th>Trạng thái</th>
                <th>Ngày tạo</th>
                <th>Hành động</th>
            </tr>

            <?php foreach ($articles as $a): ?>
            <tr>
                <td><?= htmlspecialchars($a['title']) ?></td>
                <td><?= $a['status'] ?></td>
                <td><?= date('d/m/Y', strtotime($a['created_at'])) ?></td>
                <td>
                    <a href="edit.php?id=<?= $a['id'] ?>" class="btn btn-small btn-secondary">Sửa</a>
                    <a href="delete.php?id=<?= $a['id'] ?>"
                       onclick="return confirm('Xoá bài viết?')"
                       class="btn btn-small btn-danger"
                    >Xoá</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>

    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
