<?php
require_once '../../includes/db.php';
require_once '../../includes/functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) redirect('list.php');

$product = $conn->query("SELECT * FROM products WHERE id = $id")->fetch_assoc();
if (!$product) redirect('list.php');

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = sanitize($conn, $_POST['name'] ?? '');
    $category = sanitize($conn, $_POST['category'] ?? '');
    $quantity = (int)($_POST['quantity'] ?? 0);
    $price    = (float)($_POST['price'] ?? 0);

    if (!$name)            $errors[] = "Product name is required.";
    if (!$category)        $errors[] = "Category is required.";
    if ($quantity < 0)     $errors[] = "Quantity cannot be negative.";
    if ($price <= 0)       $errors[] = "Price must be greater than 0.";

    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE products SET name=?, category=?, quantity=?, price=? WHERE id=?");
        $stmt->bind_param("ssidi", $name, $category, $quantity, $price, $id);
        $stmt->execute();
        $stmt->close();
        redirect('list.php?success=updated');
    }

    // Keep entered values on error
    $product['name']     = $_POST['name'];
    $product['category'] = $_POST['category'];
    $product['quantity'] = $_POST['quantity'];
    $product['price']    = $_POST['price'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - Inventory System</title>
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
    </div>
</nav>

<div class="container mt-4" style="max-width: 600px;">
    <div class="d-flex align-items-center mb-3">
        <a href="list.php" class="btn btn-outline-secondary btn-sm me-3">
            <i class="bi bi-arrow-left"></i> Back
        </a>
        <h5 class="mb-0">Edit Product</h5>
    </div>

    <div class="card">
        <div class="card-body p-4">

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $e): ?>
                            <li><?= $e ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Product Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control"
                           value="<?= htmlspecialchars($product['name']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Category <span class="text-danger">*</span></label>
                    <input type="text" name="category" class="form-control"
                           value="<?= htmlspecialchars($product['category']) ?>"
                           list="category-suggestions" required>
                    <datalist id="category-suggestions">
                        <?php
                        $cats = $conn->query("SELECT DISTINCT category FROM products ORDER BY category");
                        while ($cat = $cats->fetch_assoc()):
                        ?>
                            <option value="<?= htmlspecialchars($cat['category']) ?>">
                        <?php endwhile; ?>
                    </datalist>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col">
                        <label class="form-label">Quantity <span class="text-danger">*</span></label>
                        <input type="number" name="quantity" class="form-control" min="0"
                               value="<?= htmlspecialchars($product['quantity']) ?>" required>
                    </div>
                    <div class="col">
                        <label class="form-label">Price ($) <span class="text-danger">*</span></label>
                        <input type="number" name="price" class="form-control" step="0.01" min="0.01"
                               value="<?= htmlspecialchars($product['price']) ?>" required>
                    </div>
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Save Changes
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
