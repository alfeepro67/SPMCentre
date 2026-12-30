<?php
session_start();

$signupMessage = "";



if(isset($_SESSION['signup_message'])){
  $signupMessage = $_SESSION['signup_message'];
  unset($_SESSION['signup_message']);
}

require_once __DIR__ . '/../config/db.php';

// Message variable
$error = "";

// Process login form
if ($_SERVER["REQUEST_METHOD"] === "POST") {

  //1. Get form values
  $email = trim($_POST["email"] ?? "");
  $password = $_POST["password"] ?? "";

  //2. Validate empty fields
  if ($email === "" || $password === "") {
    $error = "Please enter your email and password.";
  }


  //3. Check email format
  elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Please enter a valid email address.";
  } else {
    try {
      // 4. Find student account
      $stmt = $conn->prepare("
    SELECT user_id, username, full_name, email, password
    FROM `user`
    WHERE email = ?
    ");

      $stmt->bind_param("s", $email);
      $stmt->execute();

      $result = $stmt->get_result();

      //5. Check whether account exists
      if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        //6. Verify password
        if (password_verify($password, $user["password"])) {
          //7. Create login session
          session_regenerate_id(true);

          $_SESSION["user_id"] = $user["user_id"];
          $_SESSION["username"] = $user["username"];
          $_SESSION["full_name"] = $user["full_name"];
          $_SESSION["email"] = $user["email"];
          $_SESSION['login_message'] = "You have logged in successfully.";

          //8. Redirect to homepage
          header("Location: ../index.php");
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
  <title>Log In | SPMCentre</title>
  <link rel="stylesheet" href="../css/style.css">
</head>


<body>

<?php if (!empty($signupMessage)): ?>
  <div id="signupPopup" class="logout-popup">
    <span class="popup-icon">✔</span>
    <span><?php echo htmlspecialchars($signupMessage); ?></span>
    </div>
    <?php endif; ?>

  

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
      <div class="auth-note">Log in to download exam papers and marking schemes.</div>
      <div class="tabs">
        <a href="login.php" class="active">Log In</a>
        <a href="signup.php">Sign Up</a>
      </div>

      <?php if ($error !== ""): ?>
        <p class="error-message">
          <?= htmlspecialchars($error) ?>
        </p>
      <?php endif; ?>
      <form action="login.php" method="post">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" placeholder="student@example.com" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required>

        <p style="text-align:right;margin:8px 0"><a href="forgot-password.php">Forgot password?</a></p>
        <button class="btn btn-primary btn-block" type="submit">Log In</button>
      </form>
      <p class="center muted">Don't have an account? <a href="signup.php"><strong>Sign Up</strong></a></p>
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

<script>
const signupPopup = document.getElementById("signupPopup");
if(signupPopup){
  setTimeout(() =>{
    signupPopup.classList.add("hide")

    setTimeout(()=>{
      signupPopup.remove();
    }, 400);
  }, 3000);
}

</script>

</body>

</html>