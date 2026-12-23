<?php
/**
 * TravelSeen theme functions and definitions.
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
	add_image_size( 'travelseen-card', 800, 1000, true );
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
 * Enqueue fonts, compiled CSS, and theme JS.
 */
function travelseen_enqueue_assets() {
	$css_path = TRAVELSEEN_DIR . '/assets/css/style.css';
	$js_path  = TRAVELSEEN_DIR . '/assets/js/main.js';

	wp_enqueue_style(
		'travelseen-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'travelseen-style',
		TRAVELSEEN_URI . '/assets/css/style.css',
		array( 'travelseen-fonts' ),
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
 * Heading italic text. The field is already italic, so wrapping asterisks are removed.
 *
 * @param mixed $text Heading italic field value.
 * @return string
 */
function travelseen_heading_emphasis( $text ) {
	$text = is_string( $text ) ? trim( $text ) : '';
	if ( preg_match( '/^\*(.+)\*$/s', $text, $matches ) ) {
		$text = trim( $matches[1] );
	}
	return $text;
}

/**
 * Print site logo from options, theme SVG fallback, or site name text.
 *
 * @param int|array|false $image Image field value.
 * @param string          $class CSS classes for the image.
 * @param string          $size  desktop|mobile|footer logo asset when no ACF image.
 */
function travelseen_the_logo( $image, $class = 'h-8 w-auto', $size = 'desktop' ) {
	$url = travelseen_image_url( $image );
	if ( ! $url ) {
		$files = array(
			'mobile'  => 'logo-travelseen-sm.svg',
			'footer'  => 'logo-travelseen-footer.svg',
			'desktop' => 'logo-travelseen.svg',
		);
		$file = isset( $files[ $size ] ) ? $files[ $size ] : $files['desktop'];
		$url  = TRAVELSEEN_URI . '/assets/images/' . $file;
	}

	printf(
		'<img src="%s" alt="%s" class="%s" />',
		esc_url( $url ),
		esc_attr( travelseen_image_alt( $image ) ),
		esc_attr( $class )
	);
}

/**
 * Social rows from Header & Footer options.
 *
 * @return array
 */
function travelseen_social_links() {
	$rows = function_exists( 'get_field' ) ? get_field( 'header_social', 'option' ) : array();
	if ( is_array( $rows ) && $rows ) {
		return $rows;
	}

	return array(
		array(
			'label' => 'Instagram',
			'url'   => '',
		),
		array(
			'label' => 'TikTok',
			'url'   => '',
		),
		array(
			'label' => 'Facebook',
			'url'   => '',
		),
		array(
			'label' => 'LinkedIn',
			'url'   => '',
		),
	);
}

/**
 * Theme icon path for a social network label.
 *
 * @param string $label Network name.
 * @return string
 */
function travelseen_social_icon_uri( $label ) {
	$map = array(
		'instagram' => 'instagram.svg',
		'tiktok'    => 'tiktok.svg',
		'facebook'  => 'facebook.svg',
		'linkedin'  => 'linkedin.svg',
	);
	$key = strtolower( trim( (string) $label ) );

	if ( ! isset( $map[ $key ] ) ) {
		return '';
	}

	return TRAVELSEEN_URI . '/assets/images/icons/' . $map[ $key ];
}

/**
 * Print social icon row.
 *
 * @param string $class List class.
 * @param int    $size  Icon size in px.
 */
function travelseen_the_social_icons( $class = 'm-0 flex list-none items-center gap-3 p-0', $size = 16 ) {
	$links = travelseen_social_links();
	$size  = max( 1, (int) $size );

	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( $links as $item ) {
		$label = isset( $item['label'] ) ? $item['label'] : '';
		$url   = isset( $item['url'] ) ? $item['url'] : '';
		$icon  = travelseen_social_icon_uri( $label );

		if ( ! $icon ) {
			continue;
		}

		$img = sprintf(
			'<img src="%s" alt="" width="%d" height="%d" class="block" style="width:%dpx;height:%dpx" />',
			esc_url( $icon ),
			$size,
			$size,
			$size,
			$size
		);

		echo '<li>';
		if ( $url ) {
			printf(
				'<a href="%s" class="block" target="_blank" rel="noopener noreferrer">%s<span class="sr-only">%s</span></a>',
				esc_url( $url ),
				$img, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				esc_html( $label )
			);
		} else {
			echo $img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '</li>';
	}
	echo '</ul>';
}

/**
 * Whether the site-wide Subscribe popup is enabled in options.
 *
 * @return bool
 */
function travelseen_subscribe_popup_enabled() {
	if ( ! function_exists( 'get_field' ) ) {
		return false;
	}
	$value = get_field( 'subscribe_popup_enabled', 'option' );
	// Unsaved options: match ACF default (On).
	if ( null === $value ) {
		return true;
	}
	return (bool) $value;
}

/**
 * Default CreateSend / Reach embed for the Subscribe popup (Figma field layout).
 * First + Last sync into hidden cm-name; email + Subscribe are joined in JS.
 *
 * @return string
 */
function travelseen_subscribe_popup_default_crm_embed() {
	return '<div><div><form class="js-cm-form" id="subForm" action="https://www.createsend.com/t/subscribeerror?description=" method="post" data-id="A61C50BEC994754B1D79C5819EC1255C84AB4FB833FBA234F116E9E48BE43C1D971C0186341FB561C6EEA5F22BB50FD41FDEFA72C4D7EBE6344742581FACE8F0"><div><div><label for="fieldFirstName">First name</label><input id="fieldFirstName" type="text" maxlength="200" data-ts-cm-first="1" placeholder="Your first name" autocomplete="given-name"></div><div><label for="fieldLastName">Last name</label><input id="fieldLastName" type="text" maxlength="200" data-ts-cm-last="1" placeholder="Your last name" autocomplete="family-name"></div><input id="fieldName" type="text" maxlength="200" name="cm-name" data-ts-cm-hidden-name="1" hidden aria-hidden="true" tabindex="-1"><div><label for="fieldEmail">Email address</label><input autocomplete="email" class="js-cm-email-input qa-input-email" id="fieldEmail" maxlength="200" name="cm-tdjutil-tdjutil" required type="email" placeholder="Your email address"></div></div><button type="submit">Subscribe</button></form></div></div><script type="text/javascript" src="https://js.createsend1.com/javascript/copypastesubscribeformlogic.js"></script>';
}

/**
 * Print the Subscribe button from options, or a default label.
 * Opens the Subscribe popup when enabled; otherwise uses the link field URL.
 *
 * @param array|false $button Link field.
 * @param string      $class  Button classes.
 */
function travelseen_the_subscribe_button( $button, $class = 'ts-subscribe-btn' ) {
	$mail  = TRAVELSEEN_URI . '/assets/images/icons/mail.svg';
	$icon  = sprintf(
		'<img src="%s" alt="" width="20" height="20" class="block size-5" />',
		esc_url( $mail )
	);
	$title = ! empty( $button['title'] ) ? $button['title'] : __( 'Subscribe', 'travelseen' );

	if ( travelseen_subscribe_popup_enabled() ) {
		?>
		<button
			type="button"
			class="<?php echo esc_attr( $class ); ?>"
			data-subscribe-open
			aria-haspopup="dialog"
			aria-controls="ts-subscribe-popup"
		>
			<?php echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span><?php echo esc_html( $title ); ?></span>
		</button>
		<?php
		return;
	}

	if ( ! empty( $button['url'] ) ) {
		$target = ! empty( $button['target'] ) ? $button['target'] : '';
		$rel    = '_blank' === $target ? 'noopener noreferrer' : '';
		?>
		<a
			href="<?php echo esc_url( $button['url'] ); ?>"
			class="<?php echo esc_attr( $class ); ?>"
			<?php echo $target ? ' target="' . esc_attr( $target ) . '"' : ''; ?>
			<?php echo $rel ? ' rel="' . esc_attr( $rel ) . '"' : ''; ?>
		>
			<?php echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span><?php echo esc_html( $title ); ?></span>
		</a>
		<?php
		return;
	}
	?>
	<span class="<?php echo esc_attr( $class ); ?>">
		<?php echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<span><?php echo esc_html( $title ); ?></span>
	</span>
	<?php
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
 * @param array|false $rows       Repeater rows with a link sub field.
 * @param string      $class      List class.
 * @param string      $link_class Anchor class.
 * @return bool
 */
function travelseen_the_link_rows( $rows, $class, $link_class = 'text-inherit no-underline hover:underline' ) {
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
		travelseen_the_link( $link, $link_class );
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
 * @param string $class      Menu / list class.
 * @param string $link_class Anchor class for ACF rows.
 */
function travelseen_the_header_nav( $class, $link_class = 'ts-nav-link-desktop' ) {
	$rows = function_exists( 'get_field' ) ? get_field( 'header_nav_links', 'option' ) : array();

	if ( is_array( $rows ) && $rows ) {
		if ( travelseen_the_link_rows( $rows, $class, $link_class ) ) {
			return;
		}
	}

	travelseen_the_menu(
		'header',
		$class . ' [&>li>a]:font-sans [&>li>a]:text-sm [&>li>a]:font-semibold [&>li>a]:uppercase [&>li>a]:leading-tight [&>li>a]:text-inherit [&>li>a]:no-underline [&>li>a]:hover:underline [&>li>a]:focus-visible:underline'
	);
}

/**
 * Print a footer nav column from ACF links or a menu location.
 *
 * @param string      $heading     Column heading.
 * @param array|false $rows        ACF link rows.
 * @param string      $location    Theme menu location fallback.
 * @param string      $list_class  List classes.
 * @param string      $heading_class Heading classes.
 */
function travelseen_the_footer_column( $heading, $rows, $location, $list_class, $heading_class = 'font-display text-[23px] leading-none text-white xl:text-4xl' ) {
	$fallback_heading = $heading ? $heading : $location;
	?>
	<nav class="flex w-full flex-col gap-4 xl:w-[180px] xl:gap-10" aria-label="<?php echo esc_attr( $fallback_heading ); ?>">
		<?php if ( $heading ) : ?>
			<p class="<?php echo esc_attr( $heading_class ); ?>"><?php echo esc_html( $heading ); ?></p>
		<?php endif; ?>
		<?php
		if ( ! travelseen_the_link_rows( $rows, $list_class, 'ts-footer-link' ) ) {
			travelseen_the_menu(
				$location,
				$list_class . ' [&>li>a]:ts-footer-link'
			);
		}
		?>
	</nav>
	<?php
}

/**
 * Trust badge image URL from ACF or theme asset.
 *
 * @param int|array|false $image   ACF image.
 * @param string          $fallback Filename in assets/images/.
 * @return string
 */
function travelseen_trust_logo_url( $image, $fallback ) {
	$url = travelseen_image_url( $image );
	if ( $url ) {
		return $url;
	}

	return TRAVELSEEN_URI . '/assets/images/' . ltrim( $fallback, '/' );
}

/**
 * First page-section layout slug, or an empty string.
 *
 * @return string
 */
function travelseen_first_page_layout() {
	if ( ! is_singular() || ! function_exists( 'get_field' ) ) {
		return '';
	}

	$sections = get_field( 'page_sections' );
	if ( empty( $sections[0]['acf_fc_layout'] ) ) {
		return '';
	}

	return (string) $sections[0]['acf_fc_layout'];
}

/**
 * Header colour, overlay, and gradient for the current view.
 *
 * White / dark follows the Figma navigation types. Gradient is the navy fade
 * on the white transparent nav, and is not used on every white header.
 *
 * @return array{
 *   desk_overlay: bool,
 *   mob_overlay: bool,
 *   desk_type: string,
 *   mob_type: string,
 *   desk_gradient: bool,
 *   mob_gradient: bool,
 *   desk_solid: string,
 *   mob_solid: string
 * }
 */
function travelseen_header_nav_style() {
	$style = array(
		'desk_overlay'  => false,
		'mob_overlay'   => false,
		'desk_type'     => 'white',
		'mob_type'      => 'white',
		'desk_gradient' => false,
		'mob_gradient'  => false,
		'desk_solid'    => 'primary',
		'mob_solid'     => 'primary',
	);

	$overlay_white = static function ( $gradient_desk, $gradient_mob ) use ( $style ) {
		$style['desk_overlay']  = true;
		$style['mob_overlay']   = true;
		$style['desk_gradient'] = (bool) $gradient_desk;
		$style['mob_gradient']  = (bool) $gradient_mob;
		return $style;
	};

	if ( is_front_page() ) {
		return $overlay_white( true, true );
	}

	if ( is_singular( 'post' ) && has_post_thumbnail( get_queried_object_id() ) ) {
		$is_been_seen = function_exists( 'travelseen_post_has_been_seen' ) && travelseen_post_has_been_seen( get_queried_object_id() );
		// Been & Seen articles use the gradient on both breakpoints. Standard articles use it on desktop only.
		return $overlay_white( true, $is_been_seen );
	}

	$layout = travelseen_first_page_layout();

	if ( in_array( $layout, array( 'hero', 'jenside_hero' ), true ) ) {
		return $overlay_white( true, true );
	}

	if ( 'been_seen_hero' === $layout ) {
		$style['desk_overlay'] = true;
		$style['mob_type']     = 'dark';
		$style['mob_solid']    = 'white';
		return $style;
	}

	if ( 'meet_author' === $layout ) {
		$style['desk_overlay'] = true;
		$style['mob_overlay']  = true;
		$style['desk_type']    = 'dark';
		$style['mob_type']     = 'dark';
		return $style;
	}

	if ( 'work_with_us_hero' === $layout ) {
		// Work with us and Contact stay white with no mobile gradient. Category landings use the fade on both.
		$plain_mobile = is_page( array( 'work-with-us', 'contact-us' ) );
		return $overlay_white( true, ! $plain_mobile );
	}

	return $style;
}

/**
 * True when the header should sit over a dark/photo hero on either breakpoint.
 *
 * @return bool
 */
function travelseen_header_overlays_hero() {
	$style = travelseen_header_nav_style();

	return ! empty( $style['desk_overlay'] ) || ! empty( $style['mob_overlay'] );
}

/**
 * Whether a formatted inline link leaves this site.
 *
 * Relative links, mailto links and tel links stay on the current page.
 *
 * @param string $url Sanitized URL.
 * @return bool
 */
function travelseen_inline_link_leaves_site( $url ) {
	$url = (string) $url;
	if ( '' === $url || preg_match( '/^(mailto:|tel:)/i', $url ) ) {
		return false;
	}

	$host = wp_parse_url( $url, PHP_URL_HOST );
	if ( ! is_string( $host ) || '' === $host ) {
		return false;
	}

	$site_host = wp_parse_url( home_url(), PHP_URL_HOST );
	return is_string( $site_host ) && '' !== $site_host && strtolower( $host ) !== strtolower( $site_host );
}

/**
 * Render inline *italic*, **bold**, and [label](url) markers as safe HTML.
 *
 * Links are pulled out first so asterisks inside a label still format.
 * Process **bold** before *italic* so bold is not treated as italic.
 *
 * @param string $text Raw text.
 * @return string Safe HTML.
 */
function travelseen_format_inline( $text ) {
	$text = (string) $text;
	if ( '' === $text ) {
		return '';
	}

	$links = array();
	$text  = preg_replace_callback(
		'/\[([^\[\]]+)\]\(([^)\s]+)\)/',
		static function ( $matches ) use ( &$links ) {
			$key           = '%%TSLINK' . count( $links ) . '%%';
			$links[ $key ] = array( $matches[1], $matches[2] );
			return $key;
		},
		$text
	);

	$parts  = preg_split( '/(\*\*[^*]+\*\*|\*[^*]+\*)/', (string) $text, -1, PREG_SPLIT_DELIM_CAPTURE );
	$output = '';

	foreach ( (array) $parts as $part ) {
		if ( '' === $part ) {
			continue;
		}
		if ( preg_match( '/^\*\*([^*]+)\*\*$/', $part, $matches ) ) {
			$output .= '<strong>' . esc_html( $matches[1] ) . '</strong>';
			continue;
		}
		if ( preg_match( '/^\*([^*]+)\*$/', $part, $matches ) ) {
			$output .= '<em class="italic">' . esc_html( $matches[1] ) . '</em>';
			continue;
		}
		$output .= esc_html( $part );
	}

	foreach ( $links as $key => $link ) {
		$url   = esc_url( $link[1] );
		$label = travelseen_format_inline( $link[0] );
		$attrs = travelseen_inline_link_leaves_site( $url ) ? ' target="_blank" rel="noopener noreferrer"' : '';
		$html  = '' !== $url ? '<a href="' . $url . '"' . $attrs . '>' . $label . '</a>' : $label;
		$output = str_replace( $key, $html, $output );
	}

	return $output;
}

/**
 * Render post titles with *emphasis* segments as italic IvyOra.
 * Also supports **bold** (same rules as travelseen_format_inline).
 *
 * @param string $title Raw post title.
 * @return string Safe HTML.
 */
function travelseen_format_title( $title ) {
	return travelseen_format_inline( $title );
}

/**
 * Whether a category term is “Latest from Jen”.
 *
 * @param WP_Term|object|string $term Term object, slug, or name.
 * @return bool
 */
function travelseen_is_latest_from_jen_term( $term ) {
	$slug = '';
	$name = '';

	if ( $term instanceof WP_Term || ( is_object( $term ) && isset( $term->slug ) ) ) {
		$slug = (string) $term->slug;
		$name = isset( $term->name ) ? (string) $term->name : '';
	} elseif ( is_string( $term ) ) {
		$slug = $term;
		$name = $term;
	}

	$haystack = strtolower( trim( $slug . ' ' . $name ) );
	$haystack = html_entity_decode( $haystack, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	if ( '' === $haystack ) {
		return false;
	}

	// Matches "Latest from Jen", latest-from-jen, latest_from_jen, etc.
	if ( preg_match( '/latest[\s_\-]*from[\s_\-]*jen/', $haystack ) ) {
		return true;
	}

	// Exact "Jen" category slug or name.
	$slug_l = strtolower( trim( $slug ) );
	$name_l = strtolower( trim( $name ) );

	return ( 'jen' === $slug_l || 'jen' === $name_l );
}

/**
 * Term IDs for “Latest from Jen” categories.
 *
 * @return int[]
 */
function travelseen_latest_from_jen_term_ids() {
	static $ids = null;
	if ( null !== $ids ) {
		return $ids;
	}

	$ids   = array();
	$terms = get_terms(
		array(
			'taxonomy'   => 'category',
			'hide_empty' => false,
		)
	);

	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		$ids = array();
		return $ids;
	}

	foreach ( $terms as $term ) {
		if ( travelseen_is_latest_from_jen_term( $term ) ) {
			$ids[] = (int) $term->term_id;
		}
	}

	return $ids;
}

/**
 * Whether a post is in Latest from Jen (Jenside Track only).
 *
 * @param int $post_id Post ID.
 * @return bool
 */
function travelseen_post_has_latest_from_jen( $post_id ) {
	$post_id = (int) $post_id;
	if ( $post_id <= 0 ) {
		return false;
	}

	$jen_ids = travelseen_latest_from_jen_term_ids();
	if ( ! $jen_ids ) {
		return false;
	}

	return has_term( $jen_ids, 'category', $post_id );
}

/**
 * Whether every term ID is a Latest from Jen category (Jenside queries).
 *
 * @param array $term_ids Term IDs.
 * @return bool
 */
function travelseen_term_ids_are_latest_from_jen( $term_ids ) {
	$term_ids = array_values( array_filter( array_map( 'intval', (array) $term_ids ) ) );
	$jen_ids  = travelseen_latest_from_jen_term_ids();
	if ( ! $term_ids || ! $jen_ids ) {
		return false;
	}

	foreach ( $term_ids as $term_id ) {
		if ( ! in_array( (int) $term_id, $jen_ids, true ) ) {
			return false;
		}
	}

	return true;
}

/**
 * Add tax_query so Latest from Jen posts are excluded (non-Jenside listings).
 *
 * @param array $args WP_Query args.
 * @return array
 */
function travelseen_query_args_exclude_latest_from_jen( $args ) {
	$jen_ids = travelseen_latest_from_jen_term_ids();
	if ( ! $jen_ids ) {
		return $args;
	}

	$clause = array(
		'taxonomy' => 'category',
		'field'    => 'term_id',
		'terms'    => $jen_ids,
		'operator' => 'NOT IN',
	);

	if ( empty( $args['tax_query'] ) || ! is_array( $args['tax_query'] ) ) {
		$args['tax_query'] = array( $clause );
		return $args;
	}

	$tax_query = $args['tax_query'];
	unset( $tax_query['relation'] );
	$clauses = array_values( $tax_query );

	$args['tax_query'] = array_merge(
		array( 'relation' => 'AND' ),
		$clauses,
		array( $clause )
	);

	return $args;
}

/**
 * Term IDs for Been & Seen categories (and matching children by name/slug).
 *
 * @return int[]
 */
function travelseen_been_seen_term_ids() {
	static $ids = null;
	if ( null !== $ids ) {
		return $ids;
	}

	$ids   = array();
	$terms = get_terms(
		array(
			'taxonomy'   => 'category',
			'hide_empty' => false,
		)
	);

	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		$ids = array();
		return $ids;
	}

	foreach ( $terms as $term ) {
		if ( ! ( $term instanceof WP_Term ) ) {
			continue;
		}
		if ( travelseen_is_been_seen_term( $term ) ) {
			$ids[] = (int) $term->term_id;
			continue;
		}
		$ancestors = get_ancestors( (int) $term->term_id, 'category' );
		foreach ( $ancestors as $ancestor_id ) {
			$ancestor = get_term( (int) $ancestor_id, 'category' );
			if ( travelseen_is_been_seen_term( $ancestor ) ) {
				$ids[] = (int) $term->term_id;
				break;
			}
		}
	}

	$ids = array_values( array_unique( array_map( 'intval', $ids ) ) );
	return $ids;
}

/**
 * Add tax_query so Been & Seen posts are excluded.
 *
 * @param array $args WP_Query args.
 * @return array
 */
function travelseen_query_args_exclude_been_seen( $args ) {
	$bs_ids = travelseen_been_seen_term_ids();
	if ( ! $bs_ids ) {
		return $args;
	}

	$clause = array(
		'taxonomy' => 'category',
		'field'    => 'term_id',
		'terms'    => $bs_ids,
		'operator' => 'NOT IN',
	);

	if ( empty( $args['tax_query'] ) || ! is_array( $args['tax_query'] ) ) {
		$args['tax_query'] = array( $clause );
		return $args;
	}

	$tax_query = $args['tax_query'];
	unset( $tax_query['relation'] );
	$clauses = array_values( $tax_query );

	$args['tax_query'] = array_merge(
		array( 'relation' => 'AND' ),
		$clauses,
		array( $clause )
	);

	return $args;
}

/**
 * Remember a post already featured higher on this page.
 *
 * @param int|WP_Post $post Post ID or object.
 */
function travelseen_remember_featured_post( $post ) {
	$post_id = ( $post instanceof WP_Post ) ? (int) $post->ID : (int) $post;
	if ( $post_id <= 0 ) {
		return;
	}

	$ids = travelseen_featured_post_ids();
	if ( ! in_array( $post_id, $ids, true ) ) {
		$GLOBALS['travelseen_featured_post_ids'][] = $post_id;
	}
}

/**
 * Post IDs already featured on this request.
 *
 * @return int[]
 */
function travelseen_featured_post_ids() {
	if ( empty( $GLOBALS['travelseen_featured_post_ids'] ) || ! is_array( $GLOBALS['travelseen_featured_post_ids'] ) ) {
		$GLOBALS['travelseen_featured_post_ids'] = array();
	}

	return array_values( array_unique( array_map( 'intval', $GLOBALS['travelseen_featured_post_ids'] ) ) );
}

/**
 * Drop posts that were already featured higher on the page.
 *
 * @param WP_Post[] $posts Posts.
 * @return WP_Post[]
 */
function travelseen_posts_without_featured( $posts ) {
	$ids = travelseen_featured_post_ids();
	if ( ! $ids || ! is_array( $posts ) ) {
		return is_array( $posts ) ? $posts : array();
	}

	$filtered = array();
	foreach ( $posts as $post ) {
		if ( ! ( $post instanceof WP_Post ) ) {
			continue;
		}
		if ( in_array( (int) $post->ID, $ids, true ) ) {
			continue;
		}
		$filtered[] = $post;
	}

	return $filtered;
}

/**
 * Exclude posts already featured higher on the page from a WP_Query.
 *
 * @param array $args WP_Query args.
 * @return array
 */
function travelseen_query_args_exclude_featured( $args ) {
	$ids = travelseen_featured_post_ids();
	if ( ! $ids ) {
		return $args;
	}

	$existing = array();
	if ( ! empty( $args['post__not_in'] ) ) {
		$existing = array_map( 'intval', (array) $args['post__not_in'] );
	}

	$args['post__not_in'] = array_values( array_unique( array_merge( $existing, $ids ) ) );

	return $args;
}

/**
 * Posts layout cards on the regular article template.
 *
 * Always returns exactly $count posts when enough exist.
 * With no category filter: any category except Jenside / Been & Seen.
 * With categories selected: filter to those terms (exact count still required).
 * Excludes the current article. Manual relationship picks win, then backfill.
 *
 * @param array|null $selected Selected WP_Post objects / IDs from ACF.
 * @param int        $count    How many cards to show.
 * @param array      $term_ids Optional category term IDs.
 * @return WP_Post[]
 */
function travelseen_article_posts_layout_posts( $selected, $count = 4, $term_ids = array() ) {
	$count    = max( 1, (int) $count );
	$term_ids = array_values( array_filter( array_map( 'intval', (array) $term_ids ) ) );
	$exclude  = array();
	$current  = is_singular( 'post' ) ? (int) get_queried_object_id() : 0;
	if ( $current > 0 ) {
		$exclude[] = $current;
	}

	$posts = array();
	$seen  = array();

	if ( is_array( $selected ) && $selected ) {
		foreach ( $selected as $item ) {
			$post = null;
			if ( $item instanceof WP_Post ) {
				$post = $item;
			} elseif ( is_numeric( $item ) ) {
				$post = get_post( (int) $item );
			}
			if ( ! ( $post instanceof WP_Post ) || 'publish' !== $post->post_status ) {
				continue;
			}
			if ( in_array( (int) $post->ID, $exclude, true ) ) {
				continue;
			}
			// Manual picks: still skip Jenside / Been & Seen when no category filter.
			if ( ! $term_ids ) {
				if ( travelseen_post_has_latest_from_jen( $post->ID ) || travelseen_post_has_been_seen( $post->ID ) ) {
					continue;
				}
			}
			if ( isset( $seen[ $post->ID ] ) ) {
				continue;
			}
			$seen[ (int) $post->ID ] = true;
			$posts[]                 = $post;
			if ( count( $posts ) >= $count ) {
				return $posts;
			}
		}
	}

	$needed = $count - count( $posts );
	if ( $needed <= 0 ) {
		return $posts;
	}

	$query_args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $needed,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'orderby'             => 'date',
		'order'               => 'DESC',
	);

	$not_in = array_merge( $exclude, array_map( 'intval', array_keys( $seen ) ) );
	if ( $not_in ) {
		$query_args['post__not_in'] = array_values( array_unique( $not_in ) );
	}

	$query_args = travelseen_query_args_exclude_featured( $query_args );

	if ( $term_ids ) {
		$query_args['category__in'] = $term_ids;
		// Don't strip Jen/Been & Seen when the editor explicitly chose those categories.
		if ( ! travelseen_term_ids_are_latest_from_jen( $term_ids ) ) {
			$query_args = travelseen_query_args_exclude_latest_from_jen( $query_args );
		}
	} else {
		$query_args = travelseen_query_args_exclude_latest_from_jen( $query_args );
		$query_args = travelseen_query_args_exclude_been_seen( $query_args );
	}

	$query = new WP_Query( $query_args );
	if ( ! empty( $query->posts ) ) {
		foreach ( $query->posts as $post ) {
			if ( ! ( $post instanceof WP_Post ) || isset( $seen[ $post->ID ] ) ) {
				continue;
			}
			$seen[ (int) $post->ID ] = true;
			$posts[]                 = $post;
			if ( count( $posts ) >= $count ) {
				break;
			}
		}
	}

	return $posts;
}

/**
 * Drop Latest from Jen posts from a list (pinned/relationship picks).
 *
 * @param WP_Post[] $posts Posts.
 * @return WP_Post[]
 */
function travelseen_posts_without_latest_from_jen( $posts ) {
	if ( ! is_array( $posts ) || ! $posts ) {
		return array();
	}

	$filtered = array();
	foreach ( $posts as $post ) {
		if ( ! ( $post instanceof WP_Post ) ) {
			continue;
		}
		if ( travelseen_post_has_latest_from_jen( $post->ID ) ) {
			continue;
		}
		$filtered[] = $post;
	}

	return $filtered;
}

/**
 * Drop Been & Seen posts from a list (pinned/relationship picks).
 *
 * @param WP_Post[] $posts Posts.
 * @return WP_Post[]
 */
function travelseen_posts_without_been_seen( $posts ) {
	if ( ! is_array( $posts ) || ! $posts ) {
		return array();
	}

	$filtered = array();
	foreach ( $posts as $post ) {
		if ( ! ( $post instanceof WP_Post ) ) {
			continue;
		}
		if ( travelseen_post_has_been_seen( $post->ID ) ) {
			continue;
		}
		$filtered[] = $post;
	}

	return $filtered;
}

/**
 * Category that the current listing “belongs” to (archive or landing page).
 *
 * @return WP_Term|null
 */
function travelseen_current_listing_category() {
	static $cached = false;
	static $term   = null;

	if ( false !== $cached ) {
		return $term;
	}
	$cached = true;

	if ( is_category() ) {
		$queried = get_queried_object();
		if ( $queried instanceof WP_Term && 'category' === $queried->taxonomy ) {
			$term = $queried;
			return $term;
		}
	}

	if ( ! is_page() ) {
		return null;
	}

	$page_id   = (int) get_queried_object_id();
	$page_slug = (string) get_post_field( 'post_name', $page_id );
	if ( $page_id <= 0 ) {
		return null;
	}

	$terms = get_terms(
		array(
			'taxonomy'   => 'category',
			'hide_empty' => false,
		)
	);
	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return null;
	}

	foreach ( $terms as $candidate ) {
		if ( ! ( $candidate instanceof WP_Term ) ) {
			continue;
		}
		$landing = travelseen_get_category_landing_page( $candidate );
		if ( $landing instanceof WP_Post && (int) $landing->ID === $page_id ) {
			$term = $candidate;
			return $term;
		}
		if ( $page_slug && ( sanitize_title( $candidate->slug ) === $page_slug || sanitize_title( $candidate->name ) === $page_slug ) ) {
			$term = $candidate;
			return $term;
		}
	}

	return null;
}

/**
 * Whether a category is the listing term or sits under it.
 *
 * @param WP_Term          $term     Post category.
 * @param WP_Term|int|null $priority Listing category.
 * @return bool
 */
function travelseen_category_matches_listing( $term, $priority ) {
	if ( ! ( $term instanceof WP_Term ) ) {
		return false;
	}
	if ( $priority instanceof WP_Term ) {
		$priority_id = (int) $priority->term_id;
	} else {
		$priority_id = (int) $priority;
	}
	if ( $priority_id <= 0 ) {
		return false;
	}
	if ( (int) $term->term_id === $priority_id ) {
		return true;
	}

	$ancestors = get_ancestors( (int) $term->term_id, 'category' );
	return in_array( $priority_id, array_map( 'intval', $ancestors ), true );
}

/**
 * Topic items for a post (name + optional archive URL).
 *
 * Order: listing category (when viewing that category) → Jen → other categories → tags.
 * Categories include a term archive URL; tags do not.
 *
 * @param int               $post_id            Post ID.
 * @param int               $limit              Max items (0 = all). Cards use 3.
 * @param bool              $exclude_been_seen  When true, omit the Been & Seen category.
 * @param WP_Term|int|null  $priority_term      Category to list first (category pages).
 * @return array<int, array{name: string, url: string, taxonomy: string}>
 */
function travelseen_post_topic_items( $post_id = 0, $limit = 0, $exclude_been_seen = false, $priority_term = null ) {
	$post_id = (int) $post_id;
	$limit   = max( 0, (int) $limit );
	$seen    = array();
	$items   = array();

	$add = static function ( $term ) use ( &$seen, &$items, $exclude_been_seen ) {
		if ( ! ( $term instanceof WP_Term ) ) {
			return;
		}
		if ( 'category' === $term->taxonomy ) {
			if ( 1 === (int) $term->term_id ) {
				return; // Uncategorized.
			}
			if ( $exclude_been_seen && travelseen_is_been_seen_term( $term ) ) {
				return;
			}
		}

		// Shorten “Latest from Jen” to “Jen” in topic lines.
		$display = travelseen_is_latest_from_jen_term( $term ) ? 'Jen' : $term->name;
		$key     = strtolower( trim( $display ) );
		if ( '' === $key || isset( $seen[ $key ] ) ) {
			return;
		}
		$seen[ $key ] = true;

		$url = '';
		if ( 'category' === $term->taxonomy ) {
			$link = get_category_link( (int) $term->term_id );
			$url  = is_string( $link ) && ! is_wp_error( $link ) ? $link : '';
		}

		$items[] = array(
			'name'     => $display,
			'url'      => $url,
			'taxonomy' => (string) $term->taxonomy,
		);
	};

	$priority_cats = array();
	$jen_cats      = array();
	$other_cats    = array();
	$cats          = get_the_category( $post_id );
	if ( is_array( $cats ) ) {
		foreach ( $cats as $term ) {
			if ( travelseen_category_matches_listing( $term, $priority_term ) ) {
				$priority_cats[] = $term;
			} elseif ( travelseen_is_latest_from_jen_term( $term ) ) {
				$jen_cats[] = $term;
			} else {
				$other_cats[] = $term;
			}
		}
	}

	// Exact listing category ahead of child categories of that listing.
	if ( $priority_cats ) {
		$priority_id = ( $priority_term instanceof WP_Term ) ? (int) $priority_term->term_id : (int) $priority_term;
		usort(
			$priority_cats,
			static function ( $a, $b ) use ( $priority_id ) {
				$a_exact = ( $a instanceof WP_Term && (int) $a->term_id === $priority_id ) ? 0 : 1;
				$b_exact = ( $b instanceof WP_Term && (int) $b->term_id === $priority_id ) ? 0 : 1;
				return $a_exact - $b_exact;
			}
		);
	}

	// Listing category first, then Jen, then other categories, then tags.
	foreach ( $priority_cats as $term ) {
		$add( $term );
	}
	foreach ( $jen_cats as $term ) {
		$add( $term );
	}
	foreach ( $other_cats as $term ) {
		$add( $term );
	}

	$tags = get_the_tags( $post_id );
	if ( is_array( $tags ) ) {
		foreach ( $tags as $term ) {
			$add( $term );
		}
	}

	if ( $limit > 0 && count( $items ) > $limit ) {
		$items = array_slice( $items, 0, $limit );
	}

	return $items;
}

/**
 * Topic label names for a post.
 *
 * @param int  $post_id            Post ID.
 * @param int  $limit              Max labels (0 = all). Cards use 3.
 * @param bool $exclude_been_seen  When true, omit the Been & Seen category.
 * @return string[] Display names in order.
 */
function travelseen_post_topic_labels( $post_id = 0, $limit = 0, $exclude_been_seen = false, $priority_term = null ) {
	$names = array();
	foreach ( travelseen_post_topic_items( $post_id, $limit, $exclude_been_seen, $priority_term ) as $item ) {
		if ( ! empty( $item['name'] ) ) {
			$names[] = $item['name'];
		}
	}

	return $names;
}

/**
 * Card topic line, e.g. "— Jen, Travel, Lifestyle".
 * On a category listing, that category leads. Otherwise Jen, then other
 * categories, then tags. Max 3.
 *
 * @param int              $post_id            Post ID.
 * @param bool             $exclude_been_seen  When true, omit the Been & Seen category.
 * @param WP_Term|int|null $priority_term      Category to list first.
 * @return string
 */
function travelseen_post_category_label( $post_id = 0, $exclude_been_seen = false, $priority_term = null ) {
	$names = travelseen_post_topic_labels( $post_id, 3, $exclude_been_seen, $priority_term );
	if ( ! $names ) {
		return '';
	}

	return '— ' . implode( ', ', $names );
}

/**
 * Card tag-only line, e.g. "— Travel, Style".
 *
 * @param int $post_id Post ID.
 * @param int $limit   Max tags (0 = all). Cards use 3.
 * @return string
 */
function travelseen_post_tag_label( $post_id = 0, $limit = 3 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();
	if ( ! $post_id ) {
		return '';
	}

	$tags = get_the_tags( $post_id );
	if ( ! is_array( $tags ) || ! $tags ) {
		return '';
	}

	$names = array();
	foreach ( $tags as $term ) {
		if ( ! ( $term instanceof WP_Term ) ) {
			continue;
		}
		$name = trim( (string) $term->name );
		if ( '' !== $name && ! in_array( $name, $names, true ) ) {
			$names[] = $name;
		}
		if ( $limit > 0 && count( $names ) >= $limit ) {
			break;
		}
	}

	if ( ! $names ) {
		return '';
	}

	return '— ' . implode( ', ', $names );
}

/**
 * Apply an author filter to WP_Query args.
 *
 * Uses Co-Authors Plus author taxonomy when that plugin is active;
 * otherwise filters by the standard post_author user ID.
 *
 * @param array $query_args Existing WP_Query args.
 * @param int   $user_id    WordPress user ID.
 * @return array
 */
function travelseen_query_args_for_author( $query_args, $user_id ) {
	$query_args = is_array( $query_args ) ? $query_args : array();
	$user_id    = (int) $user_id;

	if ( $user_id <= 0 ) {
		return $query_args;
	}

	$user = get_userdata( $user_id );
	if ( ! $user ) {
		return $query_args;
	}

	// Co-Authors Plus stores WP users under the `author` taxonomy (slug = nicename).
	if ( taxonomy_exists( 'author' ) ) {
		$tax_query = isset( $query_args['tax_query'] ) && is_array( $query_args['tax_query'] )
			? $query_args['tax_query']
			: array();

		$tax_query[] = array(
			'taxonomy' => 'author',
			'field'    => 'slug',
			'terms'    => $user->user_nicename,
		);

		$query_args['tax_query'] = $tax_query;
		return $query_args;
	}

	$query_args['author'] = $user_id;
	return $query_args;
}

/**
 * First name for headings like “The *latest* from Poppy”.
 *
 * @param int|WP_User $user User ID or object.
 * @return string
 */
function travelseen_author_first_name( $user ) {
	if ( is_numeric( $user ) ) {
		$user = get_userdata( (int) $user );
	}

	if ( ! ( $user instanceof WP_User ) ) {
		return '';
	}

	$first = trim( (string) $user->first_name );
	if ( '' !== $first ) {
		return $first;
	}

	$display = trim( (string) $user->display_name );
	if ( '' === $display ) {
		return '';
	}

	$parts = preg_split( '/\s+/', $display );
	return is_array( $parts ) && ! empty( $parts[0] ) ? $parts[0] : $display;
}

/**
 * Author byline for cards. Uses co-authors if that plugin is active.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function travelseen_post_byline( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();

	if ( function_exists( 'get_coauthors' ) ) {
		$authors = get_coauthors( $post_id );
		$names   = array();
		foreach ( (array) $authors as $author ) {
			if ( ! empty( $author->display_name ) ) {
				$names[] = $author->display_name;
			}
		}
		if ( $names ) {
			$last = array_pop( $names );
			$line = $names ? implode( ', ', $names ) . ' & ' . $last : $last;
			return sprintf(
				/* translators: %s: author name(s) */
				__( 'By %s', 'travelseen' ),
				$line
			);
		}
	}

	$name = get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $post_id ) );
	if ( ! $name ) {
		return '';
	}

	return sprintf(
		/* translators: %s: author name */
		__( 'By %s', 'travelseen' ),
		$name
	);
}

