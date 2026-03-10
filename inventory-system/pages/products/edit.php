<?php
require_once '../../includes/db.php';
require_once '../../includes/functions.php';
requireLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) redirect('list.php');

$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
if (!$product) redirect('list.php');

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = sanitize($conn, $_POST['name'] ?? '');
    $category = sanitize($conn, $_POST['category'] ?? '');
    $quantity = (int)($_POST['quantity'] ?? 0);
    $price    = (float)($_POST['price'] ?? 0);

    if (!$name)        $errors[] = 'Product name is required.';
    if (!$category)    $errors[] = 'Category is required.';
    if ($quantity < 0) $errors[] = 'Quantity cannot be negative.';
    if ($price <= 0)   $errors[] = 'Price must be greater than 0.';

    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE products SET name=?,category=?,quantity=?,price=? WHERE id=?");
        $stmt->bind_param("ssidi", $name, $category, $quantity, $price, $id);
        $stmt->execute();
        $stmt->close();
        redirect('list.php?success=updated');
    }
    $product = array_merge($product, ['name'=>$_POST['name'],'category'=>$_POST['category'],'quantity'=>$_POST['quantity'],'price'=>$_POST['price']]);
}
$cats = $conn->query("SELECT DISTINCT category FROM products ORDER BY category");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product — InvenTrack</title>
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
                    <div class="breadcrumb"><a href="list.php">Products</a> &rsaquo; Edit</div>
                    <h1 class="page-title">Edit Product</h1>
                </div>
                <a href="list.php" class="btn btn-ghost">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                    Back
                </a>
            </div>

            <div class="card" style="max-width:540px">
                <div class="card-header">Edit: <?= htmlspecialchars($product['name']) ?></div>
                <div class="card-body">
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errors as $e): ?><div><?= $e ?></div><?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="form-group">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($product['name']) ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Category</label>
                            <input type="text" name="category" class="form-control"
                                   value="<?= htmlspecialchars($product['category']) ?>" list="cat-list">
                            <datalist id="cat-list">
                                <?php while ($c = $cats->fetch_assoc()): ?>
                                    <option value="<?= htmlspecialchars($c['category']) ?>">
                                <?php endwhile; ?>
                            </datalist>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Quantity</label>
                                <input type="number" name="quantity" class="form-control" min="0"
                                       value="<?= htmlspecialchars($product['quantity']) ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Price ($)</label>
                                <input type="number" name="price" class="form-control" step="0.01" min="0.01"
                                       value="<?= htmlspecialchars($product['price']) ?>">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:8px">
                            Save Changes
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
