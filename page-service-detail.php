<?php
/**
 * Template Name: Service Detail Template
 *
 * Dedicated individual service template showing real photography, specifications, and fast RFQ.
 *
 * @package SealandQatar
 * @version 2.0.0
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
		'tagline'     => 'Comprehensive One-Stop Deck, Engine, Safety Stores & Provisions in Qatar Ports',
		'image'       => 'service-chandelling.jpg',
		'description' => 'Operating across Hamad Port, Old Doha Port, Ras Laffan, and Mesaieed, Sealand provides complete ship chandelling services adhering strictly to IMPA and ISSA standards. From technical engine spares and mooring ropes to certified safety equipment and offshore provisions, we deliver directly to vessels at berth or anchorage.',
		'specs'       => array(
			'Catalog Standards'   => 'IMPA & ISSA Marine Stores Guide Catalog Items',
			'Deck & Mooring'      => 'Mooring Ropes, Steel Wire Ropes, Anchor Chains, Wharf Ladders, Pilot Ladders',
			'Safety Materials'    => 'Life Rafts, Lifebuoys, Immersion Suits, Firefighting Equipment, Gas Detectors',
			'Engine Stores'       => 'Marine Valves, Gaskets, Packings, Lubricants, Cutting Tools, Welding Electrodes',
			'Provisions & Cabin'  => 'Fresh, Frozen, Dry Provisions, Bonded Stores & Cleaning Consumables',
			'Port Coverage'       => 'Hamad Port, Old Doha Port, Ras Laffan Port, Mesaieed Port, Al Ruwais',
		),
	),
	'marine-engineering' => array(
		'title'       => 'Marine Engineering & Fabrication',
		'tagline'     => 'Gas Detection Calibration, Marine A/C Surveys, Lathe Machining & Metal Fabrication',
		'image'       => 'service-engineering.jpg',
		'description' => 'Our engineering team delivers certified mechanical repairs, precision machining, and instrumentation calibration. With our Salwa machine shop and mobile response engineers, we handle on-board gas detection system calibration, marine refrigeration/air conditioning repairs, custom structural fabrication, and turning works.',
		'specs'       => array(
			'Gas Detection'       => 'Installation, Sensor Replacement, Testing & Multi-Gas Calibration Certificates',
			'Marine A/C & HVAC'   => 'Ventilation Surveys, Compressor Overhauls, HFC Conversions & Refrigeration Leak Checks',
			'Machine Shop'        => 'Lathe Turning, Shaft Straightening, Milling, Boring & Flange Facing',
			'Metal Fabrication'   => 'Structural Steel, Aluminum, Stainless Steel Welding (MIG, TIG, Plasma Cutting)',
			'Mobilization'        => 'Engineers deployed directly to vessels, docksides, and offshore facilities across Qatar',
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

// Fallback to Hydraulics if slug not matched
$data = isset( $services_data[ $current_slug ] ) ? $services_data[ $current_slug ] : $services_data['hydraulic-trading-services'];
?>

<main id="primary" class="site-main">

	<!-- Hero Header -->
	<div class="service-detail-hero text-center">
		<div class="section-container">
			<span class="section-label-calm" style="color:#94A3B8;">Division &bull; Qatar Operations</span>
			<h1 class="hero-title-calm" style="font-size:2.2rem; margin-bottom:8px;"><?php echo esc_html( $data['title'] ); ?></h1>
			<p class="hero-sub-calm" style="margin-bottom:0; max-width:680px;">
				<?php echo esc_html( $data['tagline'] ); ?>
			</p>
		</div>
	</div>

	<!-- Main Content & Sidebar -->
	<div class="service-detail-layout">
		<div class="section-container">
			<div class="service-detail-grid">
				
				<!-- Main Column -->
				<div class="service-main-col">
					<div class="service-feature-image-box">
						<img src="<?php echo esc_url( $assets_uri . $data['image'] ); ?>" alt="<?php echo esc_attr( $data['title'] ); ?>">
					</div>

					<h2 style="font-size:1.45rem; margin-bottom:12px;">Technical Overview</h2>
					<p style="font-size:0.95rem; line-height:1.7; color:var(--color-text-body); margin-bottom:24px;">
						<?php echo esc_html( $data['description'] ); ?>
					</p>

					<h3 style="font-size:1.2rem; margin-bottom:10px;">Capabilities &amp; Specifications</h3>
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

					<div style="background:var(--color-bg-light); border:1px solid var(--color-border); border-radius:var(--radius-md); padding:18px 20px; margin-top:28px;">
						<p style="margin:0; font-size:0.875rem;">
							<strong>Urgent requirement?</strong> Our Salwa facility duty engineer is reachable 24/7 at <a href="tel:+97466073429" style="font-weight:600;">+974 6607 3429</a> or via <a href="https://wa.me/97466073429" target="_blank" rel="noopener noreferrer" style="font-weight:600;">WhatsApp</a>.
						</p>
					</div>
				</div>

				<!-- Sidebar RFQ Form -->
				<div class="service-sidebar-col">
					<div class="service-sidebar-card">
						<h3 style="font-size:1.15rem; margin-bottom:6px;">Inquire for this Division</h3>
						<p style="font-size:0.825rem; color:var(--color-text-light); margin-bottom:18px;">
							Submit your part numbers, dimensions, or port location below.
						</p>

						<form id="sealand-rfq-form" class="rfq-form-calm text-left" action="#" method="post">
							<div class="field-item" style="margin-bottom:12px;">
								<label for="rfq-name">Your Full Name *</label>
								<input type="text" id="rfq-name" name="rfq_name" required placeholder="Captain / Chief Eng / Purchaser">
							</div>

							<div class="field-item" style="margin-bottom:12px;">
								<label for="rfq-company">Company / Vessel IMO *</label>
								<input type="text" id="rfq-company" name="rfq_company" required placeholder="Vessel or Company">
							</div>

							<div class="field-item" style="margin-bottom:12px;">
								<label for="rfq-phone">Phone / WhatsApp *</label>
								<input type="tel" id="rfq-phone" name="rfq_phone" required placeholder="+974 ...">
							</div>

							<input type="hidden" id="rfq-service" name="rfq_service" value="<?php echo esc_attr( $data['title'] ); ?>">

							<div class="field-item" style="margin-bottom:18px;">
								<label for="rfq-message">Specifications / Sizes / Port *</label>
								<textarea id="rfq-message" name="rfq_message" rows="3" required placeholder="State dimensions, IMPA code, part numbers, or vessel ETA..."></textarea>
							</div>

							<button type="submit" class="btn-amber-submit" style="width:100%; justify-content:center;">
								Submit Inquiry &rarr;
							</button>

							<div id="rfq-status-message" class="rfq-status-calm" style="display:none; margin-top:12px;"></div>
						</form>

						<div style="border-top:1px solid var(--color-border); margin-top:20px; padding-top:14px; font-size:0.8rem; text-align:center;">
							<span>Workshop Direct: <a href="mailto:sales@sealandqatar.com" style="font-weight:500;">sales@sealandqatar.com</a></span>
						</div>
					</div>
				</div>

			</div>
		</div>
	</div>

</main><!-- #primary -->

<?php
get_footer();
