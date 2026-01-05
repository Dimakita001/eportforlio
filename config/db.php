<?php
// Database configuration
$host = "localhost"; 
$user = "root";      
$pass = "";          
$db = "eportfolio"; 

// MySQLi connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("DATABASE ERROR: " . $conn->connect_error);
}

// Set charset to utf8mb4
$conn->set_charset("utf8mb4");

?>