/**
 * Resolve the Trending category term (slug "trending").
 *
 * @return WP_Term|null
 */
function travelseen_trending_category_term() {
	$term = get_term_by( 'slug', 'trending', 'category' );
	if ( $term instanceof WP_Term && ! is_wp_error( $term ) ) {
		return $term;
	}

	$term = get_term_by( 'name', 'Trending', 'category' );
	if ( $term instanceof WP_Term && ! is_wp_error( $term ) ) {
		return $term;
	}

	return null;
}

/**
 * Posts from the last N days for the Trending page feed.
 * Trending category/tag is optional. Must still be within the lookback window.
 * Skips Exclude from Trending, Latest from Jen, and Been & Seen.
 *
 * @param int $count Max posts to return (0 / negative = all).
 * @param int $days  Lookback window in days (default 30).
 * @return WP_Post[]
 */
function travelseen_trending_last_days_posts( $count = 24, $days = 30 ) {
	// 0 or negative → all matching posts in the window.
	$count = (int) $count;
	if ( $count <= 0 ) {
		$count = -1;
	} else {
		$count = min( 100, $count );
	}
	$days = max( 1, (int) $days );

	$after = gmdate( 'Y-m-d H:i:s', time() - ( $days * DAY_IN_SECONDS ) );

	$query_args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $count,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'orderby'             => 'date',
		'order'               => 'DESC',
		'date_query'          => array(
			array(
				'after'     => $after,
				'inclusive' => true,
				'column'    => 'post_date_gmt',
			),
		),
		'meta_query'          => array(
			'relation' => 'OR',
			array(
				'key'     => 'exclude_from_trending',
				'compare' => 'NOT EXISTS',
			),
			array(
				'key'     => 'exclude_from_trending',
				'value'   => '0',
				'compare' => '=',
			),
			array(
				'key'     => 'exclude_from_trending',
				'value'   => '',
				'compare' => '=',
			),
		),
	);

	$query_args = travelseen_query_args_exclude_latest_from_jen( $query_args );
	$query_args = travelseen_query_args_exclude_been_seen( $query_args );
	$query_args = travelseen_query_args_exclude_featured( $query_args );

	if ( is_singular( 'post' ) ) {
		$query_args['post__not_in'] = array_values(
			array_unique(
				array_merge(
					isset( $query_args['post__not_in'] ) ? (array) $query_args['post__not_in'] : array(),
					array( (int) get_queried_object_id() )
				)
			)
		);
	}

	$query = new WP_Query( $query_args );
	$posts = array();

	if ( ! empty( $query->posts ) ) {
		foreach ( $query->posts as $post ) {
			if ( $post instanceof WP_Post ) {
				$posts[] = $post;
			}
		}
	}

	return $posts;
}

