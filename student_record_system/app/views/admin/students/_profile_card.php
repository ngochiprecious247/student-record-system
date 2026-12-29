<?php
/**
 * Student Profile Card
 * 
 * @var array $student Student data
 */

// Format dates
$dateOfBirth = !empty($student['date_of_birth']) ? date('F j, Y', strtotime($student['date_of_birth'])) : 'N/A';
$admissionDate = !empty($student['admission_date']) ? date('F j, Y', strtotime($student['admission_date'])) : 'N/A';
$age = !empty($student['date_of_birth']) ? date_diff(date_create($student['date_of_birth']), date_create('today'))->y : 'N/A';
?>

<div class="card mb-4">
    <div class="card-body text-center">
        <!-- Profile Picture/Initials -->
        <div class="avatar-xxl mb-3">
            <span class="avatar-text rounded-circle bg-<?= $this->getInitialsColor($student['id']) ?>">
                <?= $this->getInitials($student['full_name']) ?>
            </span>
        </div>
        
        <!-- Student Name and ID -->
        <h4 class="mb-1"><?= htmlspecialchars($student['full_name']) ?></h4>
        <p class="text-muted mb-3"><?= htmlspecialchars($student['matric_no']) ?></p>
        
        <!-- Status and Program Badges -->
        <div class="d-flex justify-content-center mb-3">
            <span class="badge bg-<?= $this->getStatusBadgeClass($student['status'] ?? 'active') ?> me-2">
                <?= ucfirst($student['status'] ?? 'active') ?>
            </span>
            <span class="badge bg-primary">
                <?= htmlspecialchars($student['program'] ?? 'Undeclared') ?>
            </span>
        </div>
        
        <!-- Contact Buttons -->
        <div class="d-flex justify-content-center gap-2 mb-3">
            <a href="mailto:<?= htmlspecialchars($student['email']) ?>" 
               class="btn btn-sm btn-outline-primary" 
               data-bs-toggle="tooltip" 
               title="Email Student">
                <i class="bi bi-envelope"></i>
            </a>
            <?php if (!empty($student['phone'])): ?>
                <a href="tel:<?= htmlspecialchars($student['phone']) ?>" 
                   class="btn btn-sm btn-outline-primary" 
                   data-bs-toggle="tooltip" 
                   title="Call Student">
                    <i class="bi bi-telephone"></i>
                </a>
            <?php endif; ?>
        </div>
        
        <!-- Quick Stats -->
        <div class="row text-center mb-3">
            <div class="col-6 border-end">
                <div class="h5 mb-0"><?= count($enrolledCourses ?? []) ?></div>
                <small class="text-muted">Courses</small>
            </div>
            <div class="col-6">
                <div class="h5 mb-0">
                    <?= number_format($gpa, 2) ?>
                    <small class="text-muted">/ 4.0</small>
                </div>
                <small class="text-muted">GPA</small>
            </div>
        </div>
        
        <!-- Student Information -->
        <div class="text-start">
            <h6 class="text-uppercase text-muted small fw-bold mb-2">Student Information</h6>
            <ul class="list-unstyled">
                <li class="mb-2">
                    <i class="bi bi-envelope me-2 text-primary"></i>
                    <?= htmlspecialchars($student['email']) ?>
                </li>
                <?php if (!empty($student['phone'])): ?>
                    <li class="mb-2">
                        <i class="bi bi-telephone me-2 text-primary"></i>
                        <?= htmlspecialchars($student['phone']) ?>
                    </li>
                <?php endif; ?>
                <li class="mb-2">
                    <i class="bi bi-gender-ambiguous me-2 text-primary"></i>
                    <?= ucfirst($student['gender'] ?? 'Not specified') ?>
                </li>
                <li class="mb-2">
                    <i class="bi bi-calendar3 me-2 text-primary"></i>
                    <?= $dateOfBirth ?> (<?= $age ?> years)
                </li>
                <li class="mb-2">
                    <i class="bi bi-book me-2 text-primary"></i>
                    <?= htmlspecialchars($student['program'] ?? 'Undeclared') ?>
                </li>
                <li>
                    <i class="bi bi-calendar-check me-2 text-primary"></i>
                    Admitted <?= $admissionDate ?>
                </li>
            </ul>
            
            <?php if (!empty($student['address'])): ?>
                <h6 class="text-uppercase text-muted small fw-bold mt-4 mb-2">Address</h6>
                <p class="mb-0"><?= nl2br(htmlspecialchars($student['address'])) ?></p>
            <?php endif; ?>
            
            <?php if (!empty($student['emergency_contact_name'])): ?>
                <h6 class="text-uppercase text-muted small fw-bold mt-4 mb-2">Emergency Contact</h6>
                <p class="mb-1">
                    <?= htmlspecialchars($student['emergency_contact_name']) ?>
                    <?php if (!empty($student['emergency_contact_relation'])): ?>
                        <small class="text-muted">(<?= htmlspecialchars($student['emergency_contact_relation']) ?>)</small>
                    <?php endif; ?>
                </p>
                <?php if (!empty($student['emergency_contact_phone'])): ?>
                    <p class="mb-1">
                        <i class="bi bi-telephone me-2 text-primary"></i>
                        <a href="tel:<?= htmlspecialchars($student['emergency_contact_phone']) ?>">
                            <?= htmlspecialchars($student['emergency_contact_phone']) ?>
                        </a>
                    </p>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
