<?php
// [OO-Implementation] HomeController handles the main landing page and dashboard redirects
class HomeController extends Controller {
    // [OO-Implementation] Display the home page or redirect to appropriate dashboard
    public function index() {
        // If user is already logged in, redirect to their dashboard
        if (isAuthenticated()) {
            $this->redirectToDashboard();
        }
        
        // Show landing page for non-authenticated users
        $this->render('home/index', [
            'title' => 'Welcome to Student Record System',
            'description' => 'A comprehensive system for managing student records, grades, and academic information.'
        ]);
    }
    
    // [OO-Implementation] Redirect to the appropriate dashboard based on user role
    protected function redirectToDashboard() {
        if (!isset($_SESSION['role'])) {
            $this->redirect('/login');
            return;
        }
        
        switch ($_SESSION['role']) {
            case 'admin':
                $this->redirect('/admin');
                break;
            case 'teacher':
                $this->redirect('/teacher');
                break;
            case 'student':
                $this->redirect('/student');
                break;
            default:
                $this->redirect('/login');
        }
    }
    
    // [OO-Implementation] Show unauthorized access page
    public function unauthorized() {
        http_response_code(403);
        $this->render('errors/403', [
            'title' => 'Unauthorized Access',
            'message' => 'You do not have permission to access this page.'
        ]);
    }
    
    // [OO-Implementation] Show page not found error
    public function notFound() {
        http_response_code(404);
        $this->render('errors/404', [
            'title' => 'Page Not Found',
            'message' => 'The page you are looking for does not exist.'
        ]);
    }
}