/**
 * Resolve posts for Trending / Edit layouts.
 *
 * Manual relationship selection wins. With no terms selected, returns the
 * N most recent posts (excluding Jenside / Been & Seen) so homepage
 * “Trending now” updates as new posts publish. One term → N latest from
 * that term. Multiple terms → latest post per term.
 *
 * @param array|null $selected  Selected WP_Post objects from ACF relationship.
 * @param int        $count     Max cards when auto-querying.
 * @param array      $term_ids  Optional term IDs for auto mode.
 * @param string     $taxonomy  Taxonomy slug (category|post_tag).
 * @return WP_Post[]
 */
function travelseen_trending_posts( $selected, $count = 4, $term_ids = array(), $taxonomy = 'category' ) {
	$count = (int) $count;
	// 0 or negative returns every matching post, used by View all.
	if ( $count <= 0 ) {
		$count = -1;
	}
	$taxonomy = sanitize_key( (string) $taxonomy );
	if ( ! $taxonomy ) {
		$taxonomy = 'category';
	}

	// Edit (tag filters): keep Jenside + Been & Seen off that feed.
	$is_edit_tags = ( 'post_tag' === $taxonomy );

	if ( is_array( $selected ) && $selected ) {
		$posts = array();
		foreach ( $selected as $item ) {
			if ( $item instanceof WP_Post ) {
				$posts[] = $item;
			} elseif ( is_numeric( $item ) ) {
				$post = get_post( (int) $item );
				if ( $post instanceof WP_Post ) {
					$posts[] = $post;
				}
			}
			if ( $count > 0 && count( $posts ) >= $count ) {
				break;
			}
		}
		// Latest from Jen belongs on Jenside Track only.
		$posts = travelseen_posts_without_latest_from_jen( $posts );
		if ( $is_edit_tags ) {
			$posts = travelseen_posts_without_been_seen( $posts );
		}
		$posts = travelseen_posts_without_featured( $posts );
		return $posts;
	}

	$term_ids = array_values( array_filter( array_map( 'intval', (array) $term_ids ) ) );

	// No terms: N most recent posts (auto-updates as new posts publish).
	if ( ! $term_ids ) {
		$query_args = array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => $count,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'orderby'             => 'date',
			'order'               => 'DESC',
		);

		if ( is_singular( 'post' ) ) {
			$query_args['post__not_in'] = array( (int) get_queried_object_id() );
		}

		$query_args = travelseen_query_args_exclude_latest_from_jen( $query_args );
		$query_args = travelseen_query_args_exclude_been_seen( $query_args );
		$query_args = travelseen_query_args_exclude_featured( $query_args );

		$query = new WP_Query( $query_args );
		$posts = array();
		if ( ! empty( $query->posts ) ) {
			foreach ( $query->posts as $post ) {
				if ( $post instanceof WP_Post ) {
					$posts[] = $post;
				}
			}
		}

		return $posts;
	}

	// Single term → N latest posts from that term.
	if ( 1 === count( $term_ids ) ) {
		$query_args = array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => $count,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'orderby'             => 'date',
			'order'               => 'DESC',
		);

		if ( 'category' === $taxonomy ) {
			$query_args['cat'] = (int) $term_ids[0];
		} else {
			$query_args['tax_query'] = array(
				array(
					'taxonomy' => $taxonomy,
					'field'    => 'term_id',
					'terms'    => array( (int) $term_ids[0] ),
				),
			);
		}

		// On a single post, skip the current article in related/auto lists.
		if ( is_singular( 'post' ) ) {
			$query_args['post__not_in'] = array( (int) get_queried_object_id() );
		}

		// Keep Jen posts only when this section is explicitly the Jen category.
		if ( 'category' !== $taxonomy || ! travelseen_term_ids_are_latest_from_jen( $term_ids ) ) {
			$query_args = travelseen_query_args_exclude_latest_from_jen( $query_args );
		}

		// TravelSeen Edit tag feeds never include Been & Seen diary posts.
		if ( $is_edit_tags ) {
			$query_args = travelseen_query_args_exclude_been_seen( $query_args );
		}

		$query_args = travelseen_query_args_exclude_featured( $query_args );

		$query = new WP_Query( $query_args );

		$posts = array();
		if ( ! empty( $query->posts ) ) {
			foreach ( $query->posts as $post ) {
				if ( $post instanceof WP_Post ) {
					$posts[] = $post;
				}
			}
		}

		return $posts;
	}

	return travelseen_latest_posts_per_category( $count, $term_ids, $taxonomy );
}

