<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Watch Shop</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<h1>Welcome Admin</h1>
<nav>
    <a href="products.php">Products</a> | 
    <a href="categories.php">Categories</a> | 
    <a href="orders.php">Orders</a> | 
    <a href="logout.php">Logout</a>
</nav>
<hr>
<p>This is your admin dashboard. You can manage products, categories, and orders here.</p>
</body>
</html>
