<?php
$host = 'localhost';
$db   = 'spmcentre';
$user = 'root';
$pass = ''; // Ganti dengan password root MySQL kau

$conn = new mysqli($host, $user, $pass, $db, 3307);
if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}
$conn->set_charset('utf8mb4');
