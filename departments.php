<?php

/**
 * Departments Page - View All Departments
 * Module 4: RBAC - All authenticated users can view
 * Module 5: Prepared statements for secure queries
 */

require_once __DIR__ . '/includes/auth_session.php';
checkLogin(); // Any authenticated user can view

$page_title = 'Departments';

$conn = getDatabaseConnection();
if (!$conn) {
  die("Database connection failed");
}

// Get all departments with employee count (Module 5: Prepared Statement)
$query = "SELECT d.dept_id, d.dept_name, d.dept_head, d.location, d.created_at,
                 COUNT(e.emp_id) as emp_count,
                 COUNT(CASE WHEN e.status = 'active' THEN 1 END) as active_count
          FROM departments d
          LEFT JOIN employees e ON d.dept_id = e.dept_id
          GROUP BY d.dept_id, d.dept_name, d.dept_head, d.location, d.created_at
          ORDER BY d.dept_name ASC";

$result = executeQuery($conn, $query);

require_once __DIR__ . '/includes/header.php';
?>

<div class="card fade-in">
  <div class="card-header">
    <h2 class="card-title">🏢 Departments</h2>
  </div>

  <!-- Action Buttons -->
  <div style="display: flex; gap: 10px; margin-bottom: 20px;">
    <?php if (isAdmin()): ?>
      <a href="/admin/manage_departments.php" class="btn btn-success">
        ➕ Add New Department
      </a>
    <?php endif; ?>
    <button onclick="exportToCSV('departmentTable', 'departments.csv')" class="btn btn-primary">
      📥 Export CSV
    </button>
  </div>

  <!-- Department Cards -->
  <?php if ($result && $result->num_rows > 0): ?>
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-bottom: 30px;">
      <?php while ($dept = $result->fetch_assoc()): ?>
        <div class="card" style="background: linear-gradient(135deg, #667eea20, #764ba220); margin: 0;">
          <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
            <div style="font-size: 48px;">🏢</div>
            <div style="flex: 1;">
              <h3 style="margin: 0; color: #667eea;">
                <?php echo htmlspecialchars($dept['dept_name']); ?>
              </h3>
            </div>
          </div>

          <div style="padding: 15px 0; border-top: 2px solid #f0f0f0; border-bottom: 2px solid #f0f0f0;">
            <div style="margin-bottom: 10px;">
              <strong>Department Head:</strong><br>
              <?php echo htmlspecialchars($dept['dept_head'] ?? 'Not Assigned'); ?>
            </div>
            <div style="margin-bottom: 10px;">
              <strong>Location:</strong><br>
              📍 <?php echo htmlspecialchars($dept['location'] ?? 'Not Specified'); ?>
            </div>
            <div style="margin-bottom: 10px;">
              <strong>Established:</strong><br>
              📅 <?php echo date('M d, Y', strtotime($dept['created_at'])); ?>
            </div>
          </div>

          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 15px;">
            <div style="text-align: center; padding: 10px; background: #e3f2fd; border-radius: 8px;">
              <div style="font-size: 24px; font-weight: bold; color: #667eea;">
                <?php echo $dept['emp_count']; ?>
              </div>
              <div style="font-size: 12px; color: #666;">Total</div>
            </div>
            <div style="text-align: center; padding: 10px; background: #e8f5e9; border-radius: 8px;">
              <div style="font-size: 24px; font-weight: bold; color: #2ecc71;">
                <?php echo $dept['active_count']; ?>
              </div>
              <div style="font-size: 12px; color: #666;">Active</div>
            </div>
          </div>

          <?php if (isAdmin()): ?>
            <div style="display: flex; gap: 10px; margin-top: 15px;">
              <a href="/admin/manage_departments.php?edit=<?php echo $dept['dept_id']; ?>"
                class="btn btn-warning btn-sm" style="flex: 1;">
                ✏️ Edit
              </a>
              <a href="/admin/manage_departments.php?delete=<?php echo $dept['dept_id']; ?>"
                class="btn btn-danger btn-sm" style="flex: 1;"
                onclick="return confirmDelete('<?php echo htmlspecialchars($dept['dept_name']); ?>', 'department')">
                🗑️ Delete
              </a>
            </div>
          <?php endif; ?>
        </div>
      <?php endwhile; ?>
    </div>

    <!-- Department Table (for export) -->
    <div style="margin-top: 30px;">
      <h3 style="margin-bottom: 15px;">📋 Department List</h3>
      <div class="table-container">
        <table id="departmentTable">
          <thead>
            <tr>
              <th>Department Name</th>
              <th>Department Head</th>
              <th>Location</th>
              <th>Total Employees</th>
              <th>Active Employees</th>
              <th>Established</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $result->data_seek(0); // Reset result pointer
            while ($dept = $result->fetch_assoc()):
            ?>
              <tr>
                <td><strong><?php echo htmlspecialchars($dept['dept_name']); ?></strong></td>
                <td><?php echo htmlspecialchars($dept['dept_head'] ?? 'Not Assigned'); ?></td>
                <td><?php echo htmlspecialchars($dept['location'] ?? 'Not Specified'); ?></td>
                <td><?php echo $dept['emp_count']; ?></td>
                <td><?php echo $dept['active_count']; ?></td>
                <td><?php echo date('M d, Y', strtotime($dept['created_at'])); ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php else: ?>
    <div class="alert alert-warning">
      <span>⚠️</span> No departments found.
    </div>
    <?php if (isAdmin()): ?>
      <div style="text-align: center; padding: 20px;">
        <a href="/admin/manage_departments.php" class="btn btn-success btn-large">
          ➕ Add Your First Department
        </a>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</div>

<?php
closeDatabaseConnection($conn);
require_once __DIR__ . '/includes/footer.php';
?>
