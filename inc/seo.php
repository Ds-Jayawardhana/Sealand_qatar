<?php
/**
 * SEO & Structured Data Engine for Sealand Qatar
 *
 * Implements:
 * 1. Disables WordPress core default sitemap (/wp-sitemap.xml)
 * 2. High-performance, custom XML Sitemap engine (/sitemap.xml) with Google Images & priority weighting
 * 3. Search Engine Robots.txt rules & directive filters
 * 4. Dynamic keyword-rich SEO titles & meta descriptions
 * 5. Open Graph, Twitter Cards, Local Geo tags (Doha, Qatar), and Favicons
 * 6. Google Core Web Vitals resource preconnects (DNS/Fonts)
 * 7. Schema.org JSON-LD Structured Data: LocalBusiness, ProfessionalService, WebSite, BreadcrumbList, and Service
 *
 * @package SealandQatar
 * @version 2.7.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * -----------------------------------------------------------------------------
 * 1. DISABLE WORDPRESS CORE DEFAULT SITEMAP
 * -----------------------------------------------------------------------------
 * Disables the generic /wp-sitemap.xml introduced in WordPress 5.5 in favor of
 * our custom, curated business sitemap.
 */
add_filter( 'wp_sitemaps_enabled', '__return_false' );

/**
 * -----------------------------------------------------------------------------
 * 2. CUSTOM XML SITEMAP ENGINE (/sitemap.xml)
 * -----------------------------------------------------------------------------
 */

/**
 * Intercept requests to /sitemap.xml and serve custom XML sitemap.
 */
function sealandqatar_sitemap_listener() {
	if ( is_admin() ) {
		return;
	}

	$request_uri = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
	$path        = trim( parse_url( $request_uri, PHP_URL_PATH ), '/' );

	if ( 'sitemap.xml' === $path || 'sitemap' === $path ) {
		sealandqatar_render_sitemap_xml();
		exit;
	}
}
add_action( 'template_redirect', 'sealandqatar_sitemap_listener', 1 );

/**
 * Generate XML content for the sitemap.
 *
 * @return string Clean XML sitemap string.
 */
