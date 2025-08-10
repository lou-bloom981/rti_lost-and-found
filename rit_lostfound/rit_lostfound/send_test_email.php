<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    // SMTP setup
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'inglorioustechbusters@gmail.com';         // your Gmail address
    $mail->Password = 'mwwq fple zjbm qbep';            // your generated app password
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    // Email content
    $mail->setFrom('inglorioustechbusters@gmail.com', 'RIT Lost & Found');
    $mail->addAddress('inglorioustechbusters@gmail.com');        // can be same as sender for test

    $mail->Subject = 'Test Email from PHPMailer';
    $mail->Body    = '✅ This is a test email sent from PHPMailer running in XAMPP.';

    $mail->send();
    echo '✅ Email sent successfully.';
} catch (Exception $e) {
    echo "❌ Email could not be sent. Error: {$mail->ErrorInfo}";
}
?>
