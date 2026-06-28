<?php
// Database credential configuration parameters
$host = "localhost";
$db_user = "root";       // XAMPP default username
$db_pass = "";           // XAMPP default password (empty)
$db_name = "tracker";

// Establish secure connection using MySQLi driver
$conn = mysqli_connect($host, $db_user, $db_pass, $db_name);

// Check if the bridge connection is working without bugs
if (!$conn) {
    die("Database Connection Failed, Boss!: " . mysqli_connect_error());
}
?>