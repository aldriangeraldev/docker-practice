<?php
require_once '../../includes/db.php';
require_once '../../includes/functions.php';

$errors = [];
$data   = ['name' => '', 'category' => '', 'quantity' => '', 'price' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['name']     = sanitize($conn, $_POST['name'] ?? '');
    $data['category'] = sanitize($conn, $_POST['category'] ?? '');
    $data['quantity'] = (int)($_POST['quantity'] ?? 0);
    $data['price']    = (float)($_POST['price'] ?? 0);

    if (!$data['name'])            $errors[] = "Product name is required.";
    if (!$data['category'])        $errors[] = "Category is required.";
    if ($data['quantity'] < 0)     $errors[] = "Quantity cannot be negative.";
    if ($data['price'] <= 0)       $errors[] = "Price must be greater than 0.";

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO products (name, category, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssid", $data['name'], $data['category'], $data['quantity'], $data['price']);
        $stmt->execute();
        $stmt->close();
        redirect('list.php?success=added');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - Inventory System</title>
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
        <h5 class="mb-0">Add New Product</h5>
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
                    <input type="text" name="name" class="form-control" placeholder="e.g. Office Chair"
                           value="<?= htmlspecialchars($data['name']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Category <span class="text-danger">*</span></label>
                    <input type="text" name="category" class="form-control" placeholder="e.g. Furniture"
                           value="<?= htmlspecialchars($data['category']) ?>" list="category-suggestions" required>
                    <datalist id="category-suggestions">
                        <?php
                        $cats = $conn->query("SELECT DISTINCT category FROM products ORDER BY category");
                        while ($cat = $cats->fetch_assoc()):
                        ?>
                            <option value="<?= htmlspecialchars($cat['category']) ?>">
                        <?php endwhile; ?>
                    </datalist>
                    <div class="form-text">You can type a new category or pick an existing one.</div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col">
                        <label class="form-label">Quantity <span class="text-danger">*</span></label>
                        <input type="number" name="quantity" class="form-control" placeholder="0" min="0"
                               value="<?= htmlspecialchars($data['quantity']) ?>" required>
                    </div>
                    <div class="col">
                        <label class="form-label">Price ($) <span class="text-danger">*</span></label>
                        <input type="number" name="price" class="form-control" placeholder="0.00"
                               step="0.01" min="0.01"
                               value="<?= htmlspecialchars($data['price']) ?>" required>
                    </div>
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i> Add Product
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
