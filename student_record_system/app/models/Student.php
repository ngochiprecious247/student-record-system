<?php
// [OO-Analysis] Student class representing a student in the system
class Student extends Model {
    protected $table = 'students';
    protected $primaryKey = 'user_id';
    protected $fillable = ['user_id', 'matric_no', 'full_name', 'date_of_birth', 'gender', 'phone', 'address'];
    
    // [OO-Implementation] Get student by user ID with user details
    public function getByUserId($userId) {
        $sql = "SELECT s.*, u.username, u.email, u.role 
                FROM {$this->table} s 
                JOIN users u ON s.user_id = u.id 
                WHERE s.user_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }
    
    // [OO-Implementation] Get all students with user details
    public function getAllWithUserDetails() {
        $sql = "SELECT s.*, u.username, u.email, u.role 
                FROM {$this->table} s 
                JOIN users u ON s.user_id = u.id";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    // [OO-Implementation] Get student's enrolled courses
    public function getEnrolledCourses($studentId) {
        $sql = "SELECT c.*, e.enrollment_date 
                FROM courses c 
                JOIN enrollments e ON c.id = e.course_id 
                WHERE e.student_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$studentId]);
        return $stmt->fetchAll();
    }
    
    // [OO-Implementation] Get student's grades for a specific course
    public function getCourseGrades($studentId, $courseId) {
        $sql = "SELECT a.*, g.score 
                FROM assessments a 
                LEFT JOIN grades g ON a.id = g.assessment_id AND g.student_id = ? 
                WHERE a.course_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$studentId, $courseId]);
        return $stmt->fetchAll();
    }
    
    // [OO-Implementation] Calculate student's GPA for a semester
    public function calculateGPA($studentId, $semester = null) {
        $params = [$studentId];
        $semesterCondition = '';
        
        if ($semester) {
            $semesterCondition = " AND c.semester = ?";
            $params[] = $semester;
        }
        
        $sql = "SELECT c.id, c.name, c.code, c.credit_hours, 
                       c.semester, c.academic_year,
                       (SELECT AVG(g.score) 
                        FROM grades g 
                        JOIN assessments a ON g.assessment_id = a.id 
                        WHERE a.course_id = c.id AND g.student_id = ?) as average_score
                FROM courses c 
                JOIN enrollments e ON c.id = e.course_id 
                WHERE e.student_id = ?{$semesterCondition}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$studentId, ...$params]);
        $courses = $stmt->fetchAll();
        
        $totalQualityPoints = 0;
        $totalCreditHours = 0;
        
        foreach ($courses as $course) {
            $score = $course['average_score'] ?? 0;
            $gradePoint = $this->calculateGradePoint($score);
            $creditHours = (int)$course['credit_hours'];
            
            $totalQualityPoints += $gradePoint * $creditHours;
            $totalCreditHours += $creditHours;
        }
        
        return $totalCreditHours > 0 ? $totalQualityPoints / $totalCreditHours : 0;
    }
    
    // [OO-Implementation] Calculate grade point from score
    private function calculateGradePoint($score) {
        if ($score >= 70) return 5.0;
        if ($score >= 60) return 4.0;
        if ($score >= 50) return 3.0;
        if ($score >= 45) return 2.0;
        return 0.0;
    }
}
