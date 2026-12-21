<?php
/**
 * Theme header — desktop / tablet / mobile from TravelSeen Figma.
 *
 * Options (Header & Footer → Header / Subscribe popup):
 * header_logo, header_tagline, header_nav_links, header_button,
 * header_social, header_menu_tagline; subscribe_popup_* opens from Subscribe.
 *
 * @package TravelSeen
 */

$logo         = function_exists( 'get_field' ) ? get_field( 'header_logo', 'option' ) : null;
$button       = function_exists( 'get_field' ) ? get_field( 'header_button', 'option' ) : null;
$tagline      = function_exists( 'get_field' ) ? get_field( 'header_tagline', 'option' ) : '';
$menu_tagline = function_exists( 'get_field' ) ? get_field( 'header_menu_tagline', 'option' ) : '';

if ( ! $tagline ) {
	$tagline = __( 'For the love of travel', 'travelseen' );
}
if ( ! $menu_tagline ) {
	$menu_tagline = __( 'A little escapism to your inbox.', 'travelseen' );
}

$menu_icon  = TRAVELSEEN_URI . '/assets/images/icons/menu.svg';
$close_icon = TRAVELSEEN_URI . '/assets/images/icons/close.svg';
$nav          = travelseen_header_nav_style();
$header_class = 'ts-header z-50';
$header_class .= ! empty( $nav['desk_overlay'] ) ? ' ts-header--desk-overlay' : ' ts-header--desk-solid';
$header_class .= ! empty( $nav['mob_overlay'] ) ? ' ts-header--mob-overlay' : ' ts-header--mob-solid';
$header_class .= 'dark' === $nav['desk_type'] ? ' ts-header--desk-dark' : ' ts-header--desk-white';
$header_class .= 'dark' === $nav['mob_type'] ? ' ts-header--mob-dark' : ' ts-header--mob-white';
if ( ! empty( $nav['desk_gradient'] ) ) {
	$header_class .= ' ts-header--desk-gradient';
}
if ( ! empty( $nav['mob_gradient'] ) ) {
	$header_class .= ' ts-header--mob-gradient';
}
if ( empty( $nav['desk_overlay'] ) && 'white' === $nav['desk_solid'] ) {
	$header_class .= ' ts-header--desk-solid-white';
}
if ( empty( $nav['mob_overlay'] ) && 'white' === $nav['mob_solid'] ) {
	$header_class .= ' ts-header--mob-solid-white';
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'min-h-screen flex flex-col bg-white text-primary antialiased' ); ?>>
<?php wp_body_open(); ?>

