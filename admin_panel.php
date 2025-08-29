<?php
/**
 * Advanced Admin Panel
 * Comprehensive administration interface for CEP UR Busogo Campus website
 */
require_once 'security.php';
require_once 'database.php';

// Check authentication
if (!Security::isAdmin() || !Security::checkSessionTimeout()) {
    Security::redirect('admin_login.php', 'Please log in to continue', 'error');
}

$db = Database::getInstance();
$message = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['action'])) {
            switch ($_POST['action']) {
                case 'moderate_comment':
                    $commentId = (int)$_POST['comment_id'];
                    $status = $_POST['status'];
                    
                    if (!in_array($status, ['approved', 'rejected', 'pending'])) {
                        throw new Exception('Invalid status');
                    }
                    
                    $stmt = $db->prepare("UPDATE comments SET status = ? WHERE id = ?");
                    $stmt->bind_param('si', $status, $commentId);
                    
                    if ($stmt->execute()) {
                        $message = "Comment status updated to: $status";
                    } else {
                        throw new Exception('Failed to update comment');
                    }
                    $stmt->close();
                    break;
                    
                case 'delete_update':
                    $updateId = (int)$_POST['update_id'];
                    $stmt = $db->prepare("DELETE FROM updates WHERE id = ?");
                    $stmt->bind_param('i', $updateId);
                    
                    if ($stmt->execute()) {
                        $message = "Update deleted successfully";
                    } else {
                        throw new Exception('Failed to delete update');
                    }
                    $stmt->close();
                    break;
            }
        }
    } catch (Exception $e) {
        $error = $e->getMessage();
        error_log('Admin panel error: ' . $e->getMessage());
    }
}

// Get statistics
try {
    $stats = [];
    
    // Comment statistics
    $result = $db->query("SELECT status, COUNT(*) as count FROM comments GROUP BY status");
    while ($row = $result->fetch_assoc()) {
        $stats['comments'][$row['status']] = $row['count'];
    }
    
    // Total updates
    $result = $db->query("SELECT COUNT(*) as count FROM updates");
    $row = $result->fetch_assoc();
    $stats['total_updates'] = $row['count'];
    
} catch (Exception $e) {
    error_log('Stats error: ' . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - CEP UR Busogo Campus</title>
    <link rel="stylesheet" href="CEPU.css">
    <style>
        .admin-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        .admin-nav {
            background: #34495e;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
        }
        .admin-nav a {
            color: #fff;
            margin-right: 1rem;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            text-decoration: none;
        }
        .admin-nav a:hover {
            background: #2c3e50;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: #fff;
            padding: 1.5rem;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #27ae60;
        }
        .admin-section {
            background: #fff;
            padding: 1.5rem;
            margin-bottom: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .comment-item {
            border: 1px solid #ddd;
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 6px;
        }
        .comment-pending {
            border-left: 4px solid #f39c12;
        }
        .comment-approved {
            border-left: 4px solid #27ae60;
        }
        .comment-rejected {
            border-left: 4px solid #e74c3c;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Admin Navigation -->
        <div class="admin-nav">
            <h2>Admin Panel - Welcome, <?php echo htmlspecialchars($_SESSION['admin'], ENT_QUOTES, 'UTF-8'); ?>!</h2>
            <a href="index.php">🏠 View Site</a>
            <a href="admin_dashboard.php">📝 Manage Updates</a>
            <a href="admin_panel.php">⚙️ Admin Panel</a>
            <a href="logout.php">🚪 Logout</a>
        </div>
        
        <!-- Messages -->
        <?php if ($message): ?>
            <div class="flash-message flash-success"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="flash-message flash-error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        
        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['comments']['approved'] ?? 0; ?></div>
                <div>Approved Comments</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['comments']['pending'] ?? 0; ?></div>
                <div>Pending Comments</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['comments']['rejected'] ?? 0; ?></div>
                <div>Rejected Comments</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['total_updates'] ?? 0; ?></div>
                <div>Total Updates</div>
            </div>
        </div>
        
        <!-- Comment Moderation -->
        <div class="admin-section">
            <h3>💬 Comment Moderation</h3>
            <?php
            try {
                $stmt = $db->prepare("SELECT * FROM comments ORDER BY created_at DESC LIMIT 20");
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $id = $row['id'];
                        $status = $row['status'];
                        $author = htmlspecialchars($row['author_name'] ?: 'Anonymous', ENT_QUOTES, 'UTF-8');
                        $comment = htmlspecialchars($row['comment'], ENT_QUOTES, 'UTF-8');
                        $date = htmlspecialchars($row['created_at'], ENT_QUOTES, 'UTF-8');
                        $ip = htmlspecialchars($row['ip_address'] ?? 'Unknown', ENT_QUOTES, 'UTF-8');
                        
                        echo "<div class='comment-item comment-$status'>";
                        echo "<p><strong>$author</strong> ($date) - IP: $ip</p>";
                        echo "<p>$comment</p>";
                        echo "<p>Status: <strong>" . ucfirst($status) . "</strong></p>";
                        
                        echo "<form method='POST' style='display: inline;'>";
                        echo "<input type='hidden' name='action' value='moderate_comment'>";
                        echo "<input type='hidden' name='comment_id' value='$id'>";
                        echo "<select name='status'>";
                        echo "<option value='pending'" . ($status == 'pending' ? ' selected' : '') . ">Pending</option>";
                        echo "<option value='approved'" . ($status == 'approved' ? ' selected' : '') . ">Approved</option>";
                        echo "<option value='rejected'" . ($status == 'rejected' ? ' selected' : '') . ">Rejected</option>";
                        echo "</select>";
                        echo "<button type='submit' class='btn btn-small'>Update</button>";
                        echo "</form>";
                        
                        echo "</div>";
                    }
                } else {
                    echo "<p>No comments found.</p>";
                }
                $stmt->close();
            } catch (Exception $e) {
                echo "<p style='color: red;'>Error loading comments: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "</p>";
            }
            ?>
        </div>
        
        <!-- Update Management -->
        <div class="admin-section">
            <h3>📝 Recent Updates Management</h3>
            <?php
            try {
                $stmt = $db->prepare("SELECT * FROM updates ORDER BY created_at DESC LIMIT 10");
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $id = $row['id'];
                        $text = htmlspecialchars($row['update_text'], ENT_QUOTES, 'UTF-8');
                        $date = htmlspecialchars($row['created_at'], ENT_QUOTES, 'UTF-8');
                        
                        echo "<div class='comment-item'>";
                        echo "<p><strong>$date</strong></p>";
                        echo "<p>$text</p>";
                        
                        echo "<form method='POST' style='display: inline;'>";
                        echo "<input type='hidden' name='action' value='delete_update'>";
                        echo "<input type='hidden' name='update_id' value='$id'>";
                        echo "<button type='submit' class='btn btn-small' style='background: #e74c3c;' onclick='return confirm(\"Delete this update?\")'>🗑️ Delete</button>";
                        echo "</form>";
                        
                        echo "</div>";
                    }
                } else {
                    echo "<p>No updates found.</p>";
                }
                $stmt->close();
            } catch (Exception $e) {
                echo "<p style='color: red;'>Error loading updates: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "</p>";
            }
            ?>
        </div>
        
        <!-- System Information -->
        <div class="admin-section">
            <h3>🔧 System Information</h3>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo PHP_VERSION; ?></div>
                    <div>PHP Version</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo DB_NAME; ?></div>
                    <div>Database Name</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo date('M j, Y'); ?></div>
                    <div>Today's Date</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?></div>
                    <div>Web Server</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
