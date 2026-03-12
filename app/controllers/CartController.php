<?php
require_once ROOT_PATH . '/app/controllers/Controller.php';
require_once ROOT_PATH . '/config/Database.php';

class CartController extends Controller {
    public function index() {
        requireLogin();
        $page_title = 'Giỏ Hàng';
        $db = new Database();
        $conn = $db->connect();
        $cart_items = $_SESSION['cart'] ?? [];
        $total_price = 0;
        require ROOT_PATH . '/views/layout/header.php';
        require ROOT_PATH . '/views/user/cart.php';
        require ROOT_PATH . '/views/layout/footer.php';
        $db->disconnect();
    }

    public function remove() {
        if (isset($_GET['key'])) {
            unset($_SESSION['cart'][$_GET['key']]);
        }
        $this->redirect('/user/cart.php');
    }
}