/**
 * Latest published post for each term, up to $count cards.
 *
 * @param int    $count     Max posts to return.
 * @param array  $term_ids  Term IDs. Empty = most recently active terms.
 * @param string $taxonomy  Taxonomy slug (category|post_tag).
 * @return WP_Post[]
 */
function travelseen_latest_posts_per_category( $count = 4, $term_ids = array(), $taxonomy = 'category' ) {
	$count = (int) $count;
	if ( $count <= 0 ) {
		$count = -1;
	}
	$taxonomy   = sanitize_key( (string) $taxonomy );
	if ( ! $taxonomy ) {
		$taxonomy = 'category';
	}
	$term_ids   = array_values( array_filter( array_map( 'intval', (array) $term_ids ) ) );
	$exclude_id = is_singular( 'post' ) ? (int) get_queried_object_id() : 0;
	$jen_ids    = ( 'category' === $taxonomy ) ? travelseen_latest_from_jen_term_ids() : array();

	// Latest from Jen is Jenside-only — never use it as a Trending topic card.
	if ( $jen_ids ) {
		$term_ids = array_values(
			array_filter(
				$term_ids,
				static function ( $term_id ) use ( $jen_ids ) {
					return ! in_array( (int) $term_id, $jen_ids, true );
				}
			)
		);
	}

	$term_query_args = static function ( $term_id, $fields = '' ) use ( $taxonomy, $exclude_id ) {
		$args = array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 1,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'orderby'             => 'date',
			'order'               => 'DESC',
		);
		if ( 'ids' === $fields ) {
			$args['fields'] = 'ids';
		}
		if ( 'category' === $taxonomy ) {
			$args['cat'] = (int) $term_id;
		} else {
			$args['tax_query'] = array(
				array(
					'taxonomy' => $taxonomy,
					'field'    => 'term_id',
					'terms'    => array( (int) $term_id ),
				),
			);
		}
		if ( $exclude_id ) {
			$args['post__not_in'] = array( $exclude_id );
		}
		$args = travelseen_query_args_exclude_latest_from_jen( $args );
		// TravelSeen Edit (tag filters): also exclude Been & Seen.
		if ( 'post_tag' === $taxonomy ) {
			$args = travelseen_query_args_exclude_been_seen( $args );
		}
		$args = travelseen_query_args_exclude_featured( $args );
		return $args;
	};

	if ( ! $term_ids ) {
		$terms = get_terms(
			array(
				'taxonomy'   => $taxonomy,
				'hide_empty' => true,
			)
		);

		if ( is_wp_error( $terms ) || empty( $terms ) ) {
			return array();
		}

		$dated = array();
		foreach ( $terms as $term ) {
			// Skip default Uncategorized when other categories exist.
			if ( 'category' === $taxonomy && 1 === (int) $term->term_id && count( $terms ) > 1 ) {
				continue;
			}
			if ( 'category' === $taxonomy && travelseen_is_latest_from_jen_term( $term ) ) {
				continue;
			}

			$query = new WP_Query( $term_query_args( (int) $term->term_id, 'ids' ) );

			if ( empty( $query->posts[0] ) ) {
				continue;
			}

			$dated[ (int) $term->term_id ] = (int) get_post_time( 'U', true, $query->posts[0] );
		}

		arsort( $dated, SORT_NUMERIC );
		$dated_ids = array_keys( $dated );
		$term_ids  = ( $count > 0 ) ? array_slice( $dated_ids, 0, $count ) : $dated_ids;
	}

	$posts = array();
	$seen  = array();

	foreach ( $term_ids as $term_id ) {
		if ( $count > 0 && count( $posts ) >= $count ) {
			break;
		}
		if ( $jen_ids && in_array( (int) $term_id, $jen_ids, true ) ) {
			continue;
		}

		$query = new WP_Query( $term_query_args( (int) $term_id ) );

		if ( empty( $query->posts[0] ) || ! ( $query->posts[0] instanceof WP_Post ) ) {
			continue;
		}

		$post = $query->posts[0];
		if ( isset( $seen[ $post->ID ] ) ) {
			continue;
		}

		$seen[ $post->ID ] = true;
		$posts[]           = $post;
	}

	return $posts;
}

