<?php
require_once __DIR__ . '/../config/db.php';

// Message variables
$error = "";
$success = "";

//1. Process registration form
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $username = trim($_POST["username"] ?? "");
  $full_name = trim($_POST["full_name"] ?? "");
  $email = trim($_POST["email"] ?? "");
  $password = $_POST["password"] ?? "";
  $confirm_password = $_POST["confirm_password"] ?? "";
  $terms = $_POST["terms"] ?? "";


  //2. Validate empty fields

  if ($username === "" || $full_name === "" || $email === "" || $password === "" || $confirm_password === "") {
    $error = "Please fill in all fields.";
  }

  //3. Validate username length
  elseif (strlen($username) > 50) {
    $error = "Username must not exceed 50 characters.";
  }

  //4. Validate full name length
  elseif (strlen($full_name) > 100) {
    $error = "Full name must not exceed 100 characters.";
  }

  //5. Validate email format
  elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Please enter a valid email address.";
  }

  //6. Validate password
  elseif (strlen($password) < 8) {
    $error = "Password must be at least 8 characters.";
  }

  //7. Check password confirmation
  elseif ($password !== $confirm_password) {
    $error = "Passwords do not match.";
  }

  //8. Check terms and conditions
  elseif ($terms !== "accepted") {
    $error = "Please agree to the Terms of Service.";
  } else {
    try {
      //9. Check duplicate username or email
      $check = $conn->prepare(
        "SELECT user_id FROM STUDENT
      WHERE username = ? OR email = ?"
      );

      $check->bind_param("ss", $username, $email);
      $check->execute();

      $result = $check->get_result();

      if ($result->num_rows > 0) {
        $error = "Username or email already exists.";
      } else {
        // 10. Hash Password
        $hashed_password = password_hash(
          $password,
          PASSWORD_DEFAULT
        );

        //11. Insert user into database

        $stmt = $conn->prepare(
          "INSERT INTO STUDENT
        (username, full_name, email, password, created_at)
        VALUES (?, ? , ?, ?, NOW())"
        );

        $stmt->bind_param(
          "ssss",
          $username,
          $full_name,
          $email,
          $hashed_password
        );

        $stmt->execute();

        $success = "Account created successfully! You can now log in.";

        $stmt->close();
      }
      $check->close();
    } catch (mysqli_sql_exception $e) {
      $error = "Registration failed. Please try again.";
    }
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

  <!-- Header -->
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
      <div class="auth-note">Log in or create a free account to download exam papers and marking schemes.</div>
      <div class="tabs">
        <a href="login.php">Log In</a>
        <a href="signup.php" class="active">Sign Up</a>
      </div>

      <?php if ($error !== ""): ?>
        <p class="error-message">
          <?= htmlspecialchars($error) ?>
        </p>
      <?php endif; ?>
        <?php if ($success !== ""): ?>
        <p class="success-message">
        <?= htmlspecialchars($success) ?>
        </p>
      <?php endif; ?>

      <form action="signup.php" method="post">

        <label for="username">Username</label>
        <input
          type="text"
          id="username"
          name="username"
          placeholder="Choose a username"
          maxlength="50"
          required>

        <label for="full_name">Full Name</label>
        <input
          type="text"
          id="full_name"
          name="full_name"
          placeholder="Enter your full name"
          maxlength="100"
          required>
        <label for="email">Email Address</label>
        <input
          type="email"
          id="email"
          name="email"
          placeholder="student@example.com"
          maxlength="100"
          required>

        <label for="password">Password</label>
        <input
          type="password"
          id="password"
          name="password"
          placeholder="Create a secure password (min. 8 chars)"
          minlength="8"
          required>

        <label for="confirm_password">Confirm Password</label>
        <input
          type="password"
          id="confirm_password"
          name="confirm_password"
          placeholder="Re-enter password"
          required>

        <div class="checkbox-row">
          <input
            type="checkbox"
            id="terms"
            name="terms"
            value="accepted"
            required>
          <label for="terms" style="font-weight:400;margin:0">
            I agree to the <strong>Terms of Service</strong> and revision fair-use guidelines.
          </label>
        </div>
        <button class="btn btn-primary btn-block" type="submit">
          Create Account
        </button>
      </form>
      <p class="center muted">Already have an account? <a href="login.php"><strong>Log In</strong></a></p>
    </section>
  </main>

  <!-- Footer -->
  <footer class="site-footer">
    <div class="container">
      <div>
        <a class="logo" href="../index.php">SPMCentre</a>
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
          <li><a href="spm-timetable.php">SPM Timetable</a></li>
          <li><a href="about.php">About Us</a></li>

        </ul>
      </div>
    </div>
  </footer>

</body>

</html>