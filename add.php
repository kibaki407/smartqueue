<?php
error_reporting(E_ALL);
ini_set('display_errors',1);
require_once __DIR__ . '/db.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name = $_POST['customer_name'] ?? '';
    $service = $_POST['service'] ?? '';

    if($name == '' || $service == ''){
        die("Form data missing.");
    }

    // Get last ticket number
    $result = $conn->query("SELECT MAX(ticket_number) AS last_ticket FROM queue");
    $row = $result->fetch_assoc();
    $ticket = ($row['last_ticket'] ?? 0) + 1;

    // Insert customer
    $sql = "INSERT INTO queue (customer_name, service, ticket_number)
            VALUES ('$name','$service','$ticket')";

    if($conn->query($sql)){
        echo "<h2>Customer Added Successfully</h2>";
        echo "<p>Your Ticket Number: <b>$ticket</b></p>";
        echo "<a href='index.php'>Back to Queue</a>";
    }else{
        echo "Error: " . $conn->error;
    }

}else{
    echo "Invalid request.";
}
?>