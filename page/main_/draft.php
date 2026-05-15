<?php 
    session_start();
    include __DIR__ . "/../../db.php";
    include __DIR__ . "/../../lib.php";
    
    if(!isset($_SESSION['username'])){
        header("Location: login.php");
        exit;
    }

    $all_records = [];
    $trainee_sql = "SELECT ID, student_name FROM trainee";
    $trainee_res = mysqli_query($conn, $trainee_sql);

    while ($trainee = mysqli_fetch_assoc($trainee_res)) {
        $student_id = $trainee['ID'];
        $name = $trainee['student_name'];

        $time_sql = "SELECT time_in, time_out FROM dtr WHERE student_id = '$student_id'";
        $time_res = mysqli_query($conn, $time_sql);

        $totalMinutesSum = 0;
        while ($rowTime = mysqli_fetch_assoc($time_res)) {
            $start = strtotime($rowTime['time_in']);
            $end = strtotime($rowTime['time_out']);
            $total_minutes = ($end - $start) / 60;

            if ($total_minutes > 60) {
                $total_minutes -= 60;
            }
            $totalMinutesSum += $total_minutes;
        }
        $totalHours = round($totalMinutesSum / 60, 2);
        $all_records[] = ['name' => $name, 'hours' => $totalHours > 0 ? $totalHours : 0];
    }

    usort($all_records, function($a, $b) {
        return strcmp($a['name'], $b['name']);
    });

    $xValues = [];
    $yValues = [];
    foreach ($all_records as $data) {
        $xValues[] = $data['name'];
        $yValues[] = $data['hours'];
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Attendance Summary</title>
<link rel="stylesheet" href="../../assets/css/timelogv2.css?v=<?php echo filemtime('../../assets/css/timelogv2.css'); ?>">
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script>
</head>
<body>
<?php require_once __DIR__ . "/../nav.php"; ?>
<?php require_once __DIR__ . "/../sidebar.php"; ?>

<div class="maincontainer">
    <div class="chart-box">

        <div class="canvas-holder">
            <canvas id="myChart"></canvas>
        </div>

    </div>
</div>

<script>
var xValues = <?php echo json_encode($xValues); ?>;
var yValues = <?php echo json_encode($yValues); ?>;

var palette = [
    "rgba(45, 45, 247, 0.85)",
    "rgba(40, 167, 69, 0.85)", 
    "rgba(64, 175, 255, 0.85)",
    "rgba(153, 102, 255, 0.85)",
    "rgba(255, 99, 132, 0.85)",
    "rgba(54, 162, 235, 0.85)",
    "rgba(255, 206, 86, 0.85)", 
    "rgba(75, 192, 192, 0.85)", 
    "rgba(231, 76, 60, 0.85)",
    "rgba(52, 73, 94, 0.85)"
];

var barColors = xValues.map(function(name, index) {
    return palette[index % palette.length];
});

var masterData = xValues.map(function(name, index) {
    return { name: name, hours: yValues[index], color: barColors[index] };
});

var myChart = new Chart("myChart", {
    type: "bar",
    data: {
        labels: xValues,
        datasets: [
            { 
                backgroundColor: barColors, 
                label:'On-going',
                data: yValues },
            { 
                backgroundColor: barColors, 
                label:'Pending',
                data: yValues },
            { 
                backgroundColor: barColors, 
                label:'Total',
                data: yValues }
        ]
    },
    options: {
        maintainAspectRatio: false,
        legend: {
            display: true,
        },
        title: { display: true, text: "Interns Total Rendered Hours", fontSize: 16 },
        tooltips: {
            callbacks: {
                label: function(tooltipItem, data) {
                    return data.datasets[0].data[tooltipItem.index] + " Hours"; 
                }
            }
        },
        scales: {
            yAxes: [{ 
                ticks: { 
                    beginAtZero: true,
                    padding: 5 // Space between numbers and the Y-axis line
                } 
            }],
            xAxes: [{
                ticks: {
                    padding: 0,
                    autoSkip: false
                }
            }]
        }
    }
});
</script>
</body>
</html>