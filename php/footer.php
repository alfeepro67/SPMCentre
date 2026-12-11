  <!-- Footer -->
  <footer class="site-footer">
    <div class="container">
      <div>
        <a class="logo" href="index.php">SPMCentre</a>
        <p class="muted">&copy; <?= date('Y') ?> SPMCentre. All rights reserved.<br>The authoritative academic repository for national examination revision.</p>
      </div>
      <div>
        <h4>ARCHIVE STATISTICS</h4>
<?php
// Live numbers from the database (falls back to nothing if the view is missing).
try {
    $__f = db()->query('SELECT total_papers, with_scheme FROM v_admin_stats')->fetch();
} catch (Throwable $__e) {
    $__f = null;
}
?>
        <p><strong><?= number_format((int) ($__f['total_papers'] ?? 0)) ?></strong> Exam Papers<br><strong><?= number_format((int) ($__f['with_scheme'] ?? 0)) ?></strong> Marking Schemes</p>
      </div>
      <div>
        <h4>PLATFORM</h4>
        <ul>
          <li><a href="index.php">Browse Papers</a></li>
          <li><a href="spm-timetable.php">SPM Timetable</a></li>
          <li><a href="about.php">About Us</a></li>
<?php if (function_exists('is_admin') && is_admin()): ?>
          <li><a href="admin-repository.php">Admin Console</a></li>
<?php endif; ?>
        </ul>
      </div>
    </div>
  </footer>

</body>
</html>
