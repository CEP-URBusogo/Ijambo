<?php
require_once 'config.php';

class Database {
    private $connection;
    private static $instance = null;

    private function __construct() {
        try {
            // First connect without selecting database
            $this->connection = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD);
            
            if ($this->connection->connect_error) {
                throw new Exception("Database server connection failed: " . $this->connection->connect_error);
            }

            // Create database if it doesn't exist
            $sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
            if (!$this->connection->query($sql)) {
                throw new Exception("Error creating database: " . $this->connection->error);
            }

            // Connect to the specific database
            $this->connection->select_db(DB_NAME);
            
            // Set charset to prevent SQL injection
            $this->connection->set_charset("utf8mb4");
            
            // Create necessary tables
            $this->createTables();
            
        } catch (Exception $e) {
            error_log("Database connection error: " . $e->getMessage());
            die("Database connection failed. Please try again later.");
        }
    }

    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->connection;
    }

    // Prepared statement helper
    public function prepare($sql) {
        return $this->connection->prepare($sql);
    }

    // Escape string helper
    public function escape($string) {
        return $this->connection->real_escape_string($string);
    }

    // Query helper with error handling
    public function query($sql) {
        $result = $this->connection->query($sql);
        if (!$result) {
            error_log("Database query error: " . $this->connection->error);
            return false;
        }
        return $result;
    }

    public function getLastInsertId() {
        return $this->connection->insert_id;
    }

    public function getAffectedRows() {
        return $this->connection->affected_rows;
    }
    
    /**
     * Create necessary database tables
     */
    private function createTables() {
        $tables = [
            // Comments table
            'comments' => "
                CREATE TABLE IF NOT EXISTS comments (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    comment TEXT NOT NULL,
                    author_name VARCHAR(100) DEFAULT 'Anonymous',
                    author_email VARCHAR(255) NULL,
                    ip_address VARCHAR(45) NULL,
                    user_agent TEXT NULL,
                    status ENUM('pending', 'approved', 'rejected') DEFAULT 'approved',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    INDEX idx_status (status),
                    INDEX idx_created (created_at)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ",
            
            // Updates table
            'updates' => "
                CREATE TABLE IF NOT EXISTS updates (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    update_text TEXT NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    INDEX idx_created (created_at)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ",
            
            // Admins table
            'admins' => "
                CREATE TABLE IF NOT EXISTS admins (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    username VARCHAR(50) UNIQUE NOT NULL,
                    password VARCHAR(255) NOT NULL,
                    email VARCHAR(255) NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    last_login TIMESTAMP NULL,
                    is_active TINYINT(1) DEFAULT 1,
                    INDEX idx_username (username),
                    INDEX idx_active (is_active)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            "
        ];
        
        foreach ($tables as $tableName => $sql) {
            if (!$this->query($sql)) {
                error_log("Failed to create table: $tableName");
            }
        }
        
        // Create default admin if none exists
        $this->createDefaultAdmin();
    }
    
    /**
     * Create default admin account if none exists
     */
    private function createDefaultAdmin() {
        $checkStmt = $this->prepare("SELECT COUNT(*) as count FROM admins");
        
        if ($checkStmt) {
            $checkStmt->execute();
            $result = $checkStmt->get_result();
            $row = $result->fetch_assoc();
            
            if ($row['count'] == 0) {
                // Create default admin (change these credentials in production!)
                $defaultUsername = 'admin';
                $defaultPassword = 'cep2024@busogo'; // Change this!
                $hashedPassword = password_hash($defaultPassword, PASSWORD_DEFAULT);
                $defaultEmail = 'admin@cepurbusogo.rw';
                
                $insertStmt = $this->prepare("INSERT INTO admins (username, password, email) VALUES (?, ?, ?)");
                $insertStmt->bind_param('sss', $defaultUsername, $hashedPassword, $defaultEmail);
                $insertStmt->execute();
                $insertStmt->close();
                
                error_log("Default admin created - Username: $defaultUsername, Password: $defaultPassword");
            }
            
            $checkStmt->close();
        }
    }
}

// Get database instance
$db = Database::getInstance();
$conn = $db->getConnection();
?>
