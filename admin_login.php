<?php
session_start();
$ADMIN_USER = 'admin';
$ADMIN_PASS = 'admin123';

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin_login.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';
    if ($u === $ADMIN_USER && $p === $ADMIN_PASS) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: admin_dashboard.php');
        exit;
    } else {
        $error = 'Invalid credentials';
    }
}
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/><title>Admin Login</title>
<style>
body{font-family:Poppins, sans-serif;background:linear-gradient(135deg,#eef2ff,#f8fafc);min-height:100vh;display:flex;align-items:center;justify-content:center}
.login{background:#fff;padding:28px;border-radius:12px;box-shadow:0 10px 30px rgba(2,6,23,0.08);width:360px}
h2{text-align:center;color:#1e3a8a;margin-bottom:10px}
input{width:100%;padding:10px;margin:8px 0;border-radius:8px;border:1px solid #e2e8f0}
button{width:100%;padding:10px;border-radius:8px;border:0;background:#3b82f6;color:#fff;font-weight:700}
.error{color:#ef4444;text-align:center;margin:8px 0}
</style>
</head><body>
<div class="login">
  <h2>Admin Login</h2>
  <?php if ($error) echo '<div class="error">'.htmlspecialchars($error).'</div>'; ?>
  <form method="post">
    <input name="username" placeholder="Username" required>
    <input name="password" type="password" placeholder="Password" required>
    <button type="submit">Login</button>
  </form>
</div>
</body></html>