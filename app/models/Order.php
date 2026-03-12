<?php
require_once ROOT_PATH . '/config/Database.php';

class Order {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getConnection() {
        return $this->db->connect();
    }

    public function disconnect() {
        $this->db->disconnect();
    }

    public function getByUserId($userId) {
        $conn = $this->getConnection();
        $stmt = $conn->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC');
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        $this->disconnect();
        return $rows;
    }

    public function getDetailForUser($orderId, $userId) {
        $conn = $this->getConnection();
        $stmt = $conn->prepare('SELECT o.id, o.total_price, o.status, o.shipping_address, o.phone_number, o.notes, o.created_at, u.username, u.email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ? AND o.user_id = ?');
        $stmt->bind_param('ii', $orderId, $userId);
        $stmt->execute();
        $order = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$order) {
            $this->disconnect();
            return null;
        }
        $items_stmt = $conn->prepare('SELECT oi.product_id, oi.quantity, oi.price, p.name, p.brand FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?');
        $items_stmt->bind_param('i', $orderId);
        $items_stmt->execute();
        $order['items'] = $items_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $items_stmt->close();
        $this->disconnect();
        return $order;
    }

    public function deleteCompletedForUser($orderId, $userId) {
        $conn = $this->getConnection();

        // Chỉ cho phép xóa đơn của đúng user và đã hoàn thành
        $stmt = $conn->prepare('SELECT status FROM orders WHERE id = ? AND user_id = ?');
        $stmt->bind_param('ii', $orderId, $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $order = $result->fetch_assoc();
        $stmt->close();

        if (!$order || $order['status'] !== 'completed') {
            $this->disconnect();
            return false;
        }

        // Xóa các item trước (phòng trường hợp không có ON DELETE CASCADE)
        $items_stmt = $conn->prepare('DELETE FROM order_items WHERE order_id = ?');
        $items_stmt->bind_param('i', $orderId);
        $items_stmt->execute();
        $items_stmt->close();

        // Xóa đơn hàng
        $del_stmt = $conn->prepare('DELETE FROM orders WHERE id = ? AND user_id = ?');
        $del_stmt->bind_param('ii', $orderId, $userId);
        $success = $del_stmt->execute();
        $del_stmt->close();

        $this->disconnect();
        return $success;
    }
}
