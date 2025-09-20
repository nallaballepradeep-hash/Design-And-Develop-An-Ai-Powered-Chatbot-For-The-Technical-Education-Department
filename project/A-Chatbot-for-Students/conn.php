<?php
$servername = "localhost";   // or "127.0.0.1"
$username   = "root";        // default in XAMPP
$password   = "";            // default is empty
$database   = "chatbot";     // make sure you created this DB in phpMyAdmin

$conn = mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
