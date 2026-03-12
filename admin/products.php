<?php
require_once __DIR__ . '/../config/app.php';
$page_title = 'Quản Lý Giày';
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
$message_type = '';

/* ================= DELETE ================= */
if (isset($_GET['action'], $_GET['id']) && $_GET['action'] === 'delete') {
    $product_id = (int)$_GET['id'];

    $stmt = $conn->prepare("DELETE FROM products WHERE id=?");
    $stmt->bind_param("i", $product_id);
    if ($stmt->execute()) {
        $message = 'Xóa giày thành công';
        $message_type = 'success';
    }
    $stmt->close();
}

/* ================= ADD PRODUCT ================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $category_id = (int)$_POST['category_id'];
    $name        = trim($_POST['name']);
    $brand       = trim($_POST['brand']);
    $description = trim($_POST['description']);
    $price       = (float)$_POST['price'];
    $quantity    = (int)$_POST['quantity'];
    $status      = $_POST['status'];

    $size_raw  = trim($_POST['size']);   // vd: 38,39,40
    $color_raw = trim($_POST['color']);  // vd: Đen,Trắng

    $sizes  = array_filter(array_map('trim', explode(',', $size_raw)));
    $colors = array_filter(array_map('trim', explode(',', $color_raw)));

    if (empty($sizes) || empty($colors)) {
        $message = 'Size và màu sắc không được để trống';
        $message_type = 'danger';
    } else {
        // Handle image upload (optional)
        $image_filename = '';
        if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $tmp = $_FILES['image']['tmp_name'];
            $orig = basename($_FILES['image']['name']);
            $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','gif','webp'];
            if (in_array($ext, $allowed)) {
                $image_filename = time() . '_' . preg_replace('/[^a-z0-9._-]/i','', $orig);
                $target = __DIR__ . '/../assets/images/' . $image_filename;
                move_uploaded_file($tmp, $target);
            }
        }

        /* ===== INSERT PRODUCT ===== */
        $stmt = $conn->prepare("INSERT INTO products (category_id, name, description, brand, price, quantity, status, image) VALUES (?,?,?,?,?,?,?,?)");
        $stmt->bind_param(
            "isssdiss",
            $category_id,
            $name,
            $description,
            $brand,
            $price,
            $quantity,
            $status,
            $image_filename
        );
        $stmt->execute();
        $product_id = $stmt->insert_id;
        $stmt->close();

        /* ===== INSERT SIZES ===== */
        $stmtSize = $conn->prepare(
            "INSERT INTO product_sizes (product_id, size) VALUES (?,?)"
        );
        foreach ($sizes as $s) {
            $stmtSize->bind_param("is", $product_id, $s);
            $stmtSize->execute();
        }
        $stmtSize->close();

        /* ===== INSERT COLORS ===== */
        $stmtColor = $conn->prepare(
            "INSERT INTO product_colors (product_id, color) VALUES (?,?)"
        );
        foreach ($colors as $c) {
            $stmtColor->bind_param("is", $product_id, $c);
            $stmtColor->execute();
        }
        $stmtColor->close();

        $message = 'Thêm giày thành công';
        $message_type = 'success';
    }
}

/* ================= DATA ================= */
$categories = $conn->query(
    "SELECT id, name FROM categories ORDER BY name"
)->fetch_all(MYSQLI_ASSOC);

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

if ($q !== '') {
    $like = '%' . $q . '%';
    $stmt = $conn->prepare(
        "SELECT p.id, p.name, p.price, p.quantity, p.status, c.name AS category_name
         FROM products p
         JOIN categories c ON p.category_id = c.id
         WHERE p.name LIKE ? OR p.brand LIKE ?
         ORDER BY p.id DESC"
    );
    $stmt->bind_param('ss', $like, $like);
    $stmt->execute();
    $products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} else {
    $products = $conn->query(
        "SELECT p.id, p.name, p.price, p.quantity, p.status, c.name AS category_name
         FROM products p
         JOIN categories c ON p.category_id = c.id
         ORDER BY p.id DESC"
    )->fetch_all(MYSQLI_ASSOC);
}

$db->disconnect();
?>

<?php if (!isset($extra_styles)) { require_once __DIR__ . '/../config/app.php'; $extra_styles = '<link rel="stylesheet" href="' . BASE_URL . '/assets/css/admin.css">'; } ?>
<?php include '../includes/header.php'; ?>

