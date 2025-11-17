<?php
class DatabaseConnection {
    private $connection;
    private $hostName = 'localhost';
    private $dataBaseName = 'taskflow_db';
    private $userName = 'root';
    private $passWord = '';
    
    public function __construct() {
        try {
            $dsn = "mysql:host={$this->hostName};dbname={$this->dataBaseName};charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ];
            $this->connection = new PDO($dsn, $this->userName, $this->passWord, $options);
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }
    
    public function getConnection() {
        return $this->connection;
    }
}

