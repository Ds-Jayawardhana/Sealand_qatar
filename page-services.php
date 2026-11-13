<?php
/**
 * Template Name: Services Hub Template
 *
 * The template for displaying the main Services directory.
 * Kedex Maritime clean card grid styling with Almarai and Lato.
 *
 * @package SealandQatar
 * @version 2.0.0
 */

get_header();

$assets_uri = get_template_directory_uri() . '/assets/images/';

$services = array(
	array(
		'slug'    => 'hydraulic-trading-services',
		'title'   => 'Hydraulic Trading & Services',
		'image'   => 'service-hydraulics.jpg',
		'icon'    => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
		'bullets' => array(
			'1/8" to 12" high-pressure hydraulic hose crimping',
			'Valves, adapters, stainless tubing & quick couplers',
			'Mobile container workshop for direct port dispatch',
		),
		'brands'  => 'Eaton, IMM Hydraulics, Vitillo (USA), Cast S.p.A.',
	),
	array(
		'slug'    => 'ship-chandelling',
		'title'   => 'Ship Chandelling & Deck Stores',
		'image'   => 'service-chandelling.jpg',
		'icon'    => '<circle cx="12" cy="5" r="3"/><line x1="12" y1="22" x2="12" y2="8"/><path d="M5 12H2a10 10 0 0 0 20 0h-3"/>',
		'bullets' => array(
			'Full deck, engine & safety supplies to IMPA / ISSA standards',
			'Mooring ropes, wire ropes, anchors & lashing gear',
			'Fresh, dry & bonded provisions delivered berthside',
		),
		'brands'  => 'Hamad Port, Doha Port, Ras Laffan, Mesaieed Port',
	),
	array(
		'slug'    => 'marine-engineering',
		'title'   => 'Marine Engineering & Machining',
		'image'   => 'service-engineering.jpg',
		'icon'    => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/>',
		'bullets' => array(
			'Precision lathe machining, milling & shaft balancing',
			'Fixed gas detection calibration & safety certification',
			'Marine HVAC overhaul, ducting & certified hull welding',
		),
		'brands'  => 'Salwa Machine Shop & On-Board Mobile Engineers',
	),
	array(
		'slug'    => 'fuel-injection',
		'title'   => 'Diesel Fuel Injection Calibration',
		'image'   => 'service-fuel-injection.jpg',
		'icon'    => '<path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>',
		'bullets' => array(
			'Computerized calibration benches for marine fuel pumps',
			'Common-rail injector testing, ultrasonic cleaning & timing',
			'Stock of genuine nozzles & plungers (Bosch, Delphi, Denso)',
		),
		'brands'  => 'Bosch, Delphi, Denso, Zexel OEM Standards',
	),
	array(
		'slug'    => 'generator-servicing',
		'title'   => 'Generator Servicing & Standby Rental',
		'image'   => 'service-generators.jpg',
		'icon'    => '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>',
		'bullets' => array(
			'Prime & auxiliary marine diesel engine complete overhauls',
			'Alternator rewinding, AVR regulation & load bank testing',
			'Heavy-duty standby rental fleet (CAT, Cummins, Perkins)',
		),
		'brands'  => 'Caterpillar (CAT), Cummins, Perkins, Yanmar',
	),
	array(
		'slug'    => 'navigation-systems',
		'title'   => 'Navigation & Radar Electronics',
		'image'   => 'service-navigation.jpg',
		'icon'    => '<circle cx="12" cy="12" r="2"/><path d="M16.24 7.76a6 6 0 0 1 0 8.49m-8.48-.01a6 6 0 0 1 0-8.49m11.31-2.82a10 10 0 0 1 0 14.14m-14.14 0a10 10 0 0 1 0-14.14"/>',
		'bullets' => array(
			'Marine radar (X-band & S-band), AIS transponders & GPS',
			'Radio direction finders, echo sounders & bridge consoles',
			'Manufacturer technical warranty representation in Qatar',
		),
		'brands'  => 'Commercial Vessels, Workboats & Port Authorities',
	),
);
?>

<main id="primary" class="site-main">

	<!-- Header Banner -->
	<div class="callout-navy-banner" style="padding: 70px 0 50px;">
		<div class="section-container text-center">
			<span class="section-pretitle" style="color:var(--color-teal); display:inline-block; margin-bottom:8px;">OPERATIONAL DIVISIONS</span>
			<h1 class="hero-title" style="font-size:2.5rem; margin-bottom:12px;">Marine &amp; Industrial Capabilities</h1>
			<p class="hero-description" style="margin: 0 auto; max-width:650px;">
				Certified Salwa workshops, in-stock genuine spares, and 24/7 on-call technical response across all Qatar commercial ports.
			</p>
		</div>
	</div>

	<!-- Services Grid -->
	<section class="services-section" style="padding: 80px 0;">
		<div class="section-container">
			<div class="services-kedex-grid">
				<?php foreach ( $services as $s ) : ?>
					<div class="kedex-card" data-animate="fade-up">
						<div class="card-thumb-wrap">
							<img src="<?php echo esc_url( $assets_uri . $s['image'] ); ?>" alt="<?php echo esc_attr( $s['title'] ); ?>" loading="lazy">
							<div class="card-icon-badge">
								<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
									<?php echo $s['icon']; ?>
								</svg>
							</div>
						</div>
						<div class="card-content">
							<h3 class="card-title"><?php echo esc_html( $s['title'] ); ?></h3>
							<ul class="card-bullets">
								<?php foreach ( $s['bullets'] as $bullet ) : ?>
									<li><?php echo esc_html( $bullet ); ?></li>
								<?php endforeach; ?>
							</ul>
							<div style="display:flex; justify-content:space-between; align-items:center; margin-top:auto;">
								<a href="<?php echo esc_url( home_url( '/services/' . $s['slug'] . '/' ) ); ?>" class="card-learn-more">
									<span>VIEW DETAILS</span>
									<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
								</a>
								<a href="<?php echo esc_url( home_url( '/#rfq' ) ); ?>" class="btn-amber-cta" style="padding: 6px 12px; font-size: 0.75rem;">
									Quick RFQ
								</a>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

</main><!-- #primary -->

<?php
get_footer();
