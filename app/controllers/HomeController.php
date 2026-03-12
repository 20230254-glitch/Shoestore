<?php
require_once ROOT_PATH . '/app/controllers/Controller.php';
require_once ROOT_PATH . '/app/models/Product.php';

class HomeController extends Controller {
    public function index() {
        $page_title = 'Trang Chủ';
        $productModel = new Product();
        $products = $productModel->getFeatured(8);
        require ROOT_PATH . '/views/layout/header.php';
        require ROOT_PATH . '/views/home/index.php';
        require ROOT_PATH . '/views/layout/footer.php';
    }
}
