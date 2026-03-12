<?php
$page_title = 'Sửa Bài Viết';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../includes/helper.php';

requireAdmin();

$id = intval($_GET['id'] ?? 0);

$db = new Database();
$conn = $db->connect();

/* Lấy bài viết hiện tại */
$stmt = $conn->prepare("SELECT * FROM articles WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$article = $stmt->get_result()->fetch_assoc();

if (!$article) {
    die('Bài viết không tồn tại');
}

/* Cập nhật bài viết */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title   = $_POST['title'];
    $summary = $_POST['summary'];
    $content = $_POST['content'];
    $status  = $_POST['status'];

    $thumbnail = $article['thumbnail'];

    if (!empty($_FILES['thumbnail']['name'])) {
        $thumbnail = time().'_'.$_FILES['thumbnail']['name'];
        move_uploaded_file(
            $_FILES['thumbnail']['tmp_name'],
            __DIR__ . '/../../assets/images/' . $thumbnail
        );
    }

    $stmt = $conn->prepare("
        UPDATE articles
        SET title = ?, summary = ?, content = ?, thumbnail = ?, status = ?
        WHERE id = ?
    ");
    $stmt->bind_param(
        "sssssi",
        $title,
        $summary,
        $content,
        $thumbnail,
        $status,
        $id
    );
    $stmt->execute();

    header('Location: index.php');
    exit;
}

include __DIR__ . '/../../includes/header.php';
?>

<h2>✏️ Sửa Bài Viết</h2>

<form method="POST" enctype="multipart/form-data" class="form">

    <label>Tiêu đề</label>
    <input type="text" name="title"
           value="<?= htmlspecialchars($article['title']) ?>" required>

    <label>Mô tả ngắn</label>
    <textarea name="summary" required><?= htmlspecialchars($article['summary']) ?></textarea>

    <label>Nội dung</label>
    <textarea name="content" rows="12" required><?= htmlspecialchars($article['content']) ?></textarea>

    <label>Ảnh đại diện</label>
    <?php if (!empty($article['thumbnail'])): ?>
        <img src="<?= BASE_URL ?>/assets/images/<?= $article['thumbnail'] ?>"
             style="max-width:200px;display:block;margin-bottom:10px;">
    <?php endif; ?>
    <input type="file" name="thumbnail">

    <label>Trạng thái</label>
    <select name="status">
        <option value="active" <?= $article['status'] === 'active' ? 'selected' : '' ?>>
            Hiển thị
        </option>
        <option value="draft" <?= $article['status'] === 'draft' ? 'selected' : '' ?>>
            Nháp
        </option>
    </select>

    <button class="btn btn-primary">💾 Cập nhật</button>
    <a href="index.php" class="btn btn-outline">Huỷ</a>
</form>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
