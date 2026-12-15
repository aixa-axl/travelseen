<?php
/**
 * TravelSeen theme functions and definitions.
 *
 * Next: install ACF Pro, enable Local JSON (acf-json/), and register
 * flexible content field groups + layout templates under templates/layouts/.
 *
 * @package TravelSeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TRAVELSEEN_VERSION', '1.0.0' );
define( 'TRAVELSEEN_DIR', get_template_directory() );
define( 'TRAVELSEEN_URI', get_template_directory_uri() );

/**
 * Theme setup.
 */
function travelseen_setup() {
	load_theme_textdomain( 'travelseen', TRAVELSEEN_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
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

	register_nav_menus(
		array(
			'header'       => __( 'Header menu', 'travelseen' ),
			'footer_col_1' => __( 'Footer column 1', 'travelseen' ),
			'footer_col_2' => __( 'Footer column 2', 'travelseen' ),
			'footer_col_3' => __( 'Footer column 3', 'travelseen' ),
			'footer_legal'  => __( 'Footer legal', 'travelseen' ),
		)
	);
}
add_action( 'after_setup_theme', 'travelseen_setup' );

/**
 * Enqueue compiled CSS and theme JS.
 */
function travelseen_enqueue_assets() {
	$css_path = TRAVELSEEN_DIR . '/assets/css/style.css';
	$js_path  = TRAVELSEEN_DIR . '/assets/js/main.js';

	wp_enqueue_style(
		'travelseen-style',
		TRAVELSEEN_URI . '/assets/css/style.css',
		array(),
		file_exists( $css_path ) ? (string) filemtime( $css_path ) : TRAVELSEEN_VERSION
	);

	wp_enqueue_script(
		'travelseen-main',
		TRAVELSEEN_URI . '/assets/js/main.js',
		array(),
		file_exists( $js_path ) ? (string) filemtime( $js_path ) : TRAVELSEEN_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'travelseen_enqueue_assets' );
