<?php
$host= "localhost";
$dbname="food_delivery";
$username="root";
$password="root"; //mydatabase password is root

try {
    //connection mysql to database 
    $pdo = new PDO("mysql:host=$host; dbname=$dbname", $username, $password);

    //seting pdo error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    

} catch 
    (PDOException $e) {
        echo "database connection failed: " .$e->getMessage();
    }


?>