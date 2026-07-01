<?php
include "config.php";
include "auth.php";
require_admin();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header('Location: products.php');
    exit;
}

$error = null;
$product = null;
$suppliers = $conn->query("SELECT supplier_id, name FROM suppliers ORDER BY name ASC");

$stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    header('Location: products.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $stock = trim($_POST['stock'] ?? '');
    $supplier_id = (int) ($_POST['supplier_id'] ?? 0);

    if ($name === '' || $category === '' || $price === '' || $stock === '' || $supplier_id <= 0) {
        $error = 'Please fill in all fields and choose a supplier.';
    } elseif (!is_numeric($price) || !is_numeric($stock)) {
        $error = 'Price and stock must be numeric values.';
    } else {
        $update = $conn->prepare("UPDATE products SET name = ?, category = ?, price = ?, stock = ?, supplier_id = ? WHERE product_id = ?");
        $update->bind_param('ssdiii', $name, $category, $price, $stock, $supplier_id, $id);

        if ($update->execute()) {
            flash('success', 'Product updated successfully.');
            header('Location: products.php');
            exit;
        }

        $error = 'Unable to update the product.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product | Gadget Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "navbar.php"; ?>
    <main class="container">
        <div class="card">
            <h1 class="page-title">Edit Product</h1>
            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <input type="text" name="name" class="form-control" placeholder="Product name" value="<?= htmlspecialchars($_POST['name'] ?? $product['name']) ?>">
                </div>
                <div class="form-group">
                    <input type="text" name="category" class="form-control" placeholder="Category" value="<?= htmlspecialchars($_POST['category'] ?? $product['category']) ?>">
                </div>
                <div class="form-group">
                    <select name="supplier_id" class="form-control">
                        <option value="">Choose supplier</option>
                        <?php while ($supplier = $suppliers->fetch_assoc()): ?>
                            <option value="<?= $supplier['supplier_id'] ?>" <?= ((int)($_POST['supplier_id'] ?? $product['supplier_id']) === $supplier['supplier_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($supplier['name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <input type="text" name="price" class="form-control" placeholder="Price" value="<?= htmlspecialchars($_POST['price'] ?? $product['price']) ?>">
                </div>
                <div class="form-group">
                    <input type="number" name="stock" class="form-control" placeholder="Stock" value="<?= htmlspecialchars($_POST['stock'] ?? $product['stock']) ?>">
                </div>
                <button type="submit" name="save" class="btn btn-primary">Save Changes</button>
                <a class="btn btn-secondary" href="products.php">Cancel</a>
            </form>
        </div>
    </main>
</body>
</html>
