<?php

function sanitize($conn, $value) {
    return $conn->real_escape_string(trim($value));
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function formatCurrency($amount) {
    return '$' . number_format($amount, 2);
}

function getStockBadge($quantity) {
    if ($quantity <= 0)
        return '<span class="badge badge-danger">Out of Stock</span>';
    elseif ($quantity <= 10)
        return '<span class="badge badge-warning">Low Stock</span>';
    else
        return '<span class="badge badge-success">In Stock</span>';
}

function startSession() {
    if (session_status() === PHP_SESSION_NONE) session_start();
}

function isLoggedIn() {
    startSession();
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) redirect('/inventory-system/pages/auth/login.php');
}

function requireAdmin() {
    requireLogin();
    if ($_SESSION['role'] !== 'admin')
        redirect('/inventory-system/pages/products/list.php');
}

function isAdmin() {
    startSession();
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function currentUser() {
    startSession();
    return [
        'id'       => $_SESSION['user_id']   ?? null,
        'name'     => $_SESSION['name']      ?? '',
        'role'     => $_SESSION['role']      ?? '',
        'username' => $_SESSION['username']  ?? '',
    ];
}
