<?php
/**
 * Admin - Send SMS (Fast2SMS)
 */
$pageTitle = 'Send SMS';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/keys.php';
require_once __DIR__ . '/../includes/functions.php';
requireRole('admin');

$phone = sanitize($_GET['phone'] ?? '');
$name = sanitize($_GET['name'] ?? '');

$successMsg = '';
$errorMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_sms'])) {
    if (!verifyCsrf($_POST['csrf_token'])) {
        $errorMsg = "Invalid security token.";
    } else {
        $recipient = sanitize($_POST['recipient']);
        $message = sanitize($_POST['message']);

        if (empty($recipient) || empty($message)) {
            $errorMsg = "Recipient and message are required.";
        } else {
            $result = sendFast2SMS($recipient, $message);
            if ($result['success']) {
                $successMsg = "SMS sent successfully to $recipient!";
            } else {
                $errorMsg = "Failed to send SMS: " . $result['message'];
            }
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
    <style>
        .sms-card {
            max-width: 600px;
            margin: 2rem auto;
            position: relative;
            overflow: hidden;
        }
        .sms-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(108,92,231,0.05) 0%, transparent 70%);
            z-index: 0;
            pointer-events: none;
        }
        .message-preview {
            background: rgba(255,255,255,0.05);
            border: 1px dashed var(--glass-border);
            border-radius: 12px;
            padding: 1rem;
            margin-top: 1rem;
            font-family: 'Courier New', Courier, monospace;
            min-height: 100px;
            position: relative;
        }
        .message-preview::after {
            content: 'Preview';
            position: absolute;
            top: -10px;
            right: 10px;
            background: var(--primary-color);
            color: white;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 0.7rem;
            font-family: 'Inter', sans-serif;
        }
        .char-count {
            font-size: 0.8rem;
            text-align: right;
            margin-top: 5px;
            color: var(--text-muted);
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <?php include __DIR__ . '/includes/sidebar.php'; ?>
        <div class="admin-content">
            <button class="btn btn-outline-glass d-lg-none mb-3" id="sidebarToggle"><i class="bi bi-list"></i></button>
            <div class="admin-header d-flex justify-content-between align-items-center">
                <h3><i class="bi bi-chat-left-dots me-2"></i>Send SMS Notification</h3>
                <a href="<?= SITE_URL ?>/admin/users.php" class="btn btn-outline-glass btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Back to Users
                </a>
            </div>

            <?php if ($successMsg): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i><?= $successMsg ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($errorMsg): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $errorMsg ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="glass-card sms-card p-4 animate-in">
                <form method="POST" action="">
                    <?= csrfField() ?>
                    <div class="mb-4 text-center">
                        <div class="d-inline-block p-3 rounded-circle mb-3" style="background:rgba(108,92,231,0.1);">
                            <i class="bi bi-phone-vibrate fs-1 text-primary"></i>
                        </div>
                        <h5>Fast2SMS Gateway</h5>
                        <p class="text-muted small">Send instant SMS notifications to your customers.</p>
                    </div>

                    <?php if ($name): ?>
                    <div class="alert alert-info py-2 small mb-3">
                        <i class="bi bi-person-fill me-2"></i>Recipient: <strong><?= $name ?></strong>
                    </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                            <input type="text" name="recipient" class="form-control" placeholder="Enter recipient phone number" value="<?= $phone ?>" required>
                        </div>
                        <div class="form-text small">Enter 10-digit mobile number (comma separated for multiple).</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Message Content</label>
                        <textarea name="message" id="messageInput" class="form-control" rows="4" placeholder="Type your message here..." required maxlength="160"></textarea>
                        <div class="char-count"><span id="charCount">0</span>/160 characters</div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small text-muted">Real-time Preview</label>
                        <div class="message-preview" id="messagePreview">
                            <span class="text-muted italic">Type something to see preview...</span>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" name="send_sms" class="btn btn-gradient btn-lg">
                            <i class="bi bi-send me-2"></i>Send Message Now
                        </button>
                    </div>
                </form>
            </div>

            <!-- Predefined Templates -->
            <div class="row mt-4 justify-content-center">
                <div class="col-md-8">
                    <div class="glass-card p-3">
                        <h6 class="mb-3"><i class="bi bi-lightning-charge me-2"></i>Quick Templates</h6>
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn btn-sm btn-outline-glass template-btn" data-msg="Hello! This is a reminder from DreamHome Realty regarding your property inquiry. How can we help you today?">Property Inquiry</button>
                            <button class="btn btn-sm btn-outline-glass template-btn" data-msg="Welcome to DreamHome Realty! Your account has been verified. Explore thousands of listings now.">Welcome Msg</button>
                            <button class="btn btn-sm btn-outline-glass template-btn" data-msg="Great news! A new property matching your preferences has been listed in your area. Check it out now on our website.">New Listing</button>
                            <button class="btn btn-sm btn-outline-glass template-btn" data-msg="Your support request #12345 has been resolved. Thank you for choosing DreamHome Realty.">Support Fixed</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function() {
            const $msgInput = $('#messageInput');
            const $msgPreview = $('#messagePreview');
            const $charCount = $('#charCount');

            $msgInput.on('input', function() {
                const val = $(this).val();
                $charCount.text(val.length);
                if (val.length > 0) {
                    $msgPreview.html(val.replace(/\n/g, '<br>'));
                } else {
                    $msgPreview.html('<span class="text-muted italic">Type something to see preview...</span>');
                }
            });

            $('.template-btn').click(function() {
                const msg = $(this).data('msg');
                $msgInput.val(msg).trigger('input');
            });

            // Mobile sidebar toggle
            $('#sidebarToggle').click(function() {
                $('.admin-sidebar').toggleClass('show');
            });
        });
    </script>
</body>
</html>
