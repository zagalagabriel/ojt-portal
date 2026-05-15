<?php
    session_start();
    include __DIR__ . "/../../db.php";
    require_once __DIR__ . "/../../lib.php";
    require_once __DIR__ . '/../../vendor/autoload.php';

    use PHPMailer\PHPMailer\PHPMailer;

    if(!isset($_SESSION['username'])){
        header("Location: login.php");
        exit;
    }

    $user = $_SESSION['username'];
    $userID = $_GET['ID'] ?? null;

    if(!$userID){
        header ("Location: homepage.php");
        exit;
    }

    $info_sql = "SELECT * FROM trainee WHERE ID = '$userID'";
    $info_res = mysqli_query($conn, $info_sql);
    $info = mysqli_fetch_assoc($info_res);

    $time_sql = "SELECT * FROM dtr WHERE student_id = '$userID' ORDER BY date ASC";
    $time_res = mysqli_query($conn, $time_sql);

    $role = $_SESSION['role'] ?? 'user';
    $totalMinutesSum = 0;
    $rows = [];

    while ($rowTime = mysqli_fetch_assoc($time_res)) {
        $rows[] = $rowTime;
        // Only count hours for non-leave rows with valid times
        $ti = $rowTime['time_in'] ?? '';
        $to = $rowTime['time_out'] ?? '';
        $lv = $rowTime['leave_type'] ?? '';
        if(!$lv && $ti && $ti !== '00:00:00' && $ti !== '01:00:00'
                && $to && $to !== '00:00:00' && $to !== '01:00:00'){
            $start = strtotime($ti);
            $end = strtotime($to);
            $mins = ($end - $start) / 60;
            if($mins > 60) $mins -= 60;
            $totalMinutesSum += $mins;
        }
    }

    $renderedHours = round($totalMinutesSum / 60, 2);
    $requiredHours = $info['hours'] > 0 ? $info['hours'] : 1;
    $progressPercent = min(round(($renderedHours / $requiredHours) * 100, 1), 100);
        if(count($rows) === 0){
        $status = 'Pending';
        } elseif($renderedHours >= $requiredHours){
            $status = 'Completed';
        } else {
            $status = 'On-going';
        }

    $totalDaysLogged = 0;
    foreach($rows as $row){
        if(empty($row['leave_type'])){
            $totalDaysLogged++;
        }
    }
    
    $remainingHours = $requiredHours - $renderedHours;
    $remainingSql = $remainingHours / 8;

    $date = date('F d, Y');
    $datepresent = time(); 
    $daysincoming = ceil($remainingSql);
    $workingdays = 0;

    while($workingdays < $daysincoming){
        $datepresent = strtotime('+1 day', $datepresent);
        $dayOfWeek = date('N', $datepresent);
        if($dayOfWeek < 6){
            $workingdays++; 
        }
    }
    $estimatedcompletion = date('F j, Y', $datepresent);

    // Group rows by month for DTR printing
    $rowsByMonth = [];
    foreach ($rows as $row) {
        $monthKey = date('Y-m', strtotime($row['date']));
        $monthLabel = date('F Y', strtotime($row['date']));
        if (!isset($rowsByMonth[$monthKey])) {
            $rowsByMonth[$monthKey] = ['label' => $monthLabel, 'rows' => []];
        }
        $rowsByMonth[$monthKey]['rows'][] = $row;
    }

    if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['user_email'])){
        $user_email = $_POST['user_email'];

        $recipient = $user_email;
        $subject = "Example Message";

        $body = "
        <body class = 'bg-dark bg-opacity-25'>

            Hello $user_email, This is your progress as of: $date <br><br>
            
            <strong>Total rendered hours: </strong> $renderedHours hrs / $requiredHours hrs <br>
            <strong>Total days logged: </strong> $totalDaysLogged days <br>
            <strong>Estimated date of completion: </strong> $estimatedcompletion <br>
            <strong>Status: </strong> $status

        </body>
        ";

        $mail = new PHPMailer(true);

        try{
            $mail->isSMTP();
            $mail->Host = "smtp.gmail.com";
            $mail->SMTPAuth = true;

            $mail->Username = "gabzagala@gmail.com";
            $mail->Password = "gyzdqgihbsyfjsbf";
            $mail->SMTPSecure = "tls";
            $mail->Port = 587;

            $mail->setFrom($mail->Username);
            $mail->addAddress($recipient);

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $body;

            if($mail->send()){
                echo "<script>alert('Email Sent!');</script>";
            }
        }catch(Exception $e){
            echo "$mail->ErrorInfo";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Total Hours</title>
<link rel="icon" type="image/png" href="../../images/arkray-logo-circle.png">
<link rel="stylesheet" href="../../assets/css/viewhours.css?v=<?php echo filemtime('../../assets/css/viewhours.css'); ?>">

<style>
/* ── Print DTR Styles ───────────────────────────────────────── */
#dtr-print {
    display: none;
    contain: strict;
}

@media print {
    @page {
        margin: 0;
        size: A4 portrait;
    }

    body > *:not(#dtr-print) {
        display: none !important;
    }
    nav, .sidebar, footer, .maincontainer {
        display: none !important;
    }

    #dtr-print {
        display: block !important;
        font-family: Arial, sans-serif;
        font-size: 11px;
        color: #000;
        margin: 0;
        padding: 0;
    }

    * {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    .dtr-page {
        page-break-before: always;
        break-before: page;
        padding: 20mm 15mm;
        width: 100%;
        box-sizing: border-box;
        display: block;
    }

    .dtr-page:first-child {
        page-break-before: avoid;
        break-before: avoid;
    }

    .dtr-page:last-child {
        page-break-after: avoid;
        break-after: avoid;
    }

    .dtr-title {
        text-align: center;
        font-size: 13px;
        font-weight: bold;
        margin-bottom: 18px;
        letter-spacing: 1px;
    }

    .dtr-info-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 10px;
    }

    .dtr-info-table td {
        border: 1.5px solid #000;
        padding: 4px 8px;
        font-size: 10.5px;
    }

    .dtr-info-table td.info-label {
        font-weight: bold;
        width: 38%;
    }

    .dtr-records-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    .dtr-records-table th,
    .dtr-records-table td {
        border: 1.5px solid #000;
        text-align: center;
        padding: 3px 5px;
        font-size: 10px;
    }

    .dtr-records-table th {
        font-weight: bold;
        background: #fff;
    }

    .dtr-records-table .col-date {
        width: 16%;
        text-align: left;
        padding-left: 8px;
    }

    .dtr-records-table .col-time {
        width: 13%;
    }

    .dtr-records-table .col-hours {
        width: 20%;
    }

    .dtr-header-group th {
        font-size: 10px;
    }

    .dtr-total-row td {
        font-weight: bold;
        text-align: right;
        padding-right: 6px;
    }

    .dtr-total-row td.total-label {
        text-align: center;
        font-weight: bold;
    }

    .dtr-empty-row td {
        height: 18px;
    }

    .dtr-signature-section {
        display: table;
        width: 100%;
        justify-content: space-between;
    }   

    .dtr-signature-block {
        display: table-cell;
        width: 50%;
    }

    .dtr-signature-block .sig-label {
        font-weight: bold;
        margin-bottom: 30px;
    }

    .dtr-signature-block .sig-line {
        border-top: 1.5px solid #000;
        width: 200px;
        margin-bottom: 4px;
    }

    .dtr-signature-block .sig-name-label {
        font-size: 10px;
    }

    .dtr-date-line {
        margin-top: 6px;
        font-size: 10.5px;
    }

    .dtr-extra-date {
        margin-top: 40px;
        font-size: 10.5px;
    }
}
</style>
</head>
<body>
<?php require_once __DIR__ . "/../nav.php";
require_once __DIR__ . "/../sidebar.php";
require_once __DIR__ . "/../footer.php";
?>

