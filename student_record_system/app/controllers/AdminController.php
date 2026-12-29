<?php
// [OO-Implementation] AdminController handles admin-specific functionality
class AdminController extends Controller {
    protected $userModel;
    protected $studentModel;
    protected $teacherModel;
    protected $courseModel;
    
    public function __construct() {
        parent::__construct();
        $this->requireRole(Config::ROLE_ADMIN);
        $this->userModel = new User();
        $this->studentModel = new Student();
        $this->teacherModel = new Teacher();
        $this->courseModel = new Course();
        $this->viewPath = 'admin';
    }
    
    // [OO-Implementation] Show admin dashboard
    public function dashboard() {
        // Get counts for dashboard
        $studentCount = count($this->studentModel->getAllWithUserDetails());
        $teacherCount = count($this->teacherModel->getAllWithUserDetails());
        $courseCount = count($this->courseModel->getActiveCourses());
        
        // Get recent activities (simplified example)
        $recentActivities = [
            ['type' => 'user', 'action' => 'New student registered', 'time' => '2 hours ago'],
            ['type' => 'course', 'action' => 'New course added', 'time' => '5 hours ago']
        ];
        
        $this->render('dashboard', [
            'title' => 'Admin Dashboard',
            'studentCount' => $studentCount,
            'teacherCount' => $teacherCount,
            'courseCount' => $courseCount,
            'recentActivities' => $recentActivities
        ]);
    }
    
    // [OO-Implementation] List all students
    public function students() {
        $students = $this->studentModel->getAllWithUserDetails();
        
        $this->render('students/index', [
            'title' => 'Manage Students',
            'students' => $students
        ]);
    }
    
