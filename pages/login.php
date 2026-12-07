<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Log In | SPMCentre</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>

  <!-- Header -->
  <header class="site-header">
    <div class="container">
      <a class="logo" href="index.php">SPMCentre</a>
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
      <form action="#" method="post">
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
        <a class="logo" href="index.php">SPMCentre</a>
        <p class="muted">&copy; 2026 SPMCentre. All rights reserved.<br>The authoritative academic repository for national examination revision.</p>
      </div>
      <div>
        <h4>ARCHIVE STATISTICS</h4>
        <p><strong>3,500+</strong> Exam Papers<br><strong>2,800+</strong> Marking Schemes</p>
      </div>
      <div>
        <h4>PLATFORM</h4>
        <ul>
          <li><a href="index.php">Browse Papers</a></li>
          <li><a href="spm-timetable.php">SPM Timetable</a></li>
          <li><a href="about.php">About Us</a></li>
        </ul>
      </div>
    </div>
  </footer>

</body>
</html>
