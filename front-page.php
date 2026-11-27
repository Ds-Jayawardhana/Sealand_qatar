<?php
/**
 * Template Name: Front Page Template
 *
 * Sealand Marine Services - Homepage v2.1.0
 * Fixes: No Arabic, no WhatsApp buttons, reduced overlays, stats between hero/services,
 * bigger fonts, simpler text, colorful imagery.
 *
 * @package SealandQatar
 * @version 2.1.0
 */

get_header();

$assets_uri = get_template_directory_uri() . '/assets/images/';
?>

<main id="primary" class="site-main homepage-wrapper">

	<!-- =================================================================
	     1. HERO SECTION (Sealand Marine & Port Vessel Visual)
	     ================================================================= -->
	<section class="hero-kedex" style="background-image: url('<?php echo esc_url( $assets_uri . 'hero-sealand-marine.jpg' ); ?>');">
		<div class="hero-overlay"></div>
		
		<div class="hero-container">
			<div class="hero-content" data-animate="fade-up">

				<h1 class="hero-title">
					Confidence For Every<br>Maritime Decision
				</h1>

				<p class="hero-description">
					Trusted marine engineering, hydraulic hose assemblies, ship chandelling, and 24/7 emergency port support across all Qatar commercial ports.
				</p>

				<div class="hero-cta-buttons">
					<a href="#rfq" class="btn-amber-hero">
						Request Consultation
					</a>
					<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="btn-secondary-hero">
						Explore Services &rarr;
					</a>
				</div>

			</div>
		</div>
	</section>

	<!-- =================================================================
	     2. FLOATING STATS BAR (Between Hero & Services)
	     ================================================================= -->
	<section class="stats-bar-section">
		<div class="section-container">
			<div class="hero-stats-box" data-animate="fade-up">
				<div class="stat-card">
					<span class="stat-number">20+</span>
					<span class="stat-label">Years Experience</span>
				</div>
				<div class="stat-card">
					<span class="stat-number">500+</span>
					<span class="stat-label">Projects Completed</span>
				</div>
				<div class="stat-card">
					<span class="stat-number">99%</span>
					<span class="stat-label">Client Satisfaction</span>
				</div>
				<div class="stat-card">
					<span class="stat-number">24/7</span>
					<span class="stat-label">Emergency Support</span>
				</div>
			</div>
		</div>
	</section>

	<!-- =================================================================
	     3. CORE SERVICES (6 Clean Cards)
	     ================================================================= -->
	<section id="services" class="services-section">
		<div class="section-container">
			
			<div class="section-header-row" data-animate="fade-up">
				<div class="header-left">
					<span class="section-pretitle">WHAT WE DO</span>
					<h2 class="section-title">Our Core Services</h2>
				</div>
				<div class="header-right">
					<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="link-view-all">
						VIEW ALL SERVICES &rarr;
					</a>
				</div>
			</div>

			<div class="services-kedex-grid">
				
				<!-- Service 1 -->
				<div class="kedex-card" data-animate="fade-up">
					<div class="card-thumb-wrap">
						<img src="<?php echo esc_url( $assets_uri . 'service-hydraulics.jpg' ); ?>" alt="Hydraulic Hose Assembly" loading="lazy">
					</div>
					<div class="card-content">
						<h3 class="card-title">Hydraulic Trading &amp; Services</h3>
						<p class="card-desc">1/8" to 12" high-pressure hose crimping, valves, fittings, and 24/7 mobile workshop dispatch.</p>
						<a href="<?php echo esc_url( home_url( '/services/hydraulic-trading-services/' ) ); ?>" class="card-learn-more">Learn More &rarr;</a>
					</div>
				</div>

				<!-- Service 2 -->
				<div class="kedex-card" data-animate="fade-up">
					<div class="card-thumb-wrap">
						<img src="<?php echo esc_url( $assets_uri . 'service-chandelling.jpg' ); ?>" alt="Ship Chandelling and Marine Supplies" loading="lazy">
					</div>
					<div class="card-content">
						<h3 class="card-title">Ship Chandelling &amp; Marine Supply</h3>
						<p class="card-desc">Deck, engine &amp; cabin stores, marine mattresses, Caltex/Shell/Mobil lube oils, and cleaning chemicals.</p>
						<a href="<?php echo esc_url( home_url( '/services/ship-chandelling/' ) ); ?>" class="card-learn-more">Learn More &rarr;</a>
					</div>
				</div>

				<!-- Service 3 -->
				<div class="kedex-card" data-animate="fade-up">
					<div class="card-thumb-wrap">
						<img src="<?php echo esc_url( $assets_uri . 'service-engineering.jpg' ); ?>" alt="Boat Engine Repair and Marine Engineering" loading="lazy">
					</div>
					<div class="card-content">
						<h3 class="card-title">Boat Engine Repair &amp; Engineering</h3>
						<p class="card-desc">Boat diesel engine overhauls, HVAC refrigerant gas charging (R32, R22, R410, R404), and precision lathe machining.</p>
						<a href="<?php echo esc_url( home_url( '/services/marine-engineering/' ) ); ?>" class="card-learn-more">Learn More &rarr;</a>
					</div>
				</div>

				<!-- Service 4 -->
				<div class="kedex-card" data-animate="fade-up">
					<div class="card-thumb-wrap">
						<img src="<?php echo esc_url( $assets_uri . 'service-fuel-injection.jpg' ); ?>" alt="Fuel Injection Calibration" loading="lazy">
					</div>
					<div class="card-content">
						<h3 class="card-title">Fuel Injection Calibration</h3>
						<p class="card-desc">Computerized calibration benches and common-rail injector testing with OEM parts.</p>
						<a href="<?php echo esc_url( home_url( '/services/fuel-injection/' ) ); ?>" class="card-learn-more">Learn More &rarr;</a>
					</div>
				</div>

				<!-- Service 5 -->
				<div class="kedex-card" data-animate="fade-up">
					<div class="card-thumb-wrap">
						<img src="<?php echo esc_url( $assets_uri . 'service-generators.jpg' ); ?>" alt="Generator Servicing" loading="lazy">
					</div>
					<div class="card-content">
						<h3 class="card-title">Generator Servicing &amp; Rental</h3>
						<p class="card-desc">Complete diesel generator overhauls, alternator rewinding, and standby rental fleet.</p>
						<a href="<?php echo esc_url( home_url( '/services/generator-servicing/' ) ); ?>" class="card-learn-more">Learn More &rarr;</a>
					</div>
				</div>

				<!-- Service 6 -->
				<div class="kedex-card" data-animate="fade-up">
					<div class="card-thumb-wrap">
						<img src="<?php echo esc_url( $assets_uri . 'service-navigation.jpg' ); ?>" alt="Navigation Electronics" loading="lazy">
					</div>
					<div class="card-content">
						<h3 class="card-title">Navigation &amp; Radar Systems</h3>
						<p class="card-desc">Marine radar, AIS transponders, GPS, and bridge console installations.</p>
						<a href="<?php echo esc_url( home_url( '/services/navigation-systems/' ) ); ?>" class="card-learn-more">Learn More &rarr;</a>
					</div>
				</div>

			</div>
		</div>
	</section>

	<!-- =================================================================
	     4. TRUSTED BY OPERATORS (Split Section)
	     ================================================================= -->
	<section id="about" class="trusted-section">
		<div class="section-container">
			<div class="trusted-grid">
				
				<!-- Left: Salwa Facility -->
				<div class="trusted-media-wrap" data-animate="fade-up">
					<div class="trusted-img-box">
						<img src="<?php echo esc_url( $assets_uri . 'facility-salwa.jpg' ); ?>" alt="Sealand Qatar Workshop" loading="lazy">
						<div class="floating-exp-card">
							<span class="exp-number">20+</span>
							<span class="exp-text">Years of<br>GCC Experience</span>
						</div>
					</div>
				</div>

				<!-- Right: Content -->
				<div class="trusted-content-wrap" data-animate="fade-up">
					<span class="section-pretitle">WHY CHOOSE US</span>
					<h2 class="section-title">Trusted by Operators.<br>Driven by Excellence.</h2>
					<p class="section-lead">
						Headquartered in Salwa Industrial Area, Doha, we deliver complete marine and industrial solutions engineered to international classification standards.
					</p>

					<div class="pillars-grid">
						<div class="pillar-item">
							<div class="pillar-icon">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.6 15H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.6V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
							</div>
							<div class="pillar-text">
								<h4>In-House Workshop</h4>
								<p>12" crimping presses, lathes, and calibration stands.</p>
							</div>
						</div>

						<div class="pillar-item">
							<div class="pillar-icon">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
							</div>
							<div class="pillar-text">
								<h4>Rapid Port Dispatch</h4>
								<p>Mobile units across Hamad, Ras Laffan, and Mesaieed.</p>
							</div>
						</div>

						<div class="pillar-item">
							<div class="pillar-icon">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
							</div>
							<div class="pillar-text">
								<h4>100% OEM Parts</h4>
								<p>Traceable genuine spares with mill test certificates.</p>
							</div>
						</div>

						<div class="pillar-item">
							<div class="pillar-icon">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
							</div>
							<div class="pillar-text">
								<h4>Authorized OEM Partners</h4>
								<p>Eaton, Cast S.p.A., Bosch, Cummins and more.</p>
							</div>
						</div>
					</div>

				</div>

			</div>
		</div>
	</section>

	<!-- =================================================================
	     5. INDUSTRIES WE SERVE
	     ================================================================= -->
	<section class="industries-section">
		<div class="section-container">
			
			<div class="section-header-centered" data-animate="fade-up">
				<span class="section-pretitle">INDUSTRIES WE SERVE</span>
				<h2 class="section-title">Engineering Across Every Maritime Sector</h2>
			</div>

			<div class="industries-grid" data-animate="fade-up">
				<div class="industry-card" style="background-image: linear-gradient(0deg, rgba(10,42,94,0.7) 0%, rgba(10,42,94,0.2) 100%), url('<?php echo esc_url( $assets_uri . 'service-chandelling.jpg' ); ?>');">
					<div class="industry-card-body">
						<h3 class="industry-title">Offshore Oil &amp; Gas</h3>
					</div>
				</div>

				<div class="industry-card" style="background-image: linear-gradient(0deg, rgba(10,42,94,0.7) 0%, rgba(10,42,94,0.2) 100%), url('<?php echo esc_url( $assets_uri . 'hero-marine-port.jpg' ); ?>');">
					<div class="industry-card-body">
						<h3 class="industry-title">Commercial Shipping</h3>
					</div>
				</div>

				<div class="industry-card" style="background-image: linear-gradient(0deg, rgba(10,42,94,0.7) 0%, rgba(10,42,94,0.2) 100%), url('<?php echo esc_url( $assets_uri . 'service-engineering.jpg' ); ?>');">
					<div class="industry-card-body">
						<h3 class="industry-title">Marine Infrastructure</h3>
					</div>
				</div>

				<div class="industry-card" style="background-image: linear-gradient(0deg, rgba(10,42,94,0.7) 0%, rgba(10,42,94,0.2) 100%), url('<?php echo esc_url( $assets_uri . 'service-navigation.jpg' ); ?>');">
					<div class="industry-card-body">
						<h3 class="industry-title">Port Operations</h3>
					</div>
				</div>

				<div class="industry-card industry-card-wide" style="background-image: linear-gradient(0deg, rgba(10,42,94,0.7) 0%, rgba(10,42,94,0.2) 100%), url('<?php echo esc_url( $assets_uri . 'service-generators.jpg' ); ?>');">
					<div class="industry-card-body">
						<h3 class="industry-title">Industrial &amp; Power Generation</h3>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- =================================================================
	     6. CALLOUT BANNER (Ocean Teal Palette Matched)
	     ================================================================= -->
	<section class="callout-teal-banner">
		<div class="section-container">
			<div class="callout-flex" data-animate="fade-up">
				<div class="callout-text-wrap">
					<h3 class="callout-heading">Supporting Safer, Smarter Maritime Operations</h3>
					<p class="callout-sub">Dependable engineering expertise that keeps your fleet moving safely and efficiently.</p>
				</div>
				<div class="callout-btn-wrap">
					<a href="tel:+97466073429" class="btn-amber-callout">
						Call 24/7 Dispatch &rarr;
					</a>
				</div>
			</div>
		</div>
	</section>

	<!-- =================================================================
	     7. GET IN TOUCH & RFQ
	     ================================================================= -->
	<section id="rfq" class="rfq-section">
		<div class="section-container">
			
			<div class="section-header-centered" data-animate="fade-up">
				<span class="section-pretitle">GET IN TOUCH</span>
				<h2 class="section-title">Request a Quote</h2>
				<p class="section-lead-center">Send your requirements directly. We respond within 60 minutes.</p>
			</div>

			<div class="rfq-split-grid" data-animate="fade-up">
				
				<!-- Left: RFQ Form -->
				<div class="rfq-form-card">
					<form id="sealand-rfq-form" class="rfq-form" action="#" method="post">
						<!-- Anti-Spam Honeypot Field -->
						<div style="display:none !important;" aria-hidden="true">
							<input type="text" name="sealand_honey_check" tabindex="-1" autocomplete="off">
						</div>
						
						<div class="form-row-2">
							<div class="form-group">
								<label for="rfq-name">Full Name</label>
								<input type="text" id="rfq-name" name="rfq_name" required placeholder="Your full name">
							</div>
							<div class="form-group">
								<label for="rfq-company">Company / Vessel</label>
								<input type="text" id="rfq-company" name="rfq_company" required placeholder="Company or vessel name">
							</div>
						</div>

						<div class="form-row-2">
							<div class="form-group">
								<label for="rfq-email">Email</label>
								<input type="email" id="rfq-email" name="rfq_email" required placeholder="name@company.com">
							</div>
							<div class="form-group">
								<label for="rfq-phone">Phone Number</label>
								<input type="tel" id="rfq-phone" name="rfq_phone" required placeholder="+974 ...">
							</div>
						</div>

						<div class="form-group">
							<label for="rfq-service">Service or Product Division</label>
							<select id="rfq-service" name="rfq_service" required>
								<option value="" disabled selected>Select a division...</option>
								<option value="Hydraulic Trading & Services">Hydraulic Trading &amp; Services (1/8" to 12")</option>
								<option value="Boat Engine Repair & Engineering">Boat &amp; Marine Engine Repair</option>
								<option value="Ship Chandelling & Stores">Ship Chandelling (Cabin Stores, Mattresses &amp; Linen)</option>
								<option value="Marine Lubricants & Oils">Marine Lubricants (Shell, Mobil, Castrol, Caltex)</option>
								<option value="Refrigerant Gas & HVAC Oils">Refrigerant Gases (R32, R22, R410, R404) &amp; Oils</option>
								<option value="Marine Cleaning Chemicals">Cleaning Chemicals (Descalers, Degreasers, Tank Cleaners)</option>
								<option value="Fuel Injection Calibration">Diesel Fuel Injection Calibration</option>
								<option value="Generator Servicing & Rental">Generator Servicing &amp; Standby Rental</option>
								<option value="Navigation & Radar Systems">Navigation &amp; Radar Systems</option>
							</select>
						</div>

						<div class="form-group">
							<label for="rfq-message">Message</label>
							<textarea id="rfq-message" name="rfq_message" rows="4" required placeholder="Describe your requirements..."></textarea>
						</div>

						<button type="submit" class="btn-amber-submit">
							Send Message &rarr;
						</button>

						<div id="rfq-status-message" class="rfq-status" style="display:none;"></div>
					</form>
				</div>

				<!-- Right: Contact Card -->
				<div class="rfq-contact-card">
					<h3 class="contact-card-title">Contact Information</h3>
					<p class="contact-card-desc">Reach our team directly by phone or email.</p>

					<div class="contact-info-list">
						<div class="contact-info-item">
							<div class="info-icon">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
							</div>
							<div class="info-details">
								<span class="info-label">24/7 Hotline</span>
								<a href="tel:+97466073429" class="info-value">+974 6607 3429</a>
							</div>
						</div>

						<div class="contact-info-item">
							<div class="info-icon">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
							</div>
							<div class="info-details">
								<span class="info-label">Email</span>
								<a href="mailto:sales@sealandqatar.com" class="info-value">sales@sealandqatar.com</a>
							</div>
						</div>

						<div class="contact-info-item">
							<div class="info-icon">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/><circle cx="12" cy="9" r="2.5"/></svg>
							</div>
							<div class="info-details">
								<span class="info-label">Address</span>
								<span class="info-value">Street 25, Gate-02, Salwa Industrial Area, Doha, Qatar</span>
							</div>
						</div>
					</div>

					<div class="card-hours-box">
						<strong>Hours</strong>
						<p>Workshop: Sat &ndash; Thu, 7 AM &ndash; 7 PM<br>Emergency: 24/7/365</p>
					</div>
				</div>

			</div>
		</div>
	</section>

</main>

<?php
get_footer();
