<?php
session_start();

function require_login() {
    if (empty($_SESSION['user'])) {
        header("Location: login.php");
        exit;
    }
}

function require_admin() {
    require_login();
    if (!isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'admin') {
        http_response_code(403);
        echo "<p>Access denied. Admin only.</p><p><a href='dashboard.php'>Back to Dashboard</a></p>";
        exit;
    }
}

function current_user() {
    return $_SESSION['user'] ?? null;
}

function is_admin() {
    return isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin';
}

function flash($key = null, $value = null) {
    if ($key !== null && $value !== null) {
        $_SESSION['flash'][$key] = $value;
        return;
    }
    if ($key !== null && isset($_SESSION['flash'][$key])) {
        $message = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $message;
    }
    return null;
}


