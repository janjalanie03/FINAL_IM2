<?php
include "config.php";
include "auth.php";
require_admin();

$error = null;
$action = $_GET['action'] ?? '';
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($action === 'delete' && $id > 0) {
    $stmt = $conn->prepare("DELETE FROM suppliers WHERE supplier_id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    flash('success', 'Supplier removed.');
    header('Location: suppliers.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $name = trim($_POST['name'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if ($name === '') {
        $error = 'Supplier name is required.';
    } else {
        if (isset($_POST['supplier_id']) && (int)$_POST['supplier_id'] > 0) {
            $supplier_id = (int) $_POST['supplier_id'];
            $stmt = $conn->prepare("UPDATE suppliers SET name = ?, contact = ?, address = ? WHERE supplier_id = ?");
            $stmt->bind_param('sssi', $name, $contact, $address, $supplier_id);
            $message = 'Supplier updated.';
        } else {
            $stmt = $conn->prepare("INSERT INTO suppliers(name, contact, address) VALUES(?, ?, ?)");
            $stmt->bind_param('sss', $name, $contact, $address);
            $message = 'Supplier created.';
        }

        if ($stmt->execute()) {
            flash('success', $message);
            header('Location: suppliers.php');
            exit;
        }

        $error = 'Unable to save supplier.';
    }
}

$supplierToEdit = null;
if ($action === 'edit' && $id > 0) {
    $stmt = $conn->prepare("SELECT * FROM suppliers WHERE supplier_id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $supplierToEdit = $stmt->get_result()->fetch_assoc();
}

$suppliers = $conn->query("SELECT * FROM suppliers ORDER BY name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suppliers | Gadget Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "navbar.php"; ?>
    <main class="container">
        <div class="card">
            <h1 class="page-title"><?= $supplierToEdit ? 'Edit Supplier' : 'Suppliers' ?></h1>
            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if ($message = flash('success')): ?>
                <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>
            <form method="POST" class="card" style="margin-bottom: 24px; padding: 18px;">
                <input type="hidden" name="supplier_id" value="<?= htmlspecialchars($supplierToEdit['supplier_id'] ?? '') ?>">
                <div class="form-group">
                    <input type="text" name="name" class="form-control" placeholder="Supplier name" value="<?= htmlspecialchars($_POST['name'] ?? $supplierToEdit['name'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <input type="text" name="contact" class="form-control" placeholder="Contact number or email" value="<?= htmlspecialchars($_POST['contact'] ?? $supplierToEdit['contact'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <input type="text" name="address" class="form-control" placeholder="Address" value="<?= htmlspecialchars($_POST['address'] ?? $supplierToEdit['address'] ?? '') ?>">
                </div>
                <button type="submit" name="save" class="btn btn-primary"><?= $supplierToEdit ? 'Update Supplier' : 'Add Supplier' ?></button>
                <?php if ($supplierToEdit): ?>
                    <a class="btn btn-secondary" href="suppliers.php">Cancel</a>
                <?php endif; ?>
            </form>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>Address</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($supplier = $suppliers->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($supplier['name']) ?></td>
                            <td><?= htmlspecialchars($supplier['contact']) ?></td>
                            <td><?= htmlspecialchars($supplier['address']) ?></td>
                            <td>
                                <a class="btn btn-secondary" href="suppliers.php?action=edit&id=<?= $supplier['supplier_id'] ?>">Edit</a>
                                <a class="btn btn-danger" href="suppliers.php?action=delete&id=<?= $supplier['supplier_id'] ?>" onclick="return confirm('Delete this supplier?');">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
