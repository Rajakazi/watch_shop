<?php
$host = "localhost";
$db = "watch_shop_db";
$user = "root";
$pass = "Milan@1234";

$mysqli = new mysqli($host, $user, $pass, $db);
if($mysqli->connect_error){
    die("Connection Failed: " . $mysqli->connect_error);
}
?>
