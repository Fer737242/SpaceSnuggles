<?php

// This wrapper prevents the "Fatal error: Cannot redeclare class Database" I was having. Used AI and found this solution.
if (!class_exists('Database')) {
    class Database
    {
        private $host = 'mysql';
        private $db_name = 'developmentdb';
        private $username = 'developer';
        private $password = 'secret123';

        public $conn;

        public function getConnection()
        {
            $this->conn = null;

            try {
                $this->conn = new PDO(
                    "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                    $this->username,
                    $this->password
                );
                $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            } catch (PDOException $exception) {
                echo "Connection error: " . $exception->getMessage();
            }

            return $this->conn;
        }
    }
}