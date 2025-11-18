<?php
// Test SMTP connection
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once 'lib/PHPMailer/PHPMailer.php';
require_once 'lib/PHPMailer/SMTP.php';
require_once 'lib/PHPMailer/Exception.php';

echo "Testing SMTP Connection\n";
echo "=======================\n\n";

// Get SMTP settings from environment
$smtpHost = getenv('SMTP_HOST') ?: 'NOT SET';
$smtpUser = getenv('SMTP_USER') ?: 'NOT SET';
$smtpPassword = getenv('SMTP_PASSWORD') ? '***SET***' : 'NOT SET';
$smtpPort = getenv('SMTP_PORT') ?: 'NOT SET';
$smtpFromEmail = getenv('SMTP_FROM_EMAIL') ?: 'NOT SET';
$smtpFromName = getenv('SMTP_FROM_NAME') ?: 'NOT SET';

echo "SMTP Configuration:\n";
echo "Host: $smtpHost\n";
echo "User: $smtpUser\n";
echo "Password: $smtpPassword\n";
echo "Port: $smtpPort\n";
echo "From Email: $smtpFromEmail\n";
echo "From Name: $smtpFromName\n\n";

if ($smtpHost === 'NOT SET') {
    echo "ERROR: SMTP settings are not configured!\n";
    exit(1);
}

echo "Attempting SMTP connection...\n";

$mail = new PHPMailer(true);

try {
    $mail->SMTPDebug = 2; // Enable verbose debug output
    $mail->isSMTP();
    $mail->Host = $smtpHost;
    $mail->SMTPAuth = true;
    $mail->Username = $smtpUser;
    $mail->Password = getenv('SMTP_PASSWORD');
    $mail->SMTPSecure = ($smtpPort == 465) ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = $smtpPort;
    
    // Test connection
    if ($mail->smtpConnect()) {
        echo "\n✅ SMTP Connection Successful!\n";
        $mail->smtpClose();
    } else {
        echo "\n❌ SMTP Connection Failed!\n";
    }
    
} catch (Exception $e) {
    echo "\n❌ SMTP Error: " . $mail->ErrorInfo . "\n";
    echo "Exception: " . $e->getMessage() . "\n";
}
?>
