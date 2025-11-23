<?php

/**
 * Delete Employee - Admin Only
 * Module 4: RBAC - Admin access only
 * Module 5: Prepared statements
 */

require_once __DIR__ . '/../includes/auth_session.php';
checkAdmin();

$page_title = 'Delete Employee';

$conn = getDatabaseConnection();
if (!$conn) {
  die("Database connection failed");
}

$emp_id = intval($_GET['id'] ?? 0);

if ($emp_id <= 0) {
  header("Location: /admin/manage_employees.php");
  exit();
}

// Get employee data (Module 5: Prepared Statement)
$query = "SELECT emp_id, emp_code, first_name, last_name, position FROM employees WHERE emp_id = ?";
$result = executeQuery($conn, $query, 'i', [$emp_id]);

if (!$result || $result->num_rows === 0) {
  header("Location: /admin/manage_employees.php");
  exit();
}

$employee = $result->fetch_assoc();
$error = '';
$success = '';

// Handle deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
  // Delete employee (Module 5: Prepared Statement)
  $delete_query = "DELETE FROM employees WHERE emp_id = ?";
  $delete_result = executeUpdate($conn, $delete_query, 'i', [$emp_id]);

  if ($delete_result !== false) {
    // Log activity
    logActivity(
      $conn,
      $_SESSION['user_id'],
      'DELETE',
      'employees',
      $emp_id,
      "Deleted employee: {$employee['first_name']} {$employee['last_name']}"
    );

    closeDatabaseConnection($conn);
    header("Location: /admin/manage_employees.php?deleted=1");
    exit();
  } else {
    $error = 'Failed to delete employee. Please try again.';
  }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="card fade-in">
  <div class="card-header" style="background: #fff3cd; border-left: 5px solid #ffc107;">
    <h2 class="card-title" style="color: #856404;">⚠️ Delete Employee</h2>
  </div>

  <?php if ($error): ?>
    <div class="alert alert-error">
      <span>❌</span> <?php echo htmlspecialchars($error); ?>
    </div>
  <?php endif; ?>

  <div class="alert alert-warning">
    <span>⚠️</span> <strong>Warning:</strong> This action cannot be undone!
  </div>

  <div style="background: #f8f9fa; padding: 20px; border-radius: 10px; margin: 20px 0;">
    <h3 style="margin-bottom: 15px;">Employee Details:</h3>
    <table style="width: 100%;">
      <tr>
        <td style="padding: 10px; font-weight: bold; width: 150px;">Employee Code:</td>
        <td style="padding: 10px;"><?php echo htmlspecialchars($employee['emp_code']); ?></td>
      </tr>
      <tr>
        <td style="padding: 10px; font-weight: bold;">Full Name:</td>
        <td style="padding: 10px;">
          <?php echo htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name']); ?>
        </td>
      </tr>
      <tr>
        <td style="padding: 10px; font-weight: bold;">Position:</td>
        <td style="padding: 10px;"><?php echo htmlspecialchars($employee['position']); ?></td>
      </tr>
    </table>
  </div>

  <p style="font-size: 16px; color: #721c24; text-align: center; font-weight: bold;">
    Are you sure you want to delete this employee?
  </p>

  <form method="POST" action="delete_employee.php?id=<?php echo $emp_id; ?>" style="margin-top: 30px;">
    <div style="display: flex; gap: 10px; justify-content: center;">
      <button type="submit" name="confirm_delete" class="btn btn-danger"
        onclick="return confirm('Are you absolutely sure? This cannot be undone!')">
        🗑️ Yes, Delete Employee
      </button>
      <a href="/admin/manage_employees.php" class="btn btn-success">
        ✕ No, Cancel
      </a>
    </div>
  </form>
</div>

<?php
closeDatabaseConnection($conn);
require_once __DIR__ . '/../includes/footer.php';
?>
