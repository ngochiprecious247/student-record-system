<?php
/**
 * Delete Confirmation Modal
 * 
 * This modal is triggered by the confirmDelete() function in the main view
 */
?>

<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    Confirm Deletion
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex">
                    <div class="flex-shrink-0 me-3">
                        <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size: 2rem;"></i>
                    </div>
                    <div>
                        <h5>You are about to delete a student record</h5>
                        <p class="mb-0">
                            This action cannot be undone. All student data, including grades, attendance, and other records 
                            will be permanently removed from the system.
                        </p>
                        
                        <div class="alert alert-warning mt-3">
                            <div class="form-check
                                <input class="form-check-input" type="checkbox" id="confirmDelete" required>
                                <label class="form-check-label" for="confirmDelete">
                                    I understand that this action cannot be undone
                                </label>
                            </div>
                            
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" id="backupData">
                                <label class="form-check-label" for="backupData">
                                    Create a backup of this student's data before deleting
                                </label>
                            </div>
                        </div>
                        
                        <div class="form-group mt-3">
                            <label for="deletionReason" class="form-label">
                                Reason for deletion <small class="text-muted">(required)</small>
                            </label>
                            <select class="form-select" id="deletionReason" required>
                                <option value="" selected disabled>Select a reason...</option>
                                <option value="withdrawn">Student Withdrew</option>
                                <option value="duplicate">Duplicate Record</option>
                                <option value="data_error">Data Entry Error</option>
                                <option value="other">Other Reason</option>
                            </select>
                        </div>
                        
                        <div class="form-group mt-3 d-none" id="reasonOtherContainer">
                            <label for="reasonOther" class="form-label">Please specify</label>
                            <textarea class="form-control" id="reasonOther" rows="2"></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-1"></i> Cancel
                </button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn" disabled>
                    <i class="bi bi-trash me-1"></i> Delete Student
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const deleteModal = document.getElementById('deleteModal');
    const confirmDeleteCheckbox = document.getElementById('confirmDelete');
    const deletionReasonSelect = document.getElementById('deletionReason');
    const reasonOtherContainer = document.getElementById('reasonOtherContainer');
    const reasonOtherInput = document.getElementById('reasonOther');
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
    
    // Handle reason selection
    deletionReasonSelect.addEventListener('change', function() {
        reasonOtherContainer.classList.toggle('d-none', this.value !== 'other');
        updateDeleteButtonState();
    });
    
    // Handle confirm checkbox
    confirmDeleteCheckbox.addEventListener('change', updateDeleteButtonState);
    
    // Handle other reason input
    reasonOtherInput.addEventListener('input', updateDeleteButtonState);
    
    // Update delete button state
    function updateDeleteButtonState() {
        const isReasonSelected = deletionReasonSelect.value !== '';
        const isReasonValid = deletionReasonSelect.value !== 'other' || reasonOtherInput.value.trim() !== '';
        const isConfirmed = confirmDeleteCheckbox.checked;
        
        confirmDeleteBtn.disabled = !(isReasonSelected && isReasonValid && isConfirmed);
    }
    
    // Handle delete confirmation
    confirmDeleteBtn.addEventListener('click', function() {
        if (!confirmDeleteCheckbox.checked) return;
        
        const reason = deletionReasonSelect.value === 'other' 
            ? reasonOtherInput.value.trim() 
            : deletionReasonSelect.options[deletionReasonSelect.selectedIndex].text;
        
        const backupData = document.getElementById('backupData').checked;
        
        // Show loading state
        const originalText = confirmDeleteBtn.innerHTML;
        confirmDeleteBtn.disabled = true;
        confirmDeleteBtn.innerHTML = `
            <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
            Deleting...
        `;
        
        // Submit deletion request
        fetch(`/admin/students/delete/${window.currentStudentId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '<?= $this->getCsrfToken() ?>'
            },
            body: JSON.stringify({
                reason: reason,
                backup: backupData
            })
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
                    Student record has been deleted successfully.
                `;
                
                // Insert alert before content
                const content = document.querySelector('.container-fluid.py-4');
                content.parentNode.insertBefore(alert, content);
                
                // Redirect to students list after 1.5 seconds
                setTimeout(() => {
                    window.location.href = '/admin/students';
                }, 1500);
            } else {
                throw new Error(data.message || 'Failed to delete student');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            
            // Show error message
            const modalBody = deleteModal.querySelector('.modal-body');
            const existingAlert = modalBody.querySelector('.alert-danger');
            
            if (!existingAlert) {
                const alert = document.createElement('div');
                alert.className = 'alert alert-danger mt-3';
                alert.role = 'alert';
                alert.innerHTML = `
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    ${error.message || 'An error occurred while deleting the student record.'}
                `;
                
                modalBody.appendChild(alert);
                
                // Re-enable delete button
                confirmDeleteBtn.disabled = false;
                confirmDeleteBtn.innerHTML = originalText;
            }
        });
    });
    
    // Store the current student ID when the delete function is called
    window.confirmDelete = function(studentId, studentName) {
        window.currentStudentId = studentId;
        
        // Update modal title and content
        const modalTitle = deleteModal.querySelector('.modal-body h5');
        modalTitle.textContent = `You are about to delete ${studentName}'s record`;
        
        // Reset form
        deleteModal.querySelector('form')?.reset();
        reasonOtherContainer.classList.add('d-none');
        confirmDeleteBtn.disabled = true;
        
        // Remove any existing alerts
        const existingAlert = deleteModal.querySelector('.alert-danger');
        if (existingAlert) {
            existingAlert.remove();
        }
        
        // Show modal
        const modal = new bootstrap.Modal(deleteModal);
        modal.show();
    };
});
</script>
