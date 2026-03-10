<?php
require_once 'includes/functions.php';
startSession();
if (isLoggedIn()) {
    if (isAdmin()) redirect('/inventory-system/pages/admin/dashboard.php');
    else redirect('/inventory-system/pages/products/list.php');
} else {
    redirect('/inventory-system/pages/auth/login.php');
}