/**
 * Fill The TravelSeen Edit default feed up to $count.
 *
 * The unfiltered feed prefers the latest unused post from each tag.
 * A later post is added only when every tag's latest post is already
 * shown, or belongs to a tag that has no other unused latest post,
 * and the row is still short of $count.
 *
 * @param WP_Post[] $posts    Posts already chosen for the default feed.
 * @param int       $count    Target number of posts.
 * @param int[]     $term_ids Tag term IDs used by the Edit feed.
 * @return WP_Post[]
 */
function travelseen_edit_backfill_posts( $posts, $count, $term_ids ) {
	$count    = max( 1, (int) $count );
	$term_ids = array_values( array_filter( array_map( 'intval', (array) $term_ids ) ) );
	$filled   = array();
	$seen     = array();

	if ( is_array( $posts ) ) {
		foreach ( $posts as $post ) {
			if ( ! ( $post instanceof WP_Post ) || isset( $seen[ $post->ID ] ) ) {
				continue;
			}
			$seen[ (int) $post->ID ] = true;
			$filled[]                = $post;
			if ( count( $filled ) >= $count ) {
				return $filled;
			}
		}
	}

	$needed = $count - count( $filled );
	if ( $needed <= 0 || ! $term_ids ) {
		return $filled;
	}

	$query_args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $needed,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'orderby'             => 'date',
		'order'               => 'DESC',
		'post__not_in'        => array_map( 'intval', array_keys( $seen ) ),
		'tax_query'           => array(
			array(
				'taxonomy' => 'post_tag',
				'field'    => 'term_id',
				'terms'    => $term_ids,
			),
		),
	);

	if ( is_singular( 'post' ) ) {
		$query_args['post__not_in'][] = (int) get_queried_object_id();
		$query_args['post__not_in']   = array_values( array_unique( array_map( 'intval', $query_args['post__not_in'] ) ) );
	}

	$query_args = travelseen_query_args_exclude_latest_from_jen( $query_args );
	$query_args = travelseen_query_args_exclude_been_seen( $query_args );
	$query_args = travelseen_query_args_exclude_featured( $query_args );

	$query = new WP_Query( $query_args );
	if ( ! empty( $query->posts ) ) {
		foreach ( $query->posts as $post ) {
			if ( ! ( $post instanceof WP_Post ) || isset( $seen[ $post->ID ] ) ) {
				continue;
			}
			$seen[ (int) $post->ID ] = true;
			$filled[]                = $post;
			if ( count( $filled ) >= $count ) {
				break;
			}
		}
	}

	return $filled;
}

