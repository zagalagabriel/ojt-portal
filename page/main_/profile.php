<?php
    session_start();
    include __DIR__ . "/../../db.php";
    include __DIR__ . "/../../lib.php";

    if(!isset($_SESSION['username'])){
        header("Location: homepage.php");
        exit;
    }

    $username = $_SESSION['username'];
    $role = $_SESSION['role'] ?? 'user';

    $acc_sql = "SELECT * FROM accounts WHERE username = '$username'";
    $acc_res = mysqli_query($conn, $acc_sql);
    $acc = mysqli_fetch_assoc($acc_res);

    $full_name = (!empty(trim($acc['full_name'] ?? '')) && strtolower(trim($acc['full_name'])) !== 'root') ? trim($acc['full_name']) : '';
    $email = $acc['email'] ?? '';

    $name_parts = explode(' ', trim($full_name), 2);
    $first_name = $name_parts[0] ?? '';
    $last_name = $name_parts[1] ?? '';

    $upload_dir = __DIR__ . "/../../assets/pfp/";
    $pfp_web = "/ojt_dtr/assets/pfp/" . $username . ".png";
    $pfp_file = $upload_dir . $username . ".png";
    $has_pfp = file_exists($pfp_file);

    $success = '';
    $error = '';
    $edit_mode = isset($_GET['edit']);

    if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['pfp']) && $_FILES['pfp']['error'] !== UPLOAD_ERR_NO_FILE){
        $file = $_FILES['pfp'];
        $allowed = ['image/png','image/jpeg','image/jpg'];
        if(!in_array($file['type'], $allowed)){
            $error = "Only PNG or JPG files are allowed.";
        } elseif($file['size'] > 2 * 1024 * 1024){
            $error = "File size must be under 2MB.";
        } else {
            if(!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            if(move_uploaded_file($file['tmp_name'], $upload_dir . $username . ".png")){
                $success = "Profile picture updated.";
                $has_pfp = true;
            } else {
                $error = "Upload failed. Check folder permissions.";
            }
        }
    }

    if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_avatar'])){
        if($has_pfp){ unlink($pfp_file); $has_pfp = false; $success = "Avatar removed."; }
    }

    if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_profile'])){
        $new_first = mysqli_real_escape_string($conn, trim($_POST['first_name'] ?? ''));
        $new_last = mysqli_real_escape_string($conn, trim($_POST['last_name']  ?? ''));
        $new_email = mysqli_real_escape_string($conn, trim($_POST['email'] ?? ''));
        $new_full = trim($new_first . ' ' . $new_last);
        mysqli_query($conn, "UPDATE accounts SET full_name='$new_full', email='$new_email' WHERE username='$username'");
        $success = "Changes saved.";
        $full_name = $new_full;
        $email = $new_email;
        $first_name = $new_first;
        $last_name = $new_last;
        $edit_mode = false;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="icon" type="image/png" href="../../images/arkray-logo-circle.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/profile.css?v=<?= filemtime('../../assets/css/profile.css') ?>">
</head>
<body>
<?php require_once __DIR__ . "/../nav.php";
require_once __DIR__ . "/../sidebar.php";
require_once __DIR__ . "/../footer.php"; ?>

