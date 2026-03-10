<?php
require_once '../../includes/db.php';
require_once '../../includes/functions.php';
requireAdmin();

// ── Stats ────────────────────────────────────────────────────
$total_products  = $conn->query("SELECT COUNT(*) as c FROM products")->fetch_assoc()['c'];
$total_value     = $conn->query("SELECT SUM(quantity * price) as c FROM products")->fetch_assoc()['c'] ?? 0;
$low_stock       = $conn->query("SELECT COUNT(*) as c FROM products WHERE quantity > 0 AND quantity <= 10")->fetch_assoc()['c'];
$out_of_stock    = $conn->query("SELECT COUNT(*) as c FROM products WHERE quantity = 0")->fetch_assoc()['c'];
$total_users     = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
$total_items     = $conn->query("SELECT SUM(quantity) as c FROM products")->fetch_assoc()['c'] ?? 0;

// ── Category breakdown ───────────────────────────────────────
$cat_result = $conn->query("SELECT category, COUNT(*) as count, SUM(quantity) as qty, SUM(quantity*price) as val FROM products GROUP BY category ORDER BY count DESC");
$categories = [];
while ($r = $cat_result->fetch_assoc()) $categories[] = $r;

// ── Recent products ──────────────────────────────────────────
$recent = $conn->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 8");

