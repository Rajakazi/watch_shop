<?php
require 'config.php';

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $mysqli->prepare("INSERT INTO users (name,email,phone,password) VALUES (?,?,?,?)");
    $stmt->bind_param("ssss",$name,$email,$phone,$password);
    if($stmt->execute()){
        echo "Registration सफल भयो। <a href='login.php'>Login</a>";
    } else {
        echo "Error: " . $mysqli->error;
    }
}
?>

<form method="POST">
    Name: <input type="text" name="name" required><br>
    Email: <input type="email" name="email" required><br>
    Phone: <input type="text" name="phone" required><br>
    Password: <input type="password" name="password" required><br>
    <input type="submit" name="register" value="Register">
</form>
