<?php
require_once "../config.php";



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body><br><br>

<form method="POST" action="restaurant_insert.php"
 enctype="multipart/form-data">

    <label for="name">Restaurant Name:</label>
    <input type="text" name="name" id="name" placeholder="Restaurant Name"
    value=""><br><br>

    <label for="description">Restaurant Description: </label>
    <input type="text" name="description" placeholder="Restaurant Description"
    value=""><br><br>

    <label for="image">Restaurant Image:</label>
    <input type="file" name="image" accept="image/*" placeholder="Select Image"
    value=""><br><br>

    <label for="address">Restaurant Address:</label>
    <input type="text" name="address" placeholder="Restaurant Address"
    value=""><br><br>

    <button type="submit">Submit</button>

    
</form>
</body>
</html>