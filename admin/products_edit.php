<?php
$page_title = 'Sửa Giày';

require_once __DIR__ . '/../config/app.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$extra_styles = '<link rel="stylesheet" href="' . BASE_URL . '/assets/css/admin.css">';
require_once __DIR__ . '/../config/Database.php';
require_once '../includes/helper.php';

requireAdmin();

$db = new Database();
$conn = $db->connect();

if (!isset($_GET['id'])) {
    header('Location: products.php');
    exit;
}

$product_id = (int)$_GET['id'];

// Load product
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param('i', $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$product) {
    header('Location: products.php');
    exit;
}

// Load categories
$categories = $conn->query("SELECT id,name FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);

// Load sizes and colors
$sizes = $conn->query("SELECT size FROM product_sizes WHERE product_id={$product_id}")->fetch_all(MYSQLI_ASSOC);
$colors = $conn->query("SELECT color FROM product_colors WHERE product_id={$product_id}")->fetch_all(MYSQLI_ASSOC);

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id = (int)$_POST['category_id'];
    $name        = trim($_POST['name']);
    $brand       = trim($_POST['brand']);
    $description = trim($_POST['description']);
    $price       = (float)$_POST['price'];
    $quantity    = (int)$_POST['quantity'];
    $status      = $_POST['status'];

    $size_raw  = trim($_POST['size']);
    $color_raw = trim($_POST['color']);

    $sizes_in  = array_filter(array_map('trim', explode(',', $size_raw)));
    $colors_in = array_filter(array_map('trim', explode(',', $color_raw)));

    if (empty($sizes_in) || empty($colors_in)) {
        $message = 'Size và màu sắc không được để trống';
        $message_type = 'danger';
    } else {
        // Update product
        $stmt = $conn->prepare(
            "UPDATE products SET category_id=?, name=?, description=?, brand=?, price=?, quantity=?, status=? WHERE id=?"
        );
        $stmt->bind_param('isssdisi', $category_id, $name, $description, $brand, $price, $quantity, $status, $product_id);
        $stmt->execute();
        $stmt->close();

        // Handle image upload (optional)
        $new_image = null;
        if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $tmp = $_FILES['image']['tmp_name'];
            $orig = basename($_FILES['image']['name']);
            $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','gif','webp'];
            if (in_array($ext, $allowed)) {
                $new_image = time() . '_' . preg_replace('/[^a-z0-9._-]/i','', $orig);
                $target = __DIR__ . '/../assets/images/' . $new_image;
                if (move_uploaded_file($tmp, $target)) {
                    if (!empty($product['image'])) {
                        $old = __DIR__ . '/../assets/images/' . $product['image'];
                        if (is_file($old)) {
                            @unlink($old);
                        }
                    }
                } else {
                    $new_image = null;
                }
            }
        }

        if ($new_image) {
            $stmt = $conn->prepare("UPDATE products SET image=? WHERE id=?");
            $stmt->bind_param('si', $new_image, $product_id);
            $stmt->execute();
            $stmt->close();
        }


        // Replace sizes
        $conn->query("DELETE FROM product_sizes WHERE product_id={$product_id}");
        $stmtS = $conn->prepare("INSERT INTO product_sizes (product_id, size) VALUES (?,?)");
        foreach ($sizes_in as $s) {
            $stmtS->bind_param('is', $product_id, $s);
            $stmtS->execute();
        }
        $stmtS->close();

        // Replace colors
        $conn->query("DELETE FROM product_colors WHERE product_id={$product_id}");
        $stmtC = $conn->prepare("INSERT INTO product_colors (product_id, color) VALUES (?,?)");
        foreach ($colors_in as $c) {
            $stmtC->bind_param('is', $product_id, $c);
            $stmtC->execute();
        }
        $stmtC->close();

        $message = 'Cập nhật thành công';
        $message_type = 'success';

        // Reload product data
        $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param('i', $product_id);
        $stmt->execute();
        $product = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }
}

$db->disconnect();
?>

<?php if (!isset($extra_styles)) { require_once __DIR__ . '/../config/app.php'; $extra_styles = '<link rel="stylesheet" href="' . BASE_URL . '/assets/css/admin.css">'; } ?>
<?php include '../includes/header.php'; ?>

<div class="admin-container">
    <?php include __DIR__ . '/admin_sidebar.php'; ?>

    <div class="admin-content">
        <h1>Sửa Giày</h1>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <div class="edit-product-form">
        <form method="POST" class="form compact-form" enctype="multipart/form-data">
            <div class="admin-form-grid">
                <div class="col-left">
                    <div class="form-row">
                        <label>Danh mục</label>
                        <select name="category_id" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= $cat['id']==$product['category_id']? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-row">
                        <label>Tên giày</label>
                        <input type="text" name="name" required value="<?= htmlspecialchars($product['name']) ?>">
                    </div>

                    <div class="form-row">
                        <label>Thương hiệu</label>
                        <input type="text" name="brand" required value="<?= htmlspecialchars($product['brand']) ?>">
                    </div>

                    <div class="form-row">
                        <label>Giá</label>
                        <input type="number" name="price" step="1000" required value="<?= htmlspecialchars($product['price']) ?>">
                    </div>
                </div>

                <div class="col-right">
                    <div class="form-row">
                        <label>Size (vd: 38,39,40)</label>
                        <input type="text" name="size" required value="<?= implode(',', array_column($sizes,'size')) ?>">
                    </div>

                    <div class="form-row">
                        <label>Màu sắc (vd: Đen,Trắng)</label>
                        <input type="text" name="color" required value="<?= implode(',', array_column($colors,'color')) ?>">
                    </div>

                    <div class="form-row">
                        <label>Số lượng</label>
                        <input type="number" name="quantity" required value="<?= htmlspecialchars($product['quantity']) ?>">
                    </div>

                    <div class="form-row">
                        <label>Trạng thái</label>
                        <select name="status">
                            <option value="active" <?= $product['status']==='active' ? 'selected' : '' ?>>Kích hoạt</option>
                            <option value="inactive" <?= $product['status']==='inactive' ? 'selected' : '' ?>>Ẩn</option>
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

            <div class="form-actions">
                <button class="btn btn-primary">Cập nhật</button>
                <a href="products.php" class="btn btn-outline">Quay lại</a>
            </div>
        </form>
        </div>
        <!-- Quill editor -->
        <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
        <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
        <script>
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

            // load existing HTML into editor
            (function(){
                var existing = <?= json_encode($product['description']) ?> || '';
                quill.root.innerHTML = existing;
            })();

            // on submit, copy HTML to hidden input
            var editForm = document.querySelector('.edit-product-form form');
            if (editForm) {
                editForm.addEventListener('submit', function(e){
                    var descEl = document.getElementById('description');
                    if (descEl && window.quill) {
                        descEl.value = window.quill.root.innerHTML;
                    }
                });
            }
            // fallback: capture-phase listener to ensure copy before any submit
            document.addEventListener('submit', function(e){
                var descEl = document.getElementById('description');
                if (descEl && window.quill) descEl.value = window.quill.root.innerHTML;
            }, true);
        </script>

    </div>
</div>

<?php include '../includes/footer.php'; ?>