function sealandqatar_generate_sitemap_xml_content() {
	$home_url   = home_url( '/' );
	$assets_uri = get_template_directory_uri() . '/assets/images/';

	// Curated page priorities, change frequencies, and Google Image representations
	$meta_lookup = array(
		'home'                       => array( 'priority' => '1.0', 'freq' => 'weekly',  'img' => 'hero-marine-port.jpg',     'img_title' => 'Sealand Marine Services Commercial Port Operations Hamad Port' ),
		'about-us'                   => array( 'priority' => '0.8', 'freq' => 'monthly', 'img' => 'facility-salwa.jpg',       'img_title' => 'Sealand Marine Services Facility Salwa Industrial Area Doha' ),
		'services'                   => array( 'priority' => '0.9', 'freq' => 'weekly',  'img' => 'hero-marine-port.jpg',     'img_title' => 'Marine and Industrial Capabilities Qatar' ),
		'hydraulic-trading-services' => array( 'priority' => '0.9', 'freq' => 'weekly',  'img' => 'service-hydraulics.jpg',   'img_title' => 'Hydraulic Hose Crimping and Trading 1/8 to 12 Inch Qatar' ),
		'ship-chandelling'           => array( 'priority' => '0.9', 'freq' => 'weekly',  'img' => 'service-chandelling.jpg',  'img_title' => 'Ship Chandelling and Marine Deck Stores IMPA ISSA Qatar' ),
		'marine-engineering'         => array( 'priority' => '0.9', 'freq' => 'weekly',  'img' => 'service-engineering.jpg',  'img_title' => 'Marine Engineering Lathe Machining and Gas Calibration Doha' ),
		'fuel-injection'             => array( 'priority' => '0.9', 'freq' => 'weekly',  'img' => 'service-fuel-injection.jpg','img_title' => 'Diesel Fuel Injection Pump Calibration and Test Bench Qatar' ),
		'generator-servicing'        => array( 'priority' => '0.9', 'freq' => 'weekly',  'img' => 'service-generators.jpg',    'img_title' => 'Marine Generator Servicing Alternator Rewinding and Standby Rental' ),
		'navigation-systems'         => array( 'priority' => '0.9', 'freq' => 'weekly',  'img' => 'service-navigation.jpg',    'img_title' => 'Marine Radar AIS Transponders and Bridge Navigation Systems' ),
		'products'                   => array( 'priority' => '0.8', 'freq' => 'weekly',  'img' => 'service-hydraulics.jpg',   'img_title' => 'Marine Products Hydraulic Hoses Fittings and Spare Parts' ),
		'brands'                     => array( 'priority' => '0.8', 'freq' => 'monthly', 'img' => 'hero-marine-port.jpg',     'img_title' => 'Authorized Marine Equipment Brands and OEM Partners' ),
		'contact'                    => array( 'priority' => '0.8', 'freq' => 'monthly', 'img' => 'facility-salwa.jpg',       'img_title' => 'Contact Sealand Marine Services Doha Qatar' ),
	);

	// Fetch all published public pages
	$pages = get_posts( array(
		'post_type'      => 'page',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
	) );

	$xml  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
	$xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"' . "\n";
	$xml .= '        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";

	$seen_urls = array();

	// 1. Homepage Entry
	$front_id    = get_option( 'page_on_front' );
	$home_mod    = $front_id ? get_post_modified_time( 'Y-m-d', false, $front_id ) : gmdate( 'Y-m-d' );
	$seen_urls[] = untrailingslashit( $home_url );
	$seen_urls[] = trailingslashit( $home_url );

	$xml .= "\t<url>\n";
	$xml .= "\t\t<loc>" . esc_url( $home_url ) . "</loc>\n";
	$xml .= "\t\t<lastmod>" . esc_html( $home_mod ) . "</lastmod>\n";
	$xml .= "\t\t<changefreq>weekly</changefreq>\n";
	$xml .= "\t\t<priority>1.0</priority>\n";
	$xml .= "\t\t<image:image>\n";
	$xml .= "\t\t\t<image:loc>" . esc_url( $assets_uri . 'hero-marine-port.jpg' ) . "</image:loc>\n";
	$xml .= "\t\t\t<image:title>" . esc_html( $meta_lookup['home']['img_title'] ) . "</image:title>\n";
	$xml .= "\t\t</image:image>\n";
	$xml .= "\t</url>\n";

	// 2. Loop through all published pages
	foreach ( $pages as $p ) {
		$perm = get_permalink( $p->ID );
		if ( in_array( $perm, $seen_urls, true ) ) {
			continue;
		}
		$seen_urls[] = $perm;

		$slug = $p->post_name;
		$info = isset( $meta_lookup[ $slug ] ) ? $meta_lookup[ $slug ] : array( 'priority' => '0.7', 'freq' => 'monthly', 'img' => '', 'img_title' => '' );

		$lastmod = get_post_modified_time( 'Y-m-d', false, $p->ID );

		$xml .= "\t<url>\n";
		$xml .= "\t\t<loc>" . esc_url( $perm ) . "</loc>\n";
		$xml .= "\t\t<lastmod>" . esc_html( $lastmod ) . "</lastmod>\n";
		$xml .= "\t\t<changefreq>" . esc_html( $info['freq'] ) . "</changefreq>\n";
		$xml .= "\t\t<priority>" . esc_html( $info['priority'] ) . "</priority>\n";

		if ( ! empty( $info['img'] ) ) {
			$xml .= "\t\t<image:image>\n";
			$xml .= "\t\t\t<image:loc>" . esc_url( $assets_uri . $info['img'] ) . "</image:loc>\n";
			$xml .= "\t\t\t<image:title>" . esc_html( $info['img_title'] ) . "</image:title>\n";
			$xml .= "\t\t</image:image>\n";
		}

		$xml .= "\t</url>\n";
	}

	$xml .= '</urlset>';

	return $xml;
}

/**
 * Output dynamic XML sitemap with correct HTTP headers.
 */
function sealandqatar_render_sitemap_xml() {
	if ( ! headers_sent() ) {
		header( 'Content-Type: application/xml; charset=utf-8' );
		header( 'X-Robots-Tag: noindex, follow', true );
		header( 'Cache-Control: public, max-age=3600' );
	}

	echo sealandqatar_generate_sitemap_xml_content();
}

/**
 * Automatically write static sitemap.xml to root directory on page updates.
 */
function sealandqatar_sync_static_sitemap_file() {
	$content = sealandqatar_generate_sitemap_xml_content();
	$file    = ABSPATH . 'sitemap.xml';

	if ( is_writable( ABSPATH ) || ( file_exists( $file ) && is_writable( $file ) ) ) {
		// Use direct write or WP_Filesystem if available
		@file_put_contents( $file, $content );
	}
}
add_action( 'save_post_page', 'sealandqatar_sync_static_sitemap_file' );

