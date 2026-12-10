<?php
$host = "localhost";
$user = "root";
$pass = "Kips@2026";
$dbname = "kips_college"; // Make sure this matches your actual database name

// Ensure the variable name here is $conn
$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
