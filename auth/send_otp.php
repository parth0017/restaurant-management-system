<?php
    Session_start();
    
    $mail=$_POST['mail'];
    // echo $email;

    $pwd = rand(100000,999999);
    // echo $pwd;
    mail($mail,"Subject",$pwd);
    header("location:otp_form.php");
    $_SESSION['otpx']=$pwd;
?>