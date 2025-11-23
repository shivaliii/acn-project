<?php

/**
 * Employees Page - View All Employees
 * Module 4: RBAC - All authenticated users can view
 * Module 5: Prepared statements for secure queries
 */

require_once __DIR__ . '/includes/auth_session.php';
checkLogin(); // Any authenticated user can view

$page_title = 'Employees';

$conn = getDatabaseConnection();
if (!$conn) {
  die("Database connection failed");
}

// Handle search
$search_term = '';
$search_query = '';
$search_params = [];

if (isset($_GET['search']) && !empty($_GET['search'])) {
  $search_term = sanitizeInput($_GET['search']);
  $search_query = " WHERE (e.emp_code LIKE ? OR e.first_name LIKE ? OR e.last_name LIKE ? OR e.email LIKE ? OR e.position LIKE ? OR d.dept_name LIKE ?)";
  $search_like = "%$search_term%";
  $search_params = [$search_like, $search_like, $search_like, $search_like, $search_like, $search_like];
}

// Get all employees with department info using JOIN (Module 5: Prepared Statement)
$query = "SELECT e.emp_id, e.emp_code, e.first_name, e.last_name, e.email, e.phone, 
                 d.dept_name, e.position, e.salary, e.hire_date, e.status
          FROM employees e
          LEFT JOIN departments d ON e.dept_id = d.dept_id" .
  $search_query .
  " ORDER BY e.hire_date DESC";

$result = !empty($search_params)
  ? executeQuery($conn, $query, 'ssssss', $search_params)
  : executeQuery($conn, $query);

require_once __DIR__ . '/includes/header.php';
?>

<div class="card fade-in">
  <div class="card-header">
    <h2 class="card-title">👥 Employee Directory</h2>
  </div>

  <!-- Search Bar -->
  <form method="GET" action="employees.php" style="margin-bottom: 20px;">
    <div style="display: flex; gap: 10px;">
      <input
        type="text"
        name="search"
        class="form-control"
        placeholder="Search by name, code, email, position, or department..."
        value="<?php echo htmlspecialchars($search_term); ?>"
        style="flex: 1;">
      <button type="submit" class="btn btn-primary">🔍 Search</button>
      <?php if ($search_term): ?>
        <a href="employees.php" class="btn btn-warning">Clear</a>
      <?php endif; ?>
    </div>
  </form>

  <?php if ($search_term): ?>
    <div class="alert alert-info">
      Showing results for: <strong>"<?php echo htmlspecialchars($search_term); ?>"</strong>
    </div>
  <?php endif; ?>

  <!-- Action Buttons -->
  <div style="display: flex; gap: 10px; margin-bottom: 20px;">
    <?php if (isAdmin()): ?>
      <a href="/admin/add_employee.php" class="btn btn-success">
        ➕ Add New Employee
      </a>
    <?php endif; ?>
    <button onclick="exportToCSV('employeeTable', 'employees.csv')" class="btn btn-primary">
      📥 Export CSV
    </button>
    <button onclick="printTable('employeeTable')" class="btn btn-warning">
      🖨️ Print
    </button>
  </div>

  <!-- Employee Table -->
  <?php if ($result && $result->num_rows > 0): ?>
    <div class="table-container">
      <table id="employeeTable">
        <thead>
          <tr>
            <th>Code</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Department</th>
            <th>Position</th>
            <th>Salary</th>
            <th>Hire Date</th>
            <th>Status</th>
            <?php if (isAdmin()): ?>
              <th>Actions</th>
            <?php endif; ?>
          </tr>
        </thead>
        <tbody>
          <?php while ($emp = $result->fetch_assoc()): ?>
            <tr>
              <td><strong><?php echo htmlspecialchars($emp['emp_code']); ?></strong></td>
              <td><?php echo htmlspecialchars($emp['first_name'] . ' ' . $emp['last_name']); ?></td>
              <td><?php echo htmlspecialchars($emp['email']); ?></td>
              <td><?php echo htmlspecialchars($emp['phone'] ?? 'N/A'); ?></td>
              <td><?php echo htmlspecialchars($emp['dept_name'] ?? 'Unassigned'); ?></td>
              <td><?php echo htmlspecialchars($emp['position']); ?></td>
              <td>$<?php echo number_format($emp['salary'], 2); ?></td>
              <td><?php echo date('M d, Y', strtotime($emp['hire_date'])); ?></td>
              <td>
                <span class="status-badge status-<?php echo $emp['status']; ?>">
                  <?php echo ucfirst($emp['status']); ?>
                </span>
              </td>
              <?php if (isAdmin()): ?>
                <td>
                  <div class="btn-group">
                    <a href="/admin/edit_employee.php?id=<?php echo $emp['emp_id']; ?>"
                      class="btn btn-warning btn-sm" title="Edit">
                      ✏️
                    </a>
                    <a href="/admin/delete_employee.php?id=<?php echo $emp['emp_id']; ?>"
                      class="btn btn-danger btn-sm"
                      onclick="return confirmDelete('<?php echo htmlspecialchars($emp['first_name'] . ' ' . $emp['last_name']); ?>', 'employee')"
                      title="Delete">
                      🗑️
                    </a>
                  </div>
                </td>
              <?php endif; ?>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>

    <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 8px; text-align: center;">
      <strong>Total Employees:</strong> <?php echo $result->num_rows; ?>
    </div>
  <?php else: ?>
    <div class="alert alert-warning">
      <span>⚠️</span> No employees found<?php echo $search_term ? ' matching your search criteria' : ''; ?>.
    </div>
    <?php if (isAdmin()): ?>
      <div style="text-align: center; padding: 20px;">
        <a href="/admin/add_employee.php" class="btn btn-success btn-large">
          ➕ Add Your First Employee
        </a>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</div>

<?php
closeDatabaseConnection($conn);
require_once __DIR__ . '/includes/footer.php';
?>
