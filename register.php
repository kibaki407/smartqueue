<?php require_once 'db.php'; ?>

<?php
if($_SERVER["REQUEST_METHOD"]=="POST"){

$username=$_POST['username'];
$password=password_hash($_POST['password'],PASSWORD_DEFAULT);

$conn->query("INSERT INTO users(username,password) VALUES('$username','$password')");

echo "Registered successfully <a href='login.php'>Login</a>";
}
?>
<link rel="stylesheet" href="style.css">

<form method="POST">
<h2>Register</h2>
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Register</button>
</form>
