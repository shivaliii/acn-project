<?php

/**
 * Login Page
 * Module 4: Authentication with RBAC
 * Module 5: Prepared Statements
 */

require_once __DIR__ . '/includes/auth_session.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
  header("Location: /dashboard.php");
  exit();
}

$error = '';
$success = '';

// Check for logout message
if (isset($_GET['logout'])) {
  $success = 'You have been successfully logged out.';
}

// Check for session timeout
if (isset($_GET['timeout'])) {
  $error = 'Your session has expired. Please login again.';
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = sanitizeInput($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';

  if (empty($username) || empty($password)) {
    $error = 'Please enter both username and password.';
  } else {
    // Authenticate user (Module 4 & 5)
    $user = authenticateUser($username, $password);

    if ($user) {
      // Create session
      createUserSession($user);

      // Redirect to dashboard or requested page
      $redirect = $_GET['redirect'] ?? '/dashboard.php';
      header("Location: " . $redirect);
      exit();
    } else {
      $error = 'Invalid username or password.';
    }
  }
}

$page_title = 'Login';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Portal Corp</title>
  <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body>
  <div class="login-container">
    <div class="login-box fade-in">
      <div class="login-header">
        <div style="font-size: 60px; margin-bottom: 20px;">🏢</div>
        <h1>Portal Corp</h1>
        <p>Employee Management System</p>
      </div>

      <?php if ($error): ?>
        <div class="alert alert-error">
          <span>❌</span> <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <?php if ($success): ?>
        <div class="alert alert-success">
          <span>✓</span> <?php echo htmlspecialchars($success); ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="login.php<?php echo isset($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : ''; ?>" onsubmit="return validateForm('loginForm')" id="loginForm">
        <div class="form-group">
          <label for="username">Username</label>
          <input
            type="text"
            id="username"
            name="username"
            class="form-control"
            placeholder="Enter username"
            value="<?php echo htmlspecialchars($username ?? ''); ?>"
            required
            autocomplete="username">
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <input
            type="password"
            id="password"
            name="password"
            class="form-control"
            placeholder="Enter password"
            required
            autocomplete="current-password">
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 15px;">
          🔐 Login
        </button>
      </form>

      <div style="margin-top: 30px; padding-top: 20px; border-top: 2px solid #f0f0f0; text-align: center;">
        <p style="font-size: 13px; color: #888; margin-bottom: 10px;">
          <strong>Test Accounts:</strong>
        </p>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; font-size: 12px;">
          <div style="background: #f8f9fa; padding: 10px; border-radius: 5px;">
            <strong style="color: #e74c3c;">Admin</strong><br>
            <code>admin / admin123</code>
          </div>
          <div style="background: #f8f9fa; padding: 10px; border-radius: 5px;">
            <strong style="color: #3498db;">Staff</strong><br>
            <code>staff / staff123</code>
          </div>
        </div>
      </div>

      <div style="margin-top: 20px; text-align: center;">
        <a href="/index.php" style="color: #667eea; text-decoration: none; font-size: 14px;">
          ← Back to Home
        </a>
      </div>

      <div style="margin-top: 30px; padding: 15px; background: #e3f2fd; border-radius: 8px; font-size: 12px;">
        <strong>🔒 Security Features Active:</strong>
        <ul style="margin: 10px 0 0 20px; color: #555;">
          <li>Session hijacking prevention</li>
          <li>SQL injection protection (prepared statements)</li>
          <li>Role-based access control</li>
          <li>Activity logging and audit trail</li>
        </ul>
      </div>
    </div>
  </div>

  <script src="/assets/js/script.js"></script>
</body>

</html>