<div class="maincontainer">
    <div class="table-card-wrapper">
        <div class="table-responsive">
            <table class="table table-striped" id="myTable">

                <thead>
                    <tr id="infoToggle" style="cursor:pointer;">
                        <th colspan="5">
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
                        <th>NO. OF HOURS</th>
                        <?php if($role === 'admin'){ ?>
                        <th>MANAGE RECORD</th>
                        <?php } ?>
                    </tr>
                </thead>

                <tbody id="recordsbody">
                    <?php if(count($rows) > 0): ?>
                        <?php 
                        $displayMinutesSum = 0;
                        foreach($rows as $rowTime):
                            $is_leave = !empty($rowTime['leave_type']);
                            $time_in_raw  = $rowTime['time_in'] ?? '';
                            $time_out_raw = $rowTime['time_out'] ?? '';

                            $time_in  = (!$is_leave && $time_in_raw && $time_in_raw !== '00:00:00' && $time_in_raw !== '01:00:00')
                                        ? date('h:i A', strtotime($time_in_raw)) : '—';
                            $time_out = (!$is_leave && $time_out_raw && $time_out_raw !== '00:00:00' && $time_out_raw !== '01:00:00')
                                        ? date('h:i A', strtotime($time_out_raw)) : '—';

                            $total_minutes = 0;
                            $daily_hours = '';
                            if(!$is_leave && $time_in_raw && $time_in_raw !== '00:00:00' && $time_in_raw !== '01:00:00'
                                           && $time_out_raw && $time_out_raw !== '00:00:00' && $time_out_raw !== '01:00:00'){
                                $start = strtotime($time_in_raw);
                                $end = strtotime($time_out_raw);
                                $total_minutes = ($end - $start) / 60;
                                if($total_minutes > 60) $total_minutes -= 60;
                                $h = floor($total_minutes / 60);
                                $m = $total_minutes % 60;
                                if($h > 0) $daily_hours .= $h . "hrs ";
                                if($m > 0) $daily_hours .= $m . "mins";
                                $daily_hours = trim($daily_hours);
                                $displayMinutesSum += $total_minutes;
                            }
                        ?>
                            <tr>
                                <td><?= htmlspecialchars($rowTime['date']) ?></td>
                                <td><?= $time_in ?></td>
                                <td><?= $time_out ?></td>
                                <td>
                                    <?php if($is_leave): ?>
                                        <?= htmlspecialchars($rowTime['leave_type']) ?>
                                    <?php elseif($daily_hours): ?>
                                        <?= htmlspecialchars($daily_hours) ?>
                                    <?php else: ?>
                                        —
                                    <?php endif; ?>
                                </td>
                                <?php if($role === 'admin'){ ?>
                                <td>
                                    <a href="edittime.php?ID=<?= $rowTime['ID'] ?>&student=<?= $userID ?>" class="btn" id="editbutton"><i class="fa-regular fa-pen-to-square"></i></a>
                                    <a href="actions/deletetime.php?ID=<?= $rowTime['ID'] ?>&student=<?= $userID ?>" class="btn" id="deletebutton" onclick="return confirm('Delete this record?')"><i class="fa-regular fa-trash-can"></i></a>
                                </td>
                                <?php } ?>
                            </tr>
                        <?php endforeach; ?>
                        
                        <?php
                            $totalH = floor($displayMinutesSum / 60);
                            $totalM = $displayMinutesSum % 60;
                            $totalFormatted = ($totalH > 0 ? $totalH."hrs " : "") . ($totalM > 0 ? $totalM."mins" : "");
                        ?>
                        <tr style="font-weight:bold; background-color:#eee;">
                            <td>TOTAL HOURS:</td>
                            <td></td>
                            <td></td>
                            <td><?= $totalFormatted ?></td>
                            <?php if($role === 'admin'){ ?>
                            <td></td>
                            <?php } ?>
                        </tr>
                        
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align:center;">No records found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="details-card">
            <div>
                <p class="card-label">COMPLETION PROGRESS</p>
                <div class="card-progress-wrap">
                    <div class="card-progress-bar <?= $progressPercent >= 100 ? 'complete' : '' ?>"
                         style="width: <?= $progressPercent ?>%;">
                        <?= $progressPercent ?>%
                    </div>
                </div>
            </div>
            <hr class="card-divider">
            <div>
                <p class="card-hours-value"><?= $renderedHours ?> <span style="font-size:13px;color:#757575;">hrs / <?= $requiredHours ?> required hours</span></p>
                <p class="card-hours-value">Total Days Logged: <span style="font-weight:normal;"><?= $totalDaysLogged ?> days</span></p>
                <p class="card-hours-value" id="beng">Estimated Date of Completion: <span style="font-weight:normal;"><?= $estimatedcompletion ?></span></p>
                <p class="card-hours-sub">Status: <span style="font-weight:normal;"><?= $status ?></span></p>
            </div>
            <div class="card-footer bg-transparent">
                <form action="" method="post">
                    <div class="mb-1">
                        <label for="">Enter Email Address of the recipient</label>
                        <input type="email" name="user_email" id="" class="form-control">
                    </div>
                    <button class="btn" id="email" type="submit" name="send_email">📧 Send Email</button>
                </form>

                <hr>

                <label>Print DTR</label>
                <button class="btn" id="printDtrBtn" type="button" onclick="printDTR()">
                    🖨️ Print DTR
                </button>
            </div>
        </div>
    </div>
    <div>
        <a href="addtime.php?ID=<?= $userID ?>" class="btn" id="bacon"><i class="fa-solid fa-plus"></i>&nbsp;Add Daily Record</a>
        <a href="documents.php?ID=<?= $userID ?>" class="btn" id="airpodmax"><i class="fa-solid fa-folder"></i>&nbsp;View Documents</a>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════════════
     HIDDEN DTR PRINT AREA — only visible when printing
     ══════════════════════════════════════════════════════════════ -->
