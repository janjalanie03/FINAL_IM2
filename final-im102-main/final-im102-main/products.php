<?php
include "config.php";
include "auth.php";
require_login();

$search = trim($_GET['search'] ?? '');
if ($search !== '') {
    $searchTerm = "%{$search}%";
    $stmt = $conn->prepare("SELECT p.*, s.name AS supplier_name FROM products p LEFT JOIN suppliers s ON p.supplier_id = s.supplier_id WHERE p.name LIKE ? OR p.category LIKE ? OR s.name LIKE ? ORDER BY p.name ASC");
    $stmt->bind_param('sss', $searchTerm, $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT p.*, s.name AS supplier_name FROM products p LEFT JOIN suppliers s ON p.supplier_id = s.supplier_id ORDER BY p.name ASC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products | Gadget Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "navbar.php"; ?>
    <main class="container">
        <div class="card">
            <h1 class="page-title">Products</h1>
            <form class="search-block" method="GET" action="products.php">
                <input type="text" name="search" class="form-control" placeholder="Search name or category" value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn btn-primary">Search</button>
            </form>
            <?php if (is_admin()): ?>
                <a class="btn btn-primary" href="add_product.php">Add Product</a>
            <?php endif; ?>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Supplier</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <?php if (is_admin()): ?><th>Actions</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['category']) ?></td>
                            <td><?= htmlspecialchars($row['supplier_name'] ?? 'N/A') ?></td>
                            <td>₱<?= number_format($row['price'], 2) ?></td>
                            <td><?= (int)$row['stock'] ?></td>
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