<header class="<?php echo esc_attr( $header_class ); ?>">
	<!-- Desktop (xl+) — tablet keeps the compact header + overlay menu -->
	<div class="ts-header__bar ts-header__bar--desk mx-auto hidden max-w-site items-start justify-between px-5 pb-1 pt-5 xl:flex">
		<div class="flex w-[200px] shrink-0 flex-col items-start">
			<?php travelseen_the_social_icons( 'm-0 flex list-none items-center gap-3 p-0', 16 ); ?>
		</div>

		<div class="flex flex-col items-center justify-center gap-5">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex flex-col items-center gap-1 no-underline">
				<?php travelseen_the_logo( $logo, 'ts-header__mark h-[31px] w-[200px] max-w-[200px] object-contain', 'desktop' ); ?>
				<span class="font-display text-sm italic leading-tight"><?php echo esc_html( $tagline ); ?></span>
			</a>
			<nav aria-label="<?php esc_attr_e( 'Header menu', 'travelseen' ); ?>">
				<?php travelseen_the_header_nav( 'm-0 flex list-none flex-wrap items-center justify-center gap-6 p-0' ); ?>
			</nav>
		</div>

		<div class="flex w-[200px] shrink-0 justify-end">
			<?php travelseen_the_subscribe_button( $button ); ?>
		</div>
	</div>

	<!-- Mobile / tablet (< xl) -->
	<div class="ts-header__bar ts-header__bar--mob mx-auto flex max-w-site items-start justify-between p-4 xl:hidden">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex flex-col items-start gap-1 no-underline">
			<?php travelseen_the_logo( $logo, 'ts-header__mark h-[22px] w-[140px] max-w-[140px] object-contain', 'mobile' ); ?>
			<span class="font-display text-xs italic leading-tight"><?php echo esc_html( $tagline ); ?></span>
		</a>

		<button
			type="button"
			class="inline-flex items-center justify-center self-stretch p-0"
			data-menu-toggle
			aria-controls="mobile-navigation"
			aria-expanded="false"
		>
			<span class="sr-only"><?php esc_html_e( 'Open menu', 'travelseen' ); ?></span>
			<img src="<?php echo esc_url( $menu_icon ); ?>" alt="" width="24" height="24" class="ts-header__mark block size-6" />
		</button>
	</div>

	<!-- Full-screen mobile / tablet menu -->
	<div
		id="mobile-navigation"
		class="invisible fixed inset-0 z-[100] flex flex-col bg-primary opacity-0 pointer-events-none transition-opacity duration-300 xl:hidden"
		data-menu-panel
		aria-hidden="true"
	>
		<div class="flex items-start justify-between p-4">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex flex-col items-start gap-1 no-underline" data-menu-close>
				<?php travelseen_the_logo( $logo, 'h-[22px] w-[140px] max-w-[140px] object-contain', 'mobile' ); ?>
				<span class="font-display text-xs italic leading-tight text-white"><?php echo esc_html( $tagline ); ?></span>
			</a>
			<button type="button" class="inline-flex items-center justify-center p-0" data-menu-close>
				<span class="sr-only"><?php esc_html_e( 'Close menu', 'travelseen' ); ?></span>
				<img src="<?php echo esc_url( $close_icon ); ?>" alt="" width="24" height="24" class="block size-6" />
			</button>
		</div>

		<nav class="flex min-h-0 flex-1 flex-col overflow-y-auto px-4 pt-4" aria-label="<?php esc_attr_e( 'Header menu', 'travelseen' ); ?>">
			<?php
			$rows = function_exists( 'get_field' ) ? get_field( 'header_nav_links', 'option' ) : array();
			if ( is_array( $rows ) && $rows ) :
				?>
				<ul class="m-0 flex list-none flex-col p-0">
					<?php
					$index = 0;
					foreach ( $rows as $row ) :
						$link = isset( $row['link'] ) ? $row['link'] : null;
						if ( empty( $link['url'] ) ) {
							continue;
						}
						$border = ( 0 === $index ) ? 'border-y' : 'border-b';
						++$index;
						?>
						<li class="<?php echo esc_attr( $border ); ?> border-secondary/80 border-solid">
							<a class="ts-nav-link block px-2 py-6" href="<?php echo esc_url( $link['url'] ); ?>">
								<?php echo esc_html( ! empty( $link['title'] ) ? $link['title'] : $link['url'] ); ?>
							</a>
						</li>
						<?php
					endforeach;
					?>
				</ul>
				<?php
			elseif ( has_nav_menu( 'header' ) ) :
				wp_nav_menu(
					array(
						'theme_location' => 'header',
						'container'      => false,
						'menu_class'     => 'm-0 flex list-none flex-col p-0 [&>li]:border-b [&>li]:border-secondary/80 [&>li]:border-solid [&>li:first-child]:border-t [&>li>a]:block [&>li>a]:px-2 [&>li>a]:py-6 [&>li>a]:font-display [&>li>a]:text-base [&>li>a]:leading-none [&>li>a]:text-white [&>li>a]:no-underline [&>li>a]:hover:underline [&>li>a]:focus-visible:underline',
						'fallback_cb'    => false,
						'depth'          => 1,
					)
				);
			endif;
			?>
		</nav>

		<div class="mt-auto flex flex-col gap-8 px-4 pb-10 pt-4">
			<div class="flex flex-col gap-4">
				<p class="m-0 font-sans text-xs font-semibold uppercase leading-normal text-white"><?php esc_html_e( 'Follow us', 'travelseen' ); ?></p>
				<?php travelseen_the_social_icons( 'm-0 flex list-none items-center gap-3 p-0', 26 ); ?>
			</div>
			<?php travelseen_the_subscribe_button( $button, 'ts-subscribe-btn w-full' ); ?>
			<p class="m-0 text-center font-display text-xl italic leading-none text-white"><?php echo esc_html( $menu_tagline ); ?></p>
		</div>
	</div>
</header>

<main id="main" class="flex-1">
