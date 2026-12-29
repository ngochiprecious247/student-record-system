<?php
/**
 * Student Form View
 * 
 * Used for both adding a new student and editing an existing one.
 * 
 * @var array $student Student data (for edit) or empty array (for add)
 * @var array $errors Validation errors
 * @var string $action Form action URL
 * @var string $formTitle Form title
 */

// Set default values
$id = $student['id'] ?? '';
$matricNo = $student['matric_no'] ?? '';
$username = $student['username'] ?? '';
$email = $student['email'] ?? '';
$firstName = $student['first_name'] ?? '';
$lastName = $student['last_name'] ?? '';
$fullName = $student['full_name'] ?? '';
$dateOfBirth = $student['date_of_birth'] ?? '';
$gender = $student['gender'] ?? '';
$phone = $student['phone'] ?? '';
$address = $student['address'] ?? '';
$program = $student['program'] ?? '';
$admissionDate = $student['admission_date'] ?? date('Y-m-d');
$status = $student['status'] ?? 'active';

// Determine if this is an edit
$isEdit = !empty($id);
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><?= $formTitle ?></h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="/admin/students" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Students
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <?php if (!empty($errors['general'])): ?>
                    <div class="alert alert-danger">
                        <?= $errors['general'] ?>
                    </div>
                <?php endif; ?>
                
                <form id="studentForm" method="post" action="<?= $action ?>" enctype="multipart/form-data">
                    <input type="hidden" name="_token" value="<?= $this->getCsrfToken() ?>">
                    
                    <!-- Personal Information -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Personal Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="firstName" class="form-label">First Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control <?= !empty($errors['first_name']) ? 'is-invalid' : '' ?>" 
                                           id="firstName" name="first_name" value="<?= htmlspecialchars($firstName) ?>" required>
                                    <?php if (!empty($errors['first_name'])): ?>
                                        <div class="invalid-feedback">
                                            <?= $errors['first_name'] ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="lastName" class="form-label">Last Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control <?= !empty($errors['last_name']) ? 'is-invalid' : '' ?>" 
                                           id="lastName" name="last_name" value="<?= htmlspecialchars($lastName) ?>" required>
                                    <?php if (!empty($errors['last_name'])): ?>
                                        <div class="invalid-feedback">
                                            <?= $errors['last_name'] ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="matricNo" class="form-label">Matriculation Number <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="text" class="form-control <?= !empty($errors['matric_no']) ? 'is-invalid' : '' ?>" 
                                               id="matricNo" name="matric_no" value="<?= htmlspecialchars($matricNo) ?>" 
                                               <?= $isEdit ? 'readonly' : '' ?> required>
                                        <?php if ($isEdit): ?>
                                            <button class="btn btn-outline-secondary" type="button" id="generateMatricNo" disabled>
                                                Generate
                                            </button>
                                        <?php else: ?>
                                            <button class="btn btn-outline-secondary" type="button" id="generateMatricNo">
                                                Generate
                                            </button>
                                        <?php endif; ?>
                                        <?php if (!empty($errors['matric_no'])): ?>
                                            <div class="invalid-feedback">
                                                <?= $errors['matric_no'] ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="gender" class="form-label">Gender <span class="text-danger">*</span></label>
                                    <select class="form-select <?= !empty($errors['gender']) ? 'is-invalid' : '' ?>" 
                                            id="gender" name="gender" required>
                                        <option value="">Select Gender</option>
                                        <option value="male" <?= $gender === 'male' ? 'selected' : '' ?>>Male</option>
                                        <option value="female" <?= $gender === 'female' ? 'selected' : '' ?>>Female</option>
                                        <option value="other" <?= $gender === 'other' ? 'selected' : '' ?>>Other</option>
                                    </select>
                                    <?php if (!empty($errors['gender'])): ?>
                                        <div class="invalid-feedback">
                                            <?= $errors['gender'] ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="dateOfBirth" class="form-label">Date of Birth <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control <?= !empty($errors['date_of_birth']) ? 'is-invalid' : '' ?>" 
                                           id="dateOfBirth" name="date_of_birth" value="<?= htmlspecialchars($dateOfBirth) ?>" required>
                                    <?php if (!empty($errors['date_of_birth'])): ?>
                                        <div class="invalid-feedback">
                                            <?= $errors['date_of_birth'] ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="program" class="form-label">Program <span class="text-danger">*</span></label>
                                    <select class="form-select <?= !empty($errors['program']) ? 'is-invalid' : '' ?>" 
                                            id="program" name="program" required>
                                        <option value="">Select Program</option>
                                        <option value="CS" <?= $program === 'CS' ? 'selected' : '' ?>>Computer Science</option>
                                        <option value="IT" <?= $program === 'IT' ? 'selected' : '' ?>>Information Technology</option>
                                        <option value="SE" <?= $program === 'SE' ? 'selected' : '' ?>>Software Engineering</option>
                                        <option value="CE" <?= $program === 'CE' ? 'selected' : '' ?>>Computer Engineering</option>
                                        <option value="CY" <?= $program === 'CY' ? 'selected' : '' ?>>Cybersecurity</option>
                                    </select>
                                    <?php if (!empty($errors['program'])): ?>
                                        <div class="invalid-feedback">
                                            <?= $errors['program'] ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="admissionDate" class="form-label">Admission Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control <?= !empty($errors['admission_date']) ? 'is-invalid' : '' ?>" 
                                           id="admissionDate" name="admission_date" value="<?= htmlspecialchars($admissionDate) ?>" required>
                                    <?php if (!empty($errors['admission_date'])): ?>
                                        <div class="invalid-feedback">
                                            <?= $errors['admission_date'] ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                    <select class="form-select <?= !empty($errors['status']) ? 'is-invalid' : '' ?>" 
                                            id="status" name="status" required>
                                        <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Active</option>
                                        <option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                        <option value="suspended" <?= $status === 'suspended' ? 'selected' : '' ?>>Suspended</option>
                                        <option value="graduated" <?= $status === 'graduated' ? 'selected' : '' ?>>Graduated</option>
                                    </select>
                                    <?php if (!empty($errors['status'])): ?>
                                        <div class="invalid-feedback">
                                            <?= $errors['status'] ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="col-12">
                                    <label for="address" class="form-label">Address</label>
                                    <textarea class="form-control <?= !empty($errors['address']) ? 'is-invalid' : '' ?>" 
                                              id="address" name="address" rows="2"><?= htmlspecialchars($address) ?></textarea>
                                    <?php if (!empty($errors['address'])): ?>
                                        <div class="invalid-feedback">
                                            <?= $errors['address'] ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Account Information -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Account Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control <?= !empty($errors['email']) ? 'is-invalid' : '' ?>" 
                                           id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
                                    <?php if (!empty($errors['email'])): ?>
                                        <div class="invalid-feedback">
                                            <?= $errors['email'] ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="form-text">This will be used for login and notifications</div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control <?= !empty($errors['phone']) ? 'is-invalid' : '' ?>" 
                                           id="phone" name="phone" value="<?= htmlspecialchars($phone) ?>">
                                    <?php if (!empty($errors['phone'])): ?>
                                        <div class="invalid-feedback">
                                            <?= $errors['phone'] ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="form-text">Format: +1234567890</div>
                                </div>
                                
                                <?php if (!$isEdit): ?>
                                    <div class="col-md-6">
                                        <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                        <input type="password" class="form-control <?= !empty($errors['password']) ? 'is-invalid' : '' ?>" 
                                               id="password" name="password" required>
                                        <?php if (!empty($errors['password'])): ?>
                                            <div class="invalid-feedback">
                                                <?= $errors['password'] ?>
                                            </div>
                                        <?php endif; ?>
                                        <div class="form-text">At least 8 characters long</div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="confirmPassword" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                        <input type="password" class="form-control <?= !empty($errors['confirm_password']) ? 'is-invalid' : '' ?>" 
                                               id="confirmPassword" name="confirm_password" required>
                                        <?php if (!empty($errors['confirm_password'])): ?>
                                            <div class="invalid-feedback">
                                                <?= $errors['confirm_password'] ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="col-12">
                                        <div class="alert alert-info mb-0">
                                            <i class="bi bi-info-circle me-2"></i>
                                            To change the password, use the "Reset Password" feature from the student's profile.
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Emergency Contact -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Emergency Contact</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="emergencyName" class="form-label">Contact Name</label>
                                    <input type="text" class="form-control" id="emergencyName" name="emergency_contact_name" 
                                           value="<?= htmlspecialchars($student['emergency_contact_name'] ?? '') ?>">
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="emergencyRelation" class="form-label">Relationship</label>
                                    <input type="text" class="form-control" id="emergencyRelation" name="emergency_contact_relation" 
                                           value="<?= htmlspecialchars($student['emergency_contact_relation'] ?? '') ?>">
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="emergencyPhone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="emergencyPhone" name="emergency_contact_phone" 
                                           value="<?= htmlspecialchars($student['emergency_contact_phone'] ?? '') ?>">
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="emergencyEmail" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="emergencyEmail" name="emergency_contact_email" 
                                           value="<?= htmlspecialchars($student['emergency_contact_email'] ?? '') ?>">
                                </div>
                                
                                <div class="col-12">
                                    <label for="emergencyAddress" class="form-label">Address</label>
                                    <textarea class="form-control" id="emergencyAddress" name="emergency_contact_address" 
                                              rows="2"><?= htmlspecialchars($student['emergency_contact_address'] ?? '') ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Documents -->
                    <div class="card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Documents</h5>
                            <button type="button" class="btn btn-sm btn-outline-primary" id="addDocumentBtn">
                                <i class="bi bi-plus-lg"></i> Add Document
                            </button>
                        </div>
                        <div class="card-body">
                            <div id="documentsContainer">
                                <?php if (!empty($student['documents'])): ?>
                                    <?php foreach ($student['documents'] as $index => $document): ?>
                                        <div class="document-item mb-3">
                                            <div class="row g-2">
                                                <div class="col-md-5">
                                                    <input type="text" class="form-control" name="document_names[]" 
                                                           placeholder="Document Name" value="<?= htmlspecialchars($document['name']) ?>">
                                                </div>
                                                <div class="col-md-5">
                                                    <input type="file" class="form-control" name="document_files[]">
                                                    <?php if (!empty($document['file_path'])): ?>
                                                        <small class="text-muted">Current: <?= basename($document['file_path']) ?></small>
                                                        <input type="hidden" name="existing_documents[]" value="<?= $document['id'] ?>">
                                                    <?php endif; ?>
                                                </div>
                                                <div class="col-md-2">
                                                    <button type="button" class="btn btn-outline-danger w-100 remove-document">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Document Template (Hidden) -->
                            <div id="documentTemplate" class="d-none">
                                <div class="document-item mb-3">
                                    <div class="row g-2">
                                        <div class="col-md-5">
                                            <input type="text" class="form-control" name="document_names[]" 
                                                   placeholder="Document Name">
                                        </div>
                                        <div class="col-md-5">
                                            <input type="file" class="form-control" name="document_files[]">
                                        </div>
                                        <div class="col-md-2">
                                            <button type="button" class="btn btn-outline-danger w-100 remove-document">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="d-flex justify-content-between">
                        <a href="/admin/students" class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg"></i> Cancel
                        </a>
                        <div>
                            <button type="submit" name="save_and_new" value="1" class="btn btn-outline-primary">
                                <i class="bi bi-save"></i> Save & New
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Save Changes
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
// Add JavaScript for form validation and dynamic behavior
$js = <<<JS
document.addEventListener('DOMContentLoaded', function() {
    // Generate matriculation number
    const generateMatricNoBtn = document.getElementById('generateMatricNo');
    if (generateMatricNoBtn) {
        generateMatricNoBtn.addEventListener('click', function() {
            const programSelect = document.getElementById('program');
            const program = programSelect.value;
            const year = new Date().getFullYear().toString().substr(-2);
            const random = Math.floor(1000 + Math.random() * 9000);
            
            if (program) {
                document.getElementById('matricNo').value = `${program}${year}${random}`;
            } else {
                alert('Please select a program first');
                programSelect.focus();
            }
        });
    }
    
    // Add document
    const addDocumentBtn = document.getElementById('addDocumentBtn');
    const documentsContainer = document.getElementById('documentsContainer');
    const documentTemplate = document.getElementById('documentTemplate');
    
    if (addDocumentBtn && documentsContainer && documentTemplate) {
        addDocumentBtn.addEventListener('click', function() {
            const newDocument = documentTemplate.cloneNode(true);
            newDocument.classList.remove('d-none');
            documentsContainer.appendChild(newDocument);
            
            // Add event listener to the new remove button
            const removeBtn = newDocument.querySelector('.remove-document');
            if (removeBtn) {
                removeBtn.addEventListener('click', function() {
                    newDocument.remove();
                });
            }
        });
        
        // Add event listeners to existing remove buttons
        document.querySelectorAll('.remove-document').forEach(btn => {
            btn.addEventListener('click', function() {
                this.closest('.document-item').remove();
            });
        });
    }
    
    // Form validation
    const form = document.getElementById('studentForm');
    if (form) {
        form.addEventListener('submit', function(event) {
            let isValid = true;
            const requiredFields = form.querySelectorAll('[required]');
            
            // Check required fields
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    isValid = false;
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            
            // Check email format
            const emailField = document.getElementById('email');
            if (emailField && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailField.value)) {
                emailField.classList.add('is-invalid');
                isValid = false;
            }
            
            // Check password match
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('confirmPassword');
            
            if (password && confirmPassword && password.value !== confirmPassword.value) {
                confirmPassword.classList.add('is-invalid');
                document.getElementById('confirmPasswordFeedback').textContent = 'Passwords do not match';
                isValid = false;
            }
            
            if (!isValid) {
                event.preventDefault();
                event.stopPropagation();
                
                // Scroll to first invalid field
                const firstInvalid = form.querySelector('.is-invalid');
                if (firstInvalid) {
                    firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });
    }
    
    // Initialize date pickers
    const datePickers = ['#dateOfBirth', '#admissionDate'];
    datePickers.forEach(selector => {
        const el = document.querySelector(selector);
        if (el) {
            // Set max date to today
            el.max = new Date().toISOString().split('T')[0];
        }
    });
    
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    const tooltipList = tooltipTriggerList.map(tooltipTriggerEl => {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
JS;

// Add the JavaScript to the page
$this->registerJs($js);
?>
