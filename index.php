<?php
error_reporting(E_ALL);
ini_set('display_errors',1);
require_once 'db.php';
?>

<!DOCTYPE html>
<html>

<head>
<title>Smart Queue System</title>
<link rel="stylesheet" href="style.css">

<script>
// auto refresh every 5 seconds
setTimeout(function(){
    window.location.reload();
},5000);
</script>

</head>

<body>

<h1>SMART QUEUE SYSTEM</h1>
<p>Queue refreshes automatically every 5 seconds</p>

<h2>Add Customer</h2>

<form action="add.php" method="POST">

<input type="text" name="customer_name" placeholder="Customer Name" required>

<select name="service">
<option value="Billing">Billing</option>
<option value="Customer Care">Customer Care</option>
<option value="Technical Support">Technical Support</option>
</select>

<button type="submit">Get Ticket</button>

</form>

<h2>Queue List</h2>

<table>

<tr>
<th>Ticket</th>
<th>Name</th>
<th>Service</th>
<th>Status</th>
</tr>

<?php

$result = $conn->query("SELECT * FROM queue WHERE status='waiting' ORDER BY id ASC");

while($row = $result->fetch_assoc()){

echo "<tr>";
echo "<td>".$row['ticket_number']."</td>";
echo "<td>".$row['customer_name']."</td>";
echo "<td>".$row['service']."</td>";
echo "<td>".$row['status']."</td>";
echo "</tr>";

}

?>

</table>

<br>

<form action="call_next.php" method="POST">
<button type="submit">Call Next</button>
</form>

</body>
</html>