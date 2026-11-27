<?php
/**
 * Template Name: Service Detail Template
 *
 * Dedicated individual service template showing real photography, specifications, and fast RFQ.
 * Version 2.1.0 - Clean modern layout, no Arabic, no WhatsApp, Almarai + Lato typography.
 *
 * @package SealandQatar
 * @version 2.1.0
 */

get_header();

$current_slug = get_post_field( 'post_name', get_post() );
$assets_uri   = get_template_directory_uri() . '/assets/images/';

// Service Database Mapping
$services_data = array(
	'hydraulic-trading-services' => array(
		'title'       => 'Hydraulic Trading & Services',
		'tagline'     => '1/8" to 12" Crimping, High-Pressure Hoses, Fittings & 24/7 Mobile Workshop',
		'image'       => 'service-hydraulics.jpg',
		'description' => 'Sealand Marine Services operates a specialized hydraulic workshop in Salwa Industrial Area equipped with precision swaging and crimping machinery capable of handling assemblies up to 12 inches. We stock high-pressure hydraulic hoses, industrial suction and delivery hoses, stainless steel Ermetto fittings, camlock couplings, and SAE split flanges with same-day turnaround.',
		'specs'       => array(
			'Hose Diameter Range' => '1/8" to 12" (Standard & High-Pressure Spiral)',
			'Hose Classifications' => 'Hydraulic, Layflat, Suction/Delivery, Chemical, Radiator, A/C, Fire Hose',
			'Fittings & Adaptors' => 'Stainless Steel, Brass, Carbon Steel, Ermetto, Push-Lock, SAE Split Flanges',
			'Valves & Couplings'   => 'Ball, Butterfly, Needle, Check, Camlock (SS/Brass/Alu), High-Pressure Quick Release',
			'Mobile Capability'    => '24/7 Fully Equipped On-Site Van for Ports, Shipyards & Desert Industrial Sites',
			'Stocked Brands'       => 'Eaton, IMM Hydraulics, Vitillo (USA), Cast S.p.A., Ankara Rekor',
		),
	),
	'ship-chandelling' => array(
		'title'       => 'Ship Chandelling & Marine Supply',
		'tagline'     => 'Comprehensive Deck, Engine, Cabin Stores, Marine Mattresses & Lube Oils in Qatar Ports',
		'image'       => 'service-chandelling.jpg',
		'description' => 'Operating across Hamad Port, Old Doha Port, Ras Laffan, and Mesaieed, Sealand provides complete ship chandelling services adhering strictly to IMPA and ISSA standards. We deliver international brand marine lubricants (Caltex, Shell, Castrol, Mobil), industrial cleaning chemicals and descalers, certified marine mattresses, linen products, engine spares, and fresh provisions directly to vessels at berth or anchorage.',
		'specs'       => array(
			'Catalog Standards'   => 'IMPA & ISSA Marine Stores Guide Catalog Items',
			'Marine Lubricants'   => 'Caltex, Shell, Castrol, Mobil Marine Lube Oils (Drums, Pails & IBC Totes Delivered Berthside)',
			'Cleaning Chemicals'  => 'Industrial Descalers, Heavy-Duty Degreasers, Cargo Tank Cleaners & Heat Exchanger Chemicals',
			'Cabin Stores & Linen'=> 'IMO Marine Mattresses, Medicated Mattresses, Bedding, Linens, Towels & Steward Consumables',
			'Deck & Mooring'      => 'Mooring Ropes, Steel Wire Ropes, Anchor Chains, Wharf Ladders, Pilot Ladders',
			'Safety Materials'    => 'Life Rafts, Lifebuoys, Immersion Suits, Firefighting Equipment, Gas Detectors',
			'Engine Stores'       => 'Marine Valves, Gaskets, Packings, Lubricants, Cutting Tools, Welding Electrodes',
			'Port Coverage'       => 'Hamad Port, Old Doha Port, Ras Laffan Port, Mesaieed Port, Al Ruwais',
		),
	),
	'marine-engineering' => array(
		'title'       => 'Marine Engineering & Boat Engine Repair',
		'tagline'     => 'Boat Engine Repairs, Marine A/C Refrigerant Charging, Lathe Machining & Gas Calibration',
		'image'       => 'service-engineering.jpg',
		'description' => 'Our marine engineering team delivers certified mechanical engine repairs, boat engine overhauls, precision machining, and refrigeration gas servicing across Qatar commercial ports and private marinas. With our Salwa machine shop and mobile response engineers, we handle inboard and auxiliary boat diesel engine diagnostics, marine A/C refrigerant recovery and charging (R32, R22, R410A, R404A, R417A), fixed gas detection calibration, and structural fabrication.',
		'specs'       => array(
			'Boat Engine Repair'  => 'Marine Diesel Diagnostics, Overhauls, Fuel Timing, Cylinder Head Servicing & Cooling Systems',
			'Refrigerant Gases'   => 'Supply & Recharging of R32, R22, R410A, R404A, R417A Refrigerant Gases & POE Compressor Oils',
			'Gas Detection'       => 'Installation, Sensor Replacement, Testing & Multi-Gas Calibration Certificates',
			'Marine A/C & HVAC'   => 'Ventilation Surveys, Compressor Overhauls, HFC Conversions & Refrigeration Leak Checks',
			'Machine Shop'        => 'Lathe Turning, Shaft Straightening, Milling, Boring & Flange Facing',
			'Metal Fabrication'   => 'Structural Steel, Aluminum, Stainless Steel Welding (MIG, TIG, Plasma Cutting)',
			'Mobilization'        => 'Engineers deployed directly to vessels, marinas, dockyards, and offshore sites across Qatar',
			'Quality Standards'   => 'ISO Compliant Procedures & Certified Marine Technicians',
		),
	),
	'fuel-injection' => array(
		'title'       => 'Fuel Injection & Spare Parts',
		'tagline'     => 'Precision Diesel Injection Pump Calibration, Common-Rail Injector Testing & Genuine Spares',
		'image'       => 'service-fuel-injection.jpg',
		'description' => 'Sealand Marine Services features dedicated diesel calibration test benches for high-pressure injection pumps, common rail injectors, and mechanical fuel systems used in marine engines and heavy industrial generators. We troubleshoot power loss, excessive black smoke, fuel timing, and supply genuine OEM replacement components.',
		'specs'       => array(
			'Pump Testing'        => 'Calibration & Overhaul of Inline, Rotary & Electronic Diesel Injection Pumps',
			'Common-Rail Systems' => 'High-Pressure Common-Rail Injector Testing, Nozzle Pressure & Spray Pattern Diagnostics',
			'Troubleshooting'     => 'Diagnostic Correction for Rough Idling, Fuel Consumption, Timing & Power Loss',
			'Spare Parts Supply'  => 'Genuine Injector Nozzles, Delivery Valves, Pump Elements, Gasket Kits & Seals',
			'Supported Makers'    => 'Bosch, Delphi, Denso, Zexel OEM Components & Marine Diesel Applications',
			'Turnaround'          => 'Same-Day Diagnostics for Critical Vessel Auxiliary & Main Engines',
		),
	),
	'generator-servicing' => array(
		'title'       => 'Generator Servicing & Repair',
		'tagline'     => 'Marine & Industrial Genset Overhaul, Alternator Rewinding, Load Testing & Standby Rental',
		'image'       => 'service-generators.jpg',
		'description' => 'We provide complete maintenance, electrical diagnostics, rewinding, and mechanical overhauls for marine auxiliary and prime power generators. In addition to workshop overhauls, Sealand maintains a fleet of temporary rental generators for immediate emergency power deployment across Qatar.',
		'specs'       => array(
			'Service Scope'       => 'Scheduled Maintenance, Top-End Overhauls, Major Overhauls & Fault Diagnostics',
			'Electrical Testing'  => 'Alternator Rewinding, AVR Calibration, Insulation Resistance & Load Bank Testing',
			'Standby Rental'      => 'Mobile Diesel Generator Sets Available for Short & Long-Term Industrial Rental',
			'Spare Parts'         => 'Original Air/Oil/Fuel Filters, Belts, Sensors, Gaskets, Actuators & Controllers',
			'Engine Brands'       => 'Caterpillar (CAT), Cummins, Perkins, Yanmar Marine & Industrial Units',
			'Availability'        => '24/7 Breakdown Dispatch Across Ports, Rigs & Construction Sites',
		),
	),
	'navigation-systems' => array(
		'title'       => 'Navigation & Vessel Traffic Systems',
		'tagline'     => 'Marine Radar, AIS Transponders, Direction Finders, CCTV & Technical Representation',
		'image'       => 'service-navigation.jpg',
		'description' => 'Sealand supplies, installs, and services electronic marine navigation equipment and vessel traffic control systems. We act as certified technical representatives for navigation equipment manufacturers, supporting commercial fleets, tugs, offshore vessels, and port authorities across Qatar.',
		'specs'       => array(
			'Radar & AIS'         => 'Marine Radar Systems, AIS Transponders, Electronic Chart Display & GPS Receivers',
			'Radio & Bridge'      => 'VHF/UHF Marine Direction Finders, Bridge Consoles & Communication Links',
			'Surveillance'        => 'Marine CCTV Systems, Weatherproof Cameras & Offshore Thermal Imaging Suites',
			'VTS Integration'     => 'Complete Vessel Traffic Management & Port Control Centre Integration',
			'Representation'      => 'Certified Manufacturer Technical Representation & Warranty Support in Qatar',
			'Support Level'       => 'Same-Day Port Attendance for Navigation Emergencies & Berthing Clearances',
		),
	),
);

