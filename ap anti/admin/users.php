<?php
/**
 * Admin - Manage Users
 */
$pageTitle = 'Manage Users';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireRole('admin');

// Handle status toggle
if (isset($_GET['toggle_status'])) {
    $userId = intval($_GET['toggle_status']);
    if ($userId !== $_SESSION['user_id']) {
        $user = getUserById($pdo, $userId);
        if ($user) {
            $newStatus = $user['status'] === 'active' ? 'inactive' : 'active';
            $pdo->prepare("UPDATE users SET status = ? WHERE id = ?")->execute([$newStatus, $userId]);
            setFlash('success', 'User status updated.');
        }
    }
    redirect(SITE_URL . '/admin/users.php');
}

// Handle delete
if (isset($_GET['delete'])) {
    $userId = intval($_GET['delete']);
    if ($userId !== $_SESSION['user_id']) {
        $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$userId]);
        setFlash('success', 'User deleted.');
    }
    redirect(SITE_URL . '/admin/users.php');
}

// Filters
$roleFilter = sanitize($_GET['role'] ?? '');
$searchFilter = sanitize($_GET['search'] ?? '');

$where = ["1=1"];
$params = [];
if ($roleFilter) { $where[] = "role = ?"; $params[] = $roleFilter; }
if ($searchFilter) { $where[] = "(name LIKE ? OR email LIKE ?)"; $params[] = "%$searchFilter%"; $params[] = "%$searchFilter%"; }

$whereClause = implode(' AND ', $where);
$users = $pdo->prepare("SELECT * FROM users WHERE $whereClause ORDER BY created_at DESC");
$users->execute($params);
$users = $users->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> | <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="<?= SITE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="admin-wrapper">
        <?php include __DIR__ . '/includes/sidebar.php'; ?>
        <div class="admin-content">
            <button class="btn btn-outline-glass d-lg-none mb-3" id="sidebarToggle"><i class="bi bi-list"></i></button>
            <div class="admin-header">
                <h3>Manage Users</h3>
            </div>

            <?php displayFlash(); ?>

            <!-- Filters -->
            <div class="glass-card p-3 mb-4">
                <form method="GET" class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="search" placeholder="Search by name or email..." value="<?= $searchFilter ?>">
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" name="role">
                            <option value="">All Roles</option>
                            <option value="user" <?= $roleFilter === 'user' ? 'selected' : '' ?>>User</option>
                            <option value="agent" <?= $roleFilter === 'agent' ? 'selected' : '' ?>>Agent</option>
                            <option value="builder" <?= $roleFilter === 'builder' ? 'selected' : '' ?>>Builder</option>
                            <option value="admin" <?= $roleFilter === 'admin' ? 'selected' : '' ?>>Admin</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-gradient w-100">Filter</button>
                    </div>
                    <div class="col-md-2">
                        <a href="<?= SITE_URL ?>/admin/users.php" class="btn btn-outline-glass w-100">Clear</a>
                    </div>
                </form>
            </div>

            <div class="glass-card p-4">
                <div class="table-responsive">
                    <table class="table table-dark-custom">
                        <thead>
                            <tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Status</th><th>Joined</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                            <tr>
                                <td><?= $u['id'] ?></td>
                                <td><strong><?= sanitize($u['name']) ?></strong></td>
                                <td><?= sanitize($u['email']) ?></td>
                                <td><?= sanitize($u['phone'] ?? '-') ?></td>
                                <td><span class="badge" style="background:var(--gradient-primary)"><?= ucfirst($u['role']) ?></span></td>
                                <td>
                                    <span class="badge bg-<?= $u['status'] === 'active' ? 'success' : 'danger' ?>">
                                        <?= ucfirst($u['status']) ?>
                                    </span>
                                </td>
                                <td class="small"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="<?= SITE_URL ?>/admin/send_sms.php?phone=<?= urlencode($u['phone']) ?>&name=<?= urlencode($u['name']) ?>" class="btn btn-sm btn-outline-glass" title="Send SMS"><i class="bi bi-chat-left-dots"></i></a>
                                        <a href="<?= SITE_URL ?>/admin/user_edit.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-glass" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <?php if ($u['id'] !== $_SESSION['user_id']): ?>
                                            <a href="?toggle_status=<?= $u['id'] ?>" class="btn btn-sm btn-outline-glass" title="Toggle Status"><i class="bi bi-toggle-<?= $u['status'] === 'active' ? 'on' : 'off' ?>"></i></a>
                                            <a href="?delete=<?= $u['id'] ?>" class="btn btn-sm btn-outline-glass" title="Delete" onclick="return confirm('Delete this user?')"><i class="bi bi-trash"></i></a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
