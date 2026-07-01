<?php
include "config.php";
include "auth.php";
require_login();
$user = current_user();

// 1. Total Sales
$salesQuery = "SELECT IFNULL(SUM(total), 0) AS total_revenue, IFNULL(SUM(quantity), 0) AS total_items_sold FROM sales";
$salesSummary = $conn->query($salesQuery)->fetch_assoc();

// 2. Total Products per Category
$categoryQuery = "
    SELECT 
        c.category_name, 
        COUNT(p.product_id) AS total_products,
        IFNULL(SUM(p.stock), 0) AS total_stock
    FROM categories c
    LEFT JOIN products p ON c.category_id = p.category_id
    GROUP BY c.category_id
    ORDER BY c.category_name ASC
";
$categoryResult = $conn->query($categoryQuery);

// 3. Total Products Supplied by Supplier
$supplierQuery = "
    SELECT 
        s.name AS supplier_name, 
        COUNT(p.product_id) AS total_supplied
    FROM suppliers s
    LEFT JOIN products p ON s.supplier_id = p.supplier_id
    GROUP BY s.supplier_id
    ORDER BY s.name ASC
";
$supplierResult = $conn->query($supplierQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory & Sales Report | Gadget Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "navbar.php"; ?>
        <div class="card">
            <h1 class="page-title">Summary Report</h1>
            <p>Overview of categories, suppliers, and overall sales.</p>
            <button class="btn btn-secondary" onclick="window.print()">Print Report</button>
        </div>

        <div class="search-block">
            <div class="form-group" style="flex:1">
                <div class="card" style="padding:16px; background:#eef5ff;">
                    <h3>Total Sales Revenue</h3>
                    <p style="font-size: 1.5rem; margin: 10px 0;"><strong>₱<?= number_format($salesSummary['total_revenue'], 2) ?></strong></p>
                </div>
            </div>
            <div class="form-group" style="flex:1">
                <div class="card" style="padding:16px; background:#f0f6ea;">
                    <h3>Total Items Sold</h3>
                    <p style="font-size: 1.5rem; margin: 10px 0;"><strong><?= (int)$salesSummary['total_items_sold'] ?></strong> units</p>
                </div>
            </div>
        </div>

        <div style="display: flex; gap: 24px; flex-wrap: wrap;">
            
            <div class="card" style="flex: 1; min-width: 300px;">
                <h2>Products by Category</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Category Name</th>
                            <th>Unique Products</th>
                            <th>Total Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($categoryResult && $categoryResult->num_rows > 0): ?>
                            <?php while ($row = $categoryResult->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['category_name']) ?></td>
                                    <td><?= (int)$row['total_products'] ?></td>
                                    <td><?= (int)$row['total_stock'] ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="3">No categories found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="card" style="flex: 1; min-width: 300px;">
                <h2>Products by Supplier</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Supplier Name</th>
                            <th>Total Products Supplied</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($supplierResult && $supplierResult->num_rows > 0): ?>
                            <?php while ($row = $supplierResult->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['supplier_name']) ?></td>
                                    <td><?= (int)$row['total_supplied'] ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="2">No suppliers found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </main>
</body>
</html>