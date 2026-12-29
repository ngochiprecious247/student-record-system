<?php
/**
 * Academic Summary Card
 * 
 * @var array $student Student data
 * @var float $gpa Student's current GPA
 */

// Calculate academic standing
$academicStanding = 'Good';
if ($gpa >= 3.5) {
    $academicStanding = 'Excellent';
} elseif ($gpa >= 2.0) {
    $academicStanding = 'Good';
} elseif ($gpa >= 1.5) {
    $academicStanding = 'Warning';
} else {
    $academicStanding = 'Probation';
}
?>

<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Academic Summary</h5>
    </div>
    <div class="card-body">
        <div class="row text-center">
            <!-- GPA -->
            <div class="col-md-3 mb-3 mb-md-0">
                <div class="h2 mb-1 text-primary"><?= number_format($gpa, 2) ?></div>
                <div class="text-muted">Cumulative GPA</div>
                <small class="text-muted">/ 4.0 scale</small>
            </div>
            
            <!-- Credits -->
            <div class="col-md-3 mb-3 mb-md-0">
                <div class="h2 mb-1 text-success"><?= $student['total_credits_earned'] ?? 0 ?></div>
                <div class="text-muted">Credits Earned</div>
                <small class="text-muted">of <?= $student['total_credits_required'] ?? 120 ?> required</small>
            </div>
            
            <!-- Academic Standing -->
            <div class="col-md-3 mb-3 mb-md-0">
                <div class="h2 mb-1">
                    <span class="badge bg-<?= $this->getAcademicStandingClass($academicStanding) ?> px-3 py-2">
                        <?= $academicStanding ?>
                    </span>
                </div>
                <div class="text-muted">Academic Standing</div>
            </div>
            
            <!-- Program -->
            <div class="col-md-3">
                <div class="h2 mb-1">
                    <i class="bi bi-mortarboard text-info"></i>
                </div>
                <div class="text-muted">
                    <?= htmlspecialchars($student['program'] ?? 'Undeclared') ?>
                </div>
                <small class="text-muted">Program</small>
            </div>
        </div>
        
        <!-- Progress Bar -->
        <?php if (isset($student['total_credits_required']) && $student['total_credits_required'] > 0): ?>
            <?php 
            $progress = min(100, (($student['total_credits_earned'] ?? 0) / $student['total_credits_required']) * 100);
            $progressClass = 'bg-success';
            if ($progress < 25) $progressClass = 'bg-danger';
            elseif ($progress < 50) $progressClass = 'bg-warning';
            elseif ($progress < 75) $progressClass = 'bg-info';
            ?>
            <div class="mt-4">
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted small">Degree Progress</span>
                    <span class="text-muted small"><?= round($progress) ?>%</span>
                </div>
                <div class="progress" style="height: 8px;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated <?= $progressClass ?>" 
                         role="progressbar" 
                         style="width: <?= $progress ?>%" 
                         aria-valuenow="<?= $progress ?>" 
                         aria-valuemin="0" 
                         aria-valuemax="100">
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
