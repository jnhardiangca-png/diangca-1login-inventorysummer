<?php
include 'config.php';
include 'auth.php';
requireLogin();

// Check if ID exists
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: No product ID specified.");
}

$id = (int)$_GET['id'];

// Get product details
$result = mysqli_query(
    $conn,
    "SELECT p.*, c.name AS category
     FROM products p
     LEFT JOIN categories c ON p.category_id = c.id
     WHERE p.id = $id"
);

// Check if product exists
if (!$result || mysqli_num_rows($result) == 0) {
    die("Error: Product not found.");
}

$product = mysqli_fetch_assoc($result);

// Delete product
if (isset($_POST['confirm_delete'])) {

    mysqli_query($conn, "DELETE FROM products WHERE id = $id");

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div style="text-align: right; padding: 15px; background: #f5f5f5;">
    <span>Welcome, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></span>
    <a href="logout.php" style="margin-left: 15px; color: #d32f2f;">Logout</a>
</div>

<div class="container">

    <h1>Delete Product</h1>

    <h3>Are you sure you want to delete this product?</h3>

    <p><strong>Name:</strong> <?php echo htmlspecialchars($product['name']); ?></p>

    <p><strong>Category:</strong> <?php echo htmlspecialchars($product['category']); ?></p>

    <p>
        <strong>Price:</strong>
        ₱<?php echo number_format($product['price'], 2); ?>
    </p>

    <p>
        <strong>Stock:</strong>
        <?php echo $product['stock']; ?>
    </p>

    <form method="POST">
        <button type="submit" name="confirm_delete">
            Yes, Delete
        </button>

        <a href="index.php">Cancel</a>
    </form>

</div>

</body>
</html>