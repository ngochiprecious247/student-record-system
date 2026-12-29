<?php
// [OO-Analysis] Teacher class representing a teacher in the system
class Teacher extends Model {
    protected $table = 'teachers';
    protected $primaryKey = 'user_id';
    protected $fillable = [
        'user_id', 
        'employee_id', 
        'full_name', 
        'first_name', 
        'last_name', 
        'date_of_birth', 
        'gender', 
        'phone', 
        'address', 
        'qualification', 
        'department', 
        'hire_date',
        'status'
    ];
    
    // [OO-Implementation] Get the database connection
    public function getConnection() {
        return $this->db;
    }
    
    // [OO-Implementation] Get teacher by user ID with user details
    public function getByUserId($userId) {
        $sql = "SELECT t.*, u.username, u.email, u.role 
                FROM {$this->table} t 
                JOIN users u ON t.user_id = u.id 
                WHERE t.user_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }
    
    // [OO-Implementation] Get all teachers with user details
    public function getAllWithUserDetails($search = '', $limit = 10, $offset = 0) {
        $sql = "SELECT t.*, u.username, u.email, u.role, u.created_at 
                FROM {$this->table} t 
                JOIN users u ON t.user_id = u.id 
                WHERE u.role = 'teacher'";
                
        $params = [];
        
        // Add search conditions
        if (!empty($search)) {
            $sql .= " AND (u.username LIKE ? OR u.email LIKE ? OR t.staff_no LIKE ? OR t.full_name LIKE ?)";
            $searchTerm = "%$search%";
            $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
        }
        
        // Add sorting and pagination
        $sql .= " ORDER BY t.full_name ASC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    // [OO-Implementation] Get courses assigned to a teacher with student count
    public function getAssignedCourses($teacherId) {
        $sql = "SELECT c.*, 
                       ta.academic_year,
                       ta.semester,
                       (SELECT COUNT(*) FROM enrollments e WHERE e.course_id = c.id) as student_count
                FROM courses c 
                JOIN teaching_assignments ta ON c.id = ta.course_id 
                WHERE ta.teacher_id = ?
                ORDER BY c.name ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$teacherId]);
        return $stmt->fetchAll();
    }
    
    // [OO-Implementation] Get teacher by employee ID
    public function getByEmployeeId($employeeId) {
        $sql = "SELECT t.*, u.username, u.email, u.status 
                FROM {$this->table} t 
                JOIN users u ON t.user_id = u.id 
                WHERE t.employee_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$employeeId]);
        return $stmt->fetch();
    }
    
    // [OO-Implementation] Count total teachers with optional filters
    public function countTeachers($search = '') {
        $sql = "SELECT COUNT(*) as total 
                FROM {$this->table} t 
                JOIN users u ON t.user_id = u.id 
                WHERE u.role = 'teacher'";
                
        $params = [];
        
        // Add search conditions
        if (!empty($search)) {
            $sql .= " AND (u.username LIKE ? OR u.email LIKE ? OR t.staff_no LIKE ? OR t.full_name LIKE ?)";
            $searchTerm = "%$search%";
            $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result ? (int)$result['total'] : 0;
    }
    
    // [OO-Implementation] Get students enrolled in a course taught by the teacher
    public function getStudentsInCourse($teacherId, $courseId) {
        $sql = "SELECT s.*, e.enrollment_date 
                FROM students s 
                JOIN enrollments e ON s.user_id = e.student_id 
                JOIN teaching_assignments ta ON e.course_id = ta.course_id 
                WHERE ta.teacher_id = ? AND ta.course_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$teacherId, $courseId]);
        return $stmt->fetchAll();
    }
    
    // [OO-Implementation] Add assessment for a course
    public function addAssessment($courseId, $title, $type, $weight, $maxScore = 100) {
        // Validate assessment type and weight
        $validTypes = [Config::ASSESSMENT_CA, Config::ASSESSMENT_EXAM, Config::ASSESSMENT_ASSIGNMENT];
        if (!in_array($type, $validTypes)) {
            throw new Exception("Invalid assessment type");
        }
        
        // Check if the total weight for the course will exceed 100%
        $currentTotal = $this->getTotalAssessmentWeight($courseId);
        if (($currentTotal + $weight) > 100) {
            throw new Exception("Total assessment weight cannot exceed 100%");
        }
        
        // Add the assessment
        $data = [
            'course_id' => $courseId,
            'title' => $title,
            'type' => $type,
            'weight' => $weight,
            'max_score' => $maxScore,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        return $this->create('assessments', $data);
    }
    
    // [OO-Implementation] Record student scores for an assessment
    public function recordScores($assessmentId, array $scores) {
        $this->db->beginTransaction();
        
        try {
            foreach ($scores as $studentId => $score) {
                // Check if score already exists
                $stmt = $this->db->prepare("
                    SELECT id FROM grades 
                    WHERE assessment_id = ? AND student_id = ?
                ");
                $stmt->execute([$assessmentId, $studentId]);
                
                if ($stmt->fetch()) {
                    // Update existing score
                    $stmt = $this->db->prepare("
                        UPDATE grades 
                        SET score = ?, updated_at = NOW() 
                        WHERE assessment_id = ? AND student_id = ?
                    ");
                    $stmt->execute([$score, $assessmentId, $studentId]);
                } else {
                    // Insert new score
                    $stmt = $this->db->prepare("
                        INSERT INTO grades (assessment_id, student_id, score, created_at, updated_at)
                        VALUES (?, ?, ?, NOW(), NOW())
                    ");
                    $stmt->execute([$assessmentId, $studentId, $score]);
                }
            }
            
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
    
    // [OO-Implementation] Get total assessment weight for a course
    private function getTotalAssessmentWeight($courseId) {
        $stmt = $this->db->prepare("
            SELECT COALESCE(SUM(weight), 0) as total_weight 
            FROM assessments 
            WHERE course_id = ?
        ");
        $stmt->execute([$courseId]);
        $result = $stmt->fetch();
        
        return (float)$result['total_weight'];
    }
    
    // [OO-Implementation] Get assessment details with student scores
    public function getAssessmentWithScores($assessmentId) {
        // Get assessment details
        $stmt = $this->db->prepare("
            SELECT a.*, c.name as course_name, c.code as course_code
            FROM assessments a
            JOIN courses c ON a.course_id = c.id
            WHERE a.id = ?
        ");
        $stmt->execute([$assessmentId]);
        $assessment = $stmt->fetch();
        
        if (!$assessment) {
            return null;
        }
        
        // Get student scores
        $stmt = $this->db->prepare("
            SELECT s.user_id, s.full_name, g.score, g.updated_at
            FROM students s
            LEFT JOIN grades g ON s.user_id = g.student_id AND g.assessment_id = ?
            JOIN enrollments e ON s.user_id = e.student_id
            WHERE e.course_id = ?
            ORDER BY s.full_name
        ");
        $stmt->execute([$assessmentId, $assessment['course_id']]);
        $scores = $stmt->fetchAll();
        
        $assessment['scores'] = $scores;
        return $assessment;
    }
    
    // [OO-Implementation] Get recent activities for a teacher
    public function getRecentActivities($teacherId, $limit = 5) {
        // This is a simplified example - in a real app, you would have an activities table
        // that logs various teacher actions like grading, adding assessments, etc.
        $activities = [
            [
                'id' => 1,
                'teacher_id' => $teacherId,
                'action' => 'graded_assignments',
                'description' => 'Graded 15 assignments for CS101',
                'course_id' => 1,
                'course_name' => 'CS101',
                'created_at' => date('Y-m-d H:i:s', strtotime('-2 hours'))
            ],
            [
                'id' => 2,
                'teacher_id' => $teacherId,
                'action' => 'added_assessment',
                'description' => 'Added midterm exam for CS101',
                'course_id' => 1,
                'course_name' => 'CS101',
                'created_at' => date('Y-m-d H:i:s', strtotime('-1 day'))
            ],
            [
                'id' => 3,
                'teacher_id' => $teacherId,
                'action' => 'updated_profile',
                'description' => 'Updated contact information',
                'course_id' => null,
                'course_name' => '',
                'created_at' => date('Y-m-d H:i:s', strtotime('-3 days'))
            ]
        ];
        
        // Sort by created_at descending and limit results
        usort($activities, function($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });
        
        return array_slice($activities, 0, $limit);
    }
}
