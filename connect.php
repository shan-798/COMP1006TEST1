<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "registrations";

$dsn = "mysql:host=$host;dbname=$db";

if (!$conn) {
    die("Connection has failed: " . mysqli_connect_error());
}

try {
   $pdo = new PDO ($dsn, $user, $password); 
   $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
}
catch(PDOException $e) {
    die("Database connection has unfortunately failed :( " . $e->getMessage()); 
}
?>
