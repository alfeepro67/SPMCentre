<?php

$pageTitle  = $pageTitle  ?? 'SPMCentre';
$headerMode = $headerMode ?? 'public';
$activeNav  = $activeNav  ?? '';
$isAdminHeader = ($headerMode === 'admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> | SPMCentre</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>

  <!-- Header -->
  <header class="site-header">
    <div class="container">
<?php if ($isAdminHeader): ?>
      <a class="logo" href="admin-repository.php">SPMCentre <span class="badge-admin">ADMIN</span></a>
      <nav class="main-nav">
        <a href="admin-repository.php"<?= $activeNav === 'repository' ? ' class="active"' : '' ?>>Paper Repository</a>
        <a href="admin-upload.php"<?= $activeNav === 'upload' ? ' class="active"' : '' ?>>Upload Paper</a>
        <a href="admin-analytics.php"<?= $activeNav === 'analytics' ? ' class="active"' : '' ?>>Analytics</a>
        <a href="index.php">View Public Site</a>
        <a class="btn btn-primary" href="admin-upload.php">+ Upload New Paper</a>
      </nav>
<?php else: ?>
      <a class="logo" href="index.php">SPMCentre</a>
      <nav class="main-nav">
        <a href="spm-timetable.php">SPM Timetable</a>
        <a href="about.php">About Us</a>
        <a href="login.php">Log In</a>
        <a class="btn btn-primary" href="signup.php">Sign Up</a>
      </nav>
<?php endif; ?>
    </div>
  </header>
