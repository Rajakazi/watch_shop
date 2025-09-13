<?php
session_start();
require 'config.php';
if(!isset($_SESSION['admin_id'])) header("Location: login.php");

if(isset($_POST['order_id'])){
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    $stmt = $mysqli->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt->bind_param("si",$status,$order_id);
    $stmt->execute();
    header("Location: orders.php");
}
?>
