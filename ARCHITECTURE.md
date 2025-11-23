# 🏗️ SYSTEM ARCHITECTURE & DATA FLOW

## Portal Corp - Employee Management System

---

## 📊 System Architecture Diagram

```
┌─────────────────────────────────────────────────────────────────┐
│                        USER'S BROWSER                           │
│                   http://portal.corp                            │
│                   https://portal.corp                           │
└────────────────────────┬────────────────────────────────────────┘
                         │
                         ↓
┌─────────────────────────────────────────────────────────────────┐
│                   MODULE 1: VIRTUAL HOST                        │
│              Windows Hosts File Resolution                      │
│         127.0.0.1 → portal.corp                                 │
└────────────────────────┬────────────────────────────────────────┘
                         │
                         ↓
┌─────────────────────────────────────────────────────────────────┐
│                  MODULE 2: SSL/HTTPS LAYER                      │
│              Apache SSL/TLS Encryption                          │
│    Port 80 (HTTP) │ Port 443 (HTTPS)                           │
└────────────────────────┬────────────────────────────────────────┘
                         │
                         ↓
┌─────────────────────────────────────────────────────────────────┐
│              MODULE 3: ACCESS CONTROL (.htaccess)               │
│  ┌──────────────┐ ┌──────────────┐ ┌──────────────┐           │
│  │ IP Filter    │ │ File Protect │ │ Dir Browsing │           │
│  │ 192.168.1.*  │ │ Config Files │ │   Disabled   │           │
│  └──────────────┘ └──────────────┘ └──────────────┘           │
└────────────────────────┬────────────────────────────────────────┘
                         │
                         ↓
┌─────────────────────────────────────────────────────────────────┐
│                   APACHE WEB SERVER                             │
│                 DocumentRoot: ACN_PROJECT                       │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │  PHP 7.x/8.x Processing Engine                           │  │
│  │  ┌────────────┐ ┌────────────┐ ┌────────────┐           │  │
│  │  │  index.php │ │ login.php  │ │ dashboard  │  ...      │  │
│  │  └────────────┘ └────────────┘ └────────────┘           │  │
│  └──────────────────────────────────────────────────────────┘  │
└────────────────────────┬────────────────────────────────────────┘
                         │
                         ↓
┌─────────────────────────────────────────────────────────────────┐
│            MODULE 4: RBAC (auth_session.php)                    │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │  Session Management                                       │  │
│  │  ┌──────────┐ ┌──────────┐ ┌──────────┐                 │  │
│  │  │ checkLogin│ │checkAdmin│ │checkStaff│                 │  │
│  │  └──────────┘ └──────────┘ └──────────┘                 │  │
│  │                                                           │  │
│  │  Role-Based Access Control                               │  │
│  │  ┌──────────────┐           ┌──────────────┐            │  │
│  │  │    ADMIN     │           │    STAFF     │            │  │
│  │  │  Full CRUD   │           │  Read-Only   │            │  │
│  │  └──────────────┘           └──────────────┘            │  │
│  └──────────────────────────────────────────────────────────┘  │
└────────────────────────┬────────────────────────────────────────┘
                         │
                         ↓
┌─────────────────────────────────────────────────────────────────┐
│          MODULE 5: DATABASE LAYER (db_config.php)               │
│              SQL Injection Prevention                           │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │  Prepared Statements (mysqli)                            │  │
│  │  ┌────────────┐ ┌────────────┐ ┌────────────┐           │  │
│  │  │executeQuery│ │executeUpdate│ │ logActivity│           │  │
│  │  │   SELECT   │ │INSERT/UPDATE│ │   Audit    │           │  │
│  │  └────────────┘ └────────────┘ └────────────┘           │  │
│  └──────────────────────────────────────────────────────────┘  │
└────────────────────────┬────────────────────────────────────────┘
                         │
                         ↓
┌─────────────────────────────────────────────────────────────────┐
│                    MySQL DATABASE                               │
│                   Database: office_db                           │
│  ┌──────────────┐ ┌──────────────┐ ┌──────────────┐           │
│  │    users     │ │  employees   │ │ departments  │           │
│  │  (Auth/RBAC) │ │  (Employee)  │ │(Organization)│           │
│  └──────────────┘ └──────────────┘ └──────────────┘           │
│  ┌──────────────┐                                              │
│  │activity_logs │                                              │
│  │ (Audit Trail)│                                              │
│  └──────────────┘                                              │
└─────────────────────────────────────────────────────────────────┘
```

