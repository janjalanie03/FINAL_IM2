<?php
include "config.php";
include "auth.php";
require_admin();

$error = null;
$suppliers = $conn->query("SELECT supplier_id, name FROM suppliers ORDER BY name ASC");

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
        $stmt = $conn->prepare("INSERT INTO products(name, category, price, stock, supplier_id) VALUES(?, ?, ?, ?, ?)");
        $stmt->bind_param('ssdii', $name, $category, $price, $stock, $supplier_id);

        if ($stmt->execute()) {
            flash('success', 'Product successfully added.');
            header('Location: products.php');
            exit;
        }

        $error = 'Unable to save product. Please try again.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product | Gadget Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "navbar.php"; ?>
    <main class="container">
        <div class="card">
            <h1 class="page-title">Add Product</h1>
            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <input type="text" name="name" class="form-control" placeholder="Product name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <input type="text" name="category" class="form-control" placeholder="Category (phone, casing, tempered glass)" value="<?= htmlspecialchars($_POST['category'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <select name="supplier_id" class="form-control">
                        <option value="">Choose supplier</option>
                        <?php while ($supplier = $suppliers->fetch_assoc()): ?>
                            <option value="<?= $supplier['supplier_id'] ?>" <?= ((int)($_POST['supplier_id'] ?? 0) === $supplier['supplier_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($supplier['name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <input type="text" name="price" class="form-control" placeholder="Price" value="<?= htmlspecialchars($_POST['price'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <input type="number" name="stock" class="form-control" placeholder="Stock" value="<?= htmlspecialchars($_POST['stock'] ?? '') ?>">
                </div>
                <button type="submit" name="save" class="btn btn-primary">Save Product</button>
                <a class="btn btn-secondary" href="products.php">Cancel</a>
            </form>
        </div>
    </main>
</body>
</html>
