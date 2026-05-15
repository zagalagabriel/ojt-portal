<?php 
    session_start();
    include __DIR__ . "/../../db.php";
    include __DIR__ . "/../../lib.php";

    if(!isset($_SESSION['username'])){
	header("Location: login.php");
	exit;
    }

    $user = $_SESSION['username'];
    $userID = $_GET['ID'] ?? null;

    if(isset($_POST['add'])){
        $sname = $_POST['studentname'];
        $sschool = $_POST['studentschool'];
        $sprogram = $_POST['studentprogram'];
        $sdpt = $_POST['studentdepartment'];
        $super = $_POST['studentsupervisor'];
        $hours = $_POST['studenthours'];

        $sql = "INSERT INTO trainee(student_name, school, program, department, supervisor, hours) VALUES ('$sname', '$sschool', '$sprogram', '$sdpt', '$super', $hours)";
        $res = mysqli_real_query($conn, $sql);
        
        if($res){
            echo "<script>alert('Student Registered'); window.location.assign('addstudent.php')</script>";
        } else {
            echo "<script>alert('Failed to add'); window.location.assign('addstudent.php')</script>";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <link rel="stylesheet" href="../../assets/css/addstudent.css ?v=<?= filemtime('../../assets/css/addstudent.css'); ?>">
</head>
<body>
<?php require_once __DIR__ . "/../nav.php";?>
<?php 
require_once __DIR__ . "/../footer.php";  ?>
    <div class="maincontainer">   
        <div class="card-container">
            <div class="card-body">
                <form method="POST" autocomplete="off">
                    <div class="form-group">    
                        <label>Student Name:</label>
                        <input type="text" name="studentname" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>School:</label>
                        <input type="text" name="studentschool" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Program:</label>
                        <input type="text" name="studentprogram" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Department:</label>
                        <input type="text" name="studentdepartment" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Supervisor:</label>
                        <input type="text" name="studentsupervisor" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Required Hours:</label>
                        <input type="text" name="studenthours" class="form-control" required>
                    </div>
                    <center>
                        <button type="submit" name="add" class="btn" id="bacon">Submit</button>
                    </center>
                </form>
            </div>
        </div>
    </div>
</body>
</html>