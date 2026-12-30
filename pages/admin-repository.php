<?php
session_start();

require_once __DIR__ . '/../config/db.php';

// Check whether an admin is logged in
if (!isset($_SESSION["admin_id"])) {
  header("Location: admin-login.php");
  exit();
}


//Helper function for safe HTML output
function e($value)
{
  return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}

// Ungkapan SQL (ikut spmcentre.sql: table materials, column paper_id & paper_title)
// download_count = bilangan rekod 'Download' dalam audit_logs, has_scheme = ada fail skema
$downloadSQL = "(SELECT COUNT(*) FROM audit_logs a WHERE a.paper_id = m.paper_id AND a.activity_type = 'Download')";
$hasSchemeSQL = "(m.scheme_file_path IS NOT NULL)";

// Search
$search = trim($_GET["search"] ?? "");

// Filters
$subjectId = (int)($_GET["subject"] ?? 0);
$stateId = (int)($_GET["state"] ?? 0);
$audit = $_GET["audit"] ?? "all";

// Sorting
$sort = $_GET["sort"] ?? "recent";

if (!in_array($sort, ["recent", "downloads"], true)) {
  $sort = "recent";
}

$orderBy = ($sort === "downloads") ? "$downloadSQL DESC, m.paper_id DESC" : "m.uploaded_at DESC, m.paper_id DESC";

// Pagination
$page = max(1, (int)($_GET["page"] ?? 1));

$perPage = (int)($_GET["per_page"] ?? 10);

if (!in_array($perPage, [10, 25, 50], true)) {
  $perPage = 10;
}

$offset = ($page - 1) * $perPage;

// Build filters
$where = [];
$params = [];
$types = "";

if ($search !== "") {
  $where[] = "(
  CAST(m.paper_id AS CHAR) LIKE ?
  OR m.document_code LIKE ?
  OR m.paper_title LIKE ?
  OR s.subject_name LIKE ?
  OR st.state_name LIKE ?
  )";

  $keyword = "%" . $search . "%";

  $params[] = $keyword;
  $params[] = $keyword;
  $params[] = $keyword;
  $params[] = $keyword;
  $params[] = $keyword;

  $types .= "sssss";
}

if ($subjectId > 0) {
  $where[] = "m.subject_id = ?";
  $params[] = $subjectId;
  $types .= "i";
}

if ($stateId > 0) {
  $where[] = "m.state_id = ?";
  $params[] = $stateId;
  $types .= "i";
}

if ($audit === "complete") {
  $where[] = "$hasSchemeSQL = 1";
} elseif ($audit === "missing") {
  $where[] = "$hasSchemeSQL = 0";
}

$whereSQL = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

// Export materials as CSV
if (isset($_GET["export"]) && $_GET["export"] === "csv") {
  $exportSQL = "
  
  SELECT
  m.paper_id,
  m.document_code,
  m.paper_title,
  s.subject_name,
  st.state_name,
  m.year,
  m.paper_type,
  $downloadSQL AS download_count,
  $hasSchemeSQL AS has_scheme
  FROM materials m
  JOIN subjects s ON m.subject_id = s.subject_id
  LEFT JOIN states st ON m.state_id = st.state_id
  $whereSQL
  ORDER BY $orderBy
  ";

  $exportStmt = $conn->prepare($exportSQL);

  if (!empty($params)) {
    $exportStmt->bind_param($types, ...$params);
  }

  $exportStmt->execute();
  $exportResult = $exportStmt->get_result();

  // Set CSV dwonload headers
  header("Content-Type: text/csv; charset=utf-8");
  header("Content-Disposition: attachment; filename=spmcentre_repository.csv");

  // Create CSV output
  $output = fopen("php://output", "w");

  // CSV column headings
  fputcsv($output, ["Paper ID", "Document Code", "Paper Title", "Subject", "State", "Year", "Paper Type", "Downloads", "Marking Scheme"]);

  // Export each material
  while ($row = $exportResult->fetch_assoc()) {
    fputcsv($output, [
      $row["paper_id"],
      $row["document_code"],
      $row["paper_title"],
      $row["subject_name"],
      $row["state_name"] ?? "National / Not state-specific",
      $row["year"],
      $row["paper_type"],
      $row["download_count"],
      ((int)$row["has_scheme"] === 1) ? "Yes" : "No"
    ]);
  }
  fclose($output);
  $exportStmt->close();
  exit();
}

// Count filtered materials
$countSQL = "
SELECT COUNT(*) AS total
FROM materials m
JOIN subjects s ON m.subject_id = s.subject_id
LEFT JOIN states st ON m.state_id = st.state_id
$whereSQL
";

