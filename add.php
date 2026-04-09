<?php
require_once 'db.php';

$name=$_POST['customer_name'];
$phone=$_POST['phone'];
$email=$_POST['email'];
$service=$_POST['service'];

if($service=="Billing") $code="A";
if($service=="Customer Care") $code="B";
if($service=="Technical Support") $code="C";

$result=$conn->query("SELECT COUNT(*) as total FROM queue WHERE service='$service'");
$row=$result->fetch_assoc();

$num=$row['total']+1;
$ticket=$code.str_pad($num,3,"0",STR_PAD_LEFT);

$conn->query("INSERT INTO queue(ticket,customer_name,phone,email,service)
VALUES('$ticket','$name','$phone','$email','$service')");

header("Location:index.php");
?>