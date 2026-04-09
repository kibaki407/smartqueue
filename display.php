<?php
require_once 'db.php';

// Get last served ticket
$result = $conn->query("SELECT * FROM queue WHERE status='served' ORDER BY id DESC LIMIT 1");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Display</title>
    <link rel="stylesheet" href="style.css">
    <meta http-equiv="refresh" content="10">
</head>
<link rel="stylesheet" href="style.css">
<body>

<div class="display">

<h2>NOW SERVING</h2>

<?php
if($result && $row = $result->fetch_assoc()){

    $ticket = $row['ticket'];

    echo "<h1>$ticket</h1>";

    // Voice announcement
    echo "<script>
    let msg = new SpeechSynthesisUtterance('Ticket $ticket please go to the counter');
    speechSynthesis.speak(msg);
    </script>";

}else{

    echo "<h1>No ticket yet</h1>";

}
?>

</div>

</body>
</html>