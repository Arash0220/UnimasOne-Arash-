<?php
/*
Handler: Sets up a database connection with PDO
Incoming data: None (uses the local server settings)
Database table(s): Connects to the UNIMASOne MySQL database
After processing: Makes the $pdo connection available to other PHP files; shows a safe message and stops if the connection fails
*/

$host = 'localhost';
$dbname = 'unimasone_db'; 
$username = 'root';       
$password = '';           

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // Tell PHP to throw an error if SQL fails so our catch block can handle it safely
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Force real prepared statements to block SQL injection attacks
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    
} catch (PDOException $e) {
    // Log the real technical error secretly on the server
    error_log("Database Connection Error: " . $e->getMessage());
    
    // Show a polite, safe message to the user without leaking server details
    die("A system error occurred. Please try again later.");
}
?>