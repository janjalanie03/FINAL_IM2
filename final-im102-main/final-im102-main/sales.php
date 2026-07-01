<?php
include "config.php";
include "auth.php";
require_login();

$user = current_user();
$error = null;
$search = trim($_GET['search'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $product_id = (int) ($_POST['product_id'] ?? 0);
    $quantity = (int) ($_POST['quantity'] ?? 0);

    if ($product_id <= 0 || $quantity <= 0) {
        $error = 'Please select a product and enter a valid quantity.';
    } else {
        $productStmt = $conn->prepare("SELECT product_id, name, price, stock FROM products WHERE product_id = ?");
        $productStmt->bind_param('i', $product_id);
        $productStmt->execute();
        $product = $productStmt->get_result()->fetch_assoc();

        if (!$product) {
            $error = 'Selected product not found.';
        } elseif ($quantity > $product['stock']) {
            $error = 'Not enough stock for this sale.';
        } else {
            $total = $product['price'] * $quantity;
            $conn->begin_transaction();

            $saleStmt = $conn->prepare("INSERT INTO sales(user_id, product_id, quantity, total) VALUES (?, ?, ?, ?)");
            $saleStmt->bind_param('iiid', $user['id'], $product_id, $quantity, $total);
            $saleStmt->execute();

            $stockStmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE product_id = ?");
            $stockStmt->bind_param('ii', $quantity, $product_id);
            $stockStmt->execute();

            if ($conn->commit()) {
                flash('success', 'Sale saved successfully.');
                header('Location: sales.php');
                exit;
            }

            $conn->rollback();
            $error = 'Unable to save the sale. Please try again.';
        }
    }
}

if ($search !== '') {
    $searchTerm = "%{$search}%";
    $stmt = $conn->prepare("SELECT s.sale_id, s.quantity, s.total, s.user_id, s.product_id, u.fullname AS staff_name, p.name AS product_name, p.category FROM sales s JOIN users u ON s.user_id = u.id JOIN products p ON s.product_id = p.product_id WHERE u.fullname LIKE ? OR p.name LIKE ? OR p.category LIKE ? ORDER BY s.sale_id DESC");
    $stmt->bind_param('sss', $searchTerm, $searchTerm, $searchTerm);
    $stmt->execute();
    $sales = $stmt->get_result();
} else {
    $sales = $conn->query("SELECT s.sale_id, s.quantity, s.total, u.fullname AS staff_name, p.name AS product_name, p.category FROM sales s JOIN users u ON s.user_id = u.id JOIN products p ON s.product_id = p.product_id ORDER BY s.sale_id DESC");
}

$products = $conn->query("SELECT product_id, name, price, stock FROM products WHERE stock > 0 ORDER BY name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales | Gadget Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "navbar.php"; ?>
    <main class="container">
        <div class="card">
            <h1 class="page-title">Sales</h1>
            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if ($message = flash('success')): ?>
                <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>
            <form class="search-block" method="GET" action="sales.php">
                <input type="text" name="search" class="form-control" placeholder="Search staff, product, or category" value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn btn-primary">Search</button>
            </form>
            <form method="POST" class="card" style="padding:18px; margin-bottom:24px;">
                <h2>Add Sale</h2>
                <div class="form-group">
                    <label>Select Product</label>
                    <select name="product_id" class="form-control">
                        <option value="">Choose product</option>
                        <?php while ($product = $products->fetch_assoc()): ?>
                            <option value="<?= $product['product_id'] ?>" <?= (int)($_POST['product_id'] ?? 0) === $product['product_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($product['name']) ?> (<?= htmlspecialchars($product['category']) ?>) - ₱<?= number_format($product['price'], 2) ?>, stock <?= (int)$product['stock'] ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <input type="number" name="quantity" class="form-control" min="1" placeholder="Quantity" value="<?= htmlspecialchars($_POST['quantity'] ?? '') ?>">
                </div>
                <button type="submit" name="save" class="btn btn-primary">Save Sale</button>
            </form>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Staff</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $sales->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['sale_id']) ?></td>
                            <td><?= htmlspecialchars($row['product_name']) ?></td>
                            <td><?= htmlspecialchars($row['category']) ?></td>
                            <td><?= (int)$row['quantity'] ?></td>
                            <td>₱<?= number_format($row['total'], 2) ?></td>
                            <td><?= htmlspecialchars($row['staff_name']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
