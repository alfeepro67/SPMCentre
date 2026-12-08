<?php
require_once __DIR__ . '/config/db.php';

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

/* ------------------------------------------------------------------
 * Helpers
 * ------------------------------------------------------------------ */
if (!function_exists('e')) {
  /** Escape for HTML. Use on every value printed from the DB or the URL. */
  function e($value): string
  {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
  }
}

/** Read a GET value as a trimmed string (arrays like ?q[]=x are ignored). */
function req_str(string $key): string
{
  $v = $_GET[$key] ?? '';
  return is_string($v) ? trim($v) : '';
}

/* Where the other pages live. If a teammate puts a page somewhere else,
 * change it HERE only - every link below uses this list. */
$links = [
  'timetable' => 'php/spm-timetable.php',
  'about'     => 'php/about.php',
  'login'     => 'php/login.php',
  'signup'    => 'php/signup.php',
  'logout'    => 'php/logout.php',
  'preview'   => 'php/preview-paper.php',
  'admin'     => 'php/admin-repository.php',
];

$loggedIn = !empty($_SESSION['user_id']);
$isAdmin  = $loggedIn && ($_SESSION['role'] ?? '') === 'Admin';

/* ------------------------------------------------------------------
 * Read + validate search / filter / sort / page from the URL
 * ------------------------------------------------------------------ */
$yearsList = ['2025', '2024', '2023', '2022', '2021'];

$q       = mb_substr(req_str('q'), 0, 100);
$subject = req_str('subject');
$state   = req_str('state');
$year    = req_str('year');
if (!preg_match('/^\d{4}$/', $year)) {
  $year = '';
}
$hasScheme = req_str('has_scheme') === '1';
$sort      = in_array(req_str('sort'), ['popular', 'newest', 'year'], true) ? req_str('sort') : 'popular';
$page      = max(1, (int)req_str('page'));
$perPage   = 9;

/* Current criteria in one array, used to build every link on the page. */
$F = [
  'q' => $q, 'subject' => $subject, 'state' => $state, 'year' => $year,
  'has_scheme' => $hasScheme ? '1' : '', 'sort' => $sort,
];

/** Link to index.php keeping the current criteria; $over replaces some of them. */
function index_url(array $F, array $over = []): string
{
  $p = array_merge($F, ['page' => 1], $over);
  if (($p['sort'] ?? '') === 'popular') unset($p['sort']);
  if ((int)($p['page'] ?? 1) === 1)     unset($p['page']);
  $p = array_filter($p, static fn($v) => $v !== null && $v !== '');
  return 'index.php' . ($p ? '?' . http_build_query($p) : '');
}

/* ------------------------------------------------------------------
 * Lookup lists for the filter chips
 * ------------------------------------------------------------------ */
$subjectsRes  = $conn->query("SELECT subject_id, subject_name, subject_code FROM subjects ORDER BY subject_name ASC");
$subjectsList = $subjectsRes ? $subjectsRes->fetch_all(MYSQLI_ASSOC) : [];

$statesRes  = $conn->query("SELECT state_id, state_name, state_code FROM states ORDER BY state_name ASC");
$statesList = $statesRes ? $statesRes->fetch_all(MYSQLI_ASSOC) : [];

/* ------------------------------------------------------------------
 * Build the WHERE clause (prepared statement - safe from SQL injection)
 * ------------------------------------------------------------------ */
$where  = ["status = 'Published'"];   // BR-03: students only ever see Published papers
$types  = '';
$params = [];

/* Search: split into words; EVERY word must match somewhere (title, document ID,
 * subject, state, year). So "SBP Physics 2025" finds "2025 SBP Physics - Kertas 1". */
$terms = array_slice(preg_split('/\s+/u', $q, -1, PREG_SPLIT_NO_EMPTY) ?: [], 0, 6);
foreach ($terms as $term) {
  $like = '%' . addcslashes($term, '%_\\') . '%';
  $where[] = "(paper_title LIKE ? OR document_code LIKE ? OR subject_name LIKE ? OR subject_code LIKE ?"
           . " OR state_name LIKE ? OR state_code LIKE ? OR CAST(year AS CHAR) LIKE ?)";
  $types .= 'sssssss';
  array_push($params, $like, $like, $like, $like, $like, $like, $like);
}

if ($subject !== '') {
  $where[]  = "(subject_name = ? OR subject_code = ?)";
  $types   .= 'ss';
  array_push($params, $subject, $subject);
}

if ($state !== '') {
  $where[]  = "(state_name = ? OR state_code = ?)";
  $types   .= 'ss';
  array_push($params, $state, $state);
}

if ($year !== '') {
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
    $orderSql = 'ORDER BY uploaded_at DESC, paper_id DESC';
    break;
  case 'year':
    $orderSql = 'ORDER BY year DESC, paper_number ASC, paper_id DESC';
    break;
  case 'popular':
  default:
    $orderSql = 'ORDER BY download_count DESC, uploaded_at DESC, paper_id DESC';
    break;
}

/* ------------------------------------------------------------------
 * Total count + the current page of results
 * ------------------------------------------------------------------ */
