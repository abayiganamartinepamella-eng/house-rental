<?php
$host = 'localhost';
$dbname = 'rental_house_db';
$username = 'root';
$password = '';

// Create mysqli connection
$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8');
?>