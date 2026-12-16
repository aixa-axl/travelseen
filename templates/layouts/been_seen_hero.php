<?php
/**
 * Layout: Been & Seen page hero + intro.
 *
 * Navy wordmark band (header overlays when first) + centered intro copy.
 *
 * Fields: heading, text.
 *
 * @package TravelSeen
 */

$heading = get_sub_field( 'heading' );
$text    = get_sub_field( 'text' );

$heading = is_string( $heading ) ? trim( $heading ) : '';
$text    = is_string( $text ) ? trim( $text ) : '';

$logo_white = TRAVELSEEN_URI . '/assets/images/logo-been-seen-white.svg';

$has_intro = ( '' !== $heading || '' !== $text );
?>
<section
	class="ts-been-seen-hero relative w-full overflow-hidden bg-primary text-white"
	aria-label="<?php esc_attr_e( 'Been & Seen', 'travelseen' ); ?>"
>
	<div class="ts-been-seen-hero__band relative flex w-full items-center justify-center">
		<img
			src="<?php echo esc_url( $logo_white ); ?>"
			alt="<?php esc_attr_e( 'Been & Seen', 'travelseen' ); ?>"
			class="ts-been-seen-hero__logo relative z-10 h-auto w-full"
			width="596"
			height="207"
		/>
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