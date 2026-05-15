<?php
    session_start();
    include __DIR__ . "/../../db.php";
    include __DIR__ . "/../../lib.php"; 

    if(!isset($_SESSION['username'])){
        header("Location: /ojt_dtr/page/main_/homepage.php");
        exit;
    }

    $all_records = [];
    $trainee_sql = "SELECT ID, student_name, hours as required_hours FROM trainee";
    $trainee_res = mysqli_query($conn, $trainee_sql);

    while($trow = mysqli_fetch_assoc($trainee_res)){
        $student_id = $trow['ID'];
        $name = $trow['student_name'];
        $required = $trow['required_hours'] > 0 ? $trow['required_hours'] : 1;

        $time_sql = "SELECT time_in, time_out FROM dtr WHERE student_id = '$student_id'";
        $time_res = mysqli_query($conn, $time_sql);

        $totalminutessum = 0;
        while($timerow = mysqli_fetch_assoc($time_res)){
            $total = (strtotime($timerow['time_out']) - strtotime($timerow['time_in'])) / 60;
            if($total > 60){ $total -= 60; }
            $totalminutessum += $total;
        }

        $totalHours = round($totalminutessum / 60, 2);
        $percent = min(round(($totalHours / $required) * 100, 1), 100);

        $all_records[] = [
            'name' => $name,
            'hours' => $totalHours > 0 ? $totalHours : 0,
            'required' => $required,
            'percent' => $percent,
            'index' => count($all_records),
            'id' => $student_id
        ];
    }
    // Stats
    $ongoing = array_filter($all_records, fn($r) => $r['hours'] > 0);
    $pending = array_filter($all_records, fn($r) => $r['hours'] === 0);
    $total_hours = round(array_sum(array_column($all_records, 'hours')), 2);
    // $average = 

    // Top 3
    $sorted = $all_records;
    usort($sorted, fn($a, $b) => $b['hours'] <=> $a['hours']);
    $top3 = array_slice($sorted, 0, 3);
?>
<!DOCTYPE html>
<html lang="en">
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Summary</title>
    <link rel="stylesheet" href="../bar_chart/style.css?v=<?= filemtime('../bar_chart/style.css'); ?>">
</head>
<body>
<?php require_once __DIR__ . "/../nav.php";
require_once __DIR__ . "/../sidebar.php";  
require_once __DIR__ . "/../footer.php" ?> 
    <div class="maincontainer">
        <div class="page-header">
            <div>
                <h1 class="page-title">Training Hours Summary</h1>
                <p class="page-subtitle">As of, <?= date('M d, Y') ?>.</p>
            </div>
        </div>

        <div class="card">
            <div class="chart">
                <canvas id="myChart"></canvas>
            </div>
        </div>

        <!-- claude logic -->
        <div class="details-card">
            <div class="details-section">
                <p class="details-label">Top Performers</p>
                <?php foreach($top3 as $i => $r): ?>
                    <div class="top-performer-row" data-index="<?= $r['index'] ?>">
                    <div class="performer-info">
                        <span class="performer-name"><?= htmlspecialchars($r['name']) ?></span>
                        <div class="performer-bar-wrap">
                            <div class="performer-bar" style="width:<?= $r['percent'] ?>%"></div>
                        </div>
                        <span class="performer-pct"><?= $r['percent'] ?>%</span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <hr class="details-divider">

            <div class="details-section">
                <p class="details-label">Status</p>
                <div class="status-row">
                    <span class="status-dot dot-green"></span>
                    <span class="status-text">On-going</span>
                    <span class="status-count"><?= count($ongoing) ?></span>
                </div>
                <div class="status-row">
                    <span class="status-dot dot-gray"></span>
                    <span class="status-text">Pending</span>
                    <span class="status-count"><?= count($pending) ?></span>
                </div>
            </div>

            <hr class="details-divider">

            <div class="details-section">
                <p class="details-label">Total Hours Logged</p>
                <p class="total-hours-value"><?= $total_hours ?> <span class="total-hours-unit">hours</span></p>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script> const chartData = <?= json_encode($all_records); ?>; </script>

