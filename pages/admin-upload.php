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
        <a href="index.php">View Public Site</a>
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

    <form class="upload-layout" action="admin-upload.php" method="post" enctype="multipart/form-data">

      <div>
        <!-- Step 1 -->
        <section class="card">
          <div class="step-head"><span class="step-no">1</span><div><h2 style="margin:0">Paper Classification &amp; Metadata</h2><small class="muted">Standardized curriculum cataloging according to Lembaga Peperiksaan Malaysia.</small></div></div>

          <label for="title">Paper Title *</label>
          <input type="text" id="title" name="title" value="2025 SBP Physics — Kertas 1" required>

          <div class="grid-2">
            <div><label for="docid">Document ID (System Auto)</label><input type="text" id="docid" value="SPM-2025-SBP-PHY-01" readonly></div>
            <div><label for="subject">Subject *</label>
              <select id="subject" name="subject"><option>Physics (Fizik)</option><option>Chemistry (Kimia)</option><option>Biology</option><option>Mathematics</option></select></div>
            <div><label for="state">State / Institution *</label>
              <select id="state" name="state"><option>Sekolah Berasrama Penuh (SBP)</option><option>MRSM</option><option>Johor</option><option>Selangor</option></select></div>
            <div><label for="year">SPM Year *</label>
              <select id="year" name="year"><option>2025 (Trial / Percubaan)</option><option>2024</option><option>2023</option></select></div>
          </div>

          <label>Paper Type *</label>
          <div class="seg">
            <span class="active">Kertas 1 (Objektif)</span>
            <span>Kertas 2 (Struktur &amp; Esei)</span>
            <span>Kertas 3 (Amali)</span>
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
          <div class="step-head"><span class="step-no">2</span><div><h2 style="margin:0">PDF Document Uploads</h2><small class="muted">Pair uncompromised question papers with their verified skema markah.</small></div></div>

          <label for="qpdf">Question Paper PDF * <small class="muted">(Required File)</small></label>
          <div class="dropzone">
            <p><strong>Drag and drop Question Paper PDF here, or Browse Files</strong></p>
            <input type="file" id="qpdf" name="qpdf" accept="application/pdf">
            <p class="muted">PDF only, max 25MB &bull; High-resolution clean scan with readable math/diagrams</p>
          </div>
          <div class="file-row"><span><strong>2025_SBP_Physics_P1.pdf</strong><br><small class="muted">2.4 MB &bull; Uploaded &bull; 40 Pages Verified</small></span><span><span class="badge">ATTACHED</span> &times;</span></div>

          <label for="spdf">Marking Scheme / Skema Jawapan PDF <small class="muted">(Optional)</small></label>
          <div class="dropzone">
            <p><strong>Drag and drop Skema Jawapan PDF here, or Browse Files</strong></p>
            <input type="file" id="spdf" name="spdf" accept="application/pdf">
            <p class="muted">Pair official marking scheme for instant student download</p>
          </div>
        </section>

        <!-- Actions -->
        <div class="card sticky-actions">
          <small class="muted">Draft autosaved just now</small>
          <span>
            <a class="btn" href="admin-repository.html">Cancel</a>
            <button class="btn btn-primary" type="submit">Publish to Archive</button>
          </span>
        </div>
      </div>

      <!-- Sidebar -->
      <aside>
        <section class="card">
          <strong>LIVE STUDENT CARD PREVIEW</strong> <span class="badge">Public Portal</span>
          <p class="muted" style="font-size:13px">Exact rendering of the repository card as seen by candidates browsing SPMCentre.</p>
          <article class="card paper-card">
            <div class="meta"><span class="source">SEKOLAH BERASRAMA PENUH</span><span>2.4 MB &middot; PDF</span></div>
            <h3>2025 SBP Physics — Kertas 1</h3>
            <span class="badge">Skema Jawapan</span> <span class="badge">40 Questions</span> <span class="badge">1h 15m</span>
            <div class="actions"><span class="btn">Preview</span><span class="btn">Download</span></div>
          </article>
        </section>

        <section class="card" style="margin-top:24px;background:var(--sage)">
          <h2>Admin Verification Checklist</h2>
          <ul class="checklist">
            <li><input type="checkbox" checked> <strong>Verify KSSM syllabus alignment</strong><br><small class="muted">Confirmed against Form 4 &amp; 5 DSKP physics scope.</small></li>
            <li><input type="checkbox" checked> <strong>Confirm all pages are legible &amp; upright</strong><br><small class="muted">300 DPI OCR pre-scanned, 0 blank pages detected.</small></li>
            <li><input type="checkbox"> <strong>Pair matching Skema Jawapan PDF</strong><br><small class="muted">Optional; can be uploaded separately post-publication.</small></li>
            <li><strong>Instant Publishing:</strong> Approved papers are immediately indexed in the edge search cache without cold build delays.</li>
          </ul>
        </section>
      </aside>

    </form>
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
          <li><a href="admin-repository.php">Admin Console</a></li>
        </ul>
      </div>
    </div>
  </footer>

</body>
</html>