<div id="dtr-print">
<?php foreach ($rowsByMonth as $monthKey => $monthData): ?>
    <?php
        $monthRows = $monthData['rows'];
        $monthLabel = $monthData['label'];
        $monthTotalMins = 0;

        $monthRowData = [];
        foreach ($monthRows as $mr) {
            $mr_leave = $mr['leave_type'] ?? '';
            $mr_ti = $mr['time_in'] ?? '';
            $mr_to = $mr['time_out'] ?? '';
            $hrsLabel = '';
            $print_ti = '';
            $print_to = '';

            if(!$mr_leave && $mr_ti && $mr_ti !== '00:00:00' && $mr_ti !== '01:00:00'
                && $mr_to && $mr_to !== '00:00:00' && $mr_to !== '01:00:00'){
                $s = strtotime($mr_ti);
                $e = strtotime($mr_to);
                $mins = ($e - $s) / 60;
                if($mins > 60) $mins -= 60;

                $h = floor($mins / 60);
                $m = $mins % 60;
                if($h > 0) $hrsLabel .= $h . "hrs ";
                if($m > 0) $hrsLabel .= $m . "mins";
                $hrsLabel = trim($hrsLabel);

                $monthTotalMins += $mins;
                $print_ti = date('h:i A', $s);
                $print_to = date('h:i A', $e);
            }

            $monthRowData[] = [
                'date' => date('M d, Y', strtotime($mr['date'])),
                'time_in' => $print_ti,
                'time_out' => $print_to,
                'leave' => $mr_leave,
                'hrs_label' => $hrsLabel,
            ];
        }

        $mTotalH     = floor($monthTotalMins / 60);
        $mTotalM     = $monthTotalMins % 60;
        $mTotalLabel = ($mTotalH > 0 ? $mTotalH . " hrs " : "") . ($mTotalM > 0 ? $mTotalM . " mins" : "");
        $mTotalLabel = trim($mTotalLabel) ?: "0 hrs";

        $minRows = 25;
        $paddingNeeded = max(0, $minRows - count($monthRowData));
    ?>
    <div class="dtr-page">

        <div class="dtr-title">OJT/ PRACTICUM DAILY TIME SHEET</div>

        <table class="dtr-info-table">
            <tr>
                <td class="info-label">NAME OF TRAINEE:</td>
                <td><?= htmlspecialchars($info['student_name']) ?></td>
            </tr>
            <tr>
                <td class="info-label">COURSE/QUALIFICATION:</td>
                <td><?= htmlspecialchars($info['program']) ?></td>
            </tr>
            <tr>
                <td class="info-label">AGENCY/COMPANY:</td>
                <td><?= "Arkray Industry, Inc."  ?></td>
            </tr>
            <tr>
                <td class="info-label">ON-SITE SUPERVISOR:</td>
                <td><?= htmlspecialchars($info['supervisor']) ?></td>
            </tr>
            <tr>
                <td class="info-label">FOR THE MONTH OF:</td>
                <td><?= htmlspecialchars($monthLabel) ?></td>
            </tr>
        </table>

        <table class="dtr-records-table">
            <thead>
                <tr class="dtr-header-group">
                    <th class="col-date" rowspan="2">DATE</th>
                    <th colspan="2">AM</th>
                    <th colspan="2">PM</th>
                    <th class="col-hours" rowspan="2">NO. OF HOURS<br>(BREAKTIME NOT<br>INCLUDED)</th>
                </tr>
                <tr class="dtr-header-group">
                    <th class="col-time">TIME IN</th>
                    <th class="col-time">TIME OUT</th>
                    <th class="col-time">TIME IN</th>
                    <th class="col-time">TIME OUT</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($monthRowData as $rd): ?>
                <tr>
                    <td class="col-date"><?= htmlspecialchars($rd['date']) ?></td>
                    <?php if (!empty($rd['leave'])): ?>
                        <td colspan="4" style="text-align:center;"><?= htmlspecialchars($rd['leave']) ?></td>
                    <?php else: ?>
                        <td class="col-time"><?= htmlspecialchars($rd['time_in']) ?></td>
                        <td class="col-time"></td>
                        <td class="col-time"></td>
                        <td class="col-time"><?= htmlspecialchars($rd['time_out']) ?></td>
                    <?php endif; ?>
                    <td class="col-hours"><?= !empty($rd['leave']) ? '' : htmlspecialchars($rd['hrs_label']) ?></td>
                </tr>
                <?php endforeach; ?>

                <?php for ($p = 0; $p < $paddingNeeded; $p++): ?>
                <tr class="dtr-empty-row">
                    <td class="col-date">&nbsp;</td>
                    <td class="col-time"></td>
                    <td class="col-time"></td>
                    <td class="col-time"></td>
                    <td class="col-time"></td>
                    <td class="col-hours"></td>
                </tr>
                <?php endfor; ?>

                <tr class="dtr-total-row">
                    <td colspan="5" class="total-label">TOTAL NO. OF HOURS</td>
                    <td class="col-hours" style="text-align:center;"><?= htmlspecialchars($mTotalLabel) ?></td>
                </tr>
            </tbody>
        </table>

        <div class="dtr-signature-section">
            <div class="dtr-signature-block">
                <div class="sig-label">SUBMITTED BY:</div>
                <div class="sig-line"></div>
                <div class="sig-name-label">Trainee's Signature</div>
                <div class="dtr-date-line">Date: _______________________</div>
            </div>
            <div class="dtr-signature-block">
                <div class="sig-label">CERTIFIED CORRECT BY:</div>
                <div class="sig-line"></div>
                <div class="sig-name-label">On-Site Supervisor's Signature</div>
                <div class="dtr-date-line">Date: _______________________</div>
            </div>
        </div>

        <div class="dtr-extra-date">
            Date: _______________________
        </div>

    </div>
