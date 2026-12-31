<?php
require_once 'auth.php';
require_role('user');
include 'db.php';
$user = mysqli_real_escape_string($conn, $_SESSION['user']);

if (isset($_POST['buy'])) {
    $id  = intval($_POST['id']);
    $qty = intval($_POST['qty']);
    $msg = 'Not enough stock.';
    mysqli_begin_transaction($conn);
    if ($qty > 0 && mysqli_query($conn, "UPDATE products SET quantity=quantity-$qty WHERE id=$id AND quantity>=$qty")
        && mysqli_affected_rows($conn) === 1
        && mysqli_query($conn, "INSERT INTO orders (username,product_id,product_name,price,quantity)
              SELECT '$user', id, name, price, $qty FROM products WHERE id=$id")) {
        mysqli_commit($conn);
        $msg = 'Order placed!';
    } else {
        mysqli_rollback($conn);
    }
    $_SESSION['msg'] = $msg;
    header('Location: user_dashboard.php');
    exit();
}
$msg = $_SESSION['msg'] ?? '';
unset($_SESSION['msg']);

$search = trim($_GET['search'] ?? '');
$cat = $_GET['category'] ?? '';
$where = "name LIKE '%" . mysqli_real_escape_string($conn, addcslashes($search, '%_')) . "%'";
if ($cat !== '') $where .= " AND category='" . mysqli_real_escape_string($conn, $cat) . "'";
$products = mysqli_query($conn, "SELECT * FROM products WHERE $where ORDER BY name");
$cats = mysqli_query($conn, "SELECT DISTINCT category FROM products ORDER BY category");
$orders = mysqli_query($conn, "SELECT * FROM orders WHERE username='$user' ORDER BY id DESC");
function e($v) { return htmlspecialchars($v); }
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><title>User Dashboard</title>
<style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 220px;
            background: #2c3e50;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0;
        }

        .sidebar-logo {
            padding: 24px 20px;
            background: #1a252f;
            color: white;
            font-size: 18px;
            font-weight: bold;
            text-align: center;
            border-bottom: 1px solid #3d5166;
        }

        .sidebar-logo p {
            font-size: 11px;
            color: #aaa;
            font-weight: normal;
            margin-top: 3px;
        }

        .nav-menu {
            flex: 1;
            padding: 16px 0;
        }

        .nav-menu a {
            display: block;
            padding: 13px 24px;
            color: #ccc;
            text-decoration: none;
            font-size: 14px;
            border-left: 3px solid transparent;
            transition: background 0.2s;
        }

        .nav-menu a:hover {
            background: #3d5166;
            color: white;
        }

        .nav-menu a.active {
            background: #3d5166;
            color: white;
            border-left: 3px solid #4facfe;
        }

        .nav-menu span {
            margin-right: 8px;
        }

        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid #3d5166;
            color: #aaa;
            font-size: 13px;
        }

        .sidebar-footer strong {
            display: block;
            color: white;
            margin-bottom: 2px;
        }

        /* MAIN */
        .main {
            margin-left: 220px;
            flex: 1;
            padding: 30px;
        }

        .page-title {
            font-size: 22px;
            text-align: center;
            font-weight: bold;
            color: #333;
            margin-bottom: 24px;
        }

        /* STAT CARDS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.1);
            text-align: center;
        }

        .stat-card .value {
            font-size: 28px;
            font-weight: bold;
            color: #4facfe;
            margin-bottom: 6px;
        }

        .stat-card .label {
            font-size: 13px;
            color: #777;
        }

        /* RECENT TABLE */
        .panel {
            background: white;
            border-radius: 8px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .panel-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 20px;
            border-bottom: 1px solid #eee;
        }

        .panel-head h3 {
            font-size: 16px;
            color: #333;
        }

        .panel-head a {
            font-size: 13px;
            color: #4facfe;
            text-decoration: none;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f9f9f9;
            padding: 10px 20px;
            text-align: left;
            font-size: 12px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #eee;
        }

        td {
            padding: 12px 20px;
            font-size: 14px;
            color: #444;
            border-bottom: 1px solid #f0f0f0;
        }

        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #fafcff; }

        .badge {
            display: inline-block;
            padding: 3px 10px;
            background: #e8f4fe;
            color: #4facfe;
            border-radius: 12px;
            font-size: 12px;
        }

        .empty {
            padding: 30px;
            text-align: center;
            color: #aaa;
            font-size: 14px;
        }

        .empty a { color: #4facfe; }
    </style>
</head><body>
<div class="sidebar">
    <div class="sidebar-logo">Product <p>Management System</p></div>
    <div class="nav-menu">
        <a href="user_dashboard.php" class="active"><span>🏠</span> Dashboard</a>
        <a href="#products"><span>🛒</span> Buy Products</a>
        <a href="#orders"><span>🧾</span> My Orders</a>
        <a href="logout.php"><span>🚪</span> Logout</a>
    </div>
    <div class="sidebar-footer"><strong><?= e($_SESSION['user']) ?></strong>Logged in</div>
</div>
<div class="main">
<div class="page-title">User Dashboard</div>
<?php if ($msg): ?><p><strong><?= e($msg) ?></strong></p><?php endif; ?>
<div class="panel"><div class="panel-head"><h3>What You Can Do</h3></div>
<table>
<tr><td>Search and filter</td><td>Find products by name or category</td></tr>
<tr><td>Buy</td><td>Choose a quantity and place an order</td></tr>
<tr><td>Track</td><td>See your own orders and totals</td></tr>
</table></div>
<div class="panel" id="products"><div class="panel-head"><h3>Browse and Buy Products</h3></div>
<form method="GET">
  <input name="search" placeholder="Search name" value="<?= e($search) ?>">
  <select name="category"><option value="">All categories</option>
  <?php foreach ($cats as $c): ?><option <?= $c['category'] === $cat ? 'selected' : '' ?>><?= e($c['category']) ?></option><?php endforeach; ?>
  </select>
  <button>Filter</button>
</form><br>
<table><tr><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Buy</th></tr>
<?php foreach ($products as $p): ?>
<tr><td><?= e($p['name']) ?></td><td><?= e($p['category']) ?></td><td>&#8377;<?= number_format($p['price'], 2) ?></td><td><?= $p['quantity'] ?></td>
<td><?php if ($p['quantity'] > 0): ?><form method="POST"><?= token_field() ?><input type="hidden" name="id" value="<?= $p['id'] ?>">
<input type="number" name="qty" value="1" min="1" max="<?= $p['quantity'] ?>" style="width:60px"> <button name="buy">Buy</button></form>
<?php else: ?>Out of stock<?php endif; ?></td></tr>
<?php endforeach; ?>
</table>
</div>
<div class="panel" id="orders"><div class="panel-head"><h3>My Orders</h3></div>
<table><tr><th>Product</th><th>Qty</th><th>Total</th><th>Date</th></tr>
<?php foreach ($orders as $o): ?>
<tr><td><?= e($o['product_name']) ?></td><td><?= $o['quantity'] ?></td><td>&#8377;<?= number_format($o['price'] * $o['quantity'], 2) ?></td><td><?= $o['created_at'] ?></td></tr>
<?php endforeach; ?>
</table>
</div>
</div>
</body></html>
