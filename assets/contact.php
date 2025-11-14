<?php
if($_POST){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    mail('amruthav0709@gmail.com', $subject, $message, "From: ".$email);
    echo "Message sent!";
}
?>
