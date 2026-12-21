<?php
/**
 * Layout: Travel is in our DNA.
 *
 * Ice band with intro copy + travel specialist brand cards.
 * Mobile: stacked. Tablet: two-up cards. Desktop: three across.
 *
 * Fields: heading, text, specialists_heading, specialists
 * (image, title, text, link).
 *
 * @package TravelSeen
 */

$heading             = get_sub_field( 'heading' );
$text                = get_sub_field( 'text' );
$specialists_heading = get_sub_field( 'specialists_heading' );
$specialists         = get_sub_field( 'specialists' );

$heading             = is_string( $heading ) ? trim( $heading ) : '';
$text                = is_string( $text ) ? trim( $text ) : '';
$specialists_heading = is_string( $specialists_heading ) ? trim( $specialists_heading ) : '';

$paragraphs = array();
if ( '' !== $text ) {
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

$cards = array();
if ( is_array( $specialists ) ) {
	foreach ( $specialists as $row ) {
		$image = isset( $row['image'] ) ? $row['image'] : null;
		$title = isset( $row['title'] ) && is_string( $row['title'] ) ? trim( $row['title'] ) : '';
		$bio   = isset( $row['text'] ) && is_string( $row['text'] ) ? trim( $row['text'] ) : '';
		$link  = isset( $row['link'] ) && is_array( $row['link'] ) ? $row['link'] : array();

		$img_url = travelseen_image_url( $image, 'large' );
		$img_alt = travelseen_image_alt( $image );
		if ( '' === $img_alt && '' !== $title ) {
			$img_alt = $title;
		}

		$link_url    = ! empty( $link['url'] ) ? $link['url'] : '';
		$link_label  = ! empty( $link['title'] ) ? $link['title'] : '';
		$link_target = ! empty( $link['target'] ) ? $link['target'] : '';
		$link_rel    = '_blank' === $link_target ? 'noopener noreferrer' : '';

		if ( ! $img_url && '' === $title && '' === $bio && ! ( $link_url && '' !== $link_label ) ) {
			continue;
		}

		$cards[] = array(
			'img_url'     => $img_url,
			'img_alt'     => $img_alt,
			'title'       => $title,
			'bio'         => $bio,
			'link_url'    => $link_url,
			'link_label'  => $link_label,
			'link_target' => $link_target,
			'link_rel'    => $link_rel,
		);
	}
}

$has_intro = ( '' !== $heading || $paragraphs );
$has_cards = ( '' !== $specialists_heading || $cards );

if ( ! $has_intro && ! $has_cards ) {
	return;
}
?>
<section class="ts-travel-dna" aria-label="<?php esc_attr_e( 'Travel specialists', 'travelseen' ); ?>">
	<div class="ts-travel-dna__inner">
		<?php if ( $has_intro ) : ?>
			<div class="ts-travel-dna__intro">
				<?php if ( '' !== $heading ) : ?>
					<h2 class="ts-travel-dna__heading">
						<?php echo travelseen_format_title( $heading ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
					</h2>
				<?php endif; ?>

				<?php if ( $paragraphs ) : ?>
					<div class="ts-travel-dna__copy">
						<?php foreach ( $paragraphs as $paragraph ) : ?>
							<p><?php echo nl2br( esc_html( $paragraph ) ); ?></p>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $has_cards ) : ?>
			<div class="ts-travel-dna__specialists">
				<?php if ( '' !== $specialists_heading ) : ?>
					<h3 class="ts-travel-dna__specialists-heading">
						<?php echo travelseen_format_title( $specialists_heading ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
					</h3>
				<?php endif; ?>

				<?php if ( $cards ) : ?>
					<ul class="ts-travel-dna__grid">
						<?php foreach ( $cards as $card ) : ?>
							<li class="ts-travel-dna__card">
								<?php if ( $card['img_url'] ) : ?>
									<div class="ts-travel-dna__media">
										<img
											src="<?php echo esc_url( $card['img_url'] ); ?>"
											alt="<?php echo esc_attr( $card['img_alt'] ); ?>"
											class="ts-travel-dna__img"
											loading="lazy"
											decoding="async"
										/>
									</div>
								<?php endif; ?>

								<div class="ts-travel-dna__body">
									<?php if ( '' !== $card['title'] ) : ?>
										<h4 class="ts-travel-dna__card-title">
											<?php echo travelseen_format_title( $card['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
										</h4>
									<?php endif; ?>
									<?php if ( '' !== $card['bio'] ) : ?>
										<p class="ts-travel-dna__card-text"><?php echo esc_html( $card['bio'] ); ?></p>
									<?php endif; ?>
									<?php if ( $card['link_url'] && '' !== $card['link_label'] ) : ?>
										<a
											class="ts-travel-dna__card-link"
											href="<?php echo esc_url( $card['link_url'] ); ?>"
											<?php echo $card['link_target'] ? ' target="' . esc_attr( $card['link_target'] ) . '"' : ''; ?>
											<?php echo $card['link_rel'] ? ' rel="' . esc_attr( $card['link_rel'] ) . '"' : ''; ?>
										><?php echo esc_html( $card['link_label'] ); ?></a>
									<?php endif; ?>
								</div>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
