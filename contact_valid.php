<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

header('Content-Type: application/json');

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// Collect POST data
$name    = $_POST['name'] ?? '';
$email   = $_POST['email'] ?? '';
$phone   = $_POST['phone'] ?? '';
$message = $_POST['message'] ?? '';

$error = [];

// VALIDATION
if (empty($name) || !preg_match('/^[a-zA-Z\s]{2,}$/', $name)) {
    $error[] = "Enter a valid Full Name";
}
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error[] = "Enter a valid Email";
}
if (empty($phone) || !preg_match('/^[6-9]\d{9}$/', $phone)) {
    $error[] = "Enter a valid 10-digit Phone Number";
}
if (empty($message)) {
    $error[] = "Message is required";
}

if (!empty($error)) {
    echo json_encode(["status" => "error", "message" => implode("<br>", $error)]);
    exit;
}

try {
    // SEND EMAIL TO ADMIN
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host       = "smtp.gmail.com";
    $mail->SMTPAuth   = true;
       $mail->Username   = 'netcomenquiry@gmail.com'; 
       $mail->Password   = 'lorxmjvbuvbepuqp'; 
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;

    $mail->setFrom("sales@mpstechnofab.com", "Website Contact Form");
    $mail->addAddress("sales@mpstechnofab.com"); // Your email

    $mail->isHTML(true);
    $mail->Subject = "New Contact Message from Website";
    $mail->Body = "
        <h2>New Contact Message</h2>
        <table border='1' cellpadding='5' cellspacing='0'>
            <tr><td><strong>Full Name:</strong></td><td>" . htmlspecialchars($name) . "</td></tr>
            <tr><td><strong>Email:</strong></td><td>" . htmlspecialchars($email) . "</td></tr>
            <tr><td><strong>Phone:</strong></td><td>" . htmlspecialchars($phone) . "</td></tr>
            <tr><td><strong>Message:</strong></td><td>" . nl2br(htmlspecialchars($message)) . "</td></tr>
        </table>
    ";

    $mail->send();

    // AUTO-REPLY TO USER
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
    $autoReply->Subject = "Thank You for Contacting Us";
    $autoReply->Body = "Dear " . htmlspecialchars($name) . ",<br><br>
        Thank you for reaching out to us. We have received your message and will get back to you shortly.<br><br>
        Regards,<br>Website Team,<br>MPS Techno Fab Pvt. Ltd.";

    $autoReply->send();

    echo json_encode(["status" => "success"]);

} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => "Mailer Error: " . $e->getMessage()]);
}
