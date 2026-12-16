<?php
/**
 * Layout: Jenside Track editorial hero.
 *
 * Full-bleed image with stacked title (prefix + italic emphasis / suffix)
 * and optional edition label. Transparent header overlays when first.
 *
 * Fields: image, heading_prefix, heading_emphasis, heading_suffix, edition.
 *
 * @package TravelSeen
 */

$image            = get_sub_field( 'image' );
$heading_prefix   = get_sub_field( 'heading_prefix' );
$heading_emphasis = get_sub_field( 'heading_emphasis' );
$heading_suffix   = get_sub_field( 'heading_suffix' );
$edition          = get_sub_field( 'edition' );

$image_url = travelseen_image_url( $image, 'full' );
$image_alt = travelseen_image_alt( $image );

if ( ! $image_url ) {
	return;
}

$heading_prefix   = is_string( $heading_prefix ) ? $heading_prefix : '';
$heading_emphasis = is_string( $heading_emphasis ) ? $heading_emphasis : '';
$heading_suffix   = is_string( $heading_suffix ) ? trim( $heading_suffix ) : '';
$edition          = is_string( $edition ) ? trim( $edition ) : '';

$has_title = ( '' !== $heading_prefix || '' !== $heading_emphasis || '' !== $heading_suffix );
?>
<section
	class="ts-jenside-hero relative w-full overflow-hidden bg-primary text-white"
	aria-label="<?php esc_attr_e( 'Editorial hero', 'travelseen' ); ?>"
>
	<div class="ts-jenside-hero__frame relative w-full">
		<img
			src="<?php echo esc_url( $image_url ); ?>"
			alt="<?php echo esc_attr( $image_alt ); ?>"
			class="absolute inset-0 size-full object-cover"
		/>
		<div class="absolute inset-0 bg-gradient-to-b from-primary/45 via-transparent to-primary/25" aria-hidden="true"></div>

		<div class="ts-jenside-hero__content relative z-10 flex h-full w-full flex-col">
			<?php if ( $has_title ) : ?>
				<h1 class="ts-jenside-hero__title m-0 font-display font-normal leading-none text-white">
					<span class="ts-jenside-hero__title-line block">
						<?php echo esc_html( $heading_prefix ); ?><?php if ( '' !== $heading_emphasis ) : ?><em class="italic"><?php echo esc_html( $heading_emphasis ); ?></em><?php endif; ?>
					</span>
					<?php if ( '' !== $heading_suffix ) : ?>
						<span class="ts-jenside-hero__title-suffix block"><?php echo esc_html( $heading_suffix ); ?></span>
					<?php endif; ?>
				</h1>
			<?php endif; ?>

			<?php if ( '' !== $edition ) : ?>
				<p class="ts-jenside-hero__edition m-0 font-display italic leading-none text-white">
					<?php echo esc_html( $edition ); ?>
				</p>
			<?php endif; ?>
		</div>
	</div>
</section>
