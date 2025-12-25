<?php
// Admin login page (mysqli_query direct-compare version)

session_start();
require_once '../db/db.php';

$error = '';

// Ensure DB connection exists
if (!isset($conn) || !($conn instanceof mysqli)) {
    $error = 'Database connection not available.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $error === '') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Invalid admin credentials';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid admin credentials';
    } else {
        $email_esc = $conn->real_escape_string($email);
        $sql = "SELECT id, name, password, role FROM users WHERE email = '" . $email_esc . "' LIMIT 1";
        $res = mysqli_query($conn, $sql);

        if ($res && mysqli_num_rows($res) === 1) {
            $user = mysqli_fetch_assoc($res);

            // Role must be 'admin'
            if (!isset($user['role']) || $user['role'] !== 'admin') {
                $error = 'Invalid admin credentials';
            } else {
                // IMPORTANT: direct string comparison (no password_verify)
                if (!isset($user['password']) || $password !== $user['password']) {
                    $error = 'Invalid admin credentials';
                } else {
                    // Success: set session and redirect
                    $_SESSION['admin_id'] = $user['id'];
                    $_SESSION['admin_name'] = $user['name'] ?? $email;
                    $_SESSION['admin_email'] = $email;
                    $_SESSION['login_time'] = time();

                    header('Location: ../admin/dashboard.php');
                    exit;
                }
            }
        } else {
            $error = 'Invalid admin credentials';
        }
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Admin Login - MediTrack</title>
    <style>
        body { margin:0; font-family:Segoe UI, Arial, sans-serif; background:linear-gradient(135deg,#667eea,#764ba2); min-height:100vh; display:flex; align-items:center; justify-content:center }
        .card { background:#fff; width:360px; padding:28px; border-radius:8px; box-shadow:0 10px 30px rgba(0,0,0,0.18) }
        h1 { font-size:20px; margin:0 0 6px; color:#333 }
        p.lead { margin:0 0 14px; color:#666; font-size:13px }
        .form-group { margin-bottom:12px }
        label { display:block; font-size:13px; color:#333; margin-bottom:6px; font-weight:600 }
        input[type=email], input[type=password] { width:100%; padding:10px 12px; border:1px solid #e6e6e6; border-radius:6px; font-size:14px }
        button.btn { width:100%; padding:12px; background:linear-gradient(135deg,#667eea 0%,#764ba2 100%); color:#fff; border:none; border-radius:6px; cursor:pointer; font-weight:700 }
        .error { background:#fdecea; color:#7a1414; padding:10px 12px; border-radius:6px; margin-bottom:12px; border:1px solid #f5c6cb }
        .links { margin-top:12px; text-align:center }
        .links a { color:#fff; text-decoration:underline; font-size:13px }
        @media (max-width:420px){ .card{width:92%; padding:20px} }
    </style>
</head>
<body>
    <div class="card">
        <h1>Admin Portal</h1>
        <p class="lead">Sign in to manage MediTrack</p>

        <?php if ($error !== ''): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn">Sign in</button>
        </form>

        <div class="links"><a href="../auth/login.php">← Back to User Login</a></div>
    </div>
</body>
</html>
