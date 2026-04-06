<?php

class Database {
    private $conn;
    private $stmt;

    public function __construct() {
        $dsn = 'mysql:host=localhost;dbname=noetix-app;charset=utf8mb4';
        $username = 'root';
        $password = 'Yarge2298**';
        
        $this->conn = new PDO($dsn, $username, $password);
        $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function query($sql, $params = []) {
        $this->stmt = $this->conn->prepare($sql);
        $this->stmt->execute($params);
        return $this;
    }

    public function get() {
        return $this->stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function firstOrFail() {
        $result = $this->stmt->fetch(PDO::FETCH_ASSOC);
        if (!$result) {
            throw new Exception('Record not found');
        }
        return $result;
    }
}