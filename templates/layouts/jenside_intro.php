<?php
/**
 * Layout: Jenside Track intro (perspective statement).
 *
 * Centered eyebrow + heading + body. Uses shared .ts-section spacing.
 *
 * Fields: eyebrow, heading, text.
 *
 * @package TravelSeen
 */

$eyebrow = get_sub_field( 'eyebrow' );
$heading = get_sub_field( 'heading' );
$text    = get_sub_field( 'text' );

$eyebrow = is_string( $eyebrow ) ? trim( $eyebrow ) : '';
$heading = is_string( $heading ) ? trim( $heading ) : '';
$text    = is_string( $text ) ? trim( $text ) : '';

if ( '' === $eyebrow && '' === $heading && '' === $text ) {
	return;
}
?>
<section class="bg-white text-primary">
	<div class="ts-section justify-center">
		<div class="flex w-full flex-col items-center gap-4 text-center md:gap-8 xl:gap-10">
			<?php if ( '' !== $eyebrow || '' !== $heading ) : ?>
				<div class="flex w-full flex-col items-center gap-1.5 md:gap-4 xl:gap-5">
					<?php if ( '' !== $eyebrow ) : ?>
						<p class="m-0 font-sans text-xs font-semibold uppercase leading-normal text-gold xl:text-sm">
							<?php echo esc_html( $eyebrow ); ?>
						</p>
					<?php endif; ?>
					<?php if ( '' !== $heading ) : ?>
						<h2 class="m-0 font-display text-[23px] font-normal leading-none text-primary md:text-[30px] xl:text-[36px]">
							<?php echo esc_html( $heading ); ?>
						</h2>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( '' !== $text ) : ?>
				<p class="m-0 w-full max-w-[337px] font-sans text-xs leading-normal text-primary xl:text-sm">
					<?php echo esc_html( $text ); ?>
				</p>
			<?php endif; ?>
		</div>
	</div>
</section>