<div class="admin-container">

    <?php include __DIR__ . '/admin_sidebar.php'; ?>

    <div class="admin-content">
        <h1>Quản Lý Giày</h1>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <!-- ================= FORM ================= -->
            <div class="add-product-form">
                <h2>Thêm Giày</h2>

                <form method="POST" class="form compact-form" enctype="multipart/form-data">
                    <div class="admin-form-grid">
                        <div class="col-left">
                            <div class="form-row">
                                <label>Danh mục</label>
                                <select name="category_id" required>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-row">
                                <label>Tên giày</label>
                                <input type="text" name="name" required>
                            </div>

                            <div class="form-row">
                                <label>Thương hiệu</label>
                                <input type="text" name="brand" required>
                            </div>

                            <div class="form-row">
                                <label>Giá</label>
                                <input type="number" name="price" step="1000" required>
                            </div>
                        </div>

                        <div class="col-right">
                            <div class="form-row">
                                <label>Size (vd: 38,39,40)</label>
                                <input type="text" name="size" required>
                            </div>

                            <div class="form-row">
                                <label>Màu sắc (vd: Đen,Trắng)</label>
                                <input type="text" name="color" required>
                            </div>

                            <div class="form-row">
                                <label>Số lượng</label>
                                <input type="number" name="quantity" required>
                            </div>

                            <div class="form-row">
                                <label>Trạng thái</label>
                                <select name="status">
                                    <option value="active">Kích hoạt</option>
                                    <option value="inactive">Ẩn</option>
                                </select>
                            </div>

                            <div class="form-row">
                                <label>Ảnh sản phẩm</label>
                                <input type="file" name="image" accept="image/*">
                            </div>
                        </div>
                    </div>

                    <label style="margin-top:12px;">Mô tả</label>
                    <input type="hidden" name="description" id="description">
                    <div id="editor" style="min-height:160px;background:#fff;border:1px solid #ddd;padding:10px;border-radius:6px;margin-bottom:8px;"></div>

                    <div class="form-actions"><button class="btn btn-primary">Lưu sản phẩm</button>
                        <a href="products.php" class="btn btn-outline">Hủy</a>
                    </div>
                </form>
            </div>

        <!-- ================= LIST ================= -->
        <h2>Danh sách giày</h2>

        <div class="product-search" style="margin: 10px 0 20px; display: flex; justify-content: flex-end;">
            <form method="GET"
                  class="form"
                  style="background:#f8f9fc;border:1px solid #e0e3eb;border-radius:999px;padding:4px 8px;max-width:420px;width:100%;display:flex;gap:8px;align-items:center;box-shadow:0 1px 2px rgba(15,23,42,0.06);">
                <span style="color:#6b7280;font-size:14px;padding-left:4px;">🔍</span>
                <input
                    type="text"
                    name="q"
                    placeholder="Tìm theo tên hoặc thương hiệu"
                    value="<?= htmlspecialchars($q) ?>"
                    style="flex:1;padding:6px 8px;border:none;background:transparent;outline:none;font-size:14px;"
                >
                <button type="submit" class="btn btn-secondary btn-small" style="border-radius:999px;padding:6px 14px;font-size:13px;">
                    Tìm kiếm
                </button>
                <?php if ($q !== ''): ?>
                    <a href="products.php" class="btn btn-light btn-small" style="border-radius:999px;padding:6px 14px;font-size:13px;">
                        Xóa lọc
                    </a>
                <?php endif; ?>
            </form>
        </div>
        <!-- Quill editor -->
        <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
        <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
        <script>
            // Image upload handler: upload file to server and insert returned URL
            function quillImageHandler() {
                const input = document.createElement('input');
                input.setAttribute('type', 'file');
                input.setAttribute('accept', 'image/*');
                input.onchange = async () => {
                    const file = input.files[0];
                    if (!file) return;
                    const fd = new FormData();
                    fd.append('file', file);
                    try {
                        const res = await fetch('<?= BASE_URL ?>/admin/tinymce_upload.php', { method: 'POST', body: fd });
                        const data = await res.json();
                        if (data.location) {
                            const range = quill.getSelection(true);
                            quill.insertEmbed(range.index, 'image', data.location);
                        } else {
                            alert('Upload failed');
                        }
                    } catch (e) {
                        alert('Upload error');
                    }
                };
                input.click();
            }

            var quill = new Quill('#editor', {
                theme: 'snow',
                placeholder: 'Viết mô tả sản phẩm...',
                modules: {
                    toolbar: {
                        container: [['bold','italic','underline'], ['link','image'], [{ 'list': 'ordered'}, { 'list': 'bullet' }], ['clean']],
                        handlers: { 'image': quillImageHandler }
                    }
                }
            });

            // on submit, copy HTML to hidden input
            document.querySelector('.add-product-form form').addEventListener('submit', function(e){
                var descEl = document.getElementById('description');
                if (descEl && window.quill) {
                    descEl.value = window.quill.root.innerHTML;
                }
            });
            // fallback: ensure any form submit copies content (capture phase)
            document.addEventListener('submit', function(e){
                var descEl = document.getElementById('description');
                if (descEl && window.quill) descEl.value = window.quill.root.innerHTML;
            }, true);
        </script>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên</th>
                    <th>Danh mục</th>
                    <th>Giá</th>
                    <th>SL</th>
                    <th>Trạng thái</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td><?= htmlspecialchars($p['name']) ?></td>
                    <td><?= htmlspecialchars($p['category_name']) ?></td>
                    <td><?= number_format($p['price'], 0, ',', '.') ?>đ</td>
                    <td><?= $p['quantity'] ?></td>
                    <td><?= $p['status'] ?></td>
                    <td>
                        <a class="btn btn-small" href="products_edit.php?id=<?= $p['id'] ?>">Sửa</a>
                        <a class="btn btn-danger btn-small"
                           onclick="return confirm('Xóa sản phẩm?')"
                           href="?action=delete&id=<?= $p['id'] ?>">
                           Xóa
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>
</div>

<?php include '../includes/footer.php'; ?>
