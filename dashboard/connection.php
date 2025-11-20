<?php 
// session_start();

// ----------------------
// DATABASE CONNECTION
// ----------------------
$hostname = "localhost";
$username = "user1";
$password = "web@123#";
$database = "cgu_registration";

// Create a new MySQLi connection
$mysqli = new mysqli($hostname, $username, $password, $database);

// Check if the connection was successful
if ($mysqli->connect_error) {
    die(json_encode([
        'success' => false,
        'message' => "Database connection failed: " . $mysqli->connect_error
    ]));
}