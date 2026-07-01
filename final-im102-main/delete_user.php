<?php
require_admin();
include "config.php";
include "auth.php";
require_admin();

$id = (int)($_GET['id'] ?? 0);

if($id == $_SESSION['user']['id']){
    flash("success","You cannot delete your own account.");
    header("Location: users.php");
    exit;
}

$stmt = $conn->prepare("DELETE FROM users WHERE id=?");
$stmt->bind_param("i",$id);

if($stmt->execute()){
    flash("success","User deleted successfully.");
}

header("Location: users.php");
exit;