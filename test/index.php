<?php
$pageTitle = 'CohostIQ | Short-term rental management for cohosts';
$pageDescription = 'Owner billing, cohost payouts, maintenance and cleaning operations for vacation rental managers.';
$currentPage = 'home';
$pageCanonical = '/';
require_once __DIR__ . '/includes/header.php';
?>
<section class="ink"><div class="container spread">
<div><p class="kicker">Short-term rental management for cohosts</p>
<h1>What do you <em>actually</em> owe the owner?</h1>
<p>CohostIQ matches payouts to your management agreement and puts cleaning costs, repairs and credits on the right owner’s statement.</p>
<a class="btn btn-primary" href="https://cohostiq.app/signup/signup.php">Start free trial</a>
<a class="tour" href="https://cohostiq.app/signup/demo.php">Try the guided demo →</a>
<p class="fine">First 2 calendar months free. No card required. US properties and bank accounts only.</p></div>
<article class="ledger"><p class="kicker">Sample reservation &nbsp; / &nbsp; Lakehouse 04</p>
<h2>One stay. $100 back to the owner.</h2>
<p>The guest paid $1,000 in rent, $350 in other fees and $230 for cleaning. Your agreement covers 20% of rent plus $200 for cleaning.</p>
<dl>
<dt>Airbnb sends you <small>Cohost payout · 20% of $1,350</small></dt><dd>$270</dd>
<dt>Your agreed commission <small>20% of $1,000 rent</small></dt><dd>$200</dd>
<dt><strong>Owner credit on commission</strong></dt><dd>$70</dd>
<dt>Cleaning payout <small>Airbnb sends you the full guest cleaning fee</small></dt><dd>$230</dd>
<dt>Your agreed cleaning fee</dt><dd>$200</dd>
<dt><strong>Owner credit on cleaning</strong></dt><dd>$30</dd>
<dt>Total owner credit</dt><dd>$100</dd>
</dl>
<p>Airbnb sent you $500. Your agreement covers $400. CohostIQ automatically credits the $100 difference to the owner’s statement.</p>
<a href="accounting.php">See how owner billing works →</a></article></div></section>
<section class="container workday">
<p class="kicker">Turnover automation</p>
<h2>Close the repair ticket. CohostIQ creates the $85 owner charge.</h2>
<p>Here’s what CohostIQ does when a cleaner finds a leaking faucet between stays.</p>
<ol>
<li><a href="features.php#operations">The booking schedules the clean</a>
<p>Once you set up the property’s cleaning template and turn on scheduling, CohostIQ creates the job from the reservation. With automatic updates on, the job follows changes to checkout.</p></li>
<li><a href="features.php#operations">The cleaner’s report opens a ticket</a>
<p>The cleaner reports the leak in the app with a photo. CohostIQ opens a maintenance ticket for that property. Your team assigns the repair.</p></li>
<li><a href="accounting.php">The ticket creates the charge</a>
<p>The technician logs $65 in labor and $20 in parts. When you close a billable ticket assigned to a billable worker, CohostIQ adds the $85 owner charge and links it to the repair.</p></li>
</ol>
<a href="owners.php">See what the owner can review →</a>
</section>
<section class="container workday" id="about">
<p class="kicker">Branson Lakes Lodging</p>
<h2>Why we built CohostIQ</h2>
<p>Scott and Christene cohost 78 vacation rentals. Every month, they had to piece together repair costs, commissions and Airbnb payouts in a spreadsheet. Scott built CohostIQ so the work their team records during the month feeds straight into owner billing.</p>
</section>
<section class="new-pricing" id="pricing"><div class="container pricing-layout"><div><p class="eyebrow">CORE PRICING</p><h2>What will your properties cost?</h2><p>Start with 2 calendar months free.<br>Then pay monthly, with graduated volume pricing.</p><a class="btn btn-primary" href="https://cohostiq.app/signup/signup.php">Start your free trial ↗</a><p class="pricing-fine">Cleaning operations and the owner portal cost extra. <a href="signup.php#pricing">See pricing details.</a></p></div><div class="new-price-card"><div class="price-title"><span>RENTAL PROPERTIES</span><span>Monthly</span></div><div class="price-row"><span>First 25 properties</span><b>$10.00 <small>/ each</small></b></div><div class="price-row"><span>Next 25 properties</span><b>$9.00 <small>/ each</small></b></div><div class="price-row"><span>Next 50 properties</span><b>$8.00 <small>/ each</small></b></div><div class="price-row"><span>Each property over 100</span><b>$7.25 <small>/ each</small></b></div><div class="estimate"><label for="property-count">Your property count</label><input id="property-count" type="number" min="1" max="9999" value="25"><p><output id="monthly-cost" for="property-count">$250</output><span> / month after your trial</span></p></div><p class="pricing-fine">Each rate applies only to properties within that tier. <br></p></div></div></section>
<section class="new-section container new-faq"><div><p class="eyebrow">A FEW GOOD QUESTIONS</p><h2>Before you start.</h2><a href="faq.php" class="text-link">All questions →</a></div><div class="faq-list"><details><summary>Do I need to replace my PMS?</summary><p>No. CohostIQ works alongside your existing PMS. Connect Hospitable for automatic property and reservation sync, or use CSV and iCal imports.</p></details><details><summary>What’s included in the core?</summary><p>Accounting and owner billing, PMS sync, maintenance and item tracking, and reporting. Add modules for cleaning operations, owner access, guest tools, and other needs. <a href="features.php">Explore the full feature list.</a></p></details><details><summary>How does the free trial work?</summary><p>New customers get their first 2 calendar months free, as a limited-time offer. After that, monthly pricing uses graduated property tiers. No contracts, cancel anytime.</p></details></div></section>
<section class="closing"><div class="container"><p class="eyebrow">COHOSTIQ</p><h2>Walk through a month-end close.</h2><div><a href="https://cohostiq.app/signup/signup.php" class="btn btn-primary">Try CohostIQ free ↗</a><a href="https://cohostiq.app/signup/request_demo.php" class="text-link">Book a demo →</a></div></div></section>
<script src="js/redesign.js"></script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
