<?php
/**
 * Article single — hero.
 *
 * Full-bleed featured image. Header overlays this band on all breakpoints.
 * Used for standard posts (not Been & Seen).
 *
 * @package TravelSeen
 */

$post_id = get_the_ID();
$url     = '';
$alt     = '';

if ( has_post_thumbnail( $post_id ) ) {
	$thumb_id = (int) get_post_thumbnail_id( $post_id );
	$url      = (string) wp_get_attachment_image_url( $thumb_id, 'full' );
	$alt      = trim( (string) get_post_meta( $thumb_id, '_wp_attachment_image_alt', true ) );
	if ( '' === $alt ) {
		$alt = get_the_title( $post_id );
	}
}

if ( ! $url ) {
	return;
}
?>
<section
	class="ts-article-hero relative w-full overflow-hidden bg-primary"
	aria-label="<?php esc_attr_e( 'Article hero', 'travelseen' ); ?>"
>
	<div class="ts-article-hero__frame relative w-full">
		<img
			src="<?php echo esc_url( $url ); ?>"
			alt="<?php echo esc_attr( $alt ); ?>"
			class="absolute inset-0 size-full object-cover"
		/>
		<div
			class="pointer-events-none absolute inset-x-0 top-0 h-40 bg-gradient-to-b from-primary/55 to-transparent md:h-48"
			aria-hidden="true"
		></div>
	</div>
</section>
