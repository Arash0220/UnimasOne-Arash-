<?php
$host = '127.0.0.1';
$user = 'root';
$pass = ''; // Default empty password in XAMPP/Laragon
$db   = 'unimasone';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset('utf8mb4');