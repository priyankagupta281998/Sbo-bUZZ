<?php
/**
 * SBO Buzz Child Theme â€” Premium Agency Redesign
 * Preserves brand, content, Elementor, CF7, Yoast, and existing URLs.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SBOBUZZ_CHILD_VERSION', '2.0.0' );

/**
 * Enqueue parent + child + premium redesign assets.
 */
function sbobuzz_child_enqueue_assets() {
	// Parent theme stylesheet (Child Theme Config style handle preserved).
	wp_enqueue_style(
		'chld_thm_cfg_parent',
		get_template_directory_uri() . '/style.css',
		array(),
		wp_get_theme( get_template() )->get( 'Version' )
	);

	wp_enqueue_style(
		'sbobuzz-style',
		get_stylesheet_uri(),
		array( 'chld_thm_cfg_parent' ),
		SBOBUZZ_CHILD_VERSION
	);

	wp_enqueue_style(
		'sbobuzz-premium',
		get_stylesheet_directory_uri() . '/css/premium-redesign.css',
		array( 'sbobuzz-style' ),
		SBOBUZZ_CHILD_VERSION
	);

	wp_enqueue_style(
		'sbobuzz-chrome',
		get_stylesheet_directory_uri() . '/css/chrome-fancy.css',
		array( 'sbobuzz-premium' ),
		SBOBUZZ_CHILD_VERSION
	);

	wp_enqueue_style(
		'sbobuzz-header-dense',
		get_stylesheet_directory_uri() . '/css/header-dense.css',
		array( 'sbobuzz-chrome' ),
		SBOBUZZ_CHILD_VERSION
	);

	wp_enqueue_style(
		'sbobuzz-blog-fancy',
		get_stylesheet_directory_uri() . '/css/blog-fancy.css',
		array( 'sbobuzz-header-dense' ),
		SBOBUZZ_CHILD_VERSION
	);

	wp_enqueue_script(
		'sbobuzz-navigation',
		get_template_directory_uri() . '/js/navigation.js',
		array(),
		wp_get_theme( get_template() )->get( 'Version' ),
		true
	);

	wp_enqueue_script(
		'sbobuzz-premium',
		get_stylesheet_directory_uri() . '/js/premium.js',
		array(),
		SBOBUZZ_CHILD_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'sbobuzz_child_enqueue_assets', 20 );

/**
 * Body class for redesign scoping and sticky header offset.
 */
function sbobuzz_child_body_classes( $classes ) {
	$classes[] = 'sbo-premium';
	return $classes;
}
add_filter( 'body_class', 'sbobuzz_child_body_classes' );

/**
 * Theme supports (safe if parent already declares).
 */
function sbobuzz_child_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 87,
		'width'       => 285,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );

	register_nav_menus( array(
		'menu-1'       => __( 'Primary', 'sbobuzz' ),
		'footer-menu'  => __( 'Footer', 'sbobuzz' ),
	) );
}
add_action( 'after_setup_theme', 'sbobuzz_child_setup' );

/**
 * Fallback footer links matching the live site menu.
 */
function sbobuzz_child_footer_fallback() {
	$items = array(
		home_url( '/' )                  => 'Home',
		home_url( '/terms-of-service/' ) => 'Terms of Service',
		home_url( '/privacy-policy-2/' ) => 'Privacy Policy',
		home_url( '/contact-us/' )       => 'Contact Us',
		home_url( '/site-map/' )         => 'Site Map',
	);
	echo '<div class="menu-footermenu-container"><ul id="footer-menu">';
	foreach ( $items as $url => $label ) {
		printf(
			'<li class="menu-item"><a href="%s">%s</a></li>',
			esc_url( $url ),
			esc_html( $label )
		);
	}
	echo '</ul></div>';
}

