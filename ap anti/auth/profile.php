<?php
/**
 * User Profile Management
 */
$pageTitle = 'My Profile';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireLogin();

$user = getUserById($pdo, $_SESSION['user_id']);
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request.';
    } else {
        $name = sanitize($_POST['name'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $company = sanitize($_POST['company'] ?? '');
        $bio = sanitize($_POST['bio'] ?? '');
        $address = sanitize($_POST['address'] ?? '');
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (empty($name)) $errors[] = 'Name is required.';

        // Password change
        if (!empty($newPassword)) {
            if (strlen($newPassword) < 6) $errors[] = 'New password must be at least 6 characters.';
            if ($newPassword !== $confirmPassword) $errors[] = 'Passwords do not match.';
        }

        if (empty($errors)) {
            $avatarPath = $user['avatar'];
            
            // Handle avatar upload
            if (!empty($_FILES['avatar']['name'])) {
                $uploadDir = __DIR__ . '/../uploads/profiles/';
                $file = [
                    'name' => $_FILES['avatar']['name'],
                    'size' => $_FILES['avatar']['size'],
                    'tmp_name' => $_FILES['avatar']['tmp_name'],
                    'error' => $_FILES['avatar']['error']
                ];
                $result = uploadImage($file, $uploadDir);
                if ($result['success']) {
                    // Delete old avatar if exists
                    if ($avatarPath && file_exists($uploadDir . $avatarPath)) {
                        @unlink($uploadDir . $avatarPath);
                    }
                    $avatarPath = $result['filename'];
                } else {
                    $errors[] = $result['message'];
                }
            }
            
            if (empty($errors)) {
                if (!empty($newPassword)) {
                    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE users SET name=?, phone=?, company=?, bio=?, address=?, password=?, avatar=?, updated_at=NOW() WHERE id=?");
                    $stmt->execute([$name, $phone, $company, $bio, $address, $hashedPassword, $avatarPath, $_SESSION['user_id']]);
                } else {
                    $stmt = $pdo->prepare("UPDATE users SET name=?, phone=?, company=?, bio=?, address=?, avatar=?, updated_at=NOW() WHERE id=?");
                    $stmt->execute([$name, $phone, $company, $bio, $address, $avatarPath, $_SESSION['user_id']]);
                }

                $_SESSION['user_name'] = $name;
                $user = getUserById($pdo, $_SESSION['user_id']);
                setFlash('success', 'Profile updated successfully!');
                redirect(SITE_URL . '/auth/profile.php');
            }
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-banner">
    <div class="container">
        <h1 class="gradient-text">My Profile</h1>
        <p>Manage your account information</p>
    </div>
</div>

<div class="container section-padding">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card p-4">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $e): ?><li><?= $e ?></li><?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <?= csrfField() ?>
                    
                    <div class="row mb-4 align-items-center">
                        <div class="col-auto">
                            <?php if (!empty($user['avatar']) && file_exists(__DIR__ . '/../uploads/profiles/' . $user['avatar'])): ?>
                                <img src="<?= SITE_URL ?>/uploads/profiles/<?= $user['avatar'] ?>" alt="Profile Photo" class="rounded-circle object-fit-cover" style="width: 100px; height: 100px; border: 3px solid var(--primary);">
                            <?php else: ?>
                                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 100px; height: 100px; background: var(--gradient-primary); color: white; border: 3px solid var(--primary-light);">
                                    <i class="bi bi-person fs-1"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="col">
                            <label class="form-label">Profile Photo</label>
                            <input type="file" class="form-control" name="avatar" accept="image/*">
                            <small class="text-muted">Recommended size: 300x300px (Max 5MB)</small>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name *</label>
                            <input type="text" class="form-control" name="name" value="<?= sanitize($user['name']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email (cannot change)</label>
                            <input type="email" class="form-control" value="<?= sanitize($user['email']) ?>" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="tel" class="form-control" name="phone" value="<?= sanitize($user['phone'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Role</label>
                            <input type="text" class="form-control" value="<?= ucfirst($user['role']) ?>" disabled>
                        </div>

                        <?php if (in_array($user['role'], ['agent', 'builder'])): ?>
                        <div class="col-md-6">
                            <label class="form-label">Company</label>
                            <input type="text" class="form-control" name="company" value="<?= sanitize($user['company'] ?? '') ?>">
                        </div>
                        <?php endif; ?>

                        <div class="col-12">
                            <label class="form-label">Bio</label>
                            <textarea class="form-control" name="bio" rows="3"><?= sanitize($user['bio'] ?? '') ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="address" rows="2"><?= sanitize($user['address'] ?? '') ?></textarea>
                        </div>

                        <div class="col-12"><hr style="border-color:var(--glass-border)"></div>
                        <div class="col-12"><h6 class="text-muted">Change Password (leave blank to keep current)</h6></div>

                        <div class="col-md-6">
                            <label class="form-label">New Password</label>
                            <input type="password" class="form-control" name="new_password" minlength="6">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" name="confirm_password">
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-gradient">
                                <i class="bi bi-check-lg me-2"></i>Update Profile
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
