    </div> <!-- Close container -->

    <!-- Footer -->
    <div class="container">
      <div class="footer">
        <p>&copy; <?php echo date('Y'); ?> Portal Corp - Employee Management System</p>
        <p>Advanced Computer Networks Project | Secure Intranet Application</p>
        <p style="font-size: 12px; color: #aaa; margin-top: 10px;">
          <?php
          if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
            echo '🔒 Secure Connection (HTTPS)';
          } else {
            echo '🔓 HTTP Connection';
          }
          ?>
          | Server: <?php echo htmlspecialchars($_SERVER['SERVER_NAME']); ?>
        </p>
      </div>
    </div>

    <script src="/assets/js/script.js"></script>
    </body>

    </html>
