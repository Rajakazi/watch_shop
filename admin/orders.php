<?php
session_start();
require 'config.php';
if(!isset($_SESSION['admin_id'])) header("Location: login.php");

$orders = $mysqli->query("SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id=u.id")->fetch_all(MYSQLI_ASSOC);
?>

<h2>Orders</h2>
<table border="1">
<tr>
<th>ID</th><th>User</th><th>Total</th><th>Status</th><th>Face Scan</th><th>Action</th></tr>
<?php foreach($orders as $o): ?>
<tr>
<td><?= $o['id'] ?></td>
<td><?= $o['user_name'] ?></td>
<td><?= $o['total_amount'] ?></td>
<td><?= $o['status'] ?></td>
<td><img src="../uploads/<?= $o['face_scan_img'] ?>" width="50"></td>
<td>
<form method="POST" action="update_order.php">
<input type="hidden" name="order_id" value="<?= $o['id'] ?>">
<select name="status">
  <option value="pending" <?= $o['status']=='pending'?'selected':'' ?>>Pending</option>
  <option value="processing" <?= $o['status']=='processing'?'selected':'' ?>>Processing</option>
  <option value="delivered" <?= $o['status']=='delivered'?'selected':'' ?>>Delivered</option>
</select>
<input type="submit" value="Update">
</form>
</td>
</tr>
<?php endforeach; ?>
</table>
