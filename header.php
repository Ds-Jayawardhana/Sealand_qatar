<?php
/**
 * The header for our theme
 *
 * @package SealandQatar
 * @version 1.3.0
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

	<!-- Calm Utility Bar -->
	<div class="top-bar">
		<div class="top-bar-container">
			<div class="top-bar-left">
				<span class="top-bar-item">
					Salwa Industrial Area, Street No. 25, Gate-02, Doha &mdash; Qatar
				</span>
				<span class="top-bar-item arabic-brand">
					ﺳﻴﺮﻓﻴﺴﺰ ﻣﺎراﻳﻦ ﻻﻧﺪ ﺳﻲ
				</span>
			</div>
			<div class="top-bar-right">
				<a href="mailto:sales@sealandqatar.com" class="top-bar-link">
					sales@sealandqatar.com
				</a>
				<a href="tel:+97466073429" class="emergency-pill-calm">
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
				</a>
			</div>

			<nav id="site-navigation" class="main-navigation">
				<button class="menu-toggle" id="menu-toggle-btn" aria-controls="primary-menu" aria-expanded="false">
					<span class="hamburger-box">
						<span class="hamburger-inner"></span>
					</span>
					<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'sealandqatar' ); ?></span>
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
								<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Services</a>
								<ul class="sub-menu">
									<li><a href="<?php echo esc_url( home_url( '/services/hydraulic-trading-services/' ) ); ?>">Hydraulic Services</a></li>
									<li><a href="<?php echo esc_url( home_url( '/services/ship-chandelling/' ) ); ?>">Ship Chandelling</a></li>
									<li><a href="<?php echo esc_url( home_url( '/services/marine-engineering/' ) ); ?>">Marine Engineering</a></li>
									<li><a href="<?php echo esc_url( home_url( '/services/fuel-injection/' ) ); ?>">Fuel Injection</a></li>
									<li><a href="<?php echo esc_url( home_url( '/services/generator-servicing/' ) ); ?>">Generator Servicing</a></li>
									<li><a href="<?php echo esc_url( home_url( '/services/navigation-systems/' ) ); ?>">Navigation & Radar</a></li>
								</ul>
							</li>
							<li><a href="<?php echo esc_url( home_url( '/products/' ) ); ?>">Products</a></li>
							<li><a href="<?php echo esc_url( home_url( '/brands/' ) ); ?>">Brands</a></li>
							<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a></li>
						</ul>
						<?php
					}
					?>
				</div>
			</nav>

			<div class="header-cta-group">
				<a href="https://wa.me/97466073429?text=Hello%20Sealand%20Qatar,%20I%20need%20assistance" target="_blank" rel="noopener noreferrer" class="btn-calm-outline">
					WhatsApp
				</a>
				<a href="<?php echo esc_url( home_url( '/#rfq' ) ); ?>" class="btn-calm-primary">
					Request RFQ
				</a>
			</div>
		</div>
	</header><!-- #masthead -->