---

## 🔄 Request Flow Diagram

### User Login Flow

```
1. USER enters http://portal.corp/login.php
   ↓
2. HOSTS FILE resolves portal.corp → 127.0.0.1
   ↓
3. APACHE receives request on Port 80
   ↓
4. VIRTUAL HOST matches ServerName: portal.corp
   ↓
5. .HTACCESS checks IP restrictions (Module 3)
   ↓ [ALLOWED]
6. PHP processes login.php
   ↓
7. User submits form (username/password)
   ↓
8. auth_session.php → authenticateUser()
   ↓
9. db_config.php → PREPARED STATEMENT (Module 5)
   Query: SELECT * FROM users WHERE username = ? AND status = 'active'
   ↓
10. MySQL returns user record
   ↓
11. Password verification (password_verify)
   ↓ [SUCCESS]
12. auth_session.php → createUserSession()
   Sets: $_SESSION['user_id'], $_SESSION['role'], etc.
   ↓
13. activity_logs INSERT (logActivity)
   ↓
14. REDIRECT to dashboard.php
```

---

### Admin Adding Employee Flow

```
1. ADMIN navigates to /admin/add_employee.php
   ↓
2. auth_session.php → checkAdmin() (Module 4)
   ↓ [IS ADMIN? YES]
3. Form displays with departments dropdown
   ↓
4. Admin fills form and submits
   ↓
5. PHP validates input data
   ↓
6. db_config.php → executeQuery() (Module 5)
   Check if emp_code exists: SELECT * FROM employees WHERE emp_code = ?
   ↓ [NOT EXISTS]
7. db_config.php → executeUpdate() (Module 5)
   INSERT INTO employees (...) VALUES (?, ?, ?, ...)
   ↓
8. MySQL inserts record → Returns insert_id
   ↓
9. logActivity() → INSERT into activity_logs
   ↓
10. Success message displayed
```

---

### Staff Accessing Admin Page (Access Denied)

```
1. STAFF navigates to /admin/manage_employees.php
   ↓
2. auth_session.php → checkAdmin() (Module 4)
   ↓
3. Check: $_SESSION['role'] === 'admin' ?
   ↓ [NO - Role is 'staff']
4. displayAccessDenied() function executes
   ↓
5. 403 Forbidden page shown
   ↓
6. "Access Denied: Admins Only" message
   ↓
7. Option to return to dashboard
```

---

## 🗄️ Database Relationships

```
┌──────────────────┐
│      users       │
│ ╔══════════════╗ │         ┌──────────────────┐
│ ║   user_id    ║ │────┐    │   departments    │
│ ╚══════════════╝ │    │    │ ╔══════════════╗ │
│   username       │    │    │ ║   dept_id    ║ │
│   password       │    │    │ ╚══════════════╝ │
│   role (RBAC)    │    │    │   dept_name      │
│   status         │    │    │   dept_head      │
└──────────────────┘    │    │   location       │
         │              │    └──────────────────┘
         │              │             │
         │              │             │ Foreign Key
         │              │             ↓
         │              │    ┌──────────────────┐
         │              │    │    employees     │
         │              └───→│   created_by     │
         │                   │ ╔══════════════╗ │
         │                   │ ║   emp_id     ║ │
         │                   │ ╚══════════════╝ │
         │                   │   emp_code       │
         │                   │   first_name     │
         │                   │   last_name      │
         │                   │   dept_id (FK)   │
         │                   │   created_by(FK) │
         │                   └──────────────────┘
         │                            │
         │                            │
         ↓                            ↓
┌──────────────────┐         ┌──────────────────┐
│  activity_logs   │         │  Audit Trail     │
│ ╔══════════════╗ │         │  All Actions     │
│ ║   log_id     ║ │         │  Recorded Here   │
│ ╚══════════════╝ │         └──────────────────┘
│   user_id (FK)   │
│   action         │
│   table_name     │
│   record_id      │
│   ip_address     │
└──────────────────┘
```

---

## 🔐 Security Layers

