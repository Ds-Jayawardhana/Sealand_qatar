<?php
/**
 * Template Name: Authorized Brands Template
 *
 * Official Brand Partnerships & Principals for Sealand Qatar.
 * Version 2.1.0 - Clean modern layout, Almarai + Lato typography.
 *
 * @package SealandQatar
 * @version 2.1.0
 */

get_header();

$assets_uri = get_template_directory_uri() . '/assets/images/';

$brands = array(
	array(
		'name'     => 'Eaton Hydraulics',
		'origin'   => 'USA',
		'category' => 'Fluid Power & Hoses',
		'desc'     => 'World-class manufacturer of high-pressure hydraulic hoses, Aeroquip crimp fittings, hydrostatic transmissions, and industrial valves.',
		'stocked'  => 'Hoses, fittings, adaptors, quick-disconnect couplers',
	),
	array(
		'name'     => 'IMM Hydraulics',
		'origin'   => 'Italy',
		'category' => 'Interpump Group',
		'desc'     => 'Leading European fluid power brand delivering certified multispiral hydraulic hoses, one-piece fittings, and high-pressure assemblies.',
		'stocked'  => 'Wire-braid & spiral hoses, standard crimp ferrules',
	),
	array(
		'name'     => 'Vitillo',
		'origin'   => 'Italy / USA',
		'category' => 'Hydraulic Fittings',
		'desc'     => 'Specialist manufacturer of high-pressure flexible hoses, carbon steel and stainless steel adaptors, and certified crimp couplings.',
		'stocked'  => 'High-pressure adaptors, BSP, NPT, JIC, ORFS fittings',
	),
	array(
		'name'     => 'Cast S.p.A.',
		'origin'   => 'Italy',
		'category' => 'DIN 2353 Fittings',
		'desc'     => 'Precision engineering brand known globally for DIN 2353 Ermetto carbon and stainless steel compression fittings and flare flanges.',
		'stocked'  => 'Stainless steel DIN fittings, Ermetto rings, adaptors',
	),
	array(
		'name'     => 'Bosch Diesel',
		'origin'   => 'Germany',
		'category' => 'Fuel Injection',
		'desc'     => 'The premier benchmark in diesel fuel injection technology, manufacturing common-rail injectors, inline pumps, nozzles, and test equipment.',
		'stocked'  => 'Common-rail injectors, delivery valves, pump plungers',
	),
	array(
		'name'     => 'Delphi Technologies',
		'origin'   => 'Global',
		'category' => 'Diesel Systems',
		'desc'     => 'Global leader in advanced electronic diesel fuel injection systems, unit injectors, electronic control modules, and replacement nozzles.',
		'stocked'  => 'EUI injectors, common rail pumps, nozzle tips',
	),
	array(
		'name'     => 'Denso Corporation',
		'origin'   => 'Japan',
		'category' => 'Common-Rail',
		'desc'     => 'Pioneering Japanese precision manufacturer of common-rail injection pumps, high-pressure electronic injectors, and fuel rail sensors.',
		'stocked'  => 'Marine common-rail injectors, SCV valves, sensors',
	),
	array(
		'name'     => 'Zexel (Bosch Japan)',
		'origin'   => 'Japan',
		'category' => 'Marine Injection',
		'desc'     => 'Specialized manufacturer of mechanical and electronic inline diesel injection pumps used extensively in marine commercial engines.',
		'stocked'  => 'Inline pump elements, nozzles, gaskets, timing shims',
	),
	array(
		'name'     => 'Caterpillar (CAT)',
		'origin'   => 'USA',
		'category' => 'Marine Power',
		'desc'     => 'World-standard marine propulsion and auxiliary diesel engines. We supply genuine replacement overhaul kits, sensors, and filtration.',
		'stocked'  => 'Filter kits, cylinder overhaul parts, AVRs, gaskets',
	),
	array(
		'name'     => 'Cummins Marine',
		'origin'   => 'USA',
		'category' => 'Diesel Engines',
		'desc'     => 'Dependable marine power generation and commercial propulsion systems. Complete coverage for Fleetguard filtration and genuine spares.',
		'stocked'  => 'Fleetguard filters, water pumps, injectors, sensors',
	),
	array(
		'name'     => 'Perkins Engines',
		'origin'   => 'UK',
		'category' => 'Auxiliary Power',
		'desc'     => 'High-efficiency auxiliary marine diesel engines and prime power generation spares, electrical sensors, and top-end overhaul kits.',
		'stocked'  => 'Original filters, gasket kits, injectors, starter motors',
	),
	array(
		'name'     => 'Yanmar Marine',
		'origin'   => 'Japan',
		'category' => 'Commercial Marine',
		'desc'     => 'Renowned Japanese marine commercial auxiliary genset and propulsion engines, marine fuel systems, and seawater cooling components.',
		'stocked'  => 'Seawater pump impellers, fuel valves, filters, gaskets',
	),
	array(
		'name'     => 'Shell Marine',
		'origin'   => 'UK / Netherlands',
		'category' => 'Marine Lubricants',
		'desc'     => 'Global market leader in marine engine lubricants. Full inventory of Shell Gadinia, Rimula, Tellus hydraulic oils, and Alexia cylinder oils.',
		'stocked'  => 'Trunk piston engine oils, hydraulic oils, gear oils, greases',
	),
	array(
		'name'     => 'Mobil Marine (ExxonMobil)',
		'origin'   => 'USA',
		'category' => 'Marine Lubricants',
		'desc'     => 'World-renowned high-performance synthetic and mineral marine oils including Mobilgard, Mobil Delvac, and Mobil DTE hydraulic fluids.',
		'stocked'  => 'Mobilgard series, DTE 10/20 Excel, SHC synthetic lubricants',
	),
	array(
		'name'     => 'Castrol Marine (bp)',
		'origin'   => 'UK',
		'category' => 'Marine Lubricants',
		'desc'     => 'Premium marine propulsion and auxiliary engine lubricants including Castrol TLX Plus, Hyspin hydraulic fluids, and Alpha marine gear oils.',
		'stocked'  => 'TLX Plus engine oils, Hyspin AWS, Alpha SP gear oils',
	),
	array(
		'name'     => 'Caltex / Chevron Marine',
		'origin'   => 'USA',
		'category' => 'Marine Lubricants',
		'desc'     => 'Trusted international supplier of marine heavy lubricants engineered for high thermal stress, including Delo Marine and Taro crosshead oils.',
		'stocked'  => 'Delo 1000/4000 marine oils, Taro cylinder lubricants, greases',
	),
);
?>

