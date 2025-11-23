# ⚡ QUICK START GUIDE - 5 Minutes Setup

## Portal Corp Employee Management System

---

## 🎯 Goal
Get your intranet running at `http://portal.corp` in 5 minutes!

---

## ✅ Prerequisites Check
- [ ] XAMPP installed on `C:\xampp`
- [ ] Administrator access
- [ ] Files in `C:\xampp\htdocs\ACN_PROJECT`

---

## 📝 5-Step Setup

### Step 1️⃣: Edit Hosts File (2 minutes)

**Windows + R** → Type: `notepad` → Right-click → **Run as Administrator**

**File** → **Open** → Navigate to:
```
C:\Windows\System32\drivers\etc\hosts
```

**Add this line at the bottom:**
```
127.0.0.1       portal.corp
```

**Save and close.**

---

### Step 2️⃣: Configure Apache Virtual Host (2 minutes)

**A. Enable Virtual Hosts**

Open: `C:\xampp\apache\conf\httpd.conf` (as Administrator)

**Find (around line 480):**
```apache
#Include conf/extra/httpd-vhosts.conf
```

**Change to (remove #):**
```apache
Include conf/extra/httpd-vhosts.conf
```

**Save.**

---

**B. Configure Portal Corp VHost**

Open: `C:\xampp\apache\conf\extra\httpd-vhosts.conf` (as Administrator)

**Delete all dummy examples and add:**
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

**Save.**

---

### Step 3️⃣: Create Database (1 minute)

1. **Start XAMPP** → Start **Apache** and **MySQL**

2. Open browser → Go to: `http://localhost/phpmyadmin`

3. Click **"New"** in left sidebar

4. Database name: `office_db`

5. Click **"Create"**

6. Click **"Import"** tab

7. Click **"Choose File"**

8. Select: `C:\xampp\htdocs\ACN_PROJECT\database\office_db.sql`

9. Click **"Go"** at bottom

10. Wait for "Import has been successfully finished" message ✅

---

### Step 4️⃣: Restart Apache (30 seconds)

**XAMPP Control Panel:**
1. Click **"Stop"** next to Apache
2. Wait 3 seconds
3. Click **"Start"** next to Apache
4. Ensure both **Apache** and **MySQL** show **green**

---

### Step 5️⃣: Access Your Intranet! (30 seconds)

Open browser and go to:
```
http://portal.corp
```

You should see the **Portal Corp welcome page**! 🎉

---

## 🔐 Login Credentials

Click **"Login to Portal"** and use:

### Administrator
```
Username: admin
Password: admin123
```

### Staff User
```
Username: staff
Password: staff123
```

---

## ✅ Verification Tests

### Test 1: Homepage
```
URL: http://portal.corp
✅ Shows welcome page
```

### Test 2: Login
```
Use: admin / admin123
✅ Redirects to dashboard
```

### Test 3: Dashboard
```
✅ Shows statistics
✅ Shows recent employees
✅ Shows department charts
```

### Test 4: Employee Directory
```
Click: "👥 Employees" in navigation
✅ Shows employee table
✅ Search works
```

### Test 5: Admin Access (as admin)
```
Click: "⚙️ Manage Employees"
✅ Can add/edit/delete employees
```

### Test 6: RBAC Test
```
1. Logout
2. Login as: staff / staff123
3. Try accessing: Admin pages
✅ Should show "Access Denied"
```

---

## 🎨 Optional: Enable HTTPS (Module 2)

### Step 1: Enable SSL Module

Open: `C:\xampp\apache\conf\httpd.conf`

**Find and uncomment (remove #):**
```apache
LoadModule ssl_module modules/mod_ssl.so
Include conf/extra/httpd-ssl.conf
```

---

### Step 2: Configure SSL Virtual Host

Open: `C:\xampp\apache\conf\extra\httpd-ssl.conf`

**Find `<VirtualHost _default_:443>` and replace with:**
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

---

### Step 3: Restart Apache

XAMPP Control Panel → Stop → Start Apache

---

### Step 4: Test HTTPS

```
URL: https://portal.corp
```

1. You'll see SSL warning (self-signed certificate)
2. Click **"Advanced"**
3. Click **"Proceed to portal.corp"**
4. ✅ Site loads with 🔒 icon

---

## 🐛 Common Issues

### Issue 1: "This site can't be reached"
**Fix:**
- Check hosts file: `127.0.0.1 portal.corp`
- Restart browser
- Clear DNS: Open PowerShell → `ipconfig /flushdns`

### Issue 2: "403 Forbidden"
**Fix:**
- Check `Require all granted` in httpd-vhosts.conf
- Check `AllowOverride All` in httpd-vhosts.conf
- Restart Apache

### Issue 3: Database Connection Failed
**Fix:**
- Ensure MySQL is running (green in XAMPP)
- Verify database `office_db` exists in phpMyAdmin
- Re-import database/office_db.sql

### Issue 4: Apache Won't Start
**Fix:**
- Check if port 80 is in use
- XAMPP → Config → Service and Port Settings
- Change port to 8080 if needed
- Or stop IIS/Skype using port 80

---

## 📂 Key Files Location

```
Project Root:      C:\xampp\htdocs\ACN_PROJECT
Database:          C:\xampp\htdocs\ACN_PROJECT\database\office_db.sql
Hosts File:        C:\Windows\System32\drivers\etc\hosts
Apache Config:     C:\xampp\apache\conf\httpd.conf
VHost Config:      C:\xampp\apache\conf\extra\httpd-vhosts.conf
SSL Config:        C:\xampp\apache\conf\extra\httpd-ssl.conf
phpMyAdmin:        http://localhost/phpmyadmin
```

---

## 🎯 What You Just Implemented

✅ **Module 1:** Virtual Hosts (`portal.corp` domain)  
✅ **Module 3:** Access Control (`.htaccess` already in place)  
✅ **Module 4:** RBAC (Admin/Staff roles working)  
✅ **Module 5:** SQL Injection Prevention (All queries secured)  
🔄 **Module 2:** SSL/HTTPS (Optional - follow steps above)

---

## 📖 Next Steps

1. ✅ **Explore the Dashboard** - See real-time statistics
2. ✅ **Add an Employee** - Login as admin → Add New Employee
3. ✅ **Test RBAC** - Login as staff → Try admin pages
4. ✅ **Search Employees** - Use search feature
5. ✅ **Export Data** - Try CSV export
6. ✅ **Read Documentation** - Check SETUP_INSTRUCTIONS.md for details

---

## 🎉 Success!

Your intranet is now running at:
```
🌐 http://portal.corp
🔒 https://portal.corp (if SSL enabled)
```

**Login with:**
- Admin: `admin` / `admin123`
- Staff: `staff` / `staff123`

---

## 📚 Full Documentation

For detailed explanations:
- **SETUP_INSTRUCTIONS.md** - Complete setup with all modules
- **APACHE_CONFIGURATION.md** - Apache config explanations
- **README.md** - Project overview
- **PROJECT_SUMMARY.md** - Implementation summary

---

## 🆘 Need Help?

1. Check logs: `C:\xampp\apache\logs\error.log`
2. Review SETUP_INSTRUCTIONS.md
3. Verify all steps completed
4. Restart computer if necessary

---

**⏱️ Total Setup Time: ~5 Minutes**
**✅ Status: Ready for Use!**

**Happy Developing! 🚀**
