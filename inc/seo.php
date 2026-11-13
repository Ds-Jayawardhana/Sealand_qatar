<?php
/**
 * SEO & Structured Data Engine for Sealand Qatar
 *
 * Implements dynamic meta titles, descriptions, Open Graph, Twitter Cards,
 * local geo tags (Doha, Qatar), favicons, and Schema.org JSON-LD structured data.
 *
 * @package SealandQatar
 * @version 2.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Filter document title parts for clean, keyword-rich SEO titles.
 *
 * @param array $title_parts Existing title parts.
 * @return array Modified title parts.
 */
function sealandqatar_seo_title( $title_parts ) {
	if ( is_front_page() || is_home() ) {
		$title_parts['title']   = 'Sealand Marine Services';
		$title_parts['tagline'] = 'Marine Engineering & Hydraulic Solutions Qatar';
		return $title_parts;
	}

	$slug = get_post_field( 'post_name', get_post() );

	$titles = array(
		'about-us'                   => 'About Us | Sealand Marine Services Doha Qatar',
		'services'                   => 'Marine & Industrial Technical Services | Sealand Qatar',
		'hydraulic-trading-services' => 'Hydraulic Hose Crimping (1/8" to 12") & Trading | Sealand Qatar',
		'ship-chandelling'           => 'Ship Chandelling & Deck Stores (IMPA/ISSA) | Sealand Qatar',
		'marine-engineering'         => 'Marine Engineering, Lathe Machining & Gas Calibration | Sealand Qatar',
		'fuel-injection'             => 'Diesel Fuel Injection Pump Calibration & Testing | Sealand Qatar',
		'generator-servicing'        => 'Marine Generator Overhaul & Standby Rental | Sealand Qatar',
		'navigation-systems'         => 'Marine Radar, AIS & Navigation Electronics | Sealand Qatar',
		'products'                   => 'Marine Products, Hydraulic Hoses & Spares | Sealand Qatar',
		'brands'                     => 'Authorized Marine Brands & OEM Partners | Sealand Qatar',
		'contact'                    => 'Contact & 24/7 Fast RFQ | Sealand Marine Services Doha',
	);

	if ( isset( $titles[ $slug ] ) ) {
		$title_parts['title'] = $titles[ $slug ];
		unset( $title_parts['site'] );
		unset( $title_parts['tagline'] );
	}

	return $title_parts;
}
add_filter( 'document_title_parts', 'sealandqatar_seo_title', 20 );

/**
 * Output SEO Meta Tags, Open Graph, Twitter Cards, and Favicons in <head>.
 */
