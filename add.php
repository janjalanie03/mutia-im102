<?php
include 'config.php';

$categories = $conn->query("SELECT id, name FROM categories ORDER BY name");
$suppliers = $conn->query("SELECT id, name FROM suppliers ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = (float) $_POST['price'];
    $stock = (int) $_POST['stock'];
    $category_id = (int) $_POST['category_id'];
    $supplier_id = (int) $_POST['supplier_id'];

    if (
        !empty($name) &&
        !empty($description) &&
        $price > 0 &&
        $stock >= 0 &&
        $category_id > 0 &&
        $supplier_id > 0
    ) {

        $name = $conn->real_escape_string($name);
        $description = $conn->real_escape_string($description);

        $sql = "INSERT INTO products
                (name, description, price, stock, category_id, supplier_id)
                VALUES
                ('$name', '$description', $price, $stock, $category_id, $supplier_id)";

        if ($conn->query($sql)) {
            header("Location: index.php");
            exit();
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Add Product</h1>

    <div class="button-group" style="margin-bottom: 30px;">
        <a href="index.php" class="btn btn-primary">← Back to Inventory</a>
    </div>

    <div class="form-container">
        <form method="POST" class="form-box">
            <div>
                <label for="name"><strong>Product Name</strong></label>
                <input type="text" id="name" name="name" placeholder="Enter product name" required>
            </div>

            <div>
                <label for="description"><strong>Description</strong></label>
                <textarea id="description" name="description" placeholder="Enter product description" required></textarea>
            </div>

            <div>
                <label for="price"><strong>Price</strong></label>
                <input type="number" id="price" step="0.01" name="price" placeholder="Enter price" required>
            </div>

            <div>
                <label for="stock"><strong>Stock</strong></label>
                <input type="number" id="stock" name="stock" placeholder="Enter stock quantity" required>
            </div>

            <div>
                <label for="category_id"><strong>Category</strong></label>
                <select id="category_id" name="category_id" required>
                    <option value="">-- Select Category --</option>
                    <?php while($cat = $categories->fetch_assoc()) { ?>
                        <option value="<?= $cat['id'] ?>">
                            <?= $cat['name'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div>
                <label for="supplier_id"><strong>Supplier</strong></label>
                <select id="supplier_id" name="supplier_id" required>
                    <option value="">-- Select Supplier --</option>
                    <?php while($sup = $suppliers->fetch_assoc()) { ?>
                        <option value="<?= $sup['id'] ?>">
                            <?= $sup['name'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <button type="submit">Save Product</button>
        </form>
    </div>

</div>

</body>
</html>