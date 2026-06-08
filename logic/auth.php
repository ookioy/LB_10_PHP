<?php
session_start();

function isAdminLoggedIn(): bool {
    return !empty($_SESSION['admin_logged_in']);
}

function requireAdmin(): void {
    if (!isAdminLoggedIn()) {
        header('Location: /LB_10/admin/login.php');
        exit;
    }
}

function loginAdmin(mysqli $mysqli, string $username, string $password): bool {
    $stmt = $mysqli->prepare("SELECT password_hash FROM admins WHERE username = ? LIMIT 1");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($row && password_verify($password, $row['password_hash'])) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username']  = $username;
        return true;
    }
    return false;
}

function logoutAdmin(): void {
    $_SESSION = [];
    session_destroy();
}
