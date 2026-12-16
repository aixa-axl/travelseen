<?php
/**
 * Layout: Been & Seen page hero + intro.
 *
 * Navy wordmark band (header overlays when first) + centered intro copy.
 *
 * Fields: logo, image, heading, text.
 *
 * @package TravelSeen
 */

$logo    = get_sub_field( 'logo' );
$image   = get_sub_field( 'image' );
$heading = get_sub_field( 'heading' );
$text    = get_sub_field( 'text' );

$heading = is_string( $heading ) ? trim( $heading ) : '';
$text    = is_string( $text ) ? trim( $text ) : '';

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

$has_intro = ( '' !== $heading || '' !== $text );

if ( ! $logo_url && ! $image_url && ! $has_intro ) {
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

<?php if ( $has_intro ) : ?>
	<section class="ts-been-seen-intro bg-white text-primary" aria-label="<?php esc_attr_e( 'Introduction', 'travelseen' ); ?>">
		<div class="ts-section justify-center">
			<div class="ts-been-seen-intro__inner flex w-full flex-col items-center text-center">
				<?php if ( '' !== $heading ) : ?>
					<h1 class="ts-been-seen-intro__heading m-0 font-display font-normal leading-[1.1] text-primary">
						<?php echo travelseen_format_title( $heading ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
					</h1>
				<?php endif; ?>

				<?php if ( '' !== $text ) : ?>
					<p class="ts-been-seen-intro__text m-0 font-sans font-normal text-primary">
						<?php echo nl2br( esc_html( $text ) ); ?>
					</p>
				<?php endif; ?>
			</div>
		</div>
	</section>
<?php endif; ?>