/**
 * -----------------------------------------------------------------------------
 * 3. SEARCH ENGINE ROBOTS.TXT
 * -----------------------------------------------------------------------------
 */
function sealandqatar_custom_robots_txt( $output, $public ) {
	$sitemap_url = home_url( '/sitemap.xml' );

	$robots  = "# Sealand Marine Services - Official robots.txt\n";
	$robots .= "User-agent: *\n";
	$robots .= "Allow: /\n";
	$robots .= "Disallow: /wp-admin/\n";
	$robots .= "Allow: /wp-admin/admin-ajax.php\n";
	$robots .= "Disallow: /readme.html\n";
	$robots .= "Disallow: /license.txt\n\n";
	$robots .= "Sitemap: " . esc_url( $sitemap_url ) . "\n";

	return $robots;
}
add_filter( 'robots_txt', 'sealandqatar_custom_robots_txt', 10, 2 );

/**
 * -----------------------------------------------------------------------------
 * 4. KEYWORD-OPTIMIZED TITLE FILTER
 * -----------------------------------------------------------------------------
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
		'ship-chandelling'           => 'Ship Chandelling, Marine Lubricants & Cabin Stores | Sealand Qatar',
		'marine-engineering'         => 'Boat Engine Repair, Marine Engineering & HVAC Gases | Sealand Qatar',
		'fuel-injection'             => 'Diesel Fuel Injection Pump Calibration & Testing | Sealand Qatar',
		'generator-servicing'        => 'Marine Generator Overhaul & Standby Rental | Sealand Qatar',
		'navigation-systems'         => 'Marine Radar, AIS & Navigation Electronics | Sealand Qatar',
		'products'                   => 'Marine Products, Lubricants, Refrigerant Gases & Chemicals | Sealand Qatar',
		'brands'                     => 'Authorized Marine Brands | Shell, Mobil, Castrol, Eaton, CAT | Sealand Qatar',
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
 * -----------------------------------------------------------------------------
 * 5. SEO META TAGS, OPEN GRAPH, TWITTER, FAVICONS & CORE WEB VITALS
 * -----------------------------------------------------------------------------
 */
