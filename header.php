<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package SealandQatar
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

	<!-- Top Info & Emergency Bar -->
	<div class="top-bar">
		<div class="top-bar-container">
			<div class="top-bar-left">
				<span class="top-bar-item">
					<svg class="top-icon" viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 0 1 0-5 2.5 2.5 0 0 1 0 5z"/></svg>
					Street No. 25, Gate-02, Salwa Industrial Area, Doha — Qatar
				</span>
				<span class="top-bar-item arabic-brand">
					ﺳﻴﺮﻓﻴﺴﺰ ﻣﺎراﻳﻦ ﻻﻧﺪ ﺳﻲ
				</span>
			</div>
			<div class="top-bar-right">
				<a href="mailto:sales@sealandqatar.com" class="top-bar-link">
					<svg class="top-icon" viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
					sales@sealandqatar.com
				</a>
				<a href="tel:+97466073429" class="top-bar-link emergency-badge">
					<span class="pulse-dot"></span>
					24/7 Hotline: +974 6607 3429
				</a>
			</div>
		</div>
	</div>

	<!-- Main Site Header -->
	<header id="masthead" class="site-header">
		<div class="header-container">
			<div class="site-branding">
				<?php
				$custom_logo_id = get_theme_mod( 'custom_logo' );
				$logo_path = get_template_directory_uri() . '/assets/images/logo.png';
				if ( $custom_logo_id ) :
					the_custom_logo();
				else :
				?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="custom-logo-link" rel="home">
						<img src="<?php echo esc_url( $logo_path ); ?>" alt="Sealand Marine Services Qatar" class="custom-logo" onerror="this.style.display='none'; document.getElementById('text-logo-fallback').style.display='block';">
					</a>
					<div id="text-logo-fallback" style="display:none;">
						<span class="site-title-text"><span class="brand-blue">SEA</span>LAND <span class="brand-gold">QATAR</span></span>
						<span class="site-subtitle-text">Marine & Industrial Services</span>
					</div>
				<?php endif; ?>
			</div><!-- .site-branding -->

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
							<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="active">Home</a></li>
							<li><a href="<?php echo esc_url( home_url( '/#about' ) ); ?>">About Us</a></li>
							<li><a href="<?php echo esc_url( home_url( '/#services' ) ); ?>">Core Services</a></li>
							<li><a href="<?php echo esc_url( home_url( '/#brands' ) ); ?>">Brands</a></li>
							<li><a href="<?php echo esc_url( home_url( '/#why-us' ) ); ?>">Why Sealand</a></li>
							<li><a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Contact & RFQ</a></li>
						</ul>
						<?php
					}
					?>
				</div>
			</nav><!-- #site-navigation -->

			<div class="header-cta-group">
				<a href="https://wa.me/97466073429?text=Hello%20Sealand%20Qatar,%20I%20need%20assistance" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp-header" title="Chat on WhatsApp">
					<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
					<span>WhatsApp</span>
				</a>
				<a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="btn btn-primary-header">
					<span>Request RFQ</span>
				</a>
			</div>
		</div>
	</header><!-- #masthead -->
