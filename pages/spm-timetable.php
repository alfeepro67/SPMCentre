<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SPM Timetable | SPMCentre</title>
  <link rel="stylesheet" href="../css/style.css">
</head>

<body>

  <!-- Header -->
  <header class="site-header">
    <div class="container">
      <a class="logo" href="../index.php">SPMCentre</a>
      <nav class="main-nav">
        <a href="spm-timetable.php" class="active">SPM Timetable</a>
        <a href="about.php">About Us</a>
        <a href="login.php">Log In</a>
        <a class="btn btn-primary" href="signup.php">Sign Up</a>
      </nav>
    </div>
  </header>

  <main class="container">

    <!-- Breadcrumb -->
    <nav class="breadcrumb"><a href="../index.php">Home</a> &rsaquo; <strong>SPM Timetable</strong></nav>

    <!-- Title bar -->
    <section class="card doc-header">
      <h1>SPM Timetable</h1>
      <div>
        <button class="btn" type="button" onclick="navigator.clipboard.writeText(location.href).then(() => this.textContent = 'Link copied')">Share</button>
        <a class="btn btn-primary" href="#" download>Download Schedule</a>
      </div>
    </section>

    <!-- Timetable preview -->
    <h2 class="center">SPM Timetable</h2>
    <section class="viewer" aria-label="Timetable PDF viewer">
      <div class="viewer-bar">
        <span>SPM_Timetable_2026.pdf</span>
        <span>&lsaquo; 1 / 1 &rsaquo; &nbsp; &minus; 100% + </span>
        <span>Print &nbsp; Download &nbsp; Fullscreen</span>
      </div>
      <div class="viewer-page">
        <!-- Replace with <iframe src="SPM_Timetable_2026.pdf"> once you have the PDF -->
        <p class="center muted">[ Timetable PDF preview placeholder ]</p>
      </div>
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