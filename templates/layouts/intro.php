<?php
/**
 * Layout: Intro statement.
 *
 * Fields: text, tagline.
 *
 * @package TravelSeen
 */

$text    = get_sub_field( 'text' );
$tagline = get_sub_field( 'tagline' );

if ( ! $text && ! $tagline ) {
	return;
}
?>
<section class="bg-white text-primary">
	<div class="mx-auto flex max-w-site flex-col items-center justify-center px-6 py-16 md:px-10 md:py-20 xl:px-10 xl:py-20">
		<div class="flex w-full max-w-[604px] flex-col gap-8 text-center xl:gap-10">
			<?php if ( $text ) : ?>
				<p class="m-0 font-display text-[20px] leading-[1.2] text-primary md:text-[22px] xl:text-2xl">
					<?php echo esc_html( $text ); ?>
				</p>
			<?php endif; ?>
			<?php if ( $tagline ) : ?>
				<p class="m-0 font-display text-[20px] italic leading-[1.2] text-primary md:text-[22px] xl:text-2xl">
					<?php echo esc_html( $tagline ); ?>
				</p>
			<?php endif; ?>
		</div>
	</div>
</section>
