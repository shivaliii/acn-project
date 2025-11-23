# Apache Web Server Configuration Guide
# Employee Management System - Portal Corp

## Complete Apache Configuration for ACN_PROJECT

This document explains all Apache Web Server configurations required for the Employee Management Intranet System.

---

## Table of Contents
1. [Virtual Host Configuration (Module 1)](#module-1-virtual-host)
2. [SSL/HTTPS Configuration (Module 2)](#module-2-ssl-https)
3. [Directory Permissions](#directory-permissions)
4. [.htaccess Configuration (Module 3)](#module-3-htaccess)
5. [PHP Configuration](#php-configuration)
6. [Troubleshooting](#troubleshooting)

---

## Module 1: Virtual Host Configuration

### Purpose
Replace `localhost` with professional domain `portal.corp` for intranet access.

### Step 1: Edit Windows Hosts File

**File Location:** `C:\Windows\System32\drivers\etc\hosts`

**Action:** Open as Administrator (Notepad++, VS Code, or Notepad)

**Add this line at the bottom:**
```
127.0.0.1       portal.corp
```

**Explanation:**
- Maps domain `portal.corp` to localhost IP `127.0.0.1`
- Allows browser to resolve `portal.corp` to your local machine
- Must be done with Administrator privileges

---

### Step 2: Enable Virtual Hosts in Apache

**File:** `C:\xampp\apache\conf\httpd.conf`

**Find (around line 480):**
```apache
#Include conf/extra/httpd-vhosts.conf
```

**Change to (remove #):**
```apache
Include conf/extra/httpd-vhosts.conf
```

**Explanation:**
- `Include` directive loads additional configuration files
- `httpd-vhosts.conf` contains virtual host definitions
- Uncommenting enables virtual host functionality

---

### Step 3: Configure Virtual Host

**File:** `C:\xampp\apache\conf\extra\httpd-vhosts.conf`

**Remove all dummy examples and add:**
```apache
<VirtualHost *:80>
    DocumentRoot "C:/xampp/htdocs/ACN_PROJECT"
    ServerName portal.corp
    
    <Directory "C:/xampp/htdocs/ACN_PROJECT">
        AllowOverride All
        Require all granted
        Options -Indexes +FollowSymLinks
    </Directory>
    
    ErrorLog "logs/portal-corp-error.log"
    CustomLog "logs/portal-corp-access.log" common
</VirtualHost>
```

**Configuration Breakdown:**

1. **`<VirtualHost *:80>`**
   - Creates virtual host listening on port 80 (HTTP)
   - `*` means all network interfaces
   - `80` is standard HTTP port

2. **`DocumentRoot "C:/xampp/htdocs/ACN_PROJECT"`**
   - Root directory for website files
   - Use forward slashes (/) even on Windows
   - Must be absolute path

3. **`ServerName portal.corp`**
   - Domain name that triggers this virtual host
   - Must match entry in hosts file
   - Apache routes requests to this VHost when domain matches

4. **`<Directory>` Block**
   - Defines permissions for specific directory
   - Contains security and access control directives

5. **`AllowOverride All`**
   - Allows .htaccess files to override server config
   - Essential for Module 3 (Access Control)
   - Options: None, All, AuthConfig, FileInfo, Indexes, Limit

6. **`Require all granted`**
   - Apache 2.4+ syntax for access control
   - Grants access to all IP addresses
   - Alternative: `Require ip 127.0.0.1` (localhost only)

7. **`Options -Indexes +FollowSymLinks`**
   - `-Indexes`: Disables directory listing (security)
   - `+FollowSymLinks`: Allows symbolic links

8. **`ErrorLog` and `CustomLog`**
   - Logs errors and access to separate files
   - Located in `C:\xampp\apache\logs\`
   - Useful for debugging and monitoring

---

### Verification:
1. Restart Apache from XAMPP Control Panel
2. Open browser: `http://portal.corp`
3. Should load your intranet site

---

## Module 2: SSL/HTTPS Configuration

### Purpose
Encrypt all data transmitted between server and client.

### Step 1: Enable SSL Module

**File:** `C:\xampp\apache\conf\httpd.conf`

**Find and uncomment (remove #):**
```apache
LoadModule ssl_module modules/mod_ssl.so
Include conf/extra/httpd-ssl.conf
```

**Explanation:**
- `LoadModule` loads the SSL/TLS encryption module
- `Include` loads SSL configuration file
- Required for HTTPS support

---

### Step 2: Configure SSL Virtual Host

**File:** `C:\xampp\apache\conf\extra\httpd-ssl.conf`

**Find the `<VirtualHost _default_:443>` block and replace with:**
```apache
<VirtualHost *:443>
    DocumentRoot "C:/xampp/htdocs/ACN_PROJECT"
    ServerName portal.corp:443
    ServerAdmin admin@portal.corp
    
    # SSL Engine
    SSLEngine on
    
    # SSL Certificate Files
    SSLCertificateFile "conf/ssl.crt/server.crt"
    SSLCertificateKeyFile "conf/ssl.key/server.key"
    
    # Directory Permissions
    <Directory "C:/xampp/htdocs/ACN_PROJECT">
        AllowOverride All
        Require all granted
        Options -Indexes +FollowSymLinks
    </Directory>
    
    # SSL Protocol and Cipher Configuration
    SSLProtocol all -SSLv3 -TLSv1 -TLSv1.1
    SSLCipherSuite HIGH:MEDIUM:!aNULL:!MD5:!SEED:!IDEA
    
    # Logs
    ErrorLog "logs/portal-corp-ssl-error.log"
    CustomLog "logs/portal-corp-ssl-access.log" combined
</VirtualHost>
```

**Configuration Breakdown:**

1. **`<VirtualHost *:443>`**
   - Port 443 is standard HTTPS port
   - Listens for encrypted connections

2. **`SSLEngine on`**
   - Enables SSL/TLS encryption
   - Must be set for HTTPS virtual hosts

3. **`SSLCertificateFile`**
   - Path to SSL certificate (.crt file)
   - XAMPP includes self-signed certificate by default
   - For production, use proper CA-signed certificate

4. **`SSLCertificateKeyFile`**
   - Path to private key (.key file)
   - Must match certificate
   - Keep this file secure!

5. **`SSLProtocol all -SSLv3 -TLSv1 -TLSv1.1`**
   - Enables all protocols except vulnerable ones
   - `-SSLv3`: Disables SSLv3 (vulnerable to POODLE)
   - `-TLSv1, -TLSv1.1`: Disables old TLS versions
   - Keeps TLS 1.2 and 1.3 (secure)

6. **`SSLCipherSuite`**
   - Specifies allowed encryption algorithms
   - `HIGH:MEDIUM`: Strong encryption only
   - `!aNULL`: Exclude anonymous authentication
   - `!MD5`: Exclude MD5 hash (weak)

---

### Step 3: Force HTTPS (Optional)

**Add to .htaccess:**
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteCond %{HTTPS} off
    RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
</IfModule>
```

**Explanation:**
- Automatically redirects HTTP to HTTPS
- `RewriteCond %{HTTPS} off`: Only if not already HTTPS
- `R=301`: Permanent redirect (SEO-friendly)
- `[L]`: Last rule (stop processing)

---

### Verification:
1. Restart Apache
2. Visit: `https://portal.corp`
3. Accept security warning (self-signed certificate)
4. Browser shows 🔒 padlock icon

---

## Directory Permissions

### AllowOverride Directive

**Syntax:**
```apache
AllowOverride All|None|AuthConfig|FileInfo|Indexes|Limit
```

**Options:**
- `All`: .htaccess can override all settings
- `None`: .htaccess files ignored (performance boost)
- `AuthConfig`: Allow authentication directives
- `FileInfo`: Allow file-type directives
- `Indexes`: Allow directory indexing control
- `Limit`: Allow access control directives

**Our Configuration:**
```apache
AllowOverride All
```

**Why:** Enables Module 3 (Access Control via .htaccess)

---

### Require Directive (Access Control)

**Syntax:**
```apache
Require all granted|denied
Require ip [IP addresses]
Require host [domain names]
```

**Examples:**

**1. Allow All:**
```apache
Require all granted
```

**2. Deny All:**
```apache
Require all denied
```

**3. Allow Specific IPs:**
```apache
Require ip 127.0.0.1
Require ip 192.168.1.0/24
Require ip 192.168.1.100
```

**4. Allow Specific Hosts:**
```apache
Require host example.com
```

**5. Multiple Conditions:**
```apache
<RequireAll>
    Require all granted
    Require not ip 192.168.1.50
</RequireAll>
```

---

## Module 3: .htaccess Configuration

**File:** `C:\xampp\htdocs\ACN_PROJECT\.htaccess`

**Our Configuration:**
```apache
# Disable Directory Browsing
Options -Indexes

# Block access to sensitive files
<FilesMatch "^(config|auth_session|db_config)\.php$">
    Require all denied
</FilesMatch>

# Protect database folder
<Files "office_db.sql">
    Require all denied
</Files>

# IP-based Access Control
Require all granted

# Example IP Restrictions (uncomment to activate):
# Require ip 127.0.0.1
# Require ip 192.168.1.0/24

# Security Headers
<IfModule mod_headers.c>
    Header set X-Frame-Options "SAMEORIGIN"
    Header set X-Content-Type-Options "nosniff"
    Header set X-XSS-Protection "1; mode=block"
</IfModule>
```

**Directive Explanations:**

1. **`Options -Indexes`**
   - Disables directory listing
   - Returns 403 Forbidden if index.php missing
   - Security best practice

2. **`<FilesMatch>` Block**
   - Regex pattern matching for files
   - Blocks direct access to config files
   - Prevents source code exposure

3. **`Require ip`**
   - IP-based access restriction
   - Supports CIDR notation (192.168.1.0/24)
   - Implements intranet-only access

4. **Security Headers**
   - `X-Frame-Options`: Prevents clickjacking
   - `X-Content-Type-Options`: Prevents MIME sniffing
   - `X-XSS-Protection`: Enables XSS filter

---

## PHP Configuration

### Recommended php.ini Settings

**File:** `C:\xampp\php\php.ini`

**Security Settings:**
```ini
; Hide PHP version
expose_php = Off

; Disable dangerous functions
disable_functions = exec,passthru,shell_exec,system,proc_open,popen,curl_exec,curl_multi_exec,parse_ini_file,show_source

; Error reporting (development)
display_errors = On
error_reporting = E_ALL

; Error reporting (production)
; display_errors = Off
; error_reporting = E_ALL & ~E_DEPRECATED & ~E_STRICT
; log_errors = On
; error_log = C:\xampp\php\logs\php_error.log

; Session security
session.cookie_httponly = 1
session.use_only_cookies = 1
session.cookie_secure = 0  ; Set to 1 if using HTTPS only

; File upload limits
upload_max_filesize = 10M
post_max_size = 10M
max_execution_time = 300
```

---

## Module-by-Module Summary

### Module 1: Virtual Hosts
✅ **Files Modified:**
- `C:\Windows\System32\drivers\etc\hosts`
- `C:\xampp\apache\conf\httpd.conf`
- `C:\xampp\apache\conf\extra\httpd-vhosts.conf`

✅ **Result:** Access site via `http://portal.corp`

---

### Module 2: SSL/HTTPS
✅ **Files Modified:**
- `C:\xampp\apache\conf\httpd.conf`
- `C:\xampp\apache\conf\extra\httpd-ssl.conf`

✅ **Result:** Encrypted HTTPS access via `https://portal.corp`

---

### Module 3: Access Control
✅ **Files Created:**
- `C:\xampp\htdocs\ACN_PROJECT\.htaccess`

✅ **Result:** IP-based restrictions, security headers, file protection

---

### Module 4: RBAC
✅ **Implemented in:** PHP code (auth_session.php)

✅ **Result:** Admin vs Staff permissions

---

### Module 5: SQL Injection Prevention
✅ **Implemented in:** PHP code (db_config.php, all queries)

✅ **Result:** Prepared statements throughout

---

## Troubleshooting

### Issue 1: "403 Forbidden" Error

**Cause:** Insufficient directory permissions

**Solution:**
```apache
<Directory "C:/xampp/htdocs/ACN_PROJECT">
    Require all granted
    AllowOverride All
</Directory>
```

---

### Issue 2: Cannot Access portal.corp

**Cause:** Hosts file not configured

**Solution:**
1. Edit `C:\Windows\System32\drivers\etc\hosts` as Admin
2. Add: `127.0.0.1 portal.corp`
3. Restart browser (clear DNS cache)

**Clear DNS Cache:**
```powershell
ipconfig /flushdns
```

---

### Issue 3: SSL Warning Won't Clear

**Cause:** Self-signed certificate

**Solution:**
- Normal for development
- Click "Advanced" → "Proceed to portal.corp"
- For production, use CA-signed certificate from Let's Encrypt, DigiCert, etc.

---

### Issue 4: .htaccess Not Working

**Cause:** AllowOverride not enabled

**Solution:**
```apache
<Directory "C:/xampp/htdocs/ACN_PROJECT">
    AllowOverride All
</Directory>
```

---

### Issue 5: Changes Not Taking Effect

**Solution:**
1. Stop Apache completely
2. Wait 5 seconds
3. Start Apache
4. Clear browser cache (Ctrl+Shift+Del)
5. Use Incognito/Private mode for testing

---

## Testing Your Configuration

### Test 1: Virtual Host
```
URL: http://portal.corp
Expected: Homepage loads
```

### Test 2: HTTPS
```
URL: https://portal.corp
Expected: SSL warning → Proceed → Encrypted connection
```

### Test 3: Directory Browsing Disabled
```
URL: http://portal.corp/admin/
Expected: 403 Forbidden (if no index.php)
```

### Test 4: Config File Protection
```
URL: http://portal.corp/config/db_config.php
Expected: 403 Forbidden
```

### Test 5: IP Restriction (if enabled)
```
Access from different device
Expected: 403 Forbidden
```

---

## Apache Log Files

**Location:** `C:\xampp\apache\logs\`

**Files:**
- `portal-corp-error.log` - HTTP errors
- `portal-corp-access.log` - HTTP access logs
- `portal-corp-ssl-error.log` - HTTPS errors
- `portal-corp-ssl-access.log` - HTTPS access logs

**View Logs:**
```powershell
Get-Content C:\xampp\apache\logs\portal-corp-error.log -Tail 50
```

---

## Security Best Practices

✅ Always use HTTPS in production
✅ Keep Apache and PHP updated
✅ Use strong SSL certificates (not self-signed)
✅ Enable IP restrictions for sensitive areas
✅ Disable directory browsing
✅ Protect configuration files
✅ Monitor error logs regularly
✅ Use prepared statements (Module 5)
✅ Implement RBAC (Module 4)
✅ Set secure session cookies
✅ Enable security headers

---

## Conclusion

This configuration provides:
- ✅ Professional intranet domain
- ✅ SSL/HTTPS encryption
- ✅ IP-based access control
- ✅ Role-based permissions
- ✅ SQL injection prevention
- ✅ Comprehensive security

**All 5 modules successfully implemented!**
