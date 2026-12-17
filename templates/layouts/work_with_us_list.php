<?php
/**
 * Layout: Who we'd love to work with.
 *
 * Light band with heading + ruled list.
 * Mobile/tablet: stacked. Desktop: heading left, list right.
 *
 * Fields: heading, items (repeater → text).
 *
 * @package TravelSeen
 */

$heading = get_sub_field( 'heading' );
$items   = get_sub_field( 'items' );

$heading = is_string( $heading ) ? trim( $heading ) : '';

$lines = array();
if ( is_array( $items ) ) {
	foreach ( $items as $row ) {
		$text = isset( $row['text'] ) && is_string( $row['text'] ) ? trim( $row['text'] ) : '';
		if ( '' !== $text ) {
			$lines[] = $text;
		}
	}
}

if ( '' === $heading && ! $lines ) {
	return;
}
?>
<section class="ts-wwu-list bg-secondary text-primary" aria-label="<?php esc_attr_e( 'Who we work with', 'travelseen' ); ?>">
	<div class="ts-wwu-list__inner">
		<?php if ( '' !== $heading ) : ?>
			<h2 class="ts-wwu-list__heading">
				<?php echo travelseen_format_title( $heading ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
			</h2>
		<?php endif; ?>

		<?php if ( $lines ) : ?>
			<ul class="ts-wwu-list__items">
				<?php foreach ( $lines as $line ) : ?>
					<li class="ts-wwu-list__item">
						<?php echo travelseen_format_title( $line ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
