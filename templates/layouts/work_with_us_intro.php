<?php
/**
 * Layout: Work with us intro.
 *
 * Mobile/tablet: centered copy above a 2-up image row.
 * Desktop: copy left, staggered dual images right.
 *
 * Fields: heading, text, link, image_primary, image_secondary.
 *
 * @package TravelSeen
 */

$heading         = get_sub_field( 'heading' );
$text            = get_sub_field( 'text' );
$link            = get_sub_field( 'link' );
$image_primary   = get_sub_field( 'image_primary' );
$image_secondary = get_sub_field( 'image_secondary' );

$heading = is_string( $heading ) ? trim( $heading ) : '';
$text    = is_string( $text ) ? trim( $text ) : '';

$primary_url = travelseen_image_url( $image_primary, 'large' );
$primary_alt = travelseen_image_alt( $image_primary );
$second_url  = travelseen_image_url( $image_secondary, 'large' );
$second_alt  = travelseen_image_alt( $image_secondary );

$cta_url    = ! empty( $link['url'] ) ? $link['url'] : '';
$cta_label  = ! empty( $link['title'] ) ? $link['title'] : '';
$cta_target = ! empty( $link['target'] ) ? $link['target'] : '';
$cta_rel    = '_blank' === $cta_target ? 'noopener noreferrer' : '';

$paragraphs = array();
if ( '' !== $text ) {
	$chunks = preg_split( '/\n\s*\n/', $text ) ?: array();
	foreach ( $chunks as $chunk ) {
		$chunk = trim( $chunk );
		if ( '' !== $chunk ) {
			$paragraphs[] = $chunk;
		}
	}
}

$has_copy   = ( '' !== $heading || $paragraphs || ( $cta_url && '' !== $cta_label ) );
$has_images = ( $primary_url || $second_url );

if ( ! $has_copy && ! $has_images ) {
	return;
}
?>
<section class="ts-wwu-intro bg-white text-primary" aria-label="<?php esc_attr_e( 'Introduction', 'travelseen' ); ?>">
	<div class="ts-wwu-intro__inner">
		<?php if ( $has_copy ) : ?>
			<div class="ts-wwu-intro__copy">
				<?php if ( '' !== $heading ) : ?>
					<h2 class="ts-wwu-intro__heading">
						<?php echo travelseen_format_title( $heading ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
					</h2>
				<?php endif; ?>

				<?php if ( $paragraphs ) : ?>
					<div class="ts-wwu-intro__text">
						<?php foreach ( $paragraphs as $paragraph ) : ?>
							<p><?php echo nl2br( esc_html( $paragraph ) ); ?></p>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php if ( $cta_url && '' !== $cta_label ) : ?>
					<a
						class="ts-wwu-intro__cta"
						href="<?php echo esc_url( $cta_url ); ?>"
						<?php echo $cta_target ? ' target="' . esc_attr( $cta_target ) . '"' : ''; ?>
						<?php echo $cta_rel ? ' rel="' . esc_attr( $cta_rel ) . '"' : ''; ?>
					><?php echo esc_html( $cta_label ); ?></a>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $has_images ) : ?>
			<div class="ts-wwu-intro__media" aria-hidden="<?php echo $has_copy ? 'false' : 'true'; ?>">
				<?php if ( $primary_url ) : ?>
					<figure class="ts-wwu-intro__figure ts-wwu-intro__figure--primary">
						<img
							src="<?php echo esc_url( $primary_url ); ?>"
							alt="<?php echo esc_attr( $primary_alt ); ?>"
							class="ts-wwu-intro__img"
							loading="lazy"
							decoding="async"
						/>
					</figure>
				<?php endif; ?>

				<?php if ( $second_url ) : ?>
					<figure class="ts-wwu-intro__figure ts-wwu-intro__figure--secondary">
						<img
							src="<?php echo esc_url( $second_url ); ?>"
							alt="<?php echo esc_attr( $second_alt ); ?>"
							class="ts-wwu-intro__img"
							loading="lazy"
							decoding="async"
						/>
					</figure>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
