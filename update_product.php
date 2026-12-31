<?php
require_once 'auth.php';
require_role('admin');
include 'db.php';

// If no ID given, go back
if (!isset($_GET['id'])) {
    header("Location: view_product.php");
    exit();
}

$id     = intval($_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$row    = mysqli_fetch_assoc($result);

if (!$row) {
    header("Location: view_product.php");
    exit();
}

$message = "";
$success = "";

// Handle update form submission
if (isset($_POST['update'])) {
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $price    = floatval($_POST['price']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $quantity = intval($_POST['quantity']);

    $sql = "UPDATE products SET name='$name', price='$price', category='$category', quantity='$quantity' WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: view_product.php");
        exit();
    } else {
        $message = "Update Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Product</title>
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
            width: 420px;
            margin: 40px auto;
            background: white;
            padding: 28px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        h3 {
            margin-top: 0;
            color: #333;
            text-align: center;
        }

        .form-group {
            margin-bottom: 14px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 4px;
            color: #333;
            font-size: 14px;
        }

        input, select {
            width: calc(100% - 18px);
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        select {
            width: 100%;
        }

        .id-box {
            width: calc(100% - 18px);
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
            background: #f0f0f0;
            color: #666;
        }

        .btn-row {
            display: flex;
            gap: 10px;
            margin-top: 6px;
        }

        button {
            flex: 1;
            padding: 10px;
            border: none;
            color: white;
            font-size: 15px;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn-update {
            background: #4facfe;
        }

        .btn-update:hover {
            background: #007bff;
        }

        .btn-cancel {
            background: #aaa;
            text-decoration: none;
            text-align: center;
            line-height: 1.6;
        }

        .btn-cancel:hover {
            background: #888;
        }

        .message {
            color: red;
            margin-bottom: 12px;
            font-size: 14px;
            text-align: center;
        }
    </style>

</head>
<body>

<div class="header">
    <h2>Update Product</h2>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <h3>Edit Product </h3>

    <?php if (!empty($message)) echo '<div class="message">' . htmlspecialchars($message) . '</div>'; ?>

    <form method="POST" action="update_product.php?id=<?php echo $id; ?>
<?php echo token_field(); ?>">

        <div class="form-group">
            <label>Product ID</label>
            <div class="id-box"><?php echo htmlspecialchars($row['id']); ?></div>
        </div>

        <div class="form-group">
            <label for="name">Product Name</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>
        </div>

        <div class="form-group">
            <label for="category">Product Category</label>
            <select id="category" name="category" required>
                <?php
                $categories = ["Electronics","Clothing","Food & Beverages","Home & Kitchen","Sports","Books","Toys","Health & Beauty","Automotive","Other"];
                foreach ($categories as $cat) {
                    $selected = ($row['category'] === $cat) ? 'selected' : '';
                    echo "<option value=\"$cat\" $selected>$cat</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label for="price">Price (₹)</label>
            <input type="number" step="0.01" min="0" id="price" name="price" value="<?php echo htmlspecialchars($row['price']); ?>" required>
        </div>

        <div class="form-group">
            <label for="quantity">Quantity</label>
            <input type="number" id="quantity" name="quantity" value="<?php echo htmlspecialchars($row['quantity']); ?>" min="0" required>
        </div>

        <div class="btn-row">
            <button type="submit" name="update" class="btn-update">Update Product</button>
            <a href="view_product.php" class="btn-cancel">Cancel</a>
        </div>

    </form>
</div>

</body>
</html>
