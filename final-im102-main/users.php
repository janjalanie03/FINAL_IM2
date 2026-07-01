<?php
include "config.php";
include "auth.php";
require_admin();

if (isset($_GET['action'], $_GET['id'])) {
    $id = (int) $_GET['id'];
    $action = $_GET['action'];

    if ($id > 0 && $id !== $_SESSION['user']['id']) {
        if ($action === 'toggle') {
            $user = $conn->prepare("SELECT role FROM users WHERE id = ?");
            $user->bind_param('i', $id);
            $user->execute();
            $result = $user->get_result()->fetch_assoc();

            if ($result) {
                $newRole = $result['role'] === 'admin' ? 'staff' : 'admin';
                $update = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
                $update->bind_param('si', $newRole, $id);
                $update->execute();
                flash('success', 'User role updated.');
            }
        }
    }

    header('Location: users.php');
    exit;
}

$result = $conn->query("SELECT id, fullname, username, role FROM users ORDER BY fullname ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users | Gadget Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "navbar.php"; ?>
        <div class="card">
            <h1 class="page-title">User Management</h1>
            <?php if ($message = flash('success')): ?>
                <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['fullname']) ?></td>
                            <td><?= htmlspecialchars($row['username']) ?></td>
                            <td><?= htmlspecialchars($row['role']) ?></td>
                            <td class="actions">
                                <a class="btn btn-secondary"
                                href="edit_user.php?id=<?= $row['id'] ?>">
                                    Edit
                                </a>

                                <?php if ($row['id'] != $_SESSION['user']['id']): ?>
                                    <a class="btn btn-danger"
                                    href="delete_user.php?id=<?= $row['id'] ?>"
                                    onclick="return confirm('Are you sure you want to delete this user?');">
                                        Delete
                                    </a>
                                <?php else: ?>
                                    <span style="color:#666;">Current User</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