    // [OO-Implementation] Show add student form
    public function addStudent() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleAddStudent();
            return;
        }
        
        $this->render('students/form', [
            'title' => 'Add New Student',
            'action' => 'add',
            'student' => [
                'username' => '',
                'email' => '',
                'matric_no' => '',
                'full_name' => '',
                'date_of_birth' => '',
                'gender' => '',
                'phone' => '',
                'address' => ''
            ],
            'errors' => []
        ]);
    }
    
    // [OO-Implementation] Handle add student form submission
    private function handleAddStudent() {
        $this->checkCsrfToken();
        
        // Get form data
        $userData = [
            'username' => trim($this->getPost('username')),
            'email' => trim($this->getPost('email')),
            'password' => $this->getPost('password'),
            'role' => 'student'
        ];
        
        $studentData = [
            'matric_no' => trim($this->getPost('matric_no')),
            'full_name' => trim($this->getPost('full_name')),
            'date_of_birth' => $this->getPost('date_of_birth'),
            'gender' => $this->getPost('gender'),
            'phone' => trim($this->getPost('phone')),
            'address' => trim($this->getPost('address'))
        ];
        
        // Validate input
        $errors = $this->validateStudentData($userData, $studentData);
        
        if (empty($errors)) {
            try {
                // Start transaction
                $this->userModel->getConnection()->beginTransaction();
                
                // Create user
                $userId = $this->userModel->createUser($userData);
                
                // Create student
                $studentData['user_id'] = $userId;
                $this->studentModel->create($studentData);
                
                // Commit transaction
                $this->userModel->getConnection()->commit();
                
                $this->setFlash('success', 'Student added successfully!');
                $this->redirect('/admin/students');
                return;
                
            } catch (Exception $e) {
                // Rollback transaction on error
                $this->userModel->getConnection()->rollBack();
                $errors[] = 'An error occurred while adding the student: ' . $e->getMessage();
            }
        }
        
        // If we got here, there were errors
        $this->render('students/form', [
            'title' => 'Add New Student',
            'action' => 'add',
            'student' => array_merge($userData, $studentData),
            'errors' => $errors
        ]);
    }
    
    // [OO-Implementation] Edit student
    public function editStudent($id) {
        $student = $this->studentModel->getByUserId($id);
        
        if (!$student) {
            $this->setFlash('error', 'Student not found');
            $this->redirect('/admin/students');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleEditStudent($id, $student);
            return;
        }
        
        // Get user data
        $user = $this->userModel->find($id);
        $student = array_merge($user, $student);
        
        $this->render('students/form', [
            'title' => 'Edit Student',
            'action' => 'edit/' . $id,
            'student' => $student,
            'errors' => []
        ]);
    }
    
    // [OO-Implementation] Handle edit student form submission
    private function handleEditStudent($id, $student) {
        $this->checkCsrfToken();
        
        // Get form data
        $userData = [
            'username' => trim($this->getPost('username')),
            'email' => trim($this->getPost('email'))
        ];
        
        // Only update password if provided
        $password = $this->getPost('password');
        if (!empty($password)) {
            $userData['password'] = $password;
        }
        
        $studentData = [
            'matric_no' => trim($this->getPost('matric_no')),
            'full_name' => trim($this->getPost('full_name')),
            'date_of_birth' => $this->getPost('date_of_birth'),
            'gender' => $this->getPost('gender'),
            'phone' => trim($this->getPost('phone')),
            'address' => trim($this->getPost('address'))
        ];
        
        // Validate input
        $errors = $this->validateStudentData($userData, $studentData, true, $id);
        
        if (empty($errors)) {
            try {
                // Update user
                $this->userModel->updateUser($id, $userData);
                
                // Update student
                $this->studentModel->update($id, $studentData);
                
                $this->setFlash('success', 'Student updated successfully!');
                $this->redirect('/admin/students');
                return;
                
            } catch (Exception $e) {
                $errors[] = 'An error occurred while updating the student: ' . $e->getMessage();
            }
        }
        
        // If we got here, there were errors
        $this->render('students/form', [
            'title' => 'Edit Student',
            'action' => 'edit/' . $id,
            'student' => array_merge($userData, $studentData, ['id' => $id]),
            'errors' => $errors
        ]);
    }
    
    // [OO-Implementation] Delete student
    public function deleteStudent($id) {
        $this->checkCsrfToken('GET');
        
        try {
            // This will cascade delete the student record due to foreign key constraint
            $this->userModel->delete($id);
            $this->setFlash('success', 'Student deleted successfully!');
        } catch (Exception $e) {
            $this->setFlash('error', 'An error occurred while deleting the student: ' . $e->getMessage());
        }
        
        $this->redirect('/admin/students');
    }
    
    // [OO-Implementation] View student details
    public function viewStudent($id) {
        $student = $this->studentModel->getByUserId($id);
        
        if (!$student) {
            $this->setFlash('error', 'Student not found');
            $this->redirect('/admin/students');
            return;
        }
        
        // Get student's enrolled courses
        $enrolledCourses = $this->studentModel->getEnrolledCourses($id);
        
        // Get student's GPA
        $gpa = $this->studentModel->calculateGPA($id);
        
        $this->render('students/view', [
            'title' => 'Student Details',
            'student' => $student,
            'enrolledCourses' => $enrolledCourses,
            'gpa' => $gpa
        ]);
    }
    
    // [OO-Implementation] List all teachers
    public function teachers() {
        // Pagination
        $perPage = 10;
        $currentPage = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $searchQuery = $this->getGet('search', '');
        $statusFilter = $this->getGet('status', '');
        
        // Build query conditions
        $conditions = [];
        $params = [];
        
        if (!empty($searchQuery)) {
            $conditions[] = "(u.username LIKE ? OR u.email LIKE ? OR t.employee_id LIKE ? OR u.full_name LIKE ?)";
            $searchTerm = "%$searchQuery%";
            $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
        }
        
        if (!empty($statusFilter)) {
            $conditions[] = "u.status = ?";
            $params[] = $statusFilter;
        }
        
        // Get total count for pagination
        $whereClause = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';
        $countSql = "SELECT COUNT(*) as total FROM teachers t 
                    JOIN users u ON t.user_id = u.id 
                    $whereClause";
                    
        $totalTeachers = $this->teacherModel->query($countSql, $params)->fetch()['total'];
        
        // Get paginated results
        $offset = ($currentPage - 1) * $perPage;
        $sql = "SELECT t.*, u.username, u.email, u.status, u.created_at 
               FROM teachers t 
               JOIN users u ON t.user_id = u.id 
               $whereClause 
               ORDER BY u.full_name ASC 
               LIMIT ? OFFSET ?";
               
        $params[] = $perPage;
        $params[] = $offset;
        
        $teachers = $this->teacherModel->query($sql, $params)->fetchAll();
        
        $this->render('admin/teachers/index', [
            'title' => 'Manage Teachers',
            'teachers' => $teachers,
            'totalTeachers' => $totalTeachers,
            'currentPage' => $currentPage,
            'perPage' => $perPage,
            'searchQuery' => $searchQuery,
            'statusFilter' => $statusFilter
        ]);
    }
    
    // [OO-Implementation] Show add teacher form
    public function addTeacher() {
        $this->render('admin/teachers/form', [
            'title' => 'Add New Teacher',
            'action' => '/admin/teachers/save',
            'teacher' => [
                'employee_id' => '',
                'username' => '',
                'email' => '',
                'first_name' => '',
                'last_name' => '',
                'full_name' => '',
                'date_of_birth' => '',
                'gender' => '',
                'phone' => '',
                'address' => '',
                'qualification' => '',
                'department' => '',
                'hire_date' => date('Y-m-d'),
                'status' => 'active'
            ],
            'errors' => []
        ]);
    }
    

    
    // [OO-Implementation] Validate teacher data
    private function validateTeacherData($userData, $teacherData, $isEdit = false, $userId = null) {
        $errors = [];
        
        // Validate username
        if (empty($userData['username'])) {
            $errors['username'] = 'Username is required';
        } elseif (strlen($userData['username']) < 3) {
            $errors['username'] = 'Username must be at least 3 characters long';
        } else {
            // Check if username is already taken (except for current user when editing)
            $existingUser = $this->userModel->findByUsername($userData['username']);
            if ($existingUser && (!$isEdit || $existingUser['id'] != $userId)) {
                $errors['username'] = 'Username is already taken';
            }
        }
        
        // Validate email
        if (empty($userData['email'])) {
            $errors['email'] = 'Email is required';
        } elseif (!filter_var($userData['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email format';
        } else {
            // Check if email is already registered (except for current user when editing)
            $existingEmail = $this->userModel->findByEmail($userData['email']);
            if ($existingEmail && (!$isEdit || $existingEmail['id'] != $userId)) {
                $errors['email'] = 'Email is already registered';
            }
        }
        
        // Validate password (only for new users or when changing password)
        if (!$isEdit || !empty($userData['password'])) {
            if (empty($userData['password'])) {
                $errors['password'] = 'Password is required';
            } elseif (strlen($userData['password']) < 8) {
                $errors['password'] = 'Password must be at least 8 characters long';
            }
        }
        
        // Validate employee ID
        if (empty($teacherData['employee_id'])) {
            $errors['employee_id'] = 'Employee ID is required';
        } else {
            // Check if employee ID is already taken (except for current teacher when editing)
            $stmt = $this->teacherModel->query(
                "SELECT user_id FROM teachers WHERE employee_id = ? AND user_id != ?", 
                [$teacherData['employee_id'], $userId ?? 0]
            );
            if ($stmt->fetch()) {
                $errors['employee_id'] = 'Employee ID is already in use';
            }
        }
        
        // Validate full name
        if (empty($userData['full_name'])) {
            $errors['full_name'] = 'Full name is required';
        }
        
        // Validate date of birth
        if (empty($userData['date_of_birth'])) {
            $errors['date_of_birth'] = 'Date of birth is required';
        } else {
            $dob = new DateTime($userData['date_of_birth']);
            $minAge = new DateTime('-18 years');
            if ($dob > $minAge) {
                $errors['date_of_birth'] = 'Teacher must be at least 18 years old';
            }
        }
        
        // Validate gender
        if (empty($userData['gender'])) {
            $errors['gender'] = 'Gender is required';
        } elseif (!in_array($userData['gender'], ['Male', 'Female', 'Other'])) {
            $errors['gender'] = 'Invalid gender';
        }
        
        // Validate phone number
        if (!empty($userData['phone']) && !preg_match('/^[0-9+\-\s()]{10,20}$/', $userData['phone'])) {
            $errors['phone'] = 'Invalid phone number format';
        }
        
        // Validate hire date
        if (!empty($teacherData['hire_date'])) {
            $hireDate = new DateTime($teacherData['hire_date']);
            $minHireDate = new DateTime('1970-01-01');
            $maxHireDate = new DateTime();
            
            if ($hireDate < $minHireDate || $hireDate > $maxHireDate) {
                $errors['hire_date'] = 'Invalid hire date';
            }
        }
        
        return $errors;
    }
    
    // [OO-Implementation] Save teacher (add or update)
    public function saveTeacher($id = null) {
        $this->checkCsrfToken();
        
        $isEdit = $id !== null;
        $teacherId = $id;
        
        // Prepare user data
        $userData = [
            'username' => trim($this->getPost('username')),
            'email' => trim($this->getPost('email')),
            'first_name' => trim($this->getPost('first_name')),
            'last_name' => trim($this->getPost('last_name')),
            'full_name' => trim($this->getPost('full_name')),
            'date_of_birth' => $this->getPost('date_of_birth'),
            'gender' => $this->getPost('gender'),
            'phone' => $this->getPost('phone'),
            'address' => $this->getPost('address'),
            'role' => Config::ROLE_TEACHER,
            'status' => $this->getPost('status', 'active')
        ];
        
        // Only include password if it's being set/changed
        $password = $this->getPost('password');
        if (!empty($password) || !$isEdit) {
            $userData['password'] = $password;
        }
        
        // Prepare teacher data
        $teacherData = [
            'employee_id' => trim($this->getPost('employee_id')),
            'qualification' => $this->getPost('qualification'),
            'department' => $this->getPost('department'),
            'hire_date' => $this->getPost('hire_date')
        ];
        
        // Validate data
        $errors = $this->validateTeacherData($userData, $teacherData, $isEdit, $teacherId);
        
        if (empty($errors)) {
            try {
                $this->db->beginTransaction();
                
                if ($isEdit) {
                    // Update existing teacher
                    $this->userModel->update($teacherId, $userData);
                    $this->teacherModel->update($teacherId, $teacherData);
                    $message = 'Teacher updated successfully!';
                } else {
                    // Add new teacher
                    $userId = $this->userModel->create($userData);
                    $teacherData['user_id'] = $userId;
                    $this->teacherModel->create($teacherData);
                    $teacherId = $userId;
                    $message = 'Teacher added successfully!';
                }
                
                $this->db->commit();
                $this->setFlash('success', $message);
                $this->redirect("/admin/teachers");
                return;
                
            } catch (Exception $e) {
                $this->db->rollBack();
                $errors[] = 'An error occurred while saving the teacher: ' . $e->getMessage();
            }
        }
        
        // If we got here, there were errors
        $this->render('admin/teachers/form', [
            'title' => $isEdit ? 'Edit Teacher' : 'Add New Teacher',
            'action' => $isEdit ? "/admin/teachers/edit/$id" : '/admin/teachers/save',
            'teacher' => array_merge($userData, $teacherData, ['id' => $teacherId]),
            'errors' => $errors
        ]);
    }
    
    // [OO-Implementation] Edit teacher
    public function editTeacher($id) {
        $teacher = $this->teacherModel->getByUserId($id);
        
        if (!$teacher) {
            $this->setFlash('error', 'Teacher not found');
            $this->redirect('/admin/teachers');
            return;
        }
        
        $this->render('admin/teachers/form', [
            'title' => 'Edit Teacher',
            'action' => "/admin/teachers/edit/$id",
            'teacher' => $teacher,
            'errors' => []
        ]);
    }
    
    // [OO-Implementation] Delete teacher
    public function deleteTeacher($id) {
        $this->checkCsrfToken('GET');
        
        try {
            // This will cascade delete the teacher record due to foreign key constraint
            $this->userModel->delete($id);
            $this->setFlash('success', 'Teacher deleted successfully!');
        } catch (Exception $e) {
            $this->setFlash('error', 'An error occurred while deleting the teacher: ' . $e->getMessage());
        }
        
        $this->redirect('/admin/teachers');
    }
    
    // [OO-Implementation] Validate student data
    private function validateStudentData($userData, $studentData, $isEdit = false, $userId = null) {
        $errors = [];
        
        // Validate username
        if (empty($userData['username'])) {
            $errors['username'] = 'Username is required';
        } elseif (strlen($userData['username']) < 3) {
            $errors['username'] = 'Username must be at least 3 characters long';
        } else {
            // Check if username is already taken (except for current user when editing)
            $existingUser = $this->userModel->findByUsername($userData['username']);
            if ($existingUser && (!$isEdit || $existingUser['id'] != $userId)) {
                $errors['username'] = 'Username is already taken';
            }
        }
        
        // Validate email
        if (empty($userData['email'])) {
            $errors['email'] = 'Email is required';
        } elseif (!filter_var($userData['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email format';
        } else {
            // Check if email is already registered (except for current user when editing)
            $existingEmail = $this->userModel->findByEmail($userData['email']);
            if ($existingEmail && (!$isEdit || $existingEmail['id'] != $userId)) {
                $errors['email'] = 'Email is already registered';
            }
        }
        
        // Validate password (only for new users or when changing password)
        if (!$isEdit || !empty($userData['password'])) {
            if (empty($userData['password'])) {
                $errors['password'] = 'Password is required';
            } elseif (strlen($userData['password']) < 8) {
                $errors['password'] = 'Password must be at least 8 characters long';
            }
        }
        
        // Validate matric number
        if (empty($studentData['matric_no'])) {
            $errors['matric_no'] = 'Matriculation number is required';
        } else {
            // Check if matric number is already taken (except for current student when editing)
            $stmt = $this->studentModel->query(
                "SELECT user_id FROM students WHERE matric_no = ? AND user_id != ?", 
                [$studentData['matric_no'], $userId ?? 0]
            );
            if ($stmt->fetch()) {
                $errors['matric_no'] = 'Matriculation number is already in use';
            }
        }
        
        // Validate full name
        if (empty($studentData['full_name'])) {
            $errors['full_name'] = 'Full name is required';
        }
        
        // Validate date of birth
        if (empty($studentData['date_of_birth'])) {
            $errors['date_of_birth'] = 'Date of birth is required';
        } else {
            $dob = new DateTime($studentData['date_of_birth']);
            $minAge = new DateTime('-10 years');
            if ($dob > $minAge) {
                $errors['date_of_birth'] = 'Student must be at least 10 years old';
            }
        }
        
        // Validate gender
        if (empty($studentData['gender'])) {
            $errors['gender'] = 'Gender is required';
        } elseif (!in_array($studentData['gender'], ['Male', 'Female', 'Other'])) {
            $errors['gender'] = 'Invalid gender';
        }
        
        // Validate phone number
        if (!empty($studentData['phone']) && !preg_match('/^[0-9+\-\s()]{10,20}$/', $studentData['phone'])) {
            $errors['phone'] = 'Invalid phone number format';
        }
        
        return $errors;
    }
}
