<?php
/**
 * Current Courses Card
 * 
 * @var array $enrolledCourses List of enrolled courses
 * @var array $student Student data
 */
?>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Current Courses</h5>
        <a href="/admin/students/<?= $student['id'] ?>/enroll" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Enroll in Course
        </a>
    </div>
    
    <?php if (!empty($enrolledCourses)): ?>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Course</th>
                        <th>Title</th>
                        <th>Instructor</th>
                        <th class="text-center">Grade</th>
                        <th class="text-center">Credits</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($enrolledCourses as $enrollment): ?>
                        <tr>
                            <td>
                                <a href="/admin/courses/view/<?= $enrollment['course_id'] ?>">
                                    <?= htmlspecialchars($enrollment['course_code']) ?>
                                </a>
                            </td>
                            <td><?= htmlspecialchars($enrollment['course_name']) ?></td>
                            <td>
                                <?php if (!empty($enrollment['instructor_name'])): ?>
                                    <a href="/admin/teachers/view/<?= $enrollment['instructor_id'] ?>">
                                        <?= htmlspecialchars($enrollment['instructor_name']) ?>
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">Not Assigned</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if (isset($enrollment['grade'])): ?>
                                    <span class="badge bg-<?= $this->getGradeBadgeClass($enrollment['grade']) ?>">
                                        <?= $enrollment['grade'] ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?= $enrollment['credit_hours'] ?>
                            </td>
                            <td class="text-center">
                                <?php 
                                $statusClass = 'secondary';
                                if ($enrollment['status'] === 'active') $statusClass = 'success';
                                elseif ($enrollment['status'] === 'withdrawn') $statusClass = 'danger';
                                elseif ($enrollment['status'] === 'completed') $statusClass = 'primary';
                                ?>
                                <span class="badge bg-<?= $statusClass ?>">
                                    <?= ucfirst($enrollment['status']) ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" 
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a class="dropdown-item" href="/admin/courses/view/<?= $enrollment['course_id'] ?>">
                                                <i class="bi bi-eye me-2"></i>View Course
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="/admin/students/<?= $student['id'] ?>/grades/<?= $enrollment['course_id'] ?>">
                                                <i class="bi bi-journal-text me-2"></i>View Grades
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item text-danger" href="#" 
                                               onclick="confirmUnenroll(<?= $enrollment['enrollment_id'] ?>, '<?= addslashes($enrollment['course_name']) ?>')">
                                                <i class="bi bi-x-circle me-2"></i>Unenroll
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="card-body text-center py-5">
            <div class="mb-3">
                <i class="bi bi-book text-muted" style="font-size: 3rem;"></i>
            </div>
            <h5>No Enrolled Courses</h5>
            <p class="text-muted mb-4">This student is not enrolled in any courses for the current semester.</p>
            <a href="/admin/students/<?= $student['id'] ?>/enroll" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Enroll in Course
            </a>
        </div>
    <?php endif; ?>
</div>

<script>
// Confirm unenroll action
function confirmUnenroll(enrollmentId, courseName) {
    if (confirm(`Are you sure you want to unenroll this student from ${courseName}?`)) {
        fetch(`/admin/students/<?= $student['id'] ?>/unenroll/${enrollmentId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '<?= $this->getCsrfToken() ?>',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.reload();
            } else {
                alert('Error unenrolling student: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error unenrolling student. Please try again.');
        });
    }
}
</script>
