<?php
require_once __DIR__ . '/../config/db.php';
/** @var mysqli $conn */

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $username = trim($_POST['username']);
  $full_name = trim($_POST['full_name']);
  $email = trim($_POST['email']);
  $password = $_POST['password'];
  $confirm_password = $_POST['confirm_password'];

  if (
    empty($username) || empty($full_name) ||
    empty($email) || empty($password) ||
    empty($confirm_password)
  ) {
    $message = "Please fill in all fields.";
    $messageType = "error";
  } elseif (
    strlen($username) > 50 ||
    strlen($full_name) > 100 ||
    strlen($email) > 100
  ) {
    $message = "Input exceeds the maximum allowed length.";
    $messageType = "error";
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $message = "Please enter a valid email address.";
    $messageType = "error";
  } elseif ($password !== $confirm_password) {
    $message = "Passwords do not match.";
    $messageType = "error";
  } elseif (strlen($password) < 8) {
    $message = "Password must be at least 8 characters.";
    $messageType = "error";
  } else {

    $check = $conn->prepare(
      "SELECT user_id FROM users
             WHERE username = ? OR email = ?"
    );

    $check->bind_param("ss", $username, $email);
    $check->execute();

    $result = $check->get_result();

    if ($result->num_rows > 0) {

      $message = "Username or email already exists.";
      $messageType = "error";
    } else {

      $hashed_password = password_hash(
        $password,
        PASSWORD_DEFAULT
      );

      $stmt = $conn->prepare(
        "INSERT INTO users
                (username, full_name, email, password, role)
                VALUES (?, ?, ?, ?, 'Student')"
      );

      $stmt->bind_param(
        "ssss",
        $username,
        $full_name,
        $email,
        $hashed_password
      );

      if ($stmt->execute()) {

        $user_id = $conn->insert_id;

        $log = $conn->prepare(
          "INSERT INTO audit_logs
                    (user_id, activity_type, activity_description)
                    VALUES (?, 'Register', 'Student registered')"
        );

        $log->bind_param("i", $user_id);
        $log->execute();
        $log->close();

        $message = "Registration successful! You can now log in.";
        $messageType = "success";
      } else {

        $message = "Registration failed. Please try again.";
        $messageType = "error";
      }

      $stmt->close();
    }

    $check->close();
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up | SPMCentre</title>
  <link rel="stylesheet" href="../css/style.css">
</head>

<body>

  <header class="site-header">
    <div class="container">
      <a class="logo" href="../index.php">SPMCentre</a>

      <nav class="main-nav">
        <a href="spm-timetable.php">SPM Timetable</a>
        <a href="about.php">About Us</a>
        <a href="login.php">Log In</a>
        <a class="btn btn-primary" href="signup.php">Sign Up</a>
      </nav>
    </div>
  </header>

  <main class="auth-wrap">
    <section class="card auth-card">

      <div class="logo">SPMCentre</div>

      <div class="auth-note">
        Log in or create a free account to download exam papers and marking schemes.
      </div>

      <div class="tabs">
        <a href="login.php">Log In</a>
        <a href="signup.php" class="active">Sign Up</a>
      </div>

      <?php if (!empty($message)): ?>
        <div class="auth-note" <?php if ($messageType == "error") echo 'style="background:var(--danger-bg);color:var(--danger)"'; ?>>
          <?php echo htmlspecialchars($message); ?>
        </div>
      <?php endif; ?>

      <form action="" method="POST">

        <label for="username">Username</label>
        <input type="text" id="username" name="username"
          placeholder="Enter username" maxlength="50" required>

        <label for="full_name">Full Name</label>
        <input type="text" id="full_name" name="full_name"
          placeholder="Enter your full name" maxlength="100" required>

        <label for="email">Email Address</label>
        <input type="email" id="email" name="email"
          placeholder="student@example.com" maxlength="100" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password"
          placeholder="Create a secure password (min. 8 chars)"
          minlength="8" required>

        <label for="confirm_password">Confirm Password</label>
        <input type="password" id="confirm_password"
          name="confirm_password"
          placeholder="Re-enter password" required>

        <div class="checkbox-row">
          <input type="checkbox" id="terms" required>
          <label for="terms" style="font-weight:400;margin:0">
            I agree to the <strong>Terms of Service</strong>
            and revision fair-use guidelines.
          </label>
        </div>

        <button class="btn btn-primary btn-block" type="submit">
          Create Account
        </button>

      </form>

      <p class="center muted">
        Already have an account?
        <a href="login.php"><strong>Log In</strong></a>
      </p>

    </section>
  </main>

  <footer class="site-footer">
    <div class="container">
      <div>
        <a class="logo" href="../index.php">SPMCentre</a>
        <p class="muted">
          &copy; 2026 SPMCentre. All rights reserved.<br>
          The authoritative academic repository for national examination revision.
        </p>
      </div>

      <div>
        <h4>ARCHIVE STATISTICS</h4>
        <p><strong>3,500+</strong> Exam Papers<br>
          <strong>2,800+</strong> Marking Schemes
        </p>
      </div>

      <div>
        <h4>PLATFORM</h4>
        <ul>
          <li><a href="../index.php">Browse Papers</a></li>
          <li><a href="spm-timetable.php">SPM Timetable</a></li>
          <li><a href="about.php">About Us</a></li>
        </ul>
      </div>
    </div>
  </footer>

</body>

</html>