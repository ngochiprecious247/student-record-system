<?php
/**
 * Reset Password Modal
 * 
 * @var array $student Student data
 */
?>

<div class="modal fade" id="resetPasswordModal" tabindex="-1" aria-labelledby="resetPasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="resetPasswordForm" action="/admin/students/<?= $student['id'] ?>/reset-password" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="resetPasswordModalLabel">Reset Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="_token" value="<?= $this->getCsrfToken() ?>">
                    
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        A new password will be generated and sent to the student's email address.
                    </div>
                    
                    <div class="mb-3">
                        <label for="notifyStudent" class="form-check">
                            <input class="form-check-input" type="checkbox" id="notifyStudent" name="notify_student" checked>
                            <span class="form-check-label">Send password reset email to student</span>
                        </label>
                    </div>
                    
                    <div id="passwordOptions" class="d-none">
                        <div class="mb-3">
                            <label for="newPassword" class="form-label">New Password</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="newPassword" name="new_password" readonly>
                                <button class="btn btn-outline-secondary" type="button" id="copyPassword">
                                    <i class="bi bi-clipboard"></i>
                                </button>
                                <button class="btn btn-outline-secondary" type="button" id="generatePassword">
                                    <i class="bi bi-arrow-repeat"></i>
                                </button>
                            </div>
                            <div class="form-text">Copy this password and provide it to the student securely.</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="resetPasswordBtn">
                        <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                        Reset Password
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('resetPasswordForm');
    const notifyCheckbox = document.getElementById('notifyStudent');
    const passwordOptions = document.getElementById('passwordOptions');
    const newPasswordInput = document.getElementById('newPassword');
    const generateBtn = document.getElementById('generatePassword');
    const copyBtn = document.getElementById('copyPassword');
    const submitBtn = document.getElementById('resetPasswordBtn');
    
    // Toggle password options based on notify checkbox
    notifyCheckbox.addEventListener('change', function() {
        passwordOptions.classList.toggle('d-none', this.checked);
    });
    
    // Generate a random password
    function generatePassword() {
        const length = 12;
        const charset = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()';
        let password = '';
        
        // Ensure at least one of each character type
        const requirements = [
            'abcdefghijklmnopqrstuvwxyz',
            'ABCDEFGHIJKLMNOPQRSTUVWXYZ',
            '0123456789',
            '!@#$%^&*()'
        ];
        
        // Add one character from each requirement
        requirements.forEach(charset => {
            password += charset.charAt(Math.floor(Math.random() * charset.length));
        });
        
        // Fill the rest randomly
        for (let i = password.length; i < length; i++) {
            password += charset.charAt(Math.floor(Math.random() * charset.length));
        }
        
        // Shuffle the password
        password = password.split('').sort(() => 0.5 - Math.random()).join('');
        
        return password;
    }
    
    // Handle generate password button
    generateBtn.addEventListener('click', function() {
        newPasswordInput.value = generatePassword();
    });
    
    // Handle copy to clipboard
    copyBtn.addEventListener('click', function() {
        newPasswordInput.select();
        document.execCommand('copy');
        
        // Show tooltip
        const tooltip = new bootstrap.Tooltip(copyBtn, {
            title: 'Copied!',
            trigger: 'manual'
        });
        
        tooltip.show();
        
        // Hide tooltip after 1.5 seconds
        setTimeout(() => {
            tooltip.hide();
            tooltip.dispose();
        }, 1500);
    });
    
    // Handle form submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Show loading state
        const spinner = submitBtn.querySelector('.spinner-border');
        const buttonText = submitBtn.querySelector('span:not(.spinner-border)');
        
        submitBtn.disabled = true;
        spinner.classList.remove('d-none');
        buttonText.textContent = ' Resetting...';
        
        // Submit form via AJAX
        fetch(form.action, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: new URLSearchParams(new FormData(form))
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show success message
                const alert = document.createElement('div');
                alert.className = 'alert alert-success';
                alert.role = 'alert';
                alert.innerHTML = `
                    <i class="bi bi-check-circle me-2"></i>
                    ${data.message || 'Password has been reset successfully.'}
                `;
                
                // Insert alert before form
                form.insertBefore(alert, form.firstChild);
                
                // Close modal after 2 seconds
                setTimeout(() => {
                    const modal = bootstrap.Modal.getInstance(document.getElementById('resetPasswordModal'));
                    modal.hide();
                    
                    // Remove alert after modal is hidden
                    alert.remove();
                }, 2000);
            } else {
                // Show error message
                const alert = document.createElement('div');
                alert.className = 'alert alert-danger';
                alert.role = 'alert';
                alert.innerHTML = `
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    ${data.message || 'An error occurred while resetting the password.'}
                `;
                
                // Insert alert before form
                form.insertBefore(alert, form.firstChild);
                
                // Remove alert after 5 seconds
                setTimeout(() => {
                    alert.remove();
                }, 5000);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            
            // Show error message
            const alert = document.createElement('div');
            alert.className = 'alert alert-danger';
            alert.role = 'alert';
            alert.innerHTML = `
                <i class="bi bi-exclamation-triangle me-2"></i>
                An error occurred. Please try again.
            `;
            
            // Insert alert before form
            form.insertBefore(alert, form.firstChild);
            
            // Remove alert after 5 seconds
            setTimeout(() => {
                alert.remove();
            }, 5000);
        })
        .finally(() => {
            // Reset button state
            submitBtn.disabled = false;
            spinner.classList.add('d-none');
            buttonText.textContent = 'Reset Password';
        });
    });
    
    // Generate initial password
    if (!notifyCheckbox.checked) {
        newPasswordInput.value = generatePassword();
        passwordOptions.classList.remove('d-none');
    }
});
</script>
