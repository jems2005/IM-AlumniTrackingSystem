<?php
/**
 * Helper Functions
 */

/**
 * Sanitize input to prevent XSS
 */
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Validate year
 */
function isValidYear($year) {
    return is_numeric($year) && $year >= 1900 && $year <= date('Y');
}

/**
 * Format date
 */
function formatDate($date) {
    return date('M d, Y', strtotime($date));
}

/**
 * Format datetime
 */
function formatDateTime($datetime) {
    return date('M d, Y h:i A', strtotime($datetime));
}

/**
 * Redirect
 */
function redirect($location) {
    header('Location: ' . $location);
    exit;
}

/**
 * Set flash message
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Get flash message
 */
function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Display flash message
 */
function displayFlash() {
    $flash = getFlash();
    if ($flash) {
        $alertClass = $flash['type'] === 'success' ? 'alert-success' : 'alert-danger';
        echo '<div class="alert ' . $alertClass . ' alert-dismissible fade show" role="alert">';
        echo htmlspecialchars($flash['message']);
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
        echo '</div>';
    }
}

/**
 * Check if user is authorized (Admin)
 */
function requireAdmin() {
    if (!User::isLoggedIn() || !User::hasRole('admin')) {
        redirect('index.php?page=login');
    }
}

/**
 * Check if user is authorized (Admin or School Admin)
 */
function requireAuth() {
    if (!User::isLoggedIn()) {
        redirect('index.php?page=login');
    }
}

/**
 * Get page title
 */
function getPageTitle($page) {
    $titles = [
        'dashboard' => 'Dashboard',
        'alumni' => 'Alumni Management',
        'schools' => 'Schools Management',
        'employment' => 'Employment Management',
        'events' => 'Events Management',
        'users' => 'Users Management'
    ];
    
    return $titles[$page] ?? 'ProAlumni Connect';
}

/**
 * Pagination
 */
function getPagination(int $page, int $limit, int $total) {
    $page = max(1, $page);
    $totalPages = ceil($total / $limit);
    
    return [
        'page' => $page,
        'limit' => $limit,
        'offset' => ($page - 1) * $limit,
        'totalPages' => $totalPages,
        'total' => $total
    ];
}
