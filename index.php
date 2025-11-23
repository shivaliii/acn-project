<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Welcome - Portal Corp</title>
  <link rel="stylesheet" href="/assets/css/style.css">
  <style>
    .welcome-container {
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      text-align: center;
      padding: 20px;
    }

    .welcome-card {
      background: white;
      border-radius: 20px;
      padding: 60px;
      box-shadow: 0 10px 50px rgba(0, 0, 0, 0.2);
      max-width: 700px;
      animation: fadeIn 0.8s ease-out;
    }

    .welcome-icon {
      font-size: 100px;
      margin-bottom: 30px;
      animation: bounce 2s infinite;
    }

    @keyframes bounce {

      0%,
      100% {
        transform: translateY(0);
      }

      50% {
        transform: translateY(-20px);
      }
    }

    .welcome-card h1 {
      font-size: 42px;
      color: #667eea;
      margin-bottom: 20px;
    }

    .welcome-card p {
      font-size: 18px;
      color: #666;
      margin-bottom: 15px;
      line-height: 1.6;
    }

    .feature-list {
      text-align: left;
      margin: 30px 0;
      padding: 20px;
      background: #f8f9fa;
      border-radius: 10px;
    }

    .feature-list h3 {
      color: #667eea;
      margin-bottom: 15px;
    }

    .feature-list ul {
      list-style: none;
      padding: 0;
    }

    .feature-list li {
      padding: 8px 0;
      color: #555;
    }

    .feature-list li::before {
      content: "✓ ";
      color: #2ecc71;
      font-weight: bold;
      margin-right: 10px;
    }

    .btn-large {
      padding: 15px 40px;
      font-size: 18px;
      margin-top: 20px;
    }

    .info-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      margin: 30px 0;
    }

    .info-box {
      background: #f0f4ff;
      padding: 20px;
      border-radius: 10px;
      border-left: 4px solid #667eea;
    }

    .info-box h4 {
      color: #667eea;
      margin-bottom: 10px;
    }

    .info-box p {
      font-size: 14px;
      margin: 0;
    }
  </style>
</head>

<body>
  <div class="welcome-container">
    <div class="welcome-card">
      <div class="welcome-icon">🏢</div>
      <h1>Welcome to Portal Corp</h1>
      <p><strong>Employee Management System</strong></p>
      <p>A secure, enterprise-grade intranet solution for managing your organization's workforce.</p>

      <div class="feature-list">
        <h3>🔒 Security Features Implemented:</h3>
        <ul>
          <li><strong>Module 1:</strong> Virtual Host Configuration (portal.corp)</li>
          <li><strong>Module 2:</strong> SSL/HTTPS Encryption Support</li>
          <li><strong>Module 3:</strong> IP-Based Access Control (.htaccess)</li>
          <li><strong>Module 4:</strong> Role-Based Access Control (Admin/Staff)</li>
          <li><strong>Module 5:</strong> SQL Injection Prevention (Prepared Statements)</li>
        </ul>
      </div>

      <div class="info-grid">
        <div class="info-box">
          <h4>📊 Dashboard</h4>
          <p>Real-time statistics and overview</p>
        </div>
        <div class="info-box">
          <h4>👥 Employees</h4>
          <p>Complete employee database</p>
        </div>
        <div class="info-box">
          <h4>🏢 Departments</h4>
          <p>Organizational structure</p>
        </div>
        <div class="info-box">
          <h4>⚙️ Management</h4>
          <p>Admin CRUD operations</p>
        </div>
      </div>

      <a href="/login.php" class="btn btn-primary btn-large">
        🔐 Login to Portal
      </a>

      <div style="margin-top: 30px; padding-top: 20px; border-top: 2px solid #f0f0f0;">
        <p style="font-size: 14px; color: #888;">
          <strong>Test Accounts:</strong><br>
          Admin: username=<code>admin</code>, password=<code>admin123</code><br>
          Staff: username=<code>staff</code>, password=<code>staff123</code>
        </p>
      </div>

      <div style="margin-top: 20px;">
        <p style="font-size: 12px; color: #aaa;">
          Access URL: <code>http://portal.corp</code> or <code>https://portal.corp</code><br>
          Advanced Computer Networks Project - 2025
        </p>
      </div>
    </div>
  </div>
</body>

</html>
