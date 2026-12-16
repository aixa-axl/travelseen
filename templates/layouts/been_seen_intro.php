<?php
/**
 * Layout: Been & Seen intro.
 *
 * Centered display heading + body under the hero wordmark.
 *
 * Fields: heading, text.
 *
 * @package TravelSeen
 */

$heading = get_sub_field( 'heading' );
$text    = get_sub_field( 'text' );

$heading = is_string( $heading ) ? trim( $heading ) : '';
$text    = is_string( $text ) ? trim( $text ) : '';

if ( '' === $heading && '' === $text ) {
	return;
}
?>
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
