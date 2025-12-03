// src/login.php
require_once 'config.php';


$errors = [];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$email = trim($_POST['email'] ?? '');
$pass = $_POST['password'] ?? '';


if ($email === '' || $pass === '') {
$errors[] = "Both fields are required.";
} else {
$stmt = $mysqli->prepare("SELECT user_id, user_password, user_firstname FROM tbl_users WHERE user_email = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows === 1) {
$stmt->bind_result($user_id, $hash, $first);
$stmt->fetch();
if (password_verify($pass, $hash)) {
$_SESSION['user_id'] = $user_id;
$_SESSION['user_name'] = $first;
header("Location: home.php");
exit;
} else {
$errors[] = "Invalid credentials.";
}
} else {
$errors[] = "Invalid credentials.";
}
$stmt->close();
}
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Login - Shareride</title>
</head>
<body>
<h1>Login</h1>
<?php if ($errors): ?>
<div style="color: red;">
<?php foreach ($errors as $e) echo "<p>".htmlspecialchars($e)."</p>"; ?>
</div>
<?php endif; ?>
<form method="post" action="login.php">
<label>Email: <input type="email" name="email" required></label><br><br>
<label>Password: <input type="password" name="password" required></label><br><br>
<button type="submit">Login</button>
</form>


<p>No account? <a href="register.php">Register</a></p>
</body>
</html>