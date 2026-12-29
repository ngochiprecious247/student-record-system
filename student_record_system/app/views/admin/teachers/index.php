<?php
/**
 * Admin Teachers List View
 * 
 * Displays a list of all teachers in the system with pagination and search functionality.
 * 
 * @var array $teachers List of teacher records
 * @var int $totalTeachers Total number of teachers (for pagination)
 * @var int $currentPage Current page number
 * @var int $perPage Number of items per page
 * @var string $searchQuery Current search query (if any)
 * @var string $statusFilter Current status filter (if any)
 */

// Calculate pagination variables
$totalPages = ceil($totalTeachers / $perPage);
$startRecord = ($currentPage - 1) * $perPage + 1;
$endRecord = min($startRecord + count($teachers) - 1, $totalTeachers);
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Manage Teachers</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="/admin/teachers/add" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-circle"></i> Add New Teacher
        </a>
    </div>
</div>

<!-- Search and Filter Bar -->
<div class="card mb-4">
    <div class="card-body">
        <form method="get" action="/admin/teachers" class="row g-3">
            <div class="col-md-8">
                <div class="input-group">
                    <input type="text" class="form-control" name="search" placeholder="Search teachers..." 
                           value="<?= htmlspecialchars($searchQuery ?? '') ?>">
                    <button class="btn btn-outline-secondary" type="submit">
                        <i class="bi bi-search"></i> Search
                    </button>
                </div>
            </div>
            <div class="col-md-4">
                <select class="form-select" name="status">
                    <option value="">All Status</option>
                    <option value="active" <?= $statusFilter === 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="inactive" <?= $statusFilter === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <?php if (empty($teachers)): ?>
            <div class="text-center p-5">
                <div class="mb-3">
                    <i class="bi bi-people fs-1 text-muted"></i>
                </div>
                <h5>No teachers found</h5>
                <p class="text-muted">
                    <?= !empty($searchQuery) ? 'No teachers match your search criteria.' : 'There are no teachers in the system yet.' ?>
                </p>
                <a href="/admin/teachers/add" class="btn btn-primary mt-3">
                    <i class="bi bi-plus-circle"></i> Add New Teacher
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Teacher</th>
                            <th>Employee ID</th>
                            <th>Department</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($teachers as $index => $teacher): ?>
                            <tr>
                                <td><?= $startRecord + $index ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar me-3">
                                            <span class="avatar-text bg-<?= $this->getInitialsColor($teacher['user_id']) ?>">
                                                <?= $this->getInitials($teacher['full_name']) ?>
                                            </span>
                                        </div>
                                        <div>
                                            <div class="fw-bold"><?= htmlspecialchars($teacher['full_name']) ?></div>
                                            <small class="text-muted"><?= htmlspecialchars($teacher['qualification'] ?? 'N/A') ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($teacher['employee_id']) ?></td>
                                <td><?= htmlspecialchars($teacher['department'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($teacher['email']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $teacher['status'] === 'active' ? 'success' : 'secondary' ?>">
                                        <?= ucfirst($teacher['status']) ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group">
                                        <a href="/admin/teachers/view/<?= $teacher['user_id'] ?>" 
                                           class="btn btn-sm btn-outline-primary" 
                                           data-bs-toggle="tooltip" 
                                           title="View Details">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="/admin/teachers/edit/<?= $teacher['user_id'] ?>" 
                                           class="btn btn-sm btn-outline-secondary" 
                                           data-bs-toggle="tooltip" 
                                           title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" 
                                                class="btn btn-sm btn-outline-danger" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#deleteTeacherModal"
                                                data-id="<?= $teacher['user_id'] ?>"
                                                data-name="<?= htmlspecialchars($teacher['full_name']) ?>"
                                                title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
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
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted">
                            Showing <span class="fw-semibold"><?= $startRecord ?></span> to 
                            <span class="fw-semibold"><?= $endRecord ?></span> of 
                            <span class="fw-semibold"><?= $totalTeachers ?></span> teachers
                        </div>
                        
                        <ul class="pagination mb-0">
                            <!-- Previous Page Link -->
                            <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
                                <a class="page-link" href="?page=<?= $currentPage - 1 ?><?= !empty($searchQuery) ? '&search=' . urlencode($searchQuery) : '' ?><?= !empty($statusFilter) ? '&status=' . urlencode($statusFilter) : '' ?>">
                                    Previous
                                </a>
                            </li>
                            
                            <!-- Page Numbers -->
                            <?php
                            $startPage = max(1, $currentPage - 2);
                            $endPage = min($totalPages, $startPage + 4);
                            $startPage = max(1, $endPage - 4);
                            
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
                                echo "<li class=\"page-item $active\"><a class=\"page-link\" href=\"?page=$i" . (!empty($searchQuery) ? '&search=' . urlencode($searchQuery) : '') . (!empty($statusFilter) ? '&status=' . urlencode($statusFilter) : '') . "\">$i</a></li>";
                            }
                            
                            // Last page
                            if ($endPage < $totalPages) {
                                if ($endPage < $totalPages - 1) {
                                    echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                                }
                                echo "<li class=\"page-item\"><a class=\"page-link\" href=\"?page=$totalPages" . (!empty($searchQuery) ? '&search=' . urlencode($searchQuery) : '') . (!empty($statusFilter) ? '&status=' . urlencode($statusFilter) : '') . "\">$totalPages</a></li>";
                            }
                            ?>
                            
                            <!-- Next Page Link -->
                            <li class="page-item <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
                                <a class="page-link" href="?page=<?= $currentPage + 1 ?><?= !empty($searchQuery) ? '&search=' . urlencode($searchQuery) : '' ?><?= !empty($statusFilter) ? '&status=' . urlencode($statusFilter) : '' ?>">
                                    Next
                                </a>
                            </li>
                        </ul>
                    </div>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteTeacherModal" tabindex="-1" aria-labelledby="deleteTeacherModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteTeacherModalLabel">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete <strong id="teacherName"></strong>?</p>
                <p class="text-danger">This action cannot be undone. All associated records (courses, grades, etc.) will also be deleted.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="post" action="">
                    <input type="hidden" name="_method" value="DELETE">
                    <input type="hidden" name="_token" value="<?= $this->getCsrfToken() ?>">
                    <button type="submit" class="btn btn-danger">Delete Teacher</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
// Add JavaScript for the delete confirmation modal
$js = <<<JS
document.addEventListener('DOMContentLoaded', function() {
    var deleteModal = document.getElementById('deleteTeacherModal');
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var teacherId = button.getAttribute('data-id');
            var teacherName = button.getAttribute('data-name');
            
            var modalTitle = deleteModal.querySelector('.modal-title');
            var teacherNameElement = deleteModal.querySelector('#teacherName');
            var deleteForm = deleteModal.querySelector('#deleteForm');
            
            teacherNameElement.textContent = teacherName;
            deleteForm.action = '/admin/teachers/delete/' + teacherId;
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
