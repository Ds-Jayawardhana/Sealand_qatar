<?php
/**
 * SealandQatar functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package SealandQatar
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Theme version - bumped systematically with each release.
	define( '_S_VERSION', '2.6.1' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function sealandqatar_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on SealandQatar, use a find and replace
		* to change 'sealandqatar' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'sealandqatar', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'sealandqatar' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'sealandqatar_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	/**
	 * Sealand Qatar Official Finalized Brand Color Palette (Image 4 Specification)
	 */
	add_theme_support(
		'editor-color-palette',
		array(
			array(
				'name'  => esc_html__( 'Deep Navy Blue', 'sealandqatar' ),
				'slug'  => 'deep-navy',
				'color' => '#0A2A5E',
			),
			array(
				'name'  => esc_html__( 'Ocean Teal', 'sealandqatar' ),
				'slug'  => 'ocean-teal',
				'color' => '#0F9B8E',
			),
			array(
				'name'  => esc_html__( 'Sky Blue', 'sealandqatar' ),
				'slug'  => 'sky-blue',
				'color' => '#2E8BC0',
			),
			array(
				'name'  => esc_html__( 'White', 'sealandqatar' ),
				'slug'  => 'white',
				'color' => '#FFFFFF',
			),
			array(
				'name'  => esc_html__( 'Light Grey', 'sealandqatar' ),
				'slug'  => 'light-grey',
				'color' => '#F2F4F7',
			),
			array(
				'name'  => esc_html__( 'Amber (CTA Only)', 'sealandqatar' ),
				'slug'  => 'amber-cta',
				'color' => '#E8871E',
			),
			array(
				'name'  => esc_html__( 'Charcoal', 'sealandqatar' ),
				'slug'  => 'charcoal',
				'color' => '#1C1C1C',
			),
			array(
				'name'  => esc_html__( 'Slate', 'sealandqatar' ),
				'slug'  => 'slate',
				'color' => '#5A6572',
			),
		)
	);
}
add_action( 'after_setup_theme', 'sealandqatar_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function sealandqatar_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'sealandqatar_content_width', 640 );
}
add_action( 'after_setup_theme', 'sealandqatar_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function sealandqatar_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'sealandqatar' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'sealandqatar' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'sealandqatar_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function sealandqatar_scripts() {
	// Official Brand Typography: Almarai (Headings & Titles) + Lato (Body & Descriptions)
	wp_enqueue_style( 'sealandqatar-google-fonts', 'https://fonts.googleapis.com/css2?family=Almarai:wght@300;400;700;800&family=Lato:ital,wght@0,300;0,400;0,700;0,900;1,300;1,400;1,700&display=swap', array(), null );

	// Underscores core theme stylesheet
	wp_enqueue_style( 'sealandqatar-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_style_add_data( 'sealandqatar-style', 'rtl', 'replace' );

	// Sealand Qatar Custom Branding & Components CSS
	wp_enqueue_style( 'sealandqatar-custom', get_template_directory_uri() . '/assets/css/custom.css', array( 'sealandqatar-style' ), _S_VERSION );

	// Underscores navigation script
	wp_enqueue_script( 'sealandqatar-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true );

	// Sealand Qatar Main Interactive Script
	wp_enqueue_script( 'sealandqatar-main', get_template_directory_uri() . '/assets/js/main.js', array(), _S_VERSION, true );

	// Localize AJAX parameters for RFQ form submissions
	wp_localize_script(
		'sealandqatar-main',
		'sealand_ajax',
		array(
			'ajax_url' => admin_url( 'admin-ajax.php' ),
			'nonce'    => wp_create_nonce( 'sealand_rfq_nonce' ),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'sealandqatar_scripts' );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

/**
 * SEO, Meta Tags, Favicons & Schema.org JSON-LD Structured Data Engine.
 */
require get_template_directory() . '/inc/seo.php';

/**
 * Service Division Selector Meta Box.
 */
require get_template_directory() . '/inc/service-meta.php';

/**
 * RFQ & Contact Form AJAX Email Handler & Lead Storage.
 */
require get_template_directory() . '/inc/rfq-handler.php';


