<?php
// db_connect.php
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';            // default for XAMPP
$DB_NAME = 'vehicle_insurance';

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if ($conn->connect_error) {
    // In production, don't echo details. For dev it's useful:
    die("Connection failed: " . $conn->connect_error);
}
?>
