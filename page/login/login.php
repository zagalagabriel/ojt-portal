<?php
    ini_set('session.gc_maxlifetime', 259200);
    session_set_cookie_params(259200);
    session_start();

    if(isset($_SESSION['username'])){
        header("Location: /ojt_dtr/page/main_/dashboard.php");
        exit;
    }

    include __DIR__ . "/../../db.php";
    include __DIR__ . "/../../lib.php";

    $errorMessage = "";

    if(isset($_POST['login'])){
        $user = $_POST['username'];
        $pass = $_POST['password'];

        $sql = "SELECT * FROM accounts WHERE username = '$user'";
        $res = mysqli_query($conn, $sql);

        if($row = mysqli_fetch_assoc($res)){
            if(password_verify($pass, $row['password'])){
                $_SESSION['username'] = $row['username'];
                $_SESSION['role'] = $row['role'];
                $_SESSION['full_name'] = $row['full_name']; 
                $_SESSION['email'] = $row['email'];
                setcookie(session_name(), session_id(), time() + 259200, '/');
                header("Location: /ojt_dtr/page/main_/dashboard.php");
                exit;
            } else {
                $errorMessage = "Incorrect Password";
            }
        } else {
            $errorMessage = "Incorrect Username";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>OJT Tracker</title>
<link rel="icon" type="image/png" href="../../images/arkray-logo.jpg">
<link rel="stylesheet" href="../../assets/css/common.css ?v=<?php echo filemtime('../../assets/css/common.css'); ?>">
</head>
<body>
<div class="maincontainer">
    <div class="login-info">
        <h1>Arkray OJT Portal</h1>
        <p>Internship Records Management System</p>
    </div>
    <div class="login-card">
        <form action="" method="post" autocomplete="off">
            <h2>Log In</h2>

            <div class="input-group">
                <input type="text" name="username" placeholder="Username" class="form-control" required value="<?= htmlspecialchars($user ?? '') ?>">
            </div>
            <div class="input-group">
                <input type="password" name="password" placeholder="Password" class="form-control" required value="<?= htmlspecialchars($pass ?? '') ?>">
            </div>
            <?php if($errorMessage != ""){ ?>
                <div class="text-danger">
                    <?php echo $errorMessage; ?>
                </div>
            <?php } ?>

            <button class="btn btn-primary" name="login">Log In</button>

            <div class="link">
                <a class="btn btn-outline-secondary text-dark" id="createbutton" href="../login/createacc.php">Create New Account</a>
            </div>
        </form>
    </div>
</div>
<?php require_once __DIR__ . "/../footer.php"; ?>
</body>
</html>