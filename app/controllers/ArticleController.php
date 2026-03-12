<?php
require_once ROOT_PATH . '/app/controllers/Controller.php';
require_once ROOT_PATH . '/app/models/Article.php';

class ArticleController extends Controller {
    public function index() {
        $page_title = 'Bài Viết';
        $articleModel = new Article();
        $articles = $articleModel->getListActive();
        require ROOT_PATH . '/views/layout/header.php';
        require ROOT_PATH . '/views/user/article_list.php';
        require ROOT_PATH . '/views/layout/footer.php';
    }

    public function detail() {
        $id = (int)($_GET['id'] ?? 0);
        $articleModel = new Article();
        $article = $articleModel->getById($id);
        if (!$article) {
            die('❌ Bài viết không tồn tại');
        }
        $page_title = 'Chi Tiết Bài Viết';
        require ROOT_PATH . '/views/layout/header.php';
        require ROOT_PATH . '/views/user/article_detail.php';
        require ROOT_PATH . '/views/layout/footer.php';
    }
}
