<?php
/**
 * ==============================================================
 *  FOOD DELIVERY SYSTEM - CART MODULE (PRODUCTION LEVEL)
 * ==============================================================
 *
 *  🧠 PURPOSE:
 *  This file handles:
 *    - Food listing from database
 *    - Session-based shopping cart
 *    - Add / Remove / Decrease quantity logic
 *    - Checkout process simulation
 *    - Order success messaging system
 *
 * --------------------------------------------------------------
 *
 *  ⚙ ARCHITECTURE OVERVIEW:
 *
 *  Frontend:
 *    - Displays food items from DB
 *    - Displays cart state from session
 *
 *  Backend:
 *    - PDO database access layer
 *    - PHP session storage for cart state
 *    - POST-based state mutation (REST-like behavior)
 *
 * --------------------------------------------------------------
 *
 *  🔐 SECURITY DESIGN:
 *    - Food price is NEVER trusted from frontend
 *    - Always fetched from database
 *    - Prevents client-side price manipulation
 *
 * --------------------------------------------------------------
 *
 *  📦 CART STRUCTURE (SESSION):
 *  $_SESSION['cart'] = [
 *      food_id => [
 *          'name'  => string,
 *          'price' => float,
 *          'qty'   => int
 *      ]
 *  ];
 *
 * --------------------------------------------------------------
 *
 *  👨‍💻 AUTHOR NOTES:
 *  This structure is designed to be scalable for:
 *    - Multi-restaurant systems
 *    - Order database integration
 *    - Payment gateway integration
 *
 * ==============================================================
 */

session_start();
require_once "../config.php";

/* ==============================================================
   🧺 CART INITIALIZATION
   Ensures cart always exists to prevent undefined index errors
============================================================== */
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/* ==============================================================
   🧾 FUNCTION: GET FOOD BY ID (DATABASE LAYER)
--------------------------------------------------------------
   WHY THIS EXISTS:
   - Prevents frontend tampering (price/name injection)
   - Ensures always fresh DB values
   - Centralized food retrieval logic
============================================================== */
function getFood($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM foods WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/* ==============================================================
   🔁 HANDLE CART STATE CHANGES (ADD / MINUS)
--------------------------------------------------------------
   DESIGN PATTERN:
   - Stateless request handling
   - Each POST request represents one action
   - Server is source of truth for cart state
============================================================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {

    $id = $_POST['food_id'];
    $action = $_POST['action'];

    // Always fetch latest DB record
    $food = getFood($pdo, $id);

    if ($food) {

        /* ======================================================
           ➕ ADD ITEM TO CART
        ====================================================== */
        if ($action === 'add') {

            if (isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id]['qty']++;
            } else {
                $_SESSION['cart'][$id] = [
                    'name'  => $food['name'],
                    'price' => (float)$food['price'],
                    'qty'   => 1
                ];
            }
        }

        /* ======================================================
           ➖ DECREASE ITEM QUANTITY
        ====================================================== */
        if ($action === 'minus') {

            if (isset($_SESSION['cart'][$id])) {

                $_SESSION['cart'][$id]['qty']--;

                // Auto-cleanup invalid cart state
                if ($_SESSION['cart'][$id]['qty'] <= 0) {
                    unset($_SESSION['cart'][$id]);
                }
            }
        }
    }

    /* ======================================================
       🔄 POST/REDIRECT/GET PATTERN (PRG)
       Prevents:
       - form resubmission
       - duplicate cart actions on refresh
    ====================================================== */
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

