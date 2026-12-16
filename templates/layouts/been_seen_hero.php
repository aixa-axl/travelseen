<?php
/**
 * Layout: Been & Seen page hero.
 *
 * Desktop/tablet: navy band + light logo (optional photo).
 * Mobile: white band + dark logo (inverted colourway).
 *
 * Fields: logo, logo_mobile, image.
 *
 * @package TravelSeen
 */

$logo        = get_sub_field( 'logo' );
$logo_mobile = get_sub_field( 'logo_mobile' );
$image       = get_sub_field( 'image' );

$logo_url = travelseen_image_url( $logo, 'full' );
$logo_alt = travelseen_image_alt( $logo );
if ( ! $logo_url ) {
	$logo_url = TRAVELSEEN_URI . '/assets/images/logo-been-seen-white.svg';
	$logo_alt = __( 'Been & Seen', 'travelseen' );
} elseif ( '' === $logo_alt || $logo_alt === get_bloginfo( 'name' ) ) {
	$logo_alt = __( 'Been & Seen', 'travelseen' );
}

$logo_mobile_url = travelseen_image_url( $logo_mobile, 'full' );
$logo_mobile_alt = travelseen_image_alt( $logo_mobile );
if ( ! $logo_mobile_url ) {
	$logo_mobile_url = TRAVELSEEN_URI . '/assets/images/logo-been-seen.png';
	$logo_mobile_alt = __( 'Been & Seen', 'travelseen' );
} elseif ( '' === $logo_mobile_alt || $logo_mobile_alt === get_bloginfo( 'name' ) ) {
	$logo_mobile_alt = __( 'Been & Seen', 'travelseen' );
}

$image_url = travelseen_image_url( $image, 'full' );
$image_alt = travelseen_image_alt( $image );

if ( ! $logo_url && ! $logo_mobile_url && ! $image_url ) {
	return;
}
?>
<section
	class="ts-been-seen-hero relative w-full overflow-hidden bg-white text-primary md:bg-primary md:text-white"
	aria-label="<?php esc_attr_e( 'Been & Seen', 'travelseen' ); ?>"
>
	<div class="ts-been-seen-hero__band relative flex w-full items-center justify-center">
		<?php if ( $image_url ) : ?>
			<img
				src="<?php echo esc_url( $image_url ); ?>"
				alt="<?php echo esc_attr( $image_alt ); ?>"
				class="ts-been-seen-hero__bg absolute inset-0 hidden size-full object-cover md:block"
			/>
			<div class="ts-been-seen-hero__scrim absolute inset-0 hidden bg-primary/55 md:block" aria-hidden="true"></div>
		<?php endif; ?>

		<?php if ( $logo_mobile_url ) : ?>
			<img
				src="<?php echo esc_url( $logo_mobile_url ); ?>"
				alt="<?php echo esc_attr( $logo_mobile_alt ); ?>"
				class="ts-been-seen-hero__logo ts-been-seen-hero__logo--mobile relative z-10 h-auto w-full md:hidden"
			/>
		<?php endif; ?>

		<?php if ( $logo_url ) : ?>
			<img
				src="<?php echo esc_url( $logo_url ); ?>"
				alt="<?php echo esc_attr( $logo_alt ); ?>"
				class="ts-been-seen-hero__logo ts-been-seen-hero__logo--desktop relative z-10 hidden h-auto w-full md:block"
			/>
		<?php endif; ?>
	</div>
</section>
