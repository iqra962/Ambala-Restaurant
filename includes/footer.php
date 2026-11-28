<?php
/**
 * ---------------------------------------------------------------------
 * FOOTER INCLUDE (includes/footer.php)
 * Included at the bottom of every public page, before closing </body>.
 * ---------------------------------------------------------------------
 */
$phone      = getSetting('site_phone', DEFAULT_PHONE);
$email      = getSetting('site_email', DEFAULT_EMAIL);
$address    = getSetting('site_address', '123 Verdant Avenue, Suite 400, Gastronomy District, NY 10012');
$hours      = getSetting('opening_hours', 'Tues - Thurs: 5PM-10PM | Fri-Sat: 5PM-11PM | Sun: 11AM-9PM');
$whatsapp   = getSetting('whatsapp_number', DEFAULT_WHATSAPP);
$instagram  = getSetting('instagram_url', '#');
$facebook   = getSetting('facebook_url', '#');
?>
<!-- ============================ SITE FOOTER ============================ -->
<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">

            <!-- Brand + About -->
            <div class="footer-brand">
                <img src="/assets/images/logo.png" alt="Ambala Restaurant logo" class="footer-brand__logo-img">
                <p>Savor the artistry of modern gastronomy in an atmosphere of unhurried luxury. A heritage of flavor, redefined for the discerning palate.</p>
                <div class="footer-social">
                    <a href="<?= e($facebook) ?>" class="footer-social__link" aria-label="Facebook" target="_blank" rel="noopener"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="<?= e($instagram) ?>" class="footer-social__link" aria-label="Instagram" target="_blank" rel="noopener"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="footer-social__link" aria-label="Twitter"><i class="fa-brands fa-x-twitter"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="footer-heading">Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="/pages/about/index.php">Our Story</a></li>
                    <li><a href="/reservation/index.php">Book a Table</a></li>
                    <li><a href="/menu/index.php">Experience</a></li>
                    <li><a href="/pages/contact/index.php">Join the Team</a></li>
                </ul>
            </div>

            <!-- Opening Hours -->
            <div>
                <h4 class="footer-heading">Experience</h4>
                <ul class="footer-links">
                    <?php foreach (explode('|', $hours) as $line): ?>
                        <li><?= e(trim($line)) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Newsletter + Contact -->
            <div>
                <h4 class="footer-heading">Newsletter</h4>
                <p style="margin-bottom: var(--space-sm);">Subscribe for seasonal menu previews and exclusive event invites.</p>
                <form action="/api/newsletter-subscribe.php" method="POST" class="newsletter-form" id="newsletterForm">
                    <?php csrfField(); ?>
                    <input type="email" name="email" class="form-control" placeholder="Your email address" required>
                    <button type="submit" class="btn btn--primary btn--sm">Subscribe</button>
                </form>
            </div>
        </div>

        <!-- Address / Map row -->
        <div class="footer-grid" style="border-bottom:none; padding-top: var(--space-lg);">
            <div style="grid-column: span 2;">
                <ul class="footer-contact">
                    <li><i class="fa-solid fa-location-dot"></i> <?= e($address) ?></li>
                    <li><i class="fa-solid fa-phone"></i> <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $phone)) ?>"><?= e($phone) ?></a></li>
                    <li><i class="fa-solid fa-envelope"></i> <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></li>
                </ul>
            </div>
            <div style="grid-column: span 2;">
                <div class="footer-map">
                    <iframe src="https://www.google.com/maps?q=New+York&output=embed" loading="lazy" title="Ambala Restaurant location" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> Ambala Restaurant. All rights reserved.</p>
            <div class="flex gap-md">
                <a href="/pages/privacy-policy.php">Privacy Policy</a>
                <a href="/pages/terms.php">Terms</a>
            </div>
        </div>
    </div>
</footer>

<!-- Floating Action Buttons -->
<div class="floating-actions">
    <a href="https://wa.me/<?= e($whatsapp) ?>" class="floating-btn floating-btn--whatsapp" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
        <i class="fa-brands fa-whatsapp"></i>
    </a>
    <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $phone)) ?>" class="floating-btn floating-btn--call" aria-label="Call Ambala Restaurant">
        <i class="fa-solid fa-phone"></i>
    </a>
</div>

<!-- Back To Top -->
<button class="back-to-top" id="backToTop" aria-label="Back to top">
    <i class="fa-solid fa-arrow-up"></i>
</button>
<!-- ========================== /SITE FOOTER ============================= -->
