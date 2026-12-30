<?php
session_start();

require_once __DIR__ . '/../config/db.php';

// 1) Admin session verification
// Sama macam admin-upload.php: hanya admin yang login melalui admin-login.php dibenarkan
if (!isset($_SESSION["admin_id"])) {
    header("Location: admin-login.php");
    exit();
}

$adminId = (int) $_SESSION["admin_id"];
$adminName = $_SESSION["admin_name"] ?? "Admin";

function e($value)
{
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}

$error = "";
$success = "";

if (isset($_SESSION["edit_success"])) {
    $success = $_SESSION["edit_success"];
    unset($_SESSION["edit_success"]);
}

// 2) Retrieve material by ID (paper_id)
$paperId = (int) ($_GET["id"] ?? $_POST["paper_id"] ?? 0);

if ($paperId <= 0) {
    header("Location: admin-repository.php");
    exit();
}

// 3) Load subjects and states
$subjects = [];
$subjectResult = $conn->query("
SELECT subject_id, subject_name, subject_code
FROM subjects
ORDER BY subject_name ASC
");
while ($row = $subjectResult->fetch_assoc()) {
    $subjects[] = $row;
}

$states = [];
$stateResult = $conn->query("
SELECT state_id, state_name, state_code
FROM states
ORDER BY state_name ASC
");
while ($row = $stateResult->fetch_assoc()) {
    $states[] = $row;
}

// Fetch existing material information
$fetchStmt = $conn->prepare("
SELECT
  m.paper_id,
  m.document_code,
  m.paper_title,
  m.subject_id,
  m.state_id,
  m.paper_type,
  m.paper_number,
  m.year,
  m.description,
  m.duration_minutes,
  m.total_questions,
  m.total_marks,
  m.file_name,
  m.file_path,
  m.file_size_kb,
  m.scheme_file_name,
  m.scheme_file_path,
  m.status,
  s.subject_name,
  s.subject_code,
  st.state_name,
  st.state_code
FROM materials m
JOIN subjects s ON m.subject_id = s.subject_id
JOIN states st ON m.state_id = st.state_id
WHERE m.paper_id = ?
LIMIT 1
");
$fetchStmt->bind_param("i", $paperId);
$fetchStmt->execute();
$material = $fetchStmt->get_result()->fetch_assoc();
$fetchStmt->close();

if (!$material) {
    header("Location: admin-repository.php");
    exit();
}

// Default form values from existing record
$title = $material["paper_title"];
$subjectId = (int) $material["subject_id"];
$stateId = (int) $material["state_id"];
$year = (int) $material["year"];
$paperType = $material["paper_type"];
$paperNumber = (int) $material["paper_number"];

// Process form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 5, 6, 7, 8, 9) Edit material fields
    $title = trim($_POST["title"] ?? "");
    $subjectId = (int) ($_POST["subject"] ?? 0);
    $stateId = (int) ($_POST["state"] ?? 0);
    $year = (int) ($_POST["year"] ?? 0);
    $paperType = trim($_POST["paper_type"] ?? "");
    $paperNumber = (int) ($_POST["paper_number"] ?? $material["paper_number"]);

    $subjectMap = [];
    foreach ($subjects as $sub) {
        $subjectMap[(int)$sub["subject_id"]] = $sub;
    }

    $stateMap = [];
    foreach ($states as $st) {
        $stateMap[(int)$st["state_id"]] = $st;
    }

    // 10) Validate submitted information
    if ($title === "") {
        $error = "Please enter the paper title.";
    } elseif (!isset($subjectMap[$subjectId])) {
        $error = "Please select a valid subject.";
    } elseif (!isset($stateMap[$stateId])) {
        $error = "Please select a valid state or institution.";
    } elseif ($year < 2000 || $year > (int)date("Y") + 1) {
        $error = "Please select a valid year.";
    } elseif (!in_array($paperType, ["Trial Paper", "Past Year Paper"], true)) {
        $error = "Please select a valid paper type.";
    } elseif (!in_array($paperNumber, [1, 2, 3], true)) {
        $error = "Please select a valid paper number (Kertas 1, 2, or 3).";
    } else {
        $newQuestionFile = null;
        $newSchemeFile = null;
        $uploadedQuestionPath = "";
        $uploadedSchemePath = "";

        try {
            $hasNewQuestion = isset($_FILES["qpdf"]) && $_FILES["qpdf"]["error"] !== UPLOAD_ERR_NO_FILE;
            $hasNewScheme = isset($_FILES["spdf"]) && $_FILES["spdf"]["error"] !== UPLOAD_ERR_NO_FILE;

            $uploadBaseDir = __DIR__ . "/../";
            if (($hasNewQuestion || $hasNewScheme) && (!is_dir($uploadBaseDir . "uploads") || !is_writeable($uploadBaseDir . "uploads"))) {
                throw new RuntimeException("The uploads folder is missing or not writable.");
            }

            $preparePdf = function ($file, $subDir, $prefix) use ($uploadBaseDir) {
                if ($file["error"] !== UPLOAD_ERR_OK) {
                    throw new RuntimeException("There was a problem uploading a PDF.");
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

                $targetRelDir = "uploads/" . $subDir . "/";
                $targetAbsDir = $uploadBaseDir . $targetRelDir;
                if (!is_dir($targetAbsDir)) {
                    mkdir($targetAbsDir, 0775, true);
                }

                $storedName = $prefix . "_" . bin2hex(random_bytes(16)) . ".pdf";

                return [
                    "original_name" => basename($file["name"]),
                    "stored_name" => $storedName,
                    "rel_path" => $targetRelDir . $storedName,
                    "abs_path" => $targetAbsDir . $storedName,
                    "tmp_name" => $file["tmp_name"],
                    "size_kb" => max(1, (int) round($file["size"] / 1024))
                ];
            };

            // 16) Replace question PDF if uploaded
            if ($hasNewQuestion) {
                $newQuestionFile = $preparePdf($_FILES["qpdf"], "papers", "question");
            }

            // 18) Replace marking scheme PDF if uploaded
            if ($hasNewScheme) {
                $newSchemeFile = $preparePdf($_FILES["spdf"], "schemes", "scheme");
            }

            if ($newQuestionFile !== null) {
                if (!move_uploaded_file($newQuestionFile["tmp_name"], $newQuestionFile["abs_path"])) {
                    throw new RuntimeException("Could not save the new question paper PDF.");
                }
                $uploadedQuestionPath = $newQuestionFile["abs_path"];
            }

            if ($newSchemeFile !== null) {
                if (!move_uploaded_file($newSchemeFile["tmp_name"], $newSchemeFile["abs_path"])) {
                    throw new RuntimeException("Could not save the new marking scheme PDF.");
                }
                $uploadedSchemePath = $newSchemeFile["abs_path"];
            }

            $finalFileName = ($newQuestionFile !== null) ? $newQuestionFile["original_name"] : $material["file_name"];
            $finalFilePath = ($newQuestionFile !== null) ? $newQuestionFile["rel_path"] : $material["file_path"];
            $finalFileSizeKb = ($newQuestionFile !== null) ? $newQuestionFile["size_kb"] : $material["file_size_kb"];

            $finalSchemeName = ($newSchemeFile !== null) ? $newSchemeFile["original_name"] : $material["scheme_file_name"];
            $finalSchemePath = ($newSchemeFile !== null) ? $newSchemeFile["rel_path"] : $material["scheme_file_path"];

            $newDocCode = sprintf(
                "SPM-%04d-%s-%s-%02d",
                $year,
                $stateMap[$stateId]["state_code"],
                $subjectMap[$subjectId]["subject_code"],
                $paperNumber
            );

            // 11) Update database
            $updateStmt = $conn->prepare("
UPDATE materials
SET
  document_code = ?,
  paper_title = ?,
  subject_id = ?,
  state_id = ?,
  paper_type = ?,
  paper_number = ?,
  year = ?,
  file_name = ?,
  file_path = ?,
  file_size_kb = ?,
  scheme_file_name = ?,
  scheme_file_path = ?
WHERE paper_id = ?
");

            $updateStmt->bind_param(
                "ssiisiississi",
                $newDocCode,
                $title,
                $subjectId,
                $stateId,
                $paperType,
                $paperNumber,
                $year,
                $finalFileName,
                $finalFilePath,
                $finalFileSizeKb,
                $finalSchemeName,
                $finalSchemePath,
                $paperId
            );

            $updateStmt->execute();
            $updateStmt->close();

            // Log edit activity in audit_logs if admin user exists
            $logDesc = "Edited material #{$paperId}: {$title} ({$newDocCode})";
            $logStmt = $conn->prepare("
INSERT INTO audit_logs (user_id, paper_id, activity_type, activity_description)
SELECT user_id, ?, 'Edit', ?
FROM users
WHERE user_id = ?
LIMIT 1
");
            $logStmt->bind_param("isi", $paperId, $logDesc, $adminId);
            $logStmt->execute();
            $logStmt->close();

            // Remove old files only after DB update succeeds
            if ($newQuestionFile !== null && !empty($material["file_path"])) {
                $oldQuestionAbs = $uploadBaseDir . ltrim($material["file_path"], "/");
                if (file_exists($oldQuestionAbs)) {
                    @unlink($oldQuestionAbs);
                }
            }

            if ($newSchemeFile !== null && !empty($material["scheme_file_path"])) {
                $oldSchemeAbs = $uploadBaseDir . ltrim($material["scheme_file_path"], "/");
                if (file_exists($oldSchemeAbs)) {
                    @unlink($oldSchemeAbs);
                }
            }

            // 12) Success alert
            $_SESSION["edit_success"] = "Material updated successfully!";
            header("Location: admin-edit-material.php?id=" . $paperId);
            exit();
        } catch (mysqli_sql_exception $e) {
            if ($uploadedQuestionPath !== "" && file_exists($uploadedQuestionPath)) {
                @unlink($uploadedQuestionPath);
            }
            if ($uploadedSchemePath !== "" && file_exists($uploadedSchemePath)) {
                @unlink($uploadedSchemePath);
            }
            error_log($e->getMessage());
            $error = ($e->getCode() === 1062)
                ? "A paper with that document code already exists."
                : "Database error. The material could not be updated.";
        } catch (RuntimeException $e) {
            if ($uploadedQuestionPath !== "" && file_exists($uploadedQuestionPath)) {
                @unlink($uploadedQuestionPath);
            }
            if ($uploadedSchemePath !== "" && file_exists($uploadedSchemePath)) {
                @unlink($uploadedSchemePath);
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
    <title>Edit Material #<?= (int)$paperId ?> | SPMCentre</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <!-- Header -->
    <header class="site-header">
        <div class="container">
            <a class="logo" href="admin-repository.php">SPMCentre <span class="badge-admin">ADMIN</span></a>
            <nav class="main-nav">
                <a href="admin-repository.php">Paper Repository</a>
                <a href="admin-upload.php">Upload Paper</a>
                <a href="../index.php">View Public Site</a>
                <a class="btn btn-primary" href="admin-upload.php">+ Upload New Paper</a>
            </nav>
        </div>
    </header>

    <main class="container">

        <nav class="breadcrumb">
            <a href="admin-repository.php">Admin Repository</a> &rsaquo;
            <strong>Edit Material #<?= (int)$paperId ?></strong>
        </nav>

        <section class="admin-title" style="padding-top:0">
            <div>
                <h1 style="font-size:36px">Edit Exam Paper &amp; Marking Scheme</h1>
                <p class="muted">Update metadata or replace PDF files for Paper ID #<?= (int)$paperId ?> (<?= e($material["document_code"]) ?>).</p>
            </div>
            <span class="badge"><?= e($material["document_code"]) ?></span>
        </section>

        <!-- 4) Display existing material information -->
        <section class="card" style="margin-bottom:24px">
            <strong>EXISTING MATERIAL INFORMATION</strong>
            <div class="grid-3" style="margin-top:12px">
                <div>
                    <small class="muted">Paper Title</small>
                    <div><strong><?= e($material["paper_title"]) ?></strong></div>
                </div>
                <div>
                    <small class="muted">Subject &amp; State / Institution</small>
                    <div><?= e($material["subject_name"]) ?> &bull; <?= e($material["state_name"]) ?></div>
                </div>
                <div>
                    <small class="muted">Year, Type &amp; Paper No.</small>
                    <div><?= e($material["year"]) ?> &bull; <?= e($material["paper_type"]) ?> (Kertas <?= (int)$material["paper_number"] ?>)</div>
                </div>
            </div>
        </section>

        <form class="upload-layout" action="admin-edit-material.php?id=<?= (int)$paperId ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="paper_id" value="<?= (int)$paperId ?>">

            <div>

                <!-- 13) Error message & 12) Success message -->
                <?php if ($error !== ""): ?>
                    <p class="error-message">
                        <?= e($error) ?>
                    </p>
                <?php endif; ?>

                <?php if ($success !== ""): ?>
                    <p class="success-message">
                        <?= e($success) ?>
                    </p>
                <?php endif; ?>

                <!-- Step 1: Metadata -->
                <section class="card">
                    <div class="step-head">
                        <span class="step-no">1</span>
                        <div>
                            <h2 style="margin:0">Paper Classification &amp; Metadata</h2>
                            <small class="muted">Edit paper title, subject, state/institution, year, paper type, or kertas number.</small>
                        </div>
                    </div>

                    <!-- 5) Edit material title -->
                    <label for="title">Paper Title *</label>
                    <input type="text" id="title" name="title" value="<?= e($title) ?>" placeholder="2025 SBP Physics — Kertas 1" required>

                    <div class="grid-2">
                        <!-- 6) Edit subject -->
                        <div>
                            <label for="subject">Subject *</label>
                            <select id="subject" name="subject" required>
                                <option value="">Select subject</option>
                                <?php foreach ($subjects as $subject): ?>
                                    <option value="<?= (int)$subject["subject_id"] ?>" <?= ($subjectId === (int)$subject["subject_id"]) ? "selected" : "" ?>>
                                        <?= e($subject["subject_name"]) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- 7) Edit state -->
                        <div>
                            <label for="state">State / Institution *</label>
                            <select id="state" name="state" required>
                                <option value="">Select state or institution</option>
                                <?php foreach ($states as $state): ?>
                                    <option value="<?= (int)$state["state_id"] ?>" <?= ($stateId === (int)$state["state_id"]) ? "selected" : "" ?>>
                                        <?= e($state["state_name"]) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- 8) Edit year -->
                        <div>
                            <label for="year">SPM Year *</label>
                            <select id="year" name="year" required>
                                <option value="">Select year</option>
                                <?php for ($y = (int)date("Y"); $y >= 2000; $y--): ?>
                                    <option value="<?= $y ?>" <?= ($year === $y) ? "selected" : "" ?>><?= $y ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <!-- 9) Edit paper type -->
                        <div>
                            <label>Paper Type *</label>
                            <div class="seg">
                                <span class="<?= ($paperType === "Trial Paper") ? "active" : "" ?>" data-value="Trial Paper">Trial Paper</span>
                                <span class="<?= ($paperType === "Past Year Paper") ? "active" : "" ?>" data-value="Past Year Paper">Past Year Paper</span>
                            </div>
                            <input type="hidden" name="paper_type" id="paper_type" value="<?= e($paperType) ?>">
                        </div>

                        <div>
                            <label for="paper_number">Paper Number (Kertas) *</label>
                            <select id="paper_number" name="paper_number" required>
                                <?php for ($p = 1; $p <= 3; $p++): ?>
                                    <option value="<?= $p ?>" <?= ($paperNumber === $p) ? "selected" : "" ?>>Kertas <?= $p ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>
                </section>

                <!-- Step 2: PDF Files -->
                <section class="card" style="margin-top:24px">
                    <div class="step-head">
                        <span class="step-no">2</span>
                        <div>
                            <h2 style="margin:0">Current PDFs &amp; File Replacement</h2>
                            <small class="muted">Leave file inputs empty to retain existing PDFs.</small>
                        </div>
                    </div>

                    <!-- 14) Display current PDF information -->
                    <div class="card" style="background:var(--canvas);margin-bottom:16px">
                        <strong>CURRENT QUESTION PAPER PDF</strong>
                        <p style="margin:8px 0 0">
                            File Name: <strong><?= e($material["file_name"] ?: basename((string)$material["file_path"])) ?></strong>
                            <?php if (!empty($material["file_size_kb"])): ?>
                                &bull; <?= (int)$material["file_size_kb"] ?> KB
                            <?php endif; ?>
                            <?php if (!empty($material["file_path"])): ?>
                                &bull; <a href="../<?= e($material["file_path"]) ?>" target="_blank" rel="noopener">View Current PDF</a>
                            <?php endif; ?>
                        </p>
                    </div>

                    <!-- 16) Replace question PDF -->
                    <label for="qpdf">Replace Question Paper PDF <small class="muted">(Optional)</small></label>
                    <div class="dropzone">
                        <p><strong>Select a new Question Paper PDF to replace existing file</strong></p>
                        <input type="file" id="qpdf" name="qpdf" accept="application/pdf">
                        <p class="muted">PDF only, max 25MB</p>
                    </div>

                    <!-- 15) Display current scheme information -->
                    <div class="card" style="background:var(--canvas);margin:20px 0 16px">
                        <strong>CURRENT MARKING SCHEME (SKEMA JAWAPAN)</strong>
                        <?php if (!empty($material["scheme_file_path"])): ?>
                            <p style="margin:8px 0 0">
                                <span class="badge">Skema Attached</span>
                                File Name: <strong><?= e($material["scheme_file_name"] ?: basename((string)$material["scheme_file_path"])) ?></strong>
                                &bull; <a href="../<?= e($material["scheme_file_path"]) ?>" target="_blank" rel="noopener">View Current Scheme</a>
                            </p>
                        <?php else: ?>
                            <p style="margin:8px 0 0">
                                <span class="badge badge-danger">Missing Skema</span>
                                No marking scheme currently attached.
                            </p>
                        <?php endif; ?>
                    </div>

                    <!-- 18) Replace marking scheme PDF -->
                    <label for="spdf">Replace / Upload Marking Scheme PDF <small class="muted">(Optional)</small></label>
                    <div class="dropzone">
                        <p><strong>Select a Marking Scheme PDF to attach or replace existing scheme</strong></p>
                        <input type="file" id="spdf" name="spdf" accept="application/pdf">
                        <p class="muted">PDF only, max 25MB</p>
                    </div>
                </section>

                <!-- Actions -->
                <div class="card sticky-actions">
                    <small class="muted">Save changes to update the material record in the database.</small>
                    <span>
                        <a class="btn" href="admin-repository.php">Cancel</a>
                        <button class="btn btn-primary" type="submit">Save Changes</button>
                    </span>
                </div>

            </div>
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
            option.addEventListener("click", function() {
                paperOptions.forEach(item => item.classList.remove("active"));
                this.classList.add("active");
                paperTypeInput.value = this.dataset.value;
            });
        });

        <?php if ($success !== ""): ?>
            alert(<?= json_encode($success) ?>);
        <?php endif; ?>
    </script>

</body>

</html>