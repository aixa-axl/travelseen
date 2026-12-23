<?php
/**
 * Layout: Intro statement.
 *
 * Fields: heading, text, tagline.
 *
 * @package TravelSeen
 */

$heading = get_sub_field( 'heading' );
$text    = get_sub_field( 'text' );
$tagline = get_sub_field( 'tagline' );

$heading = is_string( $heading ) ? trim( $heading ) : '';

if ( '' === $heading && ! $text && ! $tagline ) {
	return;
}
?>
<section class="bg-white text-primary">
	<div class="ts-section justify-center">
		<div class="flex w-full max-w-[604px] flex-col gap-10 text-center">
			<?php if ( '' !== $heading ) : ?>
				<h2 class="m-0 font-display text-[23px] font-normal leading-none text-primary md:text-[30px] xl:text-[36px]">
					<?php echo travelseen_format_title( $heading ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
				</h2>
			<?php endif; ?>
			<?php if ( $text ) : ?>
				<p class="m-0 font-display text-[20px] leading-[1.2] text-primary md:text-[22px] xl:text-2xl">
					<?php echo esc_html( $text ); ?>
				</p>
			<?php endif; ?>
			<?php if ( $tagline ) : ?>
				<p class="m-0 font-display text-[20px] leading-[1.2] text-primary md:text-[22px] xl:text-2xl">
					<?php echo esc_html( $tagline ); ?>
				</p>
			<?php endif; ?>
		</div>
	</div>
</section>
