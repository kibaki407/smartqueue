
<?php
include 'db.php';

if($_SERVER["REQUEST_METHOD"]=="POST"){

$username=$_POST['username'];
$password=$_POST['password'];

$result=$conn->query("SELECT * FROM users WHERE username='$username'");

if($row=$result->fetch_assoc()){

if(password_verify($password,$row['password'])){
$_SESSION['user']=$username;
header("Location:dashboard.php");
}else{
echo "Wrong password";
}

}else{
echo "User not found";
}
}
?>
<link rel="stylesheet" href="style.css">

<form method="POST">
<h2>Login</h2>
<input type="text" name="username" required>
<input type="password" name="password" required>
<button>Login</button>
</form>