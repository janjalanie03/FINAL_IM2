<?php
include "config.php";
include "auth.php";
require_admin();

$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if(!$user){
    header("Location: users.php");
    exit;
}

$error="";

if (isset($_POST['save'])) {

    $fullname = trim($_POST['fullname']);
    $username = trim($_POST['username']);
    $role = $_POST['role'];

    if ($fullname == "" || $username == "" || $role == "") {

        $error = "Please fill in all fields.";

    } else {

        // Check if username already exists (except current user)
        $check = $conn->prepare("
            SELECT id
            FROM users
            WHERE username = ?
            AND id != ?
        ");

        $check->bind_param("si", $username, $id);
        $check->execute();
        $exist = $check->get_result();

        if ($exist->num_rows > 0) {

            $error = "Username already exists.";

        } else {

            $update = $conn->prepare("
                UPDATE users
                SET fullname = ?,
                    username = ?,
                    role = ?
                WHERE id = ?
            ");

            $update->bind_param(
                "sssi",
                $fullname,
                $username,
                $role,
                $id
            );

            if ($update->execute()) {

                flash("success", "User updated successfully.");
                header("Location: users.php");
                exit;

            } else {

                $error = "Unable to update user.";

            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User | Gadget Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include "navbar.php"; ?>

<main class="container">

    <div class="card">
        <h1 class="page-title">Edit User</h1>

        <?php if(!empty($error)): ?>
            <div class="alert alert-error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="form-group">
                <label>Full Name</label>
                <input
                    type="text"
                    name="fullname"
                    class="form-control"
                    value="<?= htmlspecialchars($_POST['fullname'] ?? $user['fullname']) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label>Username</label>
                <input
                    type="text"
                    name="username"
                    class="form-control"
                    value="<?= htmlspecialchars($_POST['username'] ?? $user['username']) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label>Role</label>
                <select name="role" class="form-control" required>
                    <option value="admin"
                        <?= (($_POST['role'] ?? $user['role']) == 'admin') ? 'selected' : '' ?>>
                        Admin
                    </option>

                    <option value="staff"
                        <?= (($_POST['role'] ?? $user['role']) == 'staff') ? 'selected' : '' ?>>
                        Staff
                    </option>
                </select>
            </div>

            <button type="submit" name="save" class="btn btn-primary">
                Save Changes
            </button>

            <a href="users.php" class="btn btn-secondary">
                Cancel
            </a>

        </form>
    </div>

</main>

</body>
</html>