<main id="primary" class="site-main">

	<!-- Hero Banner -->
	<section class="page-hero" style="background-image: url('<?php echo esc_url( $assets_uri . 'hero-marine-port.jpg' ); ?>');">
		<div class="page-hero-overlay"></div>
		<div class="section-container page-hero-content">
			<span class="section-pretitle">AUTHORIZED PRINCIPALS</span>
			<h1 class="page-hero-title">Authorized Brands &amp; Partners</h1>
			<p class="page-hero-desc">Direct authorized distribution partnerships with world-renowned manufacturers delivering certified marine engineering and industrial solutions in Qatar.</p>
		</div>
	</section>

	<!-- Quality Assurance Ribbon -->
	<section class="stats-bar-section">
		<div class="section-container">
			<div class="hero-stats-box" data-animate="fade-up">
				<div class="stat-card">
					<span class="stat-number">100%</span>
					<span class="stat-label">Factory Genuine</span>
				</div>
				<div class="stat-card">
					<span class="stat-number">16+</span>
					<span class="stat-label">Global Principals</span>
				</div>
				<div class="stat-card">
					<span class="stat-number">ISO</span>
					<span class="stat-label">Certified Supply Chain</span>
				</div>
				<div class="stat-card">
					<span class="stat-number">24/7</span>
					<span class="stat-label">Technical Support</span>
				</div>
			</div>
		</div>
	</section>

	<!-- Brands Showcase Grid -->
	<section style="padding: 90px 0; background: #FFFFFF;">
		<div class="section-container">
			
			<div class="section-header-centered" data-animate="fade-up">
				<span class="section-pretitle">GLOBAL EXCELLENCE</span>
				<h2 class="section-title">World-Leading Manufacturers</h2>
				<p class="section-lead-center">Every product supplied by Sealand Marine Services is backed by manufacturer warranties, mill test certificates, and full batch traceability.</p>
			</div>

			<div class="brands-grid-showcase" data-animate="fade-up">
				<?php foreach ( $brands as $b ) : ?>
					<div class="brand-showcase-card">
						<div class="brand-header-row">
							<span class="brand-name"><?php echo esc_html( $b['name'] ); ?></span>
							<span class="brand-origin-badge"><?php echo esc_html( $b['origin'] ); ?></span>
						</div>
						<span style="font-size: 0.8rem; font-weight: 700; color: var(--color-amber); text-transform: uppercase; margin-bottom: 8px; display: block;">
							<?php echo esc_html( $b['category'] ); ?>
						</span>
						<p class="brand-desc">
							<?php echo esc_html( $b['desc'] ); ?>
						</p>
						<div class="brand-products-tag">
							<strong>Stocked:</strong> <?php echo esc_html( $b['stocked'] ); ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

		</div>
	</section>

	<!-- Quality Commitment Split Section -->
	<section style="padding: 90px 0; background: var(--color-light-grey);">
		<div class="section-container">
			<div class="trusted-grid">
				<div class="trusted-media-wrap" data-animate="fade-up">
					<div class="trusted-img-box">
						<img src="<?php echo esc_url( $assets_uri . 'facility-salwa.jpg' ); ?>" alt="Sealand Salwa Warehouse Qatar" loading="lazy">
					</div>
				</div>
				<div class="trusted-content-wrap" data-animate="fade-up">
					<span class="section-pretitle">GENUINE TRACEABILITY</span>
					<h2 class="section-title">Zero Counterfeits.<br>100% Traceability.</h2>
					<p class="section-lead">
						At sea, equipment reliability is a matter of safety and operational continuity. Sealand Marine Services strictly procures parts directly from authorized global manufacturers or certified factory distributors.
					</p>
					<div class="pillars-grid">
						<div class="pillar-item">
							<div class="pillar-icon">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
							</div>
							<div class="pillar-text">
								<h4>Mill Test Certificates</h4>
								<p>Supplied with EN 10204 3.1 inspection certification upon request.</p>
							</div>
						</div>
						<div class="pillar-item">
							<div class="pillar-icon">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
							</div>
							<div class="pillar-text">
								<h4>Manufacturer Warranty</h4>
								<p>All supplied components carry full original factory warranty coverage.</p>
							</div>
						</div>
					</div>
					<div style="margin-top: 30px;">
						<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn-amber-callout">
							Inquire for Brand Spares &rarr;
						</a>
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
					<h3 class="callout-heading">Need Genuine Spares for Your Fleet?</h3>
					<p class="callout-sub">Our procurement team can confirm availability and dispatch to Qatar ports today.</p>
				</div>
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn-amber-callout">
					Contact Sales Desk &rarr;
				</a>
			</div>
		</div>
	</section>

</main>

<?php
get_footer();
