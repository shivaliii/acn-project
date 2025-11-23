<?php

/**
 * Manage Departments - Admin Only
 * Module 4: RBAC - Admin access only
 * Module 5: Prepared statements
 */

require_once __DIR__ . '/../includes/auth_session.php';
checkAdmin();

$page_title = 'Manage Departments';

$conn = getDatabaseConnection();
if (!$conn) {
  die("Database connection failed");
}

$error = '';
$success = '';

// Handle Add Department
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_department'])) {
  $dept_name = sanitizeInput($_POST['dept_name'] ?? '');
  $dept_head = sanitizeInput($_POST['dept_head'] ?? '');
  $location = sanitizeInput($_POST['location'] ?? '');

  if (empty($dept_name)) {
    $error = 'Department name is required.';
  } else {
    // Check if department exists
    $check_query = "SELECT dept_id FROM departments WHERE dept_name = ?";
    $check_result = executeQuery($conn, $check_query, 's', [$dept_name]);

    if ($check_result && $check_result->num_rows > 0) {
      $error = 'Department already exists.';
    } else {
      $insert_query = "INSERT INTO departments (dept_name, dept_head, location) VALUES (?, ?, ?)";
      $result = executeUpdate($conn, $insert_query, 'sss', [$dept_name, $dept_head, $location]);

      if ($result) {
        logActivity($conn, $_SESSION['user_id'], 'CREATE', 'departments', $result, "Created department: $dept_name");
        $success = "Department added successfully!";
      } else {
        $error = 'Failed to add department.';
      }
    }
  }
}

// Handle Edit Department
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_department'])) {
  $dept_id = intval($_POST['dept_id'] ?? 0);
  $dept_name = sanitizeInput($_POST['dept_name'] ?? '');
  $dept_head = sanitizeInput($_POST['dept_head'] ?? '');
  $location = sanitizeInput($_POST['location'] ?? '');

  if (empty($dept_name)) {
    $error = 'Department name is required.';
  } else {
    $update_query = "UPDATE departments SET dept_name = ?, dept_head = ?, location = ? WHERE dept_id = ?";
    $result = executeUpdate($conn, $update_query, 'sssi', [$dept_name, $dept_head, $location, $dept_id]);

    if ($result !== false) {
      logActivity($conn, $_SESSION['user_id'], 'UPDATE', 'departments', $dept_id, "Updated department: $dept_name");
      $success = "Department updated successfully!";
    } else {
      $error = 'Failed to update department.';
    }
  }
}

// Handle Delete Department
if (isset($_GET['delete'])) {
  $dept_id = intval($_GET['delete']);

  // Check if department has employees
  $check_query = "SELECT COUNT(*) as emp_count FROM employees WHERE dept_id = ?";
  $check_result = executeQuery($conn, $check_query, 'i', [$dept_id]);
  $emp_count = $check_result->fetch_assoc()['emp_count'];

  if ($emp_count > 0) {
    $error = "Cannot delete department. It has $emp_count employee(s) assigned.";
  } else {
    $delete_query = "DELETE FROM departments WHERE dept_id = ?";
    $result = executeUpdate($conn, $delete_query, 'i', [$dept_id]);

    if ($result !== false) {
      logActivity($conn, $_SESSION['user_id'], 'DELETE', 'departments', $dept_id, "Deleted department");
      $success = "Department deleted successfully!";
    } else {
      $error = 'Failed to delete department.';
    }
  }
}

// Get department for editing
$edit_dept = null;
if (isset($_GET['edit'])) {
  $edit_id = intval($_GET['edit']);
  $edit_query = "SELECT * FROM departments WHERE dept_id = ?";
  $edit_result = executeQuery($conn, $edit_query, 'i', [$edit_id]);
  if ($edit_result && $edit_result->num_rows > 0) {
    $edit_dept = $edit_result->fetch_assoc();
  }
}

// Get all departments
$query = "SELECT d.*, COUNT(e.emp_id) as emp_count 
          FROM departments d 
          LEFT JOIN employees e ON d.dept_id = e.dept_id 
          GROUP BY d.dept_id 
          ORDER BY d.dept_name ASC";
$departments = executeQuery($conn, $query);

