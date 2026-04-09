<?php

$conn = new mysqli("localhost","root","","smartqueue");
if ($conn->connect_error){
    die("Connection failed:" . $conn->connect_error);

}
session_start();
?>