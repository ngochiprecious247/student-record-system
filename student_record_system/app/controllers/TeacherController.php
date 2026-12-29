<?php
// [OO-Implementation] TeacherController handles teacher-specific functionality
class TeacherController extends Controller {
    protected $userModel;
    protected $teacherModel;
    protected $courseModel;
    protected $studentModel;
    
    public function __construct() {
        parent::__construct();
        $this->requireRole(Config::ROLE_TEACHER);
        $this->userModel = new User();
        $this->teacherModel = new Teacher();
        $this->courseModel = new Course();
        $this->studentModel = new Student();
        $this->viewPath = 'teacher';
    }
    
    // [OO-Implementation] Show teacher dashboard
    public function dashboard() {
        $teacherId = $_SESSION['user_id'];
        $assignedCourses = $this->teacherModel->getAssignedCourses($teacherId);
        $recentActivities = []; // You can implement this later
        
        $this->render('dashboard', [
            'title' => 'Teacher Dashboard',
            'assignedCourses' => $assignedCourses,
            'recentActivities' => $recentActivities
        ]);
    }
    
    // [OO-Implementation] View assigned courses
    public function courses() {
        $teacherId = $_SESSION['user_id'];
        $courses = $this->teacherModel->getAssignedCourses($teacherId);
        
        $this->render('courses/index', [
            'title' => 'My Courses',
            'courses' => $courses
        ]);
    }
    
    // [OO-Implementation] View course details
    public function viewCourse($courseId) {
        $teacherId = $_SESSION['user_id'];
        
        // Verify the teacher is assigned to this course
        if (!$this->isTeacherAssignedToCourse($teacherId, $courseId)) {
            $this->setFlash('error', 'You are not assigned to this course');
            $this->redirect('/teacher/courses');
            return;
        }
        
        // Get course details
        $course = $this->courseModel->getCourseWithTeacher($courseId);
        $enrolledStudents = $this->courseModel->getEnrolledStudents($courseId);
        $assessments = $this->courseModel->getAssessments($courseId);
        
        $this->render('courses/view', [
            'title' => $course['name'],
            'course' => $course,
            'students' => $enrolledStudents,
            'assessments' => $assessments
        ]);
    }
    
    // [OO-Implementation] Add assessment to course
    public function addAssessment($courseId) {
        $teacherId = $_SESSION['user_id'];
        
        // Verify the teacher is assigned to this course
        if (!$this->isTeacherAssignedToCourse($teacherId, $courseId)) {
            $this->setFlash('error', 'You are not assigned to this course');
            $this->redirect('/teacher/courses');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleAddAssessment($courseId);
            return;
        }
        
        $course = $this->courseModel->find($courseId);
        
        $this->render('assessments/form', [
            'title' => 'Add Assessment',
            'course' => $course,
            'assessment' => [
                'title' => '',
                'description' => '',
                'type' => 'assignment',
                'weight' => '',
                'max_score' => 100,
                'due_date' => ''
            ],
            'errors' => []
        ]);
    }
    
    // [OO-Implementation] Handle add assessment form submission
    private function handleAddAssessment($courseId) {
        $this->checkCsrfToken();
        
        $assessmentData = [
            'course_id' => $courseId,
            'title' => trim($this->getPost('title')),
            'description' => trim($this->getPost('description')),
            'type' => $this->getPost('type'),
            'weight' => (float)$this->getPost('weight'),
            'max_score' => (int)$this->getPost('max_score', 100),
            'due_date' => $this->getPost('due_date')
        ];
        
        // Validate input
        $errors = $this->validateAssessmentData($assessmentData);
        
        if (empty($errors)) {
            try {
                // Add the assessment
                $assessmentId = $this->courseModel->addAssessment($assessmentData);
                
                $this->setFlash('success', 'Assessment added successfully!');
                $this->redirect("/teacher/courses/view/{$courseId}#assessments");
                return;
                
            } catch (Exception $e) {
                $errors[] = 'An error occurred while adding the assessment: ' . $e->getMessage();
            }
        }
        
        // If we got here, there were errors
        $course = $this->courseModel->find($courseId);
        
        $this->render('assessments/form', [
            'title' => 'Add Assessment',
            'course' => $course,
            'assessment' => $assessmentData,
            'errors' => $errors
        ]);
    }
    
    // [OO-Implementation] Record student grades for an assessment
    public function recordGrades($assessmentId) {
        $assessment = $this->getTeacherAssessment($assessmentId);
        
        if (!$assessment) {
            $this->setFlash('error', 'Assessment not found or access denied');
            $this->redirect('/teacher/courses');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleRecordGrades($assessment);
            return;
        }
        
        // Get students enrolled in the course
        $students = $this->courseModel->getEnrolledStudents($assessment['course_id']);
        
        // Get existing grades
        $grades = [];
        foreach ($students as $student) {
            $grade = $this->courseModel->getStudentGrade($assessmentId, $student['user_id']);
            $grades[$student['user_id']] = $grade ? $grade['score'] : '';
        }
        
        $this->render('assessments/record_grades', [
            'title' => 'Record Grades: ' . $assessment['title'],
            'assessment' => $assessment,
            'students' => $students,
            'grades' => $grades,
            'errors' => []
        ]);
    }
    
