<?php
/**
 * Theme header.
 *
 * Options (Header & Footer → Header):
 * header_logo, header_nav_links, header_button.
 *
 * @package TravelSeen
 */

$logo   = function_exists( 'get_field' ) ? get_field( 'header_logo', 'option' ) : null;
$button = function_exists( 'get_field' ) ? get_field( 'header_button', 'option' ) : null;
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'min-h-screen flex flex-col bg-white text-slate-900 antialiased' ); ?>>
<?php wp_body_open(); ?>

<header class="border-b border-slate-200">
	<div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
		<a class="text-lg font-semibold tracking-tight text-slate-900" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php travelseen_the_logo( $logo, 'h-8 w-auto' ); ?>
		</a>

		<button
			type="button"
			class="inline-flex items-center justify-center rounded-md border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 md:hidden"
			data-menu-toggle
			aria-controls="site-navigation"
			aria-expanded="false"
		>
			<span class="sr-only"><?php esc_html_e( 'Toggle menu', 'travelseen' ); ?></span>
			<span aria-hidden="true"><?php esc_html_e( 'Menu', 'travelseen' ); ?></span>
		</button>

		<nav
			id="site-navigation"
			class="hidden w-full items-center gap-6 md:flex md:w-auto"
			data-menu-panel
			aria-label="<?php esc_attr_e( 'Header menu', 'travelseen' ); ?>"
		>
			<?php travelseen_the_header_nav( 'flex flex-col gap-3 md:flex-row md:items-center md:gap-6 text-sm text-slate-700' ); ?>
			<?php if ( ! empty( $button['url'] ) ) : ?>
				<?php
				travelseen_the_link(
					$button,
					'inline-flex items-center rounded-md bg-slate-900 px-3 py-2 text-sm font-medium text-white no-underline hover:bg-slate-800'
				);
				?>
			<?php endif; ?>
		</nav>
	</div>
</header>

<main id="main" class="flex-1">
