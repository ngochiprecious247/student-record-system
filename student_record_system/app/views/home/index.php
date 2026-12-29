<?php
// [OO-Design] Home Page View
/**
 * @var string $title
 * @var string $description
 */
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 text-center">
            <div class="mb-5">
                <i class="bi bi-mortarboard display-1 text-primary"></i>
                <h1 class="display-4 fw-bold mb-3"><?= htmlspecialchars($title) ?></h1>
                <p class="lead text-muted mb-4"><?= htmlspecialchars($description) ?></p>
                
                <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
                    <a href="/login" class="btn btn-primary btn-lg px-4 gap-3">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Login
                    </a>
                    <a href="#features" class="btn btn-outline-secondary btn-lg px-4">
                        <i class="bi bi-info-circle me-2"></i>Learn More
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div id="features" class="row g-4 py-5">
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                        <i class="bi bi-people fs-3 text-primary"></i>
                    </div>
                    <h3 class="h5">Student Management</h3>
                    <p class="text-muted mb-0">Easily manage student records, enrollments, and academic progress in one centralized system.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                        <i class="bi bi-clipboard-data fs-3 text-success"></i>
                    </div>
                    <h3 class="h5">Grade Tracking</h3>
                    <p class="text-muted mb-0">Track and manage student grades, assignments, and academic performance with ease.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                        <i class="bi bi-graph-up fs-3 text-info"></i>
                    </div>
                    <h3 class="h5">Analytics & Reports</h3>
                    <p class="text-muted mb-0">Generate detailed reports and gain insights into student and class performance.</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Call to Action -->
    <div class="row py-5">
        <div class="col-12 text-center">
            <h2 class="h3 mb-4">Ready to get started?</h2>
            <p class="lead text-muted mb-4">Join thousands of educational institutions managing their academic records with our platform.</p>
            <a href="/login" class="btn btn-primary btn-lg px-5">
                <i class="bi bi-arrow-right-circle me-2"></i>Get Started
            </a>
        </div>
    </div>
</div>
