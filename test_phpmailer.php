<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

echo "<h1>PHPMailer SMTP Test</h1>";

// Enable error display
ini_set('display_errors', 1);
error_reporting(E_ALL);

$mail = new PHPMailer(true);

try {
    // Enable verbose debug output
    $mail->SMTPDebug = 2;  // 0 = off, 1 = client, 2 = client and server
    $mail->Debugoutput = 'html';

    //Server settings
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'YOUR_GMAIL@gmail.com';  // ⚠️ UPDATE THIS
    $mail->Password = 'YOUR_APP_PASSWORD';      // ⚠️ UPDATE THIS (16-char app password)
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    //Recipients
    $mail->setFrom('YOUR_GMAIL@gmail.com', 'Test Sender');  // ⚠️ UPDATE THIS
    $mail->addAddress('leeunks@gmail.com', 'Lee Unks');

    //Content
    $mail->isHTML(false);
    $mail->Subject = 'PHPMailer Test - ' . date('Y-m-d H:i:s');
    $mail->Body = 'This is a test email from PHPMailer to verify SMTP configuration is working correctly.';

    $mail->send();
    echo '<hr><p style="color: green; font-size: 20px;"><strong>✓ Email sent successfully!</strong></p>';
    echo '<p>Check leeunks@gmail.com inbox (may take 1-2 minutes)</p>';

} catch (Exception $e) {
    echo '<hr><p style="color: red; font-size: 20px;"><strong>✗ Email could not be sent.</strong></p>';
    echo "<p><strong>Error:</strong> {$mail->ErrorInfo}</p>";
    echo '<h3>Common Issues:</h3>';
    echo '<ul>';
    echo '<li><strong>Authentication failed:</strong> Check Gmail address and App Password are correct</li>';
    echo '<li><strong>Connection timeout:</strong> Server firewall may be blocking port 587</li>';
    echo '<li><strong>Invalid credentials:</strong> Make sure you\'re using an App Password, not your regular Gmail password</li>';
    echo '<li><strong>2-Step Verification:</strong> Must be enabled in Google Account to create App Passwords</li>';
    echo '</ul>';
}

echo '<hr>';
echo '<h3>Checklist:</h3>';
echo '<ul>';
echo '<li>✓ PHPMailer installed (vendor/ folder exists)</li>';
echo '<li>⚠️ Updated Gmail address in this file?</li>';
echo '<li>⚠️ Updated App Password (16 characters) in this file?</li>';
echo '<li>⚠️ Gmail 2-Step Verification enabled?</li>';
echo '<li>⚠️ App Password created from Google Account settings?</li>';
echo '</ul>';

echo '<p><strong>Next:</strong> If this test succeeds, copy the same credentials to send_mail_phpmailer.php</p>';
?>