<div class="maincontainer">

    <div class="page-header">
        <h1 class="page-title">Profile</h1>
    </div>

    <?php if($success): ?>
        <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= $success ?></div>
    <?php elseif($error): ?>
        <div class="alert alert-error"><i class="fa-solid fa-circle-xmark"></i> <?= $error ?></div>
    <?php endif; ?>

    <div class="profile-card">

        <!-- header -->
        <div class="pc-header">
            <div class="pc-avatar-wrap" id="avatarWrap">
                <?php if($has_pfp): ?>
                    <img src="<?= $pfp_web ?>?v=<?= time() ?>" class="pc-avatar-img" id="avatarPreview">
                <?php else: ?>
                    <div class="pc-avatar-initials" id="avatarInitials">
                        <?= strtoupper(substr($username, 0, 1)) ?>
                    </div>
                <?php endif; ?>
                <label for="pfpInput" class="pc-camera"><i class="fa-solid fa-camera"></i></label>
            </div>

            <div class="pc-header-info">
                <h2 class="pc-name"><?= htmlspecialchars($full_name ?: $username) ?></h2>
                <span class="pc-role-badge">
                    <?php if($role === 'admin'): ?>
                        <i class="fa-solid fa-shield-halved"></i> Admin
                    <?php else: ?>
                        <i class="fa-solid fa-user"></i> User
                    <?php endif; ?>
                </span>
            </div>
            <div class="pc-header-btns">
                <form method="POST" enctype="multipart/form-data" id="pfpForm" style="display:inline;">
                    <input type="file" id="pfpInput" name="pfp" accept="image/png,image/jpeg" style="display:none;">
                    <button type="button" class="btn-photo" onclick="document.getElementById('pfpInput').click()">
                        <i class="fa-solid fa-camera"></i> Change Photo
                    </button>
                </form>
                <form method="POST" style="display:inline;">
                    <button type="submit" name="delete_avatar" class="btn-remove" onclick="return confirm('Remove this image?')">
                        <i class="fa-solid fa-trash-can"></i> Remove
                    </button>
                </form>
            </div>
        </div>
        <hr class="pc-divider">
        <!-- info section -->
        <div class="pc-section">
            <div class="pc-section-head">
                <span class="pc-section-title">Personal Information</span>
                <?php if(!$edit_mode): ?>
                    <a href="?edit=1" class="btn-edit"><i class="fa-regular fa-pen-to-square"></i> Edit</a>
                <?php endif; ?>
            </div>
            <?php if($edit_mode): ?>
            <form method="POST">
                <div class="pc-grid">
                    <div class="pc-field">
                        <label class="pc-label">Full Name</label>
                        <input type="text" name="first_name" class="pc-input" value="<?= htmlspecialchars($full_name) ?>" placeholder="Full name">
                    </div>
                    <div class="pc-field">
                        <label class="pc-label">Username</label>
                        <input type="text" class="pc-input pc-disabled" value="<?= htmlspecialchars($username) ?>" disabled>
                    </div>
                    <div class="pc-field">
                        <label class="pc-label">Role</label>
                        <input type="text" class="pc-input pc-disabled" value="<?= ucfirst($role) ?>" disabled>
                    </div>
                    <div class="pc-field">
                        <label class="pc-label">Email Address</label>
                        <input type="email" name="email" class="pc-input" value="<?= htmlspecialchars($email) ?>" placeholder="email@example.com">
                    </div>
                </div>
                <div class="pc-form-actions">
                    <button type="submit" name="save_profile" class="btn-save">Save Changes</button>
                    <a href="profile.php" class="btn-cancel">Cancel</a>
                </div>
            </form>

            <?php else: ?>
            <div class="pc-grid">
                <div class="pc-field">
                <span class="pc-label">Full Name</span>
                <span class="pc-value"><?= htmlspecialchars($full_name ?: '—') ?></span>
                </div>
                <div class="pc-field">
                    <span class="pc-label">Username</span>
                    <span class="pc-value"><?= htmlspecialchars($username) ?></span>
                </div>
                <div class="pc-field">
                    <span class="pc-label">Role</span>
                    <span class="pc-value"><?= ucfirst($role) ?></span>
                </div>
                <div class="pc-field">
                    <span class="pc-label">Email Address</span>
                    <span class="pc-value"><?= htmlspecialchars($email ?: '—') ?></span>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.getElementById('pfpInput').addEventListener('change', function(){
    if(this.files && this.files[0]){
        const reader = new FileReader();
        reader.onload = e => {
            const initials = document.getElementById('avatarInitials');
            if(initials) initials.remove();
            let preview = document.getElementById('avatarPreview');
            if(!preview){
                preview = document.createElement('img');
                preview.id = 'avatarPreview';
                preview.className = 'pc-avatar-img';
                document.getElementById('avatarWrap').insertBefore(preview, document.getElementById('avatarWrap').firstChild);
            }
            preview.src = e.target.result;
        };
        reader.readAsDataURL(this.files[0]);
        document.getElementById('pfpForm').submit();
    }
});
</script>
</body>
</html>