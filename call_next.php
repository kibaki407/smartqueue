<?php
error_reporting(E_ALL);
ini_set('display_errors',1);

require_once 'db.php';

$result = $conn->query("SELECT * FROM queue WHERE status='waiting' ORDER BY id ASC LIMIT 1");

if($row = $result->fetch_assoc()){

$id = $row['id'];
$ticket = $row['ticket_number'];
$name = $row['customer_name'];

$conn->query("UPDATE queue SET status='served' WHERE id=$id");

?>

<!DOCTYPE html>
<html>
<head>
<title>Call Next</title>
<link rel="stylesheet" href="style.css">

<script>

function speakTicket(){

let message = "Ticket number <?php echo $ticket; ?> please go to the counter";

let speech = new SpeechSynthesisUtterance(message);

speech.lang = "en-US";

window.speechSynthesis.speak(speech);

}

window.onload = speakTicket;

</script>

</head>

<body>

<h2>Next Customer</h2>

<p>Ticket Number: <b><?php echo $ticket; ?></b></p>
<p>Name: <?php echo $name; ?></p>

<br>

<a href="index.php">
<button>Back to Queue</button>
</a>

</body>
</html>

<?php

}else{

echo "<h2>No customers in queue</h2>";
echo "<a href='index.php'>Back</a>";

}

?>