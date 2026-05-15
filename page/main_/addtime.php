<?php // addtime.php
    session_start();
    include __DIR__ . "/../../db.php";
    include __DIR__ . "/../../lib.php";
    
    if(!isset($_SESSION['username'])){
        header("Location: login.php");
        exit;
    }
    
    $user = $_SESSION['username'];
    $studentID = $_GET['ID'] ?? null;
    
    if(!$studentID){
        header("Location: homepage.php");
        exit;
    }
    
    $info_sql = "SELECT * FROM trainee WHERE ID = '$studentID'";
    $info_res = mysqli_query($conn, $info_sql);
    $row = mysqli_fetch_assoc($info_res);
    
    if(isset($_POST['add'])){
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

        $leave_val = $leave_type ? "'$leave_type'" : "NULL";
        $insert_sql = "INSERT INTO dtr (student_id, date, time_in, time_out, daily_hours, leave_type) VALUES ('$studentID', '$date', $time_in_val, $time_out_val, $daily_hours_val, $leave_val)";
        $res = mysqli_query($conn, $insert_sql);

        if($res){
            header("Location: view.php?ID=$studentID&collapsed=1");
            exit;
        } else {
            $error = "Failed to add daily record.";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Daily Record</title>
<link rel="stylesheet" href="../../assets/css/addtime.css?v=<?= filemtime('../../assets/css/addtime.css'); ?>">
</head>
<body>
<?php require_once __DIR__ . "/../nav.php";
require_once __DIR__ . "/../sidebar.php";
require_once __DIR__ . "/../footer.php";
?>
<div class="maincontainer">
    <div class="card-container">
        <a href="view.php?ID=<?= $row['ID'] ?>" class="btn btn-lg" id="return"><i class="fa-solid fa-arrow-left"></i></a>
        <h6>Add Daily Record for: <strong><?= htmlspecialchars($row['student_name']) ?></strong></h6>

        <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

        <form method="POST" autocomplete="off">
            <div class="form-group">
                <label>Date:</label>
                <input type="date" name="date" class="form-control" required>
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="no_time" id="noTimeCheck" onchange="toggleTimeFields(this)">
                    No Time Record (-- --)
                </label>
            </div>

            <div id="timeFields">
                <div class="form-group">
                    <label>Time In:</label>
                    <input type="time" name="time_in" id="time_in" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Time Out:</label>
                    <input type="time" name="time_out" id="time_out" class="form-control">
                </div>
            </div>

            <div class="form-group">
                <label>Mark as Leave:</label>
                <select name="leave_type" class="form-control" onchange="handleLeaveChange(this)">
                    <option value="">-- None --</option>
                    <option value="Holiday">Holiday</option>
                    <option value="Leave">Leave</option>
                </select>
            </div>
            <center>
                <button type="submit" name="add" class="btn" id="bacon">Add Record</button>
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