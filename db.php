<?php

$servername = "localhost";
$username = "root";
$password = "GIRCuVDeUai8n0";
$database = "craft-store";

// Connect to MySQL database
$conn = mysqli_connect($servername, $username, $password, $database);

// Check database connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

?>