/**
 * Whether a category term is the Been & Seen brand category.
 *
 * Matches common slugs/names: been-seen, been_seen, been-and-seen, "Been & Seen".
 *
 * @param WP_Term|object|string $term Term object, slug, or name.
 * @return bool
 */
function travelseen_is_been_seen_term( $term ) {
	$slug = '';
	$name = '';

	if ( $term instanceof WP_Term || ( is_object( $term ) && isset( $term->slug ) ) ) {
		$slug = (string) $term->slug;
		$name = isset( $term->name ) ? (string) $term->name : '';
	} elseif ( is_string( $term ) ) {
		$slug = $term;
		$name = $term;
	}

	$haystack = strtolower( trim( $slug . ' ' . $name ) );
	$haystack = html_entity_decode( $haystack, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$haystack = str_replace( array( '＆', '﹠', '+' ), array( '&', '&', 'and' ), $haystack );
	if ( '' === $haystack ) {
		return false;
	}

	// Matches been-seen, been_seen, been-and-seen, "Been & Seen", etc.
	return (bool) preg_match( '/been[\s_\-]*(?:and|&)?[\s_\-]*seen/', $haystack );
}

/**
 * Page slugs to try for a category landing (bespoke page, not the archive).
 *
 * @param WP_Term $term Category term.
 * @return string[]
 */
function travelseen_category_landing_page_slugs( $term ) {
	if ( ! ( $term instanceof WP_Term ) ) {
		return array();
	}

	if ( travelseen_is_been_seen_term( $term ) ) {
		return array( 'been-seen', 'been-and-seen', 'been_seen' );
	}

	$slug = sanitize_title( (string) $term->slug );
	$name = sanitize_title( (string) $term->name );

	$slugs = array_filter( array( $slug, $name ) );

	// Known landings rebuilt as static pages (like Been & Seen).
	$map = array(
		'destinations'      => array( 'destinations' ),
		'hotels-and-stays'  => array( 'hotels-and-stays', 'hotels-stays', 'hotels_and_stays' ),
		'hotels_and_stays'  => array( 'hotels-and-stays', 'hotels-stays', 'hotels_and_stays' ),
		'hotels-stays'      => array( 'hotels-and-stays', 'hotels-stays', 'hotels_and_stays' ),
		'lifestyle'         => array( 'lifestyle' ),
		'trending'          => array( 'trending' ),
	);

	foreach ( array( $slug, $name ) as $key ) {
		if ( isset( $map[ $key ] ) ) {
			$slugs = array_merge( $slugs, $map[ $key ] );
		}
	}

	// Hotels and stays by loose name match.
	$haystack = strtolower( trim( (string) $term->name . ' ' . (string) $term->slug ) );
	if ( false !== strpos( $haystack, 'hotel' ) && false !== strpos( $haystack, 'stay' ) ) {
		$slugs = array_merge( $slugs, array( 'hotels-and-stays', 'hotels-stays', 'hotels_and_stays' ) );
	}

	return array_values( array_unique( $slugs ) );
}

/**
 * Whether this category is expected to use a dedicated landing page.
 *
 * @param WP_Term|object|string $term Term object, slug, or name.
 * @return bool
 */
function travelseen_is_page_backed_category( $term ) {
	if ( travelseen_is_been_seen_term( $term ) ) {
		return true;
	}

	if ( is_string( $term ) ) {
		$term = get_term_by( 'slug', $term, 'category' ) ?: get_term_by( 'name', $term, 'category' );
	}
	if ( ! ( $term instanceof WP_Term ) || is_wp_error( $term ) ) {
		return false;
	}

	$slugs = travelseen_category_landing_page_slugs( $term );
	$known = array( 'destinations', 'hotels-and-stays', 'hotels-stays', 'hotels_and_stays', 'lifestyle', 'trending' );

	foreach ( $slugs as $slug ) {
		if ( in_array( $slug, $known, true ) ) {
			return true;
		}
	}

	$haystack = strtolower( trim( (string) $term->name . ' ' . (string) $term->slug ) );
	foreach ( array( 'destinations', 'lifestyle', 'trending' ) as $needle ) {
		if ( false !== strpos( $haystack, $needle ) ) {
			return true;
		}
	}
	if ( false !== strpos( $haystack, 'hotel' ) && false !== strpos( $haystack, 'stay' ) ) {
		return true;
	}

	return false;
}

/**
 * Find a published page by slug.
 *
 * @param string $slug Page slug.
 * @return WP_Post|null
 */
function travelseen_get_page_by_slug( $slug ) {
	$slug = sanitize_title( (string) $slug );
	if ( '' === $slug ) {
		return null;
	}

	$query = new WP_Query(
		array(
			'post_type'              => 'page',
			'post_status'            => 'publish',
			'name'                   => $slug,
			'posts_per_page'         => 1,
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		)
	);

	if ( ! empty( $query->posts[0] ) && $query->posts[0] instanceof WP_Post ) {
		return $query->posts[0];
	}

	return null;
}

/**
 * Published Been & Seen landing page (bespoke page, not the category archive).
 *
 * @return WP_Post|null
 */
function travelseen_get_been_seen_page() {
	foreach ( array( 'been-seen', 'been-and-seen', 'been_seen' ) as $slug ) {
		$page = travelseen_get_page_by_slug( $slug );
		if ( $page instanceof WP_Post ) {
			return $page;
		}
	}

	// Fallback: first published page whose sections start with Been & Seen hero.
	if ( ! function_exists( 'get_field' ) ) {
		return null;
	}

	$pages = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'posts_per_page' => 30,
			'orderby'        => 'menu_order date',
			'order'          => 'ASC',
		)
	);

	foreach ( $pages as $page ) {
		if ( ! ( $page instanceof WP_Post ) ) {
			continue;
		}
		$sections = get_field( 'page_sections', $page->ID );
		if ( empty( $sections[0]['acf_fc_layout'] ) ) {
			continue;
		}
		if ( 'been_seen_hero' === $sections[0]['acf_fc_layout'] ) {
			return $page;
		}
	}

	return null;
}

