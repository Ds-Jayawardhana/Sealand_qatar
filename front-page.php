<?php
/**
 * Template Name: Front Page Template
 *
 * Sealand Marine Services - Homepage
 * Complete redesign inspired by Kedex Maritime, GWC Logistics, and NavikX.
 * Typography: Almarai (Headings) & Lato (Body)
 * Color Palette: Deep Navy Blue (#0A2A5E), Ocean Teal (#0F9B8E), Sky Blue (#2E8BC0),
 *                Amber (#E8871E, CTA only), Light Grey (#F2F4F7), Charcoal (#1C1C1C), Slate (#5A6572).
 *
 * @package SealandQatar
 * @version 2.0.0
 */

get_header();

$assets_uri = get_template_directory_uri() . '/assets/images/';
?>

<main id="primary" class="site-main homepage-wrapper">

	<!-- =================================================================
	     1. HERO SECTION (High-Impact Port Vessel with Floating Stats Bar)
	     ================================================================= -->
	<section class="hero-kedex" style="background-image: url('<?php echo esc_url( $assets_uri . 'hero-marine-port.jpg' ); ?>');">
		<div class="hero-overlay"></div>
		
		<div class="hero-container">
			<div class="hero-content" data-animate="fade-up">
				
				<div class="hero-badge">
					<span class="pulse-indicator"></span>
					<span>Doha, Qatar &bull; Salwa Industrial Area &bull; 24/7 Port Fleet</span>
				</div>

				<h1 class="hero-title">
					Confidence For Every Maritime Operation
				</h1>

				<p class="hero-arabic-title" dir="rtl">
					سيرفيسز ماراين لاند سي &mdash; الشريك المتكامل للخدمات البحرية والهيدروليكية
				</p>

				<p class="hero-description">
					Trusted marine engineering, 1/8" to 12" high-pressure hydraulic hose crimping, certified ship chandelling, diesel fuel injection calibration, and generator solutions designed to support efficient, zero-downtime vessel operations across all Qatar commercial ports.
				</p>

				<div class="hero-cta-buttons">
					<a href="#rfq" class="btn-amber-hero">
						<span>REQUEST CONSULTATION</span>
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
					</a>
					<a href="https://wa.me/97466073429?text=Hello%20Sealand%20Qatar,%20I%20need%20vessel%20technical%20assistance" target="_blank" rel="noopener noreferrer" class="btn-secondary-hero">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12.031 2c-5.509 0-9.986 4.477-9.986 9.986 0 1.761.458 3.477 1.328 4.996L2 22l5.161-1.353a9.92 9.92 0 0 0 4.87 1.258h.004c5.508 0 9.986-4.477 9.986-9.986 0-5.51-4.478-9.987-9.99-9.987zm0 18.307h-.003a8.27 8.27 0 0 1-4.218-1.157l-.303-.18-3.136.822.837-3.056-.197-.314a8.273 8.273 0 0 1-1.272-4.436c0-4.57 3.719-8.289 8.293-8.289 4.574 0 8.291 3.719 8.291 8.289 0 4.57-3.717 8.288-8.29 8.288zm4.542-6.202c-.249-.125-1.472-.727-1.7-.81-.228-.083-.394-.125-.56.125-.166.249-.644.81-.789.977-.145.166-.29.187-.539.062s-1.05-.387-2.001-1.235c-.74-.66-1.24-1.475-1.385-1.724-.145-.249-.015-.384.11-.508.112-.112.249-.29.373-.436.124-.145.166-.249.249-.415.083-.166.042-.311-.021-.436-.062-.124-.56-1.349-.768-1.848-.202-.486-.407-.42-.56-.428l-.478-.008c-.166 0-.436.062-.664.311s-.871.851-.871 2.075c0 1.224.892 2.407 1.016 2.573.125.166 1.756 2.682 4.254 3.762.594.257 1.058.41 1.42.525.597.19 1.14.163 1.569.099.479-.072 1.472-.602 1.68-1.183.207-.581.207-1.079.145-1.183-.062-.104-.228-.166-.477-.291z"/></svg>
						<span>WhatsApp 24/7 Duty</span>
					</a>
				</div>

			</div>
		</div>

		<!-- Floating 4-Metric Bar (Deep Navy #0A2A5E Background) -->
		<div class="hero-stats-wrapper">
			<div class="hero-stats-box" data-animate="fade-up">
				<div class="stat-card">
					<div class="stat-icon-wrap">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
					</div>
					<div class="stat-info">
						<span class="stat-number">20+</span>
						<span class="stat-label">Years Industry Experience</span>
					</div>
				</div>

				<div class="stat-card">
					<div class="stat-icon-wrap">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
					</div>
					<div class="stat-info">
						<span class="stat-number">1/8&Prime; &ndash; 12&Prime;</span>
						<span class="stat-label">Hose Crimping Range</span>
					</div>
				</div>

				<div class="stat-card">
					<div class="stat-icon-wrap">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
					</div>
					<div class="stat-info">
						<span class="stat-number">100%</span>
						<span class="stat-label">OEM Genuine Parts</span>
					</div>
				</div>

				<div class="stat-card">
					<div class="stat-icon-wrap">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
					</div>
					<div class="stat-info">
						<span class="stat-number">24/7</span>
						<span class="stat-label">Mobile Port Dispatch</span>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- =================================================================
	     2. CORE SERVICES (6 Clean Cards Grid inspired by Kedex Maritime)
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
						<span>VIEW ALL SERVICES</span>
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
					</a>
				</div>
			</div>

			<div class="services-kedex-grid">
				
				<!-- Service 1: Hydraulics -->
				<div class="kedex-card" data-animate="fade-up">
					<div class="card-thumb-wrap">
						<img src="<?php echo esc_url( $assets_uri . 'service-hydraulics.jpg' ); ?>" alt="Hydraulic Hose Assembly Doha" loading="lazy">
						<div class="card-icon-badge">
							<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
						</div>
					</div>
					<div class="card-content">
						<h3 class="card-title">Hydraulic Trading &amp; Services</h3>
						<ul class="card-bullets">
							<li>1/8" to 12" high-pressure hydraulic hose crimping</li>
							<li>Valves, adapters, stainless tubing &amp; quick couplers</li>
							<li>Mobile container workshop for direct port dispatch</li>
						</ul>
						<a href="<?php echo esc_url( home_url( '/services/hydraulic-trading-services/' ) ); ?>" class="card-learn-more">
							<span>LEARN MORE</span>
							<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
						</a>
					</div>
				</div>

				<!-- Service 2: Ship Chandelling -->
				<div class="kedex-card" data-animate="fade-up">
					<div class="card-thumb-wrap">
						<img src="<?php echo esc_url( $assets_uri . 'service-chandelling.jpg' ); ?>" alt="Ship Chandelling Deck and Engine Stores" loading="lazy">
						<div class="card-icon-badge">
							<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="5" r="3"/><line x1="12" y1="22" x2="12" y2="8"/><path d="M5 12H2a10 10 0 0 0 20 0h-3"/></svg>
						</div>
					</div>
					<div class="card-content">
						<h3 class="card-title">Ship Chandelling &amp; Deck Stores</h3>
						<ul class="card-bullets">
							<li>Full deck, engine &amp; safety supplies to IMPA / ISSA standards</li>
							<li>Mooring ropes, wire ropes, anchors &amp; lashing gear</li>
							<li>Fresh, dry &amp; bonded provisions delivered berthside</li>
						</ul>
						<a href="<?php echo esc_url( home_url( '/services/ship-chandelling/' ) ); ?>" class="card-learn-more">
							<span>LEARN MORE</span>
							<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
						</a>
					</div>
				</div>

				<!-- Service 3: Marine Engineering -->
				<div class="kedex-card" data-animate="fade-up">
					<div class="card-thumb-wrap">
						<img src="<?php echo esc_url( $assets_uri . 'service-engineering.jpg' ); ?>" alt="Marine Engineering Lathe Machining" loading="lazy">
						<div class="card-icon-badge">
							<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
						</div>
					</div>
					<div class="card-content">
						<h3 class="card-title">Marine Engineering &amp; Machining</h3>
						<ul class="card-bullets">
							<li>Precision lathe machining, milling &amp; shaft balancing</li>
							<li>Fixed gas detection calibration &amp; safety certification</li>
							<li>Marine HVAC overhaul, ducting &amp; certified hull welding</li>
						</ul>
						<a href="<?php echo esc_url( home_url( '/services/marine-engineering/' ) ); ?>" class="card-learn-more">
							<span>LEARN MORE</span>
							<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
						</a>
					</div>
				</div>

				<!-- Service 4: Fuel Injection -->
				<div class="kedex-card" data-animate="fade-up">
					<div class="card-thumb-wrap">
						<img src="<?php echo esc_url( $assets_uri . 'service-fuel-injection.jpg' ); ?>" alt="Diesel Fuel Injection Calibration Doha" loading="lazy">
						<div class="card-icon-badge">
							<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
						</div>
					</div>
					<div class="card-content">
						<h3 class="card-title">Diesel Fuel Injection Calibration</h3>
						<ul class="card-bullets">
							<li>Computerized calibration benches for marine fuel pumps</li>
							<li>Common-rail injector testing, ultrasonic cleaning &amp; timing</li>
							<li>Stock of genuine nozzles &amp; plungers (Bosch, Delphi, Denso)</li>
						</ul>
						<a href="<?php echo esc_url( home_url( '/services/fuel-injection/' ) ); ?>" class="card-learn-more">
							<span>LEARN MORE</span>
							<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
						</a>
					</div>
				</div>

				<!-- Service 5: Generators -->
				<div class="kedex-card" data-animate="fade-up">
					<div class="card-thumb-wrap">
						<img src="<?php echo esc_url( $assets_uri . 'service-generators.jpg' ); ?>" alt="Marine Generator Servicing" loading="lazy">
						<div class="card-icon-badge">
							<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
						</div>
					</div>
					<div class="card-content">
						<h3 class="card-title">Generator Servicing &amp; Standby Rental</h3>
						<ul class="card-bullets">
							<li>Prime &amp; auxiliary marine diesel engine complete overhauls</li>
							<li>Alternator rewinding, AVR regulation &amp; load bank testing</li>
							<li>Heavy-duty standby rental fleet (CAT, Cummins, Perkins)</li>
						</ul>
						<a href="<?php echo esc_url( home_url( '/services/generator-servicing/' ) ); ?>" class="card-learn-more">
							<span>LEARN MORE</span>
							<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
						</a>
					</div>
				</div>

				<!-- Service 6: Navigation -->
				<div class="kedex-card" data-animate="fade-up">
					<div class="card-thumb-wrap">
						<img src="<?php echo esc_url( $assets_uri . 'service-navigation.jpg' ); ?>" alt="Radar and Marine Navigation Electronics" loading="lazy">
						<div class="card-icon-badge">
							<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="2"/><path d="M16.24 7.76a6 6 0 0 1 0 8.49m-8.48-.01a6 6 0 0 1 0-8.49m11.31-2.82a10 10 0 0 1 0 14.14m-14.14 0a10 10 0 0 1 0-14.14"/></svg>
						</div>
					</div>
					<div class="card-content">
						<h3 class="card-title">Navigation &amp; Radar Electronics</h3>
						<ul class="card-bullets">
							<li>Marine radar (X-band &amp; S-band), AIS transponders &amp; GPS</li>
							<li>Radio direction finders, echo sounders &amp; bridge consoles</li>
							<li>Manufacturer technical warranty representation in Qatar</li>
						</ul>
						<a href="<?php echo esc_url( home_url( '/services/navigation-systems/' ) ); ?>" class="card-learn-more">
							<span>LEARN MORE</span>
							<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
						</a>
					</div>
				</div>

			</div>
		</div>
	</section>

	<!-- =================================================================
	     3. TRUSTED BY OPERATORS (Split Section inspired by Kedex Maritime)
	     ================================================================= -->
	<section id="about" class="trusted-section">
		<div class="section-container">
			<div class="trusted-grid">
				
				<!-- Left: Salwa Facility Real Image with Floating Badge -->
				<div class="trusted-media-wrap" data-animate="fade-up">
					<div class="trusted-img-box">
						<img src="<?php echo esc_url( $assets_uri . 'facility-salwa.jpg' ); ?>" alt="Sealand Qatar Engineering Workshop Salwa" loading="lazy">
						<div class="floating-exp-card">
							<span class="exp-number">24/7</span>
							<span class="exp-text">Rapid Mobilization<br>All Qatar Commercial Ports</span>
						</div>
					</div>
				</div>

				<!-- Right: Capabilities & Pillars -->
				<div class="trusted-content-wrap" data-animate="fade-up">
					<span class="section-pretitle">OPERATIONAL INTEGRITY</span>
					<h2 class="section-title">Trusted by Operators. Driven by Excellence</h2>
					<p class="section-lead">
						Headquartered in Salwa Industrial Area, Sealand Marine Services delivers complete turnkey engineering, hydraulic, and chandelling solutions engineered to strict classification society and SOLAS guidelines.
					</p>

					<div class="pillars-grid">
						
						<div class="pillar-item">
							<div class="pillar-icon">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
							</div>
							<div class="pillar-text">
								<h4>Salwa In-House Facility</h4>
								<p>Equipped with 12" crimping presses, lathes, milling machines, and calibration stands.</p>
							</div>
						</div>

						<div class="pillar-item">
							<div class="pillar-icon">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
							</div>
							<div class="pillar-text">
								<h4>Rapid Port Dispatch</h4>
								<p>Mobile emergency units dispatched immediately to Hamad, Ras Laffan, Mesaieed &amp; Doha.</p>
							</div>
						</div>

						<div class="pillar-item">
							<div class="pillar-icon">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
							</div>
							<div class="pillar-text">
								<h4>Class &amp; SOLAS Compliance</h4>
								<p>Full adherence to maritime safety standards, IMPA/ISSA catalogs, and class certifications.</p>
							</div>
						</div>

						<div class="pillar-item">
							<div class="pillar-icon">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
							</div>
							<div class="pillar-text">
								<h4>Authorized OEM Partners</h4>
								<p>Direct distributor partnerships for Eaton, Cast S.p.A., IMM, Bosch, and Cummins spares.</p>
							</div>
						</div>

						<div class="pillar-item">
							<div class="pillar-icon">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
							</div>
							<div class="pillar-text">
								<h4>100% Genuine Traceability</h4>
								<p>Mill test certificates, batch traceability, and hydrostatic pressure testing on every assembly.</p>
							</div>
						</div>

						<div class="pillar-item">
							<div class="pillar-icon">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
							</div>
							<div class="pillar-text">
								<h4>Turnkey Accountability</h4>
								<p>Dedicated project managers and technical engineers handling your procurement from order to berthing.</p>
							</div>
						</div>

					</div>

				</div>

			</div>
		</div>
	</section>

	<!-- =================================================================
	     4. INDUSTRIES WE SERVE (Dark Theme Card Grid)
	     ================================================================= -->
	<section class="industries-section">
		<div class="section-container">
			
			<div class="section-header-row" data-animate="fade-up">
				<div class="header-left">
					<span class="section-pretitle">INDUSTRIES WE SERVE</span>
					<h2 class="section-title">Engineering Confidence Across Every Maritime Operation</h2>
				</div>
			</div>

			<div class="industries-grid" data-animate="fade-up">
				
				<!-- Industry 1 -->
				<div class="industry-card" style="background-image: linear-gradient(180deg, rgba(10,42,94,0.3) 0%, rgba(10,42,94,0.92) 100%), url('<?php echo esc_url( $assets_uri . 'service-chandelling.jpg' ); ?>');">
					<div class="industry-card-body">
						<span class="industry-tag">Sector 01</span>
						<h3 class="industry-title">Offshore Oil &amp; Gas</h3>
						<p class="industry-desc">Rig supply vessels (OSVs), anchor handlers, high-pressure hydraulic winch circuits, and offshore supply chain logistics.</p>
					</div>
				</div>

				<!-- Industry 2 -->
				<div class="industry-card" style="background-image: linear-gradient(180deg, rgba(10,42,94,0.3) 0%, rgba(10,42,94,0.92) 100%), url('<?php echo esc_url( $assets_uri . 'hero-marine-port.jpg' ); ?>');">
					<div class="industry-card-body">
						<span class="industry-tag">Sector 02</span>
						<h3 class="industry-title">Commercial Shipping</h3>
						<p class="industry-desc">Container ships, bulk carriers, product tankers, and LNG carriers calling at Hamad Port, Ras Laffan, and Mesaieed.</p>
					</div>
				</div>

				<!-- Industry 3 -->
				<div class="industry-card" style="background-image: linear-gradient(180deg, rgba(10,42,94,0.3) 0%, rgba(10,42,94,0.92) 100%), url('<?php echo esc_url( $assets_uri . 'service-engineering.jpg' ); ?>');">
					<div class="industry-card-body">
						<span class="industry-tag">Sector 03</span>
						<h3 class="industry-title">Marine Infrastructure &amp; Dredging</h3>
						<p class="industry-desc">Cutter suction dredgers, workboats, split hopper barges, and heavy harbor development projects throughout Qatar coastal waters.</p>
					</div>
				</div>

				<!-- Industry 4 -->
				<div class="industry-card" style="background-image: linear-gradient(180deg, rgba(10,42,94,0.3) 0%, rgba(10,42,94,0.92) 100%), url('<?php echo esc_url( $assets_uri . 'service-navigation.jpg' ); ?>');">
					<div class="industry-card-body">
						<span class="industry-tag">Sector 04</span>
						<h3 class="industry-title">Port Operations &amp; Harbor Craft</h3>
						<p class="industry-desc">Escort tugs, pilot launches, mooring boats, and harbor cranes requiring rapid emergency mobile hydraulics and electronics.</p>
					</div>
				</div>

				<!-- Industry 5 -->
				<div class="industry-card" style="background-image: linear-gradient(180deg, rgba(10,42,94,0.3) 0%, rgba(10,42,94,0.92) 100%), url('<?php echo esc_url( $assets_uri . 'service-generators.jpg' ); ?>');">
					<div class="industry-card-body">
						<span class="industry-tag">Sector 05</span>
						<h3 class="industry-title">Industrial &amp; Power Generation</h3>
						<p class="industry-desc">Marine auxiliary gensets, heavy earthmoving hydraulics, standby diesel generators, and industrial manufacturing plants in Salwa.</p>
					</div>
				</div>

			</div>
		</div>
	</section>

	<!-- =================================================================
	     5. NAVY CALLOUT BANNER (Deep Navy #0A2A5E with Amber CTA Button)
	     ================================================================= -->
	<section class="callout-navy-banner">
		<div class="section-container">
			<div class="callout-flex" data-animate="fade-up">
				<div class="callout-anchor-wrap">
					<svg class="anchor-svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="5" r="3"/><line x1="12" y1="22" x2="12" y2="8"/><path d="M5 12H2a10 10 0 0 0 20 0h-3"/></svg>
				</div>
				<div class="callout-text-wrap">
					<h3 class="callout-heading">Supporting Safer, Smarter Maritime Operations</h3>
					<p class="callout-sub">We deliver dependable engineering expertise that keeps your fleet moving safely, efficiently, and without berthing delays.</p>
				</div>
				<div class="callout-btn-wrap">
					<a href="tel:+97466073429" class="btn-amber-callout">
						<span>CALL 24/7 DISPATCH</span>
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
					</a>
				</div>
			</div>
		</div>
	</section>

	<!-- =================================================================
	     6. GET IN TOUCH & FAST RFQ (Light Grey #F2F4F7 Background)
	     ================================================================= -->
	<section id="rfq" class="rfq-section">
		<div class="section-container">
			
			<div class="section-header-centered" data-animate="fade-up">
				<span class="section-pretitle">GET IN TOUCH</span>
				<h2 class="section-title">We're Here to Help &mdash; Fast RFQ</h2>
				<p class="section-lead-center">Send your technical requirements or part inquiries directly to our Doha duty team. We respond within 60 minutes.</p>
			</div>

			<div class="rfq-split-grid" data-animate="fade-up">
				
				<!-- Left: RFQ Form Card -->
				<div class="rfq-form-card">
					<form id="sealand-rfq-form" class="rfq-form" action="#" method="post">
						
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
								<label for="rfq-phone">Phone / WhatsApp Number *</label>
								<input type="tel" id="rfq-phone" name="rfq_phone" required placeholder="+974 ...">
							</div>
						</div>

						<div class="form-group">
							<label for="rfq-service">Required Technical Division *</label>
							<select id="rfq-service" name="rfq_service" required>
								<option value="" disabled selected>Select Division...</option>
								<option value="Hydraulic Trading & Services (1/8 to 12 inch Crimping)">Hydraulic Trading &amp; Services (1/8" to 12" Crimping)</option>
								<option value="Ship Chandelling & Deck Stores (IMPA/ISSA)">Ship Chandelling &amp; Deck Stores (IMPA/ISSA)</option>
								<option value="Marine Engineering, Machining & Gas Calibration">Marine Engineering, Machining &amp; Gas Calibration</option>
								<option value="Diesel Fuel Injection Calibration & Common Rail">Diesel Fuel Injection Calibration &amp; Common Rail</option>
								<option value="Marine Generator Servicing & Standby Rental">Marine Generator Servicing &amp; Standby Rental</option>
								<option value="Navigation, Radar Electronics & AIS Systems">Navigation, Radar Electronics &amp; AIS Systems</option>
							</select>
						</div>

						<div class="form-group">
							<label for="rfq-message">Scope of Work / Part Numbers / Delivery Port *</label>
							<textarea id="rfq-message" name="rfq_message" rows="4" required placeholder="Specify hose dimensions, pressure rating, IMPA/ISSA code, brand part numbers, or vessel berthing port (Hamad / Ras Laffan / Mesaieed / Doha)..."></textarea>
						</div>

						<div class="form-submit-row">
							<button type="submit" class="btn-amber-submit">
								<span>SEND MESSAGE &rarr;</span>
							</button>
						</div>

						<div id="rfq-status-message" class="rfq-status" style="display:none;"></div>
					</form>
				</div>

				<!-- Right: Contact Information Card -->
				<div class="rfq-contact-card">
					<h3 class="contact-card-title">Contact Information</h3>
					<p class="contact-card-desc">Reach our technical dispatchers directly by phone, WhatsApp, or visit our engineering workshop in Salwa Industrial Area.</p>

					<div class="contact-info-list">
						
						<div class="contact-info-item">
							<div class="info-icon">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
							</div>
							<div class="info-details">
								<span class="info-label">Phone &bull; 24/7 Hotline</span>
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
								<span class="info-label">Salwa Workshop &amp; Stores</span>
								<span class="info-value">Street No. 25, Gate-02, Al Wakalat Street, Salwa Industrial Area, Doha, Qatar</span>
							</div>
						</div>

						<div class="contact-info-item">
							<div class="info-icon">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12.031 2c-5.509 0-9.986 4.477-9.986 9.986 0 1.761.458 3.477 1.328 4.996L2 22l5.161-1.353a9.92 9.92 0 0 0 4.87 1.258h.004c5.508 0 9.986-4.477 9.986-9.986 0-5.51-4.478-9.987-9.99-9.987zm0 18.307h-.003a8.27 8.27 0 0 1-4.218-1.157l-.303-.18-3.136.822.837-3.056-.197-.314a8.273 8.273 0 0 1-1.272-4.436c0-4.57 3.719-8.289 8.293-8.289 4.574 0 8.291 3.719 8.291 8.289 0 4.57-3.717 8.288-8.29 8.288zm4.542-6.202c-.249-.125-1.472-.727-1.7-.81-.228-.083-.394-.125-.56.125-.166.249-.644.81-.789.977-.145.166-.29.187-.539.062s-1.05-.387-2.001-1.235c-.74-.66-1.24-1.475-1.385-1.724-.145-.249-.015-.384.11-.508.112-.112.249-.29.373-.436.124-.145.166-.249.249-.415.083-.166.042-.311-.021-.436-.062-.124-.56-1.349-.768-1.848-.202-.486-.407-.42-.56-.428l-.478-.008c-.166 0-.436.062-.664.311s-.871.851-.871 2.075c0 1.224.892 2.407 1.016 2.573.125.166 1.756 2.682 4.254 3.762.594.257 1.058.41 1.42.525.597.19 1.14.163 1.569.099.479-.072 1.472-.602 1.68-1.183.207-.581.207-1.079.145-1.183-.062-.104-.228-.166-.477-.291z"/></svg>
							</div>
							<div class="info-details">
								<span class="info-label">WhatsApp 24/7 Duty</span>
								<a href="https://wa.me/97466073429" target="_blank" rel="noopener noreferrer" class="info-value">+974 6607 3429</a>
							</div>
						</div>

					</div>

					<div class="card-hours-box">
						<strong>Operational Coverage:</strong>
						<p>Workshop: Sat &ndash; Thu: 7:00 AM &ndash; 7:00 PM<br>Emergency Berthside Dispatch: 24/7/365</p>
					</div>
				</div>

			</div>
		</div>
	</section>

</main><!-- #primary -->

<?php
get_footer();
