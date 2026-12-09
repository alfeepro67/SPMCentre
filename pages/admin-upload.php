<?php
session_start();

require_once __DIR__ . '/../config/db.php';

//Check whether an admin is logged in
if (!isset($_SESSION["admin_id"])) {
  header("Location: admin-login.php");
  exit();
}

//Get admin information
$adminName = $_SESSION["admin_name"] ?? "Admin";
$adminId = (int) $_SESSION["admin_id"];

//Message variables
$error = "";
$success = "";

// Load subjects from database
$subjects = [];
$subjectResult = $conn->query("
SELECT subject_id, subject_name
FROM subject
ORDER BY subject_name ASC
");

while ($row = $subjectResult->fetch_assoc()) {
  $subjects[] = $row;
}

// Load states from database
$states = [];
$stateResult = $conn->query("
SELECT state_id, state_name
FROM state
ORDER BY state_name ASC
");

while ($row = $stateResult->fetch_assoc()) {
  $states[] = $row;
}

//Process upload from
if ($_SERVER["REQUEST_METHOD"] === "POST") {

  $title = trim($_POST["title"] ?? "");
  $subjectId = (int) ($_POST["subject"] ?? 0);
  $stateInput = $_POST["state"] ?? "";
  $stateId = ($stateInput === "") ? null : (int) $stateInput;
  $year = (int) ($_POST["year"] ?? "");
  $paperType = $_POST["paper_type"] ?? "";
  $paperNumber = trim($_POST["paper_number"] ?? "");
  $description = trim($_POST["description"] ?? "");


  //Validate from fields
  if ($title === "") {
    $error = "Please enter the paper title.";
  } elseif (!in_array($subjectId, array_map('intval', array_column($subjects, 'subject_id')), true)) {
    $error = "Please select a valid subject.";
  } elseif ($stateId !== null && !in_array($stateId, array_map('intval', array_column($states, 'state_id')), true)) {
    $error = "Please select a valid state.";
  } elseif ($year < 2000 || $year > 2100) {
    $error = "Please select a valid year.";
  } elseif (!in_array($paperType, ["Kertas 1", "Kertas 2"], true)) {
  $error = "Please select a valid paper type.";
  } elseif (!isset($_FILES["qpdf"]) || $_FILES["qpdf"]["error"] !== UPLOAD_ERR_OK) {
    $error = "Please select a question paper PDF.";
  } else {
    $uploadedQuestionPath = "";
    $uploadedSchemePath = "";

    try {
      $uploadDirectory = __DIR__ . '/../uploads/materials/';

      if (!is_dir($uploadDirectory) || !is_writeable($uploadDirectory)) {
        throw new RuntimeException(
          "The uploads/materials folder is missing or not writeable"
        );
      }

      //Validate and prepare a PDF upload
      $preparePdf = function ($file, $prefix) {

        if ($file["error"] !== UPLOAD_ERR_OK) {
          throw new RuntimeException("There was a problem uploading a PDF");
        }


        if ($file["size"] > 25 * 1024 * 1024) {
          throw new RuntimeException("Each PDF must not exceed 25 MB.");
        }

        $extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file["tmp_name"]);
        finfo_close($finfo);

        if ($extension !== "pdf" || $mimeType !== "application/pdf") {
          throw new RuntimeException("Only valid PDF files are allowed.");
        }

        $newFileName = $prefix . "_" . bin2hex(random_bytes(16)) . ".pdf";

        return [
          "name" => $newFileName,
          "path" => "uploads/materials/" . $newFileName,
          "temporary" => $file["tmp_name"]
        ];
      };

      //Prepare question paper
      $questionFile = $preparePdf($_FILES["qpdf"], "question");

      //Prepare optional marking scheme
      $schemeFile = null;

      if (isset($_FILES["spdf"]) && $_FILES["spdf"]["error"] !== UPLOAD_ERR_NO_FILE) {
        $schemeFile = $preparePdf($_FILES["spdf"], "scheme");
      }

      // Move uplaoded files into uploads / materials
      if (!move_uploaded_file($questionFile["temporary"], $uploadDirectory . $questionFile["name"])) {
        throw new RuntimeException("Could not save the question paper PDF.");
      }

      $uploadedQuestionPath = $uploadDirectory . $questionFile["name"];

      // Move marking scheme if provided
      if ($schemeFile !== null) {
        if (!move_uploaded_file($schemeFile["temporary"], $uploadDirectory . $schemeFile["name"])) {
          throw new RuntimeException("Could not save the marking scheme PDF.");
        }
        $uploadedSchemePath = $uploadDirectory . $schemeFile["name"];
      }



      //Prepare database values
      $paperNumber = ($paperNumber === "") ? null : $paperNumber;
      $description = ($description === "") ? null : $description;

      $hasScheme = ($schemeFile === null) ? 0 : 1;
      $schemeFileName = $schemeFile["name"] ?? null;
      $schemeFilePath = $schemeFile["path"] ?? null;

      $status = "Published";

      // Insert material into database
      $stmt = $conn->prepare("
INSERT INTO material (
material_title,
subject_id,
state_id,
paper_type,
paper_number,
year,
description,
file_name,
file_path,
uploaded_by,
status,
has_scheme,
scheme_file_name,
scheme_file_path
)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

      $stmt->bind_param(
        "siississsisiss",
        $title,
        $subjectId,
        $stateId,
        $paperType,
        $paperNumber,
        $year,
        $description,
        $questionFile["name"],
        $questionFile["path"],
        $adminId,
        $status,
        $hasScheme,
        $schemeFileName,
        $schemeFilePath
      );

      $stmt->execute();
      $stmt->close();

      $success = "Material uploaded and published successfully!";
    } catch (mysqli_sql_exception $e) {
      if ($uploadedQuestionPath !== "" && file_exists($uploadedQuestionPath)) {
        unlink($uploadedQuestionPath);
      }

      if ($uploadedSchemePath !== "" && file_exists($uploadedSchemePath)) {
        unlink($uploadedSchemePath);
      }

      error_log($e->getMessage());
      $error = "Database error, The material could not be published";
    } catch (RuntimeException $e) {
      //Remove files if upload or database operation fails
      if ($uploadedQuestionPath !== "" && file_exists($uploadedQuestionPath)) {
        unlink($uploadedQuestionPath);
      }

      if ($uploadedSchemePath !== "" && file_exists($uploadedSchemePath)) {
        unlink($uploadedSchemePath);
      }

      $error = $e->getMessage();
    }
  }
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Upload Paper | SPMCentre</title>
  <link rel="stylesheet" href="../css/style.css">
</head>

<body>

  <!-- Header -->
  <header class="site-header">
    <div class="container">
      <a class="logo" href="admin-repository.php">SPMCentre <span class="badge-admin">ADMIN</span></a>
      <nav class="main-nav">
        <a href="admin-repository.php">Paper Repository</a>
        <a href="admin-upload.php" class="active">Upload Paper</a>
        <a href="../index.php">View Public Site</a>
        <a class="btn btn-primary" href="admin-upload.php">+ Upload New Paper</a>
      </nav>
    </div>
  </header>

  <main class="container">

    <nav class="breadcrumb"><a href="admin-repository.php">Admin Repository</a> &rsaquo; <strong>Upload New Exam Paper</strong></nav>
    <section class="admin-title" style="padding-top:0">
      <div>
        <h1 style="font-size:36px">Upload Exam Paper &amp; Marking Scheme</h1>
        <p class="muted">Add verified SPM past year or state trial PDFs with structured taxonomy metadata.</p>
      </div>
      <span class="badge">READY FOR CURATION</span>
    </section>

    <form class="upload-layout" action="admin-upload.php" method="POST" enctype="multipart/form-data">

      <div>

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
        <!-- Step 1 -->
        <section class="card">
          <div class="step-head"><span class="step-no">1</span>
            <div>
              <h2 style="margin:0">Paper Classification &amp; Metadata</h2><small class="muted">Standardized curriculum cataloging according to Lembaga Peperiksaan Malaysia.</small>
            </div>
          </div>

          <label for="title">Paper Title *</label>
          <input type="text" id="title" name="title" placeholder="2025 SBP Physics — Kertas 1" required>

          <div class="grid-2">
            <div><label for="subject">Subject *</label>
              <select id="subject" name="subject" required>
                <option value="">Select subject</option>

                <?php foreach ($subjects as $subject): ?>
                  <option value="<?= (int)$subject['subject_id'] ?>">
                    <?= htmlspecialchars($subject['subject_name']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div><label for="state">State / Institution *</label>
              <select id="state" name="state">
                <option value="">National / Not state-specific</option>

                <?php foreach ($states as $state): ?>
                  <option value="<?= (int) $state['state_id'] ?>">
                    <?= htmlspecialchars($state['state_name']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div><label for="year">SPM Year *</label>
              <select id="year" name="year" required>
                <option value="">Select year</option>

                <?php for ($y = (int)date("Y"); $y >= 2000; $y--): ?>
                  <option value="<?= $y ?>"><?= $y ?>
                  </option>
                <?php endfor; ?>


              </select>
            </div>
          </div>

          <div>
<label>Paper Type *</label>

<div class="seg">
  <span class="active" data-value="Kertas 1">Kertas 1 (Objektif)</span>
  <span data-value="Kertas 2">Kertas 2 (Struktur &amp; Esei)</span>
</div>

<input type="hidden" name="paper_type" id="paper_type" value="Kertas 1">

            <label for="paper_number">Paper Number</label>
            <input
              type="text"
              id="paper_number"
              name="paper_number"
              placeholder="Example: Paper 1, Paper 2, Paper 3">

            <label for="description">Description</label>
            <textarea
              id="description"
              name="description"
              rows="4"
              placeholder="Enter a short description of this material">
</textarea>
          </div>

          <div class="card" style="background:var(--canvas);margin-top:16px">
            <strong>EXAMINATION PARAMETERS</strong>
            <div class="grid-3">
              <div><label for="dur">Exam Duration</label><input type="text" id="dur" value="1h 15m"></div>
              <div><label for="qn">Total Questions</label><input type="text" id="qn" value="40 Items (MCQ)"></div>
              <div><label for="marks">Total Marks</label><input type="text" id="marks" value="40 Marks"></div>
            </div>
          </div>
        </section>

        <!-- Step 2 -->
        <section class="card" style="margin-top:24px">
          <div class="step-head"><span class="step-no">2</span>
            <div>
              <h2 style="margin:0">PDF Document Uploads</h2><small class="muted">Pair uncompromised question papers with their verified skema markah.</small>
            </div>
          </div>

          <label for="qpdf">Question Paper PDF * <small class="muted">(Required File)</small></label>
          <div class="dropzone">
            <p><strong>Drag and drop Question Paper PDF here, or Browse Files</strong></p>
            <input type="file" id="qpdf" name="qpdf" accept="application/pdf" required>
            <p class="muted">PDF only, max 25MB &bull; High-resolution clean scan with readable math/diagrams</p>
          </div>

          <label for="spdf">Marking Scheme / Skema Jawapan PDF <small class="muted">(Optional)</small></label>
          <div class="dropzone">
            <p><strong>Drag and drop Skema Jawapan PDF here, or Browse Files</strong></p>
            <input type="file" id="spdf" name="spdf" accept="application/pdf">
            <p class="muted">Pair official marking scheme for instant student download</p>
          </div>
        </section>

        <!-- Actions -->
        <div class="card sticky-actions">
          <small class="muted">Review your information before publishing.</small>
          <span>
            <a class="btn" href="admin-repository.php">Cancel</a>
            <button class="btn btn-primary" type="submit">Publish to Archive</button>
          </span>
        </div>
      </div>

      <!-- Sidebar -->


    </form>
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

  <script>
  const paperOptions = document.querySelectorAll(".seg span");
  const paperTypeInput = document.getElementById("paper_type");

  paperOptions.forEach(option => {
    option.addEventListener("click", function () {

      paperOptions.forEach(item => {
        item.classList.remove("active");
      });

      this.classList.add("active");

      paperTypeInput.value = this.dataset.value;
    });
  });
</script>

</body>

</html>