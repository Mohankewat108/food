<?php
 require_once "../config.php";

 $stmt = $pdo->prepare("SELECT * FROM foods");
 $stmt->execute();
 $foods = $stmt->fetchAll(PDO::FETCH_ASSOC);

 ?>


 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="food.css">
 </head>
 <body>
    <main id="heading-container">
        <div id="heading">
            <img src="image_45.jpg" alt="" width="100px"><br>
            Restaurants</div>

        <div id="heading">
            <img src="image_47.jpg" alt="" width="100px"><br>
            Groceries</div>

        <div id="heading">
            <img src="image_47.jpg" alt="" width="100px"><br>
            Beauty & care</div>

        <div id="heading">
            <img src="image_47.jpg" alt="" width="100px"><br>
            Beauty & care</div>
    </main><br><br>

<!-- ================== TITLE ================== -->
 
    <div id="item-heading">
        <h2>Fastest delivery</h2>
        <h3>Sell all</h3>
    </div>

    <!-- ================== FOOD ITEMS ================== -->
     <div id="item-image">
<?php foreach ($foods as $f): ?>
    
    
        <div id="item-image-list">

        <img src="R.png" alt="" width="300px">

        <!--=========For Cart and Name of restaurant =========-->
        <div id="name-cart">
            <h2><?php echo htmlspecialchars($f['name']); ?> </h2>
            <form action="../cart/cart.php" method="POST" id="cart">
                <input type="hidden"  name="food_id"
                 value="<?php echo htmlspecialchars($f['id']); ?>">
                 <button type="submit">Add Cart</button>

            </form>
            
        </div>
        <p><?php echo htmlspecialchars($f['description']); ?> </p>


       <div id="delivery-detail">
        <P><img src="delivery.png" alt="delivery image" width="35px"></P>
        <p><?php echo htmlspecialchars($f['price']); ?></p>
        <p>delivery timer</p>
       </div>
        
       
    </div>
    <?php endforeach; ?>
 </body>
 </html>