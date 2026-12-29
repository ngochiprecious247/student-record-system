<?php
/**
 * Admin Students List View
 * 
 * Displays a list of all students in the system with pagination and search functionality.
 * 
 * @var array $students List of student records
 * @var int $totalStudents Total number of students (for pagination)
 * @var int $currentPage Current page number
 * @var int $perPage Number of items per page
 * @var string $searchQuery Current search query (if any)
 */

// Calculate pagination variables
$totalPages = ceil($totalStudents / $perPage);
$startRecord = ($currentPage - 1) * $perPage + 1;
$endRecord = min($startRecord + count($students) - 1, $totalStudents);
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Manage Students</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="/admin/students/add" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-circle"></i> Add New Student
        </a>
    </div>
</div>

<!-- Search and Filter Bar -->
<div class="card mb-4">
    <div class="card-body">
        <form method="get" action="/admin/students" class="row g-3">
            <div class="col-md-8">
                <div class="input-group">
                    <input type="text" class="form-control" name="search" placeholder="Search students..." 
                           value="<?= htmlspecialchars($searchQuery ?? '') ?>">
                    <button class="btn btn-outline-secondary" type="submit">
                        <i class="bi bi-search"></i> Search
                    </button>
                </div>
            </div>
            <div class="col-md-4">
                <select class="form-select" name="status">
                    <option value="">All Status</option>
                    <option value="active" <?= (isset($_GET['status']) && $_GET['status'] === 'active') ? 'selected' : '' ?>>Active</option>
                    <option value="inactive" <?= (isset($_GET['status']) && $_GET['status'] === 'inactive') ? 'selected' : '' ?>>Inactive</option>
                    <option value="graduated" <?= (isset($_GET['status']) && $_GET['status'] === 'graduated') ? 'selected' : '' ?>>Graduated</option>
                </select>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <?php if (empty($students)): ?>
            <div class="text-center p-5">
                <div class="mb-3">
                    <i class="bi bi-people fs-1 text-muted"></i>
                </div>
                <h5>No students found</h5>
                <p class="text-muted">
                    <?= !empty($searchQuery) ? 'No students match your search criteria.' : 'There are no students in the system yet.' ?>
                </p>
                <a href="/admin/students/add" class="btn btn-primary mt-3">
                    <i class="bi bi-plus-circle"></i> Add New Student
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Student</th>
                            <th>Matric No</th>
                            <th>Program</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $index => $student): ?>
                            <tr>
                                <td><?= $startRecord + $index ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar me-3">
                                            <span class="avatar-text bg-<?= $this->getInitialsColor($student['id']) ?>">
                                                <?= $this->getInitials($student['full_name']) ?>
                                            </span>
                                        </div>
                                        <div>
                                            <div class="fw-bold"><?= htmlspecialchars($student['full_name']) ?></div>
                                            <small class="text-muted"><?= htmlspecialchars($student['matric_no']) ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($student['matric_no']) ?></td>
                                <td><?= htmlspecialchars($student['program'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($student['email']) ?></td>
                                <td><?= htmlspecialchars($student['phone'] ?? 'N/A') ?></td>
                                <td>
                                    <span class="badge bg-<?= $this->getStatusBadgeClass($student['status'] ?? 'active') ?>">
                                        <?= ucfirst($student['status'] ?? 'active') ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" 
                                                id="dropdownMenuButton<?= $student['id'] ?>" data-bs-toggle="dropdown" 
                                                aria-expanded="false">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end" 
                                            aria-labelledby="dropdownMenuButton<?= $student['id'] ?>">
                                            <li>
                                                <a class="dropdown-item" href="/admin/students/view/<?= $student['id'] ?>">
                                                    <i class="bi bi-eye me-2"></i>View
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="/admin/students/edit/<?= $student['id'] ?>">
                                                    <i class="bi bi-pencil me-2"></i>Edit
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item text-danger" 
                                                   href="#" 
                                                   data-bs-toggle="modal" 
                                                   data-bs-target="#deleteStudentModal"
                                                   data-id="<?= $student['id'] ?>"
                                                   data-name="<?= htmlspecialchars($student['full_name']) ?>">
                                                    <i class="bi bi-trash me-2"></i>Delete
                                                </a>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a class="dropdown-item" href="/admin/students/<?= $student['id'] ?>/grades">
                                                    <i class="bi bi-journal-text me-2"></i>View Grades
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="/admin/students/<?= $student['id'] ?>/enrollments">
                                                    <i class="bi bi-journal-bookmark me-2"></i>View Enrollments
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
            
            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <nav class="p-3 border-top">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="text-muted">
                                Showing <?= $startRecord ?> to <?= $endRecord ?> of <?= number_format($totalStudents) ?> entries
                            </div>
                        </div>
                        <div class="col-md-6">
                            <ul class="pagination justify-content-end mb-0">
                                <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?page=<?= $currentPage - 1 ?><?= !empty($searchQuery) ? '&search=' . urlencode($searchQuery) : '' ?>">
                                        Previous
                                    </a>
                                </li>
                                
                                <?php
                                // Display page numbers
                                $startPage = max(1, $currentPage - 2);
                                $endPage = min($totalPages, $startPage + 4);
                                
                                // Adjust if we're at the end
                                if ($endPage - $startPage < 4 && $totalPages > 4) {
                                    $startPage = max(1, $endPage - 4);
                                }
                                
                                // First page
                                if ($startPage > 1) {
                                    echo '<li class="page-item"><a class="page-link" href="?page=1">1</a></li>';
                                    if ($startPage > 2) {
                                        echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                                    }
                                }
                                
                                // Page numbers
                                for ($i = $startPage; $i <= $endPage; $i++) {
                                    $active = $i == $currentPage ? 'active' : '';
                                    echo '<li class="page-item ' . $active . '">';
                                    echo '<a class="page-link" href="?page=' . $i . (!empty($searchQuery) ? '&search=' . urlencode($searchQuery) : '') . '">' . $i . '</a>';
                                    echo '</li>';
                                }
                                
                                // Last page
                                if ($endPage < $totalPages) {
                                    if ($endPage < $totalPages - 1) {
                                        echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                                    }
                                    echo '<li class="page-item"><a class="page-link" href="?page=' . $totalPages . '">' . $totalPages . '</a></li>';
                                }
                                ?>
                                
                                <li class="page-item <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?page=<?= $currentPage + 1 ?><?= !empty($searchQuery) ? '&search=' . urlencode($searchQuery) : '' ?>">
                                        Next
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteStudentModal" tabindex="-1" aria-labelledby="deleteStudentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteStudentModalLabel">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete <strong id="studentName"></strong>?</p>
                <p class="text-danger">This action cannot be undone. All associated records (enrollments, grades, etc.) will also be deleted.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="post" action="">
                    <input type="hidden" name="_method" value="DELETE">
                    <input type="hidden" name="_token" value="<?= $this->getCsrfToken() ?>">
                    <button type="submit" class="btn btn-danger">Delete Student</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
// Add JavaScript for the delete confirmation modal
$js = <<<JS
document.addEventListener('DOMContentLoaded', function() {
    var deleteModal = document.getElementById('deleteStudentModal');
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var studentId = button.getAttribute('data-id');
            var studentName = button.getAttribute('data-name');
            
            var modalTitle = deleteModal.querySelector('.modal-title');
            var studentNameElement = deleteModal.querySelector('#studentName');
            var deleteForm = deleteModal.querySelector('#deleteForm');
            
            studentNameElement.textContent = studentName;
            deleteForm.action = '/admin/students/delete/' + studentId;
        });
    }
    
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
