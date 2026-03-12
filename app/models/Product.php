<?php
require_once ROOT_PATH . '/config/Database.php';

class Product {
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

    public function getFeatured($limit = 8) {
        $conn = $this->getConnection();
        $result = $conn->query('SELECT id, name, brand, price, image FROM products WHERE status = "active" LIMIT ' . (int)$limit);
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $this->disconnect();
        return $rows;
    }

    public function getList($filters = [], $limit = 12, $offset = 0) {
        $conn = $this->getConnection();
        $query = 'SELECT p.id, p.name, p.brand, p.price, p.image, p.quantity FROM products p WHERE p.status = "active"';
        $params = [];
        $types = '';
        if (!empty($filters['search'])) {
            $query .= ' AND (p.name LIKE ? OR p.brand LIKE ?)';
            $s = '%' . $filters['search'] . '%';
            $params[] = $s;
            $params[] = $s;
            $types .= 'ss';
        }
        if (!empty($filters['category_id'])) {
            $query .= ' AND p.category_id = ?';
            $params[] = $filters['category_id'];
            $types .= 'i';
        }
        $query .= ' ORDER BY p.name LIMIT ? OFFSET ?';
        $params[] = $limit;
        $params[] = $offset;
        $types .= 'ii';
        $stmt = $conn->prepare($query);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        $this->disconnect();
        return $rows;
    }

    public function count($filters = []) {
        $conn = $this->getConnection();
        $query = 'SELECT COUNT(*) as total FROM products p WHERE p.status = "active"';
        $params = [];
        $types = '';
        if (!empty($filters['search'])) {
            $query .= ' AND (p.name LIKE ? OR p.brand LIKE ?)';
            $s = '%' . $filters['search'] . '%';
            $params[] = $s;
            $params[] = $s;
            $types .= 'ss';
        }
        if (!empty($filters['category_id'])) {
            $query .= ' AND p.category_id = ?';
            $params[] = $filters['category_id'];
            $types .= 'i';
        }
        if (!empty($params)) {
            $stmt = $conn->prepare($query);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            $total = $stmt->get_result()->fetch_assoc()['total'];
            $stmt->close();
        } else {
            $total = $conn->query($query)->fetch_assoc()['total'];
        }
        $this->disconnect();
        return $total;
    }

    public function getById($id) {
        $conn = $this->getConnection();
        $stmt = $conn->prepare('SELECT * FROM products WHERE id = ? AND status = "active"');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        $this->disconnect();
        return $row;
    }

    public function getSizes($productId) {
        $conn = $this->getConnection();
        $result = $conn->query("SELECT size FROM product_sizes WHERE product_id = " . (int)$productId);
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $this->disconnect();
        return $rows;
    }

    public function getColors($productId) {
        $conn = $this->getConnection();
        $result = $conn->query("SELECT color FROM product_colors WHERE product_id = " . (int)$productId);
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $this->disconnect();
        return $rows;
    }

    public function getRating($productId) {
        $conn = $this->getConnection();
        $row = $conn->query("SELECT ROUND(AVG(rating),1) avg_star, COUNT(*) total FROM reviews WHERE product_id = " . (int)$productId)->fetch_assoc();
        $this->disconnect();
        return $row ?: ['avg_star' => 0, 'total' => 0];
    }

    public function getRelated($productId, $categoryId, $limit = 4) {
        $conn = $this->getConnection();
        $pid = (int)$productId;
        $cid = (int)$categoryId;
        $result = $conn->query("SELECT id, name, price, image FROM products WHERE category_id = $cid AND id != $pid LIMIT " . (int)$limit);
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $this->disconnect();
        return $rows;
    }
}
