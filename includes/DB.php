<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// $host     = 'localhost';   // Always localhost for GoDaddy cPanel
// $dbname   = 'ke26ivcsgnt3_drone';         // your full database name
// $username = 'ke26ivcsgnt3_SayDroneTech';  // your full database user
// $password = '_kb@YXhY24oX';               // the password you set in cPanel

$host = 'localhost';
$dbname = 'dronetech';
$username = 'root';
$password = '';

try {
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $ConnectingDB = new PDO($dsn, $username, $password);
    $ConnectingDB->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $ConnectingDB->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("❌ Database Connection Failed: " . $e->getMessage());
}
?>
