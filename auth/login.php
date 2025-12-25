<?php
// User login page (mysqli_query version)

session_start();
require_once '../db/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Invalid email or password';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email or password';
    } else {
        if (!isset($conn) || !($conn instanceof mysqli)) {
            $error = 'Database connection not available.';
        } else {
            $email_esc = $conn->real_escape_string($email);
            $sql = "SELECT id, name, password, role FROM users WHERE email = '$email_esc' LIMIT 1";
            $res = mysqli_query($conn, $sql);

            if ($res && mysqli_num_rows($res) === 1) {
                $user = mysqli_fetch_assoc($res);

                if ($user['role'] !== 'user') {
                    $error = 'Invalid email or password';
                } elseif (!password_verify($password, $user['password'])) {
                    $error = 'Invalid email or password';
                } else {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'] ?? $email;
                    $_SESSION['user_email'] = $email;
                    $_SESSION['login_time'] = time();

                    header('Location: ../user/dashboard.php');
                    exit;
                }
            } else {
                $error = 'Invalid email or password';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>User Login - MediTrack</title>

<!-- ✅ PWA -->
<link rel="manifest" href="/meditrack/manifest.json">
<meta name="theme-color" content="#667eea">

<!-- ✅ SERVICE WORKER REGISTER (HEAD) -->
<script>
if ('serviceWorker' in navigator) {
  window.addEventListener('load', () => {
    navigator.serviceWorker.register('/meditrack/service-worker.js')
      .then(() => console.log('Service Worker Registered'))
      .catch(err => console.log('SW error', err));
  });
}
</script>

<style>
body { background: linear-gradient(135deg,#f0f4ff,#f9fbff); font-family:Segoe UI, Arial, sans-serif; min-height:100vh; display:flex; align-items:center; justify-content:center }
.card { background:#fff; width:420px; padding:28px; border-radius:8px; box-shadow:0 12px 30px rgba(0,0,0,0.08) }
h2 { margin:0 0 6px; color:#333 }
p.lead { margin:0 0 14px; color:#666; font-size:14px }
.form-group { margin-bottom:12px }
label { display:block; font-size:13px; color:#333; margin-bottom:6px; font-weight:600 }
input { width:100%; padding:10px 12px; border:1px solid #e6e8ee; border-radius:6px }
button.btn { width:100%; padding:12px; background:#4CAF50; color:#fff; border:none; border-radius:8px; cursor:pointer; font-weight:700 }
.error { background:#fdecea; color:#8a1414; padding:10px; border-radius:6px; margin-bottom:12px }
.links,.admin-link { text-align:center; margin-top:12px }
.links a { color:#4CAF50; text-decoration:none; font-size:13px }
.admin-link a { color:#2196F3; text-decoration:none }
</style>
</head>

<body>

<div class="card">
  <h2>User Login</h2>
  <p class="lead">Access your MediTrack account</p>

  <?php if ($error): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="post">
    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email" required>
    </div>
    <div class="form-group">
      <label>Password</label>
      <input type="password" name="password" required>
    </div>
    <button class="btn">Login</button>
  </form>

  <div class="links">
    <a href="register.php">Don't have an account? Register</a>
  </div>

  <div class="admin-link">
    <a href="admin_login.php">Admin Login</a>
  </div>
</div>

<!-- ✅ NOTIFICATION PERMISSION -->
<script>
if ('Notification' in window && Notification.permission !== 'granted') {
  Notification.requestPermission();
}
</script>

</body>
</html>