<?php

$dsn = "mysql:host=127.0.0.1;port=3306;dbname=mondy_cinema_db";
$dbusername="root";
$dbpassword="";

try {
   $pdo = new PDO($dsn, $dbusername, $dbpassword);
   $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
   return $pdo;

   
} catch (PDOException $e) {
    echo "Connection failed " .$e->getMessage();
}

?>