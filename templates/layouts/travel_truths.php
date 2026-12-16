<?php
/**
 * Layout: Jen's Travel Truths (Smash Balloon Instagram).
 *
 * Desktop/tablet-xl: copy left, feed right.
 * Mobile/tablet: stacked, centered copy above feed.
 *
 * Fields: heading, text, link, shortcode.
 *
 * @package TravelSeen
 */

$heading   = get_sub_field( 'heading' );
$text      = get_sub_field( 'text' );
$link      = get_sub_field( 'link' );
$shortcode = get_sub_field( 'shortcode' );

$heading   = is_string( $heading ) ? trim( $heading ) : '';
$text      = is_string( $text ) ? trim( $text ) : '';
$shortcode = is_string( $shortcode ) ? trim( $shortcode ) : '';

$cta_url    = ! empty( $link['url'] ) ? $link['url'] : '';
$cta_label  = ! empty( $link['title'] ) ? $link['title'] : '';
$cta_target = ! empty( $link['target'] ) ? $link['target'] : '';
$cta_rel    = '_blank' === $cta_target ? 'noopener noreferrer' : '';

if ( '' === $shortcode ) {
	return;
}

$has_copy = ( '' !== $heading || '' !== $text || ( $cta_url && '' !== $cta_label ) );
?>
<section class="bg-secondary text-primary">
	<div class="ts-travel-truths mx-auto flex w-full max-w-site flex-col gap-4 px-6 py-10 md:gap-6 md:px-5 xl:flex-row xl:items-stretch xl:justify-between xl:gap-14 xl:px-10 xl:py-10">
		<?php if ( $has_copy ) : ?>
			<div class="ts-travel-truths__copy flex w-full flex-col items-center gap-1.5 text-center text-primary xl:w-[min(337px,30%)] xl:shrink-0 xl:items-start xl:gap-5 xl:self-stretch xl:py-10 xl:text-left">
				<?php if ( '' !== $heading ) : ?>
					<h2 class="m-0 font-display text-[23px] font-normal leading-none xl:text-[36px]">
						<?php echo esc_html( $heading ); ?>
					</h2>
				<?php endif; ?>

				<?php if ( '' !== $text || ( $cta_url && '' !== $cta_label ) ) : ?>
					<div class="flex w-full max-w-[337px] flex-col items-center gap-4 xl:flex-1 xl:items-start xl:justify-between xl:gap-0">
						<?php if ( '' !== $text ) : ?>
							<p class="m-0 w-full font-sans text-xs leading-normal text-primary xl:text-sm">
								<?php echo esc_html( $text ); ?>
							</p>
						<?php endif; ?>

						<?php if ( $cta_url && '' !== $cta_label ) : ?>
							<a
								class="inline-block font-sans text-sm leading-normal text-primary no-underline transition hover:opacity-80 xl:text-base"
								href="<?php echo esc_url( $cta_url ); ?>"
								<?php echo $cta_target ? ' target="' . esc_attr( $cta_target ) . '"' : ''; ?>
								<?php echo $cta_rel ? ' rel="' . esc_attr( $cta_rel ) . '"' : ''; ?>
							>
								<?php echo esc_html( $cta_label ); ?>
							</a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="ts-travel-truths__feed ts-social w-full min-w-0 xl:flex-1">
			<?php echo do_shortcode( $shortcode ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Smash Balloon shortcode HTML. ?>
		</div>
	</div>
</section>
