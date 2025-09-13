<?php
session_start();
require __DIR__ . '/config.php';

// Check if user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Initialize cart in session if not exists
if(!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add product to cart
if(isset($_GET['add'])) {
    $product_id = intval($_GET['add']);
    if(isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += 1; // Increase quantity
    } else {
        $_SESSION['cart'][$product_id] = 1;
    }
    header("Location: cart.php");
    exit;
}

// Remove product from cart
if(isset($_GET['remove'])) {
    $product_id = intval($_GET['remove']);
    if(isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
    }
    header("Location: cart.php");
    exit;
}

// Update quantities
if(isset($_POST['update'])) {
    foreach($_POST['quantity'] as $product_id => $qty){
        $qty = intval($qty);
        if($qty <= 0) {
            unset($_SESSION['cart'][$product_id]);
        } else {
            $_SESSION['cart'][$product_id] = $qty;
        }
    }
    header("Location: cart.php");
    exit;
}

// Fetch product details
$cart_items = [];
$total = 0;
if(!empty($_SESSION['cart'])) {
    $ids = implode(',', array_keys($_SESSION['cart']));
    $products = $mysqli->query("SELECT * FROM products WHERE id IN ($ids)")->fetch_all(MYSQLI_ASSOC);

    foreach($products as $p) {
        $p['quantity'] = $_SESSION['cart'][$p['id']];
        $p['subtotal'] = $p['quantity'] * $p['price'];
        $total += $p['subtotal'];
        $cart_items[] = $p;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Cart - Watch Shop</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<h1>My Cart</h1>
<a href="index.php">Continue Shopping</a> | <a href="logout.php">Logout</a>
<hr>

<?php if(!empty($cart_items)): ?>
<form method="POST">
<table border="1" cellpadding="5">
<tr>
<th>Product</th>
<th>Price</th>
<th>Quantity</th>
<th>Subtotal</th>
<th>Action</th>
</tr>
<?php foreach($cart_items as $item): ?>
<tr>
<td><?= htmlspecialchars($item['name']) ?></td>
<td>Rs <?= number_format($item['price'],2) ?></td>
<td>
    <input type="number" name="quantity[<?= $item['id'] ?>]" value="<?= $item['quantity'] ?>" min="1">
</td>
<td>Rs <?= number_format($item['subtotal'],2) ?></td>
<td><a href="cart.php?remove=<?= $item['id'] ?>">Remove</a></td>
</tr>
<?php endforeach; ?>
<tr>
<td colspan="3" align="right"><strong>Total:</strong></td>
<td colspan="2">Rs <?= number_format($total,2) ?></td>
</tr>
</table>
<br>
<input type="submit" name="update" value="Update Cart">
<a href="checkout.php">Proceed to Checkout</a>
</form>
<?php else: ?>
<p>Your cart is empty. <a href="index.php">Shop Now</a></p>
<?php endif; ?>
</body>
</html>
