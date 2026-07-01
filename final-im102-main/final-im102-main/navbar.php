<?php
$user = current_user();
?>
<header class="navbar">
    <div class="brand">Gadget Store</div>
    <nav class="links">
        <?php if ($user): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="products.php">Products</a>
            <a href="sales.php">Sales</a>
            <?php if (is_admin()): ?>
                <a href="suppliers.php">Suppliers</a>
                <a href="users.php">Users</a>
            <?php endif; ?>
            <a href="logout.php" class="btn-secondary">Logout</a>
        <?php else: ?>
        <?php endif; ?>
    </nav>
</header>
