<?php
session_start();

require_once __DIR__ . '/../config/db.php';

// Get material ID from URL
$materialId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$materialId || $materialId <= 0) {
  die("Invalid material ID.");
}

// Get material information from database
$stmt = $conn->prepare("
SELECT
m.*,
s.subject_name,
st.state_name
FROM material m
INNER JOIN subject s ON m.subject_id = s.subject_id
INNER JOIN state st ON m.state_id = st.state_id
WHERE m.material_id = ?
AND m.status = 'Published'
");

$stmt->bind_param("i", $materialId);
$stmt->execute();

$result = $stmt->get_result();
$paper = $result->fetch_assoc();
$stmt->close();

if (!$paper) {
  die("Material not found or not published.");
}

//PDF file paths
$paperUrl = '../' . ltrim($paper['file_path'], '/');

$schemeUrl = !empty($paper['scheme_file_path']) ? '../' . ltrim($paper['scheme_file_path'], '/') : '';

$sizeMb = number_format((float)$paper['file_size_kb'] / 1024, 1);
// Get related materials with the same subject
$relatedStmt = $conn->prepare("
 SELECT
 material_id,
 material_title,
 paper_type,
 paper_number,
 year,
 has_scheme,
 file_path,
 scheme_file_path,
 state_name
 FROM material m
 INNER JOIN state st ON m.state_id = st.state_id
 WHERE m.subject_id = ?
 AND material_id != ?
 AND status = 'Published'
 ORDER BY year DESC, material_id DESC
 LIMIT 3
");

$relatedStmt->bind_param(
  "ii",
  $paper['subject_id'],
  $materialId
);

$relatedStmt->execute();
$relatedResult = $relatedStmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($paper['material_title']) ?> | SPMCentre</title>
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

  <main class="container">

    <!-- Breadcrumb -->
    <nav class="breadcrumb">
      <a href="../index.php">Home</a>
      &rsaquo;
      <a href="../index.php"><?= htmlspecialchars($paper['subject_name']) ?></a>
      &rsaquo;
      <strong><?= htmlspecialchars($paper['material_title']) ?></strong>
    </nav>

    <!-- Document header -->
    <section class="card doc-header">
      <div>
        <small class="muted">
          DOCUMENT ID: SPM-<?= (int)$paper['material_id'] ?>
        </small>

        <span class="badge">Verified Archive</span>

        <h1><?= htmlspecialchars($paper['material_title']) ?></h1>

        <div class="tags">
          <span class="badge">
            Subject: <?= htmlspecialchars($paper['subject_name']) ?>
          </span>

          <span class="badge">
            State/Type: <?= htmlspecialchars($paper['state_name']) ?>
          </span>

          <span class="badge">
            Year: <?= htmlspecialchars($paper['year']) ?>
          </span>

          <?php if ((int)$paper['has_scheme'] === 1): ?>
            <span class="badge">Skema Jawapan Available</span>
          <?php endif; ?>
        </div>
      </div>

      <div>
        <a class="btn btn-primary"
          href="<?= htmlspecialchars($paperUrl) ?>"
          download>
          Download Question Paper
        </a>

        <?php if ($schemeUrl !== ''): ?>
          <a class="btn"
            href="<?= htmlspecialchars($schemeUrl) ?>"
            download>
            Download Marking Scheme
          </a>
        <?php endif; ?>
      </div>
    </section>

    <!-- Quick stats -->
    <section class="stats-strip">
      <div>
        <small>Paper Type</small>
        <strong><?= htmlspecialchars($paper['paper_type']) ?></strong>
      </div>

      <div>
        <small>Paper Number</small>
        <strong><?= htmlspecialchars($paper['paper_number']) ?></strong>
      </div>

      <div>
        <small>Year</small>
        <strong><?= htmlspecialchars($paper['year']) ?></strong>
      </div>

      <div>
        <small>File Size</small>
        <strong><?= $sizeMb ?> MB</strong>
      </div>
    </section>

    <!-- PDF viewer -->
    <section class="viewer" aria-label="PDF viewer">
      <div class="viewer-bar">
        <span> <?= htmlspecialchars(basename($paper['file_name'])) ?>
          <small><?= $sizeMb ?> MB</small>
        </span>

        <span>PDF Document</span>
        <span>
          <a href="<?= htmlspecialchars($paperUrl) ?>" target="_blank">
            Open PDF
          </a>
        </span>
      </div>

      <div class="viewer-page">
        <iframe src="<?= htmlspecialchars($paperUrl) ?>"
          width="100%"
          height="700px"
          style="border:none;"
          title="PDF Preview">
        </iframe>
      </div>
    </section>

    <!-- Related -->
    <section>
      <div class="list-head">
        <div>
          <small class="muted">CONTINUE PRACTICING</small>
          <h2>Related <?= htmlspecialchars($paper['subject_name']) ?> Materials</h2>
        </div>

        <a href="../index.php">View archive &rarr;</a>
      </div>

      <div class="related-grid">
        <?php if ($relatedResult->num_rows > 0): ?>

          <?php while ($related = $relatedResult->fetch_assoc()): ?>

            <?php
            $relatedPaperUrl = '../' . ltrim($related['file_path'], '/');
            ?>

            <article class="card">
            
            <div class="meta muted">
                <span class="badge">
                  <?= htmlspecialchars($related['state_name']) ?>
                </span>

                <small>
                  <?= htmlspecialchars($related['year']) ?>
                </small>
      </div>
      <h3>
        <?= htmlspecialchars($related['material_title']) ?>
      </h3>

      <p class="muted">
        <?= htmlspecialchars($related['paper_type']) ?>
        - Paper
        <?= htmlspecialchars($related['paper_number']) ?>
      </p>

      <?php if (!empty($related['scheme_file_path'])): ?>
        <p class="muted">Skema Jawapan Included</p>
      <?php else: ?>
        <p class="muted">No Skema Jawapan</p>
      <?php endif; ?>

      <div class="actions" style="display:flex;gap:8px">
        <a
          class="btn"
          style="flex:1;text-align:center"
          href="preview-paper.php?id=<?= (int)$related['material_id'] ?>">
          Preview
        </a>

        <a
          class="btn btn-primary"
          href="<?= htmlspecialchars($relatedPaperUrl) ?>"
          download>
          &darr;
        </a>
      </div>
      </article>

    <?php endwhile; ?>
  <?php else: ?>
    <p class="muted">
      No related materials available
    </p>
  <?php endif; ?>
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

  <?php
  $relatedStmt->close();
  ?>
</body>

</html>