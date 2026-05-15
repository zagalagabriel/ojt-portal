<?php
    session_start();
    include __DIR__ . "/../../db.php";
    include __DIR__ . "/../../lib.php";
    
    if(!isset($_SESSION['username'])){
        header("Location: login.php");
        exit;
    }
    
    $user = $_SESSION['username'];
    $userID = $_GET['ID'] ?? null;
    
    if (!$userID){
        header ("Location: homepage.php");
        exit;
    }
    
    $info_sql = "SELECT * FROM trainee WHERE ID = '$userID'";
    $info_res = mysqli_query($conn, $info_sql);
    $info = mysqli_fetch_assoc($info_res);
    
    $time_sql = "SELECT * FROM dtr WHERE student_id = '$userID' ORDER BY date ASC";
    $time_res = mysqli_query($conn, $time_sql);
    $role = $_SESSION['role'] ?? 'user';

    // Calculate total rendered hours for the progress bar
    $progress_sql = "SELECT time_in, time_out FROM dtr WHERE student_id = '$userID'";
    $progress_res = mysqli_query($conn, $progress_sql);
    $progressMinutes = 0;
    while ($pRow = mysqli_fetch_assoc($progress_res)) {
        $pStart = strtotime($pRow['time_in']);
        $pEnd = strtotime($pRow['time_out']);
        $pMins = ($pEnd - $pStart) / 60;
        if ($pMins > 60) $pMins -= 60;
        $progressMinutes += $pMins;
    }
    $renderedHours = round($progressMinutes / 60, 2);
    $requiredHours = $info['hours'] > 0 ? $info['hours'] : 1; // prevent division by zero
    $progressPercent = min(round(($renderedHours / $requiredHours) * 100, 1), 100);
    // min() caps it at 100 so the bar never overflows even if intern exceeded required hours
    $barColor = $progressPercent >= 100 ? 'background-color: #28a745;' : '';
    // turns green only when required hours is fully reached
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Student</title>
    <link rel="icon" type="image/png" href="../../images/arkray-logo-circle.png">
    <link rel="stylesheet" href="../../assets/css/view.css?v=<?php echo filemtime('../../assets/css/view.css'); ?>">
