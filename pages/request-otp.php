<?php
session_start();

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/mail.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST['email'] ?? "");


    // Check whether email is valid
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {

        // Check whether the email exists in user table
        $stmt = $conn->prepare("
 SELECT user_id FROM user WHERE email=?
 ");

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            // Generate 6-digit OTP
            $otp = (string) random_int(100000, 999999);

            // Hash OTP
            $otpHash = password_hash($otp, PASSWORD_DEFAULT);

            // OTP expires in 5 minutes
            $expiresAt = date("Y-m-d H:i:s", time() + 300);

            // Store OTP in password_reset_table
            $delete = $conn->prepare("
 DELETE FROM password_reset WHERE email = ?
 ");

            $delete->bind_param("s", $email);
            $delete->execute();
            $delete->close();

            // Send OTP email
            try {

                $insert = $conn->prepare("
 INSERT INTO password_reset(email, otp_hash, expires_at)
 VALUES (?, ?, ?)
 ");

                $insert->bind_param("sss", $email, $otpHash, $expiresAt);
                $insert->execute();
                $insert->close();
                sendOTP($email, $otp);

                $_SESSION["reset_email"] = $email;
                header("Location: verify-otp.php");
                exit;
            } catch (Exception $e) {

                $delete = $conn->prepare("
            DELETE FROM password_reset WHERE email = ?
            ");

                $delete->bind_param("s", $email);
                $delete->execute();
                $delete->close();

                $error = "Unable to send OTP, Please try again.";
            }
        } else {
            $error = "Unable to process this email address.";
        }

        $stmt->close();
    }
}
?>