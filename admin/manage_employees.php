<?php

/**
 * Manage Employees - Admin Only
 * Module 4: RBAC - Admin access only
 * Module 5: Prepared statements
 */

require_once __DIR__ . '/../includes/auth_session.php';
checkAdmin(); // Only admins can access

$page_title = 'Manage Employees';

$conn = getDatabaseConnection();
if (!$conn) {
  die("Database connection failed");
}

// Get all employees
$query = "SELECT e.emp_id, e.emp_code, e.first_name, e.last_name, e.email, 
                 d.dept_name, e.position, e.status
          FROM employees e
          LEFT JOIN departments d ON e.dept_id = d.dept_id
          ORDER BY e.emp_code ASC";

$result = executeQuery($conn, $query);

require_once __DIR__ . '/../includes/header.php';
?>

<div class="card fade-in">
  <div class="card-header">
    <h2 class="card-title">⚙️ Manage Employees</h2>
  </div>

  <div class="alert alert-info">
    <span>ℹ️</span> <strong>Admin Panel:</strong> You have full access to add, edit, and delete employee records.
  </div>

  <!-- Action Buttons -->
  <div style="display: flex; gap: 10px; margin-bottom: 20px;">
    <a href="/admin/add_employee.php" class="btn btn-success">
      ➕ Add New Employee
    </a>
    <a href="/employees.php" class="btn btn-primary">
      📋 View All Employees
    </a>
  </div>

  <!-- Employee Table -->
  <?php if ($result && $result->num_rows > 0): ?>
    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>Code</th>
            <th>Name</th>
            <th>Email</th>
            <th>Department</th>
            <th>Position</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($emp = $result->fetch_assoc()): ?>
            <tr>
              <td><strong><?php echo htmlspecialchars($emp['emp_code']); ?></strong></td>
              <td><?php echo htmlspecialchars($emp['first_name'] . ' ' . $emp['last_name']); ?></td>
              <td><?php echo htmlspecialchars($emp['email']); ?></td>
              <td><?php echo htmlspecialchars($emp['dept_name'] ?? 'Unassigned'); ?></td>
              <td><?php echo htmlspecialchars($emp['position']); ?></td>
              <td>
                <span class="status-badge status-<?php echo $emp['status']; ?>">
                  <?php echo ucfirst($emp['status']); ?>
                </span>
              </td>
              <td>
                <div class="btn-group">
                  <a href="/admin/edit_employee.php?id=<?php echo $emp['emp_id']; ?>"
                    class="btn btn-warning btn-sm" title="Edit">
                    ✏️ Edit
                  </a>
                  <a href="/admin/delete_employee.php?id=<?php echo $emp['emp_id']; ?>"
                    class="btn btn-danger btn-sm"
                    onclick="return confirmDelete('<?php echo htmlspecialchars($emp['first_name'] . ' ' . $emp['last_name']); ?>', 'employee')"
                    title="Delete">
                    🗑️ Delete
                  </a>
                </div>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div class="alert alert-warning">
      <span>⚠️</span> No employees found.
    </div>
  <?php endif; ?>
</div>

<?php
closeDatabaseConnection($conn);
require_once __DIR__ . '/../includes/footer.php';
?>
