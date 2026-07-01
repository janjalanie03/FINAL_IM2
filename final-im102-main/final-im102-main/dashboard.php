<?php
include "config.php";
include "auth.php";
require_login();
$user = current_user();

$productCount = $conn->query("SELECT COUNT(*) AS cnt FROM products")->fetch_assoc()['cnt'] ?: 0;
$supplierCount = $conn->query("SELECT COUNT(*) AS cnt FROM suppliers")->fetch_assoc()['cnt'] ?: 0;
$userCount = $conn->query("SELECT COUNT(*) AS cnt FROM users")->fetch_assoc()['cnt'] ?: 0;
$saleCount = $conn->query("SELECT COUNT(*) AS cnt FROM sales")->fetch_assoc()['cnt'] ?: 0;
$totalRevenue = $conn->query("SELECT IFNULL(SUM(total), 0) AS total FROM sales")->fetch_assoc()['total'] ?: 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Gadget Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "navbar.php"; ?>
    <main class="container">
        <div class="card">
            <h1 class="page-title">Dashboard</h1>
            <p>Welcome, <?= htmlspecialchars($user['fullname']) ?>. You are logged in as <strong><?= htmlspecialchars($user['role']) ?></strong>.</p>
        </div>

        <div class="card">
            <div class="search-block">
                <div class="form-group" style="flex:1">
                    <div class="card" style="padding:16px; background:#eef5ff;">
                        <h3>Products</h3>
                        <p><strong><?= $productCount ?></strong> items in stock</p>
                    </div>
                </div>
                <div class="form-group" style="flex:1">
                    <div class="card" style="padding:16px; background:#f0f6ea;">
                        <h3>Suppliers</h3>
                        <p><strong><?= $supplierCount ?></strong> suppliers</p>
                    </div>
                </div>
                <div class="form-group" style="flex:1">
                    <div class="card" style="padding:16px; background:#f0f6ea;">
                        <h3>Sales</h3>
                        <p><strong><?= $saleCount ?></strong> transactions</p>
                    </div>
                </div>
                <div class="form-group" style="flex:1">
                    <div class="card" style="padding:16px; background:#fff4e5;">
                        <h3>Revenue</h3>
                        <p><strong>₱<?= number_format($totalRevenue, 2) ?></strong></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <h2 class="page-title">Quick Links</h2>
            <a class="btn btn-primary" href="products.php">Products</a>
            <a class="btn btn-primary" href="sales.php">Sales</a>
            <?php if (is_admin()): ?>
                <a class="btn btn-primary" href="suppliers.php">Suppliers</a>
                <a class="btn btn-primary" href="users.php">Users</a>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
