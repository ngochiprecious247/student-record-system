<?php
/**
 * Print Options Modal
 * 
 * @var array $student Student data
 */
?>

<div class="modal fade" id="printModal" tabindex="-1" aria-labelledby="printModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="printModalLabel">Print Options</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="list-group">
                    <a href="/admin/students/<?= $student['id'] ?>/print/profile" 
                       target="_blank" 
                       class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                        <div>
                            <i class="bi bi-person-vcard me-2"></i>
                            <span>Student Profile</span>
                        </div>
                        <i class="bi bi-box-arrow-up-right text-muted"></i>
                    </a>
                    
                    <a href="/admin/students/<?= $student['id'] ?>/print/transcript" 
                       target="_blank" 
                       class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                        <div>
                            <i class="bi bi-file-text me-2"></i>
                            <span>Academic Transcript</span>
                        </div>
                        <i class="bi bi-box-arrow-up-right text-muted"></i>
                    </a>
                    
                    <a href="/admin/students/<?= $student['id'] ?>/print/schedule" 
                       target="_blank" 
                       class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                        <div>
                            <i class="bi bi-calendar3 me-2"></i>
                            <span>Class Schedule</span>
                        </div>
                        <i class="bi bi-box-arrow-up-right text-muted"></i>
                    </a>
                    
                    <a href="/admin/students/<?= $student['id'] ?>/print/invoice" 
                       target="_blank" 
                       class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                        <div>
                            <i class="bi bi-receipt me-2"></i>
                            <span>Financial Invoice</span>
                        </div>
                        <i class="bi bi-box-arrow-up-right text-muted"></i>
                    </a>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
