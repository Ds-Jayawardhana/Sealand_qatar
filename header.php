<?php
/**
 * The header for our theme
 *
 * @package SealandQatar
 * @version 2.3.0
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
									<li><a href="<?php echo esc_url( home_url( '/services/hydraulic-trading-services/' ) ); ?>">Hydraulic Services</a></li>
									<li><a href="<?php echo esc_url( home_url( '/services/ship-chandelling/' ) ); ?>">Ship Chandelling</a></li>
									<li><a href="<?php echo esc_url( home_url( '/services/marine-engineering/' ) ); ?>">Marine Engineering</a></li>
									<li><a href="<?php echo esc_url( home_url( '/services/fuel-injection/' ) ); ?>">Fuel Injection</a></li>
									<li><a href="<?php echo esc_url( home_url( '/services/generator-servicing/' ) ); ?>">Generator Servicing</a></li>
									<li><a href="<?php echo esc_url( home_url( '/services/navigation-systems/' ) ); ?>">Navigation Systems</a></li>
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
				<a href="<?php echo esc_url( home_url( '/#rfq' ) ); ?>" class="btn-amber-cta">
					<span>Get a Quote</span>
				</a>
			</div>
		</div>
	</header><!-- #masthead -->
