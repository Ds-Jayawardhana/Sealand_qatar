<?php
/**
 * The template for displaying the footer
 *
 * Professional Deep Navy Footer inspired by Kedex Maritime & GWC Qatar
 *
 * @package SealandQatar
 * @version 2.0.0
 */

?>

	<footer id="colophon" class="site-footer">
		<div class="footer-main-container">
			<div class="footer-grid">
				
				<!-- Column 1: Brand Info -->
				<div class="footer-col footer-col-brand">
					<div class="footer-logo-wrap">
						<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.png' ); ?>" alt="Sealand Marine Services Qatar" class="footer-logo">
					</div>
					<p class="footer-arabic-title" dir="rtl">سيرفيسز ماراين لاند سي</p>
					<p class="footer-desc">
						Premier Qatar-based provider of marine engineering, 1/8" to 12" hydraulic hose assemblies, certified ship chandelling, and 24/7 emergency port turnaround services.
					</p>
					<div class="footer-badges">
						<span class="footer-tag">Salwa Industrial Area</span>
						<span class="footer-tag">24/7 Mobile Fleet</span>
					</div>
				</div>

				<!-- Column 2: Quick Links -->
				<div class="footer-col">
					<h4 class="footer-heading">Quick Links</h4>
					<ul class="footer-menu">
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
						<li><a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">About Us</a></li>
						<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Core Services</a></li>
						<li><a href="<?php echo esc_url( home_url( '/products/' ) ); ?>">Products &amp; Spares</a></li>
						<li><a href="<?php echo esc_url( home_url( '/brands/' ) ); ?>">Authorized Brands</a></li>
						<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact &amp; RFQ</a></li>
					</ul>
				</div>

				<!-- Column 3: Core Divisions -->
				<div class="footer-col">
					<h4 class="footer-heading">Technical Services</h4>
					<ul class="footer-menu">
						<li><a href="<?php echo esc_url( home_url( '/services/hydraulic-trading-services/' ) ); ?>">Hydraulic Crimping (1/8" – 12")</a></li>
						<li><a href="<?php echo esc_url( home_url( '/services/ship-chandelling/' ) ); ?>">Ship Chandelling &amp; Deck Stores</a></li>
						<li><a href="<?php echo esc_url( home_url( '/services/marine-engineering/' ) ); ?>">Marine Engineering &amp; Machining</a></li>
						<li><a href="<?php echo esc_url( home_url( '/services/fuel-injection/' ) ); ?>">Diesel Fuel Injection Calibration</a></li>
						<li><a href="<?php echo esc_url( home_url( '/services/generator-servicing/' ) ); ?>">Generator Servicing &amp; Overhauls</a></li>
						<li><a href="<?php echo esc_url( home_url( '/services/navigation-systems/' ) ); ?>">Radar, AIS &amp; Bridge Electronics</a></li>
					</ul>
				</div>

				<!-- Column 4: 24/7 Doha Operations -->
				<div class="footer-col footer-col-contact">
					<h4 class="footer-heading">Doha Headquarters</h4>
					<ul class="footer-contact-list">
						<li>
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/><circle cx="12" cy="9" r="2.5"/></svg>
							<span>Street No. 25, Gate-02, Al Wakalat Street, Salwa Industrial Area, Doha &mdash; Qatar</span>
						</li>
						<li>
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
							<div>
								<strong>24/7 Hotline:</strong>
								<a href="tel:+97466073429">+974 6607 3429</a>
							</div>
						</li>
						<li>
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
							<div>
								<strong>Inquiries:</strong>
								<a href="mailto:sales@sealandqatar.com">sales@sealandqatar.com</a>
							</div>
						</li>
					</ul>
					<div class="footer-cta-box">
						<a href="<?php echo esc_url( home_url( '/#rfq' ) ); ?>" class="btn-amber-footer">
							Request Immediate RFQ &rarr;
						</a>
					</div>
				</div>

			</div>

			<!-- Bottom Copyright Bar -->
			<div class="footer-bottom-bar">
				<div class="footer-bottom-flex">
					<p class="copyright-text">
						&copy; <?php echo date( 'Y' ); ?> Sealand Marine Services (سيرفيسز ماراين لاند سي). All Rights Reserved.
					</p>
					<div class="footer-legal-links">
						<span>Hamad Port &bull; Ras Laffan &bull; Mesaieed &bull; Doha Commercial Port</span>
					</div>
				</div>
			</div>

		</div>
	</footer><!-- #colophon -->

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
