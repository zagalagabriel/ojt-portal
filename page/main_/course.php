<!-- ARRAY/STRING/FUNCTIONS PRACTICE -->
<?php
    session_start();
    include __DIR__ . "/../../db.php";
    include __DIR__ . "/../../lib.php";

    $sql = "SELECT * FROM trainee";
    $res = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../../assets/css/course.css?v=<?php echo filemtime('../../assets/css/course.css'); ?>">
</head>
<body>
<?php require_once __DIR__ . "/../nav.php";
require_once __DIR__ . "/../sidebar.php";?>
    <div class="maincontainer">
        <div class="card">
            <div class="card-body">
                <?php
                   $array = [
                    ["name" => "gab", "age" => "22", "location" => "arkray"],
                    ["name" => "cap", "age" => "100", "location" => "brooklyn"]
                    ];
                    foreach($array as $user){
                        echo "<br>";
                        foreach($user as $key=>$keyvalue){
                            echo $key . ": " . "$keyvalue" . "<br>";
                        }
                    }
                ?>
            </div>
        </div>
    </div>
</body>
</html>