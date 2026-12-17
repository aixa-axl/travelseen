<?php
/**
 * Layout: Work with us editorial showcase.
 *
 * Navy band with eyebrow + heading and a phone-mockup carousel.
 * Desktop: title left, phones right (slight overlap, left on top).
 * Mobile/tablet: centered title, horizontal scroll phones.
 *
 * Fields: eyebrow, heading, phones (repeater → image).
 *
 * @package TravelSeen
 */

$eyebrow = get_sub_field( 'eyebrow' );
$heading = get_sub_field( 'heading' );
$phones  = get_sub_field( 'phones' );

$eyebrow = is_string( $eyebrow ) ? trim( $eyebrow ) : '';
$heading = is_string( $heading ) ? trim( $heading ) : '';

$slides = array();
if ( is_array( $phones ) ) {
	foreach ( $phones as $row ) {
		if ( empty( $row['image'] ) ) {
			continue;
		}
		$url = travelseen_image_url( $row['image'], 'large' );
		if ( ! $url ) {
			continue;
		}
		$slides[] = array(
			'url' => $url,
			'alt' => travelseen_image_alt( $row['image'] ),
		);
	}
}

if ( '' === $eyebrow && '' === $heading && ! $slides ) {
	return;
}

$slide_count = count( $slides );
?>
<section
	class="ts-wwu-editorial bg-primary text-white"
	aria-label="<?php esc_attr_e( 'Editorial formats', 'travelseen' ); ?>"
	<?php echo $slide_count > 1 ? ' data-wwu-phones' : ''; ?>
>
	<div class="ts-wwu-editorial__inner">
		<?php if ( '' !== $eyebrow || '' !== $heading ) : ?>
			<header class="ts-wwu-editorial__header">
				<?php if ( '' !== $eyebrow ) : ?>
					<p class="ts-wwu-editorial__eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
				<?php endif; ?>
				<?php if ( '' !== $heading ) : ?>
					<h2 class="ts-wwu-editorial__heading">
						<?php echo travelseen_format_title( $heading ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
					</h2>
				<?php endif; ?>
			</header>
		<?php endif; ?>

		<?php if ( $slides ) : ?>
			<div class="ts-wwu-editorial__showcase">
				<div
					class="ts-wwu-editorial__track"
					data-wwu-phones-track
					role="list"
				>
					<?php foreach ( $slides as $index => $slide ) : ?>
						<figure
							class="ts-wwu-editorial__phone"
							role="listitem"
							style="--ts-phone-z: <?php echo esc_attr( (string) ( $slide_count - $index ) ); ?>"
						>
							<img
								src="<?php echo esc_url( $slide['url'] ); ?>"
								alt="<?php echo esc_attr( $slide['alt'] ); ?>"
								class="ts-wwu-editorial__phone-img"
								loading="<?php echo 0 === $index ? 'eager' : 'lazy'; ?>"
								decoding="async"
							/>
						</figure>
					<?php endforeach; ?>
				</div>

				<?php if ( $slide_count > 1 ) : ?>
					<div
						class="ts-wwu-editorial__pager"
						role="tablist"
						aria-label="<?php esc_attr_e( 'Phone examples', 'travelseen' ); ?>"
						data-wwu-phones-pager
					>
						<?php for ( $i = 0; $i < $slide_count; $i++ ) : ?>
							<button
								type="button"
								class="ts-wwu-editorial__dot<?php echo 0 === $i ? ' is-active' : ''; ?>"
								data-wwu-phones-dot
								data-index="<?php echo esc_attr( (string) $i ); ?>"
								role="tab"
								aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>"
								aria-label="<?php echo esc_attr( sprintf( /* translators: %d: slide number */ __( 'Example %d', 'travelseen' ), $i + 1 ) ); ?>"
							></button>
						<?php endfor; ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
