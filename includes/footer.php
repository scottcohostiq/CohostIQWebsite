    </main>

    <!-- Footer -->
    <footer class="footer" role="contentinfo">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="index.php" class="logo" aria-label="CohostIQ - Home">
                        <span style="display:block;position:relative;overflow:hidden;width:min(184px, 54vw);max-width:100%;aspect-ratio:5"><img src="/images/cohostiq-wordmark.png" alt="CohostIQ" style="position:absolute;left:-11.11%;top:-50%;width:120%;max-width:none;max-height:none;height:auto;display:block"></span>
                    </a>
                    <p class="footer-description">
                        Operational tools for vacation rental co-hosts and property managers. Billing, maintenance tracking, team management, and reporting that your PMS doesn't provide.
                    </p>
                </div>
                <div class="footer-column">
                    <h4>Product</h4>
                    <nav class="footer-links" aria-label="Product links">
                        <a href="features.php">Features</a>
                        <a href="hoa.php">HOA &amp; COA</a>
                        <a href="integrations.php">Integrations</a>
                        <a href="<?php echo ($currentPage ?? '') === 'hoa' ? 'hoa.php#hoa-pricing' : 'signup.php#pricing'; ?>">Pricing</a>
                        <a href="faq.php">FAQ</a>
                    </nav>
                </div>
                <div class="footer-column">
                    <h4>Company</h4>
                    <nav class="footer-links" aria-label="Company links">
                        <a href="mailto:support@cohostiq.app">Contact</a>
                        <a href="mailto:support@cohostiq.app">Support</a>
                    </nav>
                </div>
                <div class="footer-column">
                    <h4>Legal</h4>
                    <nav class="footer-links" aria-label="Legal links">
                        <a href="privacy.php">Privacy Policy</a>
                        <a href="https://cohostiq.app/compliance/terms.html">Terms of Service</a>
                    </nav>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> CohostIQ. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Cookie Consent Banner -->
    <div id="cookieConsent" class="cookie-consent" role="dialog" aria-label="Cookie consent" aria-hidden="true">
        <div class="cookie-consent-content">
            <p>We use essential cookies to make this site work. We do not use tracking or advertising cookies. By continuing to use this site, you accept our use of essential cookies.</p>
            <div class="cookie-consent-actions">
                <button id="cookieAccept" class="btn btn-primary btn-sm">Accept</button>
                <button id="cookieDecline" class="btn btn-outline btn-sm">Decline</button>
            </div>
        </div>
    </div>

    <script src="js/main.js?v=20261018"></script>
</body>
</html>
