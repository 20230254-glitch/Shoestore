<?php
require_once ROOT_PATH . '/config/Database.php';

class User {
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

    public function findByUsername($username, $status = 'active') {
        $conn = $this->getConnection();
        $stmt = $conn->prepare('SELECT id, username, email, password, role FROM users WHERE username = ? AND status = ?');
        $stmt->bind_param('ss', $username, $status);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        $this->disconnect();
        return $user;
    }

    public function existsUsernameOrEmail($username, $email) {
        $conn = $this->getConnection();
        $stmt = $conn->prepare('SELECT id FROM users WHERE username = ? OR email = ?');
        $stmt->bind_param('ss', $username, $email);
        $stmt->execute();
        $exists = $stmt->get_result()->num_rows > 0;
        $stmt->close();
        $this->disconnect();
        return $exists;
    }

    public function create($username, $email, $password, $fullName, $role = 'user', $status = 'active') {
        $conn = $this->getConnection();
        $stmt = $conn->prepare('INSERT INTO users (username, email, password, full_name, role, status) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('ssssss', $username, $email, $password, $fullName, $role, $status);
        $ok = $stmt->execute();
        $stmt->close();
        $this->disconnect();
        return $ok;
    }

    public function getById($id) {
        $conn = $this->getConnection();
        $stmt = $conn->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        $this->disconnect();
        return $row;
    }
}
