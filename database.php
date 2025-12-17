<?php
$host = 'localhost';
$db   = 'your_database_name';
$user = 'your_username';
$pass = 'your_password';

// The simplest way to open a PDO connection
$pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
?>
