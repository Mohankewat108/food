<?php
require_once "../config.php";

if(isset($_GET['id']) && isset($_GET['status'])) {
    $id = (int) $_GET['id'];
    $status = (int) $_GET['status'];

    // customer details
   $stmt = $pdo->prepare("UPDATE restaurants 
   SET status= :status WHERE id= :id");
   $stmt->execute(['status' => $status, 'id'=> $id]);
}

//Redirect back to customer list 
header("Location: restaurant_show.php");
exit;

?>