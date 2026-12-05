<?php
$dbHost = "localhost";
$dbUser = "root";
$dbPass = "";
$dbName = "clinic_booking";

$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($conn->connect_error) {
    die("Database connection failed.");
}
$conn->set_charset("utf8mb4");
