<?php
error_reporting(E_ALL);
ini_set('display_errors',1);
require_once 'db.php';

// Current served ticket
$current = $conn->query("SELECT * FROM queue WHERE status='served' ORDER BY id DESC LIMIT 1");
$currentRow = $current->fetch_assoc();

// Next waiting tickets
$waiting = $conn->query("SELECT * FROM queue WHERE status='waiting' ORDER BY id ASC LIMIT 5");
?>

<!DOCTYPE html>
<html>
<head>

<title>Queue Display</title>

<link rel="stylesheet" href="style.css">

<meta http-equiv="refresh" content="5">

<style>

body{
background:black;
color:white;
text-align:center;
font-family:Arial;
}

h1{
font-size:60px;
}

.current{
font-size:100px;
color:yellow;
margin:30px;
}

table{
margin:auto;
width:60%;
font-size:30px;
background:white;
color:black;
}

th,td{
padding:20px;
}

</style>

</head>

<body>

<h1>NOW SERVING</h1>

<div class="current">

<?php
if($currentRow){
echo $currentRow['ticket_number'];
}else{
echo "Waiting...";
}
?>

</div>

<h2>Next in Queue</h2>

<table>

<tr>
<th>Ticket</th>
<th>Service</th>
</tr>

<?php

while($row = $waiting->fetch_assoc()){

echo "<tr>";
echo "<td>".$row['ticket_number']."</td>";
echo "<td>".$row['service']."</td>";
echo "</tr>";

}

?>

</table>

</body>
</html>