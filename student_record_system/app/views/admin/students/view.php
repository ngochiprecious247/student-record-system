<?php
/**
 * Student View Page
 * 
 * Displays detailed information about a student.
 * 
 * @var array $student Student data
 * @var array $enrolledCourses List of enrolled courses
 * @var array $grades List of student's grades
 * @var float $gpa Student's current GPA
 */
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <div class="d-flex align-items-center">
        <a href="/admin/students" class="btn btn-sm btn-outline-secondary me-2">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h1 class="h2 mb-0">Student Details</h1>
    </div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="/admin/students/edit/<?= $student['id'] ?>" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#printModal">
                <i class="bi bi-printer"></i> Print
            </button>
        </div>
        <div class="dropdown">
            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" 
                    id="actionsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-gear"></i> Actions
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="actionsDropdown">
                <li>
                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#resetPasswordModal">
                        <i class="bi bi-key me-2"></i>Reset Password
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="/admin/students/<?= $student['id'] ?>/enroll">
                        <i class="bi bi-journal-plus me-2"></i>Enroll in Course
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item text-danger" href="#" 
                       onclick="confirmDelete(<?= $student['id'] ?>, '<?= addslashes($student['full_name']) ?>')">
                        <i class="bi bi-trash me-2"></i>Delete Student
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>

<div class="row">
    <!-- Left Column: Student Profile -->
    <div class="col-md-4">
        <?php include __DIR__ . '/_profile_card.php'; ?>
    </div>
    
    <!-- Right Column: Academic Information -->
    <div class="col-md-8">
        <?php include __DIR__ . '/_academic_summary.php'; ?>
        
        <?php include __DIR__ . '/_current_courses.php'; ?>
    </div>
</div>

<!-- Modals -->
<?php include __DIR__ . '/modals/_print_modal.php'; ?>
<?php include __DIR__ . '/modals/_reset_password_modal.php'; ?>
<?php include __DIR__ . '/modals/_delete_modal.php'; ?>

<script>
// Delete confirmation
function confirmDelete(studentId, studentName) {
    if (confirm(`Are you sure you want to delete ${studentName}? This action cannot be undone.`)) {
        fetch(`/admin/students/delete/${studentId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '<?= $this->getCsrfToken() ?>',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = '/admin/students';
            } else {
                alert('Error deleting student: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error deleting student. Please try again.');
        });
    }
}

// Initialize tooltips
const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
const tooltipList = tooltipTriggerList.map(tooltipTriggerEl => {
    return new bootstrap.Tooltip(tooltipTriggerEl);
});
</script>
