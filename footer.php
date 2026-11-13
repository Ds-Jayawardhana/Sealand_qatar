<?php
/**
 * The template for displaying the footer
 *
 * @package SealandQatar
 * @version 2.1.0
 */

?>

	<footer id="colophon" class="site-footer">
		<div class="footer-main-container">
			<div class="footer-grid">
				
				<!-- Column 1: Brand -->
				<div class="footer-col footer-col-brand">
					<div class="footer-logo-wrap">
						<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.png' ); ?>" alt="Sealand Marine Services" class="footer-logo">
					</div>
					<p class="footer-desc">
						Premier Qatar-based provider of marine engineering, hydraulic hose assemblies, ship chandelling, and 24/7 emergency port services.
					</p>
				</div>

				<!-- Column 2: Quick Links -->
				<div class="footer-col">
					<h4 class="footer-heading">Quick Links</h4>
					<ul class="footer-menu">
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
						<li><a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">About Us</a></li>
						<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Services</a></li>
						<li><a href="<?php echo esc_url( home_url( '/products/' ) ); ?>">Products</a></li>
						<li><a href="<?php echo esc_url( home_url( '/brands/' ) ); ?>">Brands</a></li>
						<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a></li>
					</ul>
				</div>

				<!-- Column 3: Services -->
				<div class="footer-col">
					<h4 class="footer-heading">Services</h4>
					<ul class="footer-menu">
						<li><a href="<?php echo esc_url( home_url( '/services/hydraulic-trading-services/' ) ); ?>">Hydraulic Services</a></li>
						<li><a href="<?php echo esc_url( home_url( '/services/ship-chandelling/' ) ); ?>">Ship Chandelling</a></li>
						<li><a href="<?php echo esc_url( home_url( '/services/marine-engineering/' ) ); ?>">Marine Engineering</a></li>
						<li><a href="<?php echo esc_url( home_url( '/services/fuel-injection/' ) ); ?>">Fuel Injection</a></li>
						<li><a href="<?php echo esc_url( home_url( '/services/generator-servicing/' ) ); ?>">Generator Servicing</a></li>
						<li><a href="<?php echo esc_url( home_url( '/services/navigation-systems/' ) ); ?>">Navigation Systems</a></li>
					</ul>
				</div>

				<!-- Column 4: Contact -->
				<div class="footer-col footer-col-contact">
					<h4 class="footer-heading">Contact</h4>
					<ul class="footer-contact-list">
						<li>
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/><circle cx="12" cy="9" r="2.5"/></svg>
							<span>Salwa Industrial Area, Doha, Qatar</span>
						</li>
						<li>
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
							<a href="tel:+97466073429">+974 6607 3429</a>
						</li>
						<li>
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
							<a href="mailto:sales@sealandqatar.com">sales@sealandqatar.com</a>
						</li>
					</ul>
				</div>

			</div>

			<div class="footer-bottom-bar">
				<div class="footer-bottom-flex">
					<p class="copyright-text">
						&copy; <?php echo date( 'Y' ); ?> Sealand Marine Services. All Rights Reserved.
					</p>
					<span>Hamad Port &bull; Ras Laffan &bull; Mesaieed &bull; Doha</span>
				</div>
			</div>

		</div>
	</footer>

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
