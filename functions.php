<?php
/**
 * TravelSeen theme functions and definitions.
 *
 * Next: register flexible content `page_sections` + layout templates under templates/layouts/.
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

/**
 * Keep ACF field groups in the theme so deploys do not drop them.
 */
add_filter(
	'acf/settings/save_json',
	function () {
		return TRAVELSEEN_DIR . '/acf-json';
	}
);

add_filter(
	'acf/settings/load_json',
	function ( $paths ) {
		$paths[] = TRAVELSEEN_DIR . '/acf-json';
		return $paths;
	}
);

/**
 * Header & Footer options page. Field group location uses menu slug header-footer.
 */
function travelseen_register_acf_options_page() {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}

	acf_add_options_page(
		array(
			'page_title' => __( 'Header & Footer', 'travelseen' ),
			'menu_title' => __( 'Header & Footer', 'travelseen' ),
			'menu_slug'  => 'header-footer',
			'capability' => 'edit_theme_options',
			'redirect'   => false,
			'position'   => 59,
		)
	);
}
add_action( 'acf/init', 'travelseen_register_acf_options_page' );

/**
 * URL for an ACF image field.
 *
 * @param int|array|false $image Image field value.
 * @param string          $size  Image size.
 * @return string
 */
function travelseen_image_url( $image, $size = 'full' ) {
	if ( is_numeric( $image ) ) {
		$url = wp_get_attachment_image_url( (int) $image, $size );
		return $url ? $url : '';
	}

	if ( is_array( $image ) ) {
		if ( 'full' !== $size && ! empty( $image['sizes'][ $size ] ) ) {
			return $image['sizes'][ $size ];
		}
		if ( ! empty( $image['url'] ) ) {
			return $image['url'];
		}
		if ( ! empty( $image['ID'] ) ) {
			$url = wp_get_attachment_image_url( (int) $image['ID'], $size );
			return $url ? $url : '';
		}
	}

	return '';
}

/**
 * Alt text for an ACF image field.
 *
 * @param int|array|false $image Image field value.
 * @return string
 */
function travelseen_image_alt( $image ) {
	if ( is_array( $image ) && ! empty( $image['alt'] ) ) {
		return $image['alt'];
	}

	return get_bloginfo( 'name' );
}

/**
 * Print site logo from options, or site name text.
 *
 * @param int|array|false $image Image field value.
 * @param string          $class CSS classes for the image.
 */
function travelseen_the_logo( $image, $class = 'h-8 w-auto' ) {
	$url = travelseen_image_url( $image );
	if ( $url ) {
		printf(
			'<img src="%s" alt="%s" class="%s" />',
			esc_url( $url ),
			esc_attr( travelseen_image_alt( $image ) ),
			esc_attr( $class )
		);
		return;
	}

	echo esc_html( get_bloginfo( 'name' ) );
}

/**
 * Print an ACF link field.
 *
 * @param array|false $link  Link field value.
 * @param string      $class CSS classes.
 */
function travelseen_the_link( $link, $class = '' ) {
	if ( empty( $link['url'] ) ) {
		return;
	}

	$title  = ! empty( $link['title'] ) ? $link['title'] : $link['url'];
	$target = ! empty( $link['target'] ) ? $link['target'] : '';
	$rel    = '_blank' === $target ? 'noopener noreferrer' : '';
	?>
	<a
		href="<?php echo esc_url( $link['url'] ); ?>"
		class="<?php echo esc_attr( $class ); ?>"
		<?php echo $target ? ' target="' . esc_attr( $target ) . '"' : ''; ?>
		<?php echo $rel ? ' rel="' . esc_attr( $rel ) . '"' : ''; ?>
	><?php echo esc_html( $title ); ?></a>
	<?php
}

/**
 * Print a list of ACF link rows. Returns true when at least one link printed.
 *
 * @param array|false $rows  Repeater rows with a link sub field.
 * @param string      $class List class.
 * @return bool
 */
function travelseen_the_link_rows( $rows, $class ) {
	if ( ! is_array( $rows ) || ! $rows ) {
		return false;
	}

	$printed = false;
	ob_start();
	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( $rows as $row ) {
		$link = isset( $row['link'] ) ? $row['link'] : null;
		if ( empty( $link['url'] ) ) {
			continue;
		}
		$printed = true;
		echo '<li>';
		travelseen_the_link( $link, 'text-inherit no-underline hover:underline' );
		echo '</li>';
	}
	echo '</ul>';
	$html = ob_get_clean();

	if ( ! $printed ) {
		return false;
	}

	echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	return true;
}

/**
 * Print a theme menu when one is assigned.
 *
 * @param string $location Theme location.
 * @param string $class    Menu class.
 */
function travelseen_the_menu( $location, $class ) {
	if ( ! has_nav_menu( $location ) ) {
		return;
	}

	wp_nav_menu(
		array(
			'theme_location' => $location,
			'container'      => false,
			'menu_class'     => $class,
			'fallback_cb'    => false,
			'depth'          => 1,
		)
	);
}

/**
 * Print header nav from ACF options, or the Header menu location.
 *
 * @param string $class Menu class.
 */
function travelseen_the_header_nav( $class ) {
	$rows = function_exists( 'get_field' ) ? get_field( 'header_nav_links', 'option' ) : array();

	if ( is_array( $rows ) && $rows ) {
		if ( travelseen_the_link_rows( $rows, $class ) ) {
			return;
		}
	}

	travelseen_the_menu( 'header', $class );
}
