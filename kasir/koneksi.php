<?php
$host = "localhost"; // atau 127.0.0.1
$user = "root";      // username default XAMPP/Laragon
$pass = "";          // password default biasanya kosong
$db   = "kasirapotik";     // sesuaikan dengan nama database Anda

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
