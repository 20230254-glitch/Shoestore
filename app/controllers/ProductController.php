<?php
require_once ROOT_PATH . '/app/controllers/Controller.php';
require_once ROOT_PATH . '/app/models/Product.php';
require_once ROOT_PATH . '/app/models/Category.php';

class ProductController extends Controller {
    public function index() {
        requireLogin();
        $page_title = 'Danh Sách Giày';
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $limit = 12;
        $offset = ($page - 1) * $limit;

        $categoryModel = new Category();
        $categories = $categoryModel->getAllActive();

        $productModel = new Product();
        $filters = [];
        if ($search) $filters['search'] = $search;
        if ($category_id > 0) $filters['category_id'] = $category_id;
        $total = $productModel->count($filters);
        $total_pages = ceil($total / $limit);
        $products = $productModel->getList($filters, $limit, $offset);

        require ROOT_PATH . '/views/layout/header.php';
        require ROOT_PATH . '/views/user/products.php';
        require ROOT_PATH . '/views/layout/footer.php';
    }

    public function detail() {
        requireLogin();
        if (!isset($_GET['id'])) {
            $this->redirect('/user/products.php');
        }
        $product_id = (int)$_GET['id'];
        $productModel = new Product();
        $product = $productModel->getById($product_id);
        if (!$product) {
            $this->redirect('/user/products.php');
        }
        $page_title = 'Chi Tiết Giày';
        $sizes = $productModel->getSizes($product_id);
        $colors = $productModel->getColors($product_id);
        $rating = $productModel->getRating($product_id);
        $related = $productModel->getRelated($product_id, $product['category_id'], 4);

        $cart_total_for_product = 0;
        if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $ci) {
                if (isset($ci['product_id']) && $ci['product_id'] == $product_id) {
                    $cart_total_for_product += (int)($ci['quantity'] ?? 0);
                }
            }
        }
        $available_stock = max(0, (int)$product['quantity'] - $cart_total_for_product);
        $message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $size = $_POST['size'] ?? '';
            $color = $_POST['color'] ?? '';
            $qty = (int)($_POST['quantity'] ?? 0);
            $checkout_now = isset($_POST['checkout_now']);
            if (!($size && $color && $qty > 0)) {
                $message = "❌ Vui lòng chọn size, màu, số lượng";
            } else {
                $cart_total_for_product = 0;
                if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
                    foreach ($_SESSION['cart'] as $ci) {
                        if (isset($ci['product_id']) && $ci['product_id'] == $product_id) {
                            $cart_total_for_product += (int)($ci['quantity'] ?? 0);
                        }
                    }
                }
                $available = max(0, (int)$product['quantity'] - $cart_total_for_product);
                if ($available <= 0) {
                    $message = "❌ Sản phẩm đã hết hàng";
                } elseif ($qty > $available) {
                    $message = "❌ Không đủ hàng. Chỉ còn $available sản phẩm";
                } else {
                    $key = "{$product_id}_{$size}_{$color}";
                    if ($checkout_now) {
                        unset($_SESSION['checkout_selected']);
                        $_SESSION['checkout_single'] = [
                            'product_id' => $product_id,
                            'name' => $product['name'],
                            'price' => $product['price'],
                            'image' => $product['image'],
                            'size' => $size,
                            'color' => $color,
                            'quantity' => $qty
                        ];
                        $this->redirect('/user/checkout.php');
                    } else {
                        $_SESSION['cart'][$key] = $_SESSION['cart'][$key] ?? [
                            'product_id' => $product_id,
                            'name' => $product['name'],
                            'price' => $product['price'],
                            'image' => $product['image'],
                            'size' => $size,
                            'color' => $color,
                            'quantity' => 0
                        ];
                        $_SESSION['cart'][$key]['quantity'] += $qty;
                        $message = "✅ Đã thêm vào giỏ hàng";
                    }
                }
            }
        }

        require ROOT_PATH . '/views/layout/header.php';
        require ROOT_PATH . '/views/user/product_detail.php';
        require ROOT_PATH . '/views/layout/footer.php';
    }
}
