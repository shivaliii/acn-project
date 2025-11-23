<?php

/**
 * Dashboard Page
 * Module 4: Role-based access control
 * Module 5: Prepared statements for data retrieval
 */

require_once __DIR__ . '/includes/auth_session.php';
checkLogin(); // Ensure user is logged in

$page_title = 'Dashboard';

$conn = getDatabaseConnection();
if (!$conn) {
  die("Database connection failed");
}

// Get statistics using prepared statements (Module 5)
$stats = [
  'total_employees' => 0,
  'total_departments' => 0,
  'active_employees' => 0,
  'total_admins' => 0
];

// Count total employees
$result = executeQuery($conn, "SELECT COUNT(*) as count FROM employees");
if ($result && $row = $result->fetch_assoc()) {
  $stats['total_employees'] = $row['count'];
}

// Count total departments
$result = executeQuery($conn, "SELECT COUNT(*) as count FROM departments");
if ($result && $row = $result->fetch_assoc()) {
  $stats['total_departments'] = $row['count'];
}

// Count active employees
$result = executeQuery($conn, "SELECT COUNT(*) as count FROM employees WHERE status = 'active'");
if ($result && $row = $result->fetch_assoc()) {
  $stats['active_employees'] = $row['count'];
}

// Count admin users
$result = executeQuery($conn, "SELECT COUNT(*) as count FROM users WHERE role = 'admin'");
if ($result && $row = $result->fetch_assoc()) {
  $stats['total_admins'] = $row['count'];
}

// Get recent employees
$recent_employees_query = "SELECT emp_code, first_name, last_name, position, hire_date, status 
                          FROM employees 
                          ORDER BY hire_date DESC 
                          LIMIT 5";
$recent_employees = executeQuery($conn, $recent_employees_query);

// Get department statistics
$dept_stats_query = "SELECT d.dept_name, COUNT(e.emp_id) as emp_count 
                     FROM departments d 
                     LEFT JOIN employees e ON d.dept_id = e.dept_id AND e.status = 'active'
                     GROUP BY d.dept_id, d.dept_name 
                     ORDER BY emp_count DESC 
                     LIMIT 5";
$dept_stats = executeQuery($conn, $dept_stats_query);

require_once __DIR__ . '/includes/header.php';
?>