$countStmt = $conn->prepare($countSQL);

if (!empty($params)) {
  $countStmt->bind_param($types, ...$params);
}

$countStmt->execute();

$totalMaterials = (int)$countStmt->get_result()->fetch_assoc()["total"];

$countStmt->close();

// Pagination calculations
$totalPages = max(1, (int)ceil($totalMaterials / $perPage));

if ($page > $totalPages) {
  $page = $totalPages;
  $offset = ($page - 1) * $perPage;
}

// Calculate displayed record range
$startRecord = ($totalMaterials > 0) ? $offset + 1 : 0;
$endRecord = min($offset + $perPage, $totalMaterials);

// Get materials
$sql = "
SELECT
m.paper_id,
m.document_code,
m.paper_title,
m.paper_type,
m.year,
$downloadSQL AS download_count,
$hasSchemeSQL AS has_scheme,
m.file_path,
m.scheme_file_path,
s.subject_name,
st.state_name
FROM materials m
JOIN subjects s ON m.subject_id = s.subject_id
LEFT JOIN states st ON m.state_id = st.state_id
$whereSQL
ORDER BY $orderBy
LIMIT ? OFFSET ?
";


$stmt = $conn->prepare($sql);

$queryParams = $params;
$queryTypes = $types . "ii";

$queryParams[] = $perPage;
$queryParams[] = $offset;

$stmt->bind_param($queryTypes, ...$queryParams);

$stmt->execute();

$result = $stmt->get_result();

// Store materials for display
$materials = [];

while ($row = $result->fetch_assoc()) {
  $materials[] = $row;
}

$stmt->close();

