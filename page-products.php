<?php
/**
 * Template Name: Products & Supplies Template
 *
 * Dedicated Products & Spare Parts Catalog for Sealand Qatar.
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
			<span class="section-pretitle">WAREHOUSE &bull; SALWA INDUSTRIAL</span>
			<h1 class="page-hero-title">Products &amp; Technical Supplies</h1>
			<p class="page-hero-desc">Authorized stocking distributor of hydraulic components, marine deck &amp; engine stores, and genuine OEM diesel spares in Doha, Qatar.</p>
		</div>
	</section>

	<!-- Quality Assurance Ribbon -->
	<section class="stats-bar-section">
		<div class="section-container">
			<div class="hero-stats-box" data-animate="fade-up">
				<div class="stat-card">
					<span class="stat-number">100%</span>
					<span class="stat-label">Genuine OEM Traceability</span>
				</div>
				<div class="stat-card">
					<span class="stat-number">1/8"&ndash;12"</span>
					<span class="stat-label">In-Stock Hose Inventory</span>
				</div>
				<div class="stat-card">
					<span class="stat-number">IMPA/ISSA</span>
					<span class="stat-label">Standard Marine Catalog</span>
				</div>
				<div class="stat-card">
					<span class="stat-number">Same Day</span>
					<span class="stat-label">Port &amp; Berth Delivery</span>
				</div>
			</div>
		</div>
	</section>

	<!-- Product Categories Grid -->
	<section style="padding: 90px 0; background: #FFFFFF;">
		<div class="section-container">
			
			<div class="section-header-centered" data-animate="fade-up">
				<span class="section-pretitle">STOCK CATEGORIES</span>
				<h2 class="section-title">Major Product Divisions</h2>
				<p class="section-lead-center">We maintain extensive inventory in our Salwa Industrial Area warehouse for immediate dispatch across all Qatar commercial ports.</p>
			</div>

			<div class="products-grid-layout" data-animate="fade-up">
				
				<!-- Category 1: Hydraulics -->
				<div class="product-cat-card">
					<div class="product-cat-thumb">
						<img src="<?php echo esc_url( $assets_uri . 'service-hydraulics.jpg' ); ?>" alt="Hydraulic Components and Hoses" loading="lazy">
					</div>
					<div class="product-cat-body">
						<h3 class="product-cat-title">Hydraulic Components &amp; Hoses</h3>
						<ul class="product-items-list">
							<li>1/8" to 12" high-pressure spiral &amp; wire-braid hydraulic hoses</li>
							<li>Carbon steel &amp; stainless steel Ermetto DIN couplings</li>
							<li>SAE split flanges (Code 61 &amp; 62), quick-release couplers</li>
							<li>High-pressure ball valves, check valves &amp; needle valves</li>
							<li>Seamless stainless steel hydraulic tubing &amp; heavy tube clamps</li>
						</ul>
						<div class="product-cat-footer">
							<span style="font-size: 0.85rem; font-weight: 700; color: var(--color-navy);">Brands: Eaton, Cast, IMM, Vitillo</span>
							<a href="#rfq" class="card-learn-more">Request Quote &rarr;</a>
						</div>
					</div>
				</div>

				<!-- Category 2: Chandelling -->
				<div class="product-cat-card">
					<div class="product-cat-thumb">
						<img src="<?php echo esc_url( $assets_uri . 'service-chandelling.jpg' ); ?>" alt="Ship Chandelling Deck and Engine Stores" loading="lazy">
					</div>
					<div class="product-cat-body">
						<h3 class="product-cat-title">Deck &amp; Engine Marine Stores (IMPA/ISSA)</h3>
						<ul class="product-items-list">
							<li>Mooring ropes, high-tensile steel wire ropes, shackles &amp; anchors</li>
							<li>Marine valves (butterfly, gate, globe), gaskets &amp; gland packings</li>
							<li>SOLAS lifebuoys, life rafts, immersion suits &amp; fire protection gear</li>
							<li>Pilot ladders, embarkation ladders &amp; cargo lashing belts</li>
							<li>Fresh, dry provisions &amp; bonded cabin stores delivered berthside</li>
						</ul>
						<div class="product-cat-footer">
							<span style="font-size: 0.85rem; font-weight: 700; color: var(--color-navy);">Coverage: Hamad, Ras Laffan, Mesaieed, Doha</span>
							<a href="#rfq" class="card-learn-more">Request Quote &rarr;</a>
						</div>
					</div>
				</div>

				<!-- Category 3: Marine Lubricants -->
				<div class="product-cat-card">
					<div class="product-cat-thumb">
						<img src="<?php echo esc_url( $assets_uri . 'hero-marine-port.jpg' ); ?>" alt="Marine Lubricants and Lube Oils Qatar" loading="lazy">
					</div>
					<div class="product-cat-body">
						<h3 class="product-cat-title">Marine Lubricants &amp; Lube Oils</h3>
						<ul class="product-items-list">
							<li>Leading international brand marine engine &amp; system oils in drums &amp; IBCs</li>
							<li>Slow, medium &amp; high-speed trunk piston &amp; crosshead cylinder oils</li>
							<li>High-viscosity marine hydraulic oils, heavy gear oils &amp; stern tube oils</li>
							<li>Synthetic marine compressor oils, heat transfer fluids &amp; greases</li>
							<li>Prompt berthside delivery to Hamad Port, Ras Laffan, Mesaieed &amp; Doha Port</li>
						</ul>
						<div class="product-cat-footer">
							<span style="font-size: 0.85rem; font-weight: 700; color: var(--color-navy);">Brands: Caltex, Shell, Castrol, Mobil</span>
							<a href="#rfq" class="card-learn-more">Request Quote &rarr;</a>
						</div>
					</div>
				</div>

				<!-- Category 4: Refrigerant Gas & Oils -->
				<div class="product-cat-card">
					<div class="product-cat-thumb">
						<img src="<?php echo esc_url( $assets_uri . 'service-engineering.jpg' ); ?>" alt="Marine Refrigerant Gas and Refrigeration Oils" loading="lazy">
					</div>
					<div class="product-cat-body">
						<h3 class="product-cat-title">Refrigerant Gases &amp; Refrigerant Oils</h3>
						<ul class="product-items-list">
							<li>Certified virgin refrigerant gases: <strong>R32, R22, R410A, R404A, R417A</strong></li>
							<li>Disposable cylinders and refillable marine recovery cylinders in stock</li>
							<li>Mineral, alkylbenzene, and synthetic POE / PAG refrigeration compressor oils</li>
							<li>Leak detectors, digital manifolds, charging hoses &amp; recovery equipment</li>
							<li>Full compliance with Qatar environmental &amp; maritime safety standards</li>
						</ul>
						<div class="product-cat-footer">
							<span style="font-size: 0.85rem; font-weight: 700; color: var(--color-navy);">Gases: R32, R22, R410, R404, R417</span>
							<a href="#rfq" class="card-learn-more">Request Quote &rarr;</a>
						</div>
					</div>
				</div>

				<!-- Category 5: Cleaning Chemicals -->
				<div class="product-cat-card">
					<div class="product-cat-thumb">
						<img src="<?php echo esc_url( $assets_uri . 'facility-salwa.jpg' ); ?>" alt="Industrial Marine Cleaning Chemicals" loading="lazy">
					</div>
					<div class="product-cat-body">
						<h3 class="product-cat-title">Marine Cleaning &amp; Industrial Chemicals</h3>
						<ul class="product-items-list">
							<li>Industrial descalers for boilers, evaporators &amp; cooling water systems</li>
							<li>Heavy-duty solvent &amp; water-based engine room degreasers</li>
							<li>Cargo hold cleaners, tank cleaning chemicals &amp; carbon removers</li>
							<li>Heat exchanger cleaning chemicals, air cooler cleaners &amp; rust converters</li>
							<li>MSDS certified, non-corrosive &amp; MARPOL compliant chemical formulas</li>
						</ul>
						<div class="product-cat-footer">
							<span style="font-size: 0.85rem; font-weight: 700; color: var(--color-navy);">Scope: Descalers, Degreasers, Tank Cleaners</span>
							<a href="#rfq" class="card-learn-more">Request Quote &rarr;</a>
						</div>
					</div>
				</div>

				<!-- Category 6: Cabin Stores & Mattresses -->
				<div class="product-cat-card">
					<div class="product-cat-thumb">
						<img src="<?php echo esc_url( $assets_uri . 'service-chandelling.jpg' ); ?>" alt="Marine Mattresses and Cabin Stores" loading="lazy">
					</div>
					<div class="product-cat-body">
						<h3 class="product-cat-title">Cabin Stores, Mattresses &amp; Linen</h3>
						<ul class="product-items-list">
							<li>Marine mattresses: IMO fire-retardant spring, foam &amp; custom bunk sizes</li>
							<li>Medicated mattresses &amp; orthopedic sleep support for vessel crews</li>
							<li>Cloth &amp; linen products: 100% cotton bed sheets, duvet covers &amp; pillowcases</li>
							<li>Heavy-duty bath towels, crew blankets &amp; galley chef/steward wear</li>
							<li>Cabin hardware, galley utensils, laundry supplies &amp; messroom consumables</li>
						</ul>
						<div class="product-cat-footer">
							<span style="font-size: 0.85rem; font-weight: 700; color: var(--color-navy);">Category: Cabin Stores, Mattresses &amp; Linen</span>
							<a href="#rfq" class="card-learn-more">Request Quote &rarr;</a>
						</div>
					</div>
				</div>

				<!-- Category 7: Fuel Injection -->
				<div class="product-cat-card">
					<div class="product-cat-thumb">
						<img src="<?php echo esc_url( $assets_uri . 'service-fuel-injection.jpg' ); ?>" alt="Diesel Fuel Injection Spares" loading="lazy">
					</div>
					<div class="product-cat-body">
						<h3 class="product-cat-title">Diesel Fuel Injection Spares</h3>
						<ul class="product-items-list">
							<li>Genuine injector nozzles, delivery valves &amp; pump elements</li>
							<li>Common-rail electronic pressure sensors &amp; high-pressure feed pumps</li>
							<li>Calibrated mechanical fuel injectors with spray pattern reports</li>
							<li>Timing gasket kits, copper washers &amp; calibration shims</li>
							<li>Compatible with marine engines and heavy industrial prime movers</li>
						</ul>
						<div class="product-cat-footer">
							<span style="font-size: 0.85rem; font-weight: 700; color: var(--color-navy);">Brands: Bosch, Delphi, Denso, Zexel</span>
							<a href="#rfq" class="card-learn-more">Request Quote &rarr;</a>
						</div>
					</div>
				</div>

				<!-- Category 8: Generator & Boat Engine Spares -->
				<div class="product-cat-card">
					<div class="product-cat-thumb">
						<img src="<?php echo esc_url( $assets_uri . 'service-generators.jpg' ); ?>" alt="Generator Spares and Boat Engine Parts" loading="lazy">
					</div>
					<div class="product-cat-body">
						<h3 class="product-cat-title">Generator &amp; Boat Engine Spares</h3>
						<ul class="product-items-list">
							<li>OEM filtration kits (oil, fuel, air, coolant &amp; water separators)</li>
							<li>Boat &amp; marine engine overhaul kits, cylinder liners &amp; pistons</li>
							<li>Automatic voltage regulators (AVR), diodes &amp; exciter modules</li>
							<li>Heavy-duty 24V starter motors, charging alternators &amp; senders</li>
							<li>Exhaust flexible joints, turbocharger spares &amp; seawater pump impellers</li>
						</ul>
						<div class="product-cat-footer">
							<span style="font-size: 0.85rem; font-weight: 700; color: var(--color-navy);">Brands: Caterpillar, Cummins, Perkins, Yanmar</span>
							<a href="#rfq" class="card-learn-more">Request Quote &rarr;</a>
						</div>
					</div>
				</div>

			</div>

		</div>
	</section>

	<!-- Callout Banner (Ocean Teal Palette Matched) -->
	<section class="callout-teal-banner">
		<div class="section-container">
			<div class="callout-flex" data-animate="fade-up">
				<div class="callout-text-wrap">
					<h3 class="callout-heading">Looking for a Specific Part Number or IMPA Code?</h3>
					<p class="callout-sub">Our procurement team can cross-reference parts and check live warehouse stock instantly.</p>
				</div>
				<a href="#rfq" class="btn-amber-callout">Inquire Now &rarr;</a>
			</div>
		</div>
	</section>

	<!-- Procurement RFQ Section -->
	<section id="rfq" class="rfq-section">
		<div class="section-container">
			
			<div class="section-header-centered" data-animate="fade-up">
				<span class="section-pretitle">FAST QUOTATION</span>
				<h2 class="section-title">Request Parts &amp; Supplies Quote</h2>
				<p class="section-lead-center">Send your part numbers, dimensions, or IMPA codes. We provide pricing and availability within 60 minutes.</p>
			</div>

			<div class="rfq-split-grid" data-animate="fade-up">
				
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
							<label for="rfq-service">Product Category *</label>
							<select id="rfq-service" name="rfq_service" required>
								<option value="" disabled selected>Select Category...</option>
								<option value="Hydraulic Hoses & Fittings">Hydraulic Hoses &amp; Fittings (1/8" to 12")</option>
								<option value="Deck & Engine Stores (IMPA/ISSA)">Deck &amp; Engine Stores (IMPA/ISSA)</option>
								<option value="Marine Lubricants & Oils">Marine Lubricants &amp; Lube Oils (Caltex, Shell, Castrol, Mobil)</option>
								<option value="Refrigerant Gas & Oils">Refrigerant Gases (R32, R22, R410, R404, R417) &amp; Oils</option>
								<option value="Cleaning Chemicals">Marine Cleaning Chemicals (Descalers, Degreasers, Tank Cleaners)</option>
								<option value="Cabin Stores, Mattresses & Linen">Cabin Stores, Mattresses &amp; Linen Products</option>
								<option value="Diesel Fuel Injection Spares">Diesel Fuel Injection Spares (Bosch, Delphi, Denso)</option>
								<option value="Generator & Boat Engine Spares">Generator &amp; Boat Engine Spares (CAT, Cummins, Perkins)</option>
							</select>
						</div>

						<div class="form-group">
							<label for="rfq-message">Part Numbers / Dimensions / IMPA Code *</label>
							<textarea id="rfq-message" name="rfq_message" rows="4" required placeholder="State exact part numbers, hose diameter, working pressure, or delivery port in Qatar..."></textarea>
						</div>

						<button type="submit" class="btn-amber-submit">
							Submit Product Inquiry &rarr;
						</button>

						<div id="rfq-status-message" class="rfq-status" style="display:none;"></div>
					</form>
				</div>

				<div class="rfq-contact-card">
					<h3 class="contact-card-title">Warehouse &amp; Direct Order</h3>
					<p class="contact-card-desc">Visit our central warehouse in Salwa Industrial Area or contact our sales desk directly.</p>

					<div class="contact-info-list">
						<div class="contact-info-item">
							<div class="info-icon">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
							</div>
							<div class="info-details">
								<span class="info-label">Sales Hotline</span>
								<a href="tel:+97466073429" class="info-value">+974 6607 3429</a>
							</div>
						</div>

						<div class="contact-info-item">
							<div class="info-icon">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
							</div>
							<div class="info-details">
								<span class="info-label">Direct Email</span>
								<a href="mailto:sales@sealandqatar.com" class="info-value">sales@sealandqatar.com</a>
							</div>
						</div>

						<div class="contact-info-item">
							<div class="info-icon">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/><circle cx="12" cy="9" r="2.5"/></svg>
							</div>
							<div class="info-details">
								<span class="info-label">Warehouse Address</span>
								<span class="info-value">Street No. 25, Gate-02, Salwa Industrial Area, Doha, Qatar</span>
							</div>
						</div>
					</div>

					<div class="card-hours-box">
						<strong>Counter &amp; Delivery Hours</strong>
						<p>Counter: Sat &ndash; Thu, 7:00 AM &ndash; 7:00 PM<br>Emergency Port Delivery: 24/7/365</p>
					</div>
				</div>

			</div>
		</div>
	</section>

</main>

<?php
get_footer();
