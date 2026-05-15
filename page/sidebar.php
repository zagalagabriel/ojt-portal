<link rel="stylesheet" href="../../assets/css/sidebar.css?v=
<?= filemtime('../../assets/css/sidebar.css'); ?>">

<?php $current_page = basename($_SERVER['PHP_SELF']); ?>
<div class="sidenav">
  <script>
    if (localStorage.getItem('sidebarCollapsed') === 'true') {
        document.currentScript.parentElement.classList.add('collapsed');
    }
  </script>
  <a href="../../page/main_/dashboard.php"
  class="<?= $current_page === 'dashboard.php' ? 'active' : '' ?>">
  <i class="fa-solid fa-house"></i>Home</a>

  <a href="../../page/main_/homepage.php"
  class="<?= $current_page === 'homepage.php' ? 'active' : '' ?>">
  <i class="fa-solid fa-address-book"></i>Interns List</a>

  <a href="../../page/main_/log.php"
  class="<?= $current_page === 'log.php' ? 'active' : '' ?>">
  <i class="fa-solid fa-user-clock"></i>Attendance Log</a>

  <a href="../../page/bar_chart/index.php"
  class="<?= $current_page === 'index.php' ? 'active' : '' ?>">
  <i class="fa-solid fa-chart-simple"></i>Attendance Summary V.3</a>

  <hr class="divider">

  <a href="../../page/main_/timelogv2.php"
  class="<?= $current_page === 'timelogv2.php' ? 'active' : '' ?>">
  <i class="fa-solid fa-screwdriver-wrench"></i>Attendance Summary V.2</a>

  <a href="../../page/main_/timelog.php"
  class="<?= $current_page === 'timelog.php' ? 'active' : '' ?>"><i class="fa-solid fa-book-bookmark"></i>Att. Summ. Reference</a>

  <div class="stickman-runner">
  <canvas id="runnerCanvas" width="47" height="60"></canvas>
</div>
</div>