/**
 * Dedicated landing page for a category (when rebuilt as a static page).
 *
 * @param WP_Term|int $term Term object or ID.
 * @return WP_Post|null
 */
function travelseen_get_category_landing_page( $term ) {
	if ( is_numeric( $term ) ) {
		$term = get_term( (int) $term, 'category' );
	}
	if ( ! ( $term instanceof WP_Term ) || is_wp_error( $term ) ) {
		return null;
	}

	if ( travelseen_is_been_seen_term( $term ) ) {
		return travelseen_get_been_seen_page();
	}

	if ( ! travelseen_is_page_backed_category( $term ) ) {
		return null;
	}

	foreach ( travelseen_category_landing_page_slugs( $term ) as $slug ) {
		$page = travelseen_get_page_by_slug( $slug );
		if ( $page instanceof WP_Post ) {
			return $page;
		}
	}

	return null;
}

/**
 * Public URL for a category landing (dedicated page, or archive fallback).
 *
 * @param WP_Term|int $term Term object or ID.
 * @return string Empty when unavailable.
 */
function travelseen_get_category_view_url( $term ) {
	if ( is_numeric( $term ) ) {
		$term = get_term( (int) $term, 'category' );
	}
	if ( ! ( $term instanceof WP_Term ) || is_wp_error( $term ) ) {
		return '';
	}

	$page = travelseen_get_category_landing_page( $term );
	if ( $page instanceof WP_Post ) {
		$url = get_permalink( $page );
		return $url ? (string) $url : '';
	}

	// Page-backed categories without a page yet have no public landing URL.
	if ( travelseen_is_page_backed_category( $term ) ) {
		return '';
	}

	$link = get_term_link( $term );
	return ( ! is_wp_error( $link ) && $link ) ? (string) $link : '';
}

/**
 * Redirect page-backed category archives to their dedicated pages.
 */
function travelseen_redirect_category_landing_pages() {
	if ( is_admin() || ! is_category() ) {
		return;
	}

	$term = get_queried_object();
	if ( ! ( $term instanceof WP_Term ) ) {
		return;
	}

	$page = travelseen_get_category_landing_page( $term );
	if ( ! ( $page instanceof WP_Post ) ) {
		return;
	}

	$url = get_permalink( $page );
	if ( ! $url ) {
		return;
	}

	wp_safe_redirect( $url, 301 );
	exit;
}
add_action( 'template_redirect', 'travelseen_redirect_category_landing_pages' );

/**
 * Old exclusive offers lived at /holidays/{slug}/. Send those URLs to the posts.
 */
function travelseen_redirect_legacy_holiday_urls() {
	if ( is_admin() ) {
		return;
	}

	$path = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH );
	if ( ! is_string( $path ) || ! preg_match( '#^/holidays/([^/]+)/?$#', $path, $matches ) ) {
		return;
	}

	$post = get_page_by_path( $matches[1], OBJECT, 'post' );
	if ( ! ( $post instanceof WP_Post ) || 'publish' !== $post->post_status ) {
		return;
	}

	wp_safe_redirect( get_permalink( $post ), 301 );
	exit;
}
add_action( 'template_redirect', 'travelseen_redirect_legacy_holiday_urls' );

/**
 * “View” row action on Categories list → live landing URL.
 *
 * @param array   $actions Row actions.
 * @param WP_Term $term    Term.
 * @return array
 */
function travelseen_category_row_view_action( $actions, $term ) {
	if ( ! ( $term instanceof WP_Term ) || 'category' !== $term->taxonomy ) {
		return $actions;
	}

	$url = travelseen_get_category_view_url( $term );
	if ( '' === $url ) {
		unset( $actions['view'] );
		return $actions;
	}

	$actions['view'] = sprintf(
		'<a href="%s" target="_blank" rel="noopener noreferrer">%s</a>',
		esc_url( $url ),
		esc_html__( 'View', 'travelseen' )
	);

	return $actions;
}
add_filter( 'category_row_actions', 'travelseen_category_row_view_action', 10, 2 );

/**
 * “View category” as a page-title-action next to “Edit Category” (top right).
 *
 * Core outputs a plain <h1>; we promote it to wp-heading-inline so the
 * action sits beside the title like View Post on the post editor.
 *
 * @param WP_Term $term     Term being edited.
 * @param string  $taxonomy Taxonomy slug.
 */
function travelseen_category_edit_view_link( $term, $taxonomy = 'category' ) {
	if ( 'category' !== $taxonomy || ! ( $term instanceof WP_Term ) ) {
		return;
	}

	$url = travelseen_get_category_view_url( $term );
	if ( '' === $url ) {
		return;
	}

	$label = travelseen_is_page_backed_category( $term )
		? __( 'View page', 'travelseen' )
		: __( 'View category', 'travelseen' );
	?>
	<a
		id="ts-category-view-link"
		class="page-title-action"
		href="<?php echo esc_url( $url ); ?>"
		target="_blank"
		rel="noopener noreferrer"
	><?php echo esc_html( $label ); ?></a>
	<script>
	(function () {
		var h1 = document.querySelector('.wrap > h1');
		var link = document.getElementById('ts-category-view-link');
		if (!h1 || !link) {
			return;
		}
		h1.classList.add('wp-heading-inline');
		h1.insertAdjacentElement('afterend', link);
		if (!document.querySelector('.wrap > .wp-header-end')) {
			link.insertAdjacentHTML('afterend', '<hr class="wp-header-end">');
		}
	})();
	</script>
	<?php
}
add_action( 'category_pre_edit_form', 'travelseen_category_edit_view_link', 10, 2 );

/**
 * Hide the retired Category hero/posts ACF group.
 *
 * Landings (Destinations, Lifestyle, Trending, Hotels and stays, Been & Seen)
 * are static pages now. The JSON file is gone; this strips a stale DB copy
 * so the fields never show on category edit screens.
 *
 * @param array $groups Field groups.
 * @return array
 */
function travelseen_hide_retired_category_field_group( $groups ) {
	if ( empty( $groups ) || ! is_array( $groups ) ) {
		return $groups;
	}

	return array_values(
		array_filter(
			$groups,
			static function ( $group ) {
				$key = isset( $group['key'] ) ? (string) $group['key'] : '';
				return 'group_travelseen_category' !== $key;
			}
		)
	);
}
add_filter( 'acf/get_field_groups', 'travelseen_hide_retired_category_field_group', 20 );

/**
 * Whether a list of categories (layout field or post terms) includes Been & Seen.
 *
 * @param mixed $categories Term objects, IDs, or mixed.
 * @return bool
 */
function travelseen_categories_include_been_seen( $categories ) {
	if ( ! is_array( $categories ) || ! $categories ) {
		return false;
	}

	foreach ( $categories as $term ) {
		if ( is_numeric( $term ) ) {
			$term = get_term( (int) $term, 'category' );
		}
		if ( travelseen_is_been_seen_term( $term ) ) {
			return true;
		}
	}

	return false;
}

/**
 * Whether a post belongs to Been & Seen (or a child category under it).
 *
 * @param int $post_id Post ID.
 * @return bool
 */
function travelseen_post_has_been_seen( $post_id ) {
	$post_id = (int) $post_id;
	if ( $post_id <= 0 ) {
		return false;
	}

	$terms = get_the_category( $post_id );
	if ( empty( $terms ) || is_wp_error( $terms ) ) {
		return false;
	}

	if ( travelseen_categories_include_been_seen( $terms ) ) {
		return true;
	}

	foreach ( $terms as $term ) {
		if ( ! ( $term instanceof WP_Term ) ) {
			continue;
		}
		$ancestors = get_ancestors( (int) $term->term_id, 'category' );
		foreach ( $ancestors as $ancestor_id ) {
			$ancestor = get_term( (int) $ancestor_id, 'category' );
			if ( travelseen_is_been_seen_term( $ancestor ) ) {
				return true;
			}
		}
	}

	return false;
}

/**
 * ACF location: “Been & Seen related post” (works in block editor / REST).
 *
 * @param array $choices Rule type choices.
 * @return array
 */
function travelseen_acf_location_rule_types( $choices ) {
	$choices['TravelSeen']['travelseen_been_seen_post'] = __( 'Been & Seen related post', 'travelseen' );
	return $choices;
}
add_filter( 'acf/location/rule_types', 'travelseen_acf_location_rule_types' );

