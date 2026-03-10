<?php
require_once '../../includes/db.php';
require_once '../../includes/functions.php';
requireAdmin();

$success = $_GET['success'] ?? '';
$errors  = [];

// Handle add user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    $name     = sanitize($conn, $_POST['name'] ?? '');
    $username = sanitize($conn, $_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role     = in_array($_POST['role'] ?? '', ['admin','staff']) ? $_POST['role'] : 'staff';

    if (!$name)     $errors[] = 'Name is required.';
    if (!$username) $errors[] = 'Username is required.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';

    // Check duplicate username
    $chk = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $chk->bind_param("s", $username);
    $chk->execute();
    if ($chk->get_result()->num_rows > 0) $errors[] = 'Username already exists.';
    $chk->close();

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (name, username, password, role) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss", $name, $username, $hash, $role);
        $stmt->execute();
        $stmt->close();
        redirect('users.php?success=added');
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    $me = currentUser();
    if ($del_id !== (int)$me['id']) {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $del_id);
        $stmt->execute();
        $stmt->close();
    }
    redirect('users.php?success=deleted');
}

$users = $conn->query("SELECT * FROM users ORDER BY role, name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users — InvenTrack</title>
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
                    <div class="breadcrumb">Admin</div>
                    <h1 class="page-title">Manage Users</h1>
                    <p class="page-sub">Add, view, and remove system users.</p>
                </div>
            </div>

            <?php if ($success === 'added'): ?>
                <div class="alert alert-success">✓ User added successfully.</div>
            <?php elseif ($success === 'deleted'): ?>
                <div class="alert alert-warning">User removed.</div>
            <?php endif; ?>

            <div style="display:grid; grid-template-columns: 1fr 360px; gap:20px; align-items:start;">

                <!-- Users Table -->
                <div class="card">
                    <div class="card-header">
                        <span>All Users</span>
                        <span class="badge badge-neutral"><?= $users->num_rows ?> users</span>
                    </div>
                    <div class="card-body" style="padding:0">
                        <table>
                            <thead><tr>
                                <th>Name</th><th>Username</th><th>Role</th><th>Actions</th>
                            </tr></thead>
                            <tbody>
                            <?php
                            $me = currentUser();
                            while ($u = $users->fetch_assoc()):
                            ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-center gap-2">
                                            <div class="user-avatar" style="width:28px;height:28px;font-size:11px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--accent2));display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;flex-shrink:0">
                                                <?= strtoupper(substr($u['name'],0,1)) ?>
                                            </div>
                                            <?= htmlspecialchars($u['name']) ?>
                                            <?php if ($u['id'] == $me['id']): ?>
                                                <span class="badge badge-info" style="font-size:10px">You</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="text-muted">@<?= htmlspecialchars($u['username']) ?></td>
                                    <td><span class="badge badge-<?= $u['role'] ?>"><?= ucfirst($u['role']) ?></span></td>
                                    <td>
                                        <?php if ($u['id'] != $me['id']): ?>
                                            <a href="users.php?delete=<?= $u['id'] ?>"
                                               class="btn-icon del"
                                               onclick="return confirm('Remove this user?')"
                                               title="Delete">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted text-sm">—</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Add User Form -->
                <div class="card">
                    <div class="card-header">Add New User</div>
                    <div class="card-body">
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <?php foreach ($errors as $e): ?><div><?= $e ?></div><?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        <form method="POST">
                            <input type="hidden" name="action" value="add">
                            <div class="form-group">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="name" class="form-control" placeholder="e.g. Juan dela Cruz"
                                       value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" placeholder="e.g. jdelacruz"
                                       value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Min. 6 characters">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Role</label>
                                <select name="role" class="form-select">
                                    <option value="staff">Staff</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                Add User
                            </button>
                        </form>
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
