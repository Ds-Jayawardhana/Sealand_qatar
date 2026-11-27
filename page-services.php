<?php
/**
 * Template Name: Services Hub Template
 *
 * The template for displaying the main Services directory.
 * Version 2.1.0 - Clean modern cards, no Arabic, no WhatsApp, Almarai + Lato typography.
 *
 * @package SealandQatar
 * @version 2.1.0
 */

get_header();

$assets_uri = get_template_directory_uri() . '/assets/images/';

$services = array(
	array(
		'slug'    => 'hydraulic-trading-services',
		'title'   => 'Hydraulic Trading & Services',
		'image'   => 'service-hydraulics.jpg',
		'desc'    => '1/8" to 12" high-pressure hydraulic hose crimping, valves, adaptors, stainless tubing, and 24/7 mobile workshop dispatch.',
		'brands'  => 'Eaton, IMM Hydraulics, Vitillo, Cast S.p.A.',
	),
	array(
		'slug'    => 'ship-chandelling',
		'title'   => 'Ship Chandelling & Marine Supply',
		'image'   => 'service-chandelling.jpg',
		'desc'    => 'Complete deck, engine & cabin stores, marine mattresses, Caltex/Shell/Mobil/Castrol lube oils, and cleaning chemicals delivered berthside.',
		'brands'  => 'Hamad Port, Doha Port, Ras Laffan, Mesaieed',
	),
	array(
		'slug'    => 'marine-engineering',
		'title'   => 'Boat Engine Repair & Marine Engineering',
		'image'   => 'service-engineering.jpg',
		'desc'    => 'Boat engine repairs, marine HVAC refrigerant gas charging (R32, R22, R410, R404), lathe machining, and certified hull welding.',
		'brands'  => 'Salwa Machine Shop & On-Board Mobile Engineers',
	),
	array(
		'slug'    => 'fuel-injection',
		'title'   => 'Diesel Fuel Injection Calibration',
		'image'   => 'service-fuel-injection.jpg',
		'desc'    => 'Computerized calibration benches for marine injection pumps, common-rail injector diagnostics, timing checks, and genuine OEM parts.',
		'brands'  => 'Bosch, Delphi, Denso, Zexel OEM Standards',
	),
	array(
		'slug'    => 'generator-servicing',
		'title'   => 'Generator Servicing & Standby Rental',
		'image'   => 'service-generators.jpg',
		'desc'    => 'Prime and auxiliary marine diesel engine complete overhauls, alternator rewinding, AVR regulation, and heavy-duty rental fleet.',
		'brands'  => 'Caterpillar (CAT), Cummins, Perkins, Yanmar',
	),
	array(
		'slug'    => 'navigation-systems',
		'title'   => 'Navigation & Radar Systems',
		'image'   => 'service-navigation.jpg',
		'desc'    => 'Marine radar (X-band & S-band), AIS transponders, GPS, radio direction finders, bridge consoles, and warranty support.',
		'brands'  => 'Commercial Vessels, Workboats & Port Authorities',
	),
);
?>

<main id="primary" class="site-main">

	<!-- Hero Banner -->
	<section class="page-hero" style="background-image: url('<?php echo esc_url( $assets_uri . 'hero-marine-port.jpg' ); ?>');">
		<div class="page-hero-overlay"></div>
		<div class="section-container page-hero-content">
			<span class="section-pretitle">TECHNICAL DIVISIONS</span>
			<h1 class="page-hero-title">Marine &amp; Industrial Capabilities</h1>
			<p class="page-hero-desc">Certified Salwa workshops, in-stock genuine spares, and 24/7 on-call technical response across all Qatar commercial ports.</p>
		</div>
	</section>

	<!-- Services Grid -->
	<section class="services-section">
		<div class="section-container">
			
			<div class="section-header-centered" data-animate="fade-up">
				<span class="section-pretitle">OUR EXPERTISE</span>
				<h2 class="section-title">Six Specialized Technical Divisions</h2>
				<p class="section-lead-center">From berthside emergency hose crimping to diesel pump calibration, each division is staffed with certified technicians.</p>
			</div>

			<div class="services-kedex-grid">
				<?php foreach ( $services as $s ) : ?>
					<div class="kedex-card" data-animate="fade-up">
						<div class="card-thumb-wrap">
							<img src="<?php echo esc_url( $assets_uri . $s['image'] ); ?>" alt="<?php echo esc_attr( $s['title'] ); ?>" loading="lazy">
						</div>
						<div class="card-content">
							<h3 class="card-title"><?php echo esc_html( $s['title'] ); ?></h3>
							<p class="card-desc"><?php echo esc_html( $s['desc'] ); ?></p>
							<div style="display:flex; justify-content:space-between; align-items:center; margin-top:auto; padding-top:10px; border-top:1px solid var(--color-border);">
								<a href="<?php echo esc_url( home_url( '/services/' . $s['slug'] . '/' ) ); ?>" class="card-learn-more">
									View Details &rarr;
								</a>
								<a href="<?php echo esc_url( home_url( '/#rfq' ) ); ?>" class="btn-amber-cta" style="padding: 7px 14px; font-size: 0.8rem;">
									Get Quote
								</a>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- Callout Banner (Ocean Teal Palette Matched) -->
	<section class="callout-teal-banner">
		<div class="section-container">
			<div class="callout-flex" data-animate="fade-up">
				<div class="callout-text-wrap">
					<h3 class="callout-heading">Need Emergency Mobile Assistance at Berth?</h3>
					<p class="callout-sub">Our mobile technical team is on standby 24/7 across Hamad Port, Ras Laffan, Mesaieed, and Doha.</p>
				</div>
				<div class="callout-btn-wrap">
					<a href="tel:+97466073429" class="btn-amber-callout">
						Call 24/7 Hotline: +974 6607 3429
					</a>
				</div>
			</div>
		</div>
	</section>

</main>

<?php
get_footer();