// ── Low stock list ───────────────────────────────────────────
$low_list = $conn->query("SELECT * FROM products WHERE quantity <= 10 ORDER BY quantity ASC LIMIT 6");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — InvenTrack</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700&family=DM+Sans:wght@300;400;500&display=swap">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body>
<div class="app-layout">
    <?php include '../../includes/navbar.php'; ?>
    <div class="app-body">
        <?php include '../../includes/sidebar.php'; ?>
        <main class="main-content">

            <div class="page-header">
                <div>
                    <div class="breadcrumb">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                        Admin
                    </div>
                    <h1 class="page-title">Dashboard</h1>
                    <p class="page-sub">Overview of your inventory at a glance.</p>
                </div>
                <a href="/inventory-system/pages/products/add.php" class="btn btn-primary">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Add Product
                </a>
            </div>

            <!-- Stat Cards -->
            <div class="stats-grid">
                <div class="stat-card blue">
                    <div class="stat-icon blue">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                    </div>
                    <div class="stat-num"><?= $total_products ?></div>
                    <div class="stat-label">Total Products</div>
                </div>
                <div class="stat-card green">
                    <div class="stat-icon green">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    </div>
                    <div class="stat-num"><?= formatCurrency($total_value) ?></div>
                    <div class="stat-label">Inventory Value</div>
                </div>
                <div class="stat-card yellow">
                    <div class="stat-icon yellow">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    </div>
                    <div class="stat-num"><?= $low_stock ?></div>
                    <div class="stat-label">Low Stock</div>
                </div>
                <div class="stat-card red">
                    <div class="stat-icon red">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg>
                    </div>
                    <div class="stat-num"><?= $out_of_stock ?></div>
                    <div class="stat-label">Out of Stock</div>
                </div>
                <div class="stat-card purple">
                    <div class="stat-icon purple">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <div class="stat-num"><?= $total_users ?></div>
                    <div class="stat-label">Users</div>
                </div>
                <div class="stat-card blue">
                    <div class="stat-icon blue">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                    </div>
                    <div class="stat-num"><?= number_format($total_items) ?></div>
                    <div class="stat-label">Total Items</div>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="dashboard-grid">
                <!-- Category Breakdown Chart -->
                <div class="card">
                    <div class="card-header">
                        <span>Products by Category</span>
                        <span class="badge badge-neutral"><?= count($categories) ?> categories</span>
                    </div>
                    <div class="card-body">
                        <div class="chart-wrap" style="height:240px">
                            <canvas id="categoryChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Inventory Value by Category -->
                <div class="card">
                    <div class="card-header">
                        <span>Inventory Value by Category</span>
                    </div>
                    <div class="card-body">
                        <div class="chart-wrap" style="height:240px">
                            <canvas id="valueChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Low / Out of Stock Alerts -->
                <div class="card">
                    <div class="card-header">
                        <span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color:var(--warning);margin-right:6px;vertical-align:middle"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                            Stock Alerts
                        </span>
                        <a href="/inventory-system/pages/products/list.php" class="btn btn-ghost btn-sm">View All</a>
                    </div>
                    <div class="card-body" style="padding:0">
                        <?php if ($low_list->num_rows === 0): ?>
                            <div class="empty-state">
                                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                <p>All products well stocked!</p>
                            </div>
                        <?php else: ?>
                            <table>
                                <thead><tr>
                                    <th>Product</th><th>Category</th><th>Qty</th><th>Status</th>
                                </tr></thead>
                                <tbody>
                                <?php while ($r = $low_list->fetch_assoc()): ?>
                                    <tr>
                                        <td class="fw-600"><?= htmlspecialchars($r['name']) ?></td>
                                        <td><span class="badge badge-neutral"><?= htmlspecialchars($r['category']) ?></span></td>
                                        <td><?= $r['quantity'] ?></td>
                                        <td><?= getStockBadge($r['quantity']) ?></td>
                                    </tr>
                                <?php endwhile; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Recently Added -->
                <div class="card">
                    <div class="card-header">
                        <span>Recently Added</span>
                        <a href="/inventory-system/pages/products/list.php" class="btn btn-ghost btn-sm">View All</a>
                    </div>
                    <div class="card-body" style="padding:0">
                        <table>
                            <thead><tr>
                                <th>Product</th><th>Price</th><th>Added</th>
                            </tr></thead>
                            <tbody>
                            <?php while ($r = $recent->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <div class="fw-600"><?= htmlspecialchars($r['name']) ?></div>
                                        <div class="text-sm text-muted"><?= htmlspecialchars($r['category']) ?></div>
                                    </td>
                                    <td><?= formatCurrency($r['price']) ?></td>
                                    <td class="text-muted text-sm"><?= date('M d, Y', strtotime($r['created_at'])) ?></td>
                                </tr>
                            <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>

<script>
const cats  = <?= json_encode(array_column($categories, 'category')) ?>;
const counts = <?= json_encode(array_map('intval', array_column($categories, 'count'))) ?>;
const values = <?= json_encode(array_map('floatval', array_column($categories, 'val'))) ?>;

const palette = ['#6c8cff','#a78bfa','#34d399','#fbbf24','#f87171','#38bdf8','#fb923c','#e879f9'];
const gridColor = 'rgba(255,255,255,0.05)';
const textColor = '#64748b';
Chart.defaults.color = textColor;
Chart.defaults.borderColor = gridColor;

// Doughnut — products per category
new Chart(document.getElementById('categoryChart'), {
    type: 'doughnut',
    data: {
        labels: cats,
        datasets: [{ data: counts, backgroundColor: palette, borderWidth: 0, hoverOffset: 6 }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { position: 'right', labels: { boxWidth: 10, padding: 14, font: { size: 12 } } } },
        cutout: '65%'
    }
});

// Bar — value per category
new Chart(document.getElementById('valueChart'), {
    type: 'bar',
    data: {
        labels: cats,
        datasets: [{
            label: 'Value ($)',
            data: values,
            backgroundColor: palette.map(c => c + '33'),
            borderColor: palette,
            borderWidth: 2,
            borderRadius: 6
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false }, ticks: { font: { size: 11 } } },
            y: { ticks: { callback: v => '$' + v.toLocaleString(), font: { size: 11 } } }
        }
    }
});

// Sidebar toggle
document.getElementById('sidebarToggle').addEventListener('click', () => {
    document.getElementById('sidebar').classList.toggle('open');
});
</script>
</body>
</html>
