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
        $productStmt = $conn->prepare("
SELECT
    product_id,
    name,
    price,
    stock
FROM products
WHERE product_id = ?
");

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

$stmt = $conn->prepare("
SELECT
    s.sale_id,
    s.quantity,
    s.total,
    u.fullname AS staff_name,
    p.name AS product_name,
    c.category_name
FROM sales s
JOIN users u
    ON s.user_id = u.id
JOIN products p
    ON s.product_id = p.product_id
JOIN categories c
    ON p.category_id = c.category_id
WHERE
    u.fullname LIKE ?
    OR p.name LIKE ?
    OR c.category_name LIKE ?
ORDER BY s.sale_id DESC
");

$stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
$stmt->execute();
$sales = $stmt->get_result();

    $stmt->execute();
    $sales = $stmt->get_result();
    $sales = $conn->query("
    SELECT
        s.sale_id,
        s.quantity,
        s.total,
        u.fullname AS staff_name,
        p.name AS product_name,
        c.category_name
    FROM sales s
    JOIN users u
        ON s.user_id = u.id
    JOIN products p
        ON s.product_id = p.product_id
    JOIN categories c
        ON p.category_id = c.category_id
    ORDER BY s.sale_id DESC
    ");


$products = $conn->query("
SELECT
    p.product_id,
    p.name,
    c.category_name,
    p.price,
    p.stock
FROM products p
JOIN categories c
    ON p.category_id = c.category_id
WHERE p.stock > 0
ORDER BY p.name
");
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
        <div class="card">
            <form method="POST" class="card" style="padding:18px; margin-bottom:24px;">
                <h1 class="page-title">Sales</h1>
            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if ($message = flash('success')): ?>
                <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>
                <h2>Add Sale</h2>
                <div class="form-group">
                    <label>Select Product</label>
                    <select name="product_id" class="form-control">
                        <option value="">Choose product</option>
                        <?php while ($product = $products->fetch_assoc()): ?>
                            <option value="<?= $product['product_id'] ?>" <?= (int)($_POST['product_id'] ?? 0) === $product['product_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($product['name']) ?> (<?= htmlspecialchars($product['category_name']) ?>) - ₱<?= number_format($product['price'], 2) ?>, stock <?= (int)$product['stock'] ?>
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
                            <td><?= htmlspecialchars($row['category_name']) ?></td>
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
