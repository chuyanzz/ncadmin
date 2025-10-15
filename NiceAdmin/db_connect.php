<?php
$servername = "localhost";
$username = "root"; // change if needed
$password = ""; // change if needed
$dbname = "nc_admin"; // change to your actual DB name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
