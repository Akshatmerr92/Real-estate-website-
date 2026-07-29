<?php
/**
 * User Registration
 */
$pageTitle = 'Register';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (isLoggedIn()) redirect(SITE_URL);

$errors = [];
$old = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request. Please try again.';
    } else {
        $name = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        $role = sanitize($_POST['role'] ?? 'user');
        $company = sanitize($_POST['company'] ?? '');

        $old = compact('name', 'email', 'phone', 'role', 'company');

        // Validation
        if (empty($name)) $errors[] = 'Name is required.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
        if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
        if ($password !== $confirm) $errors[] = 'Passwords do not match.';
        if (!in_array($role, ['user', 'agent', 'builder'])) $errors[] = 'Invalid role selected.';

        // Check if email exists
        if (empty($errors)) {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) $errors[] = 'Email already registered.';
        }

        if (empty($errors)) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, phone, role, company, status) VALUES (?, ?, ?, ?, ?, ?, 'active')");
            $stmt->execute([$name, $email, $hashedPassword, $phone, $role, $company]);

            setFlash('success', 'Registration successful! Please login.');
            redirect(SITE_URL . '/auth/login.php');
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
    <div class="auth-wrapper">
        <div class="auth-card fade-in-up">
            <div class="text-center mb-4">
                <a href="<?= SITE_URL ?>" class="text-decoration-none">
                    <h3 class="gradient-text"><i class="bi bi-house-heart-fill me-2"></i><?= SITE_NAME ?></h3>
                </a>
            </div>
            <h4 class="auth-title">Create Account</h4>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $e): ?>
                            <li><?= $e ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" class="needs-validation" novalidate>
                <?= csrfField() ?>
                
                <div class="mb-3">
                    <label class="form-label">Full Name *</label>
                    <input type="text" class="form-control" name="name" value="<?= $old['name'] ?? '' ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email Address *</label>
                    <input type="email" class="form-control" name="email" value="<?= $old['email'] ?? '' ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone Number</label>
                    <input type="tel" class="form-control" name="phone" value="<?= $old['phone'] ?? '' ?>" pattern="[0-9]{10}" placeholder="10-digit mobile number">
                </div>

                <div class="mb-3">
                    <label class="form-label">Register As *</label>
                    <select class="form-select" name="role" id="regRole" required>
                        <option value="user" <?= ($old['role'] ?? '') === 'user' ? 'selected' : '' ?>>Buyer / User</option>
                        <option value="agent" <?= ($old['role'] ?? '') === 'agent' ? 'selected' : '' ?>>Agent / Broker</option>
                        <option value="builder" <?= ($old['role'] ?? '') === 'builder' ? 'selected' : '' ?>>Builder / Developer</option>
                    </select>
                </div>

                <div class="mb-3" id="companyField" style="display:none;">
                    <label class="form-label">Company Name</label>
                    <input type="text" class="form-control" name="company" value="<?= $old['company'] ?? '' ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Password *</label>
                    <input type="password" class="form-control" name="password" minlength="6" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Confirm Password *</label>
                    <input type="password" class="form-control" name="confirm_password" required>
                </div>

                <button type="submit" class="btn btn-gradient w-100 mb-3">
                    <i class="bi bi-person-plus me-2"></i>Create Account
                </button>

                <p class="text-center text-muted mb-0">
                    Already have an account? <a href="<?= SITE_URL ?>/auth/login.php">Login here</a>
                </p>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('regRole').addEventListener('change', function() {
            document.getElementById('companyField').style.display = 
                (this.value === 'agent' || this.value === 'builder') ? 'block' : 'none';
        });
        // Trigger on load
        document.getElementById('regRole').dispatchEvent(new Event('change'));
    </script>
</body>
</html>
