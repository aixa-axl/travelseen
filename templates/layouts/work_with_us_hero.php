<?php
/**
 * Layout: Work with us hero.
 *
 * Navy band, centered title + subtitle. Transparent header overlays when first.
 * Fields: title, subtitle (*asterisks* → italic).
 *
 * @package TravelSeen
 */

$title    = get_sub_field( 'title' );
$subtitle = get_sub_field( 'subtitle' );

$title    = is_string( $title ) ? trim( $title ) : '';
$subtitle = is_string( $subtitle ) ? trim( $subtitle ) : '';

if ( '' === $title ) {
	$title = 'Work with *us*';
}

if ( '' === $subtitle ) {
	$subtitle = "Let's create something *worth sharing.*";
}

if ( '' === $title && '' === $subtitle ) {
	return;
}
?>
<section class="ts-wwu-hero bg-primary text-white" aria-label="<?php esc_attr_e( 'Work with us', 'travelseen' ); ?>">
	<div class="ts-wwu-hero__inner">
		<?php if ( '' !== $title ) : ?>
			<h1 class="ts-wwu-hero__title">
				<?php echo travelseen_format_title( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
			</h1>
		<?php endif; ?>

		<?php if ( '' !== $subtitle ) : ?>
			<p class="ts-wwu-hero__subtitle">
				<?php echo travelseen_format_title( $subtitle ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
			</p>
		<?php endif; ?>
	</div>
</section>
