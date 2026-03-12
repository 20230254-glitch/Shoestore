<?php
require_once ROOT_PATH . '/app/controllers/Controller.php';
require_once ROOT_PATH . '/config/Database.php';

class DashboardController extends Controller {
    public function index() {
        requireAdmin();
        $page_title = 'Admin Dashboard';
        $db = new Database();
        $conn = $db->connect();
        $total_users = $conn->query('SELECT COUNT(*) as count FROM users WHERE role = "user"')->fetch_assoc()['count'];
        $total_products = $conn->query('SELECT COUNT(*) as count FROM products')->fetch_assoc()['count'];
        $total_orders = $conn->query('SELECT COUNT(*) as count FROM orders')->fetch_assoc()['count'];
        $total_revenue = $conn->query('SELECT SUM(total_price) as sum FROM orders WHERE status = "completed"')->fetch_assoc()['sum'] ?? 0;
        $db->disconnect();
        $extra_styles = '<link rel="stylesheet" href="' . BASE_URL . '/assets/css/admin.css">';
        require ROOT_PATH . '/views/layout/header.php';
        require ROOT_PATH . '/views/admin/dashboard.php';
        require ROOT_PATH . '/views/layout/footer.php';
    }
}
