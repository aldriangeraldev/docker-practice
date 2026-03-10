<?php
require_once '../../includes/db.php';
require_once '../../includes/functions.php';
requireLogin();

$errors = [];
$data   = ['name'=>'','category'=>'','quantity'=>'','price'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['name']     = sanitize($conn, $_POST['name'] ?? '');
    $data['category'] = sanitize($conn, $_POST['category'] ?? '');
    $data['quantity'] = (int)($_POST['quantity'] ?? 0);
    $data['price']    = (float)($_POST['price'] ?? 0);

    if (!$data['name'])        $errors[] = 'Product name is required.';
    if (!$data['category'])    $errors[] = 'Category is required.';
    if ($data['quantity'] < 0) $errors[] = 'Quantity cannot be negative.';
    if ($data['price'] <= 0)   $errors[] = 'Price must be greater than 0.';

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO products (name, category, quantity, price) VALUES (?,?,?,?)");
        $stmt->bind_param("ssid", $data['name'], $data['category'], $data['quantity'], $data['price']);
        $stmt->execute();
        $stmt->close();
        redirect('list.php?success=added');
    }
}
$cats = $conn->query("SELECT DISTINCT category FROM products ORDER BY category");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product — InvenTrack</title>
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
                    <div class="breadcrumb"><a href="list.php">Products</a> &rsaquo; Add</div>
                    <h1 class="page-title">Add Product</h1>
                </div>
                <a href="list.php" class="btn btn-ghost">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                    Back
                </a>
            </div>

            <div class="card" style="max-width:540px">
                <div class="card-header">Product Details</div>
                <div class="card-body">
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errors as $e): ?><div><?= $e ?></div><?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="form-group">
                            <label class="form-label">Product Name <span style="color:var(--danger)">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. Office Chair"
                                   value="<?= htmlspecialchars($data['name']) ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Category <span style="color:var(--danger)">*</span></label>
                            <input type="text" name="category" class="form-control" placeholder="e.g. Furniture"
                                   value="<?= htmlspecialchars($data['category']) ?>" list="cat-list">
                            <datalist id="cat-list">
                                <?php while ($c = $cats->fetch_assoc()): ?>
                                    <option value="<?= htmlspecialchars($c['category']) ?>">
                                <?php endwhile; ?>
                            </datalist>
                            <div class="form-hint">Type a new one or pick existing.</div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Quantity <span style="color:var(--danger)">*</span></label>
                                <input type="number" name="quantity" class="form-control" placeholder="0" min="0"
                                       value="<?= htmlspecialchars($data['quantity']) ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Price ($) <span style="color:var(--danger)">*</span></label>
                                <input type="number" name="price" class="form-control" placeholder="0.00"
                                       step="0.01" min="0.01" value="<?= htmlspecialchars($data['price']) ?>">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:8px">
                            Add Product
                        </button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>
<script>document.getElementById('sidebarToggle').addEventListener('click',()=>document.getElementById('sidebar').classList.toggle('open'));</script>
</body>
</html>
