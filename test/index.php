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
<h2>One stay, two calculations</h2>
<p>The guest paid $1,000 in rent and $350 in fees. Your agreement pays you 20% of rent.</p>
<dl><dt>Airbnb payout <small>20% of $1,350</small></dt><dd>$270</dd>
<dt>Agreed commission <small>20% of $1,000</small></dt><dd>−$200</dd>
<dt>Owner credit</dt><dd>$70</dd></dl>
<a href="accounting.php">See how the credit reaches the statement →</a></article></div></section>
<section class="container workday"><p class="kicker">Inside a turnover</p><h2>Who pays for the $85 repair?</h2>
<p>A cleaner spots a leaking faucet. The plumber fixes it before check-in. Here’s how you get reimbursed when the owner covers repairs.</p>
<ol><li><a href="features.php#operations">Report the leak</a><p>The cleaner attaches a photo to the job. Your team assigns the repair and tracks it until it’s done.</p></li>
<li><a href="accounting.php">Record the charge</a><p>Enter the $85 against the property or import the plumber’s bill from QuickBooks. Review it before billing.</p></li>
<li><a href="owners.php">Show the owner</a><p>The repair appears on the statement. With the owner portal add-on, the owner can check the maintenance history too.</p></li></ol></section>
<section class="new-section container founder-section" id="about"><div class="founder-image"><img src="images/scott.jpg" alt="Scott, founder of CohostIQ" loading="lazy"><span>SCOTT · FOUNDER &amp; COHOST</span></div><div><p class="eyebrow">BRANSON LAKES LODGING</p><h2>It started with<br>78 vacation rentals.</h2><p>Scott and his wife Christene cohost vacation rentals through Branson Lakes Lodging. Every month brought the same work: rebuilding spreadsheets, calculating commissions, and reconciling payouts.</p><p>Scott built CohostIQ to connect operations to owner billing. Today, Branson Lakes Lodging runs on it.</p><a class="text-link" href="https://cohostiq.app/signup/request_demo.php">Meet us in a demo →</a></div></section>
<section class="new-pricing" id="pricing"><div class="container pricing-layout"><div><p class="eyebrow">CORE PRICING</p><h2>What will your properties cost?</h2><p>Start with 2 calendar months free.<br>Then pay monthly, with graduated volume pricing.</p><a class="btn btn-primary" href="https://cohostiq.app/signup/signup.php">Start your free trial ↗</a><p class="pricing-fine">Cleaning operations and the owner portal cost extra. <a href="signup.php#pricing">See pricing details.</a></p></div><div class="new-price-card"><div class="price-title"><span>RENTAL PROPERTIES</span><span>Monthly</span></div><div class="price-row"><span>First 25 properties</span><b>$10.00 <small>/ each</small></b></div><div class="price-row"><span>Next 25 properties</span><b>$9.00 <small>/ each</small></b></div><div class="price-row"><span>Next 50 properties</span><b>$8.00 <small>/ each</small></b></div><div class="price-row"><span>Each property over 100</span><b>$7.25 <small>/ each</small></b></div><div class="estimate"><label for="property-count">Your property count</label><input id="property-count" type="number" min="1" max="9999" value="25"><p><output id="monthly-cost" for="property-count">$250</output><span> / month after your trial</span></p></div><p class="pricing-fine">Each rate applies only to properties within that tier. <br></p></div></div></section>
<section class="new-section container new-faq"><div><p class="eyebrow">A FEW GOOD QUESTIONS</p><h2>Before you start.</h2><a href="faq.php" class="text-link">All questions →</a></div><div class="faq-list"><details><summary>Do I need to replace my PMS?</summary><p>No. CohostIQ works alongside your existing PMS. Connect Hospitable for automatic property and reservation sync, or use CSV and iCal imports.</p></details><details><summary>What’s included in the core?</summary><p>Accounting and owner billing, PMS sync, maintenance and item tracking, and reporting. Add modules for cleaning operations, owner access, guest tools, and other needs. <a href="features.php">Explore the full feature list.</a></p></details><details><summary>How does the free trial work?</summary><p>New customers get their first 2 calendar months free, as a limited-time offer. After that, monthly pricing uses graduated property tiers. No contracts, cancel anytime.</p></details></div></section>
<section class="closing"><div class="container"><p class="eyebrow">COHOSTIQ</p><h2>Walk through a month-end close.</h2><div><a href="https://cohostiq.app/signup/signup.php" class="btn btn-primary">Try CohostIQ free ↗</a><a href="https://cohostiq.app/signup/request_demo.php" class="text-link">Book a demo →</a></div></div></section>
<script src="js/redesign.js"></script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
