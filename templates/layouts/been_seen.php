<?php
/**
 * Layout: Been & Seen feature.
 *
 * Fields: post, categories, image, title, author, excerpt, link, logo.
 * Defaults to the latest post (auto-updates). Pin a post to lock it.
 * Override fields win when filled.
 *
 * @package TravelSeen
 */

$pinned     = get_sub_field( 'post' );
$categories = get_sub_field( 'categories' );
$image      = get_sub_field( 'image' );
$title      = get_sub_field( 'title' );
$author     = get_sub_field( 'author' );
$excerpt    = get_sub_field( 'excerpt' );
$link       = get_sub_field( 'link' );
$logo       = get_sub_field( 'logo' );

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

$image_url = travelseen_image_url( $image, 'full' );
$image_alt = travelseen_image_alt( $image );

if ( ! $image_url && $post_id && has_post_thumbnail( $post_id ) ) {
	$thumb_id  = get_post_thumbnail_id( $post_id );
	$image_url = wp_get_attachment_image_url( $thumb_id, 'full' );
	$image_alt = trim( (string) get_post_meta( $thumb_id, '_wp_attachment_image_alt', true ) );
	if ( '' === $image_alt ) {
		$image_alt = get_the_title( $post_id );
	}
}

if ( ! $title && $post_id ) {
	$title = get_the_title( $post_id );
}

if ( ! $author && $post_id ) {
	$author = get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $post_id ) );
}

if ( ! $excerpt && $post_id ) {
	$excerpt = get_the_excerpt( $post_id );
}

$cta_url    = ! empty( $link['url'] ) ? $link['url'] : '';
$cta_label  = ! empty( $link['title'] ) ? $link['title'] : __( 'Read the travel diary →', 'travelseen' );
$cta_target = ! empty( $link['target'] ) ? $link['target'] : '';
$cta_rel    = '_blank' === $cta_target ? 'noopener noreferrer' : '';

if ( ! $cta_url && $post_id ) {
	$cta_url = get_permalink( $post_id );
}

if ( ! $image_url && ! $title && ! $excerpt ) {
	return;
}

$logo_url = travelseen_image_url( $logo, 'full' );
if ( ! $logo_url ) {
	$logo_url = TRAVELSEEN_URI . '/assets/images/logo-been-seen.svg';
}
?>
<section class="ts-been-seen relative w-full overflow-hidden bg-primary text-primary">
	<?php if ( $image_url ) : ?>
		<img
			class="absolute inset-0 size-full object-cover"
			src="<?php echo esc_url( $image_url ); ?>"
			alt="<?php echo esc_attr( $image_alt ); ?>"
			loading="lazy"
			decoding="async"
		/>
	<?php endif; ?>

	<div class="relative mx-auto flex min-h-[631px] w-full max-w-site flex-col xl:min-h-[659px]">
		<img
			class="pointer-events-none absolute left-1/2 top-[86px] z-10 h-auto w-[202px] -translate-x-1/2 xl:left-auto xl:right-5 xl:top-8 xl:w-[min(419px,36vw)] xl:translate-x-0"
			src="<?php echo esc_url( $logo_url ); ?>"
			alt="<?php echo esc_attr__( 'Been & Seen', 'travelseen' ); ?>"
			width="202"
			height="70"
			decoding="async"
		/>

		<?php // Desktop: overlay copy top-left. ?>
		<div class="relative z-10 hidden flex-1 xl:block">
			<div class="absolute left-3 top-2 flex max-w-[420px] flex-col gap-3 p-3">
				<?php if ( $title ) : ?>
					<h2 class="m-0 font-display text-[32px] leading-none text-primary">
						<?php echo travelseen_format_title( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
					</h2>
				<?php endif; ?>

				<div class="ts-been-seen-meta">
					<?php if ( $author ) : ?>
						<p class="m-0"><?php echo esc_html( $author ); ?></p>
					<?php endif; ?>
					<?php if ( $excerpt ) : ?>
						<p class="m-0"><?php echo esc_html( $excerpt ); ?></p>
					<?php endif; ?>
					<?php if ( $cta_url ) : ?>
						<p class="m-0 text-right">
							<a
								class="text-primary no-underline transition hover:opacity-70"
								href="<?php echo esc_url( $cta_url ); ?>"
								<?php echo $cta_target ? ' target="' . esc_attr( $cta_target ) . '"' : ''; ?>
								<?php echo $cta_rel ? ' rel="' . esc_attr( $cta_rel ) . '"' : ''; ?>
							><?php echo esc_html( $cta_label ); ?></a>
						</p>
					<?php endif; ?>
				</div>
			</div>
		</div>

		<?php // Mobile / tablet: floating white card. ?>
		<div class="relative z-10 mt-auto px-4 pb-6 pt-48 md:px-5 md:pb-8 xl:hidden">
			<div class="bg-white px-6 pb-6 pt-5 text-primary">
				<?php if ( $title ) : ?>
					<h2 class="m-0 font-display text-[27px] leading-none text-primary">
						<?php echo travelseen_format_title( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
					</h2>
				<?php endif; ?>

				<div class="mt-2.5 flex flex-col gap-1.5 font-sans text-xs leading-normal text-primary">
					<?php if ( $author ) : ?>
						<p class="m-0"><?php echo esc_html( $author ); ?></p>
					<?php endif; ?>
					<?php if ( $excerpt ) : ?>
						<p class="m-0"><?php echo esc_html( $excerpt ); ?></p>
					<?php endif; ?>
					<?php if ( $cta_url ) : ?>
						<p class="m-0 text-right">
							<a
								class="text-primary no-underline transition hover:opacity-70"
								href="<?php echo esc_url( $cta_url ); ?>"
								<?php echo $cta_target ? ' target="' . esc_attr( $cta_target ) . '"' : ''; ?>
								<?php echo $cta_rel ? ' rel="' . esc_attr( $cta_rel ) . '"' : ''; ?>
							><?php echo esc_html( $cta_label ); ?></a>
						</p>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>
