<?php
/**
 * Layout: Work with us editorial showcase.
 *
 * Navy band. Desktop: white title card left + composite phone-strip slides.
 * Mobile/tablet: centered white title, full-width slides, segment pager.
 *
 * Fields: eyebrow, heading, phones (repeater → image). Each image should
 * show the full 3-phone strip for that slide.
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
		$slide_eyebrow = isset( $row['eyebrow'] ) && is_string( $row['eyebrow'] ) ? trim( $row['eyebrow'] ) : '';
		$slide_heading = isset( $row['heading'] ) && is_string( $row['heading'] ) ? trim( $row['heading'] ) : '';
		$slide_title = '' !== $slide_heading ? $slide_heading : $heading;
		$layout      = 'default';
		$layout_key  = strtolower( $slide_title );
		if ( false !== strpos( $layout_key, 'newsletter' ) ) {
			$layout = 'newsletter';
		} elseif ( false !== strpos( $layout_key, 'podcast' ) ) {
			$layout = 'podcast';
		} elseif ( false !== strpos( $layout_key, 'content trip' ) || false !== strpos( $layout_key, 'creator' ) ) {
			$layout = 'trips';
		} elseif ( false !== strpos( $layout_key, 'event' ) ) {
			$layout = 'events';
		} elseif ( false !== strpos( $layout_key, 'social' ) ) {
			$layout = 'social';
		} elseif ( false !== strpos( $layout_key, 'editorial' ) ) {
			$layout = 'editorial';
		}
		$slides[] = array(
			'url'     => $url,
			'alt'     => travelseen_image_alt( $row['image'] ),
			'eyebrow' => '' !== $slide_eyebrow ? $slide_eyebrow : $eyebrow,
			'heading' => $slide_title,
			'layout'  => $layout,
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
		<?php
		$has_slide_copy = false;
		foreach ( $slides as $slide ) {
			if ( '' !== $slide['eyebrow'] || '' !== $slide['heading'] ) {
				$has_slide_copy = true;
				break;
			}
		}
		?>
		<?php if ( $has_slide_copy || '' !== $eyebrow || '' !== $heading ) : ?>
			<header class="ts-wwu-editorial__header">
				<?php if ( $slides ) : ?>
					<?php foreach ( $slides as $index => $slide ) : ?>
						<div
							class="ts-wwu-editorial__header-item<?php echo 0 === $index ? ' is-active' : ''; ?>"
							data-wwu-phones-copy
							data-index="<?php echo esc_attr( (string) $index ); ?>"
							<?php echo 0 === $index ? '' : ' hidden'; ?>
						>
							<?php if ( '' !== $slide['eyebrow'] ) : ?>
								<p class="ts-wwu-editorial__eyebrow"><?php echo esc_html( $slide['eyebrow'] ); ?></p>
							<?php endif; ?>
							<?php if ( '' !== $slide['heading'] ) : ?>
								<h2 class="ts-wwu-editorial__heading">
									<?php echo travelseen_format_title( $slide['heading'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
								</h2>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				<?php else : ?>
					<?php if ( '' !== $eyebrow ) : ?>
						<p class="ts-wwu-editorial__eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
					<?php endif; ?>
					<?php if ( '' !== $heading ) : ?>
						<h2 class="ts-wwu-editorial__heading">
							<?php echo travelseen_format_title( $heading ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
						</h2>
					<?php endif; ?>
				<?php endif; ?>
			</header>
		<?php endif; ?>

		<?php if ( $slides ) : ?>
			<div class="ts-wwu-editorial__showcase">
				<div class="ts-wwu-editorial__viewport" data-wwu-phones-track>
					<?php foreach ( $slides as $index => $slide ) : ?>
						<figure
							class="ts-wwu-editorial__slide ts-wwu-editorial__slide--<?php echo esc_attr( $slide['layout'] ); ?><?php echo 0 === $index ? ' is-active' : ''; ?>"
							data-wwu-phones-slide
							data-index="<?php echo esc_attr( (string) $index ); ?>"
							<?php echo 0 === $index ? '' : ' hidden'; ?>
						>
							<?php if ( 'newsletter' === $slide['layout'] ) : ?>
								<img
									src="<?php echo esc_url( TRAVELSEEN_URI . '/assets/images/wwu-newsletter-site.png' ); ?>"
									alt=""
									class="ts-wwu-editorial__news-site"
									loading="eager"
									decoding="async"
								/>
								<img
									src="<?php echo esc_url( TRAVELSEEN_URI . '/assets/images/wwu-newsletter-phone.png' ); ?>"
									alt="<?php echo esc_attr( $slide['alt'] ); ?>"
									class="ts-wwu-editorial__news-phone"
									loading="eager"
									decoding="async"
								/>
							<?php else : ?>
								<img
									src="<?php echo esc_url( $slide['url'] ); ?>"
									alt="<?php echo esc_attr( $slide['alt'] ); ?>"
									class="ts-wwu-editorial__slide-img"
									loading="eager"
									decoding="async"
								/>
							<?php endif; ?>
						</figure>
					<?php endforeach; ?>
				</div>

				<?php if ( $slide_count > 1 ) : ?>
					<div
						class="ts-wwu-editorial__pager"
						role="tablist"
						aria-label="<?php esc_attr_e( 'Editorial examples', 'travelseen' ); ?>"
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
