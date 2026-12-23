<?php
/**
 * Layout: Posts (card grid / carousel).
 *
 * Fields: heading, heading_emphasis, subtitle, heading_align, posts,
 * posts_count, categories, fill_width, show_view_all.
 *
 * With Posts empty and no Categories: shows the N most recent posts
 * (excluding Jenside / Been & Seen) and updates as new posts publish.
 *
 * @package TravelSeen
 */

$heading          = get_sub_field( 'heading' );
$heading_emphasis = travelseen_heading_emphasis( get_sub_field( 'heading_emphasis' ) );
$subtitle         = get_sub_field( 'subtitle' );
$heading_align    = get_sub_field( 'heading_align' );
$selected         = get_sub_field( 'posts' );
$posts_count      = get_sub_field( 'posts_count' );
$categories       = get_sub_field( 'categories' );
$fill_width       = get_sub_field( 'fill_width' );
$show_view_all    = ! is_singular( 'post' ) && (bool) get_sub_field( 'show_view_all' );

if ( '' === $posts_count || null === $posts_count ) {
	$posts_count = 3;
}

if ( '' === $fill_width || null === $fill_width ) {
	$fill_width = 1;
}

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

// Regular article singles: always exact card count (3 → 3, 4 → 4).
// No category → any topic except Jenside / Been & Seen.
$is_article_posts = is_singular( 'post' ) && ! travelseen_post_has_been_seen( (int) get_queried_object_id() );

if ( $is_article_posts ) {
	$posts = travelseen_article_posts_layout_posts( $selected, (int) $posts_count, $term_ids );
} elseif ( $show_view_all ) {
	$posts = travelseen_trending_posts( $selected, -1, $term_ids );
} else {
	$posts = travelseen_trending_posts( $selected, (int) $posts_count, $term_ids );
}

$posts = travelseen_posts_without_featured( $posts );

if ( ! $posts ) {
	return;
}

$view_all_limit = 12;
$can_view_all   = $show_view_all && count( $posts ) > $view_all_limit;

$card_count = count( $posts );
// Always a 3-column track so 2 posts stay card-sized (not stretched).
$cols       = 3;
$fill_width = (bool) $fill_width;

$section_been_seen    = travelseen_categories_include_been_seen( $categories );
$been_seen_logo       = TRAVELSEEN_URI . '/assets/images/logo-been-seen.png';
$is_homepage_trending = is_front_page() && (
	'trending' === get_row_layout()
	|| 0 === strcasecmp( trim( (string) $heading . ' ' . (string) $heading_emphasis ), 'Trending now' )
);

$track_class = 'ts-trending-track w-full';
if ( $fill_width ) {
	$track_class .= ' ts-trending-track--fill';
}

$heading_align = ( 'left' === $heading_align ) ? 'left' : 'center';
// Left on desktop only. w-full/self-stretch so .ts-section items-center
// does not keep the header as a centered shrink-wrap block.
$header_classes = ( 'left' === $heading_align )
	? 'flex w-full flex-col items-center gap-1 self-stretch text-center text-primary xl:items-start xl:text-left'
	: 'flex flex-col items-center gap-1 text-center text-primary';
