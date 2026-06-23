<?php
require 'config.php';
require 'auth.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category_id = $_POST['category_id'];
    $supplier_id = $_POST['supplier_id'];

    $stmt = $conn->prepare("
        INSERT INTO products
        (name, description, price, stock, category_id, supplier_id)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "ssdiii",
        $name,
        $description,
        $price,
        $stock,
        $category_id,
        $supplier_id
    );

    $stmt->execute();

    header("Location: index.php");
    exit;
}

$genres = $conn->query("
    SELECT id, name
    FROM categories
    ORDER BY name
");

$publishers = $conn->query("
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
    <title>Add Product</title>
    <link rel="stylesheet" href="add_edit.css">
</head>
<body>

<div class="top-header">
    <span>Welcome, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></span>
    <a href="logout.php">Logout</a>
</div>

<div class="main-content">
    <div class="form-container">
        <h2>� Add New Product</h2>

    <form method="POST">

        <div class="form-group">
            <label>Product Name</label>
            <input
                type="text"
                name="name"
                placeholder="Enter product name"
                required
            >
        </div>

        <div class="form-group">
            <label>Product Description</label>
            <textarea
                name="description"
                placeholder="Enter product description"
                required
            ></textarea>
        </div>

        <div class="form-group">
            <label>Price</label>
            <input
                type="number"
                step="0.01"
                name="price"
                placeholder="0.00"
                required
            >
        </div>

        <div class="form-group">
            <label>Stock Quantity</label>
            <input
                type="number"
                name="stock"
                placeholder="Enter stock quantity"
                required
            >
        </div>

        <div class="form-group">
            <label>Genre</label>
            <select name="category_id" required>
                <option value="">-- Select Genre --</option>

                <?php while ($genre = $genres->fetch_assoc()): ?>
                    <option value="<?= $genre['id'] ?>">
                        <?= htmlspecialchars($genre['name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Publisher</label>
            <select name="supplier_id" required>
                <option value="">-- Select Publisher --</option>

                <?php while ($publisher = $publishers->fetch_assoc()): ?>
                    <option value="<?= $publisher['id'] ?>">
                        <?= htmlspecialchars($publisher['name']) ?>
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
    </div>
</div>

</body>
</html>