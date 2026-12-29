<?php
// [OO-Design] Base Controller class providing common functionality
abstract class Controller {
    protected $viewPath;
    protected $layout = 'main';
    
    // [OO-Implementation] Render a view with layout
    protected function render($view, $data = []) {
        // Extract data to variables
        extract($data);
        
        // Start output buffering
        ob_start();
        
        // Include the view file
        $viewFile = Config::VIEWS_PATH . "/{$this->viewPath}/{$view}.php";
        if (file_exists($viewFile)) {
            include $viewFile;
        } else {
            throw new Exception("View file not found: {$viewFile}");
        }
        
        // Get the view content
        $content = ob_get_clean();
        
        // Include the layout if specified
        if ($this->layout !== false) {
            $layoutFile = Config::VIEWS_PATH . "/shared/layouts/{$this->layout}.php";
            if (file_exists($layoutFile)) {
                include $layoutFile;
            } else {
                throw new Exception("Layout file not found: {$layoutFile}");
            }
        } else {
            echo $content;
        }
        
        return true;
    }
    
    // [OO-Implementation] Redirect to a different URL
    protected function redirect($url) {
        header("Location: " . Config::BASE_URL . $url);
        exit();
    }
    
    // [OO-Implementation] Check if user is logged in
    protected function requireLogin() {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['return_url'] = $_SERVER['REQUEST_URI'];
            $this->redirect('/login');
        }
    }
    
    // [OO-Implementation] Check if user has required role
    protected function requireRole($role) {
        $this->requireLogin();
        
        if ($_SESSION['role'] !== $role) {
            $this->redirect('/unauthorized');
        }
    }
    
    // [OO-Implementation] Get POST data with optional filtering
    protected function getPost($key = null, $default = null) {
        if ($key === null) {
            return $_POST;
        }
        return $_POST[$key] ?? $default;
    }
    
    // [OO-Implementation] Get GET data with optional filtering
    protected function getQuery($key = null, $default = null) {
        if ($key === null) {
            return $_GET;
        }
        return $_GET[$key] ?? $default;
    }
    
    // [OO-Implementation] Check if request is AJAX
    protected function isAjax() {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
    }
    
    // [OO-Implementation] Send JSON response
    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }
    
    // [OO-Implementation] Set flash message
    protected function setFlash($key, $message) {
        $_SESSION['flash'][$key] = $message;
    }
    
    // [OO-Implementation] Get and clear flash message
    protected function getFlash($key) {
        if (isset($_SESSION['flash'][$key])) {
            $message = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $message;
        }
        return null;
    }
    
    // [OO-Implementation] Check for CSRF token
    protected function checkCsrfToken() {
        $token = $this->getPost('csrf_token');
        
        if (empty($token) || $token !== ($_SESSION['csrf_token'] ?? '')) {
            $this->setFlash('error', 'Invalid CSRF token. Please try again.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? '/');
        }
    }
}
