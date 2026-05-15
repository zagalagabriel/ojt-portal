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

    while($trainee = mysqli_fetch_assoc($trainee_res)) {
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
<link rel="stylesheet" href="../../assets/css/timelog.css?v=<?php echo filemtime('../../assets/css/timelog.css'); ?>">
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script>
</head>
<body>
<?php require_once __DIR__ . "/../nav.php";
require_once __DIR__ . "/../sidebar.php";
require_once __DIR__ . "/../footer.php";
?>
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
    "rgba(36, 190, 178, 0.85)", 
    "rgba(40, 167, 69, 0.85)",     
    "rgba(49, 151, 235, 0.85)",
    "rgba(153, 102, 255, 0.85)", 
    "rgba(246, 84, 119, 0.85)", 
    "rgba(54, 162, 235, 0.85)",
    "rgba(255, 206, 86, 0.85)", 
    "rgba(75, 192, 192, 0.85)", 
    "rgba(255, 92, 74, 0.85)",
    "rgba(67, 113, 159, 0.85)"
];

var barColors = xValues.map(function(_, index) {
    return palette[index % palette.length];
});

var masterData = xValues.map(function(name, index) {
    return { name: name, hours: yValues[index], color: barColors[index] };
});

var activeFilter = null;

function getDefaultData() {
    return masterData.slice();
}

function getTotalData() {
    return masterData.slice().sort(function(a, b) {
        return b.hours - a.hours;
    });
}

function getOngoingData() {
    return masterData.filter(function(s) {
        return s.hours > 0;
    });
}

function getPendingData() {
    return masterData.filter(function(s) {
        return s.hours === 0;
    });
}

var myChart = new Chart("myChart", {
    type: "bar",
    data: {
        labels: xValues,
        datasets: [{
            backgroundColor: barColors,
            data: yValues
        }]
    },
    options: {
        maintainAspectRatio: false,
        legend: {
            display: true,
            onClick: function(e, legendItem) {
                handleLegendClick(legendItem.text);
            },
            labels: {
                generateLabels: function(chart) {
                    return [
                        { text: "Total",    fillStyle: "rgba(45, 45, 247, 0.85)",  strokeStyle: "rgba(45, 45, 247, 0.85)",  lineWidth: 1 },
                        { text: "On-going", fillStyle: "rgba(40, 167, 69, 0.85)",  strokeStyle: "rgba(40, 167, 69, 0.85)",  lineWidth: 1 },
                        { text: "Pending",  fillStyle: "rgba(255, 110, 69, 0.85)", strokeStyle: "rgba(255, 110, 69, 0.85)", lineWidth: 1 }
                    ];
                }
            }
        },
        title: {
            display: true,
            text: "Interns Total Rendered Hours",
            fontSize: 16
        },
        tooltips: {
            callbacks: {
                label: function(tooltipItem) {
                    return tooltipItem.yLabel + " Hours";
                }
            }
        },
        scales: {
            yAxes: [{
                ticks: {
                    beginAtZero: true,
                    padding: 5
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

function updateChart(dataArray) {
    myChart.data.labels = dataArray.map(function(s) { return s.name; });
    myChart.data.datasets[0].data = dataArray.map(function(s) { return s.hours; });
    myChart.data.datasets[0].backgroundColor = dataArray.map(function(s) {
        return s.color;
    });
    myChart.update();
}

function handleLegendClick(label) {
    var result;

    if (activeFilter === label) {
        activeFilter = null;
        result = getDefaultData();
    } else {
        activeFilter = label;
        if      (label === "Total")    result = getTotalData();
        else if (label === "On-going") result = getOngoingData();
        else if (label === "Pending")  result = getPendingData();
        else                           result = getDefaultData();
    }
    updateChart(result);
}
</script>
</body>
</html>