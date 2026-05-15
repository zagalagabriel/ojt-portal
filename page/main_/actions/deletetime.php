<?php
    session_start();
    include __DIR__ . "/../../../db.php";
    
    $recordID = $_GET['ID'] ?? null;
    $studentID = $_GET['student'] ?? null;
    
    if($recordID){
        $sql = "DELETE FROM dtr WHERE ID='$recordID'";
        mysqli_query($conn, $sql);
    }
    
    // Redirect back to the student's view page
    header("Location: /ojt_dtr/page/main_/view.php?ID=$studentID");
    exit;
?>