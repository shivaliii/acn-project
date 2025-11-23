# 🏢 Portal Corp - Employee Management System
## Advanced Computer Networks Project

A comprehensive, secure intranet-based employee management system implementing all 5 advanced modules with Apache Web Server configuration.

---

## 📋 Project Overview

**Theme:** Corporate Employee Management System  
**Domain:** `portal.corp` (Professional Intranet)  
**Database:** `office_db` (MySQL)  
**Platform:** XAMPP (Apache, MySQL, PHP)  
**Security:** Multi-layered (5 modules implemented)

---

## ✨ Features

### 🔐 Security Modules (All 5 Implemented)

| Module | Feature | Implementation |
|--------|---------|----------------|
| **Module 1** | Virtual Hosts | Professional domain `portal.corp` |
| **Module 2** | SSL/HTTPS | Encrypted connections |
| **Module 3** | Access Control | IP-based restrictions via .htaccess |
| **Module 4** | RBAC | Admin vs Staff permissions |
| **Module 5** | SQL Injection Prevention | Prepared statements throughout |

### 📊 Application Features

- ✅ **Dashboard:** Real-time statistics and overview
- ✅ **Employee Management:** Full CRUD operations (Admin only)
- ✅ **Department Management:** Organize teams and structures
- ✅ **Search & Filter:** Find employees quickly
- ✅ **Export Data:** CSV export functionality
- ✅ **Activity Logging:** Audit trail for all actions
- ✅ **Session Management:** Secure login with timeout
- ✅ **Responsive Design:** Works on all devices

### 👥 User Roles

**Administrator:**
- Full access to all features
- Add, edit, delete employees
- Manage departments
- View all reports

**Staff:**
- Read-only access
- View employee directory
- View department information
- No modification rights

---

## 🚀 Quick Start Guide

### Prerequisites
- ✅ XAMPP installed on `C:\xampp`
- ✅ Administrator access to Windows
- ✅ VS Code or Notepad++ (as Administrator)
- ✅ Chrome or Edge browser

### Installation Steps

#### Step 1: Setup Files
```powershell
# Files are already in: C:\xampp\htdocs\ACN_PROJECT
```

#### Step 2: Configure Virtual Host (Module 1)

**A. Edit Hosts File:**
```
File: C:\Windows\System32\drivers\etc\hosts
Add: 127.0.0.1 portal.corp
```

**B. Enable Virtual Hosts:**
```
File: C:\xampp\apache\conf\httpd.conf
Uncomment: Include conf/extra/httpd-vhosts.conf
```

**C. Configure VHost:**
```
File: C:\xampp\apache\conf\extra\httpd-vhosts.conf
```
```apache
<VirtualHost *:80>
    DocumentRoot "C:/xampp/htdocs/ACN_PROJECT"
    ServerName portal.corp
    <Directory "C:/xampp/htdocs/ACN_PROJECT">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

#### Step 3: Enable SSL (Module 2)

**File:** `C:\xampp\apache\conf\httpd.conf`
```apache
# Uncomment these lines:
LoadModule ssl_module modules/mod_ssl.so
Include conf/extra/httpd-ssl.conf
```

**File:** `C:\xampp\apache\conf\extra\httpd-ssl.conf`
```apache
<VirtualHost *:443>
    DocumentRoot "C:/xampp/htdocs/ACN_PROJECT"
    ServerName portal.corp
    SSLEngine on
    SSLCertificateFile "conf/ssl.crt/server.crt"
    SSLCertificateKeyFile "conf/ssl.key/server.key"
    <Directory "C:/xampp/htdocs/ACN_PROJECT">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

#### Step 4: Create Database

**A. Open phpMyAdmin:**
```
URL: http://localhost/phpmyadmin
```

**B. Import Database:**
1. Click "New" → Name: `office_db`
2. Click "Import"
3. Choose file: `C:\xampp\htdocs\ACN_PROJECT\database\office_db.sql`
4. Click "Go"

#### Step 5: Restart Apache
1. Open XAMPP Control Panel
2. Stop Apache (if running)
3. Start Apache
4. Ensure MySQL is running

#### Step 6: Access Application
```
HTTP:  http://portal.corp
HTTPS: https://portal.corp
```

---

## 🔑 Default Login Credentials

### Administrator Account
```
Username: admin
Password: admin123
Role:     Admin (Full Access)
```

