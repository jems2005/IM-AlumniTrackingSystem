<?php
/**
 * Database Configuration File
 * Alumni Tracking System - ProAlumni Connect
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'alumni_tracking_db');

// Application Settings
define('APP_NAME', 'ProAlumni Connect');
define('APP_VERSION', '1.0.0');
define('UPLOAD_DIR', dirname(__DIR__) . '/uploads/');

// Session Configuration
session_start();

// Error Reporting
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);
