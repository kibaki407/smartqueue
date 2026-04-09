<?php
require_once 'db.php';

$result=$conn->query("SELECT * FROM queue WHERE status='waiting' ORDER BY id ASC LIMIT 1");

if($row=$result->fetch_assoc()){

$id=$row['id'];
$ticket=$row['ticket'];
$email=$row['email'];
$phone=$row['phone'];

$conn->query("UPDATE queue SET status='served' WHERE id=$id");

echo "<h2>Calling Ticket $ticket</h2>";

echo "<p>Email sent to $email</p>";
echo "<p>SMS sent to $phone</p>";

}else{
echo "No customers waiting";
}

echo "<br><a href='index.php'>Back</a>";
?>
<head>
   <link rel="stylesheet" href="style.css">

</head>
