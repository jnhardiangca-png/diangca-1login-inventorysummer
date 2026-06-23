<?php
require_once 'config.php';
require_once 'auth.php';
requireLogin();

$search = $_GET['search'] ?? '';
$genre = $_GET['category'] ?? '';

$sql = "
SELECT p.*, c.name AS genre_name, s.name AS publisher_name
FROM products p
JOIN categories c ON p.category_id = c.id
JOIN suppliers s ON p.supplier_id = s.id
WHERE 1=1
";

if (!empty($search)) {
    $search = $conn->real_escape_string($search);

    $sql .= "
    AND (
        p.name LIKE '%$search%'
        OR p.description LIKE '%$search%'
    )
    ";
}

if (!empty($genre)) {
    $genre = $conn->real_escape_string($genre);

    $sql .= "
    AND c.name = '$genre'
    ";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Inventory</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div style="text-align: right; margin-bottom: 15px;">
        <span>Welcome, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></span>
        <a href="logout.php" style="margin-left: 15px; color: #d32f2f;">Logout</a>
    </div>

    <div class="top-actions">
        <a href="add.php" class="add-btn">+ Add Product</a>
    </div>

    <h2>Library Inventory System</h2>

<?php
$genres = $conn->query("
    SELECT DISTINCT name
    FROM categories
    ORDER BY name
");

$stats_sql = "
SELECT
    COUNT(*) AS total_products,
    SUM(stock) AS total_copies,
    SUM(price * stock) AS total_value,
    SUM(CASE WHEN stock < 20 THEN 1 ELSE 0 END) AS low_stock
FROM products p
JOIN categories c ON p.category_id = c.id
WHERE 1=1
";

if (!empty($search)) {
    $stats_sql .= "
    AND (
        p.name LIKE '%$search%'
        OR p.description LIKE '%$search%'
    )
    ";
}

if (!empty($genre)) {
    $stats_sql .= "
    AND c.name = '$genre'
    ";
}

$stats = $conn->query($stats_sql)->fetch_assoc();
?>

<!-- FILTER FORM -->
<form method="GET">
    <input
        type="text"
        name="search"
        placeholder="Search products..."
        value="<?= htmlspecialchars($search) ?>"
    >

    <select name="category">
        <option value="">All Genres</option>

        <?php while ($g = $genres->fetch_assoc()): ?>
            <option
                value="<?= $g['name'] ?>"
                <?= ($genre == $g['name']) ? 'selected' : '' ?>
            >
                <?= $g['name'] ?>
            </option>
        <?php endwhile; ?>
    </select>

    <button type="submit">Filter</button>
</form>

<!-- STATS CARDS -->
<div class="cards">

    <div class="card">
        <h3><?= $stats['total_products'] ?></h3>
        <p>Total Products</p>
    </div>

    <div class="card">
        <h3><?= $stats['total_copies'] ?></h3>
        <p>Total Copies</p>
    </div>

    <div class="card">
        <h3>₱<?= number_format($stats['total_value'], 2) ?></h3>
        <p>Library Value</p>
    </div>

    <div class="card">
        <h3><?= $stats['low_stock'] ?></h3>
        <p>Low Stock Products</p>
    </div>

</div>

<!-- TABLE -->
<table border="1" cellpadding="10" cellspacing="0">

    <tr class="title">
        <th>Product Name</th>
        <th>Category</th>
        <th>Description</th>
        <th>Price</th>
        <th>Stock</th>
        <th>Supplier</th>
        <th>Action</th>
        <th>Delete</th>
    </tr>

    <?php if ($result->num_rows > 0): ?>

        <?php while ($row = $result->fetch_assoc()): ?>
        <tr class="<?= ($row['stock'] < 20) ? 'low-stock' : '' ?>">

            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['genre_name']) ?></td>
            <td><?= htmlspecialchars($row['description']) ?></td>
            <td>₱<?= number_format($row['price'], 2) ?></td>
            <td><?= $row['stock'] ?></td>
            <td><?= htmlspecialchars($row['publisher_name']) ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id'] ?>" class="btn">
                    Edit Product
                </a>
            </td>
            <td>
                <a href="delete.php?id=<?= $row['id'] ?>" class="btn" onclick="return confirm('Are you sure?')">
                    Delete
                </a>
            </td>

        </tr>
        <?php endwhile; ?>

    <?php else: ?>

        <tr>
            <td colspan="8">No products found.</td>
        </tr>

    <?php endif; ?>

</table>

<p class="count">
    Total Products: <?= $result->num_rows ?>
</p>

</div>

</body>
</html>