<?php 

include __DIR__ . '/../../db.php';
require_once __DIR__ . '/../../lib.php';
require_once __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
// use PHPMailer\PHPMailer\PHPMailer;

if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['send_email'])){
    $user_email = $_POST['user_email'];

    $recipient = $user_email;
    $subject = "Example Message";
    $body = "

        Hello $user_email

        This is to inform you that this email has been successfully sent with no errors
    ";

    $mail = new PHPMailer(true);

    try{
        
        $mail->isSMTP();
        $mail->Host = "smtp.gmail.com";
        $mail->SMTPAuth = true;

        $mail->Username = "gabzagala@gmail.com";
        $mail->Password = "gyzdqgihbsyfjsbf";
        $mail->SMTPSecure = "tls";
        $mail->Port = 587;

        $mail->setFrom($mail->Username);
        $mail->addAddress($recipient);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $body;

        if($mail->send()){
            echo "<script>alert('Email Sent!');</script>";
        }
    }catch(Exception $e){
        echo "$mail->ErrorInfo";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Example</title>
</head>
<body>

<div class="card">
    <div class="card-header">
        Send Email Form
    </div>
       <div class="card-body">
         <form action="" method="post">
                <div class="mb-3">
                    <label for="">Enter Email Address of the recipient</label>
                    <input type="email" name="user_email" id="" class="form-control">
                </div>
                <button type="submit" name="send_email">📧Send Email</button>

            </form>
       </div>
</div>
    
</body>
</html>