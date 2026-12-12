  <!-- Footer -->
  <footer class="site-footer">
    <div class="container">
      <div>
        <a class="logo" href="../index.php">SPMCentre</a>
        <p class="muted">&copy; <?= date('Y') ?> SPMCentre. All rights reserved.<br>The authoritative academic repository for national examination revision.</p>
      </div>
      <div>
        <h4>ARCHIVE STATISTICS</h4>
        <?php
        // Live numbers from the database (falls back safely if db() is unavailable or view is missing).
        $__f = null;
        try {
          if (function_exists('db')) {
            $__f = db()->query('SELECT total_papers, with_scheme FROM v_admin_stats')->fetch();
          } elseif (isset($conn) && $conn instanceof mysqli) {
            $__res = $conn->query('SELECT total_papers, with_scheme FROM v_admin_stats');
            $__f = $__res ? $__res->fetch_assoc() : null;
          }
        } catch (Throwable $__e) {
          $__f = null;
        }
        ?>
        <p><strong><?= number_format((int) ($__f['total_papers'] ?? 0)) ?></strong> Exam Papers<br><strong><?= number_format((int) ($__f['with_scheme'] ?? 0)) ?></strong> Marking Schemes</p>
      </div>
      <div>
        <h4>PLATFORM</h4>
        <ul>
          <li><a href="../index.php">Browse Papers</a></li>
          <li><a href="../pages/spm-timetable.php">SPM Timetable</a></li>
          <li><a href="../pages/about.php">About Us</a></li>
          <?php if (function_exists('is_admin') && is_admin()): ?>
            <li><a href="../pages/admin-repository.php">Admin Console</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </footer>

  </body>

  </html>