# Employee Management Intranet - Complete Setup Guide

## Theme: Corporate Employee Management System
A secure, role-based intranet portal for managing employees, departments, and organizational data.

---

## Phase 1: Global Prerequisites (Lab Environment)

### Required Software:
- ✅ **XAMPP** (Latest Version) installed on `C:\xampp`
- ✅ **Text Editor**: VS Code or Notepad++ (Run as Administrator)
- ✅ **Browser**: Chrome or Edge
- ✅ **Network**: Disconnect from VPNs; ensure local network access

---

## Module 1: Virtual Hosts Configuration

### Goal: Replace `localhost` with professional domain `http://portal.corp`

### Step 1: Edit Windows Hosts File
```
File Location: C:\Windows\System32\drivers\etc\hosts
Action: Open as Administrator
Add this line at the bottom:
```
```
127.0.0.1 portal.corp
```

### Step 2: Enable Virtual Hosts in Apache
```
File: C:\xampp\apache\conf\httpd.conf
Find this line (around line 480):
```
```apache
#Include conf/extra/httpd-vhosts.conf
```
**Remove the `#` to uncomment:**
```apache
Include conf/extra/httpd-vhosts.conf
```

### Step 3: Configure Virtual Host
```
File: C:\xampp\apache\conf\extra\httpd-vhosts.conf
Add at the end (remove any dummy examples):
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

### Verification:
1. Restart Apache from XAMPP Control Panel
2. Open browser and type: `http://portal.corp`
3. Should load your intranet (not Google search)

---

## Module 2: SSL/HTTPS Configuration

### Goal: Encrypt connections using HTTPS

### Step 1: Enable SSL Module
```
File: C:\xampp\apache\conf\httpd.conf
Find and uncomment (remove #):
```
```apache
LoadModule ssl_module modules/mod_ssl.so
Include conf/extra/httpd-ssl.conf
```

### Step 2: Configure SSL Virtual Host
```
File: C:\xampp\apache\conf\extra\httpd-ssl.conf
Find the <VirtualHost _default_:443> block and modify:
```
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

### Verification:
1. Restart Apache
2. Visit: `https://portal.corp`
3. You'll see "Not Secure" warning (self-signed certificate)
4. Click "Proceed" - HTTPS will work

---

## Module 3: Access Control (.htaccess)

### Goal: IP-based access restriction

### File: `.htaccess` (already created in project root)
```apache
# Disable Directory Browsing
Options -Indexes

# Block access to sensitive files
<FilesMatch "^(config|auth_session|db_config)\.php$">
    Require all denied
</FilesMatch>

# IP Restriction (customize as needed)
# Uncomment and add specific IPs to restrict access:
# Require ip 127.0.0.1
# Require ip 192.168.1.5
```

### Verification:
1. Try accessing from another device on same network
2. If IP restriction enabled, should see "403 Forbidden"

---

## Module 4: Database Setup

### Step 1: Create Database
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Click "New" to create database
3. Name: `office_db`
4. Collation: `utf8mb4_general_ci`
5. Click "Create"

### Step 2: Import Database Structure
1. Click on `office_db` database
2. Go to "Import" tab
3. Choose file: `database/office_db.sql`
4. Click "Go"

### Default Admin Account:
- **Username**: admin
- **Password**: admin123
- **Role**: admin

### Default Staff Account:
- **Username**: staff
- **Password**: staff123
- **Role**: staff

---

## Module 5: Role-Based Access Control (RBAC)

### Implemented Features:
✅ **Session Management**: `auth_session.php`
✅ **Login Protection**: All pages check authentication
✅ **Role Validation**: Admin vs Staff permissions
✅ **SQL Injection Prevention**: Prepared statements throughout

### Access Levels:
- **Admin**: Full access (CRUD operations on all data)
- **Staff**: Read-only access (view employees/departments)

---

## Apache Configuration Explanations

### 1. AllowOverride All
```apache
<Directory "C:/xampp/htdocs/ACN_PROJECT">
    AllowOverride All
</Directory>
```
**Purpose**: Allows `.htaccess` files to override server configuration
**Security**: Enables per-directory access control without modifying main config

### 2. Require all granted
```apache
Require all granted
```
**Purpose**: Allows all IP addresses to access (default)
**Alternative**: `Require ip 127.0.0.1` (restrict to localhost only)

### 3. DocumentRoot
```apache
DocumentRoot "C:/xampp/htdocs/ACN_PROJECT"
```
**Purpose**: Defines the root folder for this virtual host
**Note**: Use forward slashes (/) even on Windows

### 4. ServerName
```apache
ServerName portal.corp
```
**Purpose**: The domain name that triggers this virtual host
**Must match**: Entry in Windows hosts file

### 5. SSLEngine on
```apache
SSLEngine on
```
**Purpose**: Enables HTTPS encryption for this virtual host
**Requires**: SSL certificates (even self-signed for dev)

---

## Testing the Application

### 1. Access the Site:
- HTTP: `http://portal.corp`
- HTTPS: `https://portal.corp`

### 2. Login as Admin:
- Username: `admin`
- Password: `admin123`
- Test: Add/Edit/Delete employees

### 3. Login as Staff:
- Username: `staff`
- Password: `staff123`
- Test: Should only see view pages

### 4. Test Security:
- Try accessing admin pages while logged as staff
- Should see "Access Denied: Admins Only"

---

## Troubleshooting

### "403 Forbidden" Error:
- Check `AllowOverride All` in httpd.conf
- Verify directory permissions in Windows
- Check `.htaccess` IP restrictions

### "Cannot Access portal.corp":
- Verify hosts file entry: `127.0.0.1 portal.corp`
- Check httpd-vhosts.conf configuration
- Restart Apache completely (Stop → Start)

### Database Connection Error:
- Verify MySQL is running in XAMPP
- Check credentials in `config/db_config.php`
- Ensure database `office_db` exists

### SSL Warning Won't Go Away:
- Normal for self-signed certificates
- For production, purchase proper SSL certificate
- Click "Advanced" → "Proceed" to continue

---

## Project Structure
```
ACN_PROJECT/
├── config/
│   └── db_config.php          # Database connection
├── database/
│   └── office_db.sql          # Database schema & sample data
├── includes/
│   ├── auth_session.php       # RBAC logic (Module 4)
│   ├── header.php             # Common header
│   └── footer.php             # Common footer
├── assets/
│   ├── css/
│   │   └── style.css          # Styling
│   └── js/
│       └── script.js          # Client-side scripts
├── admin/
│   ├── manage_employees.php   # CRUD operations
│   ├── add_employee.php
│   ├── edit_employee.php
│   ├── delete_employee.php
│   └── manage_departments.php
├── .htaccess                  # Access control (Module 3)
├── index.php                  # Landing page
├── login.php                  # Authentication
├── dashboard.php              # Main dashboard
├── employees.php              # View employees
├── departments.php            # View departments
├── logout.php                 # Session destroy
└── SETUP_INSTRUCTIONS.md      # This file
```

---

## Security Features Implemented

✅ **Prepared Statements**: All database queries (Module 5)
✅ **Session Management**: Secure login/logout
✅ **RBAC**: Role-based page access (Module 4)
✅ **HTTPS Support**: Encrypted connections (Module 2)
✅ **IP Filtering**: .htaccess restrictions (Module 3)
✅ **Virtual Host**: Professional domain (Module 1)
✅ **Directory Browsing**: Disabled via .htaccess
✅ **Config Protection**: Blocked direct access to sensitive files

---

## Credits
**Project**: Advanced Computer Networks - Intranet Security Implementation
**Date**: November 23, 2025
**Theme**: Employee Management System
