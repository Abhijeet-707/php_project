<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/PHPMailer/src/Exception.php';
require 'PHPMailer/PHPMailer/src/PHPMailer.php';
require 'PHPMailer/PHPMailer/src/SMTP.php';

// Check if the email exists in the session (the email that requested the OTP)
if (isset($_SESSION['otp_email'])) {
    // Get the email from session
    $email = $_SESSION['otp_email'];

    // Generate a new OTP
    $otp = rand(100000, 999999);

    // Store the new OTP in the session
    $_SESSION['otp'] = $otp;

    // Use PHPMailer to send the OTP to the user's email
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com'; 
        $mail->SMTPAuth   = true;
        $mail->Username   = 'abhijeetparmar707@gmail.com';  // Sender's email
        $mail->Password   = 'tawu khci rmho qtxb';  // Sender's email password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('abhijeetparmar707@gmail.com', 'TICKET MASTER');
        $mail->addAddress($email);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Your OTP Code';
        $mail->Body    = "Your OTP is <b>$otp</b>";

        // Send the email
        $mail->send();

        // Success message in session
        $_SESSION['otp_sent'] = "OTP has been resent to your email.";
        header("Location: verify_otp.php");  // Redirect to verify_otp.php
    } catch (Exception $e) {
        $_SESSION['otp_sent'] = "Error sending OTP. Please try again.";
        header("Location: verify_otp.php");  // Redirect back to verify_otp.php with error
    }
} else {
    $_SESSION['otp_sent'] = "Session expired! Please request OTP again.";
    header("Location: request_otp.php");  // Redirect to the page where user first requested OTP
}
exit();
?>
