<?php
// [OO-Design] Front Controller - Single entry point for all requests

// Define application root path
define('APP_ROOT', dirname(__DIR__));

// Simple autoloader
spl_autoload_register(function ($class) {
    // Project-specific namespace prefix
    $prefix = 'App\\';
    
    // Base directory for the namespace prefix
    $base_dir = APP_ROOT . '/app/';
    
    // Does the class use the namespace prefix?
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        // No, move to the next registered autoloader
        return;
    }
    
    // Get the relative class name
    $relative_class = substr($class, $len);
    
    // Replace the namespace prefix with the base directory, replace namespace
    // separators with directory separators in the relative class name, append
    // with .php
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    // If the file exists, require it
    if (file_exists($file)) {
        require $file;
    }
});

// Start session
session_start();

// Include configuration
require_once APP_ROOT . '/app/config/config.php';

// Set error reporting based on environment
if (Config::ENVIRONMENT === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Generate CSRF token if it doesn't exist
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Helper function to get the current URL path
function getCurrentPath() {
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    // Remove the base path if the app is in a subdirectory
    $basePath = parse_url(Config::BASE_URL, PHP_URL_PATH);
    if ($basePath && strpos($path, $basePath) === 0) {
        $path = substr($path, strlen($basePath));
    }
    return '/' . trim($path, '/');
}

// Simple router
$request = getCurrentPath();
$method = $_SERVER['REQUEST_METHOD'];

// Define routes
$routes = [
    // Authentication routes
    'GET /login' => ['AuthController', 'login'],
    'POST /auth/authenticate' => ['AuthController', 'authenticate'],
    'GET /logout' => ['AuthController', 'logout'],
    
    // Admin routes
    'GET /admin' => ['AdminController', 'dashboard'],
    
    // Student management routes
    'GET /admin/students' => ['AdminController', 'students'],
    'GET /admin/students/add' => ['AdminController', 'addStudent'],
    'POST /admin/students/save' => ['AdminController', 'saveStudent'],
    'GET /admin/students/edit/(\d+)' => ['AdminController', 'editStudent'],
    'POST /admin/students/update/(\d+)' => ['AdminController', 'saveStudent'],
    'GET /admin/students/delete/(\d+)' => ['AdminController', 'deleteStudent'],
    'GET /admin/students/view/(\d+)' => ['AdminController', 'viewStudent'],
    
    // Teacher management routes
    'GET /admin/teachers' => ['AdminController', 'teachers'],
    'GET /admin/teachers/add' => ['AdminController', 'addTeacher'],
    'POST /admin/teachers/save' => ['AdminController', 'saveTeacher'],
    'GET /admin/teachers/edit/(\d+)' => ['AdminController', 'editTeacher'],
    'POST /admin/teachers/update/(\d+)' => ['AdminController', 'saveTeacher'],
    'GET /admin/teachers/delete/(\d+)' => ['AdminController', 'deleteTeacher'],
    'GET /admin/teachers/view/(\d+)' => ['AdminController', 'viewTeacher'],
    
    // Teacher routes
    'GET /teacher' => ['TeacherController', 'dashboard'],
    'GET /teacher/courses' => ['TeacherController', 'courses'],
    'GET /teacher/courses/(\d+)' => ['TeacherController', 'viewCourse'],
    'POST /teacher/courses/(\d+)/grades' => ['TeacherController', 'saveGrades'],
    
    // Student routes
    'GET /student' => ['StudentController', 'dashboard'],
    'GET /student/grades' => ['StudentController', 'grades'],
    'GET /student/profile' => ['StudentController', 'profile'],
    
    // Homepage
    'GET /' => ['HomeController', 'index'],
];

// Match the current request to a route
$matched = false;

foreach ($routes as $route => $handler) {
    // Split the route into method and path
    list($routeMethod, $routePath) = explode(' ', $route, 2);
    
    // Check if the HTTP method matches
    if ($method !== $routeMethod) {
        continue;
    }
    
    // Convert route path to regex
    $pattern = '#^' . preg_replace('/\\\[(\\w+)\\]/', '([^/]+)', preg_quote($routePath, '#')) . '$#';
    
    // Check if the current path matches the route pattern
    if (preg_match($pattern, $request, $matches)) {
        $matched = true;
        
        // Remove the full match from matches
        array_shift($matches);
        
        // Get controller and method
        list($controllerName, $methodName) = $handler;
        $controllerFile = APP_ROOT . "/app/controllers/{$controllerName}.php";
        
        // Check if controller file exists
        if (!file_exists($controllerFile)) {
            http_response_code(500);
            die("Controller file not found: {$controllerFile}");
        }
        
        // Include the controller file
        require_once $controllerFile;
        
        // Create controller instance
        $controller = new $controllerName();
        
        // Check if method exists
        if (!method_exists($controller, $methodName)) {
            http_response_code(500);
            die("Method not found: {$methodName} in {$controllerName}");
        }
        
        // Call the controller method with parameters
        call_user_func_array([$controller, $methodName], $matches);
        
        break;
    }
}

// No route matched, show 404
if (!$matched) {
    http_response_code(404);
    
    // Check if it's an AJAX request
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Not Found']);
    } else {
        // Show 404 page
        $controller = new HomeController();
        $controller->notFound();
    }
    exit();
}
