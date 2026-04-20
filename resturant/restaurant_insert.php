<?php
require_once "../config.php";

/* requesting from the creat form 
 for inserting data in db */
if ($_SERVER["REQUEST_METHOD"]== "POST") {
    $name= $_POST["name"];
    $description=$_POST["description"];
    $address=$_POST["address"];

    //IMAGE UPLOADING
    $imageName = "";
    $uploadDir = "../uploads/";
    // ✅ Add this guard before processing the file
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $imageName = time() . "_" . basename($_FILES['image']['name']);
    $uploaded = move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName);
    if (!$uploaded) {
        die("❌ Image upload failed.");
    }
}

    try {
        $stmt = $pdo->prepare ("
        INSERT INTO restaurants
        (name, description, image, address)
        VALUES (:name, :description, :image, :address)
        ");

        $stmt->bindParam(':name', $name);
        $stmt->bindParam( ':description', $description);
        $stmt->bindParam(':image', $imageName);
        $stmt->bindParam(':address', $address);

        $stmt->execute();

        echo "<script>alert('Your Restaurant Details added successfully')</script>";
    } catch (PDOException $e) {
        echo "❌ Error: " . $e->getMessage();
    }
}

?>