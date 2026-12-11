<?php
session_start();
require_once __DIR__ . '/../config/db.php';
/** @var mysqli $conn */

$message = "";
$messageType = "";

// ---------- LOGOUT (login.php?logout=1) ----------
if (isset($_GET['logout'])) {
  session_destroy();
  header("Location: login.php?bye=1");
  exit;
}
if (isset($_GET['bye'])) {
  $message = "You have been logged out.";
  $messageType = "success";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $email = trim($_POST['email']);
  $password = $_POST['password'];
  $role = $_POST['role'] ?? '';

  if (empty($email) || empty($password) || empty($role)) {

    $message = "Please fill in all fields.";
    $messageType = "error";
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    $message = "Please enter a valid email address.";
    $messageType = "error";
  } else {

    $stmt = $conn->prepare(
      "SELECT user_id, username, full_name, email,
                    password, role, status
             FROM users
             WHERE email = ?"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

      $user = $result->fetch_assoc();

      if ($user['status'] == 'Inactive') {

        $message = "Your account is inactive.";
        $messageType = "error";
      } elseif (!password_verify($password, $user['password'])) {

        $message = "Incorrect email or password.";
        $messageType = "error";
      } elseif ($user['role'] != $role) {

        $message = "Incorrect account role selected.";
        $messageType = "error";
      } else {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        $user_id = $user['user_id'];

        $log = $conn->prepare(
          "INSERT INTO audit_logs
                    (user_id, activity_type, activity_description)
                    VALUES (?, 'Login', 'User logged in')"
        );

        $log->bind_param("i", $user_id);
        $log->execute();
        $log->close();

        // Login berjaya -> pergi ke home page
        header("Location: ../index.php");
        exit;
      }
    } else {

      $message = "Incorrect email or password.";
      $messageType = "error";
    }

    $stmt->close();
  }
}

$loggedIn = isset($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Log In | SPMCentre</title>
  <link rel="stylesheet" href="../css/style.css">
</head>

<body>

  <header class="site-header">
    <div class="container">
      <a class="logo" href="../index.php">SPMCentre</a>

      <nav class="main-nav">
        <a href="spm-timetable.php">SPM Timetable</a>
        <a href="about.php">About Us</a>
        <?php if ($loggedIn): ?>
          <a class="btn btn-primary" href="login.php?logout=1">Log Out</a>
        <?php else: ?>
          <a href="login.php">Log In</a>
          <a class="btn btn-primary" href="signup.php">Sign Up</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>

  <main class="auth-wrap">
    <section class="card auth-card">

      <div class="logo">SPMCentre</div>

      <?php if ($loggedIn): ?>
        <!-- Dah login: tunjuk butang Log Out -->
        <p class="muted">You are logged in as <strong><?php echo htmlspecialchars($_SESSION['full_name']); ?></strong>.</p>
        <a class="btn btn-primary btn-block" href="../index.php">Go to Home</a>
        <br>
        <a class="btn btn-block" href="login.php?logout=1">Log Out</a>

      <?php else: ?>

        <div class="auth-note">
          Log in to download exam papers and marking schemes.
        </div>

        <div class="tabs">
          <a href="login.php" class="active">Log In</a>
          <a href="signup.php">Sign Up</a>
        </div>

        <?php if (!empty($message)): ?>
          <div class="auth-note" <?php if ($messageType == "error") echo 'style="background:var(--danger-bg);color:var(--danger)"'; ?>>
            <?php echo htmlspecialchars($message); ?>
          </div>
        <?php endif; ?>

        <form action="" method="POST">

          <label for="role">Login As</label>
          <select id="role" name="role" required>
            <option value="">Select Account Type</option>
            <option value="Student">Student</option>
            <option value="Admin">Admin</option>
          </select>

          <label for="email">Email Address</label>
          <input type="email" id="email" name="email"
            placeholder="student@example.com" required>

          <label for="password">Password</label>
          <input type="password" id="password" name="password"
            placeholder="Enter your password" required>

          <p style="text-align:right;margin:8px 0">
            <a href="forgot-password.php">Forgot password?</a>
          </p>

          <button class="btn btn-primary btn-block" type="submit">
            Log In
          </button>

        </form>

        <p class="center muted">
          Don't have an account?
          <a href="signup.php"><strong>Sign Up</strong></a>
        </p>

      <?php endif; ?>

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