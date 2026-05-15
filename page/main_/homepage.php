<?php
    session_start();
    include __DIR__ . "/../../db.php";
    include __DIR__ . "/../../lib.php";

    if(!isset($_SESSION['username'])){
        header ("Location: /../ojt_dtr/page/login/login.php");
        exit;
    }
    $user = $_SESSION['username'];
    $sql = "SELECT * FROM trainee ORDER BY student_name ASC";
    $res = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Home Page</title>
<link rel="icon" type="image/png" href="../../images/arkray-logo-circle.png">
<link rel="stylesheet" href="../../assets/css/homepage.css?v=<?php echo filemtime('../../assets/css/homepage.css'); ?>">
</head>
<body>
<?php $show_search = true; require_once __DIR__ . "/../nav.php"; 
require_once __DIR__ . "/../sidebar.php";
require_once __DIR__ . "/../footer.php" ?>
<div class="maincontainer">
    <div class="page-header">
    <div>
        <h1 class="page-title">Interns List</h1>
    </div>
    </div>
    <div class="filter-bar">
        <select id="filterDept" onchange="myFunction()">
            <option value="">All Departments</option>
            <?php
                $depts_sql = "SELECT DISTINCT department FROM trainee ORDER BY department ASC";
                $depts_res = mysqli_query($conn, $depts_sql);
                while($d = mysqli_fetch_assoc($depts_res)){
                    echo '<option value="'.htmlspecialchars($d['department']).'">'.htmlspecialchars($d['department']).'</option>';
                }
            ?>
        </select>
        <select id="filterStatus" onchange="myFunction()">
            <option value="">All Status</option>
            <option value="on-going">On-going</option>
            <option value="pending">Pending</option>
        </select>
    </div>
    <div class="table-responsive">
        <table class="table table-light table-striped" id="myTable">
            <thead>
                <tr>
                    <th>INTERN NAME</th>
                    <th>DEPARTMENT</th>
                    <th>SUPERVISOR</th>
                    <th>STATUS</th>
                    <th>MANAGE</th>
                </tr>
            </thead>
            <tbody>
                <tr id="noResults" style="display:none;">
                    <td colspan="6" style="text-align:center; color: black;">No results found.</td>
                </tr>

                <?php while($row = mysqli_fetch_assoc($res)){ 
                    $status_sql = "SELECT COUNT(*) as cnt FROM dtr WHERE student_id = '$row[ID]'";
                    $status_res = mysqli_query($conn, $status_sql);
                    $status_row = mysqli_fetch_assoc($status_res);
                    $has_hours = $status_row['cnt'] > 0;
                ?>
                    <tr>
                        <td><?= htmlspecialchars($row['student_name']) ?></td>
                        <td><?= htmlspecialchars($row['department']) ?></td>
                        <td><?= htmlspecialchars($row['supervisor']) ?></td>

                        <td><?php if($has_hours){ ?>
                        <span class="badge-act">On-going</span>
                        <?php } else { ?>
                        <span class="badge-pen">Pending</span>
                        <?php } ?>
                        </td>
                        
                        <td>
                            <a href="view.php?ID=<?= $row['ID'] ?>" class="btn" id="viewbutton"><i class="fa-regular fa-eye"></i></a>

                            <?php if($_SESSION['role'] === 'admin'){ ?>
                            <a href="editstudent.php?ID=<?= $row['ID'] ?>" class="btn" id="edit"><i class="fa-regular fa-pen-to-square"></i></a>

                            <a href="actions/deletestudent.php?ID=<?= $row['ID'] ?>" class="btn" id="delete" onclick="return confirm('Delete this record?')"><i class="fa-solid fa-trash-can"></i></a>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<script>
var originalRows = [];

window.addEventListener('DOMContentLoaded', () => {
    var table = document.getElementById("myTable");
    if (!table) return;
    var tr = Array.from(table.rows).slice(1);
    originalRows = tr.filter(r => r.id !== "noResults");
});

function myFunction() {
    var input  = (document.getElementById("myInput")?.value || "").toLowerCase();
    var dept   = (document.getElementById("filterDept").value || "").toLowerCase();
    var status = (document.getElementById("filterStatus").value || "").toLowerCase();

    var table = document.getElementById("myTable");
    var tr = Array.from(table.rows).slice(1).filter(r => r.id !== "noResults");
    var found = 0;

    tr.forEach(row => {
        var text      = row.innerText.toLowerCase();
        var rowDept   = row.cells[1]?.innerText.trim().toLowerCase() || "";
        var rowStatus = row.cells[3]?.innerText.trim().toLowerCase() || "";

        var matchSearch = !input  || text.includes(input);
        var matchDept   = !dept   || rowDept === dept;
        var matchStatus = !status || rowStatus === status;

        var show = matchSearch && matchDept && matchStatus;
        row.style.display = show ? "" : "none";
        if(show) found++;
    });

    document.getElementById("noResults").style.display = found === 0 ? "" : "none";
}
</script>
</body>
</html>