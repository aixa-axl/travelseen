<?php
/**
 * Layout: Hero slider.
 *
 * Fields: slides (image, prefix, emphasis, suffix), autoplay.
 *
 * @package TravelSeen
 */

$slides   = get_sub_field( 'slides' );
$autoplay = get_sub_field( 'autoplay' );

if ( ! is_array( $slides ) || ! $slides ) {
	return;
}

if ( '' === $autoplay || null === $autoplay ) {
	$autoplay = 6000;
}
$autoplay = (int) $autoplay;

$slide_count = count( $slides );
?>
<section
	class="ts-hero relative w-full overflow-hidden bg-primary text-white"
	data-hero-slider
	data-autoplay="<?php echo esc_attr( (string) $autoplay ); ?>"
	aria-roledescription="carousel"
	aria-label="<?php esc_attr_e( 'Featured stories', 'travelseen' ); ?>"
>
	<div class="relative h-[100svh] min-h-[560px] md:h-[640px] md:min-h-0 xl:h-[766px]">
		<?php
		foreach ( $slides as $index => $slide ) :
			$image    = isset( $slide['image'] ) ? $slide['image'] : null;
			$prefix   = isset( $slide['prefix'] ) && $slide['prefix'] !== '' ? $slide['prefix'] : __( 'The ', 'travelseen' );
			$emphasis = isset( $slide['emphasis'] ) ? $slide['emphasis'] : '';
			$suffix   = isset( $slide['suffix'] ) ? $slide['suffix'] : '';
			$url      = travelseen_image_url( $image, 'full' );
			$alt      = travelseen_image_alt( $image );
			$is_first = ( 0 === $index );
			?>
			<div
				class="ts-hero__slide absolute inset-0 transition-opacity duration-700 ease-out <?php echo $is_first ? 'opacity-100' : 'opacity-0 pointer-events-none'; ?>"
				data-hero-slide
				data-index="<?php echo esc_attr( (string) $index ); ?>"
				role="group"
				aria-roledescription="slide"
				aria-label="<?php echo esc_attr( sprintf( /* translators: 1: current slide, 2: total */ __( 'Slide %1$d of %2$d', 'travelseen' ), $index + 1, $slide_count ) ); ?>"
				aria-hidden="<?php echo $is_first ? 'false' : 'true'; ?>"
			>
				<?php if ( $url ) : ?>
					<img
						src="<?php echo esc_url( $url ); ?>"
						alt="<?php echo esc_attr( $alt ); ?>"
						class="absolute inset-0 size-full object-cover"
						<?php echo $is_first ? '' : 'loading="lazy"'; ?>
					/>
				<?php endif; ?>
				<div class="absolute inset-0 bg-gradient-to-b from-primary/50 via-transparent to-primary/30" aria-hidden="true"></div>
				<div class="relative z-10 flex h-full items-center justify-center px-6 text-center md:px-10">
					<p class="m-0 max-w-[18ch] font-display text-[36px] leading-none text-white md:max-w-none md:text-[48px] xl:text-[60px]">
						<?php echo esc_html( $prefix ); ?><?php if ( $emphasis ) : ?><span class="italic"><?php echo esc_html( $emphasis ); ?></span><?php endif; ?><?php echo esc_html( $suffix ? ' ' . ltrim( $suffix ) : '' ); ?>
					</p>
				</div>
			</div>
			<?php
		endforeach;
		?>

		<?php if ( $slide_count > 1 ) : ?>
			<div
				class="absolute bottom-8 left-1/2 z-20 flex -translate-x-1/2 items-center gap-2.5 md:bottom-10 xl:bottom-[43px] xl:left-auto xl:right-12 xl:translate-x-0"
				data-hero-dots
				role="tablist"
				aria-label="<?php esc_attr_e( 'Slide controls', 'travelseen' ); ?>"
			>
				<?php
				for ( $i = 0; $i < $slide_count; $i++ ) :
					$active = ( 0 === $i );
					?>
					<button
						type="button"
						class="ts-hero__dot h-2 rounded-none border-0 p-0 transition-all duration-300 <?php echo $active ? 'w-12 bg-white' : 'w-7 bg-secondary/50'; ?>"
						data-hero-dot
						data-index="<?php echo esc_attr( (string) $i ); ?>"
						aria-label="<?php echo esc_attr( sprintf( /* translators: %d: slide number */ __( 'Go to slide %d', 'travelseen' ), $i + 1 ) ); ?>"
						aria-selected="<?php echo $active ? 'true' : 'false'; ?>"
						role="tab"
					></button>
					<?php
				endfor;
				?>
			</div>
		<?php endif; ?>
	</div>
</section>