<body class="logged-in">

  <div class="card fade-in">
    <div class="card-header">
      <h2 class="card-title">
        📊 Dashboard Overview
      </h2>
    </div>
    <p>Welcome back, <strong><?php echo htmlspecialchars($_SESSION['full_name']); ?></strong>!
      Here's a quick overview of your organization.</p>
  </div>

  <!-- Statistics Grid -->
  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-icon stat-blue">👥</div>
      <div class="stat-info">
        <h3><?php echo $stats['total_employees']; ?></h3>
        <p>Total Employees</p>
      </div>
    </div>

    <div class="stat-card">
      <div class="stat-icon stat-green">✅</div>
      <div class="stat-info">
        <h3><?php echo $stats['active_employees']; ?></h3>
        <p>Active Employees</p>
      </div>
    </div>

    <div class="stat-card">
      <div class="stat-icon stat-orange">🏢</div>
      <div class="stat-info">
        <h3><?php echo $stats['total_departments']; ?></h3>
        <p>Departments</p>
      </div>
    </div>

    <div class="stat-card">
      <div class="stat-icon stat-purple">⚙️</div>
      <div class="stat-info">
        <h3><?php echo $stats['total_admins']; ?></h3>
        <p>Administrators</p>
      </div>
    </div>
  </div>

  <!-- Recent Employees & Department Stats -->
  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(500px, 1fr)); gap: 20px;">
    <!-- Recent Employees -->
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">🆕 Recently Hired Employees</h3>
      </div>

      <?php if ($recent_employees && $recent_employees->num_rows > 0): ?>
        <div class="table-container">
          <table>
            <thead>
              <tr>
                <th>Code</th>
                <th>Name</th>
                <th>Position</th>
                <th>Hire Date</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($emp = $recent_employees->fetch_assoc()): ?>
                <tr>
                  <td><?php echo htmlspecialchars($emp['emp_code']); ?></td>
                  <td><?php echo htmlspecialchars($emp['first_name'] . ' ' . $emp['last_name']); ?></td>
                  <td><?php echo htmlspecialchars($emp['position']); ?></td>
                  <td><?php echo date('M d, Y', strtotime($emp['hire_date'])); ?></td>
                  <td>
                    <span class="status-badge status-<?php echo $emp['status']; ?>">
                      <?php echo ucfirst($emp['status']); ?>
                    </span>
                  </td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <p style="text-align: center; color: #888; padding: 20px;">No employees found.</p>
      <?php endif; ?>

      <div style="text-align: center; margin-top: 20px;">
        <a href="/employees.php" class="btn btn-primary">View All Employees</a>
      </div>
    </div>

    <!-- Department Statistics -->
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">📈 Department Statistics</h3>
      </div>

      <?php if ($dept_stats && $dept_stats->num_rows > 0): ?>
        <div style="padding: 10px 0;">
          <?php while ($dept = $dept_stats->fetch_assoc()): ?>
            <div style="margin-bottom: 20px;">
              <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                <strong><?php echo htmlspecialchars($dept['dept_name']); ?></strong>
                <span><?php echo $dept['emp_count']; ?> employees</span>
              </div>
              <div style="background: #f0f0f0; height: 10px; border-radius: 5px; overflow: hidden;">
                <div style="background: linear-gradient(90deg, #667eea, #764ba2); height: 100%; width: <?php echo ($dept['emp_count'] / max($stats['active_employees'], 1)) * 100; ?>%; transition: width 0.5s;"></div>
              </div>
            </div>
          <?php endwhile; ?>
        </div>
      <?php else: ?>
        <p style="text-align: center; color: #888; padding: 20px;">No department data available.</p>
      <?php endif; ?>

      <div style="text-align: center; margin-top: 20px;">
        <a href="/departments.php" class="btn btn-primary">View All Departments</a>
      </div>
    </div>
  </div>

  <!-- Quick Actions (Admin Only) -->
  <?php if (isAdmin()): ?>
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">⚡ Quick Actions</h3>
      </div>
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
        <a href="/admin/add_employee.php" class="btn btn-success" style="padding: 20px; text-align: center;">
          <div style="font-size: 32px; margin-bottom: 10px;">➕</div>
          Add New Employee
        </a>
        <a href="/admin/manage_employees.php" class="btn btn-primary" style="padding: 20px; text-align: center;">
          <div style="font-size: 32px; margin-bottom: 10px;">✏️</div>
          Manage Employees
        </a>
        <a href="/admin/manage_departments.php" class="btn btn-warning" style="padding: 20px; text-align: center;">
          <div style="font-size: 32px; margin-bottom: 10px;">🏢</div>
          Manage Departments
        </a>
        <a href="/employees.php" class="btn btn-primary" style="padding: 20px; text-align: center;">
          <div style="font-size: 32px; margin-bottom: 10px;">📋</div>
          View Reports
        </a>
      </div>
    </div>
  <?php endif; ?>

  <!-- System Information -->
  <div class="card" style="background: #f8f9fa;">
    <div class="card-header">
      <h3 class="card-title">ℹ️ System Information</h3>
    </div>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px; font-size: 14px;">
      <div>
        <strong>Your Role:</strong>
        <span class="role-badge role-<?php echo $_SESSION['role']; ?>">
          <?php echo strtoupper($_SESSION['role']); ?>
        </span>
      </div>
      <div>
        <strong>Login Time:</strong>
        <?php echo isset($_SESSION['login_time']) ? date('M d, Y H:i:s', $_SESSION['login_time']) : 'Unknown'; ?>
      </div>
      <div>
        <strong>Your IP:</strong>
        <?php echo htmlspecialchars($_SERVER['REMOTE_ADDR']); ?>
      </div>
      <div>
        <strong>Connection:</strong>
        <?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? '🔒 HTTPS (Secure)' : '🔓 HTTP'; ?>
      </div>
    </div>
  </div>

  <?php
  closeDatabaseConnection($conn);
  require_once __DIR__ . '/includes/footer.php';
  ?>
