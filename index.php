<?php
include 'config.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';
$category = isset($_GET['category']) ? $_GET['category'] : '';

$sql = "
SELECT
    p.id,
    p.name,
    p.description,
    p.price,
    p.stock,
    c.name AS category_name,
    s.name AS supplier_name,
    p.created_at
FROM products p
JOIN categories c ON p.category_id = c.id
JOIN suppliers s ON p.supplier_id = s.id
WHERE 1=1
";

if (!empty($search)) {
    $search = mysqli_real_escape_string($conn, $search);
    $sql .= "
        AND (
            p.name LIKE '%$search%'
            OR p.description LIKE '%$search%'
        )
    ";
}

if (!empty($category)) {
    $category = mysqli_real_escape_string($conn, $category);
    $sql .= " AND c.name = '$category'";
}

$sql .= " ORDER BY p.id";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query Error: " . mysqli_error($conn));
}

$statsSql = "
SELECT
    COUNT(*) AS total_products,
    SUM(p.stock) AS total_stock,
    SUM(p.price * p.stock) AS total_value,
    SUM(CASE WHEN p.stock < 20 THEN 1 ELSE 0 END) AS low_stock
FROM products p
JOIN categories c ON p.category_id = c.id
WHERE 1=1
";

if (!empty($search)) {
    $statsSql .= "
        AND (
            p.name LIKE '%$search%'
            OR p.description LIKE '%$search%'
        )
    ";
}

if (!empty($category)) {
    $statsSql .= " AND c.name = '$category'";
}

$stats = mysqli_fetch_assoc(mysqli_query($conn, $statsSql));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inventory System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Product Inventory</h1>

    <div class="button-group" style="margin-bottom: 20px;">
        <a href="add.php" class="btn btn-primary">+ Add Product</a>
    </div>

    <div class="filter-section" style="justify-content: space-between;">
        <form method="GET" style="display: flex; gap: 15px; align-items: center; flex: 1;">
            <input type="text" name="search" placeholder="Search products..." value="<?= htmlspecialchars($search) ?>">
            <select name="category">
                <option value="">All Categories</option>
                <?php
                    $categories = mysqli_query(
                        $conn,
                        "SELECT DISTINCT name FROM categories ORDER BY name"
                    );

                    while ($c = mysqli_fetch_assoc($categories)) {
                    ?>
                        <option
                            value="<?= $c['name'] ?>"
                            <?= $category == $c['name'] ? 'selected' : '' ?>
                        >
                            <?= $c['name'] ?>
                        </option>
                    <?php } ?>
            </select>
            <button type="submit" class="btn btn-primary" style="margin: 0;">Filter</button>
        </form>
        <a href="report.php" class="btn btn-success">View Reports</a>
    </div>

    <div class="stats-section">
        <div class="stat-card">
            <h3>Total Products</h3>
            <p><?= $stats['total_products'] ?></p>
        </div>

        <div class="stat-card">
            <h3>Total Stock</h3>
            <p><?= $stats['total_stock'] ?></p>
        </div>

        <div class="stat-card">
            <h3>Inventory Value</h3>
            <p>₱<?= number_format($stats['total_value'], 2) ?></p>
        </div>

        <div class="stat-card">
            <h3>Low Stock Items</h3>
            <p><?= $stats['low_stock'] ?></p>
        </div>
    </div>

    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Product</th>
                <th>Description</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Category</th>
                <th>Supplier</th>
                <th>Created At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['description']; ?></td>
                <td>₱<?php echo number_format($row['price'], 2); ?></td>
                <td><?php echo $row['stock']; ?></td>
                <td><?php echo $row['category_name']; ?></td>
                <td><?php echo $row['supplier_name']; ?></td>
                <td><?php echo $row['created_at']; ?></td>
                <td>
                    <div class="action-buttons">
                        <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                        <a href="delete.php?id=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Delete this product?')">Delete</a>
                    </div>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

</div>

</body>
</html>