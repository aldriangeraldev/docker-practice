<?php
require_once '../../includes/db.php';
require_once '../../includes/functions.php';
requireLogin();

// Only admins can delete
if (!isAdmin()) redirect('list.php');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id) {
    $stmt = $conn->prepare("DELETE FROM products WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}
redirect('list.php?success=deleted');
