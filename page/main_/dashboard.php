<?php
    session_start();
    include __DIR__ . "/../../db.php";
    include __DIR__ . "/../../lib.php"; 

    if(!isset($_SESSION['username'])){
        header("Location: /ojt_dtr/page/main_/homepage.php");
        exit;
    }

    $all_records = [];
    $trainee_sql = "SELECT ID, student_name FROM trainee";
    $trainee_res = mysqli_query($conn, $trainee_sql);
 
    while($trow = mysqli_fetch_assoc($trainee_res)){
        $student_id = $trow['ID'];
        $name = $trow['student_name'];

        $time_sql = "SELECT time_in, time_out FROM dtr WHERE student_id = '$student_id'";
        $time_res = mysqli_query($conn, $time_sql);

        $totalminutessum = 0;
        while($timerow = mysqli_fetch_assoc($time_res)){
            $total = (strtotime($timerow['time_out']) - strtotime($timerow['time_in'])) / 60;
            if($total > 60){ $total -= 60; }
            $totalminutessum += $total;
        }

        $totalHours = round($totalminutessum / 60, 2);
        $all_records[] = ['name' => $name, 'hours' => $totalHours > 0 ? $totalHours : 0];
    }

    $total_interns = count($all_records);
    $ongoing = count(array_filter($all_records, fn($r) => $r['hours'] > 0));
    $pending = count(array_filter($all_records, fn($r) => $r['hours'] === 0));
    $total_hours = round(array_sum(array_column($all_records, 'hours')), 2);

    // chatgpt logic
    $recent_interns = [];
    if(count($all_records) <= 4){
        $recent_interns = $all_records;
    } else {
        $keys = array_rand($all_records, 4); // array_rand returns keys
        foreach($keys as $k){
            $recent_interns[] = $all_records[$k];
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - OJT DTR System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/dashboard.css?v=<?= filemtime('../../assets/css/dashboard.css'); ?>">
</head>
<body>
<?php require_once __DIR__ . "/../nav.php"; 
require_once __DIR__ . "/../sidebar.php";
require_once __DIR__ . "/../footer.php" ?>

    <div class="maincontainer">
        <div class="dash-inner">
            <div class="page-header">
                <div>
                    <h1 class="page-title">Dashboard</h1>
                    <p class="page-subtitle">Welcome back, <?= htmlspecialchars($_SESSION['username']) ?>. Here's what's happening.</p>
                </div>
            </div>

            <div class="stat-grid">
                <div class="stat-card stat-blue">
                    <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
                    <div class="stat-info">
                        <span class="stat-value"><?= $total_interns ?></span>
                        <span class="stat-label">Total Interns</span>
                    </div>
                </div>
                <div class="stat-card stat-green">
                    <div class="stat-icon"><i class="fa-solid fa-circle-check"></i></div>
                    <div class="stat-info">
                        <span class="stat-value"><?= $ongoing ?></span>
                        <span class="stat-label">On-going</span>
                    </div>
                </div>
                <div class="stat-card stat-orange">
                    <div class="stat-icon"><i class="fa-solid fa-hourglass-half"></i></div>
                    <div class="stat-info">
                        <span class="stat-value"><?= $pending ?></span>
                        <span class="stat-label">Pending</span>
                    </div>
                </div>
                <div class="stat-card stat-purple">
                    <div class="stat-icon"><i class="fa-solid fa-clock"></i></div>
                    <div class="stat-info">
                        <span class="stat-value"><?= $total_hours ?></span>
                        <span class="stat-label">Total Hours Logged</span>
                    </div>
                </div> 
            </div>

            <div class="bottom-grid">

                <div class="dash-card">
                    <div class="card-head">
                        <span class="card-title">Interns List</span>
                        <a href="homepage.php" class="card-action">View all <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Hours</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent_interns as $r){ ?>
                            <tr>
                                <td>
                                    <div class="intern-cell">
                                        <?= htmlspecialchars($r['name']) ?>
                                    </div>
                                </td>
                                <td><?= $r['hours'] > 0 ? $r['hours'] . ' hrs' : '—' ?></td>
                                <td>
                                    <?php if($r['hours'] > 0){ ?>
                                    <span class="badge badge-green">On-going</span>
                                    <?php } else { ?>
                                    <span class="badge badge-gray">Pending</span>
                                    <?php } ?>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <!-- claude mini Chart -->
                <div class="dash-card">
                    <div class="card-head">
                        <span class="card-title">Hours Summary</span>
                        <a href="../bar_chart/index.php" class="card-action">Full chart <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                    <div class="chart-wrap">
                        <canvas id="dashChart"></canvas>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const chartData = <?= json_encode($all_records); ?>;
        const palette = [
            'rgba(20, 46, 121,0.75)', 'rgba(42, 93, 176,0.75)',
            'rgba(68, 121, 207,0.75)', 'rgba(48, 78, 167, 0.75)',
            'rgba(66,133,244,0.75)', 'rgba(20, 46, 121,0.75)',
            'rgba(42, 93, 176,0.75)', 'rgba(68, 121, 207,0.75)',
            'rgba(20, 46, 121,0.75)', 'rgba(66,133,244,0.75)',
        ];
        new Chart(document.getElementById('dashChart'), {
            type: 'bar',
            data: {
                labels: chartData.map(r => r.name.split(' ')[0]),
                datasets: [{
                    data: chartData.map(r => r.hours),
                    backgroundColor: chartData.map((_, i) => palette[i % palette.length]),
                    borderRadius: 4,
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' }, ticks: { font: { size: 11 } } },
                    x: { grid: { display: false }, ticks: { font: { size: 10 } } }
                }
            }
        });
    </script>
</body>
</html>