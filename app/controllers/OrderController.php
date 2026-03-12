<?php
require_once ROOT_PATH . '/app/controllers/Controller.php';
require_once ROOT_PATH . '/app/models/Order.php';

class OrderController extends Controller {
    public function index() {
        requireLogin();
        $page_title = 'Đơn Hàng Của Tôi';
        $user_id = $_SESSION['user_id'];
        $orderModel = new Order();

        // Xử lý xóa đơn hàng đã hoàn thành
        if (isset($_GET['delete_id'])) {
            $order_id = (int)$_GET['delete_id'];
            $orderModel->deleteCompletedForUser($order_id, $user_id);
            // Luôn quay lại danh sách để tránh submit lại URL xóa
            $this->redirect('user/orders.php');
        }

        $orders = $orderModel->getByUserId($user_id);
        $order_details = [];
        if (isset($_GET['id'])) {
            $order_id = (int)$_GET['id'];
            $order_details = $orderModel->getDetailForUser($order_id, $user_id);
        }
        require ROOT_PATH . '/views/layout/header.php';
        require ROOT_PATH . '/views/user/orders.php';
        require ROOT_PATH . '/views/layout/footer.php';
    }
}
