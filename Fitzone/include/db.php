<?php
$host = 'sql107.infinityfree.com';
$user = 'if0_41846926';
$pass = 'eM85NK6x0UA';
$db_name = 'if0_41846926_mygym';

// Establish database connection
$con = mysqli_connect($host, $user, $pass, $db_name);

// Check connection
if (!$con) {
    // Log error to file instead of displaying to users
    error_log("Database connection failed: " . mysqli_connect_error());
    die("Connection failed. Please try again later.");
}

// Set charset to UTF-8 for proper encoding
mysqli_set_charset($con, 'utf8mb4');
?>