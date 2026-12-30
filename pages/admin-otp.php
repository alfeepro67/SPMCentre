<?php
session_start();

require_once __DIR__ . '/../config/db.php';

$error = "";
$success = "";

if (!isset($_SESSION["reset_email"])) {
  header("Location: forgot-password.php");
  exit;
}

$email = $_SESSION['reset_email'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

  $otp = trim($_POST["otp"] ?? "");
  $newpass = $_POST["newpass"] ?? "";
  $confirmpass = $_POST["confirmpass"] ?? "";

  if (!preg_match("/^[0-9]{6}$/", $otp)) {
    $error = "Please enter a valid 6-digit OTP.";
  } elseif (strlen($newpass) < 8) {
    $error = "Password must contain at least 8 characters.";
  } elseif ($newpass !== $confirmpass) {
    $error = "Passwords do not match.";
  } else {

    // Get OTP information
    $stmt = $conn->prepare("
  SELECT otp_hash,
  expires_at
  FROM password_reset
  WHERE email = ?
  ");

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

      $reset = $result->fetch_assoc();

      //Verify OTP
      if (!password_verify($otp, $reset["otp_hash"])) {
        $error = "Incorrect OTP.";
      } elseif (strtotime($reset["expires_at"]) < time()) {
        $error = "OTP has expired. Please request a new one.";
      } else {

        // Hash new password
        $passwordHash = password_hash($newpass, PASSWORD_DEFAULT);

        // Update user password
        $conn->begin_transaction();
        $update = $conn->prepare("
  UPDATE user
  SET password = ?
  WHERE email = ?
  ");

        $update->bind_param("ss", $passwordHash, $email);
        $update->execute();

        if ($update->affected_rows !== 1) {
          $conn->rollback();
          $error = "Unable to reset password. Please try again.";
        } else {

          //Delete used OTP
          $delete = $conn->prepare("
  DELETE FROM password_reset
  WHERE email = ?
  ");

          $delete->bind_param("s", $email);
          $delete->execute();

          if ($delete->affected_rows !== 1) {
            $conn->rollback();
            $error = "Unable to complete password reset. Please try again";
          } else {

            // Commit transaction
            $conn->commit();

            // Clear reset session
            unset($_SESSION["reset_email"]);

            $success = "Password reset successfully!";
          }

          $delete->close();
        }
        $update->close();
      }
    } else {
      $error = "OTP not found. Please request a new one.";
    }
    $stmt->close();
  }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Password | SPMCentre</title>
  <link rel="stylesheet" href="../css/style.css">
</head>

<body>

  <!-- Header -->
  <header class="site-header">
    <div class="container">
      <a class="logo" href="index.html">SPMCentre</a>
      <nav class="main-nav">
        <a href="spm-timetable.html">SPM Timetable</a>
        <a href="about.php">About Us</a>
        <a href="login.php">Log In</a>
        <a class="btn btn-primary" href="signup.php">Sign Up</a>
      </nav>
    </div>
  </header>

  <main class="auth-wrap">
    <section class="card auth-card">
      <div class="logo">SPMCentre</div>
      <?php if (empty($success)): ?>
        <div class="auth-note">
          We sent an OTP to your email. Enter it below.
        </div>
        <?php else: ?>
          <div class="auth-note">
            Your password has been updated. You can now log in.
          </div>
          <?php endif; ?>
      <?php if (!empty($error)): ?>
        <p class="error-message">
          <?= htmlspecialchars($error) ?>
        </p>

      <?php endif; ?>

      <?php if (!empty($success)): ?>
        <p class="success-message">
          <?= htmlspecialchars($success) ?>
        </p>
      <?php endif; ?>

      <?php if (empty($success)): ?>
        <form action="verify-otp.php" method="post">
          <label for="otp">Enter the 6-digit OTP</label>
          <input
            type="text"
            id="otp"
            name="otp"
            maxlength="6"
            minlength="6"
            pattern="[0-9]{6}"
            inputmode="numeric"
            placeholder="Enter 6-digit OTP"
            required>

          <label for="newpass">New Password</label>
          <input type="password" id="newpass" name="newpass" placeholder="Min. 8 characters" minlength="8" required>

          <label for="confirmpass">Confirm Password</label>
          <input
            type="password"
            id="confirmpass"
            name="confirmpass"
            placeholder="Confirm your new password"
            minlength="8"
            required>

          <button class="btn btn-primary btn-block" type="submit" style="margin-top:16px">Verify &amp; Confirm Password</button>
          <p class="center" style="margin-bottom:0">
            <a href="forgot-password.php">Resend OTP</a>
          </p>

        </form>

      <?php else: ?>

        <a href="login.php" class="btn btn-primary btn-block">
          Back to Login
        </a>

      <?php endif; ?>
      <p class="center muted"><a href="login.php">&lsaquo; Back to Log In</a></p>
    </section>
  </main>

  <!-- Footer -->
  <footer class="site-footer">
    <div class="container">
      <div>
        <a class="logo" href="index.html">SPMCentre</a>
        <p class="muted">&copy; 2026 SPMCentre. All rights reserved.<br>The authoritative academic repository for national examination revision.</p>
      </div>
      <div>
        <h4>ARCHIVE STATISTICS</h4>
        <p><strong>3,500+</strong> Exam Papers<br><strong>2,800+</strong> Marking Schemes</p>
      </div>
      <div>
        <h4>PLATFORM</h4>
        <ul>
          <li><a href="../index.php">Browse Papers</a></li>
          <li><a href="spm-timetable.html">SPM Timetable</a></li>
          <li><a href="about.php">About Us</a></li>

        </ul>
      </div>
    </div>
  </footer>

</body>

</html>