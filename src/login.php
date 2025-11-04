<?php
// src/login.php
session_start();
require_once 'config.php';


$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$password = $_POST['password'] ?? '';


if (!$email) $errors[] = 'Valid email is required.';
if (!$password) $errors[] = 'Password is required.';


if (empty($errors)) {
$stmt = $pdo->prepare('SELECT user_id, user_firstname, user_password FROM tbl_users WHERE user_email = ?');
$stmt->execute([$email]);
$user = $stmt->fetch();
if ($user && password_verify($password, $user['user_password'])) {
// success
$_SESSION['user_id'] = $user['user_id'];
$_SESSION['user_firstname'] = $user['user_firstname'];
header('Location: index.php');
exit;
} else {
$errors[] = 'Invalid email or password.';
}
}
}
?>


<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Login - RideShare</title>
</head>
<body>
<h1>Login (Queen Time - 25RP20279)</h1>
<?php if (!empty($_SESSION['success'])) { echo '<p style="color: green">' . htmlspecialchars($_SESSION['success']) . '</p>'; unset($_SESSION['success']); }
if (!empty($errors)): ?>
<ul style="color: red;">
<?php foreach ($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>'; ?>
</ul>
<?php endif; ?>


<form method="post" action="">
<label>Email: <input type="email" name="email" required></label><br>
<label>Password: <input type="password" name="password" required></label><br>
<button type="submit">Login</button>
</form>


<p><a href="index.php">Back to Home</a></p>
</body>
</html>