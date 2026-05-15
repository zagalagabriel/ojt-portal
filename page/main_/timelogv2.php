<?php 
session_start();
include __DIR__ . '/../../db.php';
require_once __DIR__ . '/../../lib.php';

 if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

$time_logs = "SELECT * FROM dtr LEFT JOIN trainee ON dtr.student_id = trainee.ID ORDER BY dtr.student_id ASC";
// $time_logs = "SELECT * FROM trainee LEFT JOIN dtr ON trainee.ID = dtr.student_id ORDER BY trainee.ID ASC";
$results = mysqli_query($conn, $time_logs);

$ojt_name = [];
$hours = [];

while($row = mysqli_fetch_assoc($results)){
    $ojt_name[] = $row['student_name'];
    $hours[] = $row['daily_hours'];
}

$count_all_names = array_count_values($ojt_name);
$key_names = array_keys($count_all_names);

// $total_hours = array;
// $total_hours = count($hours);
// $count_ojt_hours = array_count_values($hours);
// $hours_values = array_values($count_ojt_hours);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script>
    <title>Attendance Summary</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/timelogv2.css?v=<?php echo filemtime('../../assets/css/timelogv2.css'); ?>">
</head>
<body>
<?php require_once __DIR__ . "/../nav.php";
require_once __DIR__ . "/../sidebar.php";
require_once __DIR__ . "/../footer.php";
?>

    <div class="card">
        <div class="card-header">
            Interns Total Rendered Hours
        </div>
        <div class="card-body">
            <canvas id="timelogv3"></canvas>
        </div>
    </div>
 
<script>
    const labelss = <?= json_encode($key_names); ?>;
    const values = <?= json_encode($hours); ?>;
    console.log(values)
        timelogv3Config = {

            type: 'bar',
            data:{
                labels: labelss,
                datasets:[
                    {
                        label: '',
                        data: values
                    }
                ]
            },
            options:{
                maintainAspectRatio: false,
                beginAtZero: true,
                scales:{
                    x:{
                        beginAtZero: true
                    }
                }
            }
        }  
    const timelogv3 = document.getElementById('timelogv3');
    new Chart(timelogv3, timelogv3Config);
</script>
</body>
</html>