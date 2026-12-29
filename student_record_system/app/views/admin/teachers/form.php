<?php
/**
 * Teacher Form View
 * 
 * Used for both adding a new teacher and editing an existing one.
 * 
 * @var array $teacher Teacher data (for edit) or empty array (for add)
 * @var array $errors Validation errors
 * @var string $action Form action URL
 * @var string $title Form title
 */

// Set default values
$id = $teacher['id'] ?? '';
$employeeId = $teacher['employee_id'] ?? '';
$username = $teacher['username'] ?? '';
$email = $teacher['email'] ?? '';
$firstName = $teacher['first_name'] ?? '';
$lastName = $teacher['last_name'] ?? '';
$fullName = $teacher['full_name'] ?? '';
$dateOfBirth = $teacher['date_of_birth'] ?? '';
$gender = $teacher['gender'] ?? '';
$phone = $teacher['phone'] ?? '';
$address = $teacher['address'] ?? '';
$qualification = $teacher['qualification'] ?? '';
$department = $teacher['department'] ?? '';
$hireDate = $teacher['hire_date'] ?? date('Y-m-d');
$status = $teacher['status'] ?? 'active';

// Determine if this is an edit
$isEdit = !empty($id);
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <h1 class="h2"><?= $title ?></h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="/admin/teachers" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Teachers
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-body">
                <?php if (!empty($errors['general'])): ?>
                    <div class="alert alert-danger">
                        <?= $errors['general'] ?>
                    </div>
                <?php endif; ?>
                
                <form id="teacherForm" method="post" action="<?= $action ?>" enctype="multipart/form-data">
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
                                    <label for="fullName" class="form-label">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control <?= !empty($errors['full_name']) ? 'is-invalid' : '' ?>" 
                                           id="fullName" name="full_name" value="<?= htmlspecialchars($fullName) ?>" required>
                                    <?php if (!empty($errors['full_name'])): ?>
                                        <div class="invalid-feedback">
                                            <?= $errors['full_name'] ?>
                                        </div>
                                    <?php endif; ?>
                                    <small class="form-text text-muted">Full name as it should appear on official documents</small>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="gender" class="form-label">Gender <span class="text-danger">*</span></label>
                                    <select class="form-select <?= !empty($errors['gender']) ? 'is-invalid' : '' ?>" 
                                            id="gender" name="gender" required>
                                        <option value="">Select Gender</option>
                                        <option value="Male" <?= $gender === 'Male' ? 'selected' : '' ?>>Male</option>
                                        <option value="Female" <?= $gender === 'Female' ? 'selected' : '' ?>>Female</option>
                                        <option value="Other" <?= $gender === 'Other' ? 'selected' : '' ?>>Other</option>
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
                                           id="dateOfBirth" name="date_of_birth" value="<?= htmlspecialchars($dateOfBirth) ?>" 
                                           max="<?= date('Y-m-d', strtotime('-18 years')) ?>" required>
                                    <?php if (!empty($errors['date_of_birth'])): ?>
                                        <div class="invalid-feedback">
                                            <?= $errors['date_of_birth'] ?>
                                        </div>
                                    <?php endif; ?>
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
                    
                    <!-- Professional Information -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Professional Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="employeeId" class="form-label">Employee ID <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="text" class="form-control <?= !empty($errors['employee_id']) ? 'is-invalid' : '' ?>" 
                                               id="employeeId" name="employee_id" value="<?= htmlspecialchars($employeeId) ?>" 
                                               <?= $isEdit ? 'readonly' : '' ?> required>
                                        <?php if (!$isEdit): ?>
                                            <button class="btn btn-outline-secondary" type="button" id="generateEmployeeId">
                                                Generate
                                            </button>
                                        <?php endif; ?>
                                        <?php if (!empty($errors['employee_id'])): ?>
                                            <div class="invalid-feedback">
                                                <?= $errors['employee_id'] ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="department" class="form-label">Department <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control <?= !empty($errors['department']) ? 'is-invalid' : '' ?>" 
                                           id="department" name="department" value="<?= htmlspecialchars($department) ?>" required>
                                    <?php if (!empty($errors['department'])): ?>
                                        <div class="invalid-feedback">
                                            <?= $errors['department'] ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="qualification" class="form-label">Highest Qualification</label>
                                    <input type="text" class="form-control <?= !empty($errors['qualification']) ? 'is-invalid' : '' ?>" 
                                           id="qualification" name="qualification" value="<?= htmlspecialchars($qualification) ?>">
                                    <?php if (!empty($errors['qualification'])): ?>
                                        <div class="invalid-feedback">
                                            <?= $errors['qualification'] ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="hireDate" class="form-label">Hire Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control <?= !empty($errors['hire_date']) ? 'is-invalid' : '' ?>" 
                                           id="hireDate" name="hire_date" value="<?= htmlspecialchars($hireDate) ?>" 
                                           max="<?= date('Y-m-d') ?>" required>
                                    <?php if (!empty($errors['hire_date'])): ?>
                                        <div class="invalid-feedback">
                                            <?= $errors['hire_date'] ?>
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
                                    <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control <?= !empty($errors['username']) ? 'is-invalid' : '' ?>" 
                                           id="username" name="username" value="<?= htmlspecialchars($username) ?>" required>
                                    <?php if (!empty($errors['username'])): ?>
                                        <div class="invalid-feedback">
                                            <?= $errors['username'] ?>
                                        </div>
                                    <?php endif; ?>
                                    <small class="form-text text-muted">Used for logging in to the system</small>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control <?= !empty($errors['email']) ? 'is-invalid' : '' ?>" 
                                           id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
                                    <?php if (!empty($errors['email'])): ?>
                                        <div class="invalid-feedback">
                                            <?= $errors['email'] ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="password" class="form-label">
                                        <?= $isEdit ? 'New ' : '' ?>Password <?= $isEdit ? '' : '<span class="text-danger">*</span>' ?>
                                    </label>
                                    <input type="password" class="form-control <?= !empty($errors['password']) ? 'is-invalid' : '' ?>" 
                                           id="password" name="password" <?= $isEdit ? '' : 'required' ?>>
                                    <?php if (!empty($errors['password'])): ?>
                                        <div class="invalid-feedback">
                                            <?= $errors['password'] ?>
                                        </div>
                                    <?php endif; ?>
                                    <small class="form-text text-muted">
                                        <?= $isEdit ? 'Leave blank to keep current password' : 'Minimum 8 characters' ?>
                                    </small>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                    <select class="form-select" id="status" name="status" required>
                                        <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Active</option>
                                        <option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="/admin/teachers" class="btn btn-secondary me-md-2">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <?= $isEdit ? 'Update Teacher' : 'Add Teacher' ?>
                        </button>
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
    // Generate employee ID
    const generateEmployeeIdBtn = document.getElementById('generateEmployeeId');
    if (generateEmployeeIdBtn) {
        generateEmployeeIdBtn.addEventListener('click', function() {
            // Generate a random 6-digit number
            const randomId = 'TCH' + Math.floor(100000 + Math.random() * 900000);
            document.getElementById('employeeId').value = randomId;
        });
    }
    
    // Auto-fill full name if first and last name are provided
    const firstNameInput = document.getElementById('firstName');
    const lastNameInput = document.getElementById('lastName');
    const fullNameInput = document.getElementById('fullName');
    
    function updateFullName() {
        const firstName = firstNameInput.value.trim();
        const lastName = lastNameInput.value.trim();
        
        if (firstName && lastName) {
            fullNameInput.value = `${firstName} ${lastName}`;
        } else if (firstName) {
            fullNameInput.value = firstName;
        } else if (lastName) {
            fullNameInput.value = lastName;
        } else {
            fullNameInput.value = '';
        }
    }
    
    if (firstNameInput && lastNameInput && fullNameInput) {
        firstNameInput.addEventListener('input', updateFullName);
        lastNameInput.addEventListener('input', updateFullName);
    }
    
    // Form validation
    const form = document.getElementById('teacherForm');
    if (form) {
        form.addEventListener('submit', function(event) {
            let isValid = true;
            const requiredFields = form.querySelectorAll('[required]');
            
            // Check required fields
            requiredFields.forEach(function(field) {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    isValid = false;
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            
            // Validate email format
            const emailInput = document.getElementById('email');
            if (emailInput && emailInput.value) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(emailInput.value)) {
                    emailInput.classList.add('is-invalid');
                    isValid = false;
                }
            }
            
            if (!isValid) {
                event.preventDefault();
                event.stopPropagation();
            }
            
            form.classList.add('was-validated');
        }, false);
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
