<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../config.php";

if (!isset($_GET['id'])) {
    die("ID missing");
}

$id = (int) $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM restaurants WHERE id = :id");
$stmt->execute(['id' => $id]);
$restaurant = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$restaurant) {
    die("Restaurant not found");
}

if (isset($_POST['update'])) {

    $name = $_POST['name'];
    $address = $_POST['address'];
    $description = $_POST['description'];

     // default = old image
    $image = $restaurant['image'];

    // check if new image uploaded
    if (!empty($_FILES['image']['name'])) {

        $imageName = time() . "_" . $_FILES['image']['name'];
        $tmpName = $_FILES['image']['tmp_name'];

        move_uploaded_file($tmpName, "../uploads/" . $imageName);

        $image = $imageName;
    }

    $stmt = $pdo->prepare("UPDATE restaurants SET 
        name = :name,
        description = :description,
        address = :address,
        image = :image
        WHERE id = :id
    ");

    $stmt->execute([
        'name' => $name,
        'description' => $description,
        'address' => $address,
        'image' => $image,
        'id' => $id
    ]);

    header("Location: restaurant_show.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body><br><br>
<h1>Update Customer <Details></Details></h1>

<form method="POST" enctype="multipart/form-data">

    <label for="name">Restaurant Name:</label>
    <input type="text" name="name" id="name" placeholder="Restaurant Name"
    value="<?php echo $restaurant['name']; ?>"><br><br>

    <label for="description">Restaurant Description: </label>
    <input type="text" name="description" placeholder="Restaurant Description"
    value="<?php echo $restaurant['description']; ?>"><br><br>

    <label for="image">Change Restaurant Image:</label>
    <input type="file" name="image" accept="image/*" placeholder="Select Image">
    <br><br>

    <label for="address">Change Restaurant Address:</label>
    <input type="text" name="address" placeholder="Restaurant Address"
    value="<?php echo $restaurant['address']; ?>"><br><br>

    <button type="submit" name="update">Update</button>

    
</form>
</body>
</html>