require_once __DIR__ . '/../includes/header.php';
?>

<div class="card fade-in">
  <div class="card-header">
    <h2 class="card-title">🏢 Manage Departments</h2>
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

  <!-- Add/Edit Department Form -->
  <div style="background: #f8f9fa; padding: 25px; border-radius: 10px; margin-bottom: 30px;">
    <h3 style="margin-bottom: 20px;">
      <?php echo $edit_dept ? '✏️ Edit Department' : '➕ Add New Department'; ?>
    </h3>

    <form method="POST" action="manage_departments.php<?php echo $edit_dept ? '?edit=' . $edit_dept['dept_id'] : ''; ?>" id="deptForm" onsubmit="return validateForm('deptForm')">
      <?php if ($edit_dept): ?>
        <input type="hidden" name="dept_id" value="<?php echo $edit_dept['dept_id']; ?>">
      <?php endif; ?>

      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
        <div class="form-group">
          <label for="dept_name">Department Name *</label>
          <input
            type="text"
            id="dept_name"
            name="dept_name"
            class="form-control"
            placeholder="e.g., Customer Service"
            value="<?php echo htmlspecialchars($edit_dept['dept_name'] ?? ''); ?>"
            required>
        </div>

        <div class="form-group">
          <label for="dept_head">Department Head</label>
          <input
            type="text"
            id="dept_head"
            name="dept_head"
            class="form-control"
            placeholder="e.g., John Smith"
            value="<?php echo htmlspecialchars($edit_dept['dept_head'] ?? ''); ?>">
        </div>

        <div class="form-group">
          <label for="location">Location</label>
          <input
            type="text"
            id="location"
            name="location"
            class="form-control"
            placeholder="e.g., Building A - Floor 1"
            value="<?php echo htmlspecialchars($edit_dept['location'] ?? ''); ?>">
        </div>
      </div>

      <div style="margin-top: 20px; display: flex; gap: 10px;">
        <?php if ($edit_dept): ?>
          <button type="submit" name="edit_department" class="btn btn-success">
            ✓ Update Department
          </button>
          <a href="manage_departments.php" class="btn btn-warning">
            ✕ Cancel Edit
          </a>
        <?php else: ?>
          <button type="submit" name="add_department" class="btn btn-success">
            ➕ Add Department
          </button>
          <button type="reset" class="btn btn-warning">
            ↺ Reset
          </button>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <!-- Departments List -->
  <h3 style="margin-bottom: 20px;">📋 Existing Departments</h3>

  <?php if ($departments && $departments->num_rows > 0): ?>
    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>Department Name</th>
            <th>Department Head</th>
            <th>Location</th>
            <th>Employees</th>
            <th>Created</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($dept = $departments->fetch_assoc()): ?>
            <tr>
              <td><strong><?php echo htmlspecialchars($dept['dept_name']); ?></strong></td>
              <td><?php echo htmlspecialchars($dept['dept_head'] ?? 'Not Assigned'); ?></td>
              <td><?php echo htmlspecialchars($dept['location'] ?? 'Not Specified'); ?></td>
              <td>
                <span class="status-badge status-active">
                  <?php echo $dept['emp_count']; ?> employee(s)
                </span>
              </td>
              <td><?php echo date('M d, Y', strtotime($dept['created_at'])); ?></td>
              <td>
                <div class="btn-group">
                  <a href="manage_departments.php?edit=<?php echo $dept['dept_id']; ?>"
                    class="btn btn-warning btn-sm" title="Edit">
                    ✏️ Edit
                  </a>
                  <a href="manage_departments.php?delete=<?php echo $dept['dept_id']; ?>"
                    class="btn btn-danger btn-sm"
                    onclick="return confirmDelete('<?php echo htmlspecialchars($dept['dept_name']); ?>', 'department')"
                    title="Delete"
                    <?php echo ($dept['emp_count'] > 0) ? 'style="opacity: 0.5; pointer-events: none;" disabled' : ''; ?>>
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
      <span>⚠️</span> No departments found.
    </div>
  <?php endif; ?>
</div>

<?php
closeDatabaseConnection($conn);
require_once __DIR__ . '/../includes/footer.php';
?>
