<?php
/**
 * Contact Page
 */
$pageTitle = 'Contact Us';
require_once __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (verifyCsrf($_POST['csrf_token'] ?? '')) {
        $name = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $subject = sanitize($_POST['subject'] ?? '');
        $message = sanitize($_POST['message'] ?? '');

        if (!empty($name) && !empty($email) && !empty($message)) {
            $stmt = $pdo->prepare("INSERT INTO contact_queries (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $subject, $message]);
            setFlash('success', 'Thank you! Your message has been sent. We will get back to you soon.');
            redirect(SITE_URL . '/contact.php');
        } else {
            setFlash('error', 'Please fill in all required fields.');
        }
    }
}
?>

<div class="page-banner">
    <div class="container">
        <h1 class="gradient-text">Contact Us</h1>
        <p>We'd love to hear from you</p>
    </div>
</div>

<div class="container section-padding">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="detail-info-card h-100">
                <h5><i class="bi bi-headset me-2"></i>Get In Touch</h5>
                <div class="mb-4">
                    <div class="d-flex gap-3 mb-3">
                        <div class="flex-shrink-0">
                            <div style="width:45px;height:45px;border-radius:12px;background:rgba(108,92,231,0.15);display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-geo-alt" style="color:var(--primary-light);font-size:1.2rem;"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="mb-1">Address</h6>
                            <p class="text-muted small mb-0"><?= getSetting($pdo, 'contact_address') ?></p>
                        </div>
                    </div>
                    <div class="d-flex gap-3 mb-3">
                        <div class="flex-shrink-0">
                            <div style="width:45px;height:45px;border-radius:12px;background:rgba(0,206,201,0.15);display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-telephone" style="color:var(--secondary);font-size:1.2rem;"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="mb-1">Phone</h6>
                            <p class="text-muted small mb-0"><?= getSetting($pdo, 'contact_phone') ?></p>
                        </div>
                    </div>
                    <div class="d-flex gap-3 mb-3">
                        <div class="flex-shrink-0">
                            <div style="width:45px;height:45px;border-radius:12px;background:rgba(253,121,168,0.15);display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-envelope" style="color:var(--accent);font-size:1.2rem;"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="mb-1">Email</h6>
                            <p class="text-muted small mb-0"><?= getSetting($pdo, 'contact_email') ?></p>
                        </div>
                    </div>
                </div>
                <div class="social-links mt-4">
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-twitter-x"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="detail-info-card">
                <h5><i class="bi bi-pencil-square me-2"></i>Send us a Message</h5>
                <form method="POST" class="needs-validation" novalidate>
                    <?= csrfField() ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name *</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="tel" class="form-control" name="phone">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Subject</label>
                            <input type="text" class="form-control" name="subject">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Message *</label>
                            <textarea class="form-control" name="message" rows="5" required></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-gradient">
                                <i class="bi bi-send me-2"></i>Send Message
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