### Staff Account
```
Username: staff
Password: staff123
Role:     Staff (Read-Only)
```

---

## 📁 Project Structure

```
ACN_PROJECT/
├── admin/                          # Admin-only pages (Module 4)
│   ├── add_employee.php           # Add new employee
│   ├── edit_employee.php          # Edit employee
│   ├── delete_employee.php        # Delete employee
│   ├── manage_employees.php       # Employee management
│   └── manage_departments.php     # Department management
│
├── assets/
│   ├── css/
│   │   └── style.css              # Main stylesheet
│   └── js/
│       └── script.js              # Client-side scripts
│
├── config/
│   └── db_config.php              # Database connection (Module 5)
│
├── database/
│   └── office_db.sql              # Database schema & sample data
│
├── includes/
│   ├── auth_session.php           # RBAC logic (Module 4)
│   ├── header.php                 # Common header
│   └── footer.php                 # Common footer
│
├── .htaccess                      # Access control (Module 3)
├── index.php                      # Landing page
├── login.php                      # Authentication
├── logout.php                     # Session destroy
├── dashboard.php                  # Main dashboard
├── employees.php                  # View employees
├── departments.php                # View departments
│
├── SETUP_INSTRUCTIONS.md          # Detailed setup guide
├── APACHE_CONFIGURATION.md        # Apache config explanation
└── README.md                      # This file
```

---

## 🔧 Apache Configuration Summary

### Virtual Host (HTTP - Port 80)
```apache
<VirtualHost *:80>
    DocumentRoot "C:/xampp/htdocs/ACN_PROJECT"
    ServerName portal.corp
    <Directory "C:/xampp/htdocs/ACN_PROJECT">
        AllowOverride All          # Enable .htaccess
        Require all granted        # Allow access
        Options -Indexes           # Disable directory listing
    </Directory>
</VirtualHost>
```

### Virtual Host (HTTPS - Port 443)
```apache
<VirtualHost *:443>
    DocumentRoot "C:/xampp/htdocs/ACN_PROJECT"
    ServerName portal.corp
    SSLEngine on                   # Enable SSL
    SSLCertificateFile "conf/ssl.crt/server.crt"
    SSLCertificateKeyFile "conf/ssl.key/server.key"
    <Directory "C:/xampp/htdocs/ACN_PROJECT">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

### .htaccess (Module 3)
```apache
# Disable directory browsing
Options -Indexes

# Protect sensitive files
<FilesMatch "^(config|auth_session|db_config)\.php$">
    Require all denied
</FilesMatch>

# IP-based access control (uncomment to activate)
# Require ip 127.0.0.1
# Require ip 192.168.1.0/24
```

---

## 🗄️ Database Schema

### Tables

**1. users** - Authentication (Module 4)
- user_id, username, password, email, full_name, role, status

**2. employees** - Employee records
- emp_id, emp_code, first_name, last_name, email, phone, dept_id, position, salary, hire_date, status

**3. departments** - Department structure
- dept_id, dept_name, dept_head, location

**4. activity_logs** - Audit trail
- log_id, user_id, action, table_name, record_id, description, ip_address

---

## 🔒 Security Implementation

### Module 1: Virtual Hosts
✅ Professional domain `portal.corp`  
✅ Clean URLs without localhost  
✅ Proper DNS resolution via hosts file  

### Module 2: SSL/HTTPS
✅ Encrypted data transmission  
✅ Self-signed certificate (dev) / CA certificate (prod)  
✅ TLS 1.2+ support  

### Module 3: Access Control
✅ IP-based restrictions via .htaccess  
✅ Directory browsing disabled  
✅ Config file protection  
✅ Security headers (X-Frame-Options, etc.)  

### Module 4: RBAC
✅ Role-based access control (Admin/Staff)  
✅ Session management with timeout  
✅ Protected admin pages  
✅ Login/logout functionality  

### Module 5: SQL Injection Prevention
✅ Prepared statements throughout  
✅ Parameter binding (mysqli)  
✅ Input sanitization  
✅ No direct SQL concatenation  

---

## 📊 Module Implementation Details

### Module 4: RBAC Example
```php
// Check if user is logged in
checkLogin();

// Check if user is admin (for admin pages)
checkAdmin();

// Conditional rendering based on role
if (isAdmin()) {
    // Show admin controls
}
```

### Module 5: Prepared Statement Example
```php
// BAD (Vulnerable to SQL Injection)
$query = "SELECT * FROM users WHERE username = '$username'";

