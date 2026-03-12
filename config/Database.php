<?php
// Database connection configuration
class Database {
    private $host = 'localhost';
    private $db_name = 'shoestore';
    private $username = 'root';
    private $password = '';
    private $connection;

    public function connect() {
        $this->connection = new mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->db_name
        );

        // Check connection
        if ($this->connection->connect_error) {
            die("Connection failed: " . $this->connection->connect_error);
        }

        // Set charset
        $this->connection->set_charset("utf8mb4");

        return $this->connection;
    }

    public function disconnect() {
        if ($this->connection) {
            $this->connection->close();
        }
    }
}

