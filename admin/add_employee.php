<?php

/**
 * Add Employee - Admin Only
 * Module 4: RBAC - Admin access only
 * Module 5: Prepared statements for SQL injection prevention
 */

require_once __DIR__ . '/../includes/auth_session.php';
checkAdmin(); // Only admins can access

$page_title = 'Add Employee';

$conn = getDatabaseConnection();
if (!$conn) {
  die("Database connection failed");
}

$error = '';
$success = '';

// Get departments for dropdown
$dept_query = "SELECT dept_id, dept_name FROM departments ORDER BY dept_name ASC";
$departments = executeQuery($conn, $dept_query);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Validate and sanitize inputs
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

  // Validation
  if (empty($emp_code) || empty($first_name) || empty($last_name) || empty($email) || empty($hire_date)) {
    $error = 'Please fill in all required fields.';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = 'Please enter a valid email address.';
  } else {
    // Check if employee code already exists (Module 5: Prepared Statement)
    $check_query = "SELECT emp_id FROM employees WHERE emp_code = ?";
    $check_result = executeQuery($conn, $check_query, 's', [$emp_code]);

    if ($check_result && $check_result->num_rows > 0) {
      $error = 'Employee code already exists. Please use a different code.';
    } else {
      // Insert new employee (Module 5: Prepared Statement)
      $insert_query = "INSERT INTO employees (emp_code, first_name, last_name, email, phone, dept_id, position, salary, hire_date, status, created_by) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

      $result = executeUpdate($conn, $insert_query, 'sssssisdssi', [
        $emp_code,
        $first_name,
        $last_name,
        $email,
        $phone,
        $dept_id,
        $position,
        $salary,
        $hire_date,
        $status,
        $_SESSION['user_id']
      ]);

      if ($result) {
        // Log activity
        logActivity($conn, $_SESSION['user_id'], 'CREATE', 'employees', $result, "Created employee: $first_name $last_name");

        $success = "Employee added successfully!";

        // Reset form
        $_POST = [];
      } else {
        $error = 'Failed to add employee. Please try again.';
      }
    }
  }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="card fade-in">
  <div class="card-header">
    <h2 class="card-title">➕ Add New Employee</h2>
  </div>

  <?php if ($error): ?>
    <div class="alert alert-error">
      <span>❌</span> <?php echo htmlspecialchars($error); ?>
    </div>
  <?php endif; ?>

  <?php if ($success): ?>
    <div class="alert alert-success">
      <span>✓</span> <?php echo htmlspecialchars($success); ?>
      <div style="margin-top: 10px;">
        <a href="/admin/add_employee.php" class="btn btn-success btn-sm">Add Another</a>
        <a href="/admin/manage_employees.php" class="btn btn-primary btn-sm">View All</a>
      </div>
    </div>
  <?php endif; ?>

  <form method="POST" action="add_employee.php" id="addEmployeeForm" onsubmit="return validateForm('addEmployeeForm')">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">

      <!-- Employee Code -->
      <div class="form-group">
        <label for="emp_code">Employee Code *</label>
        <input
          type="text"
          id="emp_code"
          name="emp_code"
          class="form-control"
          placeholder="e.g., EMP011"
          value="<?php echo htmlspecialchars($_POST['emp_code'] ?? ''); ?>"
          required>
      </div>

      <!-- First Name -->
      <div class="form-group">
        <label for="first_name">First Name *</label>
        <input
          type="text"
          id="first_name"
          name="first_name"
          class="form-control"
          placeholder="Enter first name"
          value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>"
          required>
      </div>

      <!-- Last Name -->
      <div class="form-group">
        <label for="last_name">Last Name *</label>
        <input
          type="text"
          id="last_name"
          name="last_name"
          class="form-control"
          placeholder="Enter last name"
          value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>"
          required>
      </div>

      <!-- Email -->
      <div class="form-group">
        <label for="email">Email Address *</label>
        <input
          type="email"
          id="email"
          name="email"
          class="form-control"
          placeholder="employee@portal.corp"
          value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
          required>
      </div>

      <!-- Phone -->
      <div class="form-group">
        <label for="phone">Phone Number</label>
        <input
          type="tel"
          id="phone"
          name="phone"
          class="form-control"
          placeholder="+1-555-0111"
          value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
      </div>

      <!-- Department -->
      <div class="form-group">
        <label for="dept_id">Department</label>
        <select id="dept_id" name="dept_id" class="form-control">
          <option value="0">-- Select Department --</option>
          <?php
          if ($departments && $departments->num_rows > 0):
            while ($dept = $departments->fetch_assoc()):
          ?>
              <option value="<?php echo $dept['dept_id']; ?>"
                <?php echo (isset($_POST['dept_id']) && $_POST['dept_id'] == $dept['dept_id']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($dept['dept_name']); ?>
              </option>
          <?php
            endwhile;
          endif;
          ?>
        </select>
      </div>

      <!-- Position -->
      <div class="form-group">
        <label for="position">Position *</label>
        <input
          type="text"
          id="position"
          name="position"
          class="form-control"
          placeholder="e.g., Software Engineer"
          value="<?php echo htmlspecialchars($_POST['position'] ?? ''); ?>"
          required>
      </div>

      <!-- Salary -->
      <div class="form-group">
        <label for="salary">Salary ($)</label>
        <input
          type="number"
          id="salary"
          name="salary"
          class="form-control"
          placeholder="50000.00"
          step="0.01"
          min="0"
          value="<?php echo htmlspecialchars($_POST['salary'] ?? ''); ?>"
          onblur="formatSalary(this)">
      </div>

      <!-- Hire Date -->
      <div class="form-group">
        <label for="hire_date">Hire Date *</label>
        <input
          type="date"
          id="hire_date"
          name="hire_date"
          class="form-control"
          value="<?php echo htmlspecialchars($_POST['hire_date'] ?? date('Y-m-d')); ?>"
          max="<?php echo date('Y-m-d'); ?>"
          required>
      </div>

      <!-- Status -->
      <div class="form-group">
        <label for="status">Status</label>
        <select id="status" name="status" class="form-control">
          <option value="active" <?php echo (isset($_POST['status']) && $_POST['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
          <option value="inactive" <?php echo (isset($_POST['status']) && $_POST['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
        </select>
      </div>
    </div>

    <div style="margin-top: 30px; padding-top: 20px; border-top: 2px solid #f0f0f0; display: flex; gap: 10px;">
      <button type="submit" class="btn btn-success">
        ✓ Add Employee
      </button>
      <button type="reset" class="btn btn-warning">
        ↺ Reset Form
      </button>
      <a href="/admin/manage_employees.php" class="btn btn-danger">
        ✕ Cancel
      </a>
    </div>
  </form>
</div>

<?php
closeDatabaseConnection($conn);
require_once __DIR__ . '/../includes/footer.php';
?>
