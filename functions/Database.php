<?php

class Database {
    private $conn;

    public function __construct() {
        $config = require __DIR__ . '/.dbconfig.php';

        $this->conn = new mysqli(
            $config['host'],
            $config['username'],
            $config['password'],
            $config['database']
        );

        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
    }

    public function getConnection() {
        return $this->conn;
    }

public function getConn() { 
return $this->db->getConnection();
 }
}
