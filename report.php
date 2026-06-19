<?php
include 'config.php';
?>

<style>
    body {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
        background-color: #f5f5f5;
        padding: 40px 20px;
        margin: 0;
    }
    .container {
        max-width: 1200px;
        margin: 0 auto;
        background-color: white;
        padding: 40px;
        border-radius: 8px;
    }
    h1 {
        font-size: 28px;
        font-weight: 600;
        color: #333;
        margin: 0 0 30px 0;
    }
    .back-link {
        display: inline-block;
        margin-bottom: 20px;
        color: #0066cc;
        text-decoration: none;
        font-size: 14px;
    }
    .back-link:hover {
        text-decoration: underline;
    }
    .summary-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 50px;
    }
    .card {
        background: white;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 25px;
        text-align: center;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    .card-title {
        font-size: 14px;
        color: #666;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 15px;
    }
    .card-value {
        font-size: 32px;
        font-weight: 700;
        color: #0066cc;
    }
    .report-section {
        margin-bottom: 40px;
    }
    .section-title {
        font-size: 18px;
        font-weight: 600;
        color: #333;
        margin-bottom: 20px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        border-radius: 8px;
        overflow: hidden;
    }
    table thead tr {
        background-color: #0066cc;
        color: white;
    }
    table th {
        padding: 16px;
        text-align: left;
        font-weight: 600;
        font-size: 14px;
        letter-spacing: 0.5px;
    }
    table td {
        padding: 14px 16px;
        border-bottom: 1px solid #e0e0e0;
        font-size: 14px;
        color: #333;
    }
    table tbody tr:last-child td {
        border-bottom: none;
    }
    table tbody tr:hover {
        background-color: #f9f9f9;
    }
</style>

<div class="container">
    <h1>Inventory Report</h1>
    <a href="index.php" class="back-link">← Back to Inventory</a>

    <?php
    // =========================
    // OVERALL SUMMARY CARDS
    // =========================

    $summary = $conn->query("
        SELECT 
            COUNT(*) AS total_products,
            SUM(stock) AS total_stock,
            SUM(price * stock) AS inventory_value,
            AVG(price) AS avg_price
        FROM products
    ")->fetch_assoc();
    ?>

    <div class="summary-cards">
        <div class="card">
            <div class="card-title">Total Products</div>
            <div class="card-value"><?= $summary['total_products'] ?></div>
        </div>
        <div class="card">
            <div class="card-title">Total Stock</div>
            <div class="card-value"><?= $summary['total_stock'] ?></div>
        </div>
        <div class="card">
            <div class="card-title">Total Value</div>
            <div class="card-value">₱<?= number_format($summary['inventory_value'], 2) ?></div>
        </div>
    </div>

    <?php
    // =========================
    // CATEGORY REPORT (GROUP BY)
    // =========================

    $categoryReport = $conn->query("
        SELECT 
            c.name AS category,
            COUNT(p.id) AS product_count,
            SUM(p.stock) AS total_stock,
            SUM(p.price * p.stock) AS total_value,
            AVG(p.price) AS avg_price
        FROM categories c
        LEFT JOIN products p ON c.id = p.category_id
        GROUP BY c.id, c.name
        ORDER BY total_value DESC
    ");
    ?>

    <div class="report-section">
        <h2 class="section-title">Category Report</h2>
        <table>
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Products</th>
                    <th>Total Stock</th>
                    <th>Total Value</th>
                    <th>Average Price</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $categoryReport->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['category'] ?></td>
                    <td><?= $row['product_count'] ?></td>
                    <td><?= $row['total_stock'] ?></td>
                    <td>₱<?= number_format($row['total_value'], 2) ?></td>
                    <td>₱<?= number_format($row['avg_price'], 2) ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <?php
    // =========================
    // SUPPLIER REPORT (GROUP BY)
    // =========================

    $supplierReport = $conn->query("
        SELECT 
            s.name AS supplier,
            COUNT(p.id) AS product_count,
            SUM(p.stock) AS total_stock,
            SUM(p.price * p.stock) AS total_value
        FROM suppliers s
        LEFT JOIN products p ON s.id = p.supplier_id
        GROUP BY s.id, s.name
        ORDER BY total_value DESC
    ");
    ?>

    <div class="report-section">
        <h2 class="section-title">Supplier Report</h2>
        <table>
            <thead>
                <tr>
                    <th>Supplier</th>
                    <th>Products</th>
                    <th>Total Stock</th>
                    <th>Total Value</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $supplierReport->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['supplier'] ?></td>
                    <td><?= $row['product_count'] ?></td>
                    <td><?= $row['total_stock'] ?></td>
                    <td>₱<?= number_format($row['total_value'], 2) ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>