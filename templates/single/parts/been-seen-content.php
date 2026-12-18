<?php
/**
 * Been & Seen single — article content (flexible ACF blocks).
 *
 * Layouts: text, image, images_2, images_3, cta.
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
			<div class="ts-bs-article__block ts-bs-article__triple-wrap" data-bs-triple>
				<div class="ts-bs-article__triple" data-bs-triple-track role="list">
					<?php foreach ( $urls as $index => $item ) : ?>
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
				<div class="ts-bs-article__triple-dots md:hidden" data-bs-triple-dots role="tablist" aria-label="<?php esc_attr_e( 'Gallery slides', 'travelseen' ); ?>">
					<?php foreach ( $urls as $index => $item ) : ?>
						<button
							type="button"
							class="ts-bs-article__triple-dot<?php echo 0 === (int) $index ? ' is-active' : ''; ?>"
							data-bs-triple-dot
							data-index="<?php echo esc_attr( (string) $index ); ?>"
							aria-label="<?php echo esc_attr( sprintf( /* translators: %d: slide number */ __( 'Go to image %d', 'travelseen' ), $index + 1 ) ); ?>"
							aria-selected="<?php echo 0 === (int) $index ? 'true' : 'false'; ?>"
						></button>
					<?php endforeach; ?>
				</div>
			</div>
			<?php

		elseif ( 'cta' === $layout ) :
			// Default shown; only hide when explicitly off (legacy rows with no value stay visible).
			$show_cta = get_sub_field( 'show_cta' );
			if ( null !== $show_cta && '' !== $show_cta && ! $show_cta ) {
				continue;
			}

			$eyebrow           = get_sub_field( 'eyebrow', false );
			$heading           = get_sub_field( 'heading', false );
			$lead              = get_sub_field( 'lead', false );
			$body              = get_sub_field( 'body', false );
			$cta_label         = get_sub_field( 'cta_label', false );
			$cta_url           = get_sub_field( 'cta_url' );
			$disclosure_title  = get_sub_field( 'disclosure_title', false );
			$disclosure_text   = get_sub_field( 'disclosure_text', false );

			$eyebrow          = is_string( $eyebrow ) ? trim( $eyebrow ) : '';
			$heading          = is_string( $heading ) ? trim( $heading ) : '';
			$lead             = is_string( $lead ) ? trim( $lead ) : '';
			$body             = is_string( $body ) ? trim( $body ) : '';
			$cta_label        = is_string( $cta_label ) ? trim( $cta_label ) : '';
			$cta_url          = is_string( $cta_url ) ? trim( $cta_url ) : '';
			$disclosure_title = is_string( $disclosure_title ) ? trim( $disclosure_title ) : '';
			$disclosure_text  = is_string( $disclosure_text ) ? trim( $disclosure_text ) : '';

			if ( '' === $heading && '' === $body && '' === $cta_label && '' === $disclosure_text ) {
				continue;
			}

			$has_disclosure = ( '' !== $disclosure_title || '' !== $disclosure_text );
			$cta_class      = 'ts-bs-article__cta' . ( $has_disclosure ? '' : ' ts-bs-article__cta--no-disclosure' );

			$post_id = get_the_ID();
			$topics  = travelseen_post_topic_items( $post_id, 0 );
			?>
			<div class="ts-bs-article__block ts-bs-article__cta-shell">
				<section class="<?php echo esc_attr( $cta_class ); ?>" aria-label="<?php esc_attr_e( 'Plan your trip', 'travelseen' ); ?>">
					<div class="ts-bs-article__cta-top">
						<div class="ts-bs-article__cta-copy">
							<?php if ( '' !== $eyebrow ) : ?>
								<p class="ts-bs-article__cta-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
							<?php endif; ?>
							<?php if ( '' !== $heading ) : ?>
								<h2 class="ts-bs-article__cta-heading">
									<?php echo travelseen_format_title( $heading ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
								</h2>
							<?php endif; ?>
							<?php if ( '' !== $lead ) : ?>
								<p class="ts-bs-article__cta-lead"><?php echo travelseen_format_title( $lead ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></p>
							<?php endif; ?>
							<?php if ( '' !== $body ) : ?>
								<div class="ts-bs-article__cta-body">
									<?php echo wp_kses_post( wpautop( travelseen_format_title( $body ) ) ); ?>
								</div>
							<?php endif; ?>
							<?php if ( '' !== $cta_label && '' !== $cta_url ) : ?>
								<p class="ts-bs-article__cta-action">
									<a class="ts-bs-article__cta-link" href="<?php echo esc_url( $cta_url ); ?>">
										<span><?php echo esc_html( $cta_label ); ?></span>
										<span class="ts-bs-article__cta-arrow" aria-hidden="true">→</span>
									</a>
								</p>
							<?php elseif ( '' !== $cta_label ) : ?>
								<p class="ts-bs-article__cta-action">
									<span class="ts-bs-article__cta-link ts-bs-article__cta-link--static">
										<span><?php echo esc_html( $cta_label ); ?></span>
										<span class="ts-bs-article__cta-arrow" aria-hidden="true">→</span>
									</span>
								</p>
							<?php endif; ?>
						</div>

						<?php if ( $topics ) : ?>
							<p class="ts-bs-article__cta-tags">
								<?php
								$i = 0;
								foreach ( $topics as $topic ) :
									$name = isset( $topic['name'] ) ? (string) $topic['name'] : '';
									$url  = isset( $topic['url'] ) ? (string) $topic['url'] : '';
									if ( '' === $name ) {
										continue;
									}
									if ( $i > 0 ) {
										echo '<span class="sr-only">, </span>';
									}
									if ( '' !== $url ) :
										?>
										<a class="ts-bs-article__cta-tag-link" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $name ); ?></a>
									<?php else : ?>
										<span><?php echo esc_html( $name ); ?></span>
									<?php endif; ?>
									<?php
									++$i;
								endforeach;
								?>
							</p>
						<?php endif; ?>
					</div>

					<?php if ( '' !== $disclosure_title || '' !== $disclosure_text ) : ?>
						<div class="ts-bs-article__cta-disclosure">
							<?php if ( '' !== $disclosure_title ) : ?>
								<p class="ts-bs-article__cta-disclosure-title"><?php echo esc_html( $disclosure_title ); ?></p>
							<?php endif; ?>
							<?php if ( '' !== $disclosure_text ) : ?>
								<p class="ts-bs-article__cta-disclosure-text"><?php echo esc_html( $disclosure_text ); ?></p>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</section>
			</div>
			<?php
		endif;
	endwhile;
	?>
</section>
