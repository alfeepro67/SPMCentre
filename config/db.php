<?php
$host = 'localhost';
$db   = 'spmcentre';
$user = 'root';
$pass = 'MyNewPassword123'; // Ganti dengan password root MySQL kau

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}
$conn->set_charset('utf8mb4');
