<?php
include __DIR__ . "/../db.php";
$nav_username = $_SESSION['username'] ?? '';
$nav_pfp_file = __DIR__ . "/../assets/pfp/" . $nav_username . ".png";
$nav_has_pfp = file_exists($nav_pfp_file);
$nav_pfp_web = "/ojt_dtr/assets/pfp/" . $nav_username . ".png";

$nav_acc_sql = "SELECT full_name FROM accounts WHERE username = '$nav_username'";
$nav_acc_res = mysqli_query($conn, $nav_acc_sql);
$nav_acc = mysqli_fetch_assoc($nav_acc_res);
$nav_full = trim($nav_acc['full_name'] ?? '');
$nav_first = $nav_full ? explode(' ', $nav_full)[0] : $nav_username;
$nav_display = $nav_full ?: $nav_username;
?>
<link rel="stylesheet" href="../../assets/css/nav.css?v=
<?= filemtime('../../assets/css/nav.css'); ?>">

<nav class="navbar bg-light border-bottom border-body" data-bs-theme="light">
    
    <div class="container-fluid d-flex align-items-center justify-content-between">

    <!-- LEFT -->
    <div class="d-flex align-items-center gap-2">
        <button class="sidebar-toggle" id="sidebarToggle"><i class="bi bi-layout-sidebar"></i></button>
        <a href="/ojt_dtr/page/main_/dashboard.php" class="navbar-brand mb-0">OJT Portal</a>
    </div>

    <!-- CENTER (empty placeholder to keep layout balanced) -->
    <div style="flex: 1;"></div>

    <!-- RIGHT -->
    <div class="d-flex align-items-center gap-2">
        <?php if(!empty($show_search)): ?>
        <div class="input-group" style="width: 220px;">
            <input type="search" id="myInput" class="form-control" placeholder="Search" 
                   aria-label="Search" autocomplete="off" oninput="myFunction()">
            <button class="btn custom-search-btn" type="button">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </div>
        <?php endif; ?>
        <button class="avatar-btn" id="offcanvasToggle" data-bs-toggle="offcanvas" data-bs-target="#offcanvasDarkNavbar">
            <?php if($nav_has_pfp): ?>
                <img src="<?= $nav_pfp_web ?>?v=<?= filemtime($nav_pfp_file) ?>" 
                     style="width:32px;height:32px;border-radius:50%;object-fit:cover;border:2px solid #fff;">
            <?php else: ?>
                <span class="avatar-circle"><?= strtoupper(substr($nav_username, 0, 1)) ?></span>
            <?php endif; ?>
            <span class="avatar-name"><?= htmlspecialchars($nav_first) ?></span>
            <i class="fa-solid fa-chevron-down avatar-chevron"></i>
        </button>
    </div>

</div>

    <div class="offcanvas offcanvas-end custom-offcanvas" tabindex="-1" id="offcanvasDarkNavbar">
        <div class="offcanvas-header">
            <div class="offcanvas-profile">
                <div class="offcanvas-avatar">
                    <?php if($nav_has_pfp): ?>
                        <img src="<?= $nav_pfp_web ?>?v=<?= filemtime($nav_pfp_file) ?>" 
                             style="width:100%;height:100%;border-radius:50%;object-fit:cover;">
                    <?php else: ?>
                        <?= strtoupper(substr($nav_username, 0, 1)) ?>
                    <?php endif; ?>
                </div>
                <div class="offcanvas-info">
                    <a href="/ojt_dtr/page/main_/profile.php" class="offcanvas-name"><?= htmlspecialchars($nav_display) ?></a>
                    <span class="offcanvas-role">
                        <?php if($_SESSION['role'] === 'admin'){ ?>
                        <i class="fa-solid fa-shield-halved"></i> Admin
                        <?php } else { ?>
                        <i class="fa-solid fa-user"></i> User
                        <?php } ?>
                    </span>
                </div>
            </div>
            <button type="button" class="offcanvas-close-btn" data-bs-dismiss="offcanvas">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <hr class="offcanvas-divider">

        <div class="offcanvas-body">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="offcanvas-link" href="dashboard.php">
                        <i class="fa-solid fa-house"></i> Home Page
                    </a>
                </li>
                <?php $role = $_SESSION['role'];
                if($role === 'admin'){ ?>
                <li class="nav-item">
                    <a class="offcanvas-link" href="/ojt_dtr/page/main_/addstudent.php">
                        <i class="fa-solid fa-user-plus"></i> Add Student
                    </a>
                </li>
                <?php } ?>
            </ul>

            <div class="offcanvas-bottom">
                <a href="/ojt_dtr/page/logout.php" class="offcanvas-logout">
                    <i class="fa-solid fa-right-from-bracket"></i> Log Out
                </a>
            </div>
        </div>
    </div>

<!-- claude script -->
<script>
    const sidebarToggle = document.getElementById("sidebarToggle");

// Restore collapsed state on page load
window.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.querySelector('.sidenav');
    if (!sidebar) return;

    const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
    if (isCollapsed) {
        sidebar.classList.add('collapsed');
        document.querySelectorAll('.maincontainer').forEach(container => {
            container.style.marginLeft = '47px';
        });
    }

    // your existing table code below...
    var table = document.getElementById("myTable");
    if (!table) return;
    var tr = Array.from(table.rows).slice(1);
    originalRows = tr.filter(r => r.id !== "noResults");
});

sidebarToggle.addEventListener('click', () => {
    const sidebar = document.querySelector('.sidenav');
    sidebar.classList.toggle('collapsed');
    const isCollapsed = sidebar.classList.contains('collapsed');
    
    // Save state to localStorage
    localStorage.setItem('sidebarCollapsed', isCollapsed);
    
    document.querySelectorAll('.maincontainer').forEach(container => {
        container.style.marginLeft = isCollapsed ? '47px' : '160px';
    });
});
</script>
</nav>