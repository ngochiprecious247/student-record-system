<?php
// [OO-Implementation] AuthController handles user authentication
class AuthController extends Controller {
    private $userModel;
    private $studentModel;
    private $teacherModel;
    
    public function __construct() {
        parent::__construct();
        $this->userModel = new User();
        $this->studentModel = new Student();
        $this->teacherModel = new Teacher();
        $this->viewPath = 'auth';
    }
    
    // [OO-Implementation] Show login form
    public function login() {
        // If user is already logged in, redirect to their dashboard
        if (isAuthenticated()) {
            $this->redirectToDashboard();
        }
        
        // Handle form submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleLogin();
        }
        
        // Show login form
        $this->render('login', [
            'title' => 'Login',
            'csrf_token' => $_SESSION['csrf_token']
        ]);
    }
    
    // [OO-Implementation] Handle login form submission
    private function handleLogin() {
        $this->checkCsrfToken();
        
        $username = trim($this->getPost('username'));
        $password = $this->getPost('password');
        $remember = $this->getPost('remember') === 'on';
        
        // Validate input
        $errors = [];
        if (empty($username)) {
            $errors['username'] = 'Username is required';
        }
        if (empty($password)) {
            $errors['password'] = 'Password is required';
        }
        
        if (!empty($errors)) {
            return $this->render('login', [
                'title' => 'Login',
                'errors' => $errors,
                'username' => $username,
                'remember' => $remember,
                'csrf_token' => $_SESSION['csrf_token']
            ]);
        }
        
        // Attempt to authenticate user
        $user = $this->userModel->authenticate($username, $password);
        
        if ($user) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            
            // Set remember me cookie if requested
            if ($remember) {
                $token = bin2hex(random_bytes(32));
                $expires = time() + (86400 * 30); // 30 days
                
                // Store token in database (you'll need to add a remember_tokens table)
                $this->setRememberToken($user['id'], $token, $expires);
                
                // Set cookie
                setcookie('remember_token', $token, $expires, '/', '', false, true);
            }
            
            // Redirect to appropriate dashboard
            $this->setFlash('success', 'Welcome back, ' . htmlspecialchars($user['username']) . '!');
            $this->redirectToDashboard();
        } else {
            $errors['login'] = 'Invalid username or password';
            $this->render('login', [
                'title' => 'Login',
                'errors' => $errors,
                'username' => $username,
                'remember' => $remember,
                'csrf_token' => $_SESSION['csrf_token']
            ]);
        }
    }
    
    // [OO-Implementation] Logout user
    public function logout() {
        // Clear session
        $_SESSION = [];
        
        // Delete session cookie
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        
        // Destroy the session
        session_destroy();
        
        // Delete remember me cookie
        if (isset($_COOKIE['remember_token'])) {
            setcookie('remember_token', '', time() - 3600, '/', '', false, true);
        }
        
        // Redirect to login page
        $this->redirect('/login');
    }
    
    // [OO-Implementation] Redirect user to their dashboard based on role
    private function redirectToDashboard() {
        switch ($_SESSION['role']) {
            case Config::ROLE_ADMIN:
                $this->redirect('/admin/dashboard');
                break;
            case Config::ROLE_TEACHER:
                $this->redirect('/teacher/dashboard');
                break;
            case Config::ROLE_STUDENT:
                $this->redirect('/student/dashboard');
                break;
            default:
                $this->redirect('/');
        }
    }
    
    // [OO-Implementation] Set remember token in database
    private function setRememberToken($userId, $token, $expires) {
        // Create remember_tokens table if it doesn't exist
        $sql = "CREATE TABLE IF NOT EXISTS remember_tokens (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            token VARCHAR(64) NOT NULL,
            expires_at INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY unique_token (token),
            KEY idx_user_id (user_id),
            KEY idx_expires_at (expires_at),
            CONSTRAINT fk_remember_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        
        $this->userModel->query($sql);
        
        // Delete any existing tokens for this user
        $this->userModel->query("DELETE FROM remember_tokens WHERE user_id = ?", [$userId]);
        
        // Insert new token
        $sql = "INSERT INTO remember_tokens (user_id, token, expires_at) VALUES (?, ?, ?)";
        $this->userModel->query($sql, [$userId, $token, $expires]);
    }
    
    // [OO-Implementation] Check if user is logged in via remember me cookie
    public function checkRememberMe() {
        if (isAuthenticated() || !isset($_COOKIE['remember_token'])) {
            return;
        }
        
        $token = $_COOKIE['remember_token'];
        
        // Check if token exists and is not expired
        $sql = "SELECT u.* FROM users u 
                JOIN remember_tokens rt ON u.id = rt.user_id 
                WHERE rt.token = ? AND rt.expires_at > ?";
                
        $stmt = $this->userModel->query($sql, [$token, time()]);
        $user = $stmt->fetch();
        
        if ($user) {
            // Log the user in
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            
            // Update token expiration
            $newExpires = time() + (86400 * 30); // 30 days
            $this->userModel->query(
                "UPDATE remember_tokens SET expires_at = ? WHERE token = ?",
                [$newExpires, $token]
            );
            
            // Update cookie
            setcookie('remember_token', $token, $newExpires, '/', '', false, true);
            
            // Redirect to dashboard
            $this->redirectToDashboard();
        } else {
            // Invalid or expired token, delete the cookie
            setcookie('remember_token', '', time() - 3600, '/', '', false, true);
        }
    }
    
    // [OO-Implementation] Show unauthorized access page
    public function unauthorized() {
        http_response_code(403);
        $this->render('unauthorized', [
            'title' => 'Unauthorized Access'
        ]);
    }
    
    // [OO-Implementation] Show page not found
    public function notFound() {
        http_response_code(404);
        $this->render('not_found', [
            'title' => 'Page Not Found'
        ]);
    }
    
    // [OO-Implementation] Show server error page
    public function serverError() {
        http_response_code(500);
        $this->render('server_error', [
            'title' => 'Server Error'
        ]);
    }
}