function sealandqatar_seo_meta_tags() {
	$assets_uri = get_template_directory_uri() . '/assets/images/';
	$fav_uri    = $assets_uri . 'favicons/';
	$site_name  = 'Sealand Marine Services';

	$is_home = is_front_page() || is_home();
	$slug    = get_post_field( 'post_name', get_post() );

	$descriptions = array(
		'about-us'                   => 'Established in 2014 in Salwa Industrial Area, Doha, Sealand Marine Services brings 12+ years of maritime engineering excellence, 24/7 port dispatch, and certified workshop facilities.',
		'services'                   => 'Comprehensive marine engineering divisions in Qatar: boat engine repair, 1/8" to 12" hydraulic hose crimping, ship chandelling, marine lubricants, and refrigerant gas supply.',
		'hydraulic-trading-services' => 'Qatar hydraulic workshop specializing in 1/8" to 12" high-pressure hose crimping, stainless steel fittings, valves, flanges, and 24/7 mobile port dispatch.',
		'ship-chandelling'           => 'Ship chandelling across Qatar ports: Caltex, Shell, Castrol, Mobil marine lubricants, industrial cleaning chemicals, descalers, marine mattresses, bed linen, and IMPA/ISSA stores.',
		'marine-engineering'         => 'Certified boat engine repair in Qatar, marine diesel overhauls, HVAC refrigerant gas supply (R32, R22, R410, R404, R417), lathe machining, and structural welding in Doha.',
		'fuel-injection'             => 'Diesel injection pump calibration test benches, common-rail injector diagnostics, and genuine OEM parts for Bosch, Delphi, Denso, and Zexel in Qatar.',
		'generator-servicing'        => 'Marine prime and auxiliary diesel generator overhauls, boat engine servicing, alternator rewinding, AVR regulation, and heavy-duty rental units across Qatar.',
		'navigation-systems'         => 'Marine radar (X-band & S-band), AIS transponders, GPS, radio direction finders, and bridge consoles with authorized warranty support in Qatar.',
		'products'                   => 'Stocking distributor of marine lubricants (Shell, Mobil, Castrol, Caltex), refrigerant gases (R32, R22, R410, R404), industrial descalers, marine mattresses, and 1/8" to 12" hydraulic hoses in Doha.',
		'brands'                     => 'Authorized supplier for Shell Marine, Mobil, Castrol, Caltex, Eaton Hydraulics, Bosch Diesel, CAT, Cummins, Perkins, Yanmar, IMM, and Vitillo in Qatar.',
		'contact'                    => 'Contact Sealand Marine Services 24/7 emergency hotline +974 6607 3429 or visit our workshop at Street 25, Gate-02, Salwa Industrial Area, Doha, Qatar.',
	);

	$default_desc = 'Sealand Marine Services provides certified marine engineering, boat engine repair, marine lubricants, refrigerant gases, industrial chemicals, and 1/8" to 12" hydraulic hose crimping in Doha, Qatar.';
	$desc = ( ! $is_home && isset( $descriptions[ $slug ] ) ) ? $descriptions[ $slug ] : $default_desc;

	$current_url = $is_home ? home_url( '/' ) : get_permalink();
	$og_image    = $assets_uri . 'hero-marine-port.jpg';
	$page_title  = wp_get_document_title();
	?>
	<!-- Core Web Vitals Resource Hints (Fonts & Performance) -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link rel="dns-prefetch" href="//fonts.googleapis.com">
	<link rel="dns-prefetch" href="//fonts.gstatic.com">

	<!-- SEO & GEO Meta Tags -->
	<meta name="description" content="<?php echo esc_attr( $desc ); ?>">
	<meta name="keywords" content="boat engine repair qatar, marine lubricants qatar, shell marine oil doha, mobil marine lube oil, castrol marine lubricants, caltex delo qatar, refrigerant gas supplier qatar, r32 r22 r410 r404 r417 qatar, marine refrigerant oil doha, industrial descalers qatar, marine cleaning chemicals, heavy duty degreaser marine, tank cleaning chemicals qatar, marine mattress qatar, medicated mattress cabin stores qatar, cloth linen products marine doha, hydraulic hose crimping doha, ship chandelling qatar, marine engineering salwa, hamad port marine supplies, eaton hydraulics qatar, impa marine stores doha">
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
 * -----------------------------------------------------------------------------
 * 6. SCHEMA.ORG JSON-LD STRUCTURED DATA (Rich Snippets, Breadcrumbs & Services)
 * -----------------------------------------------------------------------------
 */
function sealandqatar_schema_json_ld() {
	$home_url   = home_url( '/' );
	$assets_uri = get_template_directory_uri() . '/assets/images/';
	$is_home    = is_front_page() || is_home();
	$slug       = get_post_field( 'post_name', get_post() );
	$curr_url   = $is_home ? $home_url : get_permalink();

	$graph = array(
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
			'image'                   => $assets_uri . 'hero-marine-port.jpg',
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
	);

	// 3. BreadcrumbList Schema for Inner Pages
	if ( ! $is_home && is_singular() ) {
		$breadcrumb_items = array(
			array(
				'@type'    => 'ListItem',
				'position' => 1,
				'name'     => 'Home',
				'item'     => $home_url,
			),
		);

		// If this is a sub-service page
		$service_slugs = array( 'hydraulic-trading-services', 'ship-chandelling', 'marine-engineering', 'fuel-injection', 'generator-servicing', 'navigation-systems' );
		if ( in_array( $slug, $service_slugs, true ) ) {
			$breadcrumb_items[] = array(
				'@type'    => 'ListItem',
				'position' => 2,
				'name'     => 'Services',
				'item'     => home_url( '/services/' ),
			);
			$breadcrumb_items[] = array(
				'@type'    => 'ListItem',
				'position' => 3,
				'name'     => get_the_title(),
				'item'     => $curr_url,
			);
		} else {
			$breadcrumb_items[] = array(
				'@type'    => 'ListItem',
				'position' => 2,
				'name'     => get_the_title(),
				'item'     => $curr_url,
			);
		}

		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'@id'             => $curr_url . '#breadcrumb',
			'itemListElement' => $breadcrumb_items,
		);

		// 4. Dedicated Service Schema for Sub-Service Detail Pages
		if ( in_array( $slug, $service_slugs, true ) ) {
			$graph[] = array(
				'@type'        => 'Service',
				'@id'          => $curr_url . '#service',
				'name'         => get_the_title(),
				'provider'     => array(
					'@id' => $home_url . '#organization',
				),
				'serviceType'  => 'Marine & Hydraulic Engineering Service',
				'areaServed'   => 'Qatar',
				'url'          => $curr_url,
			);
		}
	}

	$schema = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);

	echo "\n<!-- Schema.org JSON-LD Structured Data -->\n";
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) . "</script>\n";
}
add_action( 'wp_head', 'sealandqatar_schema_json_ld', 2 );