// Intelligent Multi-Tiered Division Resolution
$service_key = '';

// 1. Check WordPress Admin explicit selection (_sealand_service_key)
if ( is_singular() ) {
	$service_key = get_post_meta( get_the_ID(), '_sealand_service_key', true );
}

// 2. Check query parameter override (?service=ship-chandelling)
if ( empty( $service_key ) && ! empty( $_GET['service'] ) ) {
	$service_key = sanitize_key( $_GET['service'] );
}

// 3. Exact slug match
if ( empty( $service_key ) || ! isset( $services_data[ $service_key ] ) ) {
	if ( isset( $services_data[ $current_slug ] ) ) {
		$service_key = $current_slug;
	}
}

// 4. Check common slug aliases
if ( empty( $service_key ) || ! isset( $services_data[ $service_key ] ) ) {
	$aliases = array(
		// Chandelling
		'ship-chandelling'                  => 'ship-chandelling',
		'chandelling'                       => 'ship-chandelling',
		'ship-chandelling-deck-stores'      => 'ship-chandelling',
		'ship-chandelling-marine-supply'    => 'ship-chandelling',
		'deck-stores'                       => 'ship-chandelling',
		'marine-supply'                     => 'ship-chandelling',
		'chandelling-services'              => 'ship-chandelling',

		// Marine Engineering
		'marine-engineering'                => 'marine-engineering',
		'engineering'                       => 'marine-engineering',
		'marine-engineering-machining'      => 'marine-engineering',
		'marine-engineering-fabrication'    => 'marine-engineering',
		'machining'                         => 'marine-engineering',
		'fabrication'                       => 'marine-engineering',
		'engineering-machining'             => 'marine-engineering',

		// Fuel Injection
		'fuel-injection'                    => 'fuel-injection',
		'diesel-fuel-injection'             => 'fuel-injection',
		'fuel-injection-spare-parts'        => 'fuel-injection',
		'fuel-injection-calibration'        => 'fuel-injection',
		'diesel-fuel-injection-calibration' => 'fuel-injection',
		'diesel-injection'                  => 'fuel-injection',

		// Generator Servicing
		'generator-servicing'               => 'generator-servicing',
		'generator-servicing-repair'        => 'generator-servicing',
		'generator-servicing-standby'       => 'generator-servicing',
		'generator-repair'                  => 'generator-servicing',
		'generators'                        => 'generator-servicing',
		'generator'                         => 'generator-servicing',

		// Navigation Systems
		'navigation-systems'                => 'navigation-systems',
		'navigation-radar-electronics'      => 'navigation-systems',
		'navigation-vessel-traffic'         => 'navigation-systems',
		'navigation-vessel-traffic-systems' => 'navigation-systems',
		'navigation'                        => 'navigation-systems',
		'radar'                             => 'navigation-systems',
		'radar-systems'                     => 'navigation-systems',

		// Hydraulics
		'hydraulic-trading-services'        => 'hydraulic-trading-services',
		'hydraulic-services-hoses'          => 'hydraulic-trading-services',
		'hydraulic-services'                => 'hydraulic-trading-services',
		'hydraulics'                        => 'hydraulic-trading-services',
		'hydraulic'                         => 'hydraulic-trading-services',
		'hoses'                             => 'hydraulic-trading-services',
	);

	if ( isset( $aliases[ $current_slug ] ) ) {
		$service_key = $aliases[ $current_slug ];
	}
}

