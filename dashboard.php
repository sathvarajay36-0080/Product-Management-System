<?php
require_once 'auth.php';
require_role('admin');
include 'db.php';

$username = htmlspecialchars($_SESSION['user']);

$total_products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM products"))['c'];
$total_qty      = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(quantity) as c FROM products"))['c'] ?? 0;
$total_value    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(price * quantity) as c FROM products"))['c'] ?? 0;
$total_cats     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT category) as c FROM products"))['c'];

$recent = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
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

</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-logo">
        Product 
        <p>Management System</p>
    </div>

    <div class="nav-menu">
        <a href="dashboard.php" class="active"><span>🏠</span> Dashboard</a>
        <a href="view_product.php"><span>📋</span> View Products</a>
        <a href="add_product.php"><span>➕</span> Add Product</a>
        <a href="orders.php"><span>🧾</span> Orders</a>
        <a href="logout.php" onclick="return confirm('Are you sure you want to logout?');"><span>🚪</span> Logout</a>
    </div>

    <div class="sidebar-footer">
        <strong><?php echo $username; ?></strong>
        Logged in
    </div>
</div>

<!-- MAIN -->
<div class="main">

    <div class="page-title">Admin Dashboard</div>

    <!-- STATS -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="label">Total Products</div>
            <div class="value"><?php echo $total_products; ?></div>
            
        </div>
        <div class="stat-card">
            <div class="label">Categories</div>
            <div class="value"><?php echo $total_cats; ?></div>
            
        </div>
        <div class="stat-card">
               <div class="label">Total Stock</div>
            <div class="value"><?php echo number_format($total_qty); ?></div>
         
        </div>
        <div class="stat-card">
            <div class="label">Total Value</div>
            <div class="value">&#8377;<?php echo number_format($total_value, 0); ?></div>
            
        </div>
    </div>

    <div class="panel">
        <div class="panel-head"><h3>Admin Actions</h3></div>
        <table>
            <tr><th>Action</th><th>What you can do</th><th></th></tr>
            <tr><td>Add product</td><td>Enter name, price, category and quantity</td><td><a href="add_product.php">Open</a></td></tr>
            <tr><td>Manage products</td><td>View, edit or delete any product</td><td><a href="view_product.php">Open</a></td></tr>
            <tr><td>Orders</td><td>See what each user has bought</td><td><a href="orders.php">Open</a></td></tr>
        </table>
    </div>


    <!-- RECENT PRODUCTS -->
    <div class="panel">
        <div class="panel-head">
            <h3>Recent Products</h3>
            <a href="view_product.php">View all</a>
        </div>

        <?php if (mysqli_num_rows($recent) === 0): ?>
            <div class="empty">No products yet. <a href="add_product.php">Add your first one</a>.</div>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Quantity</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($p = mysqli_fetch_assoc($recent)): ?>
            <tr>
                <td><?php echo $p['id']; ?></td>
                <td><span class="badge"><?php echo htmlspecialchars($p['name']); ?></span></td>
                <td><span class="badge"><?php echo htmlspecialchars($p['category']); ?></span></td>
                <td>&#8377;<?php echo number_format($p['price'], 2); ?></td>
                <td><?php echo $p['quantity']; ?></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>

</div>

</body>
</html>
