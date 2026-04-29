<?php
require_once __DIR__ . '/config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

function isLoggedIn() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ../index.php');
        exit();
    }
}

function login($username, $password) {
    $pdo  = getDB();
    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['admin_id']       = $user['id'];
        $_SESSION['admin_name']     = $user['full_name'];
        $_SESSION['admin_role']     = $user['role'];
        $_SESSION['admin_username'] = $user['username'];
        return true;
    }
    return false;
}

function logout() {
    session_destroy();
    header('Location: ../index.php');
    exit();
}

function getCurrentUser() {
    return [
        'id'       => $_SESSION['admin_id']       ?? null,
        'name'     => $_SESSION['admin_name']     ?? '',
        'role'     => $_SESSION['admin_role']     ?? '',
        'username' => $_SESSION['admin_username'] ?? '',
    ];
}
?>