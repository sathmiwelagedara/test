<?php
$host = 'localhost';
$db   = 'roseflora_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
  $pdo = new PDO($dsn, $user, $pass);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  // Check if database doesn't exist, try to create it
  if ($e->getCode() == 1049) {
    try {
      $pdo_temp = new PDO("mysql:host=$host;charset=$charset", $user, $pass);
      $pdo_temp->exec("CREATE DATABASE IF NOT EXISTS $db");
      $pdo_temp = null;
      
      // Now connect to the created database
      $pdo = new PDO($dsn, $user, $pass);
      $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
      $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    } catch (PDOException $e2) {
      die("Database connection failed: " . $e2->getMessage());
    }
  } else {
    die("Database connection failed: " . $e->getMessage());
  }
}
?>
