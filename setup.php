<?php
/**
 * Database Setup Script
 * Run this file once to create all tables and seed data
 * Access: http://localhost/Abella-AlumniTrackingSystem/setup.php
 */

require_once 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup - ProAlumni Connect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="login-title">
                <i class="bi bi-wrench"></i> Setup Database
            </div>

            <div class="alert alert-warning">
                <strong>Warning:</strong> This will create all database tables. Run only once!
            </div>

            <form method="POST" action="">
                <button type="submit" class="btn btn-danger w-100">
                    <i class="bi bi-play-circle"></i> Initialize Database
                </button>
            </form>

            <hr>

            <div class="alert alert-info" role="alert">
                <strong>Default Credentials:</strong>
                <ul class="mb-0 mt-2">
                    <li><strong>Admin:</strong> admin / password</li>
                    <li><strong>School Admin 1:</strong> saintbenedict_admin / password</li>
                    <li><strong>School Admin 2:</strong> riverside_admin / password</li>
                </ul>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
} else {
    // Create database and tables
    $db = new mysqli(DB_HOST, DB_USER, DB_PASS);
    
    if ($db->connect_error) {
        die('Connection failed: ' . $db->connect_error);
    }

    // Read and execute SQL file
    $sql = file_get_contents('database_schema.sql');
    
    // Execute queries
    if ($db->multi_query($sql)) {
        do {
            if ($result = $db->store_result()) {
                $result->free();
            }
        } while ($db->next_result());

        echo '<!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Setup Complete</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <link rel="stylesheet" href="assets/css/style.css">
        </head>
        <body>
            <div class="login-container">
                <div class="login-box text-center">
                    <div class="login-title" style="color: green;">
                        <i class="bi bi-check-circle"></i> Setup Complete!
                    </div>

                    <div class="alert alert-success">
                        All database tables have been created successfully!
                    </div>

                    <p class="mb-3">You can now login with the default credentials:</p>
                    <ul class="text-start">
                        <li><strong>Admin:</strong> admin / password</li>
                        <li><strong>School Admin 1:</strong> saintbenedict_admin / password</li>
                        <li><strong>School Admin 2:</strong> riverside_admin / password</li>
                    </ul>

                    <a href="login.php" class="btn btn-primary mt-3">
                        <i class="bi bi-box-arrow-right"></i> Go to Login
                    </a>

                    <div class="alert alert-warning mt-3">
                        <small>For security, delete setup.php from your server after setup.</small>
                    </div>
                </div>
            </div>

            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        </body>
        </html>';
    } else {
        echo 'Error creating tables: ' . $db->error;
    }

    $db->close();
}
?>
