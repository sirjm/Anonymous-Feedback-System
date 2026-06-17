<?php
$servername = "sql301.infinityfree.com";
$username   = "if0_40060127";  
$password   = "ZlP62SqAdlNpy";     
$dbname     = "if0_40060127_user_system";

// Correct order: host, username, password, database
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
