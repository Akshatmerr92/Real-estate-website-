<?php
/**
 * Admin - Edit User
 */
$pageTitle = 'Edit User';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireRole('admin');

$id = intval($_GET['id'] ?? 0);
if (!$id) redirect(SITE_URL . '/admin/users.php');
$user = getUserById($pdo, $id);
if (!$user) redirect(SITE_URL . '/admin/users.php');

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (verifyCsrf($_POST['csrf_token'] ?? '')) {
        $name = sanitize($_POST['name'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $role = sanitize($_POST['role'] ?? 'user');
        $status = sanitize($_POST['status'] ?? 'active');
        $company = sanitize($_POST['company'] ?? '');

        if (empty($name)) $errors[] = 'Name is required.';
        if (!in_array($role, ['user', 'admin', 'agent', 'builder'])) $errors[] = 'Invalid role.';

        if (empty($errors)) {
            $stmt = $pdo->prepare("UPDATE users SET name=?, phone=?, role=?, status=?, company=? WHERE id=?");
            $stmt->execute([$name, $phone, $role, $status, $company, $id]);
            setFlash('success', 'User updated successfully.');
            redirect(SITE_URL . '/admin/users.php');
        }
    }
}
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
            <div class="admin-header">
                <h3>Edit User: <?= sanitize($user['name']) ?></h3>
                <a href="<?= SITE_URL ?>/admin/users.php" class="btn btn-outline-glass"><i class="bi bi-arrow-left me-2"></i>Back</a>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= $e ?></li><?php endforeach; ?></ul></div>
            <?php endif; ?>

            <div class="glass-card p-4">
                <form method="POST">
                    <?= csrfField() ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Name *</label>
                            <input type="text" class="form-control" name="name" value="<?= sanitize($user['name']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email (read-only)</label>
                            <input type="email" class="form-control" value="<?= sanitize($user['email']) ?>" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="tel" class="form-control" name="phone" value="<?= sanitize($user['phone'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Company</label>
                            <input type="text" class="form-control" name="company" value="<?= sanitize($user['company'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Role</label>
                            <select class="form-select" name="role">
                                <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>User</option>
                                <option value="agent" <?= $user['role'] === 'agent' ? 'selected' : '' ?>>Agent</option>
                                <option value="builder" <?= $user['role'] === 'builder' ? 'selected' : '' ?>>Builder</option>
                                <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status">
                                <option value="active" <?= $user['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="inactive" <?= $user['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                <option value="banned" <?= $user['status'] === 'banned' ? 'selected' : '' ?>>Banned</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-gradient"><i class="bi bi-check-lg me-2"></i>Update User</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
