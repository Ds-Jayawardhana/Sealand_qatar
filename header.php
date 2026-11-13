<?php
/**
 * The header for our theme
 *
 * @package SealandQatar
 * @version 2.0.0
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
				<span class="top-bar-divider">&bull;</span>
				<span class="top-bar-item arabic-brand" dir="rtl">
					سيرفيسز ماراين لاند سي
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

	<!-- Main Site Header (White Background, Almarai Nav, Amber CTA Button) -->
	<header id="masthead" class="site-header">
		<div class="header-container">
			<div class="site-branding">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="custom-logo-link" rel="home">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.png' ); ?>" alt="Sealand Marine Services Qatar" class="custom-logo">
				</a>
			</div>

			<nav id="site-navigation" class="main-navigation">
				<button class="menu-toggle" id="menu-toggle-btn" aria-controls="primary-menu" aria-expanded="false" aria-label="Toggle Navigation">
					<span class="hamburger-box">
						<span class="hamburger-inner"></span>
					</span>
				</button>
				<div class="nav-wrapper" id="nav-wrapper">
					<?php
					if ( has_nav_menu( 'menu-1' ) ) {
						wp_nav_menu(
							array(
								'theme_location' => 'menu-1',
								'menu_id'        => 'primary-menu',
								'container'      => false,
								'menu_class'     => 'nav-menu',
							)
						);
					} else {
						?>
						<ul id="primary-menu" class="nav-menu">
							<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
							<li><a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">About Us</a></li>
							<li class="menu-item-has-children">
								<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Services <span class="arrow-down">&#9662;</span></a>
								<ul class="sub-menu">
									<li><a href="<?php echo esc_url( home_url( '/services/hydraulic-trading-services/' ) ); ?>">Hydraulic Services &amp; Hoses</a></li>
									<li><a href="<?php echo esc_url( home_url( '/services/ship-chandelling/' ) ); ?>">Ship Chandelling &amp; Stores</a></li>
									<li><a href="<?php echo esc_url( home_url( '/services/marine-engineering/' ) ); ?>">Marine Engineering &amp; Fabrication</a></li>
									<li><a href="<?php echo esc_url( home_url( '/services/fuel-injection/' ) ); ?>">Fuel Injection &amp; Calibration</a></li>
									<li><a href="<?php echo esc_url( home_url( '/services/generator-servicing/' ) ); ?>">Generator Servicing &amp; Rental</a></li>
									<li><a href="<?php echo esc_url( home_url( '/services/navigation-systems/' ) ); ?>">Navigation &amp; Radar Electronics</a></li>
								</ul>
							</li>
							<li><a href="<?php echo esc_url( home_url( '/products/' ) ); ?>">Products</a></li>
							<li><a href="<?php echo esc_url( home_url( '/brands/' ) ); ?>">Authorized Brands</a></li>
							<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact &amp; RFQ</a></li>
						</ul>
						<?php
					}
					?>
				</div>
			</nav>

			<div class="header-cta-group">
				<a href="https://wa.me/97466073429?text=Hello%20Sealand%20Qatar,%20I%20need%20vessel%20technical%20assistance" target="_blank" rel="noopener noreferrer" class="btn-whatsapp-header" title="Chat on WhatsApp">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12.031 2c-5.509 0-9.986 4.477-9.986 9.986 0 1.761.458 3.477 1.328 4.996L2 22l5.161-1.353a9.92 9.92 0 0 0 4.87 1.258h.004c5.508 0 9.986-4.477 9.986-9.986 0-5.51-4.478-9.987-9.99-9.987zm0 18.307h-.003a8.27 8.27 0 0 1-4.218-1.157l-.303-.18-3.136.822.837-3.056-.197-.314a8.273 8.273 0 0 1-1.272-4.436c0-4.57 3.719-8.289 8.293-8.289 4.574 0 8.291 3.719 8.291 8.289 0 4.57-3.717 8.288-8.29 8.288zm4.542-6.202c-.249-.125-1.472-.727-1.7-.81-.228-.083-.394-.125-.56.125-.166.249-.644.81-.789.977-.145.166-.29.187-.539.062s-1.05-.387-2.001-1.235c-.74-.66-1.24-1.475-1.385-1.724-.145-.249-.015-.384.11-.508.112-.112.249-.29.373-.436.124-.145.166-.249.249-.415.083-.166.042-.311-.021-.436-.062-.124-.56-1.349-.768-1.848-.202-.486-.407-.42-.56-.428l-.478-.008c-.166 0-.436.062-.664.311s-.871.851-.871 2.075c0 1.224.892 2.407 1.016 2.573.125.166 1.756 2.682 4.254 3.762.594.257 1.058.41 1.42.525.597.19 1.14.163 1.569.099.479-.072 1.472-.602 1.68-1.183.207-.581.207-1.079.145-1.183-.062-.104-.228-.166-.477-.291z"/></svg>
					<span>WhatsApp</span>
				</a>
				<a href="<?php echo esc_url( home_url( '/#rfq' ) ); ?>" class="btn-amber-cta">
					<span>REQUEST RFQ</span>
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
				</a>
			</div>
		</div>
	</header><!-- #masthead -->
