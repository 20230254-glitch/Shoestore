<?php
require_once __DIR__ . '/../config/app.php';
$page_title = 'Quản Lý Danh Mục';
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
    $cat_id = intval($_GET['id']);
    $stmt = $conn->prepare('DELETE FROM categories WHERE id = ?');
    $stmt->bind_param('i', $cat_id);
    if ($stmt->execute()) {
        $message = 'Xóa danh mục thành công';
    }
    $stmt->close();
}

// Handle add/edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cat_id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $status = $_POST['status'];

    if ($cat_id > 0) {
        // Update
        $stmt = $conn->prepare('UPDATE categories SET name=?, description=?, status=? WHERE id=?');
        $stmt->bind_param('sssi', $name, $description, $status, $cat_id);
        if ($stmt->execute()) {
            $message = 'Cập nhật danh mục thành công';
        }
        $stmt->close();
    } else {
        // Insert
        $stmt = $conn->prepare('INSERT INTO categories (name, description, status) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $name, $description, $status);
        if ($stmt->execute()) {
            $message = 'Thêm danh mục thành công';
        }
        $stmt->close();
    }
}

// Get categories (with optional search)
if ($search !== '') {
    $stmt = $conn->prepare('SELECT id, name, description, status FROM categories WHERE name LIKE ? OR description LIKE ? ORDER BY id DESC');
    $like = '%' . $search . '%';
    $stmt->bind_param('ss', $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
    $categories = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} else {
    $result = $conn->query('SELECT id, name, description, status FROM categories ORDER BY id DESC');
    $categories = $result->fetch_all(MYSQLI_ASSOC);
}

$db->disconnect();
?>
<?php if (!isset($extra_styles)) { require_once __DIR__ . '/../config/app.php'; $extra_styles = '<link rel="stylesheet" href="' . BASE_URL . '/assets/css/admin.css">'; } ?>
<?php include '../includes/header.php'; ?>

<div class="admin-container">
    <?php include __DIR__ . '/admin_sidebar.php'; ?>

    <div class="admin-content">
        <h1>Quản Lý Danh Mục</h1>

        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <div class="add-category-form">
            <h2 id="category-form-title">Thêm/Chỉnh Sửa Danh Mục</h2>
            <form method="POST" class="form">
                <input type="hidden" name="id" id="cat_id">
                <div class="form-group">
                    <label for="name">Tên Danh Mục:</label>
                    <input type="text" id="name" name="name" required>
                </div>

                <div class="form-group">
                    <label for="description">Mô Tả:</label>
                    <textarea id="description" name="description" rows="4"></textarea>
                </div>

                <div class="form-group">
                    <label for="status">Trạng Thái:</label>
                    <select id="status" name="status">
                        <option value="active">Kích Hoạt</option>
                        <option value="inactive">Vô Hiệu Hóa</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Lưu Danh Mục</button>
            </form>
        </div>

        <h2>Danh Sách Danh Mục</h2>

        <div class="category-search" style="margin: 10px 0 20px; display: flex; justify-content: flex-end;">
            <form method="GET"
                  class="form"
                  style="background: #f8f9fc; border: 1px solid #e0e3eb; border-radius: 999px; padding: 4px 8px; max-width: 420px; width: 100%; display: flex; gap: 8px; align-items: center; box-shadow: 0 1px 2px rgba(15,23,42,0.06);">
                <span style="color:#6b7280;font-size:14px;padding-left:4px;">🔍</span>
                <input
                    type="text"
                    name="search"
                    placeholder="Tìm kiếm theo tên hoặc mô tả..."
                    value="<?php echo htmlspecialchars($search); ?>"
                    style="flex: 1; padding: 6px 8px; border:none; background:transparent; outline:none; font-size:14px;"
                >
                <button type="submit" class="btn btn-secondary btn-small" style="border-radius:999px;padding:6px 14px;font-size:13px;">
                    Tìm kiếm
                </button>
                <?php if ($search !== ''): ?>
                    <a href="categories.php" class="btn btn-light btn-small" style="border-radius:999px;padding:6px 14px;font-size:13px;">
                        Xóa lọc
                    </a>
                <?php endif; ?>
            </form>
        </div>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên</th>
                    <th>Mô Tả</th>
                    <th>Trạng Thái</th>
                    <th>Hành Động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $cat): ?>
                    <tr>
                        <td><?php echo $cat['id']; ?></td>
                        <td><?php echo htmlspecialchars($cat['name']); ?></td>
                        <td><?php echo htmlspecialchars(substr($cat['description'], 0, 50)); ?></td>
                        <td><span class="status-badge status-<?php echo $cat['status']; ?>"><?php echo $cat['status']; ?></span></td>
                        <td>
                            <button
                                type="button"
                                class="btn btn-small btn-secondary btn-edit-category"
                                data-id="<?php echo $cat['id']; ?>"
                                data-name="<?php echo htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-description="<?php echo htmlspecialchars($cat['description'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-status="<?php echo $cat['status']; ?>"
                            >
                                Sửa
                            </button>
                            <a href="?action=delete&id=<?php echo $cat['id']; ?>" onclick="return confirm('Bạn chắc chứ?')" class="btn btn-small btn-danger">Xóa</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var form = document.querySelector('.add-category-form form');
    if (!form) return;

    var idInput = document.getElementById('cat_id');
    var nameInput = document.getElementById('name');
    var descInput = document.getElementById('description');
    var statusSelect = document.getElementById('status');
    var titleEl = document.getElementById('category-form-title');

    var originalTitle = titleEl ? titleEl.textContent : '';

    document.querySelectorAll('.btn-edit-category').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (idInput) idInput.value = this.dataset.id || '';
            if (nameInput) nameInput.value = this.dataset.name || '';
            if (descInput) descInput.value = this.dataset.description || '';
            if (statusSelect && this.dataset.status) statusSelect.value = this.dataset.status;
            if (titleEl) titleEl.textContent = 'Chỉnh Sửa Danh Mục';

            form.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    // Nếu muốn reset lại về chế độ thêm mới sau khi submit, có thể lắng nghe sự kiện reset/submit
    form.addEventListener('reset', function () {
        if (idInput) idInput.value = '';
        if (titleEl) titleEl.textContent = originalTitle;
    });
});
</script>

<?php include '../includes/footer.php'; ?>
