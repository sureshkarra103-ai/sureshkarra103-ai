<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "waste_exchange";
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Database connection failed: " . htmlspecialchars($conn->connect_error));
}
$conn->set_charset("utf8mb4");
