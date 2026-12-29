<?php
/**
 * Teacher Details View
 * 
 * Displays detailed information about a specific teacher.
 * 
 * @var array $teacher Teacher data
 * @var array $assignedCourses List of courses assigned to the teacher
 * @var array $recentActivities Recent activities of the teacher
 */

// Format hire date
$hireDate = !empty($teacher['hire_date']) ? date('F j, Y', strtotime($teacher['hire_date'])) : 'N/A';
$yearsOfService = !empty($teacher['hire_date']) ? date('Y') - date('Y', strtotime($teacher['hire_date'])) : 'N/A';

// Calculate age if date of birth is available
$age = !empty($teacher['date_of_birth']) ? 
    date_diff(date_create($teacher['date_of_birth']), date_create('today'))->y : 'N/A';
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Teacher Details</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="/admin/teachers" class="btn btn-sm btn-outline-secondary me-2">
            <i class="bi bi-arrow-left"></i> Back to Teachers
        </a>
        <a href="/admin/teachers/edit/<?= $teacher['user_id'] ?>" class="btn btn-sm btn-primary me-2">
            <i class="bi bi-pencil"></i> Edit
        </a>
    </div>
</div>

<div class="row">
    <!-- Teacher Profile Card -->
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="avatar-xxl mb-3">
                    <span class="avatar-text bg-<?= $this->getInitialsColor($teacher['user_id']) ?> display-4">
                        <?= $this->getInitials($teacher['full_name']) ?>
                    </span>
                </div>
                <h3 class="card-title mb-1"><?= htmlspecialchars($teacher['full_name']) ?></h3>
                <p class="text-muted">
                    <?= htmlspecialchars($teacher['qualification'] ?? 'Teacher') ?>
                </p>
                <div class="d-flex justify-content-center gap-2 mb-3">
                    <span class="badge bg-<?= $teacher['status'] === 'active' ? 'success' : 'secondary' ?>">
                        <?= ucfirst($teacher['status']) ?>
                    </span>
                    <span class="badge bg-primary">
                        Employee #<?= htmlspecialchars($teacher['employee_id']) ?>
                    </span>
                </div>
                
                <div class="list-group list-group-flush text-start mb-3">
                    <div class="list-group-item px-0">
                        <div class="d-flex justify-content-between">
                            <span><i class="bi bi-envelope me-2"></i> Email</span>
                            <a href="mailto:<?= htmlspecialchars($teacher['email']) ?>">
                                <?= htmlspecialchars($teacher['email']) ?>
                            </a>
                        </div>
                    </div>
                    <?php if (!empty($teacher['phone'])): ?>
                        <div class="list-group-item px-0">
                            <div class="d-flex justify-content-between">
                                <span><i class="bi bi-telephone me-2"></i> Phone</span>
                                <a href="tel:<?= preg_replace('/[^0-9+]/', '', $teacher['phone']) ?>">
                                    <?= htmlspecialchars($teacher['phone']) ?>
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($teacher['date_of_birth'])): ?>
                        <div class="list-group-item px-0">
                            <div class="d-flex justify-content-between">
                                <span><i class="bi bi-calendar3 me-2"></i> Age</span>
                                <span><?= $age ?> years</span>
                            </div>
                        </div>
                    <?php endif; ?>
                    <div class="list-group-item px-0">
                        <div class="d-flex justify-content-between">
                            <span><i class="bi bi-briefcase me-2"></i> Department</span>
                            <span><?= !empty($teacher['department']) ? htmlspecialchars($teacher['department']) : 'N/A' ?></span>
                        </div>
                    </div>
                    <div class="list-group-item px-0">
                        <div class="d-flex justify-content-between">
                            <span><i class="bi bi-calendar-check me-2"></i> Hire Date</span>
                            <span><?= $hireDate ?> (<?= $yearsOfService ?>+ years)</span>
                        </div>
                    </div>
                </div>
                
                <?php if (!empty($teacher['address'])): ?>
                    <div class="card bg-light">
                        <div class="card-body">
                            <h6 class="card-subtitle mb-2 text-muted">
                                <i class="bi bi-geo-alt"></i> Address
                            </h6>
                            <p class="card-text"><?= nl2br(htmlspecialchars($teacher['address'])) ?></p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Teacher Details Tabs -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs" id="teacherTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="courses-tab" data-bs-toggle="tab" 
                                data-bs-target="#courses" type="button" role="tab" aria-controls="courses" 
                                aria-selected="true">
                            Assigned Courses
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="activity-tab" data-bs-toggle="tab" 
                                data-bs-target="#activity" type="button" role="tab" aria-controls="activity" 
                                aria-selected="false">
                            Recent Activity
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="documents-tab" data-bs-toggle="tab" 
                                data-bs-target="#documents" type="button" role="tab" aria-controls="documents" 
                                aria-selected="false">
                            Documents
                        </button>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content" id="teacherTabsContent">
                    <!-- Assigned Courses Tab -->
                    <div class="tab-pane fade show active" id="courses" role="tabpanel" aria-labelledby="courses-tab">
                        <?php if (!empty($assignedCourses)): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Course Code</th>
                                            <th>Course Name</th>
                                            <th>Credits</th>
                                            <th>Semester</th>
                                            <th>Students</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($assignedCourses as $course): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($course['code']) ?></td>
                                                <td>
                                                    <a href="/admin/courses/view/<?= $course['id'] ?>">
                                                        <?= htmlspecialchars($course['name']) ?>
                                                    </a>
                                                </td>
                                                <td><?= $course['credit_hours'] ?></td>
                                                <td><?= htmlspecialchars($course['semester']) ?></td>
                                                <td><?= $course['student_count'] ?? 0 ?></td>
                                                <td class="text-end">
                                                    <a href="/admin/courses/view/<?= $course['id'] ?>" 
                                                       class="btn btn-sm btn-outline-primary" 
                                                       data-bs-toggle="tooltip" 
                                                       title="View Course">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <div class="mb-3">
                                    <i class="bi bi-book fs-1 text-muted"></i>
                                </div>
                                <h5>No Courses Assigned</h5>
                                <p class="text-muted">
                                    This teacher doesn't have any assigned courses yet.
                                </p>
                                <a href="/admin/courses/assign?teacher_id=<?= $teacher['user_id'] ?>" 
                                   class="btn btn-primary">
                                    <i class="bi bi-plus-circle"></i> Assign Course
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Recent Activity Tab -->
                    <div class="tab-pane fade" id="activity" role="tabpanel" aria-labelledby="activity-tab">
                        <?php if (!empty($recentActivities)): ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($recentActivities as $activity): ?>
                                    <div class="list-group-item">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h6 class="mb-1"><?= htmlspecialchars($activity['title']) ?></h6>
                                            <small class="text-muted"><?= $activity['time_ago'] ?> ago</small>
                                        </div>
                                        <p class="mb-1"><?= htmlspecialchars($activity['description']) ?></p>
                                        <small class="text-muted"><?= $activity['course_name'] ?? 'System' ?></small>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <div class="mb-3">
                                    <i class="bi bi-activity fs-1 text-muted"></i>
                                </div>
                                <h5>No Recent Activity</h5>
                                <p class="text-muted">
                                    There's no recent activity to display for this teacher.
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Documents Tab -->
                    <div class="tab-pane fade" id="documents" role="tabpanel" aria-labelledby="documents-tab">
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="bi bi-folder2-open fs-1 text-muted"></i>
                            </div>
                            <h5>No Documents</h5>
                            <p class="text-muted">
                                No documents have been uploaded for this teacher.
                            </p>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadDocumentModal">
                                <i class="bi bi-upload"></i> Upload Document
                            </button>
                        </div>
                        
                        <!-- Upload Document Modal -->
                        <div class="modal fade" id="uploadDocumentModal" tabindex="-1" aria-labelledby="uploadDocumentModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="uploadDocumentModalLabel">Upload Document</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="/admin/teachers/<?= $teacher['user_id'] ?>/documents" method="post" enctype="multipart/form-data">
                                        <div class="modal-body">
                                            <input type="hidden" name="_token" value="<?= $this->getCsrfToken() ?>">
                                            
                                            <div class="mb-3">
                                                <label for="documentType" class="form-label">Document Type</label>
                                                <select class="form-select" id="documentType" name="type" required>
                                                    <option value="">Select Document Type</option>
                                                    <option value="resume">Resume/CV</option>
                                                    <option value="certification">Certification</option>
                                                    <option value="degree">Degree</option>
                                                    <option value="id_proof">ID Proof</option>
                                                    <option value="other">Other</option>
                                                </select>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label for="documentTitle" class="form-label">Title</label>
                                                <input type="text" class="form-control" id="documentTitle" name="title" required>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label for="documentFile" class="form-label">File</label>
                                                <input class="form-control" type="file" id="documentFile" name="file" required>
                                                <div class="form-text">Maximum file size: 5MB. Allowed formats: PDF, DOC, DOCX, JPG, PNG</div>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label for="documentNotes" class="form-label">Notes</label>
                                                <textarea class="form-control" id="documentNotes" name="notes" rows="2"></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary">Upload Document</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Add JavaScript for the page
$js = <<<JS
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Handle tab persistence
    const teacherTabs = document.getElementById('teacherTabs');
    if (teacherTabs) {
        const tab = new bootstrap.Tab(teacherTabs);
        
        // Check for saved tab in localStorage
        const savedTab = localStorage.getItem('teacherViewActiveTab');
        if (savedTab) {
            const tabToShow = document.querySelector(`[data-bs-target="#${savedTab}"]`);
            if (tabToShow) {
                tabToShow.click();
            }
        }
        
        // Save tab to localStorage when changed
        teacherTabs.addEventListener('shown.bs.tab', function(event) {
            const targetId = event.target.getAttribute('data-bs-target').substring(1);
            localStorage.setItem('teacherViewActiveTab', targetId);
        });
    }
});
JS;

// Add the JavaScript to the page
$this->registerJs($js);
?>
