<?php
// [OO-Analysis] Course class representing a course in the system
class Course extends Model {
    protected $table = 'courses';
    protected $primaryKey = 'id';
    protected $fillable = [
        'code', 'name', 'description', 'credit_hours', 
        'semester', 'academic_year', 'is_active'
    ];
    
    // [OO-Implementation] Get all active courses
    public function getActiveCourses() {
        $sql = "SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY code";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    // [OO-Implementation] Get courses by semester
    public function getCoursesBySemester($semester, $academicYear = null) {
        $params = [$semester];
        $yearCondition = '';
        
        if ($academicYear) {
            $yearCondition = " AND academic_year = ?";
            $params[] = $academicYear;
        }
        
        $sql = "SELECT * FROM {$this->table} 
                WHERE semester = ?{$yearCondition} 
                ORDER BY code";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    // [OO-Implementation] Get course with teacher information
    public function getCourseWithTeacher($courseId) {
        $sql = "SELECT c.*, t.teacher_id, u.full_name as teacher_name
                FROM {$this->table} c
                LEFT JOIN teaching_assignments t ON c.id = t.course_id
                LEFT JOIN teachers u ON t.teacher_id = u.user_id
                WHERE c.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$courseId]);
        return $stmt->fetch();
    }
    
    // [OO-Implementation] Enroll student in a course
    public function enrollStudent($courseId, $studentId) {
        // Check if already enrolled
        $stmt = $this->db->prepare("
            SELECT id FROM enrollments 
            WHERE course_id = ? AND student_id = ?
        ");
        $stmt->execute([$courseId, $studentId]);
        
        if ($stmt->fetch()) {
            return true; // Already enrolled
        }
        
        // Enroll the student
        $sql = "INSERT INTO enrollments (course_id, student_id, enrollment_date) 
                VALUES (?, ?, NOW())";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$courseId, $studentId]);
    }
    
    // [OO-Implementation] Assign teacher to a course
    public function assignTeacher($courseId, $teacherId) {
        // Check if already assigned
        $stmt = $this->db->prepare("
            SELECT id FROM teaching_assignments 
            WHERE course_id = ? AND teacher_id = ?
        ");
        $stmt->execute([$courseId, $teacherId]);
        
        if ($stmt->fetch()) {
            return true; // Already assigned
        }
        
        // Assign the teacher
        $sql = "INSERT INTO teaching_assignments (course_id, teacher_id, assigned_date) 
                VALUES (?, ?, NOW())";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$courseId, $teacherId]);
    }
    
    // [OO-Implementation] Get course assessments with weight distribution
    public function getAssessments($courseId) {
        $sql = "SELECT * FROM assessments 
                WHERE course_id = ? 
                ORDER BY created_at";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$courseId]);
        return $stmt->fetchAll();
    }
    
    // [OO-Implementation] Calculate final grade for a student in this course
    public function calculateFinalGrade($courseId, $studentId) {
        // Get all assessments for this course
        $assessments = $this->getAssessments($courseId);
        
        if (empty($assessments)) {
            return [
                'grade' => 'N/A',
                'score' => 0,
                'gpa' => 0.0
            ];
        }
        
        // Get student's scores for these assessments
        $assessmentIds = array_column($assessments, 'id');
        $placeholders = str_repeat('?,', count($assessmentIds) - 1) . '?';
        
        $sql = "SELECT assessment_id, score 
                FROM grades 
                WHERE student_id = ? 
                AND assessment_id IN ({$placeholders})";
                
        $stmt = $this->db->prepare($sql);
        $stmt->execute(array_merge([$studentId], $assessmentIds));
        $scores = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
        
        // Calculate weighted score
        $totalScore = 0;
        $totalWeight = 0;
        $hasScores = false;
        
        foreach ($assessments as $assessment) {
            if (isset($scores[$assessment['id']])) {
                $score = (float)$scores[$assessment['id']];
                $weight = (float)$assessment['weight'];
                $totalScore += ($score / 100) * $weight;
                $totalWeight += $weight;
                $hasScores = true;
            }
        }
        
        if (!$hasScores) {
            return [
                'grade' => 'N/A',
                'score' => 0,
                'gpa' => 0.0
            ];
        }
        
        // Normalize the score based on actual weight (in case some assessments are missing)
        $finalScore = ($totalWeight > 0) ? ($totalScore / $totalWeight) * 100 : 0;
        
        // Calculate grade and GPA
        $gradeInfo = $this->calculateGrade($finalScore);
        
        return [
            'grade' => $gradeInfo['grade'],
            'score' => round($finalScore, 2),
            'gpa' => $gradeInfo['points']
        ];
    }
    
    // [OO-Implementation] Calculate grade from score
    private function calculateGrade($score) {
        $gradingScale = Config::GRADING_SCALE;
        
        foreach ($gradingScale as $grade => $range) {
            if ($score >= $range['min']) {
                return [
                    'grade' => $grade,
                    'points' => $range['points']
                ];
            }
        }
        
        return [
            'grade' => 'F',
            'points' => 0.0
        ];
    }
}
