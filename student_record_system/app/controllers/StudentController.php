<?php
// [OO-Implementation] StudentController handles student-specific functionality
class StudentController extends Controller {
    protected $userModel;
    protected $studentModel;
    protected $courseModel;
    
    public function __construct() {
        parent::__construct();
        $this->requireRole(Config::ROLE_STUDENT);
        $this->userModel = new User();
        $this->studentModel = new Student();
        $this->courseModel = new Course();
        $this->viewPath = 'student';
    }
    
    // [OO-Implementation] Show student dashboard
    public function dashboard() {
        $studentId = $_SESSION['user_id'];
        
        // Get student information
        $student = $this->studentModel->getByUserId($studentId);
        
        // Get enrolled courses
        $enrolledCourses = $this->studentModel->getEnrolledCourses($studentId);
        
        // Calculate GPA
        $gpa = $this->studentModel->calculateGPA($studentId);
        
        // Get recent activities (simplified example)
        $recentActivities = [
            ['type' => 'grade', 'action' => 'New grade posted for CS101', 'time' => '2 days ago'],
            ['type' => 'course', 'action' => 'Enrolled in MATH201', 'time' => '1 week ago']
        ];
        
        $this->render('dashboard', [
            'title' => 'Student Dashboard',
            'student' => $student,
            'enrolledCourses' => $enrolledCourses,
            'gpa' => $gpa,
            'recentActivities' => $recentActivities
        ]);
    }
    
    // [OO-Implementation] View enrolled courses
    public function courses() {
        $studentId = $_SESSION['user_id'];
        $courses = $this->studentModel->getEnrolledCourses($studentId);
        
        $this->render('courses/index', [
            'title' => 'My Courses',
            'courses' => $courses
        ]);
    }
    
    // [OO-Implementation] View course details
    public function viewCourse($courseId) {
        $studentId = $_SESSION['user_id'];
        
        // Verify the student is enrolled in this course
        if (!$this->isStudentEnrolled($studentId, $courseId)) {
            $this->setFlash('error', 'You are not enrolled in this course');
            $this->redirect('/student/courses');
            return;
        }
        
        // Get course details
        $course = $this->courseModel->getCourseWithTeacher($courseId);
        
        // Get assessments and grades
        $assessments = $this->courseModel->getAssessments($courseId);
        $grades = [];
        $totalScore = 0;
        $totalWeight = 0;
        
        foreach ($assessments as $assessment) {
            $grade = $this->courseModel->getStudentGrade($assessment['id'], $studentId);
            $grades[$assessment['id']] = $grade;
            
            if ($grade) {
                $totalScore += ($grade['score'] / $assessment['max_score']) * $assessment['weight'];
                $totalWeight += $assessment['weight'];
            }
        }
        
        // Calculate current grade
        $currentGrade = $totalWeight > 0 ? ($totalScore / $totalWeight) * 100 : 0;
        
        $this->render('courses/view', [
            'title' => $course['name'],
            'course' => $course,
            'assessments' => $assessments,
            'grades' => $grades,
            'currentGrade' => round($currentGrade, 2),
            'totalWeight' => $totalWeight
        ]);
    }
    
    // [OO-Implementation] View grades
    public function grades() {
        $studentId = $_SESSION['user_id'];
        
        // Get all enrolled courses with grades
        $enrolledCourses = $this->studentModel->getEnrolledCourses($studentId);
        $courseGrades = [];
        $totalGradePoints = 0;
        $totalCreditHours = 0;
        
        foreach ($enrolledCourses as $course) {
            $assessments = $this->courseModel->getAssessments($course['id']);
            $totalScore = 0;
            $totalWeight = 0;
            
            foreach ($assessments as $assessment) {
                $grade = $this->courseModel->getStudentGrade($assessment['id'], $studentId);
                if ($grade) {
                    $totalScore += ($grade['score'] / $assessment['max_score']) * $assessment['weight'];
                    $totalWeight += $assessment['weight'];
                }
            }
            
            $finalGrade = $totalWeight > 0 ? ($totalScore / $totalWeight) * 100 : 0;
            $letterGrade = $this->calculateLetterGrade($finalGrade);
            $gradePoints = $this->calculateGradePoints($letterGrade);
            
            $courseGrades[] = [
                'course_id' => $course['id'],
                'code' => $course['code'],
                'name' => $course['name'],
                'credit_hours' => $course['credit_hours'],
                'semester' => $course['semester'],
                'academic_year' => $course['academic_year'],
                'final_grade' => round($finalGrade, 2),
                'letter_grade' => $letterGrade,
                'grade_points' => $gradePoints
            ];
            
            if ($finalGrade > 0) {
                $totalGradePoints += $gradePoints * $course['credit_hours'];
                $totalCreditHours += $course['credit_hours'];
            }
        }
        
        // Calculate GPA
        $gpa = $totalCreditHours > 0 ? $totalGradePoints / $totalCreditHours : 0;
        
        $this->render('grades/index', [
            'title' => 'My Grades',
            'courseGrades' => $courseGrades,
            'gpa' => round($gpa, 2),
            'totalCreditHours' => $totalCreditHours
        ]);
    }
    
