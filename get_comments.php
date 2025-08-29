<?php
/**
 * Simple Comment Display System
 * Shows recent comments from the database
 */
require_once 'config.php';
session_start();

try {
    // Connect to database
    $conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
    
    if ($conn->connect_error) {
        throw new Exception('Database connection failed');
    }
    
    // Create comments table if it doesn't exist
    $conn->query("CREATE TABLE IF NOT EXISTS comments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        comment TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Get recent comments
    $result = $conn->query("SELECT id, comment, created_at FROM comments ORDER BY created_at DESC LIMIT 20");
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $id = (int)$row['id'];
            $comment = htmlspecialchars($row['comment'], ENT_QUOTES, 'UTF-8');
            $date = date('M j, Y \a\t g:i A', strtotime($row['created_at']));
            
            echo "<div class='comment-item'>";
            echo "<p><strong>Anonymous</strong> <em>($date)</em></p>";
            echo "<p>$comment</p>";
            
            // Show delete button if user is admin
            if (isset($_SESSION['admin'])) {
                echo "<button class='deleteBtn btn-small' data-id='$id'>❌ Delete</button>";
            }
            
            echo "</div>";
        }
    } else {
        echo "<p>No comments yet. Be the first to comment!</p>";
    }
    
    $conn->close();
    
} catch (Exception $e) {
    error_log('Get comments error: ' . $e->getMessage());
    echo "<p style='color:orange'>Comments temporarily unavailable.</p>";
}
