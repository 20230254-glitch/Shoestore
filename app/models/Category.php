<?php
require_once ROOT_PATH . '/config/Database.php';

class Category {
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

    public function getAllActive() {
        $conn = $this->getConnection();
        $result = $conn->query('SELECT id, name FROM categories WHERE status = "active" ORDER BY name');
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $this->disconnect();
        return $rows;
    }
}