/**
 * @param array $choices Rule values.
 * @return array
 */
function travelseen_acf_location_rule_values_been_seen( $choices ) {
	return array(
		'true' => __( 'Yes', 'travelseen' ),
	);
}
add_filter( 'acf/location/rule_values/travelseen_been_seen_post', 'travelseen_acf_location_rule_values_been_seen' );

/**
 * Match when the post is in Been & Seen (or a child of it).
 *
 * @param bool  $match   Current match.
 * @param array $rule    Location rule.
 * @param array $options Screen options (includes post_id).
 * @return bool
 */
function travelseen_acf_location_rule_match_been_seen( $match, $rule, $options ) {
	$post_id = 0;
	if ( ! empty( $options['post_id'] ) ) {
		$post_id = (int) $options['post_id'];
	}

	$is_related = $post_id > 0 && 'post' === get_post_type( $post_id ) && travelseen_post_has_been_seen( $post_id );

	if ( isset( $rule['operator'] ) && '!=' === $rule['operator'] ) {
		return ! $is_related;
	}

	return $is_related;
}
add_filter( 'acf/location/rule_match/travelseen_been_seen_post', 'travelseen_acf_location_rule_match_been_seen', 10, 3 );

/**
 * Ensure diary field group always uses the Been & Seen location rule
 * (overrides a stale copy synced earlier in the database).
 *
 * @param array $group Field group.
 * @return array
 */
function travelseen_load_been_seen_diary_field_group( $group ) {
	if ( empty( $group['key'] ) || 'group_travelseen_been_seen_post' !== $group['key'] ) {
		return $group;
	}

	$group['location'] = array(
		array(
			array(
				'param'    => 'post_type',
				'operator' => '==',
				'value'    => 'post',
			),
			array(
				'param'    => 'travelseen_been_seen_post',
				'operator' => '==',
				'value'    => 'true',
			),
		),
	);

	return $group;
}
add_filter( 'acf/load_field_group', 'travelseen_load_been_seen_diary_field_group' );

/**
 * Post ID for ACF admin / block-editor context.
 *
 * @return int
 */
function travelseen_acf_context_post_id() {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended,WordPress.Security.NonceVerification.Missing -- read-only context detection.
	if ( ! empty( $_REQUEST['post_id'] ) ) {
		return (int) $_REQUEST['post_id'];
	}
	if ( ! empty( $_GET['post'] ) ) {
		return (int) $_GET['post'];
	}
	if ( ! empty( $_POST['post_ID'] ) ) {
		return (int) $_POST['post_ID'];
	}
	// phpcs:enable

	$post_id = get_the_ID();
	return $post_id > 0 ? (int) $post_id : 0;
}

/**
 * Strip diary group when this post is not Been & Seen related.
 *
 * @param array $groups Field groups.
 * @return array
 */
function travelseen_filter_been_seen_diary_field_groups( $groups ) {
	if ( empty( $groups ) || ! is_array( $groups ) ) {
		return $groups;
	}

	$post_id = travelseen_acf_context_post_id();
	if ( $post_id <= 0 || 'post' !== get_post_type( $post_id ) ) {
		return $groups;
	}

	if ( travelseen_post_has_been_seen( $post_id ) ) {
		return $groups;
	}

	return array_values(
		array_filter(
			$groups,
			static function ( $group ) {
				$key   = isset( $group['key'] ) ? (string) $group['key'] : '';
				$title = isset( $group['title'] ) ? (string) $group['title'] : '';
				if ( 'group_travelseen_been_seen_post' === $key ) {
					return false;
				}
				if ( 'Been & Seen diary' === $title ) {
					return false;
				}
				return true;
			}
		)
	);
}
add_filter( 'acf/get_field_groups', 'travelseen_filter_been_seen_diary_field_groups', 20 );

/**
 * Normalise ACF taxonomy field values to term IDs.
 *
 * @param mixed $categories Term objects, IDs, or mixed.
 * @return int[]
 */
function travelseen_term_ids_from_field( $categories ) {
	$term_ids = array();
	if ( ! is_array( $categories ) ) {
		return $term_ids;
	}

	foreach ( $categories as $term ) {
		if ( is_object( $term ) && isset( $term->term_id ) ) {
			$term_ids[] = (int) $term->term_id;
		} elseif ( is_numeric( $term ) ) {
			$term_ids[] = (int) $term;
		}
	}

	return array_values( array_filter( $term_ids ) );
}

/**
 * Terms for Edit / Trending topic nav.
 *
 * @param int[]  $term_ids Preferred term IDs (preserves order when possible).
 * @param string $taxonomy Taxonomy slug (category|post_tag).
 * @return WP_Term[]
 */
function travelseen_edit_nav_terms( $term_ids = array(), $taxonomy = 'category' ) {
	$term_ids = array_values( array_filter( array_map( 'intval', (array) $term_ids ) ) );
	$taxonomy = sanitize_key( (string) $taxonomy );
	if ( ! $taxonomy ) {
		$taxonomy = 'category';
	}

	if ( $term_ids ) {
		$terms = array();
		foreach ( $term_ids as $term_id ) {
			$term = get_term( $term_id, $taxonomy );
			if ( $term instanceof WP_Term && ! is_wp_error( $term ) ) {
				$terms[] = $term;
			}
		}
		return $terms;
	}

	$terms = get_terms(
		array(
			'taxonomy'   => $taxonomy,
			'hide_empty' => true,
		)
	);

	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return array();
	}

	$filtered = array();
	foreach ( $terms as $term ) {
		if ( 'category' === $taxonomy && 1 === (int) $term->term_id && count( $terms ) > 1 ) {
			continue;
		}
		$filtered[] = $term;
	}

	return $filtered;
}

/**
 * Resolve recent posts for a category-driven section (e.g. Jenside Track).
 *
 * @param array|null $selected Selected WP_Post objects from ACF relationship.
 * @param int        $count    Max posts when auto-querying.
 * @param array      $term_ids Category term IDs to filter the auto query.
 * @return WP_Post[]
 */
function travelseen_category_recent_posts( $selected, $count = 2, $term_ids = array() ) {
	$count = max( 1, (int) $count );

	// Jenside Track may pin or auto-query Latest from Jen — do not exclude here.
	if ( is_array( $selected ) && $selected ) {
		$posts = array();
		foreach ( $selected as $item ) {
			if ( $item instanceof WP_Post ) {
				$posts[] = $item;
			} elseif ( is_numeric( $item ) ) {
				$post = get_post( (int) $item );
				if ( $post instanceof WP_Post ) {
					$posts[] = $post;
				}
			}
			if ( count( $posts ) >= $count ) {
				break;
			}
		}
		return $posts;
	}

	$args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $count,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'orderby'             => 'date',
		'order'               => 'DESC',
	);

	$term_ids = array_filter( array_map( 'intval', (array) $term_ids ) );
	if ( $term_ids ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'category',
				'field'    => 'term_id',
				'terms'    => $term_ids,
			),
		);
	}

	$query = new WP_Query( $args );
	return $query->posts ? $query->posts : array();
}

/**
 * Resolve the Been & Seen feature post.
 *
 * Uses a pinned post when set; otherwise the latest published post
 * (optionally limited to category term IDs).
 *
 * @param WP_Post|int|null $pinned   Optional pinned post.
 * @param array            $term_ids Optional category term IDs for auto mode.
 * @return WP_Post|null
 */
function travelseen_been_seen_post( $pinned = null, $term_ids = array() ) {
	if ( $pinned instanceof WP_Post ) {
		return $pinned;
	}
	if ( is_numeric( $pinned ) && (int) $pinned > 0 ) {
		$post = get_post( (int) $pinned );
		if ( $post instanceof WP_Post ) {
			return $post;
		}
	}

	$args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 1,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'orderby'             => 'date',
		'order'               => 'DESC',
	);

	$term_ids = array_filter( array_map( 'intval', (array) $term_ids ) );
	if ( $term_ids ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'category',
				'field'    => 'term_id',
				'terms'    => $term_ids,
			),
		);
	}

	// Been & Seen feature should never pick a Jenside-only post.
	if ( ! travelseen_term_ids_are_latest_from_jen( $term_ids ) ) {
		$args = travelseen_query_args_exclude_latest_from_jen( $args );
	}

	$query = new WP_Query( $args );
	if ( empty( $query->posts[0] ) || ! ( $query->posts[0] instanceof WP_Post ) ) {
		return null;
	}

	return $query->posts[0];
}

/**
 * First attached image for a post that is not the featured image.
 *
 * Used as the Been & Seen inset photo when no layout override is set.
 *
 * @param int $post_id Post ID.
 * @return array{url:string,alt:string}|null
 */
function travelseen_been_seen_secondary_image( $post_id ) {
	$post_id = (int) $post_id;
	if ( $post_id <= 0 ) {
		return null;
	}

	$exclude = array();
	$thumb   = (int) get_post_thumbnail_id( $post_id );
	if ( $thumb > 0 ) {
		$exclude[] = $thumb;
	}

	$attachments = get_attached_media( 'image', $post_id );
	if ( empty( $attachments ) ) {
		return null;
	}

	foreach ( $attachments as $attachment ) {
		if ( ! ( $attachment instanceof WP_Post ) ) {
			continue;
		}
		if ( in_array( (int) $attachment->ID, $exclude, true ) ) {
			continue;
		}

		$url = wp_get_attachment_image_url( (int) $attachment->ID, 'full' );
		if ( ! $url ) {
			continue;
		}

		$alt = trim( (string) get_post_meta( (int) $attachment->ID, '_wp_attachment_image_alt', true ) );
		if ( '' === $alt ) {
			$alt = get_the_title( $attachment );
		}

		return array(
			'url' => $url,
			'alt' => $alt ? $alt : '',
		);
	}

	return null;
}
