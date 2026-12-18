<?php
/**
 * Layout: Legal text.
 *
 * Simple title + rich text body for Privacy, Terms, etc.
 * Fields: title, content (WYSIWYG — bold, lists, links, H2/H3).
 *
 * @package TravelSeen
 */

$title   = get_sub_field( 'title' );
$content = get_sub_field( 'content' );

$title   = is_string( $title ) ? trim( $title ) : '';
$content = is_string( $content ) ? trim( $content ) : '';

if ( '' === $title && '' === $content ) {
	return;
}
?>
<section class="ts-legal bg-white text-primary" aria-label="<?php echo $title ? esc_attr( wp_strip_all_tags( $title ) ) : esc_attr__( 'Legal', 'travelseen' ); ?>">
	<div class="ts-section ts-legal__inner">
		<?php if ( '' !== $title ) : ?>
			<h1 class="ts-legal__title">
				<?php echo travelseen_format_title( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
			</h1>
		<?php endif; ?>

		<?php if ( '' !== $content ) : ?>
			<div class="ts-legal__content">
				<?php echo wp_kses_post( $content ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
