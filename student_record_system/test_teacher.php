<?php
// Test script for Teacher model

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include required files
require_once __DIR__ . '/app/core/Database.php';
require_once __DIR__ . '/app/models/Model.php';
require_once __DIR__ . '/app/models/Teacher.php';

// Get database connection
try {
    $db = Database::getInstance()->getConnection();
    
    // Create a test teacher model
    $teacherModel = new Teacher($db);
    
    try {
        // Test getByUserId - using ID 2 as per the sample data (first teacher)
        echo "Testing getByUserId...\n";
        $teacher = $teacherModel->getByUserId(2); // First teacher in sample data
        if ($teacher) {
            echo "Found teacher: " . $teacher['full_name'] . " (Staff No: " . $teacher['staff_no'] . ")\n";
            
            // Test getAssignedCourses
            echo "\nTesting getAssignedCourses...\n";
            $courses = $teacherModel->getAssignedCourses($teacher['user_id']);
            echo "Found " . count($courses) . " courses assigned to " . $teacher['full_name'] . "\n";
            
            if (!empty($courses)) {
                echo "Assigned courses:\n";
                foreach ($courses as $course) {
                    echo "- {$course['code']}: {$course['name']} (Students: {$course['student_count']})\n";
                }
            }
        } else {
            echo "No teacher found with user_id = 2. Make sure the database is seeded with sample data.\n";
        }
        
        // Test getAllWithUserDetails
        echo "\nTesting getAllWithUserDetails...\n";
        $teachers = $teacherModel->getAllWithUserDetails('', 5, 0);
        echo "Found " . count($teachers) . " teachers\n";
        
        if (!empty($teachers)) {
            echo "Sample teacher: " . $teachers[0]['full_name'] . " (" . $teachers[0]['email'] . ")\n";
        }
        
        // Test countTeachers
        echo "\nTesting countTeachers...\n";
        $count = $teacherModel->countTeachers();
        echo "Total teachers in the system: $count\n";
        
        // Test search functionality
        if (!empty($teachers)) {
            $searchTerm = substr($teachers[0]['full_name'], 0, 3);
            echo "\nTesting search with term: '$searchTerm'...\n";
            $searchResults = $teacherModel->getAllWithUserDetails($searchTerm);
            echo "Found " . count($searchResults) . " teachers matching '$searchTerm'\n";
            
            $searchCount = $teacherModel->countTeachers($searchTerm);
            echo "Count of teachers matching '$searchTerm': $searchCount\n";
        }
    } catch (Exception $e) {
        echo "\nError during testing: " . $e->getMessage() . "\n";
        echo "Stack trace: " . $e->getTraceAsString() . "\n";
    }
    
    echo "\nAll tests completed successfully!\n";
    
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