</head>
<body>
<?php require_once __DIR__ . "/../nav.php";
require_once __DIR__ . "/../sidebar.php";
require_once __DIR__ . "/../footer.php";
?>
<div class="maincontainer">
    <div class="table-responsive">
        <table class="table table-striped" id="myTable">
            <thead>
                <tr id="infoToggle" style="cursor:pointer; background-color: #f8f9fa;">
                    <th colspan="<?= ($role === 'admin') ? '4' : '3' ?>">
                        INTERN INFORMATION <span id="toggleIcon"><i class="fa-solid fa-lg fa-caret-down"></i></span>
                    </th>
                </tr>
            </thead>
            <tbody id="studentInfo">
                <tr>
                    <td class="main">NAME:</td>
                    <td><?= htmlspecialchars($info['student_name']) ?></td>
                </tr>
                <tr>
                    <td class="main">SCHOOL:</td>
                    <td><?= htmlspecialchars($info['school']) ?></td>
                </tr>
                <tr>
                    <td class="main">PROGRAM:</td>
                    <td><?= htmlspecialchars($info['program']) ?></td>
                </tr>
                <tr>
                    <td class="main">DEPARTMENT:</td>
                    <td><?= htmlspecialchars($info['department']) ?></td>
                </tr>
                <tr>
                    <td class="main">SUPERVISOR:</td>
                    <td><?= htmlspecialchars($info['supervisor']) ?></td>
                </tr>
                <tr>
                    <td class="main">TRAINING HOURS REQUIRED:</td>
                    <td><?= htmlspecialchars($info['hours']) ?></td>
                </tr>
            </tbody>

            <thead>
                <tr>
                    <th>DATE</th>
                    <th>TIME IN</th>
                    <th>TIME OUT</th>
                    <?php if($role === 'admin'){ ?>
                    <th>MANAGE RECORD</th>
                    <?php } ?>
                </tr>
            </thead>

            <tbody id="recordsbody">
                <?php if(mysqli_num_rows($time_res) > 0): ?>
                    <?php while($rowTime = mysqli_fetch_assoc($time_res)): 
                        $is_leave = !empty($rowTime['leave_type']);
                        $time_in_raw = $rowTime['time_in'] ?? '';
                        $time_out_raw = $rowTime['time_out'] ?? '';
                        $time_in = (!$is_leave && $time_in_raw && $time_in_raw !== '00:00:00' && $time_in_raw !== '01:00:00') ? date('h:i A', strtotime($time_in_raw)) : '—';
                        $time_out = (!$is_leave && $time_out_raw && $time_out_raw !== '00:00:00' && $time_out_raw !== '01:00:00') ? date('h:i A', strtotime($time_out_raw)) : '—';
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($rowTime['date']) ?></td>
                            <td><?= htmlspecialchars($time_in) ?></td>
                            <td><?= htmlspecialchars($time_out) ?></td>
                            <?php if($role === 'admin'){ ?>
                            <td>
                                <a href="edittime.php?ID=<?= $rowTime['ID'] ?>&student=<?= $userID ?>" class="btn" id="editbutton"><i class="fa-regular fa-pen-to-square"></i></a>
                                <a href="actions/deletetime.php?ID=<?= $rowTime['ID'] ?>&student=<?= $userID ?>" class="btn" id="deletebutton" onclick="return confirm('Delete this record?')"><i class="fa-regular fa-trash-can"></i></a>
                            </td>
                            <?php } ?>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="<?= ($role === 'admin') ? '4' : '3' ?>" style="text-align:center;">No records found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
        <?php if($_SESSION['role'] === 'admin') { ?>
        <a href="viewhours.php?ID=<?= $userID ?>" class="btn btn-sm" id="strips">
            <i class="fa-regular fa-clock"></i>&nbsp;View Total Hours
        </a>
        <a href="addtime.php?ID=<?= $userID ?>" class="btn" id="bacon">
            <i class="fa-solid fa-plus"></i>&nbsp;Add Daily Record
        </a>
        <a href="documents.php?ID=<?= $userID ?>" class="btn" id="airpodmax">
            <i class="fa-solid fa-folder"></i>&nbsp;View Documents
        </a>

        <?php } else { ?>
        <a href="viewhours.php?ID=<?= $userID ?>" class="btn btn-sm" id="strips">
            <i class="fa-regular fa-clock"></i>&nbsp;View Total Hours
        </a>
        <a href="addtime.php?ID=<?= $userID ?>" class="btn" id="bacon">
            <i class="fa-solid fa-plus"></i>&nbsp;Add Daily Record
        </a>
        <?php } ?>
</div>
<script>
const toggle = document.getElementById("infoToggle");
const info = document.getElementById("studentInfo");
const icon = document.getElementById("toggleIcon");

var savedState = sessionStorage.getItem("studentInfoCollapsed");
if (savedState === "true") {
    info.style.display = "none";
    icon.innerHTML = '<i class="fa-solid fa-lg fa-caret-up"></i>';
} else {
    info.style.display = "block";
    icon.innerHTML = '<i class="fa-solid fa-lg fa-caret-down"></i>';
}

toggle.addEventListener("click", function(){
    if(info.style.display === "none"){
        info.style.display = "block";
        icon.innerHTML = '<i class="fa-solid fa-lg fa-caret-down"></i>';
        sessionStorage.setItem("studentInfoCollapsed", "false");
    } else {
        info.style.display = "none";
        icon.innerHTML = '<i class="fa-solid fa-lg fa-caret-up"></i>';
        sessionStorage.setItem("studentInfoCollapsed", "true");
    }
});
</script>
</body>
</html>