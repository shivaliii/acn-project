<?php

/**
 * Database Configuration File
 * Module 5: Secure Database Connection
 * 
 * Security Features:
 * - Centralized configuration
 * - Error handling
 * - Connection reusability
 */

// Prevent direct access
if (!defined('ACCESS_ALLOWED')) {
  die('Direct access not permitted');
}

// Database Configuration Constants
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Default XAMPP password is empty
define('DB_NAME', 'office_db');
define('DB_CHARSET', 'utf8mb4');

/**
 * Create Database Connection
 * @return mysqli|false Database connection object or false on failure
 */
function getDatabaseConnection()
{
  // Create connection
  $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

  // Check connection
  if ($conn->connect_error) {
    // Log error (in production, log to file instead of displaying)
    error_log("Database Connection Failed: " . $conn->connect_error);
    return false;
  }

  // Set charset to prevent encoding issues
  $conn->set_charset(DB_CHARSET);

  return $conn;
}

/**
 * Close Database Connection
 * @param mysqli $conn Database connection to close
 */
function closeDatabaseConnection($conn)
{
  if ($conn && $conn instanceof mysqli) {
    $conn->close();
  }
}

/**
 * Execute Prepared Statement (SELECT)
 * Module 5: SQL Injection Prevention
 * 
 * @param mysqli $conn Database connection
 * @param string $query SQL query with placeholders (?)
 * @param string $types Parameter types (s=string, i=int, d=double, b=blob)
 * @param array $params Array of parameters
 * @return mysqli_result|false
 */
function executeQuery($conn, $query, $types = '', $params = [])
{
  $stmt = $conn->prepare($query);

  if (!$stmt) {
    error_log("Query Preparation Failed: " . $conn->error);
    return false;
  }

  // Bind parameters if provided
  if (!empty($types) && !empty($params)) {
    $stmt->bind_param($types, ...$params);
  }

  // Execute
  if (!$stmt->execute()) {
    error_log("Query Execution Failed: " . $stmt->error);
    $stmt->close();
    return false;
  }

  // Get result
  $result = $stmt->get_result();
  $stmt->close();

  return $result;
}

/**
 * Execute Prepared Statement (INSERT, UPDATE, DELETE)
 * Module 5: SQL Injection Prevention
 * 
 * @param mysqli $conn Database connection
 * @param string $query SQL query with placeholders (?)
 * @param string $types Parameter types
 * @param array $params Array of parameters
 * @return bool|int Returns true on success, affected rows, or false on failure
 */
function executeUpdate($conn, $query, $types = '', $params = [])
{
  $stmt = $conn->prepare($query);

  if (!$stmt) {
    error_log("Query Preparation Failed: " . $conn->error);
    return false;
  }

  // Bind parameters if provided
  if (!empty($types) && !empty($params)) {
    $stmt->bind_param($types, ...$params);
  }

  // Execute
  $success = $stmt->execute();

  if (!$success) {
    error_log("Query Execution Failed: " . $stmt->error);
    $stmt->close();
    return false;
  }

  $affected_rows = $stmt->affected_rows;
  $insert_id = $stmt->insert_id;
  $stmt->close();

  // Return insert ID for INSERT queries, affected rows otherwise
  return ($insert_id > 0) ? $insert_id : $affected_rows;
}

/**
 * Sanitize Input (Additional Layer)
 * While prepared statements prevent SQL injection,
 * this helps with XSS prevention in output
 * 
 * @param string $data Input data
 * @return string Sanitized data
 */
function sanitizeInput($data)
{
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
  return $data;
}

/**
 * Log Activity (Audit Trail)
 * 
 * @param mysqli $conn Database connection
 * @param int $user_id User ID performing action
 * @param string $action Action type (CREATE, UPDATE, DELETE, LOGIN, etc.)
 * @param string $table_name Table affected
 * @param int $record_id Record ID affected
 * @param string $description Action description
 */
function logActivity($conn, $user_id, $action, $table_name, $record_id, $description)
{
  $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';

  $query = "INSERT INTO activity_logs (user_id, action, table_name, record_id, description, ip_address) 
              VALUES (?, ?, ?, ?, ?, ?)";

  executeUpdate($conn, $query, 'ississ', [
    $user_id,
    $action,
    $table_name,
    $record_id,
    $description,
    $ip_address
  ]);
}

// Test connection on include (optional - comment out in production)
// $test_conn = getDatabaseConnection();
// if ($test_conn) {
//     error_log("Database connection successful");
//     closeDatabaseConnection($test_conn);
// }
