<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// require 'vendor/autoload.php'; 


if (isset($_POST["sendmail"])) {
    require '../vendor/autoload.php';

    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $message = $_POST["message"];
    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com'; // Your SMTP server
    $mail->SMTPAuth = true;
    $mail->Username = 'ahmad200507fdc@gmail.com'; // Your Mailtrap username
    $mail->Password = 'pmpr dxzy aovz rikz'; // Your Mailtrap password
    // $mail->SMTPSecure = 'tls';
    // $mail->Port = 587;

    // Sender and recipient settings
    $mail->setFrom($email, $name);
    $mail->addAddress('ahmad200507fdc@gmail.com', $name);

    // Sending plain text email
    $mail->isHTML(false); // Set email format to plain text
    $mail->Subject = $name;
    $mail->Body    = $message;

    // Send the email
    if (!$mail->send()) {
        echo 'Message could not be sent. Mailer Error: ' . $mail->ErrorInfo;
    } else {
        echo "<script>window.location.href = 'contact.php';</script>";
    }
}
