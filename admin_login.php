<?php
/**
 * Admin Login System
 * Simple and secure authentication for CEP UR Busogo Campus
 */
session_start();
require_once 'config.php';

// Redirect if already logged in
if (isset($_SESSION['admin'])) {
    header('Location: admin_dashboard.php');
    exit;
}

$error = '';

// Handle login form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password';
    } else {
        try {
            // Connect to database
            $conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
            
            if ($conn->connect_error) {
                throw new Exception('Database connection failed');
            }
            
            // Simple admin check - using default credentials for now
            if ($username === 'admin' && $password === 'cep2024@busogo') {
                $_SESSION['admin'] = $username;
                $_SESSION['last_activity'] = time();
                header('Location: admin_dashboard.php');
                exit;
            } else {
                $error = 'Invalid username or password';
            }
            
            $conn->close();
            
        } catch (Exception $e) {
            $error = 'Login system temporarily unavailable';
            error_log('Login error: ' . $e->getMessage());
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Login</title>
  <link rel="stylesheet" href="CEPU.css">
</head>
<body>
  <h2>Admin Login</h2>
  <form method="POST">
    <input type="text" name="username" placeholder="Username" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">Login</button>
  </form>
  <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
</body>
</html>