// Repository statistics
$statsResult = $conn->query("
SELECT
COUNT(*) AS total,
COALESCE(SUM(scheme_file_path IS NOT NULL), 0) AS complete,
COALESCE(SUM(scheme_file_path IS NULL), 0) AS missing
FROM materials
");

$stats = $statsResult->fetch_assoc();

// Load subjects for filters
$subjects = [];

$subjectResult = $conn->query("
SELECT subject_id, subject_name
FROM subjects
ORDER BY subject_name ASC
");

while ($row = $subjectResult->fetch_assoc()) {
  $subjects[] = $row;
}

// Load states for filters
$states = [];

$stateResult = $conn->query("
SELECT state_id, state_name
FROM states
ORDER BY state_name ASC
");

while ($row = $stateResult->fetch_assoc()) {
  $states[] = $row;
}

// Preserve filters in pagination links
function pageLink($pageNumber)
{
  $params = $_GET;
  $params["page"] = $pageNumber;

  return "admin-repository.php?" . http_build_query($params);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Paper Repository | SPMCentre</title>
  <link rel="stylesheet" href="../css/style.css">
</head>

<body>

  <!-- Header -->
  <header class="site-header">
    <div class="container">
      <a class="logo" href="admin-repository.php">SPMCentre <span class="badge-admin">ADMIN</span></a>
      <nav class="main-nav">
        <a href="admin-repository.php" class="active">Paper Repository</a>
        <a href="admin-upload.php">Upload Paper</a>
        <a href="../index.php">View Public Site</a>
        <a class="btn btn-primary" href="admin-upload.php">+ Upload New Paper</a>
      </nav>
    </div>
  </header>

  <main class="container">

    <section class="admin-title">
      <div>
        <span class="badge">ADMIN CONTENT MANAGEMENT</span> <small class="muted">Repository Control &bull; v2.6.4</small>
        <h1 style="font-size:40px">SPM Exam Paper Repository</h1>
        <p class="muted">Manage, audit, update, and verify past year and state trial papers across the national archive.</p>
      </div>
      <a class="btn btn-primary" href="admin-upload.php">+ Upload New Paper</a>
    </section>

    <!-- KPI cards -->
    <section class="kpi-grid">
      <div class="card">
        <small class="muted">TOTAL ARCHIVED PAPERS</small>
        <strong><?= number_format((int)$stats["total"]) ?></strong>
        <span class="badge">All uploaded materials</span>
      </div>

      <div class="card">
        <small class="muted">PAIRED WITH SKEMA JAWAPAN</small>
        <strong><?= number_format((int)$stats["complete"]) ?></strong>
        <span class="badge">Materials with marking schemes</span>
      </div>
    </section>

    <!-- Search + filters -->
    <section class="card filters">
      <form class="search-bar" style="max-width:none;margin-bottom:16px" action="admin-repository.php" method="GET">
        <input type="search" name="search" value="<?= e($search) ?>" placeholder="Search by paper title, document ID, subject, or state..." aria-label="Search">

        <input type="hidden" name="subject" value="<?= $subjectId ?>">
        <input type="hidden" name="state" value="<?= $stateId ?>">
        <input type="hidden" name="audit" value="<?= e($audit) ?>">
        <input type="hidden" name="sort" value="<?= e($sort) ?>">
        <input type="hidden" name="per_page" value="<?= $perPage ?>">

        <button class="btn btn-primary" type="submit">Search</button>


      </form>
      <div class="filter-row">
        <strong>SUBJECT</strong>

        <a href="admin-repository.php?<?= e(http_build_query(array_merge($_GET, ['subject' => 0, 'page' => 1]))) ?>" class="chip <?= ($subjectId === 0) ? 'active' : '' ?>">
          All
        </a>

        <?php foreach ($subjects as $subject): ?>

          <a href="admin-repository.php?<?= e(http_build_query(array_merge($_GET, ['subject' => $subject['subject_id'], 'page' => 1])))  ?>" class="chip <?= ($subjectId === (int)$subject['subject_id']) ? 'active' : '' ?>">
            <?= e($subject["subject_name"]) ?>
          </a>

        <?php endforeach; ?>
      </div>

      <div class="filter-row">
        <strong>STATE / TYPE</strong>

        <a href="admin-repository.php?<?= e(http_build_query(array_merge($_GET, ['state' => 0, 'page' => 1]))) ?>" class="chip <?= ($stateId === 0) ? 'active' : '' ?>">
          All
        </a>

        <?php foreach ($states as $state): ?>
          <a href="admin-repository.php?<?= e(http_build_query(array_merge($_GET, ['state' => $state['state_id'], 'page' => 1]))) ?>" class="chip <?= ($stateId === (int)$state['state_id']) ? 'active' : '' ?>">
            <?= e($state["state_name"]) ?>
          </a>
        <?php endforeach; ?>
      </div>
      <div class="filter-row">
        <strong>AUDIT STATUS</strong>
        <a href="admin-repository.php?<?= e(http_build_query(array_merge($_GET, ['audit' => 'all', 'page' => 1]))) ?>" class="chip <?= ($audit === 'all') ? 'active' : '' ?>">
          All Papers
        </a>

        <a href="admin-repository.php?<?= e(http_build_query(array_merge($_GET, ['audit' => 'complete', 'page' => 1]))) ?>" class="chip <?= ($audit === 'complete') ? 'active' : '' ?>">
          Complete (Paper + Skema)
        </a>

        <a href="admin-repository.php?<?= e(http_build_query(array_merge($_GET, ['audit' => 'missing', 'page' => 1]))) ?>" class="chip <?= ($audit === 'missing') ? 'active' : '' ?>">
          Missing skema jawapan
        </a>
      </div>
    </section>

    <!-- Catalog table -->
    <section class="card" style="padding:0">
      <div class="table-tools">
        <div>
          <h2 style="margin:0;display:inline">Paper Catalog</h2>
          <span class="badge">Showing <?= $startRecord ?>—<?= $endRecord ?> of <?= number_format($totalMaterials) ?> materials</span>
        </div>
        <div>

          <form method="GET" action="admin-repository.php" style="display:inline">

            <input type="hidden" name="search" value="<?= e($search) ?>">
            <input type="hidden" name="subject" value="<?= $subjectId ?>">
            <input type="hidden" name="state" value="<?= $stateId ?>">
            <input type="hidden" name="audit" value="<?= e($audit) ?>">
            <input type="hidden" name="per_page" value="<?= $perPage ?>">

            <label style="display: inline;margin:0">
              Sort by:

              <select name="sort" style="width:auto" onchange="this.form.submit()">

                <option value="recent" <?= ($sort === "recent") ? "selected" :  "" ?>>
                  Most Recent
                </option>
                <option value="downloads" <?= ($sort === "downloads") ? "selected" :  "" ?>>
                  Most Downloaded
                </option>

              </select>
            </label>
          </form>
          <form method="GET" action="admin-repository.php" style="display:inline">

            <input type="hidden" name="search" value="<?= e($search) ?>">
            <input type="hidden" name="subject" value="<?= $subjectId ?>">
            <input type="hidden" name="state" value="<?= $stateId ?>">
            <input type="hidden" name="audit" value="<?= e($audit) ?>">
            <input type="hidden" name="sort" value="<?= e($sort) ?>">
            <input type="hidden" name="per_page" value="<?= $perPage ?>">

            <button class="btn" type="submit" name="export" value="csv">
              Export CSV
            </button>
          </form>
        </div>
      </div>
      <div class="table-wrap" style="border:0;border-radius:0">
        <table>
          <thead>
            <tr>
              <th>Document ID &amp; Paper Title</th>
              <th>Subject</th>
              <th>State / Type</th>
              <th>Year</th>
              <th>Skema Status</th>
              <th>Downloads</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>

            <?php if (empty($materials)): ?>

              <tr>

                <td colspan="7" style="text-align: center;padding: 30px;">
                  No materials found.
                </td>
              </tr>

            <?php else: ?>

              <?php foreach ($materials as $material): ?>
                <tr class="<?= ((int)$material["has_scheme"] === 0) ? 'row-missing' : '' ?>">

                  <!-- Document ID and Title -->
                  <td>
                    <strong><?= e($material["paper_title"]) ?></strong>
                    <br>
                    <small class="muted">
                      Document ID: <?= e($material["document_code"]) ?> (#<?= (int)$material["paper_id"] ?>)
                    </small>
                  </td>

                  <!-- Subject -->
                  <td>
                    <?= e($material["subject_name"]) ?>
                  </td>

                  <!-- State / Type -->
                  <td>

                    <span class="badge">
                      <?= e($material["state_name"] ?? "National / Not state-specific") ?>
                    </span>
                  </td>


                  <!-- Year -->
                  <td>
                    <?= e($material["year"]) ?>
                    <br>
                    <small class="muted"><?= e($material["paper_type"]) ?></small>
                  </td>

                  <!-- Scheme Status -->
                  <td>
                    <?php if ((int)$material["has_scheme"] === 1): ?>

                      <span class="badge">Skema Attached</span>

                    <?php else: ?>

                      <span class="badge badge-danger">Missing Skema</span>

                    <?php endif; ?>

                  </td>


                  <!-- Downloads -->
                  <td>
                    <?= number_format((int)$material["download_count"]) ?>
                  </td>

                  <!-- Actions -->
                  <td>

                    <a href="../<?= e($material["file_path"]) ?>" target="_blank" rel="noopener">
                      View
                    </a>

                    |

                    <a href="admin-edit-material.php?id=<?= (int)$material["paper_id"] ?>">
                      Edit
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>

          </tbody>
        </table>
      </div>

      <div class="table-foot">

        <span>
          Page <strong><?= $page ?></strong> of <strong> <?= $totalPages ?> </strong>
        </span>

        <nav class="pagination" style="margin:0">

          <?php if ($page > 1): ?>
            <a href="<?= e(pageLink($page - 1)) ?>">
              &lsaquo; Previous
            </a>
          <?php else: ?>
            <span>&lsaquo; Previous</span>
          <?php endif; ?>

          <?php
          $startPage = max(1, $page - 2);
          $endPage = min($totalPages, $page + 2);

          for ($i = $startPage; $i <= $endPage; $i++): ?>

            <a class="<?= ($i === $page) ? 'active' : '' ?>" href="<?= e(pageLink($i)) ?>">
              <?= $i ?>
            </a>
          <?php endfor; ?>

          <?php if ($page < $totalPages): ?>

            <a href="<?= e(pageLink($page + 1)) ?>">
              Next &rsaquo;
            </a>

          <?php else: ?>
            <span>Next &rsaquo;</span>
          <?php endif; ?>

        </nav>

        <form method="GET" action="admin-repository.php" style="display:inline">

          <input type="hidden" name="search" value="<?= e($search) ?>">
          <input type="hidden" name="subject" value="<?= e($subjectId) ?>">
          <input type="hidden" name="state" value="<?= e($stateId) ?>">
          <input type="hidden" name="audit" value="<?= e($audit) ?>">
          <input type="hidden" name="sort" value="<?= e($sort) ?>">

          <label style="display:inline;margin:0">
            Rows per page:

            <select name="per_page" style="width:auto" onchange="this.form.submit()">

              <option value="10" <?= ($perPage === 10) ? 'selected' : '' ?>>
                10
              </option>
              <option value="25" <?= ($perPage === 25) ? 'selected' : '' ?>>
                25
              </option>
              <option value="50" <?= ($perPage === 50) ? 'selected' : '' ?>>
                50
              </option>
            </select>
          </label>
        </form>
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
          <li><a href="admin-repository.php">Admin Console</a></li>
        </ul>
      </div>
    </div>
  </footer>

</body>

</html>