// GOOD (Secure with Prepared Statement)
$query = "SELECT * FROM users WHERE username = ?";
$result = executeQuery($conn, $query, 's', [$username]);
```

---

## 🧪 Testing the Application

### Test 1: Virtual Host
```
URL: http://portal.corp
Expected: Landing page loads
```

### Test 2: HTTPS
```
URL: https://portal.corp
Expected: SSL warning → Accept → Encrypted connection
```

### Test 3: Login as Admin
```
Username: admin
Password: admin123
Expected: Dashboard with admin controls
```

### Test 4: Login as Staff
```
Username: staff
Password: staff123
Expected: Dashboard with read-only access
```

### Test 5: RBAC Protection
```
1. Login as staff
2. Try accessing: http://portal.corp/admin/manage_employees.php
Expected: "Access Denied" message
```

### Test 6: Directory Browsing
```
URL: http://portal.corp/admin/
Expected: 403 Forbidden (if no index.php)
```

### Test 7: Config Protection
```
URL: http://portal.corp/config/db_config.php
Expected: 403 Forbidden
```

---

## 🐛 Troubleshooting

### Issue: Cannot access portal.corp

**Solution:**
1. Check hosts file: `C:\Windows\System32\drivers\etc\hosts`
2. Verify line exists: `127.0.0.1 portal.corp`
3. Clear DNS cache: `ipconfig /flushdns`
4. Restart browser

### Issue: 403 Forbidden Error

**Solution:**
1. Check `AllowOverride All` in httpd-vhosts.conf
2. Verify `Require all granted` in Directory block
3. Check .htaccess IP restrictions
4. Restart Apache

### Issue: Database Connection Error

**Solution:**
1. Ensure MySQL is running in XAMPP
2. Verify database `office_db` exists
3. Check credentials in `config/db_config.php`
4. Import SQL file if database is empty

### Issue: SSL Certificate Warning

**Solution:**
- Normal for self-signed certificates in development
- Click "Advanced" → "Proceed to portal.corp"
- For production, use CA-signed certificate

---

## 📚 Documentation Files

- **SETUP_INSTRUCTIONS.md** - Complete setup guide with all 5 modules
- **APACHE_CONFIGURATION.md** - Detailed Apache configuration explanations
- **README.md** - This file (project overview)

---

## 🎯 Learning Objectives Achieved

✅ **Virtual Host Configuration** - Professional intranet domain  
✅ **SSL/HTTPS Implementation** - Encrypted communications  
✅ **Access Control** - IP-based restrictions  
✅ **Role-Based Access Control** - Admin vs Staff permissions  
✅ **SQL Injection Prevention** - Prepared statements  
✅ **Database Design** - Normalized schema with relationships  
✅ **Session Management** - Secure authentication  
✅ **Audit Logging** - Activity tracking  
✅ **Apache Configuration** - Complete understanding  
✅ **Security Best Practices** - Multi-layered defense  

---

## 🔮 Future Enhancements

- [ ] Email notifications
- [ ] Password reset functionality
- [ ] File upload for employee photos
- [ ] Advanced reporting and analytics
- [ ] API endpoints for mobile apps
- [ ] Two-factor authentication (2FA)
- [ ] LDAP/Active Directory integration
- [ ] Employee self-service portal

---

## 📄 License

Educational project for Advanced Computer Networks course.

---

## 👨‍💻 Developer Notes

**Project Date:** November 23, 2025  
**Course:** Advanced Computer Networks  
**Focus:** Secure Intranet Development with Apache

---

## 🎓 Key Takeaways

1. **Virtual Hosts** enable multiple sites on one server
2. **SSL/HTTPS** protects data in transit
3. **.htaccess** provides flexible access control
4. **RBAC** limits actions based on user roles
5. **Prepared Statements** prevent SQL injection attacks
6. **Apache Configuration** is powerful and flexible
7. **Security Layers** work together for defense in depth

---

## 📞 Support

For issues or questions:
1. Check SETUP_INSTRUCTIONS.md
2. Review APACHE_CONFIGURATION.md
3. Check Apache error logs: `C:\xampp\apache\logs\`
4. Verify all modules are configured correctly

---

**🎉 Congratulations! You've successfully implemented a secure, enterprise-grade intranet system with all 5 advanced modules!**
