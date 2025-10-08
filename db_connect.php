<?php
// db_connect.php - connect to MySQL
$servername = "localhost";
$username = "root";
$password = "Your db_password here "; // default in XAMPP
$dbname = "genz_site";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
