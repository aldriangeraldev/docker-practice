<?php
require_once '../../includes/db.php';
require_once '../../includes/functions.php';

// Handle flash messages
$success = isset($_GET['success']) ? $_GET['success'] : '';

// Fetch stats
$total_products   = $conn->query("SELECT COUNT(*) as c FROM products")->fetch_assoc()['c'];
$total_quantity   = $conn->query("SELECT SUM(quantity) as c FROM products")->fetch_assoc()['c'] ?? 0;
$low_stock        = $conn->query("SELECT COUNT(*) as c FROM products WHERE quantity <= 10 AND quantity > 0")->fetch_assoc()['c'];
$out_of_stock     = $conn->query("SELECT COUNT(*) as c FROM products WHERE quantity = 0")->fetch_assoc()['c'];

// Search & filter
$search   = isset($_GET['search']) ? sanitize($conn, $_GET['search']) : '';
$category = isset($_GET['category']) ? sanitize($conn, $_GET['category']) : '';

$where = "WHERE 1=1";
if ($search)   $where .= " AND (name LIKE '%$search%' OR category LIKE '%$search%')";
if ($category) $where .= " AND category = '$category'";

$products = $conn->query("SELECT * FROM products $where ORDER BY created_at DESC");
$categories = $conn->query("SELECT DISTINCT category FROM products ORDER BY category");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - Inventory System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="list.php">
            <i class="bi bi-boxes me-2"></i>Inventory System
        </a>
        <a href="add.php" class="btn btn-light btn-sm ms-auto">
            <i class="bi bi-plus-lg me-1"></i> Add Product
        </a>
    </div>
</nav>

<div class="container mt-4">

    <?php if ($success === 'added'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i> Product added successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($success === 'updated'): ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i> Product updated successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($success === 'deleted'): ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="bi bi-trash me-2"></i> Product deleted.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Stats Row -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card stat-card primary p-3">
                <div class="stat-number text-primary"><?= $total_products ?></div>
                <div class="stat-label mt-1">Total Products</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card success p-3">
                <div class="stat-number text-success"><?= $total_quantity ?></div>
                <div class="stat-label mt-1">Total Items</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card warning p-3">
                <div class="stat-number text-warning"><?= $low_stock ?></div>
                <div class="stat-label mt-1">Low Stock</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card danger p-3">
                <div class="stat-number text-danger"><?= $out_of_stock ?></div>
                <div class="stat-label mt-1">Out of Stock</div>
            </div>
        </div>
    </div>

    <!-- Products Table -->
    <div class="card">
        <div class="card-header bg-white d-flex align-items-center justify-content-between py-3">
            <span><i class="bi bi-table me-2 text-primary"></i>Products List</span>
            <span class="text-muted small"><?= $products->num_rows ?> result(s)</span>
        </div>
        <div class="card-body">
            <!-- Search & Filter -->
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-5">
                    <input type="text" name="search" class="form-control" placeholder="Search by name or category..." value="<?= htmlspecialchars($search) ?>">
                </div>
                <div class="col-md-3">
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>
                        <?php while ($cat = $categories->fetch_assoc()): ?>
                            <option value="<?= htmlspecialchars($cat['category']) ?>" <?= $category === $cat['category'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['category']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-search me-1"></i> Search</button>
                    <a href="list.php" class="btn btn-outline-secondary ms-1">Reset</a>
                </div>
            </form>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Added</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($products->num_rows === 0): ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox fs-4 d-block mb-2"></i> No products found.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $i = 1; while ($row = $products->fetch_assoc()): ?>
                            <tr>
                                <td class="text-muted small"><?= $i++ ?></td>
                                <td class="fw-500"><?= htmlspecialchars($row['name']) ?></td>
                                <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($row['category']) ?></span></td>
                                <td><?= $row['quantity'] ?></td>
                                <td><?= formatCurrency($row['price']) ?></td>
                                <td><?= getStockBadge($row['quantity']) ?></td>
                                <td class="text-muted small"><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
                                <td>
                                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary me-1">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="delete.php?id=<?= $row['id'] ?>"
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Delete this product?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