```
Layer 7: Application Security
┌─────────────────────────────────────────────┐
│ • Input Validation                          │
│ • Output Encoding (XSS Prevention)         │
│ • CSRF Tokens                               │
│ • Session Management                        │
└─────────────────────────────────────────────┘
                    ↓
Layer 6: Database Security (Module 5)
┌─────────────────────────────────────────────┐
│ • Prepared Statements                       │
│ • Parameter Binding                         │
│ • SQL Injection Prevention                  │
│ • Input Sanitization                        │
└─────────────────────────────────────────────┘
                    ↓
Layer 5: Access Control (Module 4)
┌─────────────────────────────────────────────┐
│ • Role-Based Access Control (RBAC)          │
│ • Session Validation                        │
│ • Page-Level Permissions                    │
│ • Function-Level Security                   │
└─────────────────────────────────────────────┘
                    ↓
Layer 4: File System Security (Module 3)
┌─────────────────────────────────────────────┐
│ • .htaccess IP Restrictions                 │
│ • Directory Browsing Disabled               │
│ • Config File Protection                    │
│ • Security Headers                          │
└─────────────────────────────────────────────┘
                    ↓
Layer 3: Transport Security (Module 2)
┌─────────────────────────────────────────────┐
│ • SSL/TLS Encryption (HTTPS)                │
│ • Certificate Validation                    │
│ • Secure Protocols (TLS 1.2+)               │
│ • Strong Cipher Suites                      │
└─────────────────────────────────────────────┘
                    ↓
Layer 2: Network Security (Module 1)
┌─────────────────────────────────────────────┐
│ • Virtual Host Isolation                    │
│ • Domain-Based Access                       │
│ • Port Configuration                        │
│ • Firewall Rules (External)                 │
└─────────────────────────────────────────────┘
                    ↓
Layer 1: Physical Security
┌─────────────────────────────────────────────┐
│ • Server Access Control                     │
│ • Intranet-Only Deployment                  │
│ • LAN Restrictions                          │
└─────────────────────────────────────────────┘
```

---

## 📂 File Structure & Dependencies

```
ACN_PROJECT/
│
├── 🌐 PUBLIC PAGES (No Auth Required)
│   ├── index.php                    [Landing Page]
│   └── login.php                    [Authentication]
│
├── 🔐 AUTHENTICATED PAGES (checkLogin)
│   ├── dashboard.php                [Statistics, Overview]
│   ├── employees.php                [View Employees]
│   ├── departments.php              [View Departments]
│   └── logout.php                   [Session Destroy]
│
├── ⚙️ ADMIN PAGES (checkAdmin - Module 4)
│   └── admin/
│       ├── manage_employees.php     [Employee List]
│       ├── add_employee.php         [Create Employee]
│       ├── edit_employee.php        [Update Employee]
│       ├── delete_employee.php      [Delete Employee]
│       └── manage_departments.php   [Department CRUD]
│
├── 🔧 CORE SYSTEM FILES
│   ├── config/
│   │   └── db_config.php            [Module 5: DB Connection]
│   │
│   └── includes/
│       ├── auth_session.php         [Module 4: RBAC Logic]
│       ├── header.php               [Common Header]
│       └── footer.php               [Common Footer]
│
├── 🎨 ASSETS
│   ├── css/style.css                [Styling]
│   └── js/script.js                 [Client Scripts]
│
├── 🗄️ DATABASE
│   └── database/office_db.sql       [Schema + Data]
│
├── 🛡️ SECURITY
│   └── .htaccess                    [Module 3: Access Control]
│
└── 📖 DOCUMENTATION
    ├── README.md
    ├── SETUP_INSTRUCTIONS.md
    ├── APACHE_CONFIGURATION.md
    ├── PROJECT_SUMMARY.md
    ├── QUICK_START.md
    └── ARCHITECTURE.md              [This File]
```

---

## 🔄 Data Flow Examples

### Example 1: View Employees Page

```
User Request: http://portal.corp/employees.php
│
├─→ auth_session.php: checkLogin()
│   └─→ Valid session? ✓
│
├─→ db_config.php: getDatabaseConnection()
│   └─→ mysqli connection established
│
├─→ employees.php: Build query
│   └─→ "SELECT e.*, d.dept_name FROM employees e 
│        LEFT JOIN departments d ON e.dept_id = d.dept_id"
│
├─→ db_config.php: executeQuery() [Module 5]
│   └─→ Prepared statement executed
│
├─→ MySQL: Returns result set
│
├─→ employees.php: Loop through results
│   └─→ HTML table generation
│
└─→ header.php + employees.php content + footer.php
    └─→ Rendered page returned to browser
```

---

### Example 2: Admin Deletes Employee

