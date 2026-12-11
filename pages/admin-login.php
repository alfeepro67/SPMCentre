
<?php
session_start();

require_once __DIR__ . '/../config/db.php';

// Message variable
$error = "";

// Process login form
if ($_SERVER["REQUEST_METHOD"] === "POST") {

  // 1. Get form values
  $email = trim($_POST["email"] ?? "");
  $password = $_POST["password"] ?? "";

  // 2. Validate empty fields
  if ($email === "" || $password === "") {
    $error = "Please enter your email and password.";
  }

  // 3. Check email format
  elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Please enter a valid email address.";
  } else {
    try {
      // 4. Find admin account
      $stmt = $conn->prepare("
        SELECT admin_id, username, full_name, email, password
        FROM `admin`
        WHERE email = ?
      ");

      $stmt->bind_param("s", $email);
      $stmt->execute();

      $result = $stmt->get_result();

      // 5. Check whether account exists
      if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();

        // 6. Verify password
        if (password_verify($password, $admin["password"])) {

          // 7. Create admin login session
          session_regenerate_id(true);

          $_SESSION["admin_id"] = $admin["admin_id"];
          $_SESSION["admin_username"] = $admin["username"];
          $_SESSION["admin_name"] = $admin["full_name"];
          $_SESSION["admin_email"] = $admin["email"];

          // 8. Redirect to admin upload page
          header("Location: admin-upload.php");
          exit();

        } else {
          $error = "Invalid email or password.";
        }

      } else {
        $error = "Invalid email or password.";
      }

      $stmt->close();

    } catch (mysqli_sql_exception $e) {
      error_log($e->getMessage());
      $error = "Login failed. Please try again.";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Log In | SPMCentre</title>
  <link rel="stylesheet" href="../css/style.css">
</head>

<body>

  <!-- Header -->
  <header class="site-header">
    <div class="container">
      <a class="logo" href="../index.php">SPMCentre</a>
      <nav class="main-nav">
        <a href="../index.php">Home</a>
        <a href="login.php">Student Log In</a>
      </nav>
    </div>
  </header>

  <main class="auth-wrap">
    <section class="card auth-card">

      <div class="logo">SPMCentre</div>

      <div class="auth-note">
        Admin Login — Manage learning materials and the repository.
      </div>

      <?php if ($error !== ""): ?>
        <p class="error-message">
          <?= htmlspecialchars($error) ?>
        </p>
      <?php endif; ?>

      <form action="admin-login.php" method="post">

        <label for="email">Admin Email Address</label>
        <input
          type="email"
          id="email"
          name="email"
          placeholder="admin@example.com"
          required
        >

        <label for="password">Password</label>
        <input
          type="password"
          id="password"
          name="password"
          placeholder="Enter your password"
          required
        >

        <button class="btn btn-primary btn-block" type="submit">
          Admin Log In
        </button>

      </form>

      <p class="center muted">
        Student?
        <a href="login.php"><strong>Student Log In</strong></a>
      </p>

    </section>
  </main>

  <!-- Footer -->
  <footer class="site-footer">
    <div class="container">
      <div>
        <a class="logo" href="../index.php">SPMCentre</a>
        <p class="muted">
          &copy; 2026 SPMCentre. All rights reserved.
        </p>
      </div>
      <div>
        <h4>PLATFORM</h4>
        <ul>
          <li><a href="../index.php">Browse Materials</a></li>
          <li><a href="login.php">Student Log In</a></li>
        </ul>
      </div>
    </div>
  </footer>

</body>
</html>
