<?php
/**
 * Layout: As seen on social (Smash Balloon Instagram grid).
 *
 * Fields: heading, heading_emphasis, shortcode.
 *
 * @package TravelSeen
 */

$heading          = get_sub_field( 'heading' );
$heading_emphasis = travelseen_heading_emphasis( get_sub_field( 'heading_emphasis' ) );
$shortcode        = get_sub_field( 'shortcode' );

$shortcode = is_string( $shortcode ) ? trim( $shortcode ) : '';

if ( '' === $shortcode ) {
	return;
}
?>
<section class="bg-white text-primary">
	<div class="ts-section items-stretch gap-[18px] xl:gap-6">
		<?php if ( $heading || $heading_emphasis ) : ?>
			<header class="w-full text-left text-primary">
				<h2 class="m-0 font-display text-[23px] leading-none xl:text-[36px]">
					<?php if ( $heading ) : ?>
						<span><?php echo esc_html( $heading ); ?></span>
					<?php endif; ?>
					<?php if ( $heading_emphasis ) : ?>
						<em class="font-display text-[36px] italic leading-none"><?php echo esc_html( $heading_emphasis ); ?></em>
					<?php endif; ?>
				</h2>
			</header>
		<?php endif; ?>

		<div class="ts-social w-full">
			<?php echo do_shortcode( $shortcode ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Smash Balloon shortcode HTML. ?>
		</div>
	</div>
</section>
