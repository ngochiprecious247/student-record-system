<?php
// [OO-Design] Configuration class to manage application settings
class Config {
    // Application environment (development, testing, production)
    const ENVIRONMENT = 'development';
    
    // Database configuration
    const DB_HOST = 'localhost';
    const DB_NAME = 'student_record_system';
    const DB_USER = 'root';
    const DB_PASS = '';
    
    // Application paths
    const BASE_URL = 'http://localhost/student_record_system';
    const APP_ROOT = __DIR__ . '/..';
    const VIEWS_PATH = __DIR__ . '/../views';
    
    // Session configuration
    const SESSION_NAME = 'srs_session';
    const SESSION_LIFETIME = 3600; // 1 hour
    
    // User roles
    const ROLE_ADMIN = 'admin';
    const ROLE_TEACHER = 'teacher';
    const ROLE_STUDENT = 'student';
    
    // Assessment types and weights
    const ASSESSMENT_CA = 'ca';
    const ASSESSMENT_EXAM = 'exam';
    const ASSESSMENT_ASSIGNMENT = 'assignment';
    
    const DEFAULT_CA_WEIGHT = 0.3;
    const DEFAULT_EXAM_WEIGHT = 0.7;
    const ASSIGNMENT_MAX_WEIGHT = 0.2;
    
    // Grading scale
    const GRADING_SCALE = [
        'A' => ['min' => 70, 'points' => 5.0],
        'B' => ['min' => 60, 'points' => 4.0],
        'C' => ['min' => 50, 'points' => 3.0],
        'D' => ['min' => 45, 'points' => 2.0],
        'F' => ['min' => 0, 'points' => 0.0]
    ];
    
    // Semester types
    const SEMESTER_FALL = 'Fall';
    const SEMESTER_SPRING = 'Spring';
}

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set timezone
date_default_timezone_set('UTC');

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_name(Config::SESSION_NAME);
    session_set_cookie_params(Config::SESSION_LIFETIME);
    session_start();
}

// Auto-load classes
spl_autoload_register(function ($class_name) {
    $file = __DIR__ . "/../models/{$class_name}.php";
    if (file_exists($file)) {
        require_once $file;
    }
});

// Database connection function
function getDBConnection() {
    static $conn = null;
    
    if ($conn === null) {
        try {
            $dsn = "mysql:host=" . Config::DB_HOST . ";dbname=" . Config::DB_NAME . ";charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            
            $conn = new PDO($dsn, Config::DB_USER, Config::DB_PASS, $options);
        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }
    
    return $conn;
}

// Helper function to check user authentication
function isAuthenticated() {
    return isset($_SESSION['user_id']) && isset($_SESSION['role']);
}

// Helper function to check user role
function hasRole($role) {
    return isAuthenticated() && $_SESSION['role'] === $role;
}

// Helper function to redirect
function redirect($path) {
    header("Location: " . Config::BASE_URL . $path);
    exit();
}

// CSRF Protection
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        die('CSRF token validation failed');
    }
}

// Generate and store CSRF token if not exists
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
