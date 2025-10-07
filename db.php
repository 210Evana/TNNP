<?php
$host = "localhost";
$user = "root";   // default for XAMPP
$pass = "";
$dbname = "tnnp"; // create this in phpMyAdmin

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