/* ==============================================================
   🗑 REMOVE ITEM FROM CART
   Direct delete action via GET request
============================================================== */
if (isset($_GET['remove'])) {

    unset($_SESSION['cart'][$_GET['remove']]);

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

/* ==============================================================
   💳 CHECKOUT PROCESS (SIMULATED ORDER PLACEMENT)
--------------------------------------------------------------
   REAL WORLD EXTENSION:
   - Insert into orders table
   - Attach user ID
   - Attach restaurant ID
   - Generate order tracking ID
   - Trigger payment gateway
============================================================== */
if (isset($_POST['checkout'])) {

    if (!empty($_SESSION['cart'])) {

        // CLEAR CART AFTER SUCCESSFUL ORDER
        $_SESSION['cart'] = [];

        // FLASH MESSAGE SYSTEM
        $_SESSION['message'] = [
            'type' => 'success',
            'text' => 'Order placed successfully!'
        ];

    } else {

        $_SESSION['message'] = [
            'type' => 'error',
            'text' => 'Cannot checkout an empty cart!'
        ];
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

/* ==============================================================
   📦 DATA FETCHING LAYER
============================================================== */
$foods = $pdo->query("SELECT * FROM foods")->fetchAll(PDO::FETCH_ASSOC);
$cart  = $_SESSION['cart'];

/* ==============================================================
   🧠 BUSINESS LOGIC: CART VALIDATION
   Determines whether cart UI should be rendered
============================================================== */
$hasItems = false;

foreach ($cart as $item) {
    if ($item['qty'] > 0 && $item['price'] > 0) {
        $hasItems = true;
        break;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Food Delivery System</title>

<style>
/* ==============================================================
   🎨 UI DESIGN SYSTEM
============================================================== */

body {
    font-family: Arial, sans-serif;
    background: #f5f5f5;
    display: flex;
    gap: 20px;
    padding: 20px;
}

/* FOOD LIST PANEL */
.foods {
    width: 65%;
}

/* FOOD CARD COMPONENT */
.food-card {
    background: #ffffff;
    padding: 15px;
    margin-bottom: 12px;
    border-radius: 10px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
}

/* CART PANEL */
.cart {
    width: 35%;
    background: #ffffff;
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
}

/* BUTTON SYSTEM */
button {
    padding: 6px 10px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.add {
    background: #28a745;
    color: white;
}

.minus {
    background: #dc3545;
    color: white;
}

/* CHECKOUT BUTTON */
.checkout {
    width: 100%;
    padding: 12px;
    background: #000;
    color: #fff;
    margin-top: 10px;
}

/* QTY CONTROLS */
.qty-box {
    display: flex;
    gap: 8px;
    margin-top: 8px;
}

/* MESSAGE SYSTEM */
.message {
    padding: 10px;
    margin-bottom: 10px;
    border-radius: 5px;
    color: white;
}

.success { background: #2ecc71; }
.error   { background: #e74c3c; }
</style>

</head>

<body>

<!-- ==============================================================
     🍔 FOOD LIST UI
============================================================== -->
<div class="foods">

<h2>Food Menu</h2>

<?php foreach ($foods as $f): ?>

<div class="food-card">

    <h3><?= htmlspecialchars($f['name']); ?></h3>
    <p>Price: <?= $f['price']; ?> kr</p>

    <!-- ADD TO CART ACTION -->
    <form method="POST">
        <input type="hidden" name="food_id" value="<?= $f['id']; ?>">
        <input type="hidden" name="action" value="add">
        <button class="add">Add +</button>
    </form>

</div>

<?php endforeach; ?>

</div>

<!-- ==============================================================
     🛒 CART UI PANEL
============================================================== -->
<div class="cart">

<h2>Cart</h2>

<!-- FLASH MESSAGE DISPLAY -->
<?php if (isset($_SESSION['message'])): ?>
    <div class="message <?= $_SESSION['message']['type']; ?>">
        <?= $_SESSION['message']['text']; ?>
    </div>
    <?php unset($_SESSION['message']); ?>
<?php endif; ?>

<!-- EMPTY CART STATE -->
<?php if (!$hasItems): ?>

    <p>Your cart is empty</p>

<?php else: ?>

<?php
$total = 0;

/* CART RENDER LOOP */
foreach ($cart as $id => $item):

    $subtotal = $item['price'] * $item['qty'];
    $total += $subtotal;
?>

<div style="border-bottom:1px solid #ddd; padding:10px 0;">

    <b><?= htmlspecialchars($item['name']); ?></b><br>
    <?= $item['price']; ?> × <?= $item['qty']; ?><br>
    Subtotal: <?= $subtotal; ?>

    <!-- QUANTITY CONTROLS -->
    <div class="qty-box">

        <!-- MINUS ACTION -->
        <form method="POST">
            <input type="hidden" name="food_id" value="<?= $id; ?>">
            <input type="hidden" name="action" value="minus">
            <button class="minus">−</button>
        </form>

        <!-- ADD ACTION -->
        <form method="POST">
            <input type="hidden" name="food_id" value="<?= $id; ?>">
            <input type="hidden" name="action" value="add">
            <button class="add">+</button>
        </form>

        <!-- REMOVE ACTION -->
        <a href="?remove=<?= $id; ?>">Remove</a>

    </div>

</div>

<?php endforeach; ?>

<hr>

<h3>Total: <?= $total; ?> kr</h3>

<!-- CHECKOUT ACTION -->
<form method="POST">
    <button name="checkout" class="checkout">Checkout</button>
</form>

<?php endif; ?>

</div>

</body>
</html>