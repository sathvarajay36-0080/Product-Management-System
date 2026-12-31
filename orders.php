<?php
require_once 'auth.php';
require_role('admin');
include 'db.php';
$orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Orders</title><link rel="stylesheet" href="style.css"></head>
<body>
<header><strong>All Orders</strong><span><a href="dashboard.php">Dashboard</a><a href="logout.php">Logout</a></span></header>
<main><table><tr><th>User</th><th>Product</th><th>Qty</th><th>Total</th><th>Date</th></tr>
<?php foreach ($orders as $o): ?>
<tr><td><?= htmlspecialchars($o['username']) ?></td><td><?= htmlspecialchars($o['product_name']) ?></td><td><?= $o['quantity'] ?></td>
<td>&#8377;<?= number_format($o['price'] * $o['quantity'], 2) ?></td><td><?= $o['created_at'] ?></td></tr>
<?php endforeach; ?>
</table></main></body></html>
