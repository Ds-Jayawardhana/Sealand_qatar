<?php
/**
 * The header for our theme
 *
 * @package SealandQatar
 * @version 2.4.0
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'sealandqatar' ); ?></a>

	<!-- Top Utility Bar (Deep Navy #0A2A5E) -->
	<div class="top-bar">
		<div class="top-bar-container">
			<div class="top-bar-left">
				<span class="top-bar-item">
					<svg class="top-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/><circle cx="12" cy="9" r="2.5"/></svg>
					Street 25, Gate-02, Salwa Industrial Area, Doha, Qatar
				</span>
			</div>
			<div class="top-bar-right">
				<a href="mailto:sales@sealandqatar.com" class="top-bar-link">
					<svg class="top-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
					sales@sealandqatar.com
				</a>
				<a href="tel:+97466073429" class="top-bar-emergency">
					<span class="live-dot"></span>
					24/7 Duty: +974 6607 3429
				</a>
			</div>
		</div>
	</div>

	<!-- Main Site Header -->
	<header id="masthead" class="site-header">
		<div class="header-container">
			<div class="site-branding">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="custom-logo-link" rel="home">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.png' ); ?>" alt="Sealand Marine Services Qatar" class="custom-logo">
					<span class="brand-name-text">Sealand Marine Services</span>
				</a>
			</div>

			<nav id="site-navigation" class="main-navigation">
				<button class="menu-toggle" id="menu-toggle-btn" aria-controls="primary-menu" aria-expanded="false" aria-label="Toggle Navigation">
					<span class="hamburger-box">
						<span class="hamburger-inner"></span>
					</span>
				</button>
				<div class="nav-wrapper" id="nav-wrapper">
					<ul id="primary-menu" class="nav-menu">
						<li class="<?php echo is_front_page() ? 'current-menu-item' : ''; ?>">
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
						</li>
						<li class="<?php echo is_page( 'about-us' ) ? 'current-menu-item' : ''; ?>">
							<a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">About Us</a>
						</li>

						<!-- Services Mega Menu Parent -->
						<li class="menu-item-has-children mega-menu-parent <?php echo ( is_page( 'services' ) || is_page( 'hydraulic-trading-services' ) || is_page( 'ship-chandelling' ) || is_page( 'marine-engineering' ) || is_page( 'fuel-injection' ) || is_page( 'generator-servicing' ) || is_page( 'navigation-systems' ) ) ? 'current-menu-item' : ''; ?>">
							<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="mega-trigger-link">
								<span>Services</span>
								<span class="mega-arrow">&#9662;</span>
							</a>
							
							<!-- Mega Dropdown Panel (Categorized Vertical Columns + Featured Visual Card) -->
							<div class="mega-dropdown-panel">
								<div class="mega-dropdown-grid">
									
									<!-- Column 1: Workshop & Engineering -->
									<div class="mega-menu-col">
										<span class="mega-col-title">WORKSHOP &amp; ENGINEERING</span>
										<div class="mega-vertical-list">
											<a href="<?php echo esc_url( home_url( '/services/hydraulic-trading-services/' ) ); ?>" class="mega-item-link is-hovered" data-img="<?php echo esc_url( get_template_directory_uri() . '/assets/images/service-hydraulics.jpg' ); ?>" data-title="Hydraulic Services &amp; Hoses" data-badge="CORE DIVISION">
												<span class="mega-item-name">Hydraulic Services &amp; Hoses</span>
												<span class="mega-item-tag">1/8" – 12"</span>
											</a>
											<a href="<?php echo esc_url( home_url( '/services/marine-engineering/' ) ); ?>" class="mega-item-link" data-img="<?php echo esc_url( get_template_directory_uri() . '/assets/images/service-engineering.jpg' ); ?>" data-title="Marine Engineering &amp; Machining" data-badge="CORE DIVISION">
												<span class="mega-item-name">Marine Engineering &amp; Machining</span>
											</a>
											<a href="<?php echo esc_url( home_url( '/services/fuel-injection/' ) ); ?>" class="mega-item-link" data-img="<?php echo esc_url( get_template_directory_uri() . '/assets/images/service-fuel-injection.jpg' ); ?>" data-title="Diesel Fuel Injection Calibration" data-badge="CORE DIVISION">
												<span class="mega-item-name">Diesel Fuel Injection Calibration</span>
											</a>
										</div>
									</div>

									<!-- Column 2: Fleet & Specialized Systems -->
									<div class="mega-menu-col">
										<span class="mega-col-title">FLEET &amp; PORT SYSTEMS</span>
										<div class="mega-vertical-list">
											<a href="<?php echo esc_url( home_url( '/services/ship-chandelling/' ) ); ?>" class="mega-item-link" data-img="<?php echo esc_url( get_template_directory_uri() . '/assets/images/service-chandelling.jpg' ); ?>" data-title="Ship Chandelling &amp; Deck Stores" data-badge="CORE DIVISION">
												<span class="mega-item-name">Ship Chandelling &amp; Deck Stores</span>
												<span class="mega-item-tag">IMPA/ISSA</span>
											</a>
											<a href="<?php echo esc_url( home_url( '/services/generator-servicing/' ) ); ?>" class="mega-item-link" data-img="<?php echo esc_url( get_template_directory_uri() . '/assets/images/service-generators.jpg' ); ?>" data-title="Generator Servicing &amp; Standby" data-badge="CORE DIVISION">
												<span class="mega-item-name">Generator Servicing &amp; Standby</span>
											</a>
											<a href="<?php echo esc_url( home_url( '/services/navigation-systems/' ) ); ?>" class="mega-item-link" data-img="<?php echo esc_url( get_template_directory_uri() . '/assets/images/service-navigation.jpg' ); ?>" data-title="Navigation Radar &amp; Electronics" data-badge="CORE DIVISION">
												<span class="mega-item-name">Navigation Radar &amp; Electronics</span>
											</a>
											<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="mega-view-all-btn">
												View All 6 Core Divisions &rarr;
											</a>
										</div>
									</div>

									<!-- Column 3: Dynamic Visual Card (Changes per hovered service, description removed) -->
									<div class="mega-featured-col">
										<div class="mega-featured-card">
											<div class="mega-card-img-wrap">
												<img id="mega-dynamic-img" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/service-hydraulics.jpg' ); ?>" alt="Sealand Marine Services Division">
											</div>
											<div class="mega-card-overlay"></div>
											<div class="mega-card-body">
												<span class="mega-card-badge" id="mega-dynamic-badge">CORE DIVISION</span>
												<h4 class="mega-card-title" id="mega-dynamic-title">Hydraulic Services &amp; Hoses</h4>
												<a href="<?php echo esc_url( home_url( '/services/hydraulic-trading-services/' ) ); ?>" class="mega-card-link" id="mega-dynamic-link">
													Explore Division &rarr;
												</a>
											</div>
										</div>
									</div>

								</div>
							</div>
						</li>

						<li class="<?php echo is_page( 'products' ) ? 'current-menu-item' : ''; ?>">
							<a href="<?php echo esc_url( home_url( '/products/' ) ); ?>">Products</a>
						</li>
						<li class="<?php echo is_page( 'brands' ) ? 'current-menu-item' : ''; ?>">
							<a href="<?php echo esc_url( home_url( '/brands/' ) ); ?>">Brands</a>
						</li>
						<li class="<?php echo is_page( 'contact' ) ? 'current-menu-item' : ''; ?>">
							<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a>
						</li>
					</ul>
				</div>
			</nav>

			<div class="header-cta-group">
				<a href="<?php echo esc_url( home_url( '/#rfq' ) ); ?>" class="btn-amber-cta">
					<span>Get a Quote</span>
				</a>
			</div>
		</div>
	</header><!-- #masthead -->