<script>
// claude logic 
const ctx = document.getElementById('myChart');
const ongoing = chartData.map(r => r.hours > 0 ? r.hours : null);
const pending = chartData.map(r => r.hours === 0 ? 0.5 : null);

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: chartData.map(r => {
            const parts = r.name.trim().split(' ');
            return parts[0] + ' ' + parts[parts.length - 1].charAt(0) + '.';
        }),
        datasets: [
            {
                label: 'On-going',
                data: ongoing,
                backgroundColor: [
                    'rgba(40, 80, 190, 0.75)', 'rgba(65, 125, 225, 0.75)', 
                    'rgba(90, 155, 255, 0.75)', 'rgba(65, 105, 225, 0.75)', 
                    'rgba(66, 133, 244, 0.75)', 'rgba(40, 80, 190, 0.75)',  
                    'rgba(65, 125, 225, 0.75)', 'rgba(90, 155, 255, 0.75)', 
                    'rgba(40, 80, 190, 0.75)', 'rgba(66, 133, 244, 0.75)'  
                ],
                borderColor: [
                    'rgba(40, 80, 190, 1)', 'rgba(65, 125, 225, 1)', 
                    'rgba(90, 155, 255, 1)', 'rgba(65, 105, 225, 1)', 
                    'rgba(66, 133, 244, 1)', 'rgba(40, 80, 190, 1)',  
                    'rgba(65, 125, 225, 1)', 'rgba(90, 155, 255, 1)', 
                    'rgba(40, 80, 190, 1)', 'rgba(66, 133, 244, 1)'  
                ],
                borderWidth: 1,
                skipNull: true,
            },
            {
                label: 'Pending',
                data: pending,
                backgroundColor: 'rgba(180, 180, 180, 0.4)',
                borderColor: 'rgba(180,180,180,1)',
                borderWidth: 1,
                skipNull: true,
            },
        ],
    },
    options: {
        onClick: (e, elements) => {
        if (elements.length > 0) {
            const index = elements[0].index;
            const id = chartData[index].id;
            window.location.href = `../main_/view.php?ID=${id}`;
        }
        },
        onHover: (e, elements) => {
            e.native.target.style.cursor = elements.length > 0 ? 'pointer' : 'default';
        },
        responsive: true,
        maintainAspectRatio: false,
        // claude logic
        plugins: {
            title: { display: true, text: "Interns On-going Rendered Hours", font: {size: 16} },
            legend: { display: true, labels: { color: '#555', font: { size: 11 } } },
            tooltip: {
                callbacks: {
                    title: function(context) { return chartData[context[0].dataIndex].name; },
                    label: function(context) {
                        if(context.dataset.label === 'Pending') return 'Pending — No hours logged';
                        return `${context.dataset.label}: ${context.raw} hrs`;
                    }
                }
            }
        },
        scales: {
            y: { beginAtZero: true },
            x: { ticks: { maxRotation: 15, minRotation: 15, autoSkip: false } }
        }
    }
});

const chartColors = [
    'rgba(40, 80, 190, 0.75)', 'rgba(65, 125, 225, 0.75)', 
    'rgba(90, 155, 255, 0.75)', 'rgba(65, 105, 225, 0.75)', 
    'rgba(66, 133, 244, 0.75)', 'rgba(40, 80, 190, 0.75)',  
    'rgba(65, 125, 225, 0.75)', 'rgba(90, 155, 255, 0.75)', 
    'rgba(40, 80, 190, 0.75)', 'rgba(66, 133, 244, 0.75)' 
];
// claude logic
document.querySelectorAll('[data-index]').forEach((el, i) => {
    const idx = parseInt(el.getAttribute('data-index'));
    el.querySelector('.performer-bar').style.background = chartColors[idx % chartColors.length];
});
</script>
</body>
</html>