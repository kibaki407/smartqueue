<?php require_once 'db.php';

if(!isset($_SESSION['user'])){
header("Location:login.php");
}
?>
<link rel="stylesheet" href="style.css">
<h1>Welcome <?php echo $_SESSION['user']; ?></h1>

<a href="index.php">Queue System</a><br>
<a href="display.php">Display Screen</a><br>
<a href="logout.php">Logout</a>