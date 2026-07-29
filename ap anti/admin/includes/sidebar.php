<?php
/**
 * Admin Sidebar Navigation
 */
?>
<div class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-brand">
        <h4><i class="bi bi-house-heart-fill me-2"></i><?= SITE_NAME ?></h4>
        <small class="text-muted">Admin Panel</small>
    </div>
    <nav class="mt-3">
        <a href="<?= SITE_URL ?>/admin/" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="<?= SITE_URL ?>/admin/properties.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'properties.php' || basename($_SERVER['PHP_SELF']) === 'property_add.php' || basename($_SERVER['PHP_SELF']) === 'property_edit.php' ? 'active' : '' ?>">
            <i class="bi bi-buildings"></i> Properties
        </a>
        <a href="<?= SITE_URL ?>/admin/users.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'users.php' || basename($_SERVER['PHP_SELF']) === 'user_edit.php' ? 'active' : '' ?>">
            <i class="bi bi-people"></i> Users
        </a>
        <a href="<?= SITE_URL ?>/admin/reviews.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'reviews.php' ? 'active' : '' ?>">
            <i class="bi bi-star-fill"></i> Reviews
        </a>
        <a href="<?= SITE_URL ?>/admin/send_sms.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'send_sms.php' ? 'active' : '' ?>">
            <i class="bi bi-chat-left-dots"></i> Send SMS
        </a>
        <a href="<?= SITE_URL ?>/admin/contacts.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'contacts.php' ? 'active' : '' ?>">
            <i class="bi bi-envelope"></i> Contact Queries
        </a>
        <a href="<?= SITE_URL ?>/admin/settings.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'settings.php' ? 'active' : '' ?>">
            <i class="bi bi-gear"></i> Settings
        </a>
        <hr style="border-color:var(--glass-border);margin:15px 20px;">
        <a href="<?= SITE_URL ?>" class="nav-link">
            <i class="bi bi-globe"></i> View Website
        </a>
        <a href="<?= SITE_URL ?>/auth/profile.php" class="nav-link">
            <i class="bi bi-person"></i> My Profile
        </a>
        <a href="#" class="nav-link theme-toggle" id="themeToggle" title="Toggle Theme">
            <i class="bi bi-moon-stars"></i> Theme Mode
        </a>
        <a href="<?= SITE_URL ?>/auth/logout.php" class="nav-link">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </nav>
</div>
