<?php
session_start();
require_once __DIR__ . '/../db/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$name = trim($_POST['name'] ?? '');
	$email = trim($_POST['email'] ?? '');
	$password = $_POST['password'] ?? '';

	if ($name === '' || $email === '' || $password === '') {
		$error = 'All fields are required.';
	} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		$error = 'Please provide a valid email address.';
	} else {
		// Use mysqli_query only (no prepared statements)
		$name_esc = $conn->real_escape_string($name);
		$email_esc = $conn->real_escape_string($email);

		// Check duplicate email
		$checkSql = "SELECT id FROM users WHERE email = '" . $email_esc . "' LIMIT 1";
		$checkRes = mysqli_query($conn, $checkSql);
		if ($checkRes && mysqli_num_rows($checkRes) > 0) {
			$error = 'An account with this email already exists.';
		} else {
			// Hash password
			$password_hash = password_hash($password, PASSWORD_DEFAULT);
			$password_esc = $conn->real_escape_string($password_hash);

			// Insert user with role 'user'
			$insertSql = "INSERT INTO users (`name`, `email`, `password`, `role`) VALUES ('" . $name_esc . "', '" . $email_esc . "', '" . $password_esc . "', 'user')";
			$ok = mysqli_query($conn, $insertSql);
			if ($ok) {
				$success = 'Registration successful. You may now <a href="login.php">log in</a>.';
			} else {
				$error = 'Registration failed: ' . mysqli_error($conn);
			}
		}
		if (isset($checkRes) && $checkRes) mysqli_free_result($checkRes);
	}
}
?>

<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width,initial-scale=1">
	<title>Register - MediTrack</title>
	<link rel="stylesheet" href="../css/style.css">
	<style>.form{max-width:420px;margin:36px auto;background:#fff;padding:20px;border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,.08)}.form h2{margin:0 0 12px}.note{font-size:13px;color:#444} .msg-success{background:#ecfdf5;border:1px solid #bbf7d0;color:#065f46;padding:10px;border-radius:6px;margin-bottom:12px}.msg-error{background:#fff1f2;border:1px solid #fecaca;color:#7f1d1d;padding:10px;border-radius:6px;margin-bottom:12px}</style>
</head>
<body>
	<div class="form">
		<h2>Create an account</h2>

		<?php if ($error !== ''): ?>
			<div class="msg-error"><?php echo htmlspecialchars($error); ?></div>
		<?php endif; ?>

		<?php if ($success !== ''): ?>
			<div class="msg-success"><?php echo $success; ?></div>
		<?php endif; ?>

		<form method="post" action="">
			<div style="margin-bottom:10px">
				<label for="name">Full name</label><br>
				<input type="text" id="name" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required style="width:100%;padding:8px;margin-top:6px;border:1px solid #e6e6e6;border-radius:6px">
			</div>
			<div style="margin-bottom:10px">
				<label for="email">Email</label><br>
				<input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required style="width:100%;padding:8px;margin-top:6px;border:1px solid #e6e6e6;border-radius:6px">
			</div>
			<div style="margin-bottom:14px">
				<label for="password">Password</label><br>
				<input type="password" id="password" name="password" required style="width:100%;padding:8px;margin-top:6px;border:1px solid #e6e6e6;border-radius:6px">
			</div>
			<div>
				<button type="submit" style="background:#2563eb;color:#fff;padding:10px 14px;border:none;border-radius:6px;cursor:pointer;font-weight:700">Register</button>
			</div>
		</form>

		<p style="margin-top:12px">Already have an account? <a href="login.php">Login here</a>.</p>
	</div>
</body>
</html>

