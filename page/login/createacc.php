<?php 
    include __DIR__ . "/../../db.php";
    include __DIR__ . "/../../lib.php";

    $errorMessage = "";

    if(isset($_POST['create'])){
        $user = $_POST['username'];
        $pass = $_POST['password'];
        $repass = $_POST['re_pass'];
        
        if($pass != $repass){
            $errorMessage = "Passwords do not match";
        } elseif (!preg_match('/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/', $pass)){ $errorMessage = "Password must have 8 or more characters, 1 uppercase, 1 number, 1 special character (!, ., #, _, -).";
        } else { 
            $hash = password_hash($pass, PASSWORD_DEFAULT);
        
            $sql = "INSERT INTO accounts(username, password) VALUES ('$user', '$hash')";
            $res = mysqli_query($conn, $sql);
        
            if($res){
                echo "<script>alert('Account Created'); window.location.assign('login.php');</script>";
            } else {
                echo "<script>alert('Failed to Create'); window.location.assign('login.php');</script>";
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create New Account</title>
<link rel="icon" type="image/png" href="../../images/arkray-logo-circle.png">
<link rel="stylesheet" href="../../assets/css/common.css?v=<?php echo filemtime('../../assets/css/common.css'); ?>">
</head>
<body>
    <div class="maincontainer">
        <div class="login-info">
            <h1>Arkray OJT Portal</h1>
            <p>Internship Records Management System</p>
        </div>
        <div class="login-card">
            <a href="login.php" class="btn btn-lg" id="back"><i class="fa-solid fa-chevron-left"></i></a>
            <form action="" method="post" autocomplete="off">
                <h2>Create New Account</h2>

                <div class="input-group">
                    <input type="text" name="username" placeholder="Username" class="form-control" required value="<?= htmlspecialchars($user ?? '') ?>">
                </div>

                <div class="input-group">
                    <input type="password" name="password" placeholder="Password" class="form-control" required>
                </div>

                <div class="input-group">
                    <input type="password" name="re_pass" placeholder="Confirm Password" class="form-control" required>
                </div>

                <div class="text-muted" style="font-size:0.85em;">Password must contain 8 or more characters, 1 uppercase, 1 number, and 1 special character (!, ., #, _, -). </div>

                <div style="width:100%; text-align:left !important;">
                    <div id="pwd-checklist" style="display:none; font-size:0.85em; margin-top:4px;">
                        <div id="chk-upper" class="text-danger"><i class="fa-solid fa-arrow-right fa-sm"></i> 1 Uppercase letter</div>
                        <div id="chk-number" class="text-danger"><i class="fa-solid fa-arrow-right fa-sm"></i> 1 Number</div>
                        <div id="chk-special" class="text-danger"><i class="fa-solid fa-arrow-right fa-sm"></i> 1 Special character</div>
                        <div id="chk-length" class="text-danger"><i class="fa-solid fa-arrow-right fa-sm"></i> 8 Characters minimum</div>
                    </div>
                </div>

                <?php if($errorMessage != ""): ?>
                    <div class="text-danger"><?php echo $errorMessage; ?></div>
                <?php endif; ?>
                
                <button class="btn btn-primary" name="create">Create Account</button>
            </form>
        </div>
    </div>
    <?php require_once __DIR__ . "/../footer.php"; ?>
<script>
const pwd = document.querySelector('input[name="password"]');
const checklist = document.getElementById('pwd-checklist');

pwd.addEventListener('focus', () => checklist.style.display = 'block');
pwd.addEventListener('blur', () => checklist.style.display = 'none');
pwd.addEventListener('input', () => {
    const v = pwd.value;
    check('chk-upper', /[A-Z]/.test(v));
    check('chk-number', /[0-9]/.test(v));
    check('chk-special', /[\W_]/.test(v));
    check('chk-length', v.length >= 8);
});

function check(id, valid) {
    const el = document.getElementById(id);
    el.className = valid ? 'text-success' : 'text-danger';
}

// --- Confirm password live match indicator ---
const repwd = document.querySelector('input[name="re_pass"]');
let debounceTimer;

repwd.addEventListener('input', () => {
    clearTimeout(debounceTimer);
    repwd.style.outline = '';
    repwd.style.boxShadow = '';

    debounceTimer = setTimeout(() => {
        const matches = repwd.value === pwd.value;
        repwd.style.outline = 'none';
        repwd.style.boxShadow = matches
            ? '0 0 0 1.5px rgba(24, 214, 68, 0.5)'
            : '0 0 0 1.5px rgba(255, 13, 37, 0.6)';
    }, 500);
});

repwd.addEventListener('blur', () => {
    clearTimeout(debounceTimer);
    if (repwd.value === '') {
        repwd.style.outline = '';
        repwd.style.boxShadow = '';
    }
});
</script>
</body>
</html>