<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

header('Content-Type: application/json');

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$error = [];

// VALIDATION
if (empty($_POST['fullname']) || !preg_match('/^[a-zA-Z\s]{2,}$/', $_POST['fullname'])) {
    $error[] = "Enter a valid Full Name";
}
if (empty($_POST['email']) || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    $error[] = "Enter a valid Email";
}
if (empty($_POST['phone']) || !preg_match('/^[6-9]\d{9}$/', $_POST['phone'])) {
    $error[] = "Enter a valid 10-digit Mobile Number";
}
if (empty($_POST['position'])) {
    $error[] = "Please select a Position";
}
if (empty($_POST['message'])) {
    $error[] = "Message is required";
}
if (empty($_FILES['resume']['name'])) {
    $error[] = "Please upload your Resume";
}

if (!empty($error)) {
    echo json_encode(["status" => "error", "message" => implode("<br>", $error)]);
    exit;
}

try {
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host       = "smtp.gmail.com";
    $mail->SMTPAuth   = true;
       $mail->Username   = 'netcomenquiry@gmail.com'; 
       $mail->Password   = 'lorxmjvbuvbepuqp';        // Replace with Gmail App Password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;

    $mail->setFrom("sales@mpstechnofab.com", "Career Application - Website");
    $mail->addAddress("sales@mpstechnofab.com"); // Your HR email

    // Attach Resume
    if (!empty($_FILES['resume']['tmp_name'])) {
        $mail->addAttachment($_FILES['resume']['tmp_name'], $_FILES['resume']['name']);
    }

    $mail->isHTML(true);
    $mail->Subject = "New Career Application - " . htmlspecialchars($_POST['position']);
    $mail->Body = "
        <h2>New Career Application</h2>
        <table border='1' cellpadding='5' cellspacing='0'>
            <tr><td><strong>Full Name:</strong></td><td>" . htmlspecialchars($_POST['fullname']) . "</td></tr>
            <tr><td><strong>Email:</strong></td><td>" . htmlspecialchars($_POST['email']) . "</td></tr>
            <tr><td><strong>Phone:</strong></td><td>" . htmlspecialchars($_POST['phone']) . "</td></tr>
            <tr><td><strong>Position:</strong></td><td>" . htmlspecialchars($_POST['position']) . "</td></tr>
            <tr><td><strong>Message:</strong></td><td>" . nl2br(htmlspecialchars($_POST['message'])) . "</td></tr>
        </table>
    ";

    $mail->send();

    // Auto-reply to candidate
    $autoReply = new PHPMailer(true);
    $autoReply->isSMTP();
    $autoReply->Host       = "smtp.gmail.com";
    $autoReply->SMTPAuth   = true;
       $mail->Username   = 'netcomenquiry@gmail.com'; 
       $mail->Password   = 'lorxmjvbuvbepuqp'; 
    $autoReply->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $autoReply->Port       = 465;

    $autoReply->setFrom("sales@mpstechnofab.com", "MPS Techno Fab Pvt. Ltd.");
    $autoReply->addAddress($_POST['email']);
    $autoReply->isHTML(true);
    $autoReply->Subject = "Thank You for Your Application";
    $autoReply->Body = "Dear " . htmlspecialchars($_POST['fullname']) . ",<br><br>
        Thank you for applying for the position of <b>" . htmlspecialchars($_POST['position']) . "</b>.<br>
        Our HR team will review your application and get back to you shortly.<br><br>
        Regards,<br>HR Team,<br>MPS Techno Fab Pvt. Ltd.";

    $autoReply->send();

    echo json_encode(["status" => "success"]);

} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => "Mailer Error: " . $e->getMessage()]);
}
