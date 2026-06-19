<?php
include 'config.php';

// Validate ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

// FETCH product details
$product = $conn->query("
    SELECT p.*, c.name AS category
    FROM products p
    JOIN categories c ON p.category_id = c.id
    WHERE p.id = $id
")->fetch_assoc();

if (!$product) {
    header("Location: index.php");
    exit;
}

// HANDLE DELETE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn->query("DELETE FROM products WHERE id = $id");
    header("Location: index.php?msg=deleted");
    exit;
}
?>

<h2>Delete Product</h2>

<p><strong>Name:</strong> <?= $product['name'] ?></p>
<p><strong>Category:</strong> <?= $product['category'] ?></p>
<p><strong>Price:</strong> <?= $product['price'] ?></p>
<p><strong>Stock:</strong> <?= $product['stock'] ?></p>

<form method="POST">
    <button type="submit" onclick="return confirm('Are you sure you want to delete this product?')">
        Yes, Delete
    </button>
    <a href="index.php">Cancel</a>
</form>