?>
<section class="bg-white text-primary"<?php echo $can_view_all ? ' data-view-all-root' : ''; ?>>
	<div class="ts-section gap-10<?php echo 'left' === $heading_align ? ' xl:items-stretch' : ''; ?>">
		<?php if ( $heading || $heading_emphasis || $subtitle ) : ?>
			<header class="<?php echo esc_attr( $header_classes ); ?>">
				<?php if ( $heading || $heading_emphasis ) : ?>
					<h2 class="m-0 font-display text-[22px] leading-none xl:text-[32px]">
						<?php if ( $heading ) : ?>
							<span><?php echo esc_html( $heading ); ?></span>
						<?php endif; ?>
						<?php if ( $heading_emphasis ) : ?>
							<em class="font-display italic"><?php echo esc_html( $heading_emphasis ); ?></em>
						<?php endif; ?>
					</h2>
				<?php endif; ?>
				<?php if ( $subtitle ) : ?>
					<p class="m-0 font-sans text-xs leading-normal text-primary xl:text-sm">
						<?php echo esc_html( $subtitle ); ?>
					</p>
				<?php endif; ?>
			</header>
		<?php endif; ?>

		<div
			class="<?php echo esc_attr( $track_class ); ?>"
			style="<?php echo $fill_width ? esc_attr( '--ts-posts-cols: ' . (int) $cols . ';' ) : ''; ?>"
			data-cols="<?php echo esc_attr( (string) $cols ); ?>"
			role="list"
		>
			<?php
			foreach ( $posts as $post_index => $post ) :
				setup_postdata( $post );
				$hide_for_view_all = $can_view_all && (int) $post_index >= $view_all_limit;
				$post_id   = $post->ID;
				$permalink = get_permalink( $post_id );
				$cat_label = $is_homepage_trending
					? travelseen_post_tag_label( $post_id )
					: travelseen_post_category_label( $post_id );
				$byline    = travelseen_post_byline( $post_id );
				$date      = get_the_date( 'F j, Y', $post_id );
				$title     = get_the_title( $post_id );
				$thumb_id  = get_post_thumbnail_id( $post_id );
				$thumb_url = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'travelseen-card' ) : '';
				$thumb_alt = $thumb_id ? trim( (string) get_post_meta( $thumb_id, '_wp_attachment_image_alt', true ) ) : '';
				if ( '' === $thumb_alt ) {
					$thumb_alt = $title;
				}

				$show_been_seen_logo = $section_been_seen || travelseen_post_has_been_seen( $post_id );
				if ( ! $show_been_seen_logo && $cat_label && preg_match( '/been[\s_\-]*(?:and|&)?[\s_\-]*seen/i', $cat_label ) ) {
					$show_been_seen_logo = true;
				}
				?>
				<article class="ts-trending-card<?php echo $show_been_seen_logo ? ' ts-trending-card--been-seen' : ''; ?><?php echo $hide_for_view_all ? ' is-view-all-hidden' : ''; ?>" role="listitem"<?php echo $hide_for_view_all ? ' data-view-all-item hidden' : ''; ?>>
					<a class="group flex h-full flex-col gap-3.5 text-inherit no-underline" href="<?php echo esc_url( $permalink ); ?>">
						<div class="ts-trending-image">
							<?php if ( $thumb_url ) : ?>
								<img
									class="absolute inset-0 size-full object-cover transition duration-500 group-hover:scale-[1.02]"
									src="<?php echo esc_url( $thumb_url ); ?>"
									alt="<?php echo esc_attr( $thumb_alt ); ?>"
									loading="lazy"
									decoding="async"
								/>
							<?php endif; ?>
						</div>

						<div class="flex flex-col gap-2">
							<?php if ( $cat_label && ! $show_been_seen_logo ) : ?>
								<p class="m-0 font-sans text-xs font-bold leading-normal text-primary">
									<?php echo esc_html( $cat_label ); ?>
								</p>
							<?php endif; ?>

							<h3 class="m-0 font-display text-lg leading-none text-primary xl:text-2xl">
								<?php echo travelseen_format_title( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
							</h3>

							<?php if ( $byline || $date || $show_been_seen_logo ) : ?>
								<div class="ts-trending-meta flex items-start justify-between gap-3">
									<div class="min-w-0 flex-1 font-sans text-xs leading-[1.2] text-muted xl:text-sm">
										<?php if ( $byline ) : ?>
											<p class="m-0"><?php echo esc_html( $byline ); ?></p>
										<?php endif; ?>
										<?php if ( $date ) : ?>
											<p class="m-0">
												<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $post_id ) ); ?>">
													<?php echo esc_html( $date ); ?>
												</time>
											</p>
										<?php endif; ?>
									</div>
									<?php if ( $show_been_seen_logo ) : ?>
										<img
											class="ts-trending-been-seen-logo h-auto w-[102px] shrink-0"
											src="<?php echo esc_url( $been_seen_logo ); ?>"
											alt="<?php echo esc_attr__( 'Been & Seen', 'travelseen' ); ?>"
											width="102"
											height="35"
											decoding="async"
										/>
									<?php endif; ?>
								</div>
							<?php endif; ?>
						</div>
					</a>
				</article>
				<?php
			endforeach;
			wp_reset_postdata();
			?>
		</div>

		<?php if ( $can_view_all ) : ?>
			<p class="ts-view-all">
				<button class="ts-subscribe-btn ts-view-all__button" type="button" data-view-all aria-expanded="false">
					<?php esc_html_e( 'View all', 'travelseen' ); ?>
				</button>
			</p>
		<?php endif; ?>
	</div>
</section>
