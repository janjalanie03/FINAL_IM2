<?php
include "config.php";
include "auth.php";
require_admin();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header('Location: products.php');
    exit;
}

$stmt = $conn->prepare("SELECT name FROM products WHERE product_id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    header('Location: products.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm'])) {
    $delete = $conn->prepare("DELETE FROM products WHERE product_id = ?");
    $delete->bind_param('i', $id);
    $delete->execute();
    flash('success', 'Product deleted successfully.');
    header('Location: products.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Product | Gadget Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "navbar.php"; ?>
    <main class="container">
        <div class="card">
            <h1 class="page-title">Delete Product</h1>
            <p>Are you sure you want to delete <strong><?= htmlspecialchars($product['name']) ?></strong>?</p>
            <form method="POST">
                <button type="submit" name="confirm" class="btn btn-danger">Yes, delete</button>
                <a class="btn btn-secondary" href="products.php">Cancel</a>
            </form>
        </div>
    </main>
</body>
</html>