// 5. Intelligent Regex Keyword Search on Page Title + Slug
if ( empty( $service_key ) || ! isset( $services_data[ $service_key ] ) ) {
	$page_title = is_singular() ? get_the_title() : '';
	$haystack   = strtolower( $page_title . ' ' . $current_slug );

	if ( preg_match( '/(chandel|deck\s*store|provision|marine\s*supply)/i', $haystack ) ) {
		$service_key = 'ship-chandelling';
	} elseif ( preg_match( '/(engineer|machin|fabricat|lathe|turning)/i', $haystack ) ) {
		$service_key = 'marine-engineering';
	} elseif ( preg_match( '/(fuel|inject|diesel\s*pump|common\s*rail)/i', $haystack ) ) {
		$service_key = 'fuel-injection';
	} elseif ( preg_match( '/(generator|genset|alternator|power\s*standby)/i', $haystack ) ) {
		$service_key = 'generator-servicing';
	} elseif ( preg_match( '/(navigat|radar|vts|ais|vessel\s*traffic|radio|cctv)/i', $haystack ) ) {
		$service_key = 'navigation-systems';
	} elseif ( preg_match( '/(hydraul|hose|crimp|swag|fitting)/i', $haystack ) ) {
		$service_key = 'hydraulic-trading-services';
	}
}

