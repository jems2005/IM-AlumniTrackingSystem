<?php
/**
 * Header Template
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../classes/User.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?> - Alumni Tracking System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body<?php echo User::isLoggedIn() ? ' class="logged-in"' : ''; ?>>

<?php if (User::isLoggedIn()): ?>
<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php?page=dashboard">
            <i class="bi bi-mortarboard"></i> ProAlumni Connect
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <span class="nav-link">
                        <i class="bi bi-person-circle"></i> 
                        <?php echo $_SESSION['username']; ?> 
                        (<?php echo ucfirst(str_replace('_', ' ', $_SESSION['role'])); ?>)
                    </span>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=logout">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Sidebar Navigation -->
<div class="row no-gutters">
    <div class="col-md-3 col-lg-2">
        <nav class="sidebar">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=dashboard">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=alumni">
                        <i class="bi bi-people"></i> Alumni
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=employment">
                        <i class="bi bi-briefcase"></i> Employment
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=events">
                        <i class="bi bi-calendar-event"></i> Events
                    </a>
                </li>
                <?php if (User::hasRole('admin')): ?>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=schools">
                        <i class="bi bi-building"></i> Schools
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=users">
                        <i class="bi bi-shield-lock"></i> Users
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
    <div class="col-md-9 col-lg-10">
        <div class="main-content">
            <?php displayFlash(); ?>
<?php endif; ?>
