<?php

/**
 * Common Header File
 * Included in all pages for consistent navigation and styling
 */

// Ensure auth_session is loaded
if (!isset($_SESSION)) {
  require_once __DIR__ . '/auth_session.php';
}

$current_page = basename($_SERVER['PHP_SELF']);
$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $page_title ?? 'Portal Corp'; ?> - Employee Management System</title>
  <link rel="stylesheet" href="/assets/css/style.css">
  <style>
    /* Inline additional styles if needed */
  </style>
</head>

<body>
  <!-- Header -->
  <div class="header">
    <div class="header-content">
      <div class="logo">
        <div class="logo-icon">🏢</div>
        <div class="logo-text">
          <h1>Portal Corp</h1>
          <p>Employee Management System</p>
        </div>
      </div>

      <?php if ($user): ?>
        <div class="user-info">
          <div class="user-details">
            <div class="user-name"><?php echo htmlspecialchars($user['full_name']); ?></div>
            <div class="user-role">
              <span class="role-badge role-<?php echo $user['role']; ?>">
                <?php echo strtoupper($user['role']); ?>
              </span>
            </div>
          </div>
          <a href="/logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <?php if ($user): ?>
    <!-- Navigation -->
    <div class="container">
      <nav class="nav">
        <ul>
          <li><a href="/dashboard.php" class="<?php echo $current_page === 'dashboard.php' ? 'active' : ''; ?>">
              📊 Dashboard
            </a></li>

          <li><a href="/employees.php" class="<?php echo $current_page === 'employees.php' ? 'active' : ''; ?>">
              👥 Employees
            </a></li>

          <li><a href="/departments.php" class="<?php echo $current_page === 'departments.php' ? 'active' : ''; ?>">
              🏢 Departments
            </a></li>

          <?php if (isAdmin()): ?>
            <li><a href="/admin/manage_employees.php" class="<?php echo strpos($current_page, 'manage_') !== false ? 'active' : ''; ?>">
                ⚙️ Manage Employees
              </a></li>

            <li><a href="/admin/manage_departments.php" class="<?php echo $current_page === 'manage_departments.php' ? 'active' : ''; ?>">
                🔧 Manage Departments
              </a></li>
          <?php endif; ?>
        </ul>
      </nav>
    </div>
  <?php endif; ?>

  <!-- Main Content Container -->
  <div class="container">
