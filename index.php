<?php require_once 'db.php';

if(!isset($_SESSION['user'])){
header("Location:login.php");
}
?>
<link rel="stylesheet" href="style.css">

<h1>Smart Queue</h1>

<form action="add.php" method="POST">

<input type="text" name="customer_name" placeholder="Name" required>
<input type="text" name="phone" placeholder="Phone" required>
<input type="email" name="email" placeholder="Email" required>

<select name="service">
<option>Billing</option>
<option>Customer Care</option>
<option>Technical Support</option>
</select>

<button>Add</button>
</form>

<h2>Waiting Queue</h2>

<?php
$result=$conn->query("SELECT * FROM queue WHERE status='waiting'");

while($row=$result->fetch_assoc()){
echo $row['ticket']." - ".$row['customer_name']."<br>";
}
?>

<form action="call_next.php" method="POST">
<button>Call Next</button>
</form>