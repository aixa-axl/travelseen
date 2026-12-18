<?php
/**
 * Layout: Been & Seen featured diary.
 *
 * Split feature (image + copy) driven by a post. Desktop/tablet: side-by-side.
 * Mobile: stacked. Title, excerpt, author, CTA, and images resolve from the post
 * unless layout overrides are set.
 *
 * Fields: post, categories, image, secondary_image, logo, title, author,
 * excerpt, link.
 *
 * @package TravelSeen
 */

$pinned           = get_sub_field( 'post' );
$categories       = get_sub_field( 'categories' );
$image            = get_sub_field( 'image' );
$secondary_image  = get_sub_field( 'secondary_image' );
$title            = get_sub_field( 'title' );
$author           = get_sub_field( 'author' );
$excerpt          = get_sub_field( 'excerpt' );
$link             = get_sub_field( 'link' );
$logo             = get_sub_field( 'logo' );

$term_ids = array();
if ( is_array( $categories ) ) {
	foreach ( $categories as $term ) {
		if ( is_object( $term ) && isset( $term->term_id ) ) {
			$term_ids[] = (int) $term->term_id;
		} elseif ( is_numeric( $term ) ) {
			$term_ids[] = (int) $term;
		}
	}
}

$feature_post = travelseen_been_seen_post( $pinned, $term_ids );
$post_id      = $feature_post instanceof WP_Post ? (int) $feature_post->ID : 0;
$permalink    = $post_id ? get_permalink( $post_id ) : '';

$image_url = travelseen_image_url( $image, 'full' );
$image_alt = travelseen_image_alt( $image );

if ( ! $image_url && $post_id && has_post_thumbnail( $post_id ) ) {
	$thumb_id  = (int) get_post_thumbnail_id( $post_id );
	$image_url = (string) wp_get_attachment_image_url( $thumb_id, 'full' );
	$image_alt = trim( (string) get_post_meta( $thumb_id, '_wp_attachment_image_alt', true ) );
	if ( '' === $image_alt ) {
		$image_alt = get_the_title( $post_id );
	}
}

$secondary_url = travelseen_image_url( $secondary_image, 'full' );
$secondary_alt = travelseen_image_alt( $secondary_image );

if ( ! $secondary_url && $post_id ) {
	$secondary = travelseen_been_seen_secondary_image( $post_id );
	if ( $secondary ) {
		$secondary_url = $secondary['url'];
		$secondary_alt = $secondary['alt'];
	}
}

$title = is_string( $title ) ? trim( $title ) : '';
if ( '' === $title && $post_id ) {
	$title = get_the_title( $post_id );
}

$author = is_string( $author ) ? trim( $author ) : '';
if ( '' === $author && $post_id ) {
	$author = get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $post_id ) );
}

$excerpt = is_string( $excerpt ) ? trim( $excerpt ) : '';
if ( '' === $excerpt && $post_id ) {
	$excerpt = get_the_excerpt( $post_id );
}

$cta_url    = ! empty( $link['url'] ) ? $link['url'] : '';
$cta_label  = ! empty( $link['title'] ) ? $link['title'] : __( 'Read the travel diary →', 'travelseen' );
$cta_target = ! empty( $link['target'] ) ? $link['target'] : '';
$cta_rel    = '_blank' === $cta_target ? 'noopener noreferrer' : '';

if ( ! $cta_url && $permalink ) {
	$cta_url = $permalink;
}

if ( ! $image_url && ! $title && ! $excerpt ) {
	return;
}

if ( $post_id ) {
	travelseen_remember_featured_post( $post_id );
}

$logo_url = travelseen_image_url( $logo, 'full' );
if ( ! $logo_url ) {
	$logo_url = TRAVELSEEN_URI . '/assets/images/logo-been-seen.png';
}

$link_attrs = '';
if ( $cta_target ) {
	$link_attrs .= ' target="' . esc_attr( $cta_target ) . '"';
}
if ( $cta_rel ) {
	$link_attrs .= ' rel="' . esc_attr( $cta_rel ) . '"';
}
?>
<section class="ts-been-seen bg-white text-primary" aria-label="<?php esc_attr_e( 'Featured travel diary', 'travelseen' ); ?>">
	<div class="ts-been-seen__grid">
		<div class="ts-been-seen__media relative overflow-hidden bg-primary/10">
			<?php if ( $image_url ) : ?>
				<?php if ( $cta_url ) : ?>
					<a class="absolute inset-0 z-[1] block" href="<?php echo esc_url( $cta_url ); ?>"<?php echo $link_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped attrs. ?>>
						<span class="sr-only"><?php echo esc_html( $title ? $title : $cta_label ); ?></span>
					</a>
				<?php endif; ?>
				<img
					class="absolute inset-0 size-full object-cover"
					src="<?php echo esc_url( $image_url ); ?>"
					alt="<?php echo esc_attr( $image_alt ); ?>"
					loading="lazy"
					decoding="async"
				/>
			<?php endif; ?>

			<img
				class="ts-been-seen__logo pointer-events-none absolute left-4 top-6 z-10 hidden h-auto w-[162px] md:block"
				src="<?php echo esc_url( $logo_url ); ?>"
				alt=""
				width="162"
				height="57"
				decoding="async"
				aria-hidden="true"
			/>
		</div>

		<div class="ts-been-seen__content flex flex-col items-center justify-center text-center">
			<?php if ( $title ) : ?>
				<h2 class="ts-been-seen__title m-0 font-display font-normal leading-[1.1] text-primary">
					<?php if ( $cta_url ) : ?>
						<a class="text-inherit no-underline transition hover:opacity-70" href="<?php echo esc_url( $cta_url ); ?>"<?php echo $link_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped attrs. ?>>
							<?php echo travelseen_format_title( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
						</a>
					<?php else : ?>
						<?php echo travelseen_format_title( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
					<?php endif; ?>
				</h2>
			<?php endif; ?>

			<?php if ( $secondary_url ) : ?>
				<div class="ts-been-seen__inset relative overflow-hidden">
					<?php if ( $cta_url ) : ?>
						<a class="absolute inset-0 z-[1] block" href="<?php echo esc_url( $cta_url ); ?>"<?php echo $link_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped attrs. ?>>
							<span class="sr-only"><?php echo esc_html( $title ? $title : $cta_label ); ?></span>
						</a>
					<?php endif; ?>
					<img
						class="size-full object-cover"
						src="<?php echo esc_url( $secondary_url ); ?>"
						alt="<?php echo esc_attr( $secondary_alt ); ?>"
						loading="lazy"
						decoding="async"
					/>
				</div>
			<?php endif; ?>

			<?php if ( $excerpt ) : ?>
				<p class="ts-been-seen__excerpt m-0 font-display font-normal text-primary">
					<?php echo esc_html( $excerpt ); ?>
				</p>
			<?php endif; ?>

			<div class="ts-been-seen__meta flex w-full flex-col items-center text-center text-primary">
				<?php if ( $author ) : ?>
					<p class="ts-been-seen__author m-0 font-display font-normal"><?php echo esc_html( $author ); ?></p>
				<?php endif; ?>
				<?php if ( $cta_url ) : ?>
					<p class="ts-been-seen__cta m-0 font-sans font-normal">
						<a
							class="text-primary no-underline transition hover:opacity-70"
							href="<?php echo esc_url( $cta_url ); ?>"
							<?php echo $link_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped attrs. ?>
						><?php echo esc_html( $cta_label ); ?></a>
					</p>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
