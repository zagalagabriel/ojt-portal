<?php
    session_start();
    include __DIR__ . "/../../db.php";
    include __DIR__ . "/../../lib.php";

    $userID = $_GET['ID'] ?? null;
    if(!isset($_SESSION['username'])){
        header("Location: homepage.php");
        exit;
    }

    if(!$userID){
        header("Location: homepage.php");
        exit;
    }
    
    if(isset($_POST['save'])){
        $names = $_POST['sname'];
        $schools = $_POST['sschool'];
        $programs = $_POST['sprogram'];
        $dpts = $_POST['sdpt'];
        $visors = $_POST['svisor'];
        $hourss = $_POST['shours'];

        $upd = "UPDATE trainee SET
        student_name = '$names',
        school = '$schools',
        program = '$programs',
        department = '$dpts',
        supervisor = '$visors', 
        hours = '$hourss' 
        WHERE ID = '$userID'";
        $updres = mysqli_query($conn, $upd);
    
        if($updres){
            header("Location: homepage.php");
            exit;
        } else {
            echo "<script>alert('failed to update info'); window.location.assign('editstudent.php');</script>";
        }
    }
    $sql = "SELECT * FROM trainee WHERE ID = '$userID'";
    $res = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Info</title>
    <link rel="icon" type="image/png" href="../../images/arkray-logo-circle.png">
    <link rel="stylesheet" href="../../assets/css/editstudent.css?v=<?php echo filemtime('../../assets/css/editstudent.css'); ?>">
</head>
<body>
<?php require_once __DIR__ . "/../nav.php";
require_once __DIR__ . "/../sidebar.php";
require_once __DIR__ . "/../footer.php";
?>
    <div class="maincontainer">
    <div class="table-responsive">
        <form method="post" autocomplete="off">
            <table class="table table-light table-striped" id="myTable">
            <thead>
                <tr>
                    <th>STUDENT NAME</th>
                    <th>SCHOOL</th>
                    <th>PROGRAM</th>
                    <th>DEPARTMENT</th>
                    <th>SUPERVISOR</th>
                    <th>HOURS REQUIRED</th>
                </tr>
            </thead>
            <tbody>
                <tr id="noResults" style="display:none;">
                    <td colspan="6" style="text-align:center; color: black;">No results found.</td>
                </tr>

                <?php if($row = mysqli_fetch_assoc($res)){ ?>
                    <tr>
                        <td><input type="text" name="sname" value="<?= htmlspecialchars($row['student_name']) ?>"></td>
                        <td><input type="text" name="sschool" value="<?= htmlspecialchars($row['school']) ?>"></td>
                        <td><input type="text" name="sprogram" value="<?= htmlspecialchars($row['program']) ?>"></td>
                        <td><input type="text" name="sdpt" value="<?= htmlspecialchars($row['department']) ?>"></td>
                        <td><input type="text" name="svisor" value="<?= htmlspecialchars($row['supervisor']) ?>"></td>
                        <td><input type="text" name="shours" value="<?= htmlspecialchars($row['hours']) ?>"></td>
                    </tr>
                <?php } ?>
            </tbody>
                <button class="btn" name="save" id="savebtn" type="submit">Save</button>
        </table>
        </form>
    </div>
</div>
</body>
</html>