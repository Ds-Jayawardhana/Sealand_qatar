<?php
/**
 * Template Name: Services Hub Template
 *
 * The template for displaying the main Services directory.
 *
 * @package SealandQatar
 * @version 1.3.0
 */

get_header();

$assets_uri = get_template_directory_uri() . '/assets/images/';

$services = array(
	array(
		'slug'    => 'hydraulic-trading-services',
		'title'   => 'Hydraulic Trading & Services',
		'image'   => 'service-hydraulics.jpg',
		'bullets' => array(
			'1/8" to 12" Hose Crimping Workshop in Salwa',
			'High-pressure hydraulic, spiral, suction & delivery hoses',
			'Valves, camlock couplings, SAE split flanges & fittings',
			'24/7 Mobile crimping van dispatched to vessels & sites',
		),
		'brands'  => 'Eaton, IMM Hydraulics, Vitillo (USA), Cast, Ankara Rekor',
	),
	array(
		'slug'    => 'ship-chandelling',
		'title'   => 'Ship Chandelling & Marine Supply',
		'image'   => 'service-chandelling.jpg',
		'bullets' => array(
			'Complete Deck & Engine Stores (IMPA / ISSA catalog items)',
			'Marine safety equipment, life rafts & firefighting gear',
			'Mooring ropes, steel wire ropes, anchor chains & ladders',
			'Cabin stores, technical consumables & offshore provisions',
		),
		'brands'  => 'Hamad Port, Doha Port, Ras Laffan, Mesaieed Port',
	),
	array(
		'slug'    => 'marine-engineering',
		'title'   => 'Marine Engineering & Fabrication',
		'image'   => 'service-engineering.jpg',
		'bullets' => array(
			'Gas detection system installation, calibration & sensor check',
			'Marine A/C & ventilation surveys, repairs & HFC conversions',
			'Precision machine shop lathe turning, milling & boring',
			'Custom structural steel & aluminum fabrication (MIG, TIG)',
		),
		'brands'  => 'Salwa Machine Shop & On-Board Mobile Engineers',
	),
	array(
		'slug'    => 'fuel-injection',
		'title'   => 'Fuel Injection & Spare Parts',
		'image'   => 'service-fuel-injection.jpg',
		'bullets' => array(
			'Calibration benches for marine & industrial diesel pumps',
			'Common-rail injector testing, pressure checks & cleaning',
			'Smoke troubleshooting, engine timing & nozzle replacement',
			'Genuine OEM spare parts, seals, delivery valves & nozzles',
		),
		'brands'  => 'Bosch, Delphi, Denso, Zexel OEM Standards',
	),
	array(
		'slug'    => 'generator-servicing',
		'title'   => 'Generator Servicing & Repair',
		'image'   => 'service-generators.jpg',
		'bullets' => array(
			'Auxiliary & prime marine generator overhauls & servicing',
			'Alternator rewinding, AVR tuning & load bank testing',
			'Emergency standby generator rental dispatched on short notice',
			'Original filters, belts, gaskets & overhaul kits',
		),
		'brands'  => 'Caterpillar (CAT), Cummins, Perkins, Yanmar',
	),
	array(
		'slug'    => 'navigation-systems',
		'title'   => 'Navigation & Vessel Traffic Systems',
		'image'   => 'service-navigation.jpg',
		'bullets' => array(
			'Marine Radar, AIS transponders & GPS navigational electronics',
			'Radio direction finders, VHF communications & bridge consoles',
			'Marine CCTV surveillance & offshore thermal monitoring',
			'Certified manufacturer technical representation in Qatar',
		),
		'brands'  => 'Commercial Vessels, Workboats & Port Authorities',
	),
);
?>

<main id="primary" class="site-main">

	<div class="service-hub-hero text-center">
		<div class="section-container">
			<span class="section-label-calm" style="color:#94A3B8;">Operational Divisions</span>
			<h1 class="hero-title-calm" style="font-size:2.2rem; margin-bottom:8px;">Marine &amp; Industrial Capabilities</h1>
			<p class="hero-sub-calm" style="margin-bottom:0; max-width:600px;">
				Certified workshops, in-stock inventory, and 24/7 on-call technical response across Qatar.
			</p>
		</div>
	</div>

	<div class="services-calm-section">
		<div class="section-container">
			<div class="services-calm-grid">
				<?php foreach ( $services as $s ) : ?>
					<div class="service-card-calm">
						<div class="card-image-wrap">
							<img src="<?php echo esc_url( $assets_uri . $s['image'] ); ?>" alt="<?php echo esc_attr( $s['title'] ); ?>" loading="lazy">
						</div>
						<div class="card-body-calm">
							<h3 class="card-title-calm"><?php echo esc_html( $s['title'] ); ?></h3>
							<ul class="card-bullets-calm">
								<?php foreach ( $s['bullets'] as $bullet ) : ?>
									<li><?php echo esc_html( $bullet ); ?></li>
								<?php endforeach; ?>
							</ul>
							<div class="card-footer-calm" style="display:flex; justify-content:space-between; align-items:center;">
								<a href="<?php echo esc_url( home_url( '/services/' . $s['slug'] . '/' ) ); ?>">
									View Division &rarr;
								</a>
								<a href="<?php echo esc_url( home_url( '/#rfq' ) ); ?>" style="color:var(--color-text-light); font-weight:400; font-size:0.775rem;">
									Quick RFQ
								</a>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>

</main><!-- #primary -->

<?php
get_footer();
