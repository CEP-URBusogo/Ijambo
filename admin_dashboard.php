<?php
/**
 * Admin Dashboard
 * Simple admin panel for managing daily updates
 */
session_start();
require_once 'config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    header('Location: admin_login.php');
    exit;
}

// Database connection
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_error) {
    die("❌ Database connection failed: " . $conn->connect_error);
}

// Create necessary tables
$conn->query("CREATE TABLE IF NOT EXISTS updates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    update_text TEXT NOT NULL,
    author_name VARCHAR(100) DEFAULT 'Admin',
    photo_path VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$conn->query("CREATE TABLE IF NOT EXISTS admin_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_name VARCHAR(100) UNIQUE,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)");

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Add update
    if ($_POST['action'] === 'add_update') {
        $update_text = trim($_POST['update_text'] ?? '');
        $author_name = trim($_POST['author_name'] ?? 'Admin');
        $photo_path = null;

        // Handle photo upload
        if (!empty($_FILES['photo']['name']) && $_FILES['photo']['error'] === 0) {
            $upload_dir = 'uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            $file_ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array($file_ext, $allowed_types) && $_FILES['photo']['size'] <= 5000000) {
                $new_filename = 'photo_' . time() . '.' . $file_ext;
                $photo_path = $upload_dir . $new_filename;

                if (!move_uploaded_file($_FILES['photo']['tmp_name'], $photo_path)) {
                    $error = "❌ Failed to upload photo.";
                    $photo_path = null;
                }
            } else {
                $error = "❌ Invalid photo format or size too large (max 5MB).";
            }
        }

        if (!empty($update_text) && !isset($error)) {
            $stmt = $conn->prepare("INSERT INTO updates (update_text, author_name, photo_path) VALUES (?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param("sss", $update_text, $author_name, $photo_path);
                if ($stmt->execute()) {
                    $msg = "✅ Update added successfully!";
                } else {
                    $error = "❌ Failed to add update.";
                }
                $stmt->close();
            } else {
                $error = "❌ Database error.";
            }
        } elseif (empty($update_text)) {
            $error = "❌ Please enter update text.";
        }
    }

    // Update username
    elseif ($_POST['action'] === 'update_username') {
        $new_username = trim($_POST['new_username'] ?? '');

        if (!empty($new_username)) {
            $_SESSION['admin'] = htmlspecialchars($new_username, ENT_QUOTES, 'UTF-8');

            $stmt = $conn->prepare("INSERT INTO admin_settings (setting_name, setting_value) 
                                    VALUES ('admin_display_name', ?) 
                                    ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
            if ($stmt) {
                $stmt->bind_param("s", $new_username);
                $stmt->execute();
                $stmt->close();
            }

            $msg = "✅ Username updated successfully!";
        } else {
            $error = "❌ Please enter a username.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CEP UR Busogo Campus</title>
    <link rel="stylesheet" href="CEPU.css">
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; }
        .btn { padding: 0.6rem 1.2rem; border: none; border-radius: 6px; cursor: pointer; }
        .btn-primary { background: #3498db; color: #fff; }
        .btn:hover { opacity: 0.9; }
        .admin-container { max-width: 800px; margin: 2rem auto; padding: 0 1rem; }
        .admin-header { background: #34495e; color: white; padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem; }
        .admin-section { background: white; padding: 1.5rem; margin-bottom: 1.5rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 600; }
        .form-group input, .form-group textarea { width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 4px; }
        .update-item { border: 1px solid #ddd; padding: 1rem; margin-bottom: 1rem; border-radius: 6px; }
        .update-photo { max-width: 200px; margin: 0.5rem 0; border-radius: 4px; }
        .nav-links { margin-top: 1rem; }
        .nav-links a { color: #3498db; margin-right: 1rem; text-decoration: none; }
        .nav-links a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Admin Header -->
        <div class="admin-header">
            <h2>👨‍💼 Admin Dashboard</h2>
            <p>Welcome back, <strong><?php echo htmlspecialchars($_SESSION['admin'], ENT_QUOTES, 'UTF-8'); ?></strong>!</p>
            <div class="nav-links">
                <a href="index.php">🏠 View Website</a>
                <a href="admin_panel.php">⚙️ Admin Panel</a>
                <a href="logout.php">🚪 Logout</a>
            </div>
        </div>

        <!-- Messages -->
        <?php if (isset($msg)): ?>
            <div class="admin-section" style="background:#d4edda;color:#155724;border:1px solid #c3e6cb;">
                <?= $msg ?>
            </div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="admin-section" style="background:#f8d7da;color:#721c24;border:1px solid #f5c6cb;">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <!-- Username Management -->
        <div class="admin-section">
            <h3>👤 Update Display Name</h3>
            <form method="POST">
                <input type="hidden" name="action" value="update_username">
                <div class="form-group">
                    <label for="new_username">Display Name:</label>
                    <input type="text" id="new_username" name="new_username" 
                           value="<?= htmlspecialchars($_SESSION['admin'], ENT_QUOTES, 'UTF-8') ?>" 
                           placeholder="Enter your display name" required>
                </div>
                <button type="submit" class="btn btn-primary">💾 Update Username</button>
            </form>
        </div>

        <!-- Add New Update -->
        <div class="admin-section">
            <h3>📝 Add New Update</h3>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add_update">
                <div class="form-row">
                    <div class="form-group">
                        <label for="author_name">Author Name:</label>
                        <input type="text" id="author_name" name="author_name" 
                               value="<?= htmlspecialchars($_SESSION['admin'], ENT_QUOTES, 'UTF-8') ?>" 
                               placeholder="Enter author name">
                    </div>
                    <div class="form-group">
                        <label for="photo">Upload Photo (Optional):</label>
                        <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png,.gif">
                        <small>Max 10MB - JPG, PNG, GIF formats</small>
                    </div>
                </div>
                <div class="form-group">
                    <label for="update_text">Update Text:</label>
                    <textarea id="update_text" name="update_text" rows="4" placeholder="Enter your update text here..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">📢 Add Update</button>
            </form>
        </div>


        <!-- Recent Updates -->
        <div class="admin-section">
            <h3>📋 Recent Updates</h3>
            <?php
            $result = $conn->query("SELECT * FROM updates ORDER BY created_at DESC LIMIT 10");
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $date = htmlspecialchars(date('M j, Y \a\t g:i A', strtotime($row['created_at'])), ENT_QUOTES, 'UTF-8');
                    $text = htmlspecialchars($row['update_text'], ENT_QUOTES, 'UTF-8');
                    $author = htmlspecialchars($row['author_name'] ?? 'Admin', ENT_QUOTES, 'UTF-8');
                    $photo = $row['photo_path'] ?? null;

                    echo "<div class='update-item'>";
                    echo "<p><strong>$author</strong> - <em>$date</em></p>";
                    if ($photo && file_exists(__DIR__ . '/' . $photo)) {
                        echo "<img src='$photo' alt='Update photo' class='update-photo'>";
                    }
                    echo "<p>$text</p>";
                    echo "</div>";
                }
            } else {
                echo "<p>No updates yet. Add your first update above!</p>";
            }
            ?>
        </div>
    </div>
</body>
</html>
