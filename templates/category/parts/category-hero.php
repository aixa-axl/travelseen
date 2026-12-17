<?php
/**
 * Category archive — Category-hero.
 *
 * Navy band with category title + subtitle. Header overlays this section.
 * ACF (Category hero): cat_hero_title, cat_hero_subtitle.
 * Fallbacks: category name, then category description (*asterisks* → italic).
 *
 * @package TravelSeen
 */

$term = get_queried_object();
if ( ! ( $term instanceof WP_Term ) ) {
	return;
}

$term_id = (int) $term->term_id;
$acf_id  = 'category_' . $term_id;

$title    = '';
$subtitle = '';

if ( function_exists( 'get_field' ) ) {
	$title    = get_field( 'cat_hero_title', $acf_id );
	$subtitle = get_field( 'cat_hero_subtitle', $acf_id );
}

$title    = is_string( $title ) ? trim( $title ) : '';
$subtitle = is_string( $subtitle ) ? trim( $subtitle ) : '';

if ( '' === $title ) {
	$title = $term->name;
}

if ( '' === $subtitle ) {
	$subtitle = is_string( $term->description ) ? trim( wp_strip_all_tags( $term->description ) ) : '';
}

if ( '' === $title && '' === $subtitle ) {
	return;
}
?>
<section class="ts-category-hero bg-primary text-white" aria-label="<?php esc_attr_e( 'Category', 'travelseen' ); ?>">
	<div class="ts-category-hero__inner">
		<?php if ( '' !== $title ) : ?>
			<h1 class="ts-category-hero__title">
				<?php echo esc_html( $title ); ?>
			</h1>
		<?php endif; ?>

		<?php if ( '' !== $subtitle ) : ?>
			<p class="ts-category-hero__subtitle">
				<?php echo travelseen_format_title( $subtitle ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
			</p>
		<?php endif; ?>
	</div>
</section>
