<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/dashboard') !== false ? 'active' : '' ?>" 
                   href="/admin/dashboard">
                    <i class="bi bi-speedometer2 me-2"></i>
                    Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/students') !== false ? 'active' : '' ?>" 
                   href="/admin/students">
                    <i class="bi bi-people me-2"></i>
                    Students
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/teachers') !== false ? 'active' : '' ?>" 
                   href="/admin/teachers">
                    <i class="bi bi-person-badge me-2"></i>
                    Teachers
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/courses') !== false ? 'active' : '' ?>" 
                   href="/admin/courses">
                    <i class="bi bi-book me-2"></i>
                    Courses
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/enrollments') !== false ? 'active' : '' ?>" 
                   href="/admin/enrollments">
                    <i class="bi bi-journal-check me-2"></i>
                    Enrollments
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/assessments') !== false ? 'active' : '' ?>" 
                   href="/admin/assessments">
                    <i class="bi bi-clipboard-data me-2"></i>
                    Assessments
                </a>
            </li>
        </ul>

        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
            <span>Reports</span>
        </h6>
        <ul class="nav flex-column mb-2">
            <li class="nav-item">
                <a class="nav-link" href="/admin/reports/student-grades">
                    <i class="bi bi-file-earmark-bar-graph me-2"></i>
                    Student Grades
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/admin/reports/attendance">
                    <i class="bi bi-calendar-check me-2"></i>
                    Attendance
                </a>
            </li>
        </ul>
    </div>
</nav>