function sealandqatar_seo_meta_tags() {
	$assets_uri = get_template_directory_uri() . '/assets/images/';
	$fav_uri    = $assets_uri . 'favicons/';
	$site_name  = 'Sealand Marine Services';

	// Determine current page details
	$is_home = is_front_page() || is_home();
	$slug    = get_post_field( 'post_name', get_post() );

	$descriptions = array(
		'about-us'                   => 'Established in Salwa Industrial Area, Doha, Sealand Marine Services provides two decades of maritime engineering excellence, 24/7 port dispatch, and certified workshop facilities.',
		'services'                   => 'Comprehensive marine engineering divisions in Qatar: 1/8" to 12" hydraulic hose crimping, ship chandelling, diesel fuel injection calibration, and generator servicing.',
		'hydraulic-trading-services' => 'Qatar hydraulic workshop specializing in 1/8" to 12" high-pressure hose crimping, stainless steel fittings, valves, flanges, and 24/7 mobile port dispatch.',
		'ship-chandelling'           => 'Complete marine deck and engine stores to IMPA and ISSA standards. Mooring ropes, anchors, safety equipment, and provisions delivered berthside across Qatar ports.',
		'marine-engineering'         => 'Precision lathe machining, milling, fixed gas detection calibration certificates, marine HVAC repairs, and certified structural welding in Doha, Qatar.',
		'fuel-injection'             => 'Diesel injection pump calibration test benches, common-rail injector diagnostics, and genuine OEM parts for Bosch, Delphi, Denso, and Zexel in Qatar.',
		'generator-servicing'        => 'Marine prime and auxiliary diesel generator overhauls, alternator rewinding, AVR regulation, and heavy-duty standby rental units across Qatar.',
		'navigation-systems'         => 'Marine radar (X-band & S-band), AIS transponders, GPS, radio direction finders, and bridge consoles with authorized warranty support in Qatar.',
		'products'                   => 'Authorized stocking distributor of hydraulic components, 1/8" to 12" hoses, IMPA/ISSA marine stores, and genuine OEM diesel spares in Salwa, Doha.',
		'brands'                     => 'Authorized distributor for Eaton, IMM Hydraulics, Vitillo, Cast S.p.A., Bosch, Delphi, Denso, Caterpillar, Cummins, Perkins, and Yanmar in Qatar.',
		'contact'                    => 'Contact Sealand Marine Services 24/7 emergency hotline +974 6607 3429 or visit our workshop at Street 25, Gate-02, Salwa Industrial Area, Doha, Qatar.',
	);

	$default_desc = 'Sealand Marine Services provides certified marine engineering, 1/8" to 12" hydraulic hose crimping, ship chandelling, diesel fuel injection calibration, and 24/7 mobile port dispatch in Doha, Qatar.';
	$desc = ( ! $is_home && isset( $descriptions[ $slug ] ) ) ? $descriptions[ $slug ] : $default_desc;

	// Canonical URL
	$current_url = $is_home ? home_url( '/' ) : get_permalink();
	$og_image    = $assets_uri . 'hero-sealand-marine.jpg';
	$page_title  = wp_get_document_title();
	?>
	<!-- SEO Meta Tags -->
	<meta name="description" content="<?php echo esc_attr( $desc ); ?>">
	<meta name="keywords" content="marine services qatar, hydraulic hose crimping doha, ship chandelling qatar, marine engineering salwa, fuel injection calibration doha, generator servicing qatar, hamad port marine supplies, eaton hydraulics qatar, impa marine stores doha">
	<link rel="canonical" href="<?php echo esc_url( $current_url ); ?>">
	<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">

	<!-- Geo Meta Tags for Doha, Qatar Local SEO -->
	<meta name="geo.region" content="QA-DA">
	<meta name="geo.placename" content="Doha, Salwa Industrial Area">
	<meta name="geo.position" content="25.2167;51.4500">
	<meta name="ICBM" content="25.2167, 51.4500">

	<!-- Open Graph Meta Tags (Facebook / LinkedIn) -->
	<meta property="og:site_name" content="<?php echo esc_attr( $site_name ); ?>">
	<meta property="og:locale" content="en_US">
	<meta property="og:type" content="<?php echo $is_home ? 'website' : 'article'; ?>">
	<meta property="og:title" content="<?php echo esc_attr( $page_title ); ?>">
	<meta property="og:description" content="<?php echo esc_attr( $desc ); ?>">
	<meta property="og:url" content="<?php echo esc_url( $current_url ); ?>">
	<meta property="og:image" content="<?php echo esc_url( $og_image ); ?>">
	<meta property="og:image:width" content="1376">
	<meta property="og:image:height" content="768">
	<meta property="og:image:alt" content="Sealand Marine Services Qatar - Commercial Port Operations">

	<!-- Twitter Cards -->
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="<?php echo esc_attr( $page_title ); ?>">
	<meta name="twitter:description" content="<?php echo esc_attr( $desc ); ?>">
	<meta name="twitter:image" content="<?php echo esc_url( $og_image ); ?>">

	<!-- Favicon & Mobile Touch Icons -->
	<link rel="icon" type="image/x-icon" href="<?php echo esc_url( $fav_uri . 'favicon.ico' ); ?>">
	<link rel="icon" type="image/png" sizes="16x16" href="<?php echo esc_url( $fav_uri . 'favicon-16x16.png' ); ?>">
	<link rel="icon" type="image/png" sizes="32x32" href="<?php echo esc_url( $fav_uri . 'favicon-32x32.png' ); ?>">
	<link rel="icon" type="image/png" sizes="48x48" href="<?php echo esc_url( $fav_uri . 'favicon-48x48.png' ); ?>">
	<link rel="apple-touch-icon" sizes="180x180" href="<?php echo esc_url( $fav_uri . 'apple-touch-icon.png' ); ?>">
	<link rel="manifest" href="<?php echo esc_url( home_url( '/site.webmanifest' ) ); ?>">
	<meta name="theme-color" content="#0A2A5E">
	<meta name="msapplication-TileColor" content="#0A2A5E">
	<?php
}
add_action( 'wp_head', 'sealandqatar_seo_meta_tags', 1 );