<?php endforeach; ?>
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

function printDTR() {
    const dtrEl = document.getElementById('dtr-print');
    if (!dtrEl) return;
    const content = dtrEl.innerHTML;
    const win = window.open('', '_blank', 'width=900,height=700');
    if (!win) { alert('Pop-up blocked. Please allow pop-ups for this site.'); return; }
    win.document.write(`<!DOCTYPE html>
<html><head>
<style>
@page { margin: 0mm; size: A4 portrait; }
* { box-sizing: border-box; }
body { font-family: Arial, sans-serif; font-size: 11px; margin: 0; padding: 0; }
.dtr-page { page-break-before: always; break-before: page; padding: 12mm 15mm; display: block; }
.dtr-page:first-child { page-break-before: avoid; break-before: avoid; }
.dtr-title { text-align: center; font-size: 13px; font-weight: bold; margin-bottom: 14px; letter-spacing: 1px; }
.dtr-info-table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
.dtr-info-table td { border: 1.5px solid #000; padding: 3px 7px; font-size: 10.5px; }
.dtr-info-table td.info-label { font-weight: bold; width: 38%; }
.dtr-records-table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
.dtr-records-table th, .dtr-records-table td { border: 1.5px solid #000; text-align: center; padding: 2px 4px; font-size: 10px; }
.dtr-records-table th { font-weight: bold; }
.col-date { width: 16%; text-align: left; padding-left: 7px; }
.col-time { width: 13%; }
.col-hours { width: 20%; }
.dtr-empty-row td { height: 16px; }
.dtr-total-row td { font-weight: bold; }
.total-label { text-align: center; }
.dtr-signature-section { display: table; width: 100%; margin-top: 20px; }
.dtr-signature-block { display: table-cell; width: 50%; font-size: 10.5px; }
.sig-label { font-weight: bold; margin-bottom: 28px; }
.sig-line { border-top: 1.5px solid #000; width: 180px; margin-bottom: 3px; }
.sig-name-label { font-size: 10px; }
.dtr-date-line { margin-top: 5px; }
.dtr-extra-date { margin-top: 35px; font-size: 10.5px; }
</style>
</head><body>${content}</body></html>`);
    win.document.close();
    win.focus();
    setTimeout(() => {
        win.print();
    }, 500);
}   
</script>
</html>