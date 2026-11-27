<?php
/**
 * Template Name: Contact & RFQ Template
 *
 * Dedicated Contact & Fast Quotation Page for Sealand Qatar.
 * Version 2.1.0 - Clean modern layout, Almarai + Lato typography.
 *
 * @package SealandQatar
 * @version 2.1.0
 */

get_header();

$assets_uri = get_template_directory_uri() . '/assets/images/';
?>

<main id="primary" class="site-main">

	<!-- Hero Banner -->
	<section class="page-hero" style="background-image: url('<?php echo esc_url( $assets_uri . 'hero-marine-port.jpg' ); ?>');">
		<div class="page-hero-overlay"></div>
		<div class="section-container page-hero-content">
			<span class="section-pretitle">GET IN TOUCH</span>
			<h1 class="page-hero-title">Contact &amp; Fast RFQ</h1>
			<p class="page-hero-desc">Reach our technical duty engineers 24/7 or visit our engineering workshop in Salwa Industrial Area, Doha, Qatar.</p>
		</div>
	</section>

	<!-- Main Contact & RFQ Grid -->
	<section class="rfq-section" style="padding: 90px 0;">
		<div class="section-container">
			
			<div class="section-header-centered" data-animate="fade-up">
				<span class="section-pretitle">RAPID INQUIRY</span>
				<h2 class="section-title">Request Quotation or Technical Support</h2>
				<p class="section-lead-center">Direct technical inquiry to our Doha dispatch team. We respond to all RFQs within 60 minutes.</p>
			</div>

			<div class="rfq-split-grid" data-animate="fade-up">
				
				<!-- Left: RFQ Form Card -->
				<div class="rfq-form-card">
					<form id="sealand-rfq-form" class="rfq-form" action="#" method="post">
						<!-- Anti-Spam Honeypot Field -->
						<div style="display:none !important;" aria-hidden="true">
							<input type="text" name="sealand_honey_check" tabindex="-1" autocomplete="off">
						</div>
						
						<div class="form-row-2">
							<div class="form-group">
								<label for="rfq-name">Full Name *</label>
								<input type="text" id="rfq-name" name="rfq_name" required placeholder="Captain / Chief Engineer / Purchaser">
							</div>
							<div class="form-group">
								<label for="rfq-company">Company / Vessel IMO *</label>
								<input type="text" id="rfq-company" name="rfq_company" required placeholder="Vessel or Company Name">
							</div>
						</div>

						<div class="form-row-2">
							<div class="form-group">
								<label for="rfq-email">Email Address *</label>
								<input type="email" id="rfq-email" name="rfq_email" required placeholder="name@company.com">
							</div>
							<div class="form-group">
								<label for="rfq-phone">Phone Number *</label>
								<input type="tel" id="rfq-phone" name="rfq_phone" required placeholder="+974 ...">
							</div>
						</div>

						<div class="form-group">
							<label for="rfq-service">Required Service or Product Division *</label>
							<select id="rfq-service" name="rfq_service" required>
								<option value="" disabled selected>Select Division...</option>
								<option value="Hydraulic Trading & Services">Hydraulic Trading &amp; Services (1/8" to 12" Crimping)</option>
								<option value="Boat Engine Repair & Engineering">Boat &amp; Marine Engine Repair</option>
								<option value="Ship Chandelling & Deck Stores">Ship Chandelling (Cabin Stores, Mattresses &amp; Linen)</option>
								<option value="Marine Lubricants & Oils">Marine Lubricants &amp; Lube Oils (Caltex, Shell, Castrol, Mobil)</option>
								<option value="Refrigerant Gas & Oils">Refrigerant Gases (R32, R22, R410, R404, R417) &amp; Oils</option>
								<option value="Cleaning Chemicals">Marine Cleaning Chemicals (Descalers, Degreasers, Tank Cleaners)</option>
								<option value="Marine Engineering & Fabrication">Marine Engineering &amp; Machining</option>
								<option value="Diesel Fuel Injection Calibration">Diesel Fuel Injection Calibration</option>
								<option value="Generator Servicing & Standby Rental">Generator Servicing &amp; Standby Rental</option>
								<option value="Navigation & Radar Systems">Navigation &amp; Radar Systems</option>
								<option value="Spare Parts & Product Supply">Spare Parts &amp; Product Supply</option>
							</select>
						</div>

						<div class="form-group">
							<label for="rfq-message">Scope of Work / Part Numbers / Delivery Port *</label>
							<textarea id="rfq-message" name="rfq_message" rows="4" required placeholder="Specify hose dimensions, pressure rating, IMPA code, part numbers, or vessel berthing port (Hamad / Ras Laffan / Mesaieed / Doha)..."></textarea>
						</div>

						<button type="submit" class="btn-amber-submit">
							Submit Quotation Request &rarr;
						</button>

						<div id="rfq-status-message" class="rfq-status" style="display:none;"></div>
					</form>
				</div>

				<!-- Right: Contact Information Card -->
				<div class="rfq-contact-card">
					<h3 class="contact-card-title">Doha Operational Headquarters</h3>
					<p class="contact-card-desc">Reach our technical dispatchers directly by phone or email, or visit our engineering workshop in Salwa Industrial Area.</p>

					<div class="contact-info-list">
						
						<div class="contact-info-item">
							<div class="info-icon">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
							</div>
							<div class="info-details">
								<span class="info-label">24/7 Duty Hotline</span>
								<a href="tel:+97466073429" class="info-value">+974 6607 3429</a>
							</div>
						</div>

						<div class="contact-info-item">
							<div class="info-icon">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
							</div>
							<div class="info-details">
								<span class="info-label">General &amp; Technical Inquiries</span>
								<a href="mailto:sales@sealandqatar.com" class="info-value">sales@sealandqatar.com</a>
							</div>
						</div>

						<div class="contact-info-item">
							<div class="info-icon">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/><circle cx="12" cy="9" r="2.5"/></svg>
							</div>
							<div class="info-details">
								<span class="info-label">Workshop Location</span>
								<span class="info-value">Street No. 25, Gate-02, Al Wakalat Street, Salwa Industrial Area, Doha, Qatar</span>
							</div>
						</div>

					</div>

					<div class="card-hours-box">
						<strong>Operational Coverage:</strong>
						<p>Workshop &amp; Counter: Sat &ndash; Thu 7:00 AM &ndash; 7:00 PM<br>Emergency Mobile Port Fleet: 24/7/365 Standby</p>
					</div>

					<div style="margin-top: 24px;">
						<span class="info-label" style="display: block; margin-bottom: 8px;">Qatar Commercial Ports Served:</span>
						<div class="ports-coverage-grid">
							<span class="port-pill">Hamad Port</span>
							<span class="port-pill">Ras Laffan Port</span>
							<span class="port-pill">Mesaieed Port</span>
							<span class="port-pill">Old Doha Port</span>
							<span class="port-pill">Al Ruwais Port</span>
							<span class="port-pill">Offshore Anchorages</span>
						</div>
					</div>

				</div>

			</div>
		</div>
	</section>

</main>

<?php
get_footer();
