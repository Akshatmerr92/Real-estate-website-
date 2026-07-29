<?php
/**
 * Reviews Page (formerly Testimonials)
 */
$pageTitle = 'Client Reviews';
require_once __DIR__ . '/includes/header.php';

// Handle review submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (verifyCsrf($_POST['csrf_token'] ?? '')) {
        $name = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $designation = sanitize($_POST['designation'] ?? '');
        $message = sanitize($_POST['message'] ?? '');
        $rating = intval($_POST['rating'] ?? 5);
        $rating = max(1, min(5, $rating));

        if (!empty($name) && !empty($message)) {
            $stmt = $pdo->prepare("INSERT INTO testimonials (name, email, phone, designation, message, rating, approved) VALUES (?, ?, ?, ?, ?, ?, 0)");
            $stmt->execute([$name, $email, $phone, $designation, $message, $rating]);
            
            // Real SMS Notification Logic via Smsindiahub
            if (!empty($phone)) {
                $smsMessage = "Hi $name, thank you for your review on DreamHome Realty! Our team will verify it shortly. Have a great day!";
                $smsResult = sendSMS($phone, $smsMessage);
                
                if ($smsResult['success']) {
                    setFlash('success', 'Thank you for your review! A confirmation SMS has been sent to your phone. It will be visible after approval.');
                } else {
                    setFlash('success', 'Thank you for your review! It will be visible after approval (SMS notification failed but review saved).');
                }
            } else {
                setFlash('success', 'Thank you for your review! It will be visible after admin approval.');
            }
            redirect(SITE_URL . '/reviews.php');
        }
    }
}

$stmt = $pdo->query("SELECT * FROM testimonials WHERE approved = 1 ORDER BY created_at DESC");
$testimonials = $stmt->fetchAll();
?>

<div class="page-banner" style="background: var(--gradient-hero); padding: 80px 0; text-align: center; border-bottom: 1px solid var(--glass-border);">
    <div class="container">
        <h1 class="hero-title gradient-text">Client Reviews</h1>
        <p class="hero-subtitle mx-auto">See what our community says about their journey with <?= SITE_NAME ?></p>
    </div>
</div>

<div class="container section-padding">
    <div class="row g-4 mb-5">
        <?php if (empty($testimonials)): ?>
            <div class="col-12 text-center py-5">
                <div class="glass-card p-5">
                    <i class="bi bi-chat-heart fs-1 d-block mb-3" style="color:var(--primary-light)"></i>
                    <h4>No reviews yet</h4>
                    <p class="text-secondary">Be the first to share your experience and get notified!</p>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($testimonials as $t): ?>
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card h-100 glass-card p-4">
                    <div class="stars mb-3">
                        <?php for ($i = 0; $i < $t['rating']; $i++): ?><i class="bi bi-star-fill" style="color:#ffd700"></i><?php endfor; ?>
                        <?php for ($i = $t['rating']; $i < 5; $i++): ?><i class="bi bi-star" style="color:var(--text-muted)"></i><?php endfor; ?>
                    </div>
                    <p class="message text-secondary mb-4" style="font-style: italic; line-height: 1.8;">"<?= sanitize($t['message']) ?>"</p>
                    <div class="d-flex align-items-center mt-auto">
                        <div class="author-info">
                            <h6 class="mb-0 fw-bold"><?= sanitize($t['name']) ?></h6>
                            <?php if ($t['designation']): ?>
                                <small class="text-muted"><?= sanitize($t['designation']) ?></small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Submit Review -->
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card p-5" style="border: 2px solid var(--primary-light);">
                <div class="text-center mb-4">
                    <span class="badge bg-primary-light mb-2">Share Your Story</span>
                    <h3 class="fw-bold">Write a <span class="gradient-text">Review</span></h3>
                    <p class="text-muted">Your feedback helps us grow and serve you better.</p>
                </div>
                <form method="POST">
                    <?= csrfField() ?>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Full Name *</label>
                            <input type="text" class="form-control" name="name" placeholder="John Doe" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email Address</label>
                            <input type="email" class="form-control" name="email" placeholder="john@example.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Phone Number * (For Notifications)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark-light border-glass"><i class="bi bi-phone"></i></span>
                                <input type="tel" class="form-control" name="phone" placeholder="+91 XXXXX XXXXX" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Designation / Role</label>
                            <input type="text" class="form-control" name="designation" placeholder="e.g., Homeowner, Investor">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Your Rating *</label>
                            <div class="d-flex gap-3 rating-select p-3 glass-card" style="background: rgba(255,255,255,0.03)">
                                <?php for($i=5; $i>=1; $i--): ?>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="rating" id="rate<?= $i ?>" value="<?= $i ?>" <?= $i==5 ? 'checked' : '' ?>>
                                        <label class="form-check-label text-warning" for="rate<?= $i ?>">
                                            <?php for($j=0; $j<$i; $j++) echo '★'; ?>
                                        </label>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Your Experience *</label>
                            <textarea class="form-control" name="message" rows="5" placeholder="Tell us about your experience with our services..." required></textarea>
                        </div>
                        <div class="col-12 text-center mt-5">
                            <button type="submit" class="btn btn-gradient btn-lg px-5">
                                <i class="bi bi-send-fill me-2"></i>Submit Review & Get Notified
                            </button>
                            <p class="small text-muted mt-3"><i class="bi bi-shield-check me-1"></i> Your phone number will only be used for project updates and notifications.</p>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .border-glass { border: 1px solid var(--glass-border) !important; }
    .rating-select .form-check-input:checked + .form-check-label { font-weight: 800; transform: scale(1.1); }
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