// 6. Safe fallback to Hydraulics only if no keyword matched
if ( empty( $service_key ) || ! isset( $services_data[ $service_key ] ) ) {
	$service_key = 'hydraulic-trading-services';
}

$data = $services_data[ $service_key ];
?>

<main id="primary" class="site-main">

	<!-- Hero Banner -->
	<section class="page-hero" style="background-image: url('<?php echo esc_url( $assets_uri . 'hero-marine-port.jpg' ); ?>');">
		<div class="page-hero-overlay"></div>
		<div class="section-container page-hero-content">
			<span class="section-pretitle">TECHNICAL DIVISION</span>
			<h1 class="page-hero-title"><?php echo esc_html( $data['title'] ); ?></h1>
			<p class="page-hero-desc"><?php echo esc_html( $data['tagline'] ); ?></p>
		</div>
	</section>

	<!-- Main Content & Sidebar -->
	<div class="service-detail-layout" style="padding: 70px 0 90px; background: #FFFFFF;">
		<div class="section-container">
			<div class="service-detail-grid">
				
				<!-- Main Column -->
				<div class="service-main-col">
					<div class="service-featured-img-wrap">
						<img src="<?php echo esc_url( $assets_uri . $data['image'] ); ?>" alt="<?php echo esc_attr( $data['title'] ); ?>" loading="lazy">
					</div>

					<span class="section-pretitle">TECHNICAL OVERVIEW</span>
					<h2 class="section-title" style="font-size: 2rem; margin-bottom: 16px;">Scope of Operations</h2>
					<p class="section-lead" style="margin-bottom: 30px;">
						<?php echo esc_html( $data['description'] ); ?>
					</p>

					<h3 style="font-family: var(--font-heading); font-size: 1.4rem; font-weight: 700; margin-bottom: 14px; color: var(--color-charcoal);">Technical Specifications</h3>
					<table class="service-spec-table">
						<tbody>
							<?php foreach ( $data['specs'] as $label => $val ) : ?>
								<tr>
									<th><?php echo esc_html( $label ); ?></th>
									<td><?php echo esc_html( $val ); ?></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>

					<div style="background: var(--color-light-grey); border-left: 3px solid var(--color-amber); border-radius: var(--radius-sm); padding: 20px 24px; margin-top: 32px;">
						<p style="margin: 0; font-size: 1rem; color: var(--color-charcoal);">
							<strong>Emergency Requirement?</strong> Our Salwa facility duty engineer is reachable 24/7 at <a href="tel:+97466073429" style="font-weight: 700; color: var(--color-navy);">+974 6607 3429</a> for direct port dispatch.
						</p>
					</div>
				</div>

				<!-- Sidebar RFQ Form -->
				<div class="service-sidebar-col">
					<div class="service-sidebar-card">
						<span class="section-pretitle" style="font-size: 0.8rem;">FAST INQUIRY</span>
						<h3 style="font-family: var(--font-heading); font-size: 1.3rem; font-weight: 700; margin-bottom: 8px; color: var(--color-charcoal);">Request Quotation</h3>
						<p style="font-size: 0.9rem; color: var(--color-slate); margin-bottom: 20px;">
							Submit your part numbers, dimensions, or port location below for a response within 60 minutes.
						</p>

						<form id="sealand-rfq-form" class="rfq-form text-left" action="#" method="post">
							<!-- Anti-Spam Honeypot Field -->
							<div style="display:none !important;" aria-hidden="true">
								<input type="text" name="sealand_honey_check" tabindex="-1" autocomplete="off">
							</div>

							<div class="form-group">
								<label for="rfq-name">Your Full Name *</label>
								<input type="text" id="rfq-name" name="rfq_name" required placeholder="Captain / Chief Engineer / Purchaser">
							</div>

							<div class="form-group">
								<label for="rfq-company">Company / Vessel IMO *</label>
								<input type="text" id="rfq-company" name="rfq_company" required placeholder="Vessel or Company Name">
							</div>

							<div class="form-group">
								<label for="rfq-email">Email Address *</label>
								<input type="email" id="rfq-email" name="rfq_email" required placeholder="name@company.com">
							</div>

							<div class="form-group">
								<label for="rfq-phone">Phone Number *</label>
								<input type="tel" id="rfq-phone" name="rfq_phone" required placeholder="+974 ...">
							</div>

							<input type="hidden" id="rfq-service" name="rfq_service" value="<?php echo esc_attr( $data['title'] ); ?>">

							<div class="form-group">
								<label for="rfq-message">Specifications / Sizes / Port *</label>
								<textarea id="rfq-message" name="rfq_message" rows="3" required placeholder="State dimensions, IMPA code, part numbers, or vessel ETA..."></textarea>
							</div>

							<button type="submit" class="btn-amber-submit" style="width: 100%; justify-content: center;">
								Submit Inquiry &rarr;
							</button>

							<div id="rfq-status-message" class="rfq-status" style="display:none; margin-top: 14px;"></div>
						</form>

						<div style="border-top: 1px solid var(--color-border); margin-top: 24px; padding-top: 16px; font-size: 0.85rem; text-align: center; color: var(--color-slate);">
							<span>Direct Email: <a href="mailto:sales@sealandqatar.com" style="font-weight: 600; color: var(--color-navy);">sales@sealandqatar.com</a></span>
						</div>
					</div>
				</div>

			</div>
		</div>
	</div>

	<!-- Bottom Callout (Ocean Teal Palette Matched) -->
	<section class="callout-teal-banner">
		<div class="section-container">
			<div class="callout-flex" data-animate="fade-up">
				<div class="callout-text-wrap">
					<h3 class="callout-heading">Explore Our Other Marine Divisions</h3>
					<p class="callout-sub">Browse our full range of marine engineering, ship chandelling, and hydraulic services.</p>
				</div>
				<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="btn-amber-callout">
					View All Services &rarr;
				</a>
			</div>
		</div>
	</section>

</main>

<?php
get_footer();
