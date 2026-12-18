<?php
/**
 * Article single — body (flexible ACF blocks).
 *
 * Layouts: text, image, images_2, images_3, cta.
 * Field group: article_sections (standard posts only).
 *
 * @package TravelSeen
 */

if ( ! function_exists( 'have_rows' ) || ! have_rows( 'article_sections' ) ) {
	return;
}

/**
 * Format article body HTML: italics via *asterisks*, bold “Best for:” lines.
 *
 * @param string $body Raw body text.
 * @return string
 */
$ts_article_body_html = static function ( $body ) {
	$body = is_string( $body ) ? trim( $body ) : '';
	if ( '' === $body ) {
		return '';
	}

	$html = wpautop( travelseen_format_title( $body ) );
	$html = preg_replace(
		'/<p>((?:Best\s+for)\s*:?)(\s*)(.*?)<\/p>/iu',
		'<p class="ts-article__best-for"><strong>$1</strong>$2$3</p>',
		$html
	);

	return is_string( $html ) ? $html : '';
};

/**
 * Split body into two column HTML chunks (Figma opening copy).
 * First half of paragraphs → left; remainder → right.
 *
 * @param string $body Raw body text.
 * @return array{0:string,1:string}|null
 */
$ts_article_body_columns = static function ( $body ) use ( $ts_article_body_html ) {
	$html = $ts_article_body_html( $body );
	if ( '' === $html ) {
		return null;
	}

	preg_match_all( '/<p\b[^>]*>.*?<\/p>/isu', $html, $matches );
	$paragraphs = isset( $matches[0] ) ? $matches[0] : array();
	if ( count( $paragraphs ) < 2 ) {
		return null;
	}

	$mid   = (int) ceil( count( $paragraphs ) / 2 );
	$left  = array_slice( $paragraphs, 0, $mid );
	$right = array_slice( $paragraphs, $mid );

	return array(
		implode( '', $left ),
		implode( '', $right ),
	);
};
?>
<section class="ts-article bg-white text-primary" aria-label="<?php esc_attr_e( 'Article', 'travelseen' ); ?>">
	<?php
	while ( have_rows( 'article_sections' ) ) :
		the_row();
		$layout = get_row_layout();

		if ( 'text' === $layout ) :
			$heading  = get_sub_field( 'heading', false );
			$subtitle = get_sub_field( 'subtitle', false );
			$body     = get_sub_field( 'body', false );
			$heading  = is_string( $heading ) ? trim( $heading ) : '';
			$subtitle = is_string( $subtitle ) ? trim( $subtitle ) : '';
			$body     = is_string( $body ) ? trim( $body ) : '';
			if ( '' === $heading && '' === $subtitle && '' === $body ) {
				continue;
			}
			// Opening / heading-less blocks: two discrete columns (Figma 6329:18018).
			$columns = ( '' === $heading && '' === $subtitle );
			$split   = $columns ? $ts_article_body_columns( $body ) : null;
			?>
			<div class="ts-article__block ts-article__text<?php echo $columns ? ' ts-article__text--columns' : ''; ?>">
				<div class="ts-article__text-inner">
					<?php if ( '' !== $heading || '' !== $subtitle ) : ?>
						<header class="ts-article__text-header">
							<?php if ( '' !== $heading ) : ?>
								<h2 class="ts-article__heading">
									<?php echo nl2br( travelseen_format_title( $heading ), false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
								</h2>
							<?php endif; ?>
							<?php if ( '' !== $subtitle ) : ?>
								<p class="ts-article__subtitle">
									<?php echo nl2br( travelseen_format_title( $subtitle ), false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
								</p>
							<?php endif; ?>
						</header>
					<?php endif; ?>
					<?php if ( is_array( $split ) ) : ?>
						<div class="ts-article__body ts-article__body--split">
							<div class="ts-article__col">
								<?php echo wp_kses_post( $split[0] ); ?>
							</div>
							<div class="ts-article__col">
								<?php echo wp_kses_post( $split[1] ); ?>
							</div>
						</div>
					<?php elseif ( '' !== $body ) : ?>
						<div class="ts-article__body">
							<?php echo wp_kses_post( $ts_article_body_html( $body ) ); ?>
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
			if ( 'edge' === $width ) {
				$width = 'edge';
			} elseif ( 'full' === $width ) {
				$width = 'full';
			} else {
				$width = 'inset';
			}
			if ( ! $url ) {
				continue;
			}
			?>
			<figure class="ts-article__block ts-article__figure ts-article__figure--<?php echo esc_attr( $width ); ?>">
				<div class="ts-article__figure-media">
					<img
						src="<?php echo esc_url( $url ); ?>"
						alt="<?php echo esc_attr( $alt ); ?>"
						class="ts-article__img"
						loading="lazy"
						decoding="async"
					/>
				</div>
				<?php if ( '' !== $caption ) : ?>
					<figcaption class="ts-article__caption"><?php echo esc_html( $caption ); ?></figcaption>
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
			<div class="ts-article__block ts-article__pair">
				<?php foreach ( $urls as $item ) : ?>
					<div class="ts-article__pair-item">
						<img
							src="<?php echo esc_url( $item['url'] ); ?>"
							alt="<?php echo esc_attr( $item['alt'] ); ?>"
							class="ts-article__img"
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
			<div class="ts-article__block ts-article__triple" role="list">
				<?php foreach ( $urls as $item ) : ?>
					<div class="ts-article__triple-item" role="listitem">
						<img
							src="<?php echo esc_url( $item['url'] ); ?>"
							alt="<?php echo esc_attr( $item['alt'] ); ?>"
							class="ts-article__img"
							loading="lazy"
							decoding="async"
						/>
					</div>
				<?php endforeach; ?>
			</div>
			<?php

		elseif ( 'cta' === $layout ) :
			// Default shown; only hide when explicitly off (legacy rows with no value stay visible).
			$show_cta = get_sub_field( 'show_cta' );
			if ( null !== $show_cta && '' !== $show_cta && ! $show_cta ) {
				continue;
			}

			$eyebrow          = get_sub_field( 'eyebrow', false );
			$heading          = get_sub_field( 'heading', false );
			$lead             = get_sub_field( 'lead', false );
			$body             = get_sub_field( 'body', false );
			$cta_label        = get_sub_field( 'cta_label', false );
			$cta_url          = get_sub_field( 'cta_url' );
			$disclosure_title = get_sub_field( 'disclosure_title', false );
			$disclosure_text  = get_sub_field( 'disclosure_text', false );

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
			<div class="ts-article__block ts-bs-article__cta-shell ts-article__cta-shell">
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
