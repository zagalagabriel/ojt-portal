<?php
    session_start();
    include __DIR__ . "/../../db.php";
    include __DIR__ . "/../../lib.php";

    if(!isset($_SESSION['username'])){
        header ("Location: /../ojt_dtr/page/login/login.php");
        exit;
    }
    $user = $_SESSION['username'];

    $sql = " SELECT 
        d.ID AS dtr_id,
        t.student_name,
        t.department,
        d.date,
        d.time_in,
        d.time_out,
        d.daily_hours,
        d.leave_type
        FROM dtr d JOIN trainee t ON d.student_id = t.ID 
        ORDER BY d.date DESC, CASE WHEN d.time_out 
        IS NOT NULL AND d.time_out != '00:00:00'
        THEN d.time_out ELSE d.time_in END DESC";
    $res = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Attendance Log</title>
<link rel="icon" type="image/png" href="../../images/arkray-logo-circle.png">
<link rel="stylesheet" href="../../assets/css/homepage.css?v=<?php echo filemtime('../../assets/css/homepage.css'); ?>">
<link rel="stylesheet" href="../../assets/css/log.css?v=<?php echo filemtime('../../assets/css/log.css'); ?>">  
</head>
<body>
<?php require_once __DIR__ . "/../nav.php"; 
require_once __DIR__ . "/../sidebar.php";
require_once __DIR__ . "/../footer.php" ?>

<div class="maincontainer">
    <div class="page-header">
        <div>
            <h1 class="page-title">Attendance Log</h1>
        </div>
    </div>

    <div class="filter-bar">
        <select id="filterDept" onchange="applyFilters()">
            <option value="">All Departments</option>
            <?php
                $depts_sql = "SELECT DISTINCT department FROM trainee ORDER BY department ASC";
                $depts_res = mysqli_query($conn, $depts_sql);
                while($d = mysqli_fetch_assoc($depts_res)){
                    echo '<option value="'.htmlspecialchars($d['department']).'">'.htmlspecialchars($d['department']).'</option>';
                }
            ?>
        </select>
        <select id="filterStatus" onchange="applyFilters()">
            <option value="">All Status</option>
            <option value="timed-in">Timed In</option>
            <option value="timed-out">Timed Out</option>
            <option value="leave">On Leave</option>
        </select>
        <!-- Date filter: defaults to today so "Timed In" reflects who is currently present -->
        <input type="date" id="filterDate" onchange="applyFilters()" title="Filter by date">
        <button id="btnAllDates" onclick="clearDateFilter()" 
        title="Show all dates" style="display:none;">All Dates</button>
    </div>

    <div class="log-table-wrap">
        <table class="log-table" id="logTable">
            <thead>
                <tr>
                    <th>INTERN NAME</th>
                    <th>DEPARTMENT</th>
                    <th>DATE</th>
                    <th>TIME IN</th>
                    <th>TIME OUT</th>
                    <th>OVERTIME</th>
                    <th>DAILY HOURS</th>
                    <th>LEAVE</th>
                </tr>
            </thead>
            <tbody>
                <tr id="noResults" class="no-results-row" style="display:none;">
                    <td colspan="8">No results found.</td>
                </tr>
                <?php
                $today = date('Y-m-d');
                while($row = mysqli_fetch_assoc($res)):
                    $is_today = ($row['date'] === $today);
                    $is_leave = !empty($row['leave_type']);
                    $leave_val = $is_leave ? htmlspecialchars($row['leave_type']) : '';

                    $date_fmt = date('m-d-Y', strtotime($row['date']));

                    $time_in_raw = $row['time_in'] ?? '';
                    $time_in_fmt = (!$is_leave && $time_in_raw && $time_in_raw !== '00:00:00')
                        ? date('g:i A', strtotime($time_in_raw)) : '';

                    $time_out_raw = $row['time_out'] ?? '';
                    $has_timeout = (!$is_leave && $time_out_raw && $time_out_raw !== '00:00:00');
                    $time_out_fmt = $has_timeout ? date('g:i A', strtotime($time_out_raw)) : '';

                    // claude logic - 5pm standard time out
                    $ot_fmt = '';
                    if($has_timeout){
                        $timeout_ts = strtotime($row['date'] . ' ' . $time_out_raw);
                        $cutoff_ts = strtotime($row['date'] . ' 17:00:00');
                        $ot_secs = $timeout_ts - $cutoff_ts;

                        if($ot_secs > 0){
                            $ot_h = floor($ot_secs / 3600);
                            $ot_m = floor(($ot_secs % 3600) / 60);
                            if ($ot_h > 0) {
                            $ot_fmt = $ot_h . ' hrs';
                            }
                        }
                    }
                    $daily_raw = trim($row['daily_hours'] ?? '');
                    $daily_fmt = '';
                        if(!$is_leave && $daily_raw && $daily_raw !== '0:0' && $daily_raw !== '0'){
                            $parts = explode(':', $daily_raw);
                            $dh = intval($parts[0] ?? 0);
                            $dm = intval($parts[1] ?? 0);
                            // convert to total minutes, deduct 60 mins for lunch break (12pm-1pm)
                            $total_mins = ($dh * 60 + $dm) - 60;
                            if($total_mins < 0) $total_mins = 0;
                            $dh = floor($total_mins / 60);
                            $dm = $total_mins % 60;
                            if($dh > 0 && $dm > 0) $daily_fmt = $dh . 'h ' . $dm . 'm';
                            elseif($dh > 0) $daily_fmt = $dh . 'h';
                            elseif($dm > 0) $daily_fmt = $dm . 'm';
                    }

                    $status_val = $is_leave ? 'leave' : ($has_timeout ? 'timed-out' : 'timed-in');
                    $dept_val = htmlspecialchars($row['department']);
                    $name_val = htmlspecialchars($row['student_name']);
                ?>
                <tr data-status="<?= $status_val ?>" data-dept="<?= $dept_val ?>" data-date="<?= htmlspecialchars($row['date']) ?>">
                    <td class="col-name">   
                        <?php if($is_today): ?><span class="today-dot" title="Today"></span><?php endif; ?>
                        <?= $name_val ?>
                    </td>
                    <td><?= $dept_val ?></td>
                    <td class="col-date"><?= $date_fmt ?></td>
                    <td><?= $time_in_fmt ?: '<span class="dash">—</span>' ?></td>
                    <td class="col-timeout"><?= $has_timeout ? $time_out_fmt : '<span class="dash">—</span>' ?></td>
                    <td><?= $ot_fmt ?: '<span class="dash">—</span>' ?></td>
                    <td>
                        <?php if($is_leave): ?>
                            <span class="dash">—</span>
                         <?php elseif($daily_fmt): ?>
                            <?= $daily_fmt ?>
                         <?php elseif($time_in_fmt && !$has_timeout): ?>
                            <span class="in-progress">In progress...</span>
                         <?php else: ?>
                            <span class="dash">—</span>
                        <?php endif; ?>
                    </td>
                    <td><?= $is_leave ? '<span class="leave-val">' . $leave_val . '</span>' : '<span class="dash">—</span>' ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<!-- claude logic -->
