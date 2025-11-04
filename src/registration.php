<?php
if (!$email) $errors[] = 'Valid email is required.';
if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';


if (empty($errors)) {
// check if email exists
$stmt = $pdo->prepare('SELECT user_id FROM tbl_users WHERE user_email = ?');
$stmt->execute([$email]);
if ($stmt->fetch()) {
$errors[] = 'Email already registered.';
} else {
$hash = password_hash($password, PASSWORD_DEFAULT);
$ins = $pdo->prepare('INSERT INTO tbl_users (user_firstname, user_lastname, user_gender, user_email, user_password) VALUES (?, ?, ?, ?, ?)');
$ins->execute([$firstname, $lastname, $gender, $email, $hash]);
$_SESSION['success'] = 'Registration successful. Please login.';
header('Location: login.php');
exit;
}
}

?>


<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Register - RideShare</title>
</head>
<body>
<h1>Register (Queen Time - 25RP20279)</h1>
<?php if (!empty($errors)): ?>
<ul style="color: red;">
<?php foreach ($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>'; ?>
</ul>
<?php endif; ?>


<form method="post" action="">
<label>First name: <input type="text" name="firstname" required></label><br>
<label>Last name: <input type="text" name="lastname" required></label><br>
<label>Gender:
<select name="gender" required>
<option value="">--</option>
<option value="Female">Female</option>
<option value="Male">Male</option>
<option value="Other">Other</option>
</select>
</label><br>
<label>Email: <input type="email" name="email" required></label><br>
<label>Password: <input type="password" name="password" required></label><br>
<button type="submit">Register</button>
</form>


<p><a href="index.php">Back to Home</a></p>
</body>
</html>