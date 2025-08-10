<?php
$host = "localhost";
$dbname = "rit_lostfound"; // use your actual database name
$username = "root";        // default XAMPP username
$password = "";            // default XAMPP has no password

$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>