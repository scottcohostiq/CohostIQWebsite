<?php
$pageTitle = 'Pricing | CohostIQ';
$pageDescription = 'Sign up for CohostIQ. Vacation rental operations management with billing, maintenance tracking, team management, and reporting. First 2 months free.';
$currentPage = 'signup';
$pageCanonical = '/signup.php';
require_once __DIR__ . '/includes/header.php';
?>
    <!-- Pricing Section -->
    <section class="section section-gray" id="pricing">
        <div class="container">
            <div class="section-header">
                <span class="section-label">Pricing</span>
                <h1 class="section-title">Pricing for short-term rental cohosts</h1>
                <p class="section-description">
                    For vacation rental and short-term rental portfolios. Start with 2 months free, then pay
                    per property with volume discounts as you grow.
                </p>
            </div>

            <!-- Pricing Table -->
            <div style="max-width: 600px; margin: 0 auto;">
                <div class="pricing-card">
                    <div class="pricing-card-header">
                        <div class="pricing-icon pricing-icon-blue"><?php echo ciq_icon('home'); ?></div>
                        <h3>Per Property / Month</h3>
                        <p>Your rate is based on your total property count:</p>
                    </div>
                    <div class="pricing-tiers">
                        <div class="pricing-tier">
                            <span>1-25 properties</span>
                            <span class="price">$10<span class="unit">/each</span></span>
                        </div>
                        <div class="pricing-tier">
                            <span>26-50 properties</span>
                            <span class="price">$9<span class="unit">/each</span></span>
                        </div>
                        <div class="pricing-tier">
                            <span>51-100 properties</span>
                            <span class="price">$8<span class="unit">/each</span></span>
                        </div>
                        <div class="pricing-tier pricing-tier-last">
                            <span>101+ properties</span>
                            <span class="price">$7.25<span class="unit">/each</span></span>
                        </div>
                    </div>
                    <div class="pricing-note">
                        <p><strong>Volume pricing:</strong> Pricing uses graduated tiers. For example, 55 properties = 25 &times; $10 + 25 &times; $9 + 5 &times; $8 = $515/mo.</p>
                    </div>
                </div>
            </div>

            <!-- Pricing Calculator -->
            <div class="pricing-calculator" id="pricingCalculator">
                <h3>Estimate Your Monthly Cost</h3>
                <p class="pricing-calculator-sub">Drag the slider or type a property count.</p>

                <div class="pricing-calc-input-row">
                    <input type="range" id="calcSlider" class="pricing-calc-slider"
                           min="1" max="300" value="25" step="1"
                           aria-label="Property count slider">
                    <div class="pricing-calc-input-wrap">
                        <input type="number" id="calcInput" class="pricing-calc-input"
                               min="1" max="9999" value="25"
                               aria-label="Property count">
                        <span class="pricing-calc-input-label">properties</span>
                    </div>
                </div>

                <div class="pricing-calc-result">
                    <div class="pricing-calc-result-main">
                        <div class="pricing-calc-result-value" id="calcTotal" aria-live="polite">$250</div>
                        <div class="pricing-calc-result-label">per month</div>
                    </div>
                    <div class="pricing-calc-result-meta">
                        <div class="pricing-calc-result-row">
                            <span>Effective rate</span>
                            <strong id="calcEffective">$10.00 / property</strong>
                        </div>
                        <div class="pricing-calc-result-row">
                            <span>12 full paid months</span>
                            <strong id="calcAnnual">$3,000 / year</strong>
                        </div>
                    </div>
                </div>

                <div class="pricing-calc-breakdown" id="calcBreakdown">
                    <div class="pricing-calc-breakdown-label">Tier breakdown</div>
                    <div class="pricing-calc-breakdown-rows" id="calcBreakdownRows"></div>
                </div>

                <p class="pricing-calc-foot">The first 2 calendar months are free. Estimates cover core features only. Cleaning is included. Owner access is priced separately.</p>
            </div>
            <script>
            (function() {
                var slider     = document.getElementById('calcSlider');
                var input      = document.getElementById('calcInput');
                var totalEl    = document.getElementById('calcTotal');
                var effEl      = document.getElementById('calcEffective');
                var annualEl   = document.getElementById('calcAnnual');
                var rowsEl     = document.getElementById('calcBreakdownRows');
                if (!slider || !input || !totalEl) return;

                // Graduated tiers: [upperBound, rate]
                // Properties 1..25 at $10, 26..50 at $9, 51..100 at $8, 101+ at $7.25
                var tiers = [
                    { upTo: 25,  rate: 10.00, label: '1 to 25'   },
                    { upTo: 50,  rate: 9.00,  label: '26 to 50'  },
                    { upTo: 100, rate: 8.00,  label: '51 to 100' },
                    { upTo: Infinity, rate: 7.25, label: '101+' }
                ];

                function fmt(n) {
                    return '$' + n.toLocaleString('en-US', { minimumFractionDigits: 0, maximumFractionDigits: 2 });
                }

                function calculate(count) {
                    count = Math.max(1, Math.floor(Number(count) || 1));
                    var remaining = count;
                    var prevBound = 0;
                    var total = 0;
                    var breakdown = [];
                    for (var i = 0; i < tiers.length && remaining > 0; i++) {
                        var tier = tiers[i];
                        var capacity = tier.upTo - prevBound;
                        var used = Math.min(remaining, capacity);
                        if (used > 0) {
                            var sub = used * tier.rate;
                            total += sub;
                            breakdown.push({ label: tier.label, count: used, rate: tier.rate, sub: sub });
                        }
                        remaining -= used;
                        prevBound = tier.upTo;
                    }
                    return { count: count, total: total, breakdown: breakdown };
                }

                function render(count) {
                    var r = calculate(count);
                    totalEl.textContent = fmt(r.total);
                    effEl.textContent = fmt(r.total / r.count) + ' / property';
                    annualEl.textContent = fmt(r.total * 12) + ' / year';
                    var html = '';
                    for (var i = 0; i < r.breakdown.length; i++) {
                        var b = r.breakdown[i];
                        html += '<div class="pricing-calc-breakdown-row">'
                            + '<span>' + b.count + ' &times; ' + fmt(b.rate) + ' (' + b.label + ')</span>'
                            + '<strong>' + fmt(b.sub) + '</strong>'
                            + '</div>';
                    }
                    rowsEl.innerHTML = html;
                }

                function syncFromSlider() {
                    input.value = slider.value;
                    render(slider.value);
                }
                function syncFromInput() {
                    var n = Math.max(1, Math.floor(Number(input.value) || 1));
                    if (n > 300) {
                        slider.value = 300;
                    } else {
                        slider.value = n;
                    }
                    render(n);
                }

                slider.addEventListener('input', syncFromSlider);
                input.addEventListener('input', syncFromInput);
                input.addEventListener('blur', function() {
                    var n = Math.max(1, Math.floor(Number(input.value) || 1));
                    input.value = n;
                });

                render(slider.value);
            })();
            </script>

            <!-- What's Included -->
            <div class="pricing-included">
                <h3>Included in the core price</h3>
                <div class="pricing-included-grid">
                    <div class="included-item"><span class="check"><?php echo ciq_icon('check'); ?></span><span>All Airbnb payout methods</span></div>
                    <div class="included-item"><span class="check"><?php echo ciq_icon('check'); ?></span><span>Owner statements & billing</span></div>
                    <div class="included-item"><span class="check"><?php echo ciq_icon('check'); ?></span><span>Maintenance ticketing</span></div>
                    <div class="included-item"><span class="check"><?php echo ciq_icon('check'); ?></span><span>Cleaning operations</span></div>
                    <div class="included-item"><span class="check"><?php echo ciq_icon('check'); ?></span><span>Property item tracking</span></div>
                    <div class="included-item"><span class="check"><?php echo ciq_icon('check'); ?></span><span>Team management</span></div>
                    <div class="included-item"><span class="check"><?php echo ciq_icon('check'); ?></span><span>Reporting & analytics</span></div>
                    <div class="included-item"><span class="check"><?php echo ciq_icon('check'); ?></span><span>PMS integrations</span></div>
                    <div class="included-item"><span class="check"><?php echo ciq_icon('check'); ?></span><span>QuickBooks integration</span></div>
                    <div class="included-item"><span class="check"><?php echo ciq_icon('check'); ?></span><span>Unlimited team members</span></div>
                </div>
            </div>

            <p class="pricing-enterprise">
                Have questions about pricing? <a href="mailto:support@cohostiq.app" style="color: #233e50;">Contact us</a>, we're happy to help.
            </p>
        </div>
    </section>

    <div class="container"><a href="https://cohostiq.app/signup/signup.php" class="btn btn-primary">Start free trial</a></div>
    <section class="section">
        <div class="container">
            <div class="section-header">
                <span class="section-label">Questions?</span>
                <h2 class="section-title">Frequently Asked Questions</h2>
            </div>
            <div class="faq-list">
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Is there really a free trial?</h4>
                        <div class="faq-toggle">+</div>
                    </div>
                    <div class="faq-answer">
                        <div class="faq-answer-content">
                            Yes. Your first 2 calendar months are completely free with all core features (limited time launch offer). You'll get a 30-minute onboarding call to help you get up and running. After your trial, pay per property with volume discounts.
                        </div>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Can I import my existing data?</h4>
                        <div class="faq-toggle">+</div>
                    </div>
                    <div class="faq-answer">
                        <div class="faq-answer-content">
                            Yes! CohostIQ supports importing properties and reservations from CSV files. You can also connect to platforms like Hospitable to automatically sync your data.
                        </div>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>What if I need help getting started?</h4>
                        <div class="faq-toggle">+</div>
                    </div>
                    <div class="faq-answer">
                        <div class="faq-answer-content">
                            Our guided onboarding process walks you through every step of setting up your account. All users get a 30-minute onboarding call. Paid plans include ongoing email or priority support.
                        </div>
                    </div>
                </div>
            </div>
            <div style="text-align: center; margin-top: 40px;">
                <a href="faq.php" class="btn btn-outline">View All FAQs</a>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
