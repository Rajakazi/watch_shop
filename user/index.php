<?php
// Error display on for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start session
session_start();

// Include database config
require __DIR__ . '/config.php';

// Check if user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

// Get user info
$user_id = $_SESSION['user_id'];
$stmt = $mysqli->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i",$user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Fetch products from DB
$products = $mysqli->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id=c.id")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Watch Shop</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <h1>Welcome, <?= htmlspecialchars($user['name']) ?>!</h1>
    <a href="cart.php">Cart</a> | <a href="logout.php">Logout</a>
    <hr>

    <h2>Our Products</h2>
    <div class="product-grid">
        <?php if(!empty($products)): ?>
            <?php foreach($products as $p): ?>
                <div class="product-card">
                    <?php if($p['image'] && file_exists('../uploads/'.$p['image'])): ?>
                        <img src="../uploads/<?= htmlspecialchars($p['image']) ?>" width="150">
                    <?php else: ?>
                        <img src="../assets/img/no-image.png" width="150">
                    <?php endif; ?>
                    <h3><?= htmlspecialchars($p['name']) ?></h3>
                    <p>Category: <?= htmlspecialchars($p['category_name']) ?></p>
                    <p>Price: Rs <?= number_format($p['price'],2) ?></p>
                    <a href="product_details.php?id=<?= $p['id'] ?>">View Details</a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No products found.</p>
        <?php endif; ?>
    </div>

    <style>
    .product-grid { display:flex; flex-wrap:wrap; gap:15px; }
    .product-card { border:1px solid #ccc; padding:10px; width:180px; text-align:center; background:#fff; }
    </style>
</body>
</html>
