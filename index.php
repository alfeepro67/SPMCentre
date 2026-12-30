<?php
session_start();

$logoutMessage = "";
$loginMessage = "";

if (isset($_SESSION['logout_message'])) {
  $logoutMessage = $_SESSION['logout_message'];
  unset($_SESSION['logout_message']);
}

if (isset($_SESSION['login_message'])) {
  $loginMessage = $_SESSION['login_message'];
  unset($_SESSION['login_message']);
}

require_once __DIR__ . '/config/db.php';

// Check whether an user is logged in
$isLoggedIn = isset($_SESSION["user_id"]);

//Get the user's name
$userName = $_SESSION["full_name"] ?? $_SESSION["username"] ?? "User";



$q        = trim($_GET['q'] ?? '');
$subject  = trim($_GET['subject'] ?? '');
$state    = trim($_GET['state'] ?? '');
$year     = trim($_GET['year'] ?? '');
$hasScheme = isset($_GET['has_scheme']) && $_GET['has_scheme'] === '1';
$sort     = $_GET['sort'] ?? 'popular';
$page     = max(1, (int)($_GET['page'] ?? 1));
$perPage  = 9;
$offset   = ($page - 1) * $perPage;

// Lookup options for filter chips
$subjectsRes = $conn->query("SELECT subject_id, subject_name, subject_code FROM subject ORDER BY subject_name ASC");
$subjectsList = $subjectsRes ? $subjectsRes->fetch_all(MYSQLI_ASSOC) : [];

$statesRes = $conn->query("SELECT state_id, state_name, state_code FROM state ORDER BY state_name ASC");
$statesList = $statesRes ? $statesRes->fetch_all(MYSQLI_ASSOC) : [];

$yearsList = ['2025', '2024', '2023', '2022', '2021'];

// Build dynamic prepared WHERE clause against v_material_catalog
$where  = ["status = 'Published'"];
$types  = '';
$params = [];

if ($q !== '') {
  $where[] = "(material_title LIKE ? OR subject_name LIKE ? OR state_name LIKE ? OR paper_type LIKE ?)";
  $like     = '%' . $q . '%';
  $types   .= 'ssss';
  $params[] = $like;
  $params[] = $like;
  $params[] = $like;
  $params[] = $like;
}

if ($subject !== '') {
  $where[]  = "(subject_name = ? OR subject_code = ?)";
  $types   .= 'ss';
  $params[] = $subject;
  $params[] = $subject;
}

if ($state !== '') {
  $where[]  = "(state_name = ? OR state_code = ?)";
  $types   .= 'ss';
  $params[] = $state;
  $params[] = $state;
}

if ($year !== '' && preg_match('/^\d{4}$/', $year)) {
  $where[]  = "year = ?";
  $types   .= 'i';
  $params[] = (int)$year;
}

if ($hasScheme) {
  $where[] = "has_scheme = 1";
}

$whereSql = 'WHERE ' . implode(' AND ', $where);

switch ($sort) {
  case 'newest':
    $orderSql = 'ORDER BY uploaded_at DESC, material_id DESC';
    break;
  case 'year':
    $orderSql = 'ORDER BY year DESC, paper_number ASC, material_id DESC';
    break;
  case 'popular':
  default:
    $orderSql = 'ORDER BY download_count DESC, uploaded_at DESC';
    break;
}

// Total count
$countSql  = "SELECT COUNT(*) AS total FROM v_material_catalog {$whereSql}";
$countStmt = $conn->prepare($countSql);
if ($types !== '') {
  $countStmt->bind_param($types, ...$params);
}
$countStmt->execute();
$totalResults = (int)($countStmt->get_result()->fetch_assoc()['total'] ?? 0);
$countStmt->close();

$totalPages = max(1, (int)ceil($totalResults / $perPage));
if ($page > $totalPages) {
  $page   = $totalPages;
  $offset = ($page - 1) * $perPage;
}

