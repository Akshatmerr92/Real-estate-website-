<?php
/**
 * Footer Include
 * Real Estate Booking System
 */
?>
    </main>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <h5 class="footer-brand"><i class="bi bi-house-heart-fill me-2"></i><?= SITE_NAME ?></h5>
                    <p class="text-light-muted">India's most trusted real estate platform. Find your dream home with confidence and transparency.</p>
                    <div class="social-links">
                        <a href="https://www.facebook.com/"><i class="bi bi-facebook"></i></a>
                        <a href="https://x.com/"><i class="bi bi-twitter-x"></i></a>
                        <a href="https://www.instagram.com/"><i class="bi bi-instagram"></i></a>
                        <a href="https://www.linkedin.com/"><i class="bi bi-linkedin"></i></a>
                        <a href="https://www.youtube.com/"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h6 class="footer-heading">Quick Links</h6>
                    <ul class="footer-links">
                        <li><a href="<?= SITE_URL ?>">Home</a></li>
                        <li><a href="<?= SITE_URL ?>/properties/listing.php">Properties</a></li>
                        <li><a href="<?= SITE_URL ?>/about.php">About Us</a></li>
                        <li><a href="<?= SITE_URL ?>/reviews.php">Client Reviews</a></li>
                        <li><a href="<?= SITE_URL ?>/contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h6 class="footer-heading">Property Types</h6>
                    <ul class="footer-links">
                        <li><a href="<?= SITE_URL ?>/properties/listing.php?type=Apartment">Apartments</a></li>
                        <li><a href="<?= SITE_URL ?>/properties/listing.php?type=Villa">Villas</a></li>
                        <li><a href="<?= SITE_URL ?>/properties/listing.php?type=Plot">Plots</a></li>
                        <li><a href="<?= SITE_URL ?>/properties/listing.php?type=Commercial">Commercial</a></li>
                        <li><a href="<?= SITE_URL ?>/properties/listing.php?type=Penthouse">Penthouse</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h6 class="footer-heading">Contact Info</h6>
                    <ul class="footer-contact">
                        <li><i class="bi bi-geo-alt-fill"></i> <?= getSetting($pdo, 'contact_address', '123 Real Estate Tower, Mumbai') ?></li>
                        <li><i class="bi bi-telephone-fill"></i> <?= getSetting($pdo, 'contact_phone', '+91 98765 43210') ?></li>
                        <li><i class="bi bi-envelope-fill"></i> <?= getSetting($pdo, 'contact_email', SITE_EMAIL) ?></li>
                    </ul>
                </div>
            </div>
            <hr class="footer-divider">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 text-light-muted"><?= getSetting($pdo, 'footer_text', '© 2026 DreamHome Realty. All rights reserved.') ?></p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#" class="text-light-muted text-decoration-none me-3">Privacy Policy</a>
                    <a href="#" class="text-light-muted text-decoration-none">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- EMI Calculator Modal -->
    <div class="modal fade" id="emiModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content glass-card">
                <div class="modal-header border-0">
                    <h5 class="modal-title"><i class="bi bi-calculator me-2"></i>EMI Calculator</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Loan Amount (₹)</label>
                                <input type="range" class="form-range" id="emiLoanAmount" min="500000" max="100000000" step="100000" value="5000000">
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">₹5L</span>
                                    <span class="fw-bold text-primary" id="emiLoanDisplay">₹50,00,000</span>
                                    <span class="text-muted">₹10Cr</span>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Interest Rate (% p.a.)</label>
                                <input type="range" class="form-range" id="emiInterestRate" min="5" max="20" step="0.1" value="8.5">
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">5%</span>
                                    <span class="fw-bold text-primary" id="emiRateDisplay">8.5%</span>
                                    <span class="text-muted">20%</span>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Loan Tenure (Years)</label>
                                <input type="range" class="form-range" id="emiTenure" min="1" max="30" step="1" value="20">
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">1 Yr</span>
                                    <span class="fw-bold text-primary" id="emiTenureDisplay">20 Years</span>
                                    <span class="text-muted">30 Yrs</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="emi-result-card text-center p-4">
                                <h6 class="text-muted mb-3">Your Monthly EMI</h6>
                                <h2 class="display-5 fw-bold gradient-text mb-4" id="emiMonthly">₹43,391</h2>
                                <div class="row text-start g-3">
                                    <div class="col-12">
                                        <div class="d-flex justify-content-between py-2 border-bottom">
                                            <span class="text-muted">Principal Amount</span>
                                            <span class="fw-semibold" id="emiPrincipal">₹50,00,000</span>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="d-flex justify-content-between py-2 border-bottom">
                                            <span class="text-muted">Total Interest</span>
                                            <span class="fw-semibold text-danger" id="emiTotalInterest">₹54,13,933</span>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="d-flex justify-content-between py-2">
                                            <span class="text-muted">Total Payment</span>
                                            <span class="fw-bold text-success" id="emiTotalPayment">₹1,04,13,933</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Back to Top -->
    <button class="btn btn-primary back-to-top" id="backToTop"><i class="bi bi-arrow-up"></i></button>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Mappls (MapmyIndia) SDK -->
    <script src="https://apis.mappls.com/advancedmaps/api/<?= MAPPLS_API_KEY ?>/map_sdk?layer=vector&v=3.0&callback=mapplsReady" defer></script>
    <script>
        window.MAP_CONFIG = {
            apiKey: '<?= MAPPLS_API_KEY ?>',
            siteUrl: '<?= SITE_URL ?>'
        };
    </script>
    <!-- Custom JS -->
    <script src="<?= SITE_URL ?>/assets/js/main.js"></script>
    <?php if (isset($extraJs)) echo $extraJs; ?>
</body>
</html>