<script>
function applyFilters() {
    var dept = (document.getElementById("filterDept").value || "").toLowerCase();
    var status = (document.getElementById("filterStatus").value || "").toLowerCase();
    var date = (document.getElementById("filterDate").value || "");

    var tbody = document.getElementById("logTable").querySelector("tbody");
    var rows  = Array.from(tbody.rows).filter(r => r.id !== "noResults");
    var found = 0;

    rows.forEach(function(row) {
        var rowDept = (row.getAttribute("data-dept") || "").toLowerCase();
        var rowStatus = (row.getAttribute("data-status") || "").toLowerCase();
        var rowDate = (row.getAttribute("data-date") || "");

        var show = (!dept || rowDept === dept)
                && (!status || rowStatus === status)
                && (!date || rowDate === date);

        row.style.display = show ? "" : "none";
        if (show) found++;
    });

    document.getElementById("noResults").style.display = found === 0 ? "" : "none";

    // Show "All Dates" button only when a date is actively selected
    var date = document.getElementById("filterDate").value;
    document.getElementById("btnAllDates").style.display = date ? "inline-block" : "none";
}

// Clears the date input and re-runs filters
function clearDateFilter() {
    document.getElementById("filterDate").value = "";
    applyFilters();
}

// On page load — no date pre-selected, full history shown, button hidden
document.addEventListener("DOMContentLoaded", function() {
    applyFilters();
});
</script>
</body>
</html>