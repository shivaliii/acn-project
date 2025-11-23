<?php

/**
 * Edit Employee - Admin Only
 * Module 4: RBAC - Admin access only
 * Module 5: Prepared statements
 */

require_once __DIR__ . '/../includes/auth_session.php';
checkAdmin();

$page_title = 'Edit Employee';

$conn = getDatabaseConnection();
if (!$conn) {
  die("Database connection failed");
}

$error = '';
$success = '';
$emp_id = intval($_GET['id'] ?? 0);

if ($emp_id <= 0) {
  header("Location: /admin/manage_employees.php");
  exit();
}

// Get employee data (Module 5: Prepared Statement)
$query = "SELECT * FROM employees WHERE emp_id = ?";
$result = executeQuery($conn, $query, 'i', [$emp_id]);

if (!$result || $result->num_rows === 0) {
  header("Location: /admin/manage_employees.php");
  exit();
}

$employee = $result->fetch_assoc();

// Get departments
$dept_query = "SELECT dept_id, dept_name FROM departments ORDER BY dept_name ASC";
$departments = executeQuery($conn, $dept_query);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $emp_code = sanitizeInput($_POST['emp_code'] ?? '');
  $first_name = sanitizeInput($_POST['first_name'] ?? '');
  $last_name = sanitizeInput($_POST['last_name'] ?? '');
  $email = sanitizeInput($_POST['email'] ?? '');
  $phone = sanitizeInput($_POST['phone'] ?? '');
  $dept_id = intval($_POST['dept_id'] ?? 0);
  $position = sanitizeInput($_POST['position'] ?? '');
  $salary = floatval($_POST['salary'] ?? 0);
  $hire_date = $_POST['hire_date'] ?? '';
  $status = $_POST['status'] ?? 'active';

  if (empty($emp_code) || empty($first_name) || empty($last_name) || empty($email) || empty($hire_date)) {
    $error = 'Please fill in all required fields.';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = 'Please enter a valid email address.';
  } else {
    // Check if employee code exists for another employee
    $check_query = "SELECT emp_id FROM employees WHERE emp_code = ? AND emp_id != ?";
    $check_result = executeQuery($conn, $check_query, 'si', [$emp_code, $emp_id]);

    if ($check_result && $check_result->num_rows > 0) {
      $error = 'Employee code already exists for another employee.';
    } else {
      // Update employee (Module 5: Prepared Statement)
      $update_query = "UPDATE employees 
                           SET emp_code = ?, first_name = ?, last_name = ?, email = ?, phone = ?, 
                               dept_id = ?, position = ?, salary = ?, hire_date = ?, status = ?
                           WHERE emp_id = ?";

      $dept_id_null = ($dept_id > 0) ? $dept_id : null;

      $result = executeUpdate($conn, $update_query, 'sssssissssi', [
        $emp_code,
        $first_name,
        $last_name,
        $email,
        $phone,
        $dept_id_null,
        $position,
        $salary,
        $hire_date,
        $status,
        $emp_id
      ]);

      if ($result !== false) {
        logActivity($conn, $_SESSION['user_id'], 'UPDATE', 'employees', $emp_id, "Updated employee: $first_name $last_name");
        $success = "Employee updated successfully!";

        // Refresh employee data
        $result = executeQuery($conn, "SELECT * FROM employees WHERE emp_id = ?", 'i', [$emp_id]);
        $employee = $result->fetch_assoc();
      } else {
        $error = 'Failed to update employee.';
      }
    }
  }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="card fade-in">
  <div class="card-header">
    <h2 class="card-title">✏️ Edit Employee</h2>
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

  <form method="POST" action="edit_employee.php?id=<?php echo $emp_id; ?>" id="editEmployeeForm" onsubmit="return validateForm('editEmployeeForm')">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">

      <div class="form-group">
        <label for="emp_code">Employee Code *</label>
        <input type="text" id="emp_code" name="emp_code" class="form-control"
          value="<?php echo htmlspecialchars($employee['emp_code']); ?>" required>
      </div>

      <div class="form-group">
        <label for="first_name">First Name *</label>
        <input type="text" id="first_name" name="first_name" class="form-control"
          value="<?php echo htmlspecialchars($employee['first_name']); ?>" required>
      </div>

      <div class="form-group">
        <label for="last_name">Last Name *</label>
        <input type="text" id="last_name" name="last_name" class="form-control"
          value="<?php echo htmlspecialchars($employee['last_name']); ?>" required>
      </div>

      <div class="form-group">
        <label for="email">Email Address *</label>
        <input type="email" id="email" name="email" class="form-control"
          value="<?php echo htmlspecialchars($employee['email']); ?>" required>
      </div>

      <div class="form-group">
        <label for="phone">Phone Number</label>
        <input type="tel" id="phone" name="phone" class="form-control"
          value="<?php echo htmlspecialchars($employee['phone'] ?? ''); ?>">
      </div>

      <div class="form-group">
        <label for="dept_id">Department</label>
        <select id="dept_id" name="dept_id" class="form-control">
          <option value="0">-- Select Department --</option>
          <?php
          if ($departments && $departments->num_rows > 0):
            while ($dept = $departments->fetch_assoc()):
          ?>
              <option value="<?php echo $dept['dept_id']; ?>"
                <?php echo ($employee['dept_id'] == $dept['dept_id']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($dept['dept_name']); ?>
              </option>
          <?php endwhile;
          endif; ?>
        </select>
      </div>

      <div class="form-group">
        <label for="position">Position *</label>
        <input type="text" id="position" name="position" class="form-control"
          value="<?php echo htmlspecialchars($employee['position']); ?>" required>
      </div>

      <div class="form-group">
        <label for="salary">Salary ($)</label>
        <input type="number" id="salary" name="salary" class="form-control"
          step="0.01" min="0"
          value="<?php echo htmlspecialchars($employee['salary']); ?>">
      </div>

      <div class="form-group">
        <label for="hire_date">Hire Date *</label>
        <input type="date" id="hire_date" name="hire_date" class="form-control"
          value="<?php echo htmlspecialchars($employee['hire_date']); ?>"
          max="<?php echo date('Y-m-d'); ?>" required>
      </div>

      <div class="form-group">
        <label for="status">Status</label>
        <select id="status" name="status" class="form-control">
          <option value="active" <?php echo ($employee['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
          <option value="inactive" <?php echo ($employee['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
          <option value="terminated" <?php echo ($employee['status'] === 'terminated') ? 'selected' : ''; ?>>Terminated</option>
        </select>
      </div>
    </div>

    <div style="margin-top: 30px; padding-top: 20px; border-top: 2px solid #f0f0f0; display: flex; gap: 10px;">
      <button type="submit" class="btn btn-success">✓ Update Employee</button>
      <a href="/admin/manage_employees.php" class="btn btn-danger">✕ Cancel</a>
    </div>
  </form>
</div>

<?php
closeDatabaseConnection($conn);
require_once __DIR__ . '/../includes/footer.php';
?>
