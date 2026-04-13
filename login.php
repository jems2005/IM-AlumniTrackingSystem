<?php
/**
 * Login Page
 */

require_once 'includes/config.php';
require_once 'classes/User.php';
require_once 'includes/helpers.php';

if (User::isLoggedIn()) {
    redirect('index.php?page=dashboard');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        $user = new User();
        if ($user->login($username, $password)) {
            redirect('index.php?page=dashboard');
        } else {
            $error = 'Invalid username or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ProAlumni Connect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="login-title">
                <i class="bi bi-mortarboard"></i> ProAlumni Connect
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                    <small class="form-text text-muted">Demo: admin / saintbenedict_admin / riverside_admin</small>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                    <small class="form-text text-muted">Demo: any password (use 'password' for testing)</small>
                </div>

                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>

            <hr>

            <div class="alert alert-info" role="alert">
                <strong>Demo Credentials:</strong>
                <ul class="mb-0 mt-2">
                    <li><strong>Admin:</strong> username: admin</li>
                    <li><strong>School Admin 1:</strong> username: saintbenedict_admin</li>
                    <li><strong>School Admin 2:</strong> username: riverside_admin</li>
                    <li><strong>Password:</strong> password</li>
                </ul>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
