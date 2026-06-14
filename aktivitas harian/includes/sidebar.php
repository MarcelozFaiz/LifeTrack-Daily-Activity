<div class="bg-dark text-white shadow-lg" id="sidebar-wrapper" style="min-width: 260px; max-width: 260px; min-height: 100vh; display: flex; flex-direction: column;">
            
    <div class="sidebar-heading text-center py-4 fs-4 fw-bold border-bottom border-secondary">
        <i class="bi bi-activity text-primary"></i> LifeTrack
    </div>
    
    <div class="list-group list-group-flush my-3 flex-grow-1 px-2">
        <a href="dashboard.php" class="list-group-item list-group-item-action bg-transparent text-white border-0 rounded my-1 p-3 sidebar-link">
            <i class="bi bi-house-door me-3 fs-5"></i> Dashboard
        </a>
        <a href="tasks.php" class="list-group-item list-group-item-action bg-transparent text-white border-0 rounded my-1 p-3 sidebar-link">
            <i class="bi bi-list-check me-3 fs-5"></i> Activities
        </a>
        <a href="finances.php" class="list-group-item list-group-item-action bg-transparent text-white border-0 rounded my-1 p-3 sidebar-link">
            <i class="bi bi-wallet2 me-3 fs-5"></i> Keuangan
        </a>
        <a href="diary.php" class="list-group-item list-group-item-action bg-transparent text-white border-0 rounded my-1 p-3 sidebar-link">
            <i class="bi bi-journal-text me-3 fs-5"></i> Diary Activity
        </a>
    </div>
    
    <div class="p-3 mt-auto border-top border-secondary">
        <a href="../actions/auth_process.php?action=logout" class="btn btn-outline-danger w-100 fw-bold">
            <i class="bi bi-box-arrow-right me-2"></i> Logout
        </a>
    </div>
</div>

<div id="page-content-wrapper" class="w-100" style="overflow-x: hidden;">
    
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm px-4 py-3 d-md-none">
        <div class="container-fluid">
            <button class="btn btn-primary rounded-pill" id="sidebarToggle">
                <i class="bi bi-list"></i> Menu
            </button>
        </div>
    </nav>
    
    <div class="container-fluid p-4">