// Paginated results
$dataSql  = "SELECT * FROM v_material_catalog {$whereSql} {$orderSql} LIMIT ? OFFSET ?";
$dataStmt = $conn->prepare($dataSql);
$dataTypes  = $types . 'ii';
$dataParams = array_merge($params, [$perPage, $offset]);
$dataStmt->bind_param($dataTypes, ...$dataParams);
$dataStmt->execute();
$papers = $dataStmt->get_result()->fetch_all(MYSQLI_ASSOC);
$dataStmt->close();

function buildIndexUrl(array $overrides = []): string
{
  $base = [
    'q'          => $_GET['q'] ?? '',
    'subject'    => $_GET['subject'] ?? '',
    'state'      => $_GET['state'] ?? '',
    'year'       => $_GET['year'] ?? '',
    'has_scheme' => $_GET['has_scheme'] ?? '',
    'sort'       => $_GET['sort'] ?? '',
    'page'       => 1,
  ];
  foreach ($overrides as $k => $v) {
    if ($v === null || $v === '') {
      unset($base[$k]);
    } else {
      $base[$k] = $v;
    }
  }
  $clean = array_filter($base, static fn($val) => $val !== null && $val !== '');
  $query = http_build_query($clean);
  return 'index.php' . ($query !== '' ? '?' . $query : '');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home | SPMCentre</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>

  <?php if (!empty($loginMessage)): ?>
    <div id="loginPopup" class="logout-popup">
      <span class="popup-icon">✔</span>
      <span><?php echo htmlspecialchars($loginMessage); ?></span>
    </div>
  <?php endif; ?>

  <?php if (!empty($logoutMessage)): ?>
    <div id="logoutPopup" class="logout-popup">
      <span class="popup-icon">✔</span>
      <span><?php echo htmlspecialchars($logoutMessage); ?></span>
    </div>
  <?php endif; ?>

  <!-- Header -->
  <header class="site-header">
    <div class="container">
      <a class="logo" href="index.php">SPMCentre</a>
      <nav class="main-nav">
        <a href="pages/spm-timetable.php">SPM Timetable</a>
        <a href="pages/about.php">About Us</a>

        <?php if ($isLoggedIn): ?>

          <span>
            Welcome, <strong><?= strtoupper(htmlspecialchars($userName)) ?></strong>
          </span>

          <a class="btn btn-primary" href="pages/logout.php">
            Log Out
          </a>

        <?php else: ?>

          <a href="pages/login.php">Log In</a>
          <a class="btn btn-primary" href="pages/signup.php">
            Sign Up
          </a>

        <?php endif; ?>
      </nav>
    </div>
  </header>

  <main class="container">

    <!-- Hero + search -->
    <section class="hero">
      <h1>The Centralised Hub for Malaysian SPM Revision</h1>
      <form class="search-bar" action="index.php" method="get">
        <?php if ($subject !== ''): ?><input type="hidden" name="subject" value="<?= htmlspecialchars($subject) ?>"><?php endif; ?>
        <?php if ($state !== ''): ?><input type="hidden" name="state" value="<?= htmlspecialchars($state) ?>"><?php endif; ?>
        <?php if ($year !== ''): ?><input type="hidden" name="year" value="<?= htmlspecialchars($year) ?>"><?php endif; ?>
        <?php if ($hasScheme): ?><input type="hidden" name="has_scheme" value="1"><?php endif; ?>
        <?php if ($sort !== 'popular'): ?><input type="hidden" name="sort" value="<?= htmlspecialchars($sort) ?>"><?php endif; ?>
        <input type="search" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Search e.g. SBP Physics 2025" aria-label="Search papers">
        <button class="btn btn-primary" type="submit">Search</button>
      </form>
    </section>

    <!-- Filters -->
    <section class="card filters" aria-label="Filters">
      <div class="filter-row">
        <strong>SUBJECT</strong>
        <?php foreach ($subjectsList as $sub): ?>
          <?php
          $isActive = strcasecmp($subject, $sub['subject_name']) === 0 || strcasecmp($subject, $sub['subject_code']) === 0;
          $nextSub  = $isActive ? '' : $sub['subject_name'];
          ?>
          <a class="chip<?= $isActive ? ' active' : '' ?>" href="<?= htmlspecialchars(buildIndexUrl(['subject' => $nextSub, 'page' => 1])) ?>">
            <?= htmlspecialchars($sub['subject_name']) ?>
          </a>
        <?php endforeach; ?>
      </div>

      <div class="filter-row">
        <strong>STATE / TYPE</strong>
        <?php foreach ($statesList as $st): ?>
          <?php
          $isActive = strcasecmp($state, $st['state_name']) === 0 || strcasecmp($state, $st['state_code']) === 0;
          $nextSt   = $isActive ? '' : $st['state_name'];
          ?>
          <a class="chip<?= $isActive ? ' active' : '' ?>" href="<?= htmlspecialchars(buildIndexUrl(['state' => $nextSt, 'page' => 1])) ?>">
            <?= htmlspecialchars($st['state_name']) ?>
          </a>
        <?php endforeach; ?>
      </div>

      <div class="filter-row">
        <strong>SPM YEAR</strong>
        <?php foreach ($yearsList as $yr): ?>
          <?php
          $isActive = ($year === $yr);
          $nextYr   = $isActive ? '' : $yr;
          ?>
          <a class="chip<?= $isActive ? ' active' : '' ?>" href="<?= htmlspecialchars(buildIndexUrl(['year' => $nextYr, 'page' => 1])) ?>">
            <?= htmlspecialchars($yr) ?>
          </a>
        <?php endforeach; ?>
      </div>

      <div class="applied">
        <span class="muted">Applied criteria:</span>
        <?php if ($q !== ''): ?>
          <a class="badge" href="<?= htmlspecialchars(buildIndexUrl(['q' => '', 'page' => 1])) ?>">Search: "<?= htmlspecialchars($q) ?>" &times;</a>
        <?php endif; ?>
        <?php if ($subject !== ''): ?>
          <a class="badge" href="<?= htmlspecialchars(buildIndexUrl(['subject' => '', 'page' => 1])) ?>">Subject: <?= htmlspecialchars($subject) ?> &times;</a>
        <?php endif; ?>
        <?php if ($state !== ''): ?>
          <a class="badge" href="<?= htmlspecialchars(buildIndexUrl(['state' => '', 'page' => 1])) ?>">State/Type: <?= htmlspecialchars($state) ?> &times;</a>
        <?php endif; ?>
        <?php if ($year !== ''): ?>
          <a class="badge" href="<?= htmlspecialchars(buildIndexUrl(['year' => '', 'page' => 1])) ?>">Year: <?= htmlspecialchars($year) ?> &times;</a>
        <?php endif; ?>
        <?php if ($hasScheme): ?>
          <a class="badge" href="<?= htmlspecialchars(buildIndexUrl(['has_scheme' => '', 'page' => 1])) ?>">With Skema Jawapan &times;</a>
        <?php else: ?>
          <a class="chip" href="<?= htmlspecialchars(buildIndexUrl(['has_scheme' => '1', 'page' => 1])) ?>">+ With Skema Jawapan</a>
        <?php endif; ?>
        <a class="btn btn-primary" href="index.php">Clear Filter &times;</a>
      </div>
    </section>

    <!-- Paper list -->
    <section>
      <div class="list-head">
        <h2>Exam Papers <small class="muted">(<?= number_format($totalResults) ?> results)</small></h2>
        <form method="get" action="index.php" style="margin:0">
          <?php if ($q !== ''): ?><input type="hidden" name="q" value="<?= htmlspecialchars($q) ?>"><?php endif; ?>
          <?php if ($subject !== ''): ?><input type="hidden" name="subject" value="<?= htmlspecialchars($subject) ?>"><?php endif; ?>
          <?php if ($state !== ''): ?><input type="hidden" name="state" value="<?= htmlspecialchars($state) ?>"><?php endif; ?>
          <?php if ($year !== ''): ?><input type="hidden" name="year" value="<?= htmlspecialchars($year) ?>"><?php endif; ?>
          <?php if ($hasScheme): ?><input type="hidden" name="has_scheme" value="1"><?php endif; ?>
          <label class="muted" style="margin:0">Sort by:
            <select name="sort" style="width:auto" onchange="this.form.submit()">
              <option value="popular" <?= $sort === 'popular' ? ' selected' : '' ?>>Popular</option>
              <option value="newest" <?= $sort === 'newest' ? ' selected' : '' ?>>Newest</option>
              <option value="year" <?= $sort === 'year' ? ' selected' : '' ?>>Year</option>
            </select>
          </label>
        </form>
      </div>

      <div class="paper-grid">
        <?php if (empty($papers)): ?>
          <p class="muted">No exam papers matched your current search or filter criteria.</p>
        <?php else: ?>
          <?php foreach ($papers as $paper): ?>
            <?php
            $sizeMb = isset($paper['file_size_kb'])
              ? number_format((float)$paper['file_size_kb'] / 1024, 1) . ' MB'
              : 'PDF';
            $paperUrl = htmlspecialchars($paper['file_path']);
            ?>
            <article class="card paper-card">
              <div class="meta">
                <span class="source"><?= htmlspecialchars(strtoupper($paper['state_name'])) ?></span>
                <span><?= htmlspecialchars($sizeMb) ?> &middot; PDF</span>
              </div>
              <h3><?= htmlspecialchars($paper['material_title']) ?></h3>
              <?php if ((int)$paper['has_scheme'] === 1): ?>
                <span class="badge">Skema Jawapan</span>
              <?php else: ?>
                <span class="muted">Paper Only</span>
              <?php endif; ?>
              <div class="actions">
                <a class="btn" href="pages/preview-paper.php?id=<?= (int)$paper['material_id'] ?>">Preview</a>
                <a class="btn btn-primary" href="<?= $paperUrl ?>" download>Download</a>
              </div>
            </article>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <?php if ($totalPages > 1): ?>
        <nav class="pagination" aria-label="Pagination">
          <?php if ($page > 1): ?>
            <a href="<?= htmlspecialchars(buildIndexUrl(['page' => $page - 1])) ?>">&lsaquo; Previous</a>
          <?php endif; ?>

          <?php for ($p = 1; $p <= $totalPages; $p++): ?>
            <?php if ($p === 1 || $p === $totalPages || abs($p - $page) <= 1): ?>
              <a class="<?= $p === $page ? 'active' : '' ?>" href="<?= htmlspecialchars(buildIndexUrl(['page' => $p])) ?>"><?= $p ?></a>
            <?php elseif ($p === 2 && $page > 3): ?>
              <span>…</span>
            <?php elseif ($p === $totalPages - 1 && $page < $totalPages - 2): ?>
              <span>…</span>
            <?php endif; ?>
          <?php endfor; ?>

          <?php if ($page < $totalPages): ?>
            <a href="<?= htmlspecialchars(buildIndexUrl(['page' => $page + 1])) ?>">Next &rsaquo;</a>
          <?php endif; ?>
        </nav>
      <?php endif; ?>
    </section>

    <!-- Trust strip -->
    <section class="features">
      <div>
        <h3>Ministry &amp; State Sourced</h3>
        <p class="muted">Validated paper structures matching SPM Format Lembaga Peperiksaan.</p>
      </div>
      <div>
        <h3>Daily Archive Updates</h3>
        <p class="muted">New 2025 trial uploads processed within 24 hours of trial releases.</p>
      </div>
      <div>
        <h3>Single-Click Downloads</h3>
        <p class="muted">Clean high-compression PDF assets without watermarks or paywalls.</p>
      </div>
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
          <li><a href="pages/spm-timetable.php">SPM Timetable</a></li>
          <li><a href="pages/about.php">About Us</a></li>
          <li><a href="pages/admin-login.php">Admin Login</a></li>
        </ul>
      </div>
    </div>
  </footer>


  <script>
    const logoutPopup = document.getElementById("logoutPopup");

    if (logoutPopup) {
      setTimeout(() => {
        logoutPopup.classList.add("hide");

        setTimeout(() => {
          logoutPopup.remove();
        }, 400);
      }, 3000);
    }
  </script>

  <script>
    const loginPopup = document.getElementById("loginPopup");
    if (loginPopup) {
      setTimeout(() => {
        loginPopup.classList.add("hide");

        setTimeout(() => {
          loginPopup.remove();
        }, 400);
      }, 3000);
    }
  </script>
</body>

</html>