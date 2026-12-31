<?php
require_once 'auth.php';
require_role('admin');
include 'db.php';

// DELETE
if (isset($_POST['delete'])) {
    $id  = intval($_POST['id']);
    $sql = "DELETE FROM products WHERE id=$id";
    mysqli_query($conn, $sql);
    header("Location: view_product.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Products</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
        }

        .header {
            background: #4facfe;
            color: white;
            padding: 15px;
            text-align: center;
            position: relative;
        }

        .header a {
            position: absolute;
            right: 20px;
            top: 18px;
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            width: 95%;
            max-width: 1000px;
            margin: 30px auto;
        }

        .actions {
            margin-bottom: 15px;
        }

        .actions a {
            display: inline-block;
            margin-right: 10px;
            padding: 8px 14px;
            background: #4facfe;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .actions a:hover {
            background: #007bff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th {
            background: #4facfe;
            color: white;
            padding: 11px 10px;
            border: 1px solid #b0d4f1;
            text-align: center;
        }

        td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: center;
            vertical-align: middle;
        }

        tr:hover {
            background: #f0f8ff;
        }

        .btn-edit {
            background: #f0a500;
            color: white;
            border: none;
            padding: 6px 14px;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            margin-right: 4px;
        }

        .btn-edit:hover {
            background: #c98500;
        }

        .btn-delete {
            background: red;
            color: white;
            border: none;
            padding: 6px 14px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-delete:hover {
            background: #cc0000;
        }

        .no-data {
            text-align: center;
            color: #888;
            padding: 20px;
        }

        @media (max-width: 768px) {
            table, thead, tbody, th, td, tr { display: block; width: 100%; }
            tr { margin-bottom: 15px; background: white; border: 1px solid #ccc; padding: 10px; }
            td { text-align: left; border: none; padding: 5px 0; }
        }
    </style>

</head>
<body>

<div class="header">
    <h2>View Products</h2>
    <a href="logout.php">Logout</a>
</div>

<div class="container">

    <div class="actions">
        <a href="dashboard.php">Dashboard</a>
        <a href="add_product.php">Add Product</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Price (₹)</th>
                <th>Quantity</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM products");
        if (mysqli_num_rows($result) === 0) {
            echo '<tr><td colspan="6" class="no-data">No products found. <a href="add_product.php">Add one now</a>.</td></tr>';
        }
        while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <tr>
            <td><?php echo htmlspecialchars($row['id']); ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['category']); ?></td>
            <td>&#8377;<?php echo number_format($row['price'], 2); ?></td>
            <td><?php echo htmlspecialchars($row['quantity']); ?></td>
            <td>
                <!-- EDIT: goes to update page -->
                <a href="update_product.php?id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>

                <!-- DELETE -->
                <form method="POST" action="view_product.php" style="display:inline;">
<?php echo token_field(); ?>
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <button type="submit" name="delete" class="btn-delete"
                        onclick="return confirm('Are you sure you want to delete this product?');">Delete</button>
                </form>
            </td>
        </tr>
        <?php } ?>
        </tbody>
    </table>

</div>

</body>
</html>
