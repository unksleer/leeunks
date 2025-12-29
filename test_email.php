<?php
// Simple Email Test Script
$to = "leeunks@gmail.com";
$subject = "Test Email from Ubuntu Server";
$message = "This is a test email sent at " . date('Y-m-d H:i:s');
$headers = "From: webmaster@yourdomain.com";

echo "<h1>Email Test</h1>";
echo "<p>Attempting to send email to: <strong>$to</strong></p>";

if (mail($to, $subject, $message, $headers)) {
    echo "<p style='color: green;'><strong>✓ Email sent successfully!</strong></p>";
    echo "<p>Check your inbox at $to</p>";
    echo "<p><em>Note: If using basic mail() function, the email may go to spam or not arrive at all. PHPMailer with SMTP is recommended.</em></p>";
} else {
    echo "<p style='color: red;'><strong>✗ Email sending failed!</strong></p>";
    echo "<p>This could mean:</p>";
    echo "<ul>";
    echo "<li>Mail server (sendmail/postfix) is not installed</li>";
    echo "<li>Mail server is not configured correctly</li>";
    echo "<li>PHP mail() function is disabled</li>";
    echo "</ul>";
    echo "<p><strong>Recommendation:</strong> Use PHPMailer with SMTP instead of the basic mail() function.</p>";
}
?>