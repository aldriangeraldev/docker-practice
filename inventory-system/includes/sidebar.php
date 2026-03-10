<?php
$user = currentUser();
$base = '/inventory-system';
$current = $_SERVER['PHP_SELF'];
?>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-section">
        <div class="sidebar-label">Main</div>
        <?php if (isAdmin()): ?>
        <a href="<?= $base ?>/pages/admin/dashboard.php"
           class="sidebar-link <?= strpos($current,'dashboard') !== false ? 'active' : '' ?>">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
            Dashboard
        </a>
        <?php endif; ?>
        <a href="<?= $base ?>/pages/products/list.php"
           class="sidebar-link <?= strpos($current,'list') !== false ? 'active' : '' ?>">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
            Products
        </a>
        <a href="<?= $base ?>/pages/products/add.php"
           class="sidebar-link <?= strpos($current,'add') !== false ? 'active' : '' ?>">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
            Add Product
        </a>
    </div>
    <?php if (isAdmin()): ?>
    <div class="sidebar-section">
        <div class="sidebar-label">Admin</div>
        <a href="<?= $base ?>/pages/admin/users.php"
           class="sidebar-link <?= strpos($current,'users') !== false ? 'active' : '' ?>">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            Manage Users
        </a>
    </div>
    <?php endif; ?>
</aside>
