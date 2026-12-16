<?php
/**
 * Layout: Been & Seen page hero.
 *
 * Navy wordmark band (header overlays when first).
 *
 * Fields: logo, image.
 *
 * @package TravelSeen
 */

$logo  = get_sub_field( 'logo' );
$image = get_sub_field( 'image' );

$logo_url = travelseen_image_url( $logo, 'full' );
$logo_alt = travelseen_image_alt( $logo );
if ( ! $logo_url ) {
	$logo_url = TRAVELSEEN_URI . '/assets/images/logo-been-seen-white.svg';
	$logo_alt = __( 'Been & Seen', 'travelseen' );
} elseif ( '' === $logo_alt || $logo_alt === get_bloginfo( 'name' ) ) {
	$logo_alt = __( 'Been & Seen', 'travelseen' );
}

$image_url = travelseen_image_url( $image, 'full' );
$image_alt = travelseen_image_alt( $image );

if ( ! $logo_url && ! $image_url ) {
	return;
}
?>
<section
	class="ts-been-seen-hero relative w-full overflow-hidden bg-primary text-white"
	aria-label="<?php esc_attr_e( 'Been & Seen', 'travelseen' ); ?>"
>
	<div class="ts-been-seen-hero__band relative flex w-full items-center justify-center">
		<?php if ( $image_url ) : ?>
			<img
				src="<?php echo esc_url( $image_url ); ?>"
				alt="<?php echo esc_attr( $image_alt ); ?>"
				class="absolute inset-0 size-full object-cover"
			/>
			<div class="absolute inset-0 bg-primary/55" aria-hidden="true"></div>
		<?php endif; ?>

		<?php if ( $logo_url ) : ?>
			<img
				src="<?php echo esc_url( $logo_url ); ?>"
				alt="<?php echo esc_attr( $logo_alt ); ?>"
				class="ts-been-seen-hero__logo relative z-10 h-auto w-full"
			/>
		<?php endif; ?>
	</div>
</section>
