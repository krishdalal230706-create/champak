<?php
/**
 * Database Connection Config
 */

if (!defined('SMTP_USER')) {
    define('SMTP_USER', 'krishdalal230706@gmail.com');
}
if (!defined('SMTP_PASS')) {
    define('SMTP_PASS', 'djtl mcsi twkw yshh');
}

class Database {
    private $host = "127.0.0.1";
    private $port = "3306";
    private $db_name = "yuvalay_db";
    private $username = "root";
    private $password = "Krish@23072006";
    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            $dsn = "mysql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name . ";charset=utf8mb4";
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch(PDOException $exception) {
            // Render basic error message or return null
            error_log("Database connection error: " . $exception->getMessage());
            die("Database Connection Error. Please verify database is running.");
        }

        return $this->conn;
    }
}