/**
 * Output JSON-LD Structured Data Schema (Schema.org) in <head>.
 */
function sealandqatar_schema_json_ld() {
	$home_url   = home_url( '/' );
	$assets_uri = get_template_directory_uri() . '/assets/images/';

	$schema = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			// 1. Organization & Local Marine Business
			array(
				'@type'                   => array( 'LocalBusiness', 'ProfessionalService' ),
				'@id'                     => $home_url . '#organization',
				'name'                    => 'Sealand Marine Services',
				'legalName'               => 'Sealand Marine Services W.L.L.',
				'url'                     => $home_url,
				'logo'                    => array(
					'@type'      => 'ImageObject',
					'@id'        => $home_url . '#logo',
					'url'        => $assets_uri . 'logo.png',
					'caption'    => 'Sealand Marine Services Logo',
					'inLanguage' => 'en-US',
				),
				'image'                   => $assets_uri . 'hero-sealand-marine.jpg',
				'description'             => 'Premier Qatar-based marine engineering, 1/8" to 12" hydraulic hose crimping, ship chandelling, diesel fuel injection calibration, and generator servicing in Salwa Industrial Area, Doha.',
				'telephone'               => '+97466073429',
				'email'                   => 'sales@sealandqatar.com',
				'address'                 => array(
					'@type'           => 'PostalAddress',
					'streetAddress'   => 'Street No. 25, Gate-02, Al Wakalat Street, Salwa Industrial Area',
					'addressLocality' => 'Doha',
					'addressRegion'   => 'Doha',
					'postalCode'      => 'Salwa Industrial Area',
					'addressCountry'  => 'QA',
				),
				'geo'                     => array(
					'@type'     => 'GeoCoordinates',
					'latitude'  => 25.2167,
					'longitude' => 51.4500,
				),
				'openingHoursSpecification' => array(
					array(
						'@type'     => 'OpeningHoursSpecification',
						'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ),
						'opens'     => '00:00',
						'closes'    => '23:59',
					),
				),
				'areaServed'              => array(
					'Qatar',
					'Hamad Port',
					'Ras Laffan Port',
					'Mesaieed Port',
					'Old Doha Port',
					'Al Ruwais Port',
				),
				'priceRange'              => '$$',
				'currenciesAccepted'      => 'QAR, USD',
				'paymentAccepted'         => 'Cash, Credit Card, Bank Transfer, Cheque',
			),

			// 2. WebSite Schema
			array(
				'@type'       => 'WebSite',
				'@id'         => $home_url . '#website',
				'url'         => $home_url,
				'name'        => 'Sealand Marine Services',
				'description' => 'Marine Engineering & Hydraulic Solutions Qatar',
				'publisher'   => array(
					'@id' => $home_url . '#organization',
				),
				'inLanguage'  => 'en-US',
			),
		),
	);

	echo "\n<!-- Schema.org JSON-LD Structured Data -->\n";
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) . "</script>\n";
}
add_action( 'wp_head', 'sealandqatar_schema_json_ld', 2 );