```
User Request: POST /admin/delete_employee.php?id=5
│
├─→ auth_session.php: checkAdmin() [Module 4]
│   ├─→ Check session exists? ✓
│   ├─→ Check role === 'admin'? ✓
│   └─→ Access GRANTED
│
├─→ delete_employee.php: Verify emp_id
│   └─→ $emp_id = intval($_GET['id'])
│
├─→ db_config.php: executeQuery() [Module 5]
│   └─→ SELECT * FROM employees WHERE emp_id = ?
│   └─→ Verify employee exists
│
├─→ User confirms deletion (POST request)
│
├─→ db_config.php: executeUpdate() [Module 5]
│   └─→ DELETE FROM employees WHERE emp_id = ?
│   └─→ Returns affected_rows
│
├─→ db_config.php: logActivity()
│   └─→ INSERT INTO activity_logs (...)
│   └─→ Records: "Deleted employee: John Doe"
│
└─→ Redirect to manage_employees.php?deleted=1
    └─→ Success message displayed
```

---

## 🎯 Module Integration

```
┌─────────────────────────────────────────────────────────┐
│                     USER REQUEST                        │
└────────────────────┬────────────────────────────────────┘
                     ↓
┌─────────────────────────────────────────────────────────┐
│  MODULE 1: Virtual Host (portal.corp resolution)        │
└────────────────────┬────────────────────────────────────┘
                     ↓
┌─────────────────────────────────────────────────────────┐
│  MODULE 2: SSL/HTTPS (Encryption if enabled)            │
└────────────────────┬────────────────────────────────────┘
                     ↓
┌─────────────────────────────────────────────────────────┐
│  MODULE 3: .htaccess (IP filter, file protection)       │
└────────────────────┬────────────────────────────────────┘
                     ↓
┌─────────────────────────────────────────────────────────┐
│           APACHE → PHP PROCESSING                       │
└────────────────────┬────────────────────────────────────┘
                     ↓
┌─────────────────────────────────────────────────────────┐
│  MODULE 4: RBAC Check (auth_session.php)                │
│  • checkLogin() - Is user authenticated?                │
│  • checkAdmin() - Is user admin?                        │
│  • checkStaff() - Is user staff?                        │
└────────────────────┬────────────────────────────────────┘
                     ↓ [AUTHORIZED]
┌─────────────────────────────────────────────────────────┐
│  MODULE 5: Database Operations (db_config.php)          │
│  • executeQuery() - Prepared SELECT                     │
│  • executeUpdate() - Prepared INSERT/UPDATE/DELETE      │
│  • All queries use parameter binding                    │
└────────────────────┬────────────────────────────────────┘
                     ↓
┌─────────────────────────────────────────────────────────┐
│              MYSQL DATABASE (office_db)                 │
└────────────────────┬────────────────────────────────────┘
                     ↓
┌─────────────────────────────────────────────────────────┐
│            RESPONSE SENT TO BROWSER                     │
└─────────────────────────────────────────────────────────┘
```

---

## 🏆 Security Checkpoints

Every request passes through:

1. ✅ **DNS Resolution** (Module 1)
2. ✅ **SSL/TLS Handshake** (Module 2 - if HTTPS)
3. ✅ **IP Verification** (Module 3 - .htaccess)
4. ✅ **File Protection** (Module 3 - .htaccess)
5. ✅ **Session Validation** (Module 4)
6. ✅ **Role Authorization** (Module 4)
7. ✅ **SQL Injection Prevention** (Module 5)
8. ✅ **Audit Logging** (All modules)

**Result:** Multi-layered security = Defense in Depth

---

## 📊 Performance Considerations

### Database Indexes
```sql
CREATE INDEX idx_emp_dept ON employees(dept_id);
CREATE INDEX idx_emp_status ON employees(status);
CREATE INDEX idx_user_role ON users(role);
```

### Connection Pool
- Single connection per request
- Connection reuse via getDatabaseConnection()
- Proper connection closing

### Caching (Future Enhancement)
- Session data cached in memory
- Query result caching
- Static asset caching

---

## 🎓 Conclusion

This architecture demonstrates:
- ✅ **Separation of Concerns** (MVC-like structure)
- ✅ **Security by Design** (Defense in Depth)
- ✅ **Scalability** (Modular architecture)
- ✅ **Maintainability** (Clear file organization)
- ✅ **Best Practices** (Prepared statements, RBAC)

**All 5 Modules Working Together for Maximum Security! 🏆**
