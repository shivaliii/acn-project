-- ========================================
-- Employee Management System Database
-- Database: office_db
-- ========================================

-- Create Database
CREATE DATABASE
IF NOT EXISTS office_db;
USE office_db;

-- ========================================
-- Table 1: departments
-- ========================================
CREATE TABLE departments
(
  dept_id INT
  AUTO_INCREMENT PRIMARY KEY,
    dept_name VARCHAR
  (100) NOT NULL UNIQUE,
    dept_head VARCHAR
  (100),
    location VARCHAR
  (100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

  -- ========================================
  -- Table 2: users (Authentication)
  -- ========================================
  CREATE TABLE users
  (
    user_id INT
    AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR
    (50) NOT NULL UNIQUE,
    password VARCHAR
    (255) NOT NULL,
    email VARCHAR
    (100) NOT NULL UNIQUE,
    full_name VARCHAR
    (100) NOT NULL,
    role ENUM
    ('admin', 'staff') NOT NULL DEFAULT 'staff',
    status ENUM
    ('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    -- ========================================
    -- Table 3: employees
    -- ========================================
    CREATE TABLE employees
    (
      emp_id INT
      AUTO_INCREMENT PRIMARY KEY,
    emp_code VARCHAR
      (20) NOT NULL UNIQUE,
    first_name VARCHAR
      (50) NOT NULL,
    last_name VARCHAR
      (50) NOT NULL,
    email VARCHAR
      (100) NOT NULL UNIQUE,
    phone VARCHAR
      (20),
    dept_id INT,
    position VARCHAR
      (100),
    salary DECIMAL
      (10, 2),
    hire_date DATE NOT NULL,
    status ENUM
      ('active', 'inactive', 'terminated') DEFAULT 'active',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON
      UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY
      (dept_id) REFERENCES departments
      (dept_id) ON
      DELETE
      SET NULL
      ,
    FOREIGN KEY
      (created_by) REFERENCES users
      (user_id) ON
      DELETE
      SET NULL
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

      -- ========================================
      -- Table 4: activity_logs (Audit Trail)
      -- ========================================
      CREATE TABLE activity_logs
      (
        log_id INT
        AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR
        (50) NOT NULL,
    table_name VARCHAR
        (50),
    record_id INT,
    description TEXT,
    ip_address VARCHAR
        (45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY
        (user_id) REFERENCES users
        (user_id) ON
        DELETE
        SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

        -- ========================================
        -- Insert Sample Departments
        -- ========================================
        INSERT INTO departments
          (dept_name, dept_head, location)
        VALUES
          ('Human Resources', 'Sarah Johnson', 'Building A - Floor 2'),
          ('Information Technology', 'Michael Chen', 'Building B - Floor 3'),
          ('Finance', 'Robert Williams', 'Building A - Floor 4'),
          ('Marketing', 'Emily Davis', 'Building C - Floor 1'),
          ('Operations', 'David Brown', 'Building B - Floor 2'),
          ('Sales', 'Jessica Martinez', 'Building C - Floor 2');

        -- ========================================
        -- Insert Default Users
        -- Password: admin123 (hashed with PASSWORD_DEFAULT)
        -- Password: staff123 (hashed with PASSWORD_DEFAULT)
        -- ========================================
        INSERT INTO users
          (username, password, email, full_name, role, status)
        VALUES
          ('admin', '$2y$10$8K1p/a0dL3LKzVCNJ2xZPuH8J5F7mRqN9kLwI0eXpZMqRhJfO9yAC', 'admin@portal.corp', 'System Administrator', 'admin', 'active'),
          ('staff', '$2y$10$8K1p/a0dL3LKzVCNJ2xZPuH8J5F7mRqN9kLwI0eXpZMqRhJfO9yAC', 'staff@portal.corp', 'Staff User', 'staff', 'active');

        -- Note: To create proper password hashes, use this PHP code:
        -- echo password_hash('admin123', PASSWORD_DEFAULT);
        -- For now, these are placeholder hashes. The login.php will handle actual password verification.

        -- ========================================
        -- Insert Sample Employees
        -- ========================================
        INSERT INTO employees
          (emp_code, first_name, last_name, email, phone, dept_id, position, salary, hire_date, created_by)
        VALUES
          ('EMP001', 'John', 'Doe', 'john.doe@portal.corp', '+1-555-0101', 2, 'Senior Developer', 75000.00, '2023-01-15', 1),
          ('EMP002', 'Jane', 'Smith', 'jane.smith@portal.corp', '+1-555-0102', 1, 'HR Manager', 68000.00, '2023-02-20', 1),
          ('EMP003', 'Michael', 'Johnson', 'michael.j@portal.corp', '+1-555-0103', 3, 'Financial Analyst', 65000.00, '2023-03-10', 1),
          ('EMP004', 'Emily', 'Williams', 'emily.w@portal.corp', '+1-555-0104', 4, 'Marketing Coordinator', 55000.00, '2023-04-05', 1),
          ('EMP005', 'David', 'Brown', 'david.b@portal.corp', '+1-555-0105', 5, 'Operations Manager', 72000.00, '2023-05-12', 1),
          ('EMP006', 'Sarah', 'Davis', 'sarah.d@portal.corp', '+1-555-0106', 2, 'Junior Developer', 52000.00, '2023-06-18', 1),
          ('EMP007', 'Robert', 'Miller', 'robert.m@portal.corp', '+1-555-0107', 6, 'Sales Executive', 60000.00, '2023-07-22', 1),
          ('EMP008', 'Lisa', 'Wilson', 'lisa.w@portal.corp', '+1-555-0108', 1, 'HR Specialist', 58000.00, '2023-08-30', 1),
          ('EMP009', 'James', 'Moore', 'james.m@portal.corp', '+1-555-0109', 2, 'System Administrator', 70000.00, '2023-09-14', 1),
          ('EMP010', 'Jennifer', 'Taylor', 'jennifer.t@portal.corp', '+1-555-0110', 4, 'Content Writer', 48000.00, '2023-10-05', 1);

        -- ========================================
        -- Insert Sample Activity Logs
        -- ========================================
        INSERT INTO activity_logs
          (user_id, action, table_name, record_id, description, ip_address)
        VALUES
          (1, 'CREATE', 'employees', 1, 'Created employee John Doe', '127.0.0.1'),
          (1, 'CREATE', 'employees', 2, 'Created employee Jane Smith', '127.0.0.1'),
          (1, 'CREATE', 'departments', 1, 'Created department Human Resources', '127.0.0.1');

        -- ========================================
        -- Useful Views for Reporting
        -- ========================================
        CREATE VIEW employee_details
        AS
          SELECT
            e.emp_id,
            e.emp_code,
            CONCAT(e.first_name, ' ', e.last_name) AS full_name,
            e.email,
            e.phone,
            d.dept_name,
            e.position,
            e.salary,
            e.hire_date,
            e.status,
            DATEDIFF(CURDATE(), e.hire_date) AS days_employed
          FROM employees e
            LEFT JOIN departments d ON e.dept_id = d.dept_id;

        -- ========================================
        -- Indexes for Performance
        -- ========================================
        CREATE INDEX idx_emp_dept ON employees(dept_id);
        CREATE INDEX idx_emp_status ON employees(status);
        CREATE INDEX idx_user_role ON users(role);
        CREATE INDEX idx_log_user ON activity_logs(user_id);
        CREATE INDEX idx_log_date ON activity_logs(created_at);

        -- ========================================
        -- Grants (For Security)
        -- ========================================
        -- FLUSH PRIVILEGES;

        -- ========================================
        -- Database Setup Complete
        -- ========================================
        SELECT 'Database office_db created successfully!' AS Status;
