<?php
require_once ROOT_PATH . '/config/Database.php';

class Article {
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

    public function getListActive() {
        $conn = $this->getConnection();
        $result = $conn->query("SELECT id, title, summary, thumbnail, created_at FROM articles WHERE status = 'active' ORDER BY created_at DESC");
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $this->disconnect();
        return $rows;
    }

    public function getById($id) {
        $conn = $this->getConnection();
        $stmt = $conn->prepare("SELECT * FROM articles WHERE id = ? AND status = 'active'");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        $this->disconnect();
        return $row;
    }
}
