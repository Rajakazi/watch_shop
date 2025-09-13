<?php
session_start();
require 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");

if(isset($_POST['place_order'])){
    $user_id = $_SESSION['user_id'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $face_img = $_POST['face_image'];

    // Save face image
    $img = str_replace('data:image/png;base64,', '', $face_img);
    $img = str_replace(' ', '+', $img);
    $filename = uniqid() . '.png';
    file_put_contents('../uploads/'.$filename, base64_decode($img));

    // Save order
    $total_amount = 1000; // example, should calculate from cart
    $stmt = $mysqli->prepare("INSERT INTO orders (user_id,total_amount,mobile,email,face_scan_img) VALUES (?,?,?,?,?)");
    $stmt->bind_param("idsss",$user_id,$total_amount,$mobile,$email,$filename);
    $stmt->execute();
    echo "Order placed successfully!";
}
?>

<h3>Face Scan Verification</h3>
<video id="webcam" autoplay width="320" height="240"></video>
<button id="capture">Capture Face</button>
<canvas id="canvas" style="display:none;"></canvas>

<form method="POST">
    Mobile: <input type="text" name="mobile" required><br>
    Email: <input type="email" name="email" required><br>
    <input type="hidden" name="face_image" id="face_image">
    <input type="submit" name="place_order" value="Place Order">
</form>

<script src="../assets/js/face_scan.js"></script>
