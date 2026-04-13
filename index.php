<?php
/**
 * Main Router - ProAlumni Connect
 * Alumni Tracking System
 */

require_once 'includes/config.php';
require_once 'includes/helpers.php';
require_once 'classes/User.php';

// Page routing
$page = $_GET['page'] ?? 'dashboard';

// Handle logout
if ($page === 'logout') {
    User::logout();
    redirect('login.php');
}

// Check authentication for protected pages
$publicPages = ['login'];
if (!in_array($page, $publicPages) && !User::isLoggedIn()) {
    redirect('login.php');
}

// Include header
require_once 'includes/header.php';

// Route to appropriate page
$pagePath = 'pages/' . basename($page) . '.php';

if (file_exists($pagePath)) {
    require_once $pagePath;
} else {
    if (User::isLoggedIn()) {
        echo '<div class="alert alert-danger">Page not found.</div>';
    }
}

// Include footer
require_once 'includes/footer.php';
