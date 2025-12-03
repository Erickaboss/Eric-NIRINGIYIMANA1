<?php
$pass = $_POST['password'] ?? '';


if ($first === '' || $last === '' || $gender === '' || $email === '' || $pass === '') {
$errors[] = "All fields are required.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
$errors[] = "Invalid email address.";
} else {
$stmt = $mysqli->prepare("SELECT user_id FROM tbl_users WHERE user_email = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
$errors[] = "Email already registered.";
} else {
$passwordHash = password_hash($pass, PASSWORD_DEFAULT);
$stmt = $mysqli->prepare("INSERT INTO tbl_users (user_firstname, user_lastname, user_gender, user_email, user_password) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param('sssss', $first, $last, $gender, $email, $passwordHash);
if ($stmt->execute()) {
header("Location: login.php");
exit;
} else {
$errors[] = "Registration failed: " . $stmt->error;
}
}
$stmt->close();
}
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Register - Shareride</title>
</head>
<body>
<h1>Register</h1>
<?php if ($errors): ?>
<div style="color: red;">
<?php foreach ($errors as $e) echo "<p>".htmlspecialchars($e)."</p>"; ?>
</div>
<?php endif; ?>
<form method="post" action="register.php">
<label>First name: <input type="text" name="first_name" required></label><br><br>
<label>Last name: <input type="text" name="last_name" required></label><br><br>
<label>Gender:
<select name="gender" required>
<option value="">Select</option>
<option value="Male">Male</option>
<option value="Female">Female</option>
<option value="Other">Other</option>
</select>
</label><br><br>
<label>Email: <input type="email" name="email" required></label><br><br>
<label>Password: <input type="password" name="password" required></label><br><br>
<button type="submit">Register</button>
</form>


<p>Already have account? <a href="login.php">Login here</a></p>
</body>
</html>