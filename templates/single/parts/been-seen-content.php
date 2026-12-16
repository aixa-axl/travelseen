<?php
/**
 * Been & Seen single — article content (flexible ACF blocks).
 *
 * Layouts: text, image, images_2, images_3, divider.
 *
 * @package TravelSeen
 */

if ( ! function_exists( 'have_rows' ) || ! have_rows( 'bs_sections' ) ) {
	return;
}
?>
<section class="ts-bs-article bg-white text-primary" aria-label="<?php esc_attr_e( 'Article', 'travelseen' ); ?>">
	<?php
	while ( have_rows( 'bs_sections' ) ) :
		the_row();
		$layout = get_row_layout();

		if ( 'text' === $layout ) :
			$heading = get_sub_field( 'heading', false );
			$body    = get_sub_field( 'body', false );
			$heading = is_string( $heading ) ? trim( $heading ) : '';
			$body    = is_string( $body ) ? trim( $body ) : '';
			if ( '' === $heading && '' === $body ) {
				continue;
			}
			?>
			<div class="ts-bs-article__block ts-bs-article__text">
				<div class="ts-bs-article__text-inner">
					<?php if ( '' !== $heading ) : ?>
						<h2 class="ts-bs-article__heading">
							<?php echo nl2br( travelseen_format_title( $heading ), false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
						</h2>
					<?php endif; ?>
					<?php if ( '' !== $body ) : ?>
						<div class="ts-bs-article__body">
							<?php echo wp_kses_post( wpautop( travelseen_format_title( $body ) ) ); ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
			<?php

		elseif ( 'image' === $layout ) :
			$image   = get_sub_field( 'image' );
			$caption = get_sub_field( 'caption' );
			$width   = get_sub_field( 'width' );
			$url     = travelseen_image_url( $image, 'full' );
			$alt     = travelseen_image_alt( $image );
			$caption = is_string( $caption ) ? trim( $caption ) : '';
			$width   = ( 'full' === $width ) ? 'full' : 'inset';
			if ( ! $url ) {
				continue;
			}
			?>
			<figure class="ts-bs-article__block ts-bs-article__figure ts-bs-article__figure--<?php echo esc_attr( $width ); ?>">
				<div class="ts-bs-article__figure-media">
					<img
						src="<?php echo esc_url( $url ); ?>"
						alt="<?php echo esc_attr( $alt ); ?>"
						class="ts-bs-article__img"
						loading="lazy"
						decoding="async"
					/>
				</div>
				<?php if ( '' !== $caption ) : ?>
					<figcaption class="ts-bs-article__caption"><?php echo esc_html( $caption ); ?></figcaption>
				<?php endif; ?>
			</figure>
			<?php

		elseif ( 'images_2' === $layout ) :
			$images = array(
				get_sub_field( 'image_1' ),
				get_sub_field( 'image_2' ),
			);
			$urls   = array();
			foreach ( $images as $image ) {
				$url = travelseen_image_url( $image, 'full' );
				if ( $url ) {
					$urls[] = array(
						'url' => $url,
						'alt' => travelseen_image_alt( $image ),
					);
				}
			}
			if ( count( $urls ) < 2 ) {
				continue;
			}
			?>
			<div class="ts-bs-article__block ts-bs-article__pair">
				<?php foreach ( $urls as $item ) : ?>
					<div class="ts-bs-article__pair-item">
						<img
							src="<?php echo esc_url( $item['url'] ); ?>"
							alt="<?php echo esc_attr( $item['alt'] ); ?>"
							class="ts-bs-article__img"
							loading="lazy"
							decoding="async"
						/>
					</div>
				<?php endforeach; ?>
			</div>
			<?php

		elseif ( 'images_3' === $layout ) :
			$images = array(
				get_sub_field( 'image_1' ),
				get_sub_field( 'image_2' ),
				get_sub_field( 'image_3' ),
			);
			$urls   = array();
			foreach ( $images as $image ) {
				$url = travelseen_image_url( $image, 'full' );
				if ( $url ) {
					$urls[] = array(
						'url' => $url,
						'alt' => travelseen_image_alt( $image ),
					);
				}
			}
			if ( count( $urls ) < 3 ) {
				continue;
			}
			?>
			<div class="ts-bs-article__block ts-bs-article__triple" role="list">
				<?php foreach ( $urls as $item ) : ?>
					<div class="ts-bs-article__triple-item" role="listitem">
						<img
							src="<?php echo esc_url( $item['url'] ); ?>"
							alt="<?php echo esc_attr( $item['alt'] ); ?>"
							class="ts-bs-article__img"
							loading="lazy"
							decoding="async"
						/>
					</div>
				<?php endforeach; ?>
			</div>
			<?php

		elseif ( 'divider' === $layout ) :
			?>
			<div class="ts-bs-article__block ts-bs-article__divider" aria-hidden="true">
				<span></span><span></span><span></span>
			</div>
			<?php
		endif;
	endwhile;
	?>
</section>