$countStmt = $conn->prepare("SELECT COUNT(*) AS total FROM v_material_catalog {$whereSql}");
if ($types !== '') {
  $countStmt->bind_param($types, ...$params);
}
$countStmt->execute();
$totalResults = (int)($countStmt->get_result()->fetch_assoc()['total'] ?? 0);
$countStmt->close();

$totalPages = max(1, (int)ceil($totalResults / $perPage));
$page       = min($page, $totalPages);
$offset     = ($page - 1) * $perPage;

$dataStmt   = $conn->prepare("SELECT * FROM v_material_catalog {$whereSql} {$orderSql} LIMIT ? OFFSET ?");
$dataTypes  = $types . 'ii';
$dataParams = array_merge($params, [$perPage, $offset]);
$dataStmt->bind_param($dataTypes, ...$dataParams);
$dataStmt->execute();
$papers = $dataStmt->get_result()->fetch_all(MYSQLI_ASSOC);
$dataStmt->close();

$anyCriteria = ($q !== '' || $subject !== '' || $state !== '' || $year !== '' || $hasScheme);

/* Live numbers for the footer (published papers only) */
$statRow = $conn->query(
  "SELECT COUNT(*) AS papers, COALESCE(SUM(scheme_file_path IS NOT NULL), 0) AS schemes
     FROM materials WHERE status = 'Published'"
);
$stats = $statRow ? $statRow->fetch_assoc() : ['papers' => 0, 'schemes' => 0];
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

  <!-- Header -->
  <header class="site-header">
    <div class="container">
      <a class="logo" href="index.php">SPMCentre</a>
      <nav class="main-nav">
        <a href="<?= e($links['timetable']) ?>">SPM Timetable</a>
        <a href="<?= e($links['about']) ?>">About Us</a>
        <?php if ($loggedIn): ?>
          <?php if ($isAdmin): ?><a href="<?= e($links['admin']) ?>">Admin Console</a><?php endif; ?>
          <a class="btn btn-primary" href="<?= e($links['logout']) ?>">Log Out</a>
        <?php else: ?>
          <a href="<?= e($links['login']) ?>">Log In</a>
          <a class="btn btn-primary" href="<?= e($links['signup']) ?>">Sign Up</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>

  <main class="container">

    <!-- Hero + search -->
    <section class="hero">
      <span class="badge">VERIFIED SPM PAST YEAR &amp; TRIAL ARCHIVE 2021–2025</span>
      <h1>The Centralised Hub for Malaysian SPM Revision</h1>
      <p>Access high-definition trial questions, exact marking schemes, and SPM state papers curated systematically for national exam candidates.</p>
      <form class="search-bar" action="index.php" method="get">
        <?php if ($subject !== ''): ?><input type="hidden" name="subject" value="<?= e($subject) ?>"><?php endif; ?>
        <?php if ($state !== ''): ?><input type="hidden" name="state" value="<?= e($state) ?>"><?php endif; ?>
        <?php if ($year !== ''): ?><input type="hidden" name="year" value="<?= e($year) ?>"><?php endif; ?>
        <?php if ($hasScheme): ?><input type="hidden" name="has_scheme" value="1"><?php endif; ?>
        <?php if ($sort !== 'popular'): ?><input type="hidden" name="sort" value="<?= e($sort) ?>"><?php endif; ?>
        <input type="search" name="q" value="<?= e($q) ?>" maxlength="100" placeholder="Search e.g. SBP Physics 2025" aria-label="Search papers">
        <button class="btn btn-primary" type="submit">Search</button>
      </form>
    </section>

    <!-- Filters -->
    <section class="card filters" aria-label="Filters">
      <div class="filter-row">
        <strong>SUBJECT</strong>
        <?php foreach ($subjectsList as $sub): ?>
          <?php
          $isActive = $subject !== '' && (strcasecmp($subject, $sub['subject_name']) === 0 || strcasecmp($subject, $sub['subject_code']) === 0);
          $nextSub  = $isActive ? '' : $sub['subject_name'];
          ?>
          <a class="chip<?= $isActive ? ' active' : '' ?>" href="<?= e(index_url($F, ['subject' => $nextSub])) ?>">
            <?= e($sub['subject_name']) ?>
          </a>
        <?php endforeach; ?>
      </div>

      <div class="filter-row">
        <strong>STATE / TYPE</strong>
        <?php foreach ($statesList as $st): ?>
          <?php
          $isActive = $state !== '' && (strcasecmp($state, $st['state_name']) === 0 || strcasecmp($state, $st['state_code']) === 0);
          $nextSt   = $isActive ? '' : $st['state_name'];
          ?>
          <a class="chip<?= $isActive ? ' active' : '' ?>" href="<?= e(index_url($F, ['state' => $nextSt])) ?>">
            <?= e($st['state_name']) ?>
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
          <a class="chip<?= $isActive ? ' active' : '' ?>" href="<?= e(index_url($F, ['year' => $nextYr])) ?>">
            <?= e($yr) ?>
          </a>
        <?php endforeach; ?>
      </div>

      <div class="applied">
        <span class="muted">Applied criteria:</span>
        <?php if ($q !== ''): ?>
          <a class="badge" href="<?= e(index_url($F, ['q' => ''])) ?>">Search: "<?= e($q) ?>" &times;</a>
        <?php endif; ?>
        <?php if ($subject !== ''): ?>
          <a class="badge" href="<?= e(index_url($F, ['subject' => ''])) ?>">Subject: <?= e($subject) ?> &times;</a>
        <?php endif; ?>
        <?php if ($state !== ''): ?>
          <a class="badge" href="<?= e(index_url($F, ['state' => ''])) ?>">State/Type: <?= e($state) ?> &times;</a>
        <?php endif; ?>
        <?php if ($year !== ''): ?>
          <a class="badge" href="<?= e(index_url($F, ['year' => ''])) ?>">Year: <?= e($year) ?> &times;</a>
        <?php endif; ?>
        <?php if ($hasScheme): ?>
          <a class="badge" href="<?= e(index_url($F, ['has_scheme' => ''])) ?>">With Skema Jawapan &times;</a>
        <?php else: ?>
          <a class="chip" href="<?= e(index_url($F, ['has_scheme' => '1'])) ?>">+ With Skema Jawapan</a>
        <?php endif; ?>
        <a class="btn btn-primary" href="index.php">Clear Filter &times;</a>
      </div>
    </section>

    <!-- Paper list -->
    <section>
      <div class="list-head">
        <h2>Exam Papers <small class="muted">(<?= number_format($totalResults) ?> results)</small></h2>
        <form method="get" action="index.php" style="margin:0">
          <?php if ($q !== ''): ?><input type="hidden" name="q" value="<?= e($q) ?>"><?php endif; ?>
          <?php if ($subject !== ''): ?><input type="hidden" name="subject" value="<?= e($subject) ?>"><?php endif; ?>
          <?php if ($state !== ''): ?><input type="hidden" name="state" value="<?= e($state) ?>"><?php endif; ?>
          <?php if ($year !== ''): ?><input type="hidden" name="year" value="<?= e($year) ?>"><?php endif; ?>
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
          <p class="muted">
            No exam papers matched your current search or filter criteria.
            <?php if ($anyCriteria): ?><a href="index.php"><strong>Clear all filters</strong></a><?php endif; ?>
          </p>
        <?php else: ?>
          <?php foreach ($papers as $paper): ?>
            <?php
            $sizeMb = $paper['file_size_kb'] !== null
              ? number_format((float)$paper['file_size_kb'] / 1024, 1) . ' MB'
              : 'PDF';
            ?>
            <article class="card paper-card">
              <div class="meta">
                <span class="source"><?= e(strtoupper($paper['state_name'])) ?></span>
                <span><?= e($sizeMb) ?> &middot; PDF</span>
              </div>
              <h3><?= e($paper['paper_title']) ?></h3>
              <?php if ((int)$paper['has_scheme'] === 1): ?>
                <span class="badge">Skema Jawapan</span>
              <?php else: ?>
                <span class="muted">Paper Only</span>
              <?php endif; ?>
              <div class="actions">
                <a class="btn" href="<?= e($links['preview']) ?>?id=<?= (int)$paper['paper_id'] ?>">Preview</a>
                <a class="btn btn-primary" href="<?= e($paper['file_path']) ?>" download>Download</a>
              </div>
            </article>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <?php if ($totalPages > 1): ?>
        <nav class="pagination" aria-label="Pagination">
          <?php if ($page > 1): ?>
            <a href="<?= e(index_url($F, ['page' => $page - 1])) ?>">&lsaquo; Previous</a>
          <?php endif; ?>

          <?php for ($p = 1; $p <= $totalPages; $p++): ?>
            <?php if ($p === 1 || $p === $totalPages || abs($p - $page) <= 1): ?>
              <a class="<?= $p === $page ? 'active' : '' ?>" href="<?= e(index_url($F, ['page' => $p])) ?>"><?= $p ?></a>
            <?php elseif ($p === 2 && $page > 3): ?>
              <span>…</span>
            <?php elseif ($p === $totalPages - 1 && $page < $totalPages - 2): ?>
              <span>…</span>
            <?php endif; ?>
          <?php endfor; ?>

          <?php if ($page < $totalPages): ?>
            <a href="<?= e(index_url($F, ['page' => $page + 1])) ?>">Next &rsaquo;</a>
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
        <p class="muted">&copy; <?= date('Y') ?> SPMCentre. All rights reserved.<br>The authoritative academic repository for national examination revision.</p>
      </div>
      <div>
        <h4>ARCHIVE STATISTICS</h4>
        <p><strong><?= number_format((int)$stats['papers']) ?></strong> Exam Papers<br><strong><?= number_format((int)$stats['schemes']) ?></strong> Marking Schemes</p>
      </div>
      <div>
        <h4>PLATFORM</h4>
        <ul>
          <li><a href="index.php">Browse Papers</a></li>
          <li><a href="<?= e($links['timetable']) ?>">SPM Timetable</a></li>
          <li><a href="<?= e($links['about']) ?>">About Us</a></li>
        </ul>
      </div>
    </div>
  </footer>

</body>

</html>
