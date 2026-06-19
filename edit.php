<?php
include 'config.php';

$id = (int)$_GET['id'];

$product = $conn->query("
    SELECT *
    FROM products
    WHERE id = $id
")->fetch_assoc();

if (!$product) {
    die("Product not found.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $conn->real_escape_string(trim($_POST['name']));
    $description = $conn->real_escape_string(trim($_POST['description']));
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $category_id = (int)$_POST['category_id'];
    $supplier_id = (int)$_POST['supplier_id'];

    $sql = "
        UPDATE products
        SET
            name = '$name',
            description = '$description',
            price = $price,
            stock = $stock,
            category_id = $category_id,
            supplier_id = $supplier_id
        WHERE id = $id
    ";

    if ($conn->query($sql)) {
        header("Location: index.php");
        exit();
    } else {
        echo $conn->error;
    }
}

$categories = $conn->query("SELECT id, name FROM categories ORDER BY name");
$suppliers = $conn->query("SELECT id, name FROM suppliers ORDER BY name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Edit Product</h1>

    <div class="button-group" style="margin-bottom: 30px;">
        <a href="add.php" class="btn btn-primary">+ Add Product</a>
        <a href="report.php" class="btn btn-success">📊 View Reports</a>
        <a href="index.php" class="btn" style="background-color: #6c757d; color: white;">← Back</a>
    </div>

    <div class="form-container">
        <form method="POST" class="form-box">
               value="<?= htmlspecialchars($product['name']) ?>" required>
    </p>

    <p>
        <label>Description</label><br>
        <textarea name="description" required><?= htmlspecialchars($product['description']) ?></textarea>
    </p>

    <p>
        <label>Price</label><br>
        <input type="number" step="0.01" name="price"
               value="<?= $product['price'] ?>" required>
    </p>

    <p>
        <label>Stock</label><br>
        <input type="number" name="stock"
               value="<?= $product['stock'] ?>" required>
    </p>

    <p>
        <label>Category</label><br>
        <select name="category_id" required>

            <?php while($cat = $categories->fetch_assoc()) { ?>

                <option value="<?= $cat['id'] ?>"
                    <?= ($cat['id'] == $product['category_id']) ? 'selected' : '' ?>>
                    <?= $cat['name'] ?>
                </option>

            <?php } ?>

        </select>
    </p>

    <p>
        <label>Supplier</label><br>
        <select name="supplier_id" required>

            <?php while($sup = $suppliers->fetch_assoc()) { ?>

                <option value="<?= $sup['id'] ?>"
                    <?= ($sup['id'] == $product['supplier_id']) ? 'selected' : '' ?>>
                    <?= $sup['name'] ?>
                </option>

            <?php } ?>

        </select>
    </p>

    <button type="submit">Update Product</button>

</form>

<p><a href="index.php">Back</a></p>

</div>

</body>
</html>