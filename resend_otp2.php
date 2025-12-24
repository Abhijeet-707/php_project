<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/PHPMailer/src/Exception.php';
require 'PHPMailer/PHPMailer/src/PHPMailer.php';
require 'PHPMailer/PHPMailer/src/SMTP.php';
require 'config.php';

// Check if email exists in the session (the email that requested the OTP)
if (isset($_SESSION['verify_email'])) {
    $email = $_SESSION['verify_email'];

    // Generate a new OTP
    $otp = rand(100000, 999999);

    // Save the new OTP to the pending_users table
    $update = $con->prepare("UPDATE pending_users SET otp=? WHERE email=?");
    $update->bind_param("ss", $otp, $email);
    $update->execute();
    $update->close();

    // Use PHPMailer to resend the OTP to the user's email
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'abhijeetparmar707@gmail.com'; // Sender's email
        $mail->Password = 'tawu khci rmho qtxb'; // Sender's email password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Recipients
        $mail->setFrom('abhijeetparmar707@gmail.com', 'TICKET MASTER');
        $mail->addAddress($email);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Your OTP Code';
        $mail->Body = "Your OTP is <b>$otp</b>";

        // Send the email
        $mail->send();

        // Success message in session
        $_SESSION['otp_sent'] = "OTP has been resent to your email.";
        header("Location: verify.php"); // Redirect to the verify page
        exit();

    } catch (Exception $e) {
        $_SESSION['otp_sent'] = "Error sending OTP. Please try again.";
        header("Location: verify.php"); // Redirect back to verify.php with error
        exit();
    }
} else {
    $_SESSION['otp_sent'] = "Session expired! Please request OTP again.";
    header("Location: register.php"); // Redirect back to the registration page
    exit();
}
?>
