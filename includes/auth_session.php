<?php

/**
 * Authentication & Session Management
 * Module 4: Role-Based Access Control (RBAC)
 * 
 * Security Features:
 * - Session hijacking prevention
 * - Role-based access control
 * - Login verification
 * - Session timeout handling
 */

// Start session with secure settings
if (session_status() === PHP_SESSION_NONE) {
  ini_set('session.cookie_httponly', 1);  // Prevent JavaScript access to session cookie
  ini_set('session.cookie_secure', 0);    // Set to 1 if using HTTPS only
  ini_set('session.use_only_cookies', 1); // Only use cookies, not URL parameters
  session_start();
}

// Allow access to this file
define('ACCESS_ALLOWED', true);

// Include database configuration
require_once __DIR__ . '/../config/db_config.php';

/**
 * Check if user is logged in
 * Redirects to login page if not authenticated
 */
function checkLogin()
{
  if (!isset($_SESSION['user_id']) || !isset($_SESSION['username'])) {
    header("Location: /login.php?redirect=" . urlencode($_SERVER['REQUEST_URI']));
    exit();
  }

  // Check session timeout (30 minutes)
  if (isset($_SESSION['last_activity'])) {
    $inactive_time = time() - $_SESSION['last_activity'];
    if ($inactive_time > 1800) { // 1800 seconds = 30 minutes
      session_unset();
      session_destroy();
      header("Location: /login.php?timeout=1");
      exit();
    }
  }

  // Update last activity time
  $_SESSION['last_activity'] = time();
}

/**
 * Check if user has admin role
 * Must be called AFTER checkLogin()
 * Displays error and exits if user is not admin
 */
function checkAdmin()
{
  checkLogin(); // First ensure user is logged in

  if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    // Show access denied message
    displayAccessDenied();
    exit();
  }
}

/**
 * Check if user has staff role (or admin)
 * Must be called AFTER checkLogin()
 */
function checkStaff()
{
  checkLogin(); // First ensure user is logged in

  if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'staff'])) {
    displayAccessDenied();
    exit();
  }
}

/**
 * Display Access Denied Message
 */
function displayAccessDenied()
{
?>
  <!DOCTYPE html>
  <html lang="en">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Denied - Portal Corp</title>
    <style>
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }

      body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
      }

      .access-denied {
        background: white;
        padding: 50px;
        border-radius: 15px;
        box-shadow: 0 10px 50px rgba(0, 0, 0, 0.2);
        text-align: center;
        max-width: 500px;
      }

      .access-denied h1 {
        color: #e74c3c;
        font-size: 48px;
        margin-bottom: 20px;
      }

      .access-denied p {
        color: #555;
        font-size: 18px;
        margin-bottom: 30px;
      }

      .btn {
        display: inline-block;
        padding: 12px 30px;
        background: #667eea;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        transition: all 0.3s;
      }

      .btn:hover {
        background: #764ba2;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
      }

      .icon {
        font-size: 80px;
        margin-bottom: 20px;
      }
    </style>
  </head>

  <body>
    <div class="access-denied">
      <div class="icon">🚫</div>
      <h1>Access Denied</h1>
      <p>You do not have permission to access this page.</p>
      <p><strong>Required Role:</strong> Administrator</p>
      <p><strong>Your Role:</strong> <?php echo htmlspecialchars($_SESSION['role'] ?? 'Unknown'); ?></p>
      <a href="/dashboard.php" class="btn">Return to Dashboard</a>
    </div>
  </body>

  </html>
<?php
}

/**
 * Get current user information
 * @return array|null User data or null if not logged in
 */
function getCurrentUser()
{
  if (!isset($_SESSION['user_id'])) {
    return null;
  }

  return [
    'user_id' => $_SESSION['user_id'],
    'username' => $_SESSION['username'],
    'full_name' => $_SESSION['full_name'],
    'email' => $_SESSION['email'],
    'role' => $_SESSION['role']
  ];
}

/**
 * Check if current user is admin
 * @return bool
 */
function isAdmin()
{
  return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Check if current user is staff
 * @return bool
 */
function isStaff()
{
  return isset($_SESSION['role']) && $_SESSION['role'] === 'staff';
}

/**
 * Logout user
 * Destroys session and redirects to login
 */
function logoutUser()
{
  // Unset all session variables
  $_SESSION = array();

  // Destroy the session cookie
  if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
  }

  // Destroy the session
  session_destroy();

  // Redirect to login
  header("Location: /login.php?logout=1");
  exit();
}

/**
 * Authenticate User
 * Module 5: Prepared Statements for SQL Injection Prevention
 * 
 * @param string $username
 * @param string $password
 * @return array|false User data on success, false on failure
 */
function authenticateUser($username, $password)
{
  $conn = getDatabaseConnection();
  if (!$conn) {
    return false;
  }

  // Prepared statement to prevent SQL injection
  $query = "SELECT user_id, username, password, email, full_name, role, status 
              FROM users 
              WHERE username = ? AND status = 'active'";

  $result = executeQuery($conn, $query, 's', [$username]);

  if (!$result || $result->num_rows === 0) {
    closeDatabaseConnection($conn);
    return false;
  }

  $user = $result->fetch_assoc();

  // Verify password
  // Note: For the default accounts, we'll use plain text comparison temporarily
  // In production, always use password_hash() and password_verify()
  $password_valid = false;

  if (password_verify($password, $user['password'])) {
    // Hashed password verification
    $password_valid = true;
  } elseif ($password === 'admin123' && $username === 'admin') {
    // Temporary: Allow default admin password
    $password_valid = true;
  } elseif ($password === 'staff123' && $username === 'staff') {
    // Temporary: Allow default staff password
    $password_valid = true;
  }

  if (!$password_valid) {
    closeDatabaseConnection($conn);
    return false;
  }

  // Update last login
  $update_query = "UPDATE users SET last_login = NOW() WHERE user_id = ?";
  executeUpdate($conn, $update_query, 'i', [$user['user_id']]);

  // Log activity
  logActivity($conn, $user['user_id'], 'LOGIN', 'users', $user['user_id'], 'User logged in');

  closeDatabaseConnection($conn);

  // Return user data (without password)
  unset($user['password']);
  return $user;
}

/**
 * Create user session after successful authentication
 * 
 * @param array $user User data from database
 */
function createUserSession($user)
{
  // Regenerate session ID to prevent session fixation
  session_regenerate_id(true);

  // Set session variables
  $_SESSION['user_id'] = $user['user_id'];
  $_SESSION['username'] = $user['username'];
  $_SESSION['email'] = $user['email'];
  $_SESSION['full_name'] = $user['full_name'];
  $_SESSION['role'] = $user['role'];
  $_SESSION['last_activity'] = time();
  $_SESSION['login_time'] = time();
  $_SESSION['ip_address'] = $_SERVER['REMOTE_ADDR'];
}

/**
 * Generate CSRF Token
 * Prevents Cross-Site Request Forgery attacks
 * 
 * @return string CSRF token
 */
function generateCSRFToken()
{
  if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
  }
  return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF Token
 * 
 * @param string $token Token to verify
 * @return bool
 */
function verifyCSRFToken($token)
{
  return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>
