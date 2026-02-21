<?php
/**
 * Setup Script - Install Activity Log Table
 * Run this once to create the activity_log table
 */

require_once '../../includes/db.php';
require_once '../../includes/auth.php';

// Only allow admin access
if (!is_logged_in() || !is_admin()) {
    die("Unauthorized access");
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup - Activity Log</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Setup Activity Log Table</h4>
                    </div>
                    <div class="card-body">
                        <?php
                        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                            try {
                                // Read SQL file
                                $sql = file_get_contents(__DIR__ . '/../sql/activity_log.sql');
                                
                                // Remove comments and split by semicolon
                                $statements = array_filter(
                                    array_map('trim',
                                        explode(';', preg_replace('/--.*$/m', '', $sql))
                                    )
                                );
                                
                                $success = true;
                                foreach ($statements as $statement) {
                                    if (!empty($statement)) {
                                        if (!$conn->query($statement)) {
                                            $success = false;
                                            echo '<div class="alert alert-danger">Error: ' . $conn->error . '</div>';
                                            break;
                                        }
                                    }
                                }
                                
                                if ($success) {
                                    echo '<div class="alert alert-success">';
                                    echo '<i class="bi bi-check-circle-fill me-2"></i>';
                                    echo '<strong>Success!</strong> Activity log table created successfully.';
                                    echo '<br><small class="mt-2 d-block">You can now use all enhanced features including bulk operations and inline editing.</small>';
                                    echo '</div>';
                                    
                                    echo '<div class="mt-3">';
                                    echo '<a href="../books/books.php" class="btn btn-primary">Go to Books Page</a> ';
                                    echo '<a href="../index.php" class="btn btn-secondary">Go to Dashboard</a>';
                                    echo '</div>';
                                } else {
                                    echo '<div class="alert alert-warning">';
                                    echo '<strong>Note:</strong> Table might already exist or there was an error.';
                                    echo '</div>';
                                }
                                
                            } catch (Exception $e) {
                                echo '<div class="alert alert-danger">';
                                echo '<strong>Error:</strong> ' . htmlspecialchars($e->getMessage());
                                echo '</div>';
                            }
                        } else {
                            ?>
                            <h5>About Activity Log</h5>
                            <p>The activity log table tracks all admin actions including:</p>
                            <ul>
                                <li>Bulk book operations (activate, deactivate, delete)</li>
                                <li>Inline field updates</li>
                                <li>User management actions</li>
                                <li>System changes</li>
                            </ul>
                            
                            <div class="alert alert-info">
                                <strong>Ready to install?</strong> This will create the <code>activity_log</code> table in your database.
                            </div>
                            
                            <form method="POST">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-database"></i> Create Activity Log Table
                                </button>
                                <a href="../index.php" class="btn btn-secondary">Cancel</a>
                            </form>
                            <?php
                        }
                        ?>
                    </div>
                </div>
                
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0">Manual Installation</h5>
                    </div>
                    <div class="card-body">
                        <p>If automatic installation doesn't work, run this SQL query manually in phpMyAdmin:</p>
                        <pre class="bg-light p-3 rounded"><code><?php echo htmlspecialchars(file_get_contents(__DIR__ . '/../sql/activity_log.sql')); ?></code></pre>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
</body>
</html>
