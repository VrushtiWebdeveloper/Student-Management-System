<?php
require_once 'includes/config.php';

// Already logged in
if (isset($_SESSION['admin_id'])) {
    header("Location: pages/dashboard.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM admin WHERE username = '$username'";
    $result = mysqli_query($conn, $sql);

    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['admin_name'] = $row['username'];
            header("Location: pages/dashboard.php");
            exit();
        } else {
            $error = "Invalid username or password.";
        }
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SMS – Admin Login</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --navy: #1a2e4a;
    --teal: #0d7377;
    --teal2: #14a085;
    --light: #f0f6ff;
    --white: #ffffff;
  }

  body {
    min-height: 100vh;
    display: flex;
    font-family: 'DM Sans', sans-serif;
    background: linear-gradient(135deg, var(--navy) 0%, #0f4c6e 50%, var(--teal) 100%);
  }

  .left {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    color: white;
    padding: 40px;
    position: relative;
    overflow: hidden;
  }

  .left::before {
    content: '';
    position: absolute;
    width: 400px; height: 400px;
    border-radius: 50%;
    background: rgba(255,255,255,0.04);
    top: -100px; left: -100px;
  }
  .left::after {
    content: '';
    position: absolute;
    width: 300px; height: 300px;
    border-radius: 50%;
    background: rgba(255,255,255,0.04);
    bottom: -80px; right: -80px;
  }

  .brand-icon {
    width: 80px; height: 80px;
    background: rgba(255,255,255,0.15);
    border-radius: 20px;
    display: flex; align-items: center; justify-content: center;
    font-size: 36px;
    margin-bottom: 24px;
    backdrop-filter: blur(10px);
  }

  .brand-title {
    font-family: 'Playfair Display', serif;
    font-size: 36px;
    margin-bottom: 12px;
    text-align: center;
  }

  .brand-sub {
    font-size: 15px;
    opacity: 0.7;
    text-align: center;
    max-width: 280px;
    line-height: 1.6;
  }

  .stats {
    display: flex;
    gap: 32px;
    margin-top: 48px;
  }

  .stat { text-align: center; }
  .stat-num { font-size: 28px; font-weight: 700; }
  .stat-lbl { font-size: 12px; opacity: 0.6; margin-top: 4px; }

  .right {
    width: 460px;
    background: white;
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 60px 48px;
  }

  .login-title { font-size: 26px; font-weight: 700; color: var(--navy); margin-bottom: 6px; }
  .login-sub { font-size: 14px; color: #888; margin-bottom: 36px; }

  .form-group { margin-bottom: 20px; }
  label { display: block; font-size: 13px; font-weight: 600; color: var(--navy); margin-bottom: 6px; }

  input[type=text], input[type=password] {
    width: 100%;
    padding: 13px 16px;
    border: 2px solid #e8edf5;
    border-radius: 10px;
    font-size: 14px;
    font-family: inherit;
    transition: border-color 0.2s;
    outline: none;
    color: #333;
  }

  input[type=text]:focus, input[type=password]:focus {
    border-color: var(--teal);
  }

  .error-box {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #dc2626;
    padding: 12px 16px;
    border-radius: 8px;
    font-size: 13px;
    margin-bottom: 20px;
  }

  .btn-login {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, var(--navy), var(--teal));
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
    transition: opacity 0.2s, transform 0.1s;
    margin-top: 8px;
  }

  .btn-login:hover { opacity: 0.92; transform: translateY(-1px); }

  .hint {
    text-align: center;
    font-size: 12px;
    color: #aaa;
    margin-top: 24px;
  }

  .hint span { color: var(--teal); font-weight: 600; }

  @media (max-width: 768px) {
    .left { display: none; }
    .right { width: 100%; padding: 40px 24px; }
  }
</style>
</head>
<body>

<div class="left">
  <div class="brand-icon">🎓</div>
  <div class="brand-title">EduManage</div>
  <div class="brand-sub">Complete Student Management System for modern schools and institutions</div>
  <div class="stats">
    <div class="stat"><div class="stat-num">📚</div><div class="stat-lbl">Marks Tracking</div></div>
    <div class="stat"><div class="stat-num">📋</div><div class="stat-lbl">Attendance</div></div>
    <div class="stat"><div class="stat-num">📊</div><div class="stat-lbl">Reports</div></div>
  </div>
</div>

<div class="right">
  <div class="login-title">Welcome Back 👋</div>
  <div class="login-sub">Sign in to your admin dashboard</div>

  <?php if ($error): ?>
  <div class="error-box">⚠️ <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="form-group">
      <label>Username</label>
      <input type="text" name="username" placeholder="Enter your username" required
             value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
    </div>
    <div class="form-group">
      <label>Password</label>
      <input type="password" name="password" placeholder="Enter your password" required>
    </div>
    <button type="submit" class="btn-login">Sign In →</button>
  </form>

  <div class="hint">Default: username <span>admin</span> / password <span>admin123</span></div>
</div>

</body>
</html>
