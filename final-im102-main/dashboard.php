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

$search = trim($_GET['search'] ?? '');

if ($search != '') {

    $searchTerm = "%{$search}%";

    $stmt = $conn->prepare("
    SELECT
        p.product_id,
        p.name,
        c.category_name,
        s.name AS supplier_name,
        p.price,
        p.stock,
        p.created_at
    FROM products p
    LEFT JOIN categories c
        ON p.category_id = c.category_id
    LEFT JOIN suppliers s
        ON p.supplier_id = s.supplier_id
    WHERE
        p.name LIKE ?
        OR c.category_name LIKE ?
        OR s.name LIKE ?
    ORDER BY p.name ASC
    ");

    $stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();

} else {

    $result = $conn->query("
SELECT
    p.product_id,
    p.name,
    c.category_name,
    s.name AS supplier_name,
    p.price,
    p.stock,
    p.created_at
FROM products p
LEFT JOIN categories c
    ON p.category_id = c.category_id
LEFT JOIN suppliers s
    ON p.supplier_id = s.supplier_id
ORDER BY p.name ASC
");

} 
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
        
        <div class="card">
            <h1 class="page-title">Dashboard</h1>
            <p>Welcome, <?= htmlspecialchars($user['fullname']) ?>. You are logged in as <strong><?= htmlspecialchars($user['role']) ?></strong>.</p>
        <form class="search-block" method="GET" action="">
    <input type="text" name="search" class="form-control"
           placeholder="Search name or category"
           value="<?= htmlspecialchars($search) ?>">
    <button type="submit" class="btn btn-primary">Search</button>
</form>
            <?php if (is_admin()): ?>
                <a class="btn btn-primary" href="add_product.php">Add Product</a>
            <?php endif; ?>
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
        <DIV>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Supplier</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Created_at</th>
                        <?php if (is_admin()): ?><th>Actions</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['category_name']) ?></td>
                            <td><?= htmlspecialchars($row['supplier_name'] ?? 'N/A') ?></td>
                            <td>₱<?= number_format($row['price'], 2) ?></td>
                            <td><?= (int)$row['stock'] ?></td>
                            <td><?= date("M d, Y h:i A", strtotime($row['created_at'])) ?></td>
                            <?php if (is_admin()): ?>
                                <td class="actions">
                                    <a class="btn btn-secondary" href="edit.php?id=<?= $row['product_id'] ?>">Edit</a>
                                    <a class="btn btn-danger" href="delete.php?id=<?= $row['product_id'] ?>">Delete</a>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    
    </main>
</body>
</html>