    // [OO-Implementation] Handle record grades form submission
    private function handleRecordGrades($assessment) {
        $this->checkCsrfToken();
        
        $scores = $this->getPost('scores', []);
        $errors = [];
        $validScores = [];
        
        // Validate scores
        foreach ($scores as $studentId => $score) {
            if ($score === '') continue; // Skip empty scores
            
            if (!is_numeric($score) || $score < 0 || $score > $assessment['max_score']) {
                $errors['scores'] = "Scores must be numbers between 0 and {$assessment['max_score']}";
                break;
            }
            
            $validScores[$studentId] = (float)$score;
        }
        
        if (empty($errors)) {
            try {
                // Save grades
                $this->teacherModel->recordScores($assessment['id'], $validScores);
                
                $this->setFlash('success', 'Grades recorded successfully!');
                $this->redirect("/teacher/courses/view/{$assessment['course_id']}#assessments");
                return;
                
            } catch (Exception $e) {
                $errors[] = 'An error occurred while saving grades: ' . $e->getMessage();
            }
        }
        
        // If we got here, there were errors
        $students = $this->courseModel->getEnrolledStudents($assessment['course_id']);
        
        $this->render('assessments/record_grades', [
            'title' => 'Record Grades: ' . $assessment['title'],
            'assessment' => $assessment,
            'students' => $students,
            'grades' => $scores,
            'errors' => $errors
        ]);
    }
    
    // [OO-Implementation] View student grades for a course
    public function viewStudentGrades($courseId, $studentId) {
        $teacherId = $_SESSION['user_id'];
        
        // Verify the teacher is assigned to this course
        if (!$this->isTeacherAssignedToCourse($teacherId, $courseId)) {
            $this->setFlash('error', 'You are not assigned to this course');
            $this->redirect('/teacher/courses');
            return;
        }
        
        // Get course and student details
        $course = $this->courseModel->find($courseId);
        $student = $this->studentModel->getByUserId($studentId);
        
        if (!$student) {
            $this->setFlash('error', 'Student not found');
            $this->redirect("/teacher/courses/view/{$courseId}");
            return;
        }
        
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
        
        // Calculate final grade
        $finalGrade = $totalWeight > 0 ? ($totalScore / $totalWeight) * 100 : 0;
        
        $this->render('students/grades', [
            'title' => "Grades for {$student['full_name']}",
            'course' => $course,
            'student' => $student,
            'assessments' => $assessments,
            'grades' => $grades,
            'finalGrade' => round($finalGrade, 2)
        ]);
    }
    
    // [OO-Implementation] Check if a teacher is assigned to a course
    private function isTeacherAssignedToCourse($teacherId, $courseId) {
        $stmt = $this->teacherModel->query(
            "SELECT 1 FROM teaching_assignments WHERE teacher_id = ? AND course_id = ?",
            [$teacherId, $courseId]
        );
        return (bool)$stmt->fetch();
    }
    
    // [OO-Implementation] Get an assessment that belongs to a course the teacher is assigned to
    private function getTeacherAssessment($assessmentId) {
        $teacherId = $_SESSION['user_id'];
        
        $sql = "SELECT a.*, c.name as course_name 
                FROM assessments a
                JOIN courses c ON a.course_id = c.id
                JOIN teaching_assignments ta ON c.id = ta.course_id
                WHERE a.id = ? AND ta.teacher_id = ?";
                
        $stmt = $this->teacherModel->query($sql, [$assessmentId, $teacherId]);
        return $stmt->fetch();
    }
    
    // [OO-Implementation] Validate assessment data
    private function validateAssessmentData($data) {
        $errors = [];
        
        if (empty($data['title'])) {
            $errors['title'] = 'Title is required';
        } elseif (strlen($data['title']) > 100) {
            $errors['title'] = 'Title cannot exceed 100 characters';
        }
        
        if (!in_array($data['type'], ['ca', 'exam', 'assignment'])) {
            $errors['type'] = 'Invalid assessment type';
        }
        
        if ($data['weight'] <= 0 || $data['weight'] > 100) {
            $errors['weight'] = 'Weight must be between 0.1 and 100';
        }
        
        if ($data['max_score'] <= 0) {
            $errors['max_score'] = 'Maximum score must be greater than 0';
        }
        
        if (!empty($data['due_date'])) {
            $dueDate = strtotime($data['due_date']);
            if ($dueDate === false || $dueDate < time()) {
                $errors['due_date'] = 'Invalid due date';
            }
        }
        
        return $errors;
    }
}