    // [OO-Implementation] View profile
    public function profile() {
        $studentId = $_SESSION['user_id'];
        $student = $this->studentModel->getByUserId($studentId);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleUpdateProfile($studentId, $student);
            return;
        }
        
        $this->render('profile', [
            'title' => 'My Profile',
            'student' => $student,
            'errors' => []
        ]);
    }
    
    // [OO-Implementation] Handle profile update
    private function handleUpdateProfile($studentId, $student) {
        $this->checkCsrfToken();
        
        // Get form data
        $userData = [
            'email' => trim($this->getPost('email')),
            'current_password' => $this->getPost('current_password'),
            'new_password' => $this->getPost('new_password')
        ];
        
        $studentData = [
            'full_name' => trim($this->getPost('full_name')),
            'date_of_birth' => $this->getPost('date_of_birth'),
            'gender' => $this->getPost('gender'),
            'phone' => trim($this->getPost('phone')),
            'address' => trim($this->getPost('address'))
        ];
        
        // Validate input
        $errors = [];
        
        // Validate email
        if (empty($userData['email'])) {
            $errors['email'] = 'Email is required';
        } elseif (!filter_var($userData['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email format';
        } else {
            $existingUser = $this->userModel->findByEmail($userData['email']);
            if ($existingUser && $existingUser['id'] != $studentId) {
                $errors['email'] = 'Email is already registered';
            }
        }
        
        // Validate password if changing
        if (!empty($userData['new_password'])) {
            // Verify current password
            $user = $this->userModel->find($studentId);
            if (!password_verify($userData['current_password'], $user['password_hash'])) {
                $errors['current_password'] = 'Current password is incorrect';
            } elseif (strlen($userData['new_password']) < 8) {
                $errors['new_password'] = 'New password must be at least 8 characters long';
            }
        }
        
        // Validate student data
        if (empty($studentData['full_name'])) {
            $errors['full_name'] = 'Full name is required';
        }
        
        if (empty($studentData['date_of_birth'])) {
            $errors['date_of_birth'] = 'Date of birth is required';
        }
        
        if (empty($studentData['gender'])) {
            $errors['gender'] = 'Gender is required';
        } elseif (!in_array($studentData['gender'], ['Male', 'Female', 'Other'])) {
            $errors['gender'] = 'Invalid gender';
        }
        
        if (empty($errors)) {
            try {
                // Start transaction
                $this->userModel->getConnection()->beginTransaction();
                
                // Update user
                $updateData = ['email' => $userData['email']];
                if (!empty($userData['new_password'])) {
                    $updateData['password'] = $userData['new_password'];
                }
                $this->userModel->updateUser($studentId, $updateData);
                
                // Update student
                $this->studentModel->update($studentId, $studentData);
                
                // Commit transaction
                $this->userModel->getConnection()->commit();
                
                $this->setFlash('success', 'Profile updated successfully!');
                $this->redirect('/student/profile');
                return;
                
            } catch (Exception $e) {
                // Rollback on error
                $this->userModel->getConnection()->rollBack();
                $errors[] = 'An error occurred while updating your profile: ' . $e->getMessage();
            }
        }
        
        // If we got here, there were errors
        $this->render('profile', [
            'title' => 'My Profile',
            'student' => array_merge($student, $studentData, ['email' => $userData['email']]),
            'errors' => $errors
        ]);
    }
    
    // [OO-Implementation] Check if a student is enrolled in a course
    private function isStudentEnrolled($studentId, $courseId) {
        $stmt = $this->studentModel->query(
            "SELECT 1 FROM enrollments WHERE student_id = ? AND course_id = ?",
            [$studentId, $courseId]
        );
        return (bool)$stmt->fetch();
    }
    
    // [OO-Implementation] Calculate letter grade from percentage
    private function calculateLetterGrade($percentage) {
        if ($percentage >= 90) return 'A';
        if ($percentage >= 80) return 'B';
        if ($percentage >= 70) return 'C';
        if ($percentage >= 60) return 'D';
        return 'F';
    }
    
    // [OO-Implementation] Calculate grade points from letter grade
    private function calculateGradePoints($letterGrade) {
        $gradePoints = [
            'A' => 4.0,
            'B' => 3.0,
            'C' => 2.0,
            'D' => 1.0,
            'F' => 0.0
        ];
        
        return $gradePoints[$letterGrade] ?? 0.0;
    }
}
