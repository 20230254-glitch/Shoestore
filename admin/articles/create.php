<?php
$page_title = 'Thêm Bài Viết';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../includes/helper.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title   = $_POST['title'];
    $summary = $_POST['summary'];
    $content = $_POST['content'];
    $status  = $_POST['status'];

    $thumbnail = '';
    if (!empty($_FILES['thumbnail']['name'])) {
        $thumbnail = time().'_'.$_FILES['thumbnail']['name'];
        move_uploaded_file(
            $_FILES['thumbnail']['tmp_name'],
            __DIR__ . '/../../assets/images/' . $thumbnail
        );
    }

    $db = new Database();
    $conn = $db->connect();

    $stmt = $conn->prepare("
        INSERT INTO articles (title, summary, content, thumbnail, status, created_at)
        VALUES (?, ?, ?, ?, ?, NOW())
    ");
    $stmt->bind_param("sssss", $title, $summary, $content, $thumbnail, $status);
    $stmt->execute();

    header('Location: index.php');
    exit;
}

include __DIR__ . '/../../includes/header.php';
?>

<h2>✍️ Thêm Bài Viết</h2>

<form method="POST" enctype="multipart/form-data" class="form">
    <input type="text" name="title" placeholder="Tiêu đề" required>

    <textarea name="summary" placeholder="Mô tả ngắn" required></textarea>

    <textarea name="content" rows="10" placeholder="Nội dung bài viết" required></textarea>

    <input type="file" name="thumbnail">

    <select name="status">
        <option value="active">Hiển thị</option>
        <option value="draft">Nháp</option>
    </select>

    <button class="btn btn-primary">Lưu</button>
</form>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
