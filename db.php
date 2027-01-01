<?php
$servername = "localhost";
$username = "root";
$password = ""; // Your MySQL root password
$dbname = "membership_system";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    http_response_code(500);
    die("The database is not available right now.");
}
