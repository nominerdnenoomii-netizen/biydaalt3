<?php

$db_server = "localhost";
$db_username = "root";
$db_password = "";
$db_name = "red_boutique";     


$conn = new mysqli($db_server, $db_username, $db_password, $db_name);


if ($conn->connect_error) {
    
    $conn = null; 
    
    die("Database-д холбогдох боломжгүй: " . $conn->connect_error);
}
?>