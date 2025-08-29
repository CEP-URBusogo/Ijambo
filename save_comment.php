<?php
/**
 * Enhanced Comment Save System
 * Saves community comments with email and name to database
 */
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $comment = trim($_POST['comment'] ?? '');
    $author_name = trim($_POST['author_name'] ?? '');
    $author_email = trim($_POST['author_email'] ?? '');
    
    // Validation
    if (empty($comment)) {
        echo json_encode([
            'success' => false, 
            'message' => 'Please enter a comment before submitting.'
        ]);
        exit;
    }
    
    if (strlen($comment) > 1000) {
        echo json_encode([
            'success' => false, 
            'message' => 'Comment is too long. Please keep it under 1000 characters.'
        ]);
        exit;
    }
    
    // Validate email if provided
    if (!empty($author_email) && !filter_var($author_email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode([
            'success' => false, 
            'message' => 'Please enter a valid email address.'
        ]);
        exit;
    }
    
    // Set default name if empty
    if (empty($author_name)) {
        $author_name = 'Anonymous';
    }
    
    try {
        // Connect to database
        $conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
        
        if ($conn->connect_error) {
            throw new Exception('Database connection failed');
        }
        
        // Create enhanced comments table
        $conn->query("CREATE TABLE IF NOT EXISTS comments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            comment TEXT NOT NULL,
            author_name VARCHAR(100) DEFAULT 'Anonymous',
            author_email VARCHAR(255) NULL,
            ip_address VARCHAR(45) NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        
        // Get IP address for logging
        $ip_address = $_SERVER['REMOTE_ADDR'] ?? null;
        
        // Insert comment with all fields
        $stmt = $conn->prepare("INSERT INTO comments (comment, author_name, author_email, ip_address) VALUES (?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("ssss", $comment, $author_name, $author_email, $ip_address);
            if ($stmt->execute()) {
                $response_name = ($author_name !== 'Anonymous') ? $author_name : 'friend';
                echo json_encode([
                    'success' => true, 
                    'message' => "Thank you, $response_name! Your comment has been submitted and will appear shortly. We appreciate your participation in our community!",
                    'author' => $author_name
                ]);
            } else {
                throw new Exception('Failed to save comment to database');
            }
            $stmt->close();
        } else {
            throw new Exception('Database preparation failed');
        }
        
        $conn->close();
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false, 
            'message' => 'We are experiencing technical difficulties. Please try submitting your comment again in a moment.'
        ]);
        error_log('Comment save error: ' . $e->getMessage());
    }
} else {
    echo json_encode([
        'success' => false, 
        'message' => 'Invalid request. Please use the comment form on the website.'
    ]);
}
?>
