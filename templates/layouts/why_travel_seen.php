<?php
/**
 * Layout: Why Travel Seen.
 *
 * Navy band with white panel.
 * Mobile/tablet: image above centered copy.
 * Desktop: image left, copy right (body in two columns).
 *
 * Fields: image, heading, subtitle, text.
 *
 * @package TravelSeen
 */

$image    = get_sub_field( 'image' );
$heading  = get_sub_field( 'heading' );
$subtitle = get_sub_field( 'subtitle' );
$text     = get_sub_field( 'text' );

$image_url = travelseen_image_url( $image, 'large' );
$image_alt = travelseen_image_alt( $image );

$heading  = is_string( $heading ) ? trim( $heading ) : '';
$subtitle = is_string( $subtitle ) ? trim( $subtitle ) : '';
$text     = is_string( $text ) ? trim( $text ) : '';

$paragraphs = array();
if ( '' !== $text ) {
	// Normalise ACF/Windows newlines and accidental <br> pairs into blank-line splits.
	$normalized = str_replace( array( "\r\n", "\r" ), "\n", $text );
	$normalized = preg_replace( '/<br\s*\/?>\s*<br\s*\/?>/i', "\n\n", $normalized );
	$normalized = wp_strip_all_tags( $normalized );
	$chunks     = preg_split( '/\n\s*\n+/', $normalized ) ?: array();
	foreach ( $chunks as $chunk ) {
		$chunk = trim( $chunk );
		if ( '' !== $chunk ) {
			$paragraphs[] = $chunk;
		}
	}
}

$has_copy = ( '' !== $heading || '' !== $subtitle || $paragraphs );

if ( ! $image_url && ! $has_copy ) {
	return;
}

$is_about_hero = is_page( 'about-us' );
?>
<section class="ts-why-ts bg-primary text-primary<?php echo $is_about_hero ? ' ts-why-ts--about-hero' : ''; ?>" aria-label="<?php esc_attr_e( 'Why Travel Seen', 'travelseen' ); ?>">
	<div class="ts-why-ts__shell">
		<div class="ts-why-ts__panel">
			<?php if ( $image_url ) : ?>
				<div class="ts-why-ts__media">
					<img
						src="<?php echo esc_url( $image_url ); ?>"
						alt="<?php echo esc_attr( $image_alt ); ?>"
						class="ts-why-ts__img"
						loading="lazy"
						decoding="async"
					/>
				</div>
			<?php endif; ?>

			<?php if ( $has_copy ) : ?>
				<div class="ts-why-ts__copy">
					<?php if ( '' !== $heading || '' !== $subtitle ) : ?>
						<header class="ts-why-ts__header">
							<?php if ( '' !== $heading ) : ?>
								<h2 class="ts-why-ts__heading">
									<?php echo travelseen_format_title( $heading ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
								</h2>
							<?php endif; ?>
							<?php if ( '' !== $subtitle ) : ?>
								<p class="ts-why-ts__subtitle">
									<?php echo travelseen_format_title( $subtitle ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
								</p>
							<?php endif; ?>
						</header>
					<?php endif; ?>

					<?php if ( $paragraphs ) : ?>
						<div class="ts-why-ts__text">
							<?php foreach ( $paragraphs as $paragraph ) : ?>
								<p><?php echo nl2br( esc_html( $paragraph ) ); ?></p>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
