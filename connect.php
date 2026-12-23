<?php
require 'config.php';
try {
  $pdo = new PDO("mysql:host=$localhost;dbname=$np03cs4a250201", $np03cs4a250201, $password);
  // set the PDO error mode to exception
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  echo "Connected successfully";
} catch(PDOException $e) {
  echo "Connection failed: " . $e->getMessage();
}
?>