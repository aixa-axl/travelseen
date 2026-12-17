<?php
/**
 * Layout: Start a conversation.
 *
 * Full-bleed background with a centered navy card.
 * Title + text at the top; eyebrow + link at the bottom.
 * Desktop card height: 524px.
 *
 * Fields: background, heading, text, eyebrow, link.
 *
 * @package TravelSeen
 */

$background = get_sub_field( 'background' );
$heading    = get_sub_field( 'heading' );
$text       = get_sub_field( 'text' );
$eyebrow    = get_sub_field( 'eyebrow' );
$link       = get_sub_field( 'link' );

$bg_url = travelseen_image_url( $background, 'full' );
$bg_alt = travelseen_image_alt( $background );

$heading = is_string( $heading ) ? trim( $heading ) : '';
$text    = is_string( $text ) ? trim( $text ) : '';
$eyebrow = is_string( $eyebrow ) ? trim( $eyebrow ) : '';

$cta_url    = ! empty( $link['url'] ) ? $link['url'] : '';
$cta_label  = ! empty( $link['title'] ) ? $link['title'] : '';
$cta_target = ! empty( $link['target'] ) ? $link['target'] : '';
$cta_rel    = '_blank' === $cta_target ? 'noopener noreferrer' : '';

$has_cta  = ( $cta_url && '' !== $cta_label );
$has_copy = ( '' !== $heading || '' !== $text || '' !== $eyebrow || $has_cta );

if ( ! $bg_url && ! $has_copy ) {
	return;
}
?>
<section class="ts-wwu-cta" aria-label="<?php esc_attr_e( 'Start a conversation', 'travelseen' ); ?>">
	<?php if ( $bg_url ) : ?>
		<img
			src="<?php echo esc_url( $bg_url ); ?>"
			alt="<?php echo esc_attr( $bg_alt ); ?>"
			class="ts-wwu-cta__bg"
			loading="lazy"
			decoding="async"
		/>
	<?php endif; ?>

	<div class="ts-wwu-cta__shell">
		<?php if ( $has_copy ) : ?>
			<div class="ts-wwu-cta__card">
				<div class="ts-wwu-cta__top">
					<?php if ( '' !== $heading ) : ?>
						<h2 class="ts-wwu-cta__heading">
							<?php echo travelseen_format_title( $heading ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
						</h2>
					<?php endif; ?>

					<?php if ( '' !== $text ) : ?>
						<p class="ts-wwu-cta__text"><?php echo nl2br( esc_html( $text ) ); ?></p>
					<?php endif; ?>
				</div>

				<?php if ( '' !== $eyebrow || $has_cta ) : ?>
					<div class="ts-wwu-cta__bottom">
						<?php if ( '' !== $eyebrow ) : ?>
							<p class="ts-wwu-cta__eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
						<?php endif; ?>

						<?php if ( $has_cta ) : ?>
							<a
								class="ts-wwu-cta__link"
								href="<?php echo esc_url( $cta_url ); ?>"
								<?php echo $cta_target ? ' target="' . esc_attr( $cta_target ) . '"' : ''; ?>
								<?php echo $cta_rel ? ' rel="' . esc_attr( $cta_rel ) . '"' : ''; ?>
							><?php echo esc_html( $cta_label ); ?></a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
