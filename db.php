<?php
$servername = "sql113.infinityfree.com";
$username = "if0_43618264";
$password = "GIRCuVDeUai8n0";
$database = "if0_43618264_craft_store";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>

