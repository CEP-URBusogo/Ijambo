<?php
/**
 * Simple Delete Comment System
 * Allows admins to delete comments
 */
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if user is admin
    if (!isset($_SESSION['admin'])) {
        echo json_encode(['success' => false, 'message' => 'Access denied']);
        exit;
    }
    
    $id = (int)($_POST['id'] ?? 0);
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid comment ID']);
        exit;
    }
    
    try {
        // Connect to database
        $conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
        
        if ($conn->connect_error) {
            throw new Exception('Database connection failed');
        }
        
        // Delete comment
        $stmt = $conn->prepare("DELETE FROM comments WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Comment deleted']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to delete']);
            }
            $stmt->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'Database error']);
        }
        
        $conn->close();
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Server error']);
        error_log('Delete comment error: ' . $e->getMessage());
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
