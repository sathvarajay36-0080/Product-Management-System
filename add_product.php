<?php
require_once 'auth.php';
require_role('admin');
include 'db.php';

if (isset($_POST['add'])) {
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $price    = floatval($_POST['price']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $quantity = intval($_POST['quantity']);

    $sql = "INSERT INTO products (name, price, category, quantity)
            VALUES ('$name', '$price', '$category', '$quantity')";
    if (mysqli_query($conn, $sql)) {
        header("Location: add_product.php");
        exit();
    } else {
        $message = "Insert Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Add Product</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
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

        input,
        select {
            width: calc(100% - 18px);
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        select {
            width: 100%;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #4facfe;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 6px;
        }

        button:hover {
            background: #007bff;
        }

        .message {
            color: red;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .success {
            color: green;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .nav-links {
            margin-top: 18px;
            text-align: center;
        }

        .nav-links a {
            color: #007bff;
            text-decoration: none;
            margin: 0 10px;
        }
    </style>

</head>

<body>
    <div class="header">
        <h2>Add Product</h2>
        <a href="logout.php">Logout</a>
    </div>

    <div class="container">

        <?php if (!empty($message)) {
            echo '<div class="message">' . htmlspecialchars($message) . '</div>';
        } ?>

        <form method="POST" action="add_product.php">
<?php echo token_field(); ?>

            <div class="form-group">
                <label for="name">Product Name</label>
                <input type="text" id="name" name="name" placeholder="Enter Product Name" required>
            </div>

            <div class="form-group">
                <label for="price">Price (₹)</label>
                <input type="number" step="0.01" min="0" id="price" name="price" placeholder="Enter Price" required>
            </div>

            <div class="form-group">
                <label for="category">Product Category</label>
                <select id="category" name="category" required>
                    <option value="">-- Select Category --</option>
                    <option value="Electronics">Electronics</option>
                    <option value="Clothing">Clothing</option>
                    <option value="Food & Beverages">Food &amp; Beverages</option>
                    <option value="Home & Kitchen">Home &amp; Kitchen</option>
                    <option value="Sports">Sports</option>
                    <option value="Books">Books</option>
                    <option value="Toys">Toys</option>
                    <option value="Health & Beauty">Health &amp; Beauty</option>
                    <option value="Automotive">Automotive</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div class="form-group">
                <label for="quantity">Quantity</label>
                <input type="number" id="quantity" name="quantity" placeholder="Enter Quantity" min="0" required>
            </div>

            <button type="submit" name="add">Add Product</button>
        </form>

        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="view_product.php">View Products</a>
        </div>
    </div>
</body>

</html>
