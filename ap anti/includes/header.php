<?php
/**
 * Header Include
 * Real Estate Booking System
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= $pageDescription ?? 'Find your dream home with DreamHome Realty - India\'s trusted real estate platform' ?>">
    <title><?= isset($pageTitle) ? $pageTitle . ' | ' . SITE_NAME : SITE_NAME ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?= SITE_URL ?>/assets/css/style.css?v=<?= time() ?>" rel="stylesheet">
    <?php if (isset($extraCss)) echo $extraCss; ?>
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar d-none d-lg-block">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="top-bar-left">
                <span><i class="bi bi-telephone-fill me-1"></i> <?= getSetting($pdo, 'contact_phone', '+91 98765 43210') ?></span>
                <span class="ms-3"><i class="bi bi-envelope-fill me-1"></i> <?= getSetting($pdo, 'contact_email', SITE_EMAIL) ?></span>
            </div>
            <div class="top-bar-right">
                <?php if (isLoggedIn()): ?>
                    <span><i class="bi bi-person-circle me-1"></i> Welcome, <?= sanitize($_SESSION['user_name']) ?></span>
                <?php else: ?>
                    <a href="<?= SITE_URL ?>/auth/login.php" class="text-decoration-none me-3" style="color:var(--text-secondary)"><i class="bi bi-box-arrow-in-right me-1"></i>Login</a>
                    <a href="<?= SITE_URL ?>/auth/register.php" class="text-decoration-none" style="color:var(--text-secondary)"><i class="bi bi-person-plus me-1"></i>Register</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top main-navbar">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= SITE_URL ?>">
                <i class="bi bi-house-heart-fill me-2"></i><?= SITE_NAME ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item me-2">
                        <button id="themeToggle" class="btn btn-link nav-link px-2 theme-toggle" title="Toggle Theme">
                            <i class="bi bi-moon-stars"></i>
                        </button>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>"><i class="bi bi-house me-1"></i>Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/properties/listing.php"><i class="bi bi-buildings me-1"></i>Properties</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/reviews.php"><i class="bi bi-star me-1"></i>Reviews</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/about.php"><i class="bi bi-info-circle me-1"></i>About</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/contact.php"><i class="bi bi-envelope me-1"></i>Contact</a></li>
                    
                    <?php if (isLoggedIn()): ?>
                        <?php if (hasRole('admin')): ?>
                            <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/admin/"><i class="bi bi-speedometer2 me-1"></i>Admin Panel</a></li>
                        <?php elseif (hasRole('agent') || hasRole('builder')): ?>
                            <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/agent/"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li>
                        <?php endif; ?>
                        
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i><?= sanitize($_SESSION['user_name']) ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="<?= SITE_URL ?>/auth/profile.php"><i class="bi bi-person me-2"></i>Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?= SITE_URL ?>/auth/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item d-lg-none"><a class="nav-link" href="<?= SITE_URL ?>/auth/login.php"><i class="bi bi-box-arrow-in-right me-1"></i>Login</a></li>
                        <li class="nav-item d-lg-none"><a class="nav-link" href="<?= SITE_URL ?>/auth/register.php"><i class="bi bi-person-plus me-1"></i>Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <div class="container mt-3">
        <?php displayFlash(); ?>
    </div>

    <!-- Main Content -->
    <main>
