<?php

//Connecting config.php
require_once "../config.php";

$search = $_GET['search'] ?? '';

if  ($search) {
//fetching all resturan ts
$stmt = $pdo->prepare("SELECT * FROM restaurants WHERE name LIKE :search OR address Like :search");
$stmt->execute(['search' => "%$search%"]);
} else {
    $stmt = $pdo->prepare("SELECT * FROM restaurants");
    $stmt->execute();
    }
$restaurants = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <h1>List Of Restaurant Name</h1>
    <form action="" method="GET">
        <input type="text" name="search"
         placeholder="Search by name or Address">
         <button type="submit">Search</button>
    </form>


    
    <table>
        <tr>
            <th>Restaurant Name</th>
            <th>Description</th>
            <th>Image</th>        
            <th>Address</th>       
            <th>Join</th>
            <th>Action</th>
            <th>Status</th>
            
        </tr>
    

    <?php foreach($restaurants as $r): ?>
    <tr>
        <td><?php echo htmlspecialchars($r['name']); ?></td>
        <td><?php echo htmlspecialchars($r['description']); ?></td>
        <td><img src="../uploads/<?php echo htmlspecialchars($r['image']); ?>" 
         alt="<?php echo htmlspecialchars($r['name']); ?>"></td>
        <td><?php echo htmlspecialchars($r['address']); ?></td>
        <td><?php echo htmlspecialchars($r['created_at']); ?></td>
        <td> <a id="edit" href="restaurant_edit.php?id=<?php echo htmlspecialchars ($r['id']); ?>">Edit</a></td>
        
        <td>
    <?php if ($r['status'] == 1): ?>
        <a id="deactive" href="restaurant_delete.php?id=<?php echo $r['id']; ?>&status=0"
           onclick="return confirm('Deactivate this restaurant?')">
            Deactivate
        </a>
    <?php else: ?>
        <a id="active" href="restaurant_delete.php?id=<?php echo $r['id']; ?>&status=1"
           onclick="return confirm('Activate this restaurant?')">
            Activate
        </a>
    <?php endif; ?>
</td>

            
        
    </tr>

    <?php endforeach; ?>
    </table>

</body>
</html>