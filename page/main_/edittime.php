<?php // edittime.php
    session_start();
    include __DIR__ . "/../../db.php";
    include __DIR__ . "/../../lib.php";
    
    if(!isset($_SESSION['username'])){
        header("Location: login.php");
        exit;
    }
    
    $recordID  = $_GET['ID']      ?? null;
    $studentID = $_GET['student'] ?? null;
    
    if(!$recordID || !$studentID){
        header("Location: view.php?ID=$studentID");
        exit;
    }
    
    // Get the record
    $sql    = "SELECT * FROM dtr WHERE ID = '$recordID'";
    $res    = mysqli_query($conn, $sql);
    $record = mysqli_fetch_assoc($res);

    // Detect if this is a no-time record (NULL or 00:00)
    $isNoTime = (empty($record['time_in']) || $record['time_in'] === '00:00:00' || $record['time_in'] === '00:00');
    
    // Handle form submission
    if(isset($_POST['update'])){
        $date       = $_POST['date'];
        $leave_type = $_POST['leave_type'] ?? '';
        $no_time    = isset($_POST['no_time']);

        if($no_time || $leave_type){
            $time_in_val     = "NULL";
            $time_out_val    = "NULL";
            $daily_hours_val = "NULL";
        } else {
            $time_in  = $_POST['time_in'];
            $time_out = $_POST['time_out'];

            $in = new DateTime($time_in);
            $out = new DateTime($time_out);
            $interval = $out->diff($in);
            $daily_hours = $interval->format('%h:%i');

            $time_in_val     = "'$time_in'";
            $time_out_val    = "'$time_out'";
            $daily_hours_val = "'$daily_hours'";
        }

        $leave_val  = $leave_type ? "'$leave_type'" : "NULL";
        $update_sql = "UPDATE dtr SET date='$date', time_in=$time_in_val, time_out=$time_out_val, daily_hours=$daily_hours_val, leave_type=$leave_val WHERE ID='$recordID'";
        $res        = mysqli_query($conn, $update_sql);

        if($res){
            header("Location: view.php?ID=$studentID&collapsed=1");
            exit;
        } else {
            $error = "Failed to update record. " . mysqli_error($conn);
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Daily Record</title>
<link rel="stylesheet" href="../../assets/css/edittime.css?v=<?php echo filemtime('../../assets/css/edittime.css'); ?>">
</head>
<body>
<?php require_once __DIR__ . "/../nav.php";
require_once __DIR__ . "/../sidebar.php";
require_once __DIR__ . "/../footer.php";
?>
<div class="maincontainer">
    <div class="card-container">
        <a href="view.php?ID=<?= $studentID ?>" class="btn btn-lg" id="return"><i class="fa-solid fa-arrow-left"></i></a>
        <h3>Edit Daily Record</h3>
        <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
        <form method="POST" autocomplete="off">
            <div class="form-group">
                <label>Date:</label>
                <input type="date" name="date" class="form-control" value="<?= htmlspecialchars($record['date']) ?>" required>
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="no_time" id="noTimeCheck"
                        <?= $isNoTime ? 'checked' : '' ?>
                        onchange="toggleTimeFields(this)">
                    No Time Record (-- --)
                </label>
            </div>

            <div id="timeFields" style="<?= $isNoTime ? 'display:none;' : '' ?>">
                <div class="form-group">
                    <label>Time In:</label>
                    <input type="time" name="time_in" id="time_in" class="form-control"
                        value="<?= (!$isNoTime && !empty($record['time_in'])) ? htmlspecialchars(substr($record['time_in'], 0, 5)) : '' ?>"
                        <?= $isNoTime ? '' : 'required' ?>>
                </div>
                <div class="form-group">
                    <label>Time Out:</label>
                    <input type="time" name="time_out" id="time_out" class="form-control"
                        value="<?= (!$isNoTime && !empty($record['time_out'])) ? htmlspecialchars(substr($record['time_out'], 0, 5)) : '' ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Mark as Leave:</label>
                <select name="leave_type" class="form-control" id="leaveSelect" onchange="handleLeaveChange(this)">
                    <option value="">-- None --</option>
                    <option value="Holiday" <?= ($record['leave_type'] === 'Holiday') ? 'selected' : '' ?>>Holiday</option>
                    <option value="Leave" <?= ($record['leave_type'] === 'Leave') ? 'selected' : '' ?>>Leave</option>
                </select>
            </div>
            <center>
                <button type="submit" name="update" class="btn" id="bacon">Update Record</button>
            </center>
        </form>
    </div>
</div>

<script>
function toggleTimeFields(checkbox) {
    const timeFields = document.getElementById('timeFields');
    const timeIn = document.getElementById('time_in');
    const timeOut = document.getElementById('time_out');

    if (checkbox.checked) {
        timeFields.style.display = 'none';
        timeIn.removeAttribute('required');
        timeIn.value = '';
        timeOut.value = '';
    } else {
        timeFields.style.display = 'block';
        timeIn.setAttribute('required', 'required');
    }
}

function handleLeaveChange(select) {
    const noTimeCheck = document.getElementById('noTimeCheck');
    if (select.value !== '') {
        noTimeCheck.checked = true;
        toggleTimeFields(noTimeCheck);
    } else {
        noTimeCheck.checked = false;
        toggleTimeFields(noTimeCheck);
    }
}
</script>

</body>
</html>