<?php
/**
 * Admin Dashboard View
 * 
 * Displays an overview of the system with key metrics and recent activities.
 * 
 * @var int $studentCount Number of students in the system
 * @var int $teacherCount Number of teachers in the system
 * @var int $courseCount Number of active courses
 * @var array $recentActivities List of recent activities
 */
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
            <button type="button" class="btn btn-sm btn-outline-secondary">Print</button>
        </div>
        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#quickAddModal">
            <i class="bi bi-plus-circle"></i> Quick Add
        </button>
    </div>
</div>

<!-- Stats Cards -->
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-white-50">Total Students</h6>
                        <h2 class="mb-0"><?= number_format($studentCount) ?></h2>
                    </div>
                    <i class="bi bi-people fs-1 opacity-50"></i>
                </div>
                <div class="mt-3">
                    <a href="/admin/students" class="text-white">View all students <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-white-50">Total Teachers</h6>
                        <h2 class="mb-0"><?= number_format($teacherCount) ?></h2>
                    </div>
                    <i class="bi bi-person-badge fs-1 opacity-50"></i>
                </div>
                <div class="mt-3">
                    <a href="/admin/teachers" class="text-white">View all teachers <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-info">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-white-50">Active Courses</h6>
                        <h2 class="mb-0"><?= number_format($courseCount) ?></h2>
                    </div>
                    <i class="bi bi-book fs-1 opacity-50"></i>
                </div>
                <div class="mt-3">
                    <a href="/admin/courses" class="text-white">View all courses <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Enrollments -->
    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Recent Enrollments</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Course</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>John Doe</td>
                                <td>Introduction to Programming</td>
                                <td><?= date('M d, Y') ?></td>
                                <td><span class="badge bg-success">Active</span></td>
                            </tr>
                            <tr>
                                <td>Jane Smith</td>
                                <td>Web Development</td>
                                <td><?= date('M d, Y', strtotime('-1 day')) ?></td>
                                <td><span class="badge bg-success">Active</span></td>
                            </tr>
                            <tr>
                                <td>Michael Johnson</td>
                                <td>Database Design</td>
                                <td><?= date('M d, Y', strtotime('-2 days')) ?></td>
                                <td><span class="badge bg-warning text-dark">Pending</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="text-end mt-3">
                    <a href="/admin/enrollments" class="btn btn-sm btn-outline-primary">View All Enrollments</a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Activities -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Recent Activities</h5>
                <a href="#" class="btn btn-sm btn-outline-secondary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php foreach ($recentActivities as $activity): ?>
                    <div class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1"><?= htmlspecialchars($activity['action']) ?></h6>
                            <small class="text-muted"><?= $activity['time'] ?></small>
                        </div>
                        <p class="mb-1"><?= $activity['details'] ?? '' ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Add Modal -->
<div class="modal fade" id="quickAddModal" tabindex="-1" aria-labelledby="quickAddModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="quickAddModalLabel">Quick Add</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="list-group">
                    <a href="/admin/students/add" class="list-group-item list-group-item-action">
                        <i class="bi bi-person-plus me-2"></i> Add New Student
                    </a>
                    <a href="/admin/teachers/add" class="list-group-item list-group-item-action">
                        <i class="bi bi-person-plus me-2"></i> Add New Teacher
                    </a>
                    <a href="/admin/courses/add" class="list-group-item list-group-item-action">
                        <i class="bi bi-plus-circle me-2"></i> Add New Course
                    </a>
                    <a href="/admin/enrollments/add" class="list-group-item list-group-item-action">
                        <i class="bi bi-journal-plus me-2"></i> New Enrollment
                    </a>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<?php
// Add any additional JavaScript for the dashboard
$js = <<<JS
// Initialize any charts or other interactive elements
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
JS;

// Add the JavaScript to the page
$this->registerJs($js);
?>
