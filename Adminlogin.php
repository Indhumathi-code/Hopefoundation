<?php
// =========================================
// admin_login.php — Secure Admin Login
// =========================================
session_start();
require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT id, username FROM admin_users WHERE username=? AND password=SHA2(?,256)");
    $stmt->bind_param('ss', $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        $_SESSION['admin_id']   = $admin['id'];
        $_SESSION['admin_name'] = $admin['username'];
        header('Location: Admindashboard.php');
        exit;
    } else {
        $error = 'Invalid username or password.';
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Admin Login — GiveHope</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Outfit',sans-serif;background:linear-gradient(135deg,#0F0A06,#2D1A08);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
.card{background:#fff;border-radius:24px;padding:48px 44px;width:100%;max-width:420px;box-shadow:0 40px 80px rgba(0,0,0,0.3)}
.logo{text-align:center;margin-bottom:32px}
.logo-icon{width:56px;height:56px;background:#00C896;border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:28px;margin:0 auto 12px}
.logo h2{font-size:22px;font-weight:700;color:#0F0A06}
.logo p{font-size:13px;color:#A0896E;margin-top:4px}
h3{font-size:18px;font-weight:700;color:#0F0A06;margin-bottom:24px;text-align:center}
.form-group{margin-bottom:18px}
label{display:block;font-size:13px;font-weight:600;color:#5C4A35;margin-bottom:7px}
input{width:100%;padding:13px 16px;border:1.5px solid #EEE5DA;border-radius:12px;font-family:'Outfit',sans-serif;font-size:14px;outline:none;transition:all 0.2s;background:#FDFAF6}
input:focus{border-color:#00C896;background:#fff;box-shadow:0 0 0 4px rgba(249,115,22,0.08)}
.error{background:#FFF0F0;border:1px solid #FECACA;color:#DC2626;padding:12px 16px;border-radius:10px;font-size:13px;margin-bottom:18px;display:flex;align-items:center;gap:8px}
.btn{width:100%;background:#00C896;color:#fff;padding:14px;border:none;border-radius:12px;font-family:'Outfit',sans-serif;font-size:15px;font-weight:700;cursor:pointer;transition:all 0.25s;margin-top:8px}
.btn:hover{background:#00A87A;transform:translateY(-1px);box-shadow:0 8px 24px rgba(249,115,22,0.35)}
.hint{text-align:center;color:#A0896E;font-size:12px;margin-top:20px}
.hint strong{color:#00C896}
</style>
</head>
<body>
<div class="card">
  <div class="logo">
    <div class="logo-icon">💛</div>
    <h2>Hope Foundation</h2>
    <p>Admin Portal</p>
  </div>
  <h3>🔐 Sign In</h3>
  <?php if($error): ?>
  <div class="error">❌ <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  <form method="POST">
    <div class="form-group">
      <label>Username</label>
      <input type="text" name="username" placeholder="admin" required autocomplete="username"/>
    </div>
    <div class="form-group">
      <label>Password</label>
      <input type="password" name="password" placeholder="••••••••" required autocomplete="current-password"/>
    </div>
    <button type="submit" class="btn">Login to Dashboard →</button>
  </form>
  <p class="hint">Default: <strong>Think</strong> / <strong>you know</strong></p>
</div>
</body>
</html>