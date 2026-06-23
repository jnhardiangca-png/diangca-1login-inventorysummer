<?php
require 'config.php';
require 'auth.php';
requireLogin();

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: No product ID specified.");
}

$id = (int)$_GET['id'];

// Get product details
$result = $conn->query("
    SELECT p.*
    FROM products p
    WHERE p.id = $id
");

if (!$result || $result->num_rows == 0) {
    die("Error: Product not found.");
}

$product = $result->fetch_assoc();
$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category_id = $_POST['category_id'];
    $supplier_id = $_POST['supplier_id'];

    $stmt = $conn->prepare("
        UPDATE products
        SET name = ?, description = ?, price = ?, stock = ?, category_id = ?, supplier_id = ?
        WHERE id = ?
    ");

    $stmt->bind_param(
        "ssdiiii",
        $name,
        $description,
        $price,
        $stock,
        $category_id,
        $supplier_id,
        $id
    );

    $stmt->execute();

    header("Location: index.php");
    exit;
}

$categories = $conn->query("
    SELECT id, name
    FROM categories
    ORDER BY name
");

$suppliers = $conn->query("
    SELECT id, name
    FROM suppliers
    ORDER BY name
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link rel="stylesheet" href="add_edit.css">
</head>
<body>

<div class="top-header">
    <span>Welcome, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></span>
    <a href="logout.php">Logout</a>
</div>

<div class="main-content">
    <div class="form-container">
        <h2>✏️ Edit Product</h2>

    <?= $message ?>

    <form method="POST">

        <div class="form-group">
            <label>Product Name</label>
            <input
                type="text"
                name="name"
                value="<?= htmlspecialchars($product['name']) ?>"
                required
            >
        </div>

        <div class="form-group">
            <label>Product Description</label>
            <textarea
                name="description"
                required
            ><?= htmlspecialchars($product['description']) ?></textarea>
        </div>

        <div class="form-group">
            <label>Price</label>
            <input
                type="number"
                step="0.01"
                name="price"
                value="<?= $product['price'] ?>"
                required
            >
        </div>

        <div class="form-group">
            <label>Stock Quantity</label>
            <input
                type="number"
                name="stock"
                value="<?= $product['stock'] ?>"
                required
            >
        </div>

        <div class="form-group">
            <label>Genre</label>
            <select name="category_id" required>
                <option value="">-- Select Genre --</option>

                <?php while ($cat = $categories->fetch_assoc()): ?>
                    <option
                        value="<?= $cat['id'] ?>"
                        <?= ($cat['id'] == $product['category_id']) ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Publisher</label>
            <select name="supplier_id" required>
                <option value="">-- Select Publisher --</option>

                <?php while ($sup = $suppliers->fetch_assoc()): ?>
                    <option
                        value="<?= $sup['id'] ?>"
                        <?= ($sup['id'] == $product['supplier_id']) ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($sup['name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="button-group">
            <button type="submit" class="btn">
                Save Product
            </button>

            <a href="index.php" class="btn btn-secondary">
                Cancel
            </a>
        </div>
    <div class="back-link">
            <a href="index.php">← Back to Inventory</a>
        </div>
    </div>    </form>

</div>

</body>
</html>