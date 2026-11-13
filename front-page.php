<?php
/**
 * Template Name: Front Page Template
 *
 * Calm, Minimalist, Engineering-Grade Homepage for Sealand Qatar.
 *
 * @package SealandQatar
 * @version 1.3.0
 */

get_header();

$assets_uri = get_template_directory_uri() . '/assets/images/';
?>

<main id="primary" class="site-main homepage-wrapper">

	<!-- =================================================================
	     HERO SECTION (Real Commercial Port Background with Matte Scrim)
	     ================================================================= -->
	<section class="hero-calm text-center" data-animate="fade-in">
		<div class="hero-inner">
			
			<span class="hero-tagline-calm" data-animate="fade-up">
				Doha, Qatar &bull; Salwa Industrial Area
			</span>

			<h1 class="hero-title-calm" data-animate="fade-up">
				One Source. Every Solution Your Vessels Need.
			</h1>

			<p class="hero-arabic-calm" data-animate="fade-up">
				سيرفيسز ماراين لاند سي &mdash; الشريك المتكامل للخدمات البحرية والهيدروليكية
			</p>

			<p class="hero-sub-calm" data-animate="fade-up">
				Marine engineering, 1/8" to 12" hydraulic crimping, ship chandelling, diesel fuel injection, and generator solutions across all Qatar commercial ports.
			</p>

			<div class="hero-actions-calm" data-animate="fade-up">
				<a href="#rfq" class="btn-hero-solid">
					Request Quotation &rarr;
				</a>
				<a href="https://wa.me/97466073429" target="_blank" rel="noopener noreferrer" class="btn-hero-ghost">
					WhatsApp Duty Engineer
				</a>
			</div>

			<!-- 4-Metric Ribbon -->
			<div class="hero-ribbon" data-animate="fade-up">
				<div class="ribbon-item">
					<span class="ribbon-val">24/7</span>
					<span class="ribbon-label">Emergency Mobile Dispatch</span>
				</div>
				<div class="ribbon-item">
					<span class="ribbon-val">1/8&Prime; &ndash; 12&Prime;</span>
					<span class="ribbon-label">Hose Crimping Range</span>
				</div>
				<div class="ribbon-item">
					<span class="ribbon-val">Same Day</span>
					<span class="ribbon-label">Port &amp; Vessel Turnaround</span>
				</div>
				<div class="ribbon-item">
					<span class="ribbon-val">100% OEM</span>
					<span class="ribbon-label">Traceable Genuine Parts</span>
				</div>
			</div>

		</div>
	</section>

	<!-- =================================================================
	     24/7 CALLOUT STRIP (Calm, Professional)
	     ================================================================= -->
	<section class="callout-strip">
		<div class="section-container text-center">
			<div class="callout-inner">
				<span class="callout-badge">24/7 Port Support</span>
				<span>Immediate vessel berthing assistance or emergency hydraulic repairs in Doha, Hamad, Ras Laffan &amp; Mesaieed:</span>
				<a href="tel:+97466073429" class="callout-phone">+974 6607 3429</a>
			</div>
		</div>
	</section>

	<!-- =================================================================
	     OPERATIONAL CAPABILITIES (Cards with Real Photos & Short Text)
	     ================================================================= -->
	<section id="services" class="services-calm-section">
		<div class="section-container">
			
			<div class="section-calm-header text-center" data-animate="fade-up">
				<span class="section-label-calm">Capabilities</span>
				<h2 class="section-title-calm">Core Marine &amp; Industrial Divisions</h2>
				<p class="section-desc-calm">In-stock materials and certified technical workshops based in Doha.</p>
			</div>

			<div class="services-calm-grid">
				
				<!-- Division 1: Hydraulics -->
				<div class="service-card-calm" data-animate="fade-up">
					<div class="card-image-wrap">
						<img src="<?php echo esc_url( $assets_uri . 'service-hydraulics.jpg' ); ?>" alt="Hydraulic Hose Crimping Workshop Doha" loading="lazy">
					</div>
					<div class="card-body-calm">
						<h3 class="card-title-calm">Hydraulic Services &amp; Hoses</h3>
						<ul class="card-bullets-calm">
							<li>1/8" to 12" high-pressure hose crimping</li>
							<li>Valves, flanges, adaptors &amp; stainless tubes</li>
							<li>24/7 Mobile emergency van for port dispatch</li>
						</ul>
						<div class="card-footer-calm">
							<a href="<?php echo esc_url( home_url( '/services/hydraulic-trading-services/' ) ); ?>">
								View Technical Scope &rarr;
							</a>
						</div>
					</div>
				</div>

				<!-- Division 2: Ship Chandelling -->
				<div class="service-card-calm" data-animate="fade-up">
					<div class="card-image-wrap">
						<img src="<?php echo esc_url( $assets_uri . 'service-chandelling.jpg' ); ?>" alt="Ship Chandelling Deck and Engine Stores" loading="lazy">
					</div>
					<div class="card-body-calm">
						<h3 class="card-title-calm">Ship Chandelling &amp; Stores</h3>
						<ul class="card-bullets-calm">
							<li>Deck, engine &amp; safety stores (IMPA/ISSA)</li>
							<li>Mooring ropes, steel wires &amp; anchor chains</li>
							<li>Cabin supplies &amp; offshore fresh provisions</li>
						</ul>
						<div class="card-footer-calm">
							<a href="<?php echo esc_url( home_url( '/services/ship-chandelling/' ) ); ?>">
								View Technical Scope &rarr;
							</a>
						</div>
					</div>
				</div>

				<!-- Division 3: Marine Engineering -->
				<div class="service-card-calm" data-animate="fade-up">
					<div class="card-image-wrap">
						<img src="<?php echo esc_url( $assets_uri . 'service-engineering.jpg' ); ?>" alt="Marine Engineering Lathe Machining" loading="lazy">
					</div>
					<div class="card-body-calm">
						<h3 class="card-title-calm">Marine Engineering &amp; Fabrication</h3>
						<ul class="card-bullets-calm">
							<li>Gas detection calibration &amp; sensor checks</li>
							<li>Marine A/C surveys &amp; ventilation repairs</li>
							<li>Lathe machining &amp; structural steel welding</li>
						</ul>
						<div class="card-footer-calm">
							<a href="<?php echo esc_url( home_url( '/services/marine-engineering/' ) ); ?>">
								View Technical Scope &rarr;
							</a>
						</div>
					</div>
				</div>

				<!-- Division 4: Fuel Injection -->
				<div class="service-card-calm" data-animate="fade-up">
					<div class="card-image-wrap">
						<img src="<?php echo esc_url( $assets_uri . 'service-fuel-injection.jpg' ); ?>" alt="Diesel Fuel Injection Calibration" loading="lazy">
					</div>
					<div class="card-body-calm">
						<h3 class="card-title-calm">Fuel Injection &amp; Spare Parts</h3>
						<ul class="card-bullets-calm">
							<li>Calibration benches for diesel injection pumps</li>
							<li>Common-rail testing for injectors &amp; nozzles</li>
							<li>Genuine parts for Bosch, Delphi, Denso &amp; Zexel</li>
						</ul>
						<div class="card-footer-calm">
							<a href="<?php echo esc_url( home_url( '/services/fuel-injection/' ) ); ?>">
								View Technical Scope &rarr;
							</a>
						</div>
					</div>
				</div>

				<!-- Division 5: Generators -->
				<div class="service-card-calm" data-animate="fade-up">
					<div class="card-image-wrap">
						<img src="<?php echo esc_url( $assets_uri . 'service-generators.jpg' ); ?>" alt="Marine Generator Servicing" loading="lazy">
					</div>
					<div class="card-body-calm">
						<h3 class="card-title-calm">Generator Servicing &amp; Rental</h3>
						<ul class="card-bullets-calm">
							<li>Auxiliary &amp; prime generator overhauls</li>
							<li>Alternator rewinding &amp; load bank testing</li>
							<li>Standby rental units (CAT, Cummins, Perkins)</li>
						</ul>
						<div class="card-footer-calm">
							<a href="<?php echo esc_url( home_url( '/services/generator-servicing/' ) ); ?>">
								View Technical Scope &rarr;
							</a>
						</div>
					</div>
				</div>

				<!-- Division 6: Navigation -->
				<div class="service-card-calm" data-animate="fade-up">
					<div class="card-image-wrap">
						<img src="<?php echo esc_url( $assets_uri . 'service-navigation.jpg' ); ?>" alt="Ship Navigation Radar and Electronics" loading="lazy">
					</div>
					<div class="card-body-calm">
						<h3 class="card-title-calm">Navigation &amp; Radar Systems</h3>
						<ul class="card-bullets-calm">
							<li>Marine radar, AIS transponders &amp; GPS</li>
							<li>Radio direction finders &amp; bridge consoles</li>
							<li>Manufacturer technical representation in Qatar</li>
						</ul>
						<div class="card-footer-calm">
							<a href="<?php echo esc_url( home_url( '/services/navigation-systems/' ) ); ?>">
								View Technical Scope &rarr;
							</a>
						</div>
					</div>
				</div>

			</div>
		</div>
	</section>

	<!-- =================================================================
	     AUTHORIZED BRANDS (Clean Minimalist Row)
	     ================================================================= -->
	<section id="brands" class="brands-calm-section" data-animate="fade-up">
		<div class="section-container text-center">
			<span class="section-label-calm">Authorized &bull; Stocked</span>
			<h2 class="section-title-calm">Principal Brands</h2>
			
			<div class="brands-grid-calm">
				<span class="brand-badge-calm">Eaton Hydraulics</span>
				<span class="brand-badge-calm">IMM Hydraulics</span>
				<span class="brand-badge-calm">Vitillo (USA)</span>
				<span class="brand-badge-calm">Cast S.p.A.</span>
				<span class="brand-badge-calm">Bosch Diesel</span>
				<span class="brand-badge-calm">Delphi</span>
				<span class="brand-badge-calm">Denso</span>
				<span class="brand-badge-calm">Zexel</span>
				<span class="brand-badge-calm">Caterpillar (CAT)</span>
				<span class="brand-badge-calm">Cummins</span>
				<span class="brand-badge-calm">Perkins</span>
				<span class="brand-badge-calm">Yanmar</span>
			</div>
		</div>
	</section>

	<!-- =================================================================
	     DOHA SALWA FACILITY (With Real Workshop Image)
	     ================================================================= -->
	<section id="about" class="facility-calm-section" data-animate="fade-up">
		<div class="section-container">
			<div class="facility-split">
				<div class="facility-img-wrap">
					<img src="<?php echo esc_url( $assets_uri . 'facility-salwa.jpg' ); ?>" alt="Sealand Salwa Industrial Area Workshop Doha" loading="lazy">
				</div>
				<div class="facility-details-wrap">
					<span class="section-label-calm">Operational Hub</span>
					<h2>Salwa Industrial Workshop &mdash; Doha</h2>
					<ul class="facility-bullets">
						<li><strong>Location:</strong> Street No. 25, Gate-02, Al Wakalat Street, Salwa Industrial Area</li>
						<li><strong>In-House Tools:</strong> 1/8" to 12" Crimping, Lathes, Milling &amp; Gas Calibration</li>
						<li><strong>Emergency Fleet:</strong> Mobile service vans on 24/7 standby across all Qatar ports</li>
						<li><strong>Working Hours:</strong> Workshop: Sat &ndash; Thu 7:00 AM &ndash; 7:00 PM | Mobile: 24/7/365</li>
					</ul>
					<a href="tel:+97466073429" class="btn-calm-primary">
						Call Workshop: +974 6607 3429
					</a>
				</div>
			</div>
		</div>
	</section>

	<!-- =================================================================
	     CONCISE RFQ SECTION (Calm 5-Field Form)
	     ================================================================= -->
	<section id="rfq" class="rfq-calm-section" data-animate="fade-up">
		<div class="section-container">
			<div class="rfq-card-calm text-center">
				<span class="section-label-calm">Procurement</span>
				<h2 class="section-title-calm">Request a Quotation</h2>
				<p class="section-desc-calm">Direct technical inquiry. We respond within 60 minutes.</p>

				<form id="sealand-rfq-form" class="rfq-form-calm text-left" action="#" method="post">
					
					<div class="clean-form-grid">
						<div class="field-item">
							<label for="rfq-name">Full Name *</label>
							<input type="text" id="rfq-name" name="rfq_name" required placeholder="Captain / Chief Eng / Purchaser">
						</div>
						<div class="field-item">
							<label for="rfq-company">Company / Vessel IMO *</label>
							<input type="text" id="rfq-company" name="rfq_company" required placeholder="Vessel or Company Name">
						</div>
						<div class="field-item">
							<label for="rfq-phone">Phone / WhatsApp *</label>
							<input type="tel" id="rfq-phone" name="rfq_phone" required placeholder="+974 ...">
						</div>
						<div class="field-item">
							<label for="rfq-service">Division Required *</label>
							<select id="rfq-service" name="rfq_service" required>
								<option value="" disabled selected>Select Division...</option>
								<option value="Hydraulic Services & Hoses">Hydraulic Services &amp; 1/8" - 12" Crimping</option>
								<option value="Ship Chandelling & Stores">Ship Chandelling (Deck &amp; Engine Stores)</option>
								<option value="Marine Engineering & Fabrication">Marine Engineering &amp; Fabrication</option>
								<option value="Fuel Injection & Spare Parts">Fuel Injection (Pump &amp; Injector Calibration)</option>
								<option value="Generator Servicing & Rental">Generator Servicing &amp; Standby Rental</option>
								<option value="Navigation & Radar Systems">Navigation Radar &amp; AIS Electronics</option>
							</select>
						</div>
					</div>

					<div class="field-item full-width">
						<label for="rfq-message">Part Numbers / Hose Dimensions / Delivery Port *</label>
						<textarea id="rfq-message" name="rfq_message" rows="3" required placeholder="State dimensions, part numbers, IMPA code, or delivery port..."></textarea>
					</div>

					<div class="text-center">
						<button type="submit" class="btn-submit-calm">
							Submit Quotation Request &rarr;
						</button>
					</div>

					<div id="rfq-status-message" class="rfq-status-calm" style="display:none;"></div>
				</form>
			</div>
		</div>
	</section>

</main><!-- #primary -->

<?php
get_footer();
