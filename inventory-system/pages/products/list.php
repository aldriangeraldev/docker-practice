<?php
require_once '../../includes/db.php';
require_once '../../includes/functions.php';
requireLogin();

$success = $_GET['success'] ?? '';
$search   = isset($_GET['search'])   ? sanitize($conn, $_GET['search'])   : '';
$category = isset($_GET['category']) ? sanitize($conn, $_GET['category']) : '';

$total_products = $conn->query("SELECT COUNT(*) as c FROM products")->fetch_assoc()['c'];
$total_quantity = $conn->query("SELECT SUM(quantity) as c FROM products")->fetch_assoc()['c'] ?? 0;
$low_stock      = $conn->query("SELECT COUNT(*) as c FROM products WHERE quantity <= 10 AND quantity > 0")->fetch_assoc()['c'];
$out_of_stock   = $conn->query("SELECT COUNT(*) as c FROM products WHERE quantity = 0")->fetch_assoc()['c'];

$where = "WHERE 1=1";
if ($search)   $where .= " AND (name LIKE '%$search%' OR category LIKE '%$search%')";
if ($category) $where .= " AND category = '$category'";

$products   = $conn->query("SELECT * FROM products $where ORDER BY created_at DESC");
$categories = $conn->query("SELECT DISTINCT category FROM products ORDER BY category");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products — InvenTrack</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700&family=DM+Sans:wght@300;400;500&display=swap">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<div class="app-layout">
    <?php include '../../includes/navbar.php'; ?>
    <div class="app-body">
        <?php include '../../includes/sidebar.php'; ?>
        <main class="main-content">

            <div class="page-header">
                <div>
                    <div class="breadcrumb">Inventory</div>
                    <h1 class="page-title">Products</h1>
                    <p class="page-sub">Manage your product inventory.</p>
                </div>
                <a href="add.php" class="btn btn-primary">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Add Product
                </a>
            </div>

            <?php if ($success === 'added'): ?>
                <div class="alert alert-success">✓ Product added successfully.</div>
            <?php elseif ($success === 'updated'): ?>
                <div class="alert alert-info">✓ Product updated successfully.</div>
            <?php elseif ($success === 'deleted'): ?>
                <div class="alert alert-warning">Product deleted.</div>
            <?php endif; ?>

            <!-- Stats -->
            <div class="stats-grid" style="grid-template-columns:repeat(4,1fr); margin-bottom:20px">
                <div class="stat-card blue">
                    <div class="stat-num"><?= $total_products ?></div>
                    <div class="stat-label">Total Products</div>
                </div>
                <div class="stat-card green">
                    <div class="stat-num"><?= number_format($total_quantity) ?></div>
                    <div class="stat-label">Total Items</div>
                </div>
                <div class="stat-card yellow">
                    <div class="stat-num"><?= $low_stock ?></div>
                    <div class="stat-label">Low Stock</div>
                </div>
                <div class="stat-card red">
                    <div class="stat-num"><?= $out_of_stock ?></div>
                    <div class="stat-label">Out of Stock</div>
                </div>
            </div>

            <!-- Table Card -->
            <div class="card">
                <div class="card-header">
                    <span>All Products</span>
                    <span class="badge badge-neutral"><?= $products->num_rows ?> result(s)</span>
                </div>
                <div class="card-body">
                    <!-- Search & Filter -->
                    <form method="GET" style="display:flex;gap:10px;margin-bottom:16px;flex-wrap:wrap">
                        <input type="text" name="search" class="form-control" style="max-width:260px"
                               placeholder="Search products..." value="<?= htmlspecialchars($search) ?>">
                        <select name="category" class="form-select" style="max-width:180px">
                            <option value="">All Categories</option>
                            <?php while ($cat = $categories->fetch_assoc()): ?>
                                <option value="<?= htmlspecialchars($cat['category']) ?>"
                                    <?= $category === $cat['category'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['category']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <button type="submit" class="btn btn-primary">Search</button>
                        <a href="list.php" class="btn btn-ghost">Reset</a>
                    </form>

                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Product Name</th>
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
                                <tr><td colspan="8">
                                    <div class="empty-state">
                                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                                        <p>No products found.</p>
                                    </div>
                                </td></tr>
                            <?php else: ?>
                                <?php $i = 1; while ($row = $products->fetch_assoc()): ?>
                                <tr>
                                    <td class="text-muted text-sm"><?= $i++ ?></td>
                                    <td style="font-weight:500"><?= htmlspecialchars($row['name']) ?></td>
                                    <td><span class="badge badge-neutral"><?= htmlspecialchars($row['category']) ?></span></td>
                                    <td><?= $row['quantity'] ?></td>
                                    <td><?= formatCurrency($row['price']) ?></td>
                                    <td><?= getStockBadge($row['quantity']) ?></td>
                                    <td class="text-muted text-sm"><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn-icon edit" title="Edit">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                            </a>
                                            <?php if (isAdmin()): ?>
                                            <a href="delete.php?id=<?= $row['id'] ?>"
                                               class="btn-icon del" title="Delete"
                                               onclick="return confirm('Delete this product?')">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                                            </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>
<script>
document.getElementById('sidebarToggle').addEventListener('click', () => {
    document.getElementById('sidebar').classList.toggle('open');
});
</script>
</body>
</html>
