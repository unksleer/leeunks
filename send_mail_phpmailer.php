<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and Validate Inputs
    $firstName = filter_var(trim($_POST["first-name"]), FILTER_SANITIZE_STRING);
    $lastName = filter_var(trim($_POST["last-name"]), FILTER_SANITIZE_STRING);
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $phone = filter_var(trim($_POST["phone"]), FILTER_SANITIZE_STRING);
    $message = filter_var(trim($_POST["message"]), FILTER_SANITIZE_STRING);

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: index.html?status=error");
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        //Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';  // Gmail SMTP server
        $mail->SMTPAuth = true;
        $mail->Username = 'leeunks@gmail.com';  // Gmail address
        $mail->Password = 'REPLACE_WITH_16_CHAR_APP_PASSWORD';  // ⚠️ MUST UPDATE with App Password from https://myaccount.google.com/apppasswords
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        //Recipients
        $mail->setFrom('leeunks@gmail.com', 'Lee Unks Website');
        $mail->addAddress('leeunks@gmail.com', 'Lee Unks');
        $mail->addReplyTo($email, "$firstName $lastName");

        //Content
        $mail->isHTML(false);
        $mail->Subject = "New Contact Form Submission from $firstName $lastName";

        $emailBody = "You have received a new message from your website contact form.\n\n";
        $emailBody .= "Name: $firstName $lastName\n";
        $emailBody .= "Email: $email\n";
        $emailBody .= "Phone: $phone\n\n";
        $emailBody .= "Message:\n$message\n";

        $mail->Body = $emailBody;

        $mail->send();
        header("Location: index.html?status=success");
        exit;
    } catch (Exception $e) {
        // Log error for debugging (optional)
        error_log("Mailer Error: {$mail->ErrorInfo}");
        header("Location: index.html?status=error");
        exit;
    }
} else {
    // Not a POST request, redirect home
    header("Location: index.html");
    exit;
}
?>