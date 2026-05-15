<?php
    session_start();
    include __DIR__ . "/../../../db.php";
    include __DIR__ . "/../../../lib.php";

    $userID = $_GET['ID'] ?? null;
    
    $sql = "DELETE FROM trainee WHERE ID = '$userID'";
    $res = mysqli_query($conn, $sql);

    if($res){
        header("Location: ../homepage.php");
    }
?>

 