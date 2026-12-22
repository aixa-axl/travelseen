<?php
/**
 * Shared “latest articles” feed — optional featured story + card grid.
 *
 * Used by category archives and the Category Posts page layout.
 * Expects: $heading (string), $posts (WP_Post[]).
 * Optional: $show_featured (bool, default true). When true, the first post is featured.
 * Optional: $show_view_all (bool). When true, show 12 posts, then a View all button for the rest.
 *
 * @package TravelSeen
 */

if ( empty( $posts ) || ! is_array( $posts ) ) {
	return;
}

$feed_posts = array_values(
	array_filter(
		$posts,
		static function ( $post ) {
			return $post instanceof WP_Post;
		}
	)
);

if ( function_exists( 'travelseen_posts_without_featured' ) ) {
	$feed_posts = travelseen_posts_without_featured( $feed_posts );
}

if ( ! $feed_posts ) {
	return;
}

$heading = isset( $heading ) && is_string( $heading ) ? trim( $heading ) : '';

// Default on for archives / callers that omit the flag.
if ( ! isset( $show_featured ) || null === $show_featured || '' === $show_featured ) {
	$show_featured = true;
} else {
	$show_featured = (bool) $show_featured;
}

$show_view_all  = ! empty( $show_view_all );
$view_all_limit = 12;
$view_all_total = count( $feed_posts );
$can_view_all   = $show_view_all && $view_all_total > $view_all_limit;

$featured       = null;
$rest           = $feed_posts;
$been_seen_logo = TRAVELSEEN_URI . '/assets/images/logo-been-seen.png';

// On a category listing, that category leads the card topic line.
$label_term = null;
if ( isset( $term ) && $term instanceof WP_Term ) {
	$label_term = $term;
} elseif ( function_exists( 'travelseen_current_listing_category' ) ) {
	$label_term = travelseen_current_listing_category();
}

if ( $show_featured ) {
	$featured = array_shift( $feed_posts );
	$rest     = $feed_posts;
	if ( $featured instanceof WP_Post ) {
		travelseen_remember_featured_post( $featured );
	}
}

/**
 * Strip leading em-dash from category labels (mark is drawn in CSS).
 *
 * @param string $label Label from travelseen_post_category_label().
 * @return string
 */
$ts_cat_label_text = static function ( $label ) {
	$label = is_string( $label ) ? trim( $label ) : '';
	return preg_replace( '/^—\s*/u', '', $label );
};
?>
<section class="ts-category-posts bg-white text-primary" aria-label="<?php esc_attr_e( 'Latest articles', 'travelseen' ); ?>"<?php echo $can_view_all ? ' data-view-all-root' : ''; ?>>
	<div class="ts-category-posts__inner">
		<?php if ( '' !== $heading ) : ?>
			<header class="ts-category-posts__header">
				<h2 class="ts-category-posts__heading">
					<?php echo travelseen_format_title( $heading ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
				</h2>
			</header>
		<?php endif; ?>

		<?php if ( $featured instanceof WP_Post ) : ?>
			<?php
			$feat_id             = $featured->ID;
			$feat_url            = get_permalink( $feat_id );
			$feat_title          = get_the_title( $feat_id );
			$feat_been_seen_logo = travelseen_post_has_been_seen( $feat_id );
			$feat_cat            = $ts_cat_label_text( travelseen_post_category_label( $feat_id, $feat_been_seen_logo, $label_term ) );
			$feat_by             = travelseen_post_byline( $feat_id );
			$feat_date           = get_the_date( 'F j, Y', $feat_id );
			$feat_excerpt        = get_the_excerpt( $feat_id );
			$feat_thumb          = get_post_thumbnail_id( $feat_id );
			$feat_src            = $feat_thumb ? wp_get_attachment_image_url( $feat_thumb, 'large' ) : '';
			$feat_alt            = $feat_thumb ? trim( (string) get_post_meta( $feat_thumb, '_wp_attachment_image_alt', true ) ) : '';
			if ( '' === $feat_alt ) {
				$feat_alt = $feat_title;
			}
			?>
			<article class="ts-category-posts__featured<?php echo $feat_been_seen_logo ? ' ts-category-posts__featured--been-seen' : ''; ?>">
				<a class="ts-category-posts__featured-link group" href="<?php echo esc_url( $feat_url ); ?>">
					<div class="ts-category-posts__featured-media">
						<?php if ( $feat_src ) : ?>
							<img
								src="<?php echo esc_url( $feat_src ); ?>"
								alt="<?php echo esc_attr( $feat_alt ); ?>"
								class="ts-category-posts__featured-img"
								loading="lazy"
								decoding="async"
							/>
						<?php endif; ?>
					</div>
					<div class="ts-category-posts__featured-copy">
						<div class="ts-category-posts__featured-top">
							<?php if ( $feat_cat ) : ?>
								<p class="ts-category-posts__label"><?php echo esc_html( $feat_cat ); ?></p>
							<?php endif; ?>
							<h3 class="ts-category-posts__featured-title">
								<?php echo travelseen_format_title( $feat_title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
							</h3>
							<?php if ( $feat_excerpt ) : ?>
								<p class="ts-category-posts__featured-excerpt"><?php echo esc_html( $feat_excerpt ); ?></p>
							<?php endif; ?>
						</div>
						<?php if ( $feat_by || $feat_date || $feat_been_seen_logo ) : ?>
							<div class="ts-category-posts__meta<?php echo $feat_been_seen_logo ? ' ts-category-posts__meta--with-logo' : ''; ?>">
								<p class="ts-category-posts__meta-line m-0">
									<?php if ( $feat_by ) : ?>
										<span><?php echo esc_html( $feat_by ); ?></span>
									<?php endif; ?>
									<?php if ( $feat_by && $feat_date ) : ?>
										<span class="ts-category-posts__meta-sep" aria-hidden="true"></span>
									<?php endif; ?>
									<?php if ( $feat_date ) : ?>
										<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $feat_id ) ); ?>">
											<?php echo esc_html( $feat_date ); ?>
										</time>
									<?php endif; ?>
								</p>
								<?php if ( $feat_been_seen_logo ) : ?>
									<img
										class="ts-category-posts__been-seen-logo"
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
		<?php endif; ?>

		<?php if ( $rest ) : ?>
			<?php
			// Without a featured story, keep a 3-column grid even when only 2 posts.
			$grid_class = 'ts-category-posts__grid';
			if ( ! $show_featured ) {
				$grid_class .= ' ts-category-posts__grid--cols-3';
			}
			?>
			<div class="<?php echo esc_attr( $grid_class ); ?>" role="list">
				<?php foreach ( $rest as $rest_index => $post ) : ?>
					<?php
					$shown_before        = ( $featured instanceof WP_Post ? 1 : 0 ) + (int) $rest_index;
					$hide_for_view_all   = $can_view_all && $shown_before >= $view_all_limit;
					$post_id             = $post->ID;
					$permalink           = get_permalink( $post_id );
					$show_been_seen_logo = travelseen_post_has_been_seen( $post_id );
					$cat_label           = $ts_cat_label_text( travelseen_post_category_label( $post_id, $show_been_seen_logo, $label_term ) );
					$byline              = travelseen_post_byline( $post_id );
					$date                = get_the_date( 'F j, Y', $post_id );
					$title               = get_the_title( $post_id );
					$excerpt             = get_the_excerpt( $post_id );
					$thumb_id            = get_post_thumbnail_id( $post_id );
					$thumb_url           = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'travelseen-card' ) : '';
					$thumb_alt           = $thumb_id ? trim( (string) get_post_meta( $thumb_id, '_wp_attachment_image_alt', true ) ) : '';
					if ( '' === $thumb_alt ) {
						$thumb_alt = $title;
					}
					?>
					<article class="ts-category-posts__card<?php echo $show_been_seen_logo ? ' ts-category-posts__card--been-seen' : ''; ?><?php echo $hide_for_view_all ? ' is-view-all-hidden' : ''; ?>" role="listitem"<?php echo $hide_for_view_all ? ' data-view-all-item hidden' : ''; ?>>
						<a class="ts-category-posts__card-link group" href="<?php echo esc_url( $permalink ); ?>">
							<div class="ts-category-posts__card-media">
								<?php if ( $thumb_url ) : ?>
									<img
										src="<?php echo esc_url( $thumb_url ); ?>"
										alt="<?php echo esc_attr( $thumb_alt ); ?>"
										class="ts-category-posts__card-img"
										loading="lazy"
										decoding="async"
									/>
								<?php endif; ?>
							</div>
							<div class="ts-category-posts__card-copy">
								<?php if ( $cat_label ) : ?>
									<p class="ts-category-posts__label"><?php echo esc_html( $cat_label ); ?></p>
								<?php endif; ?>
								<h3 class="ts-category-posts__card-title">
									<?php echo travelseen_format_title( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
								</h3>
								<?php if ( $excerpt ) : ?>
									<p class="ts-category-posts__card-excerpt"><?php echo esc_html( $excerpt ); ?></p>
								<?php endif; ?>
								<?php if ( $byline || $date || $show_been_seen_logo ) : ?>
									<div class="ts-category-posts__meta<?php echo $show_been_seen_logo ? ' ts-category-posts__meta--with-logo' : ''; ?>">
										<p class="ts-category-posts__meta-line m-0">
											<?php if ( $byline ) : ?>
												<span><?php echo esc_html( $byline ); ?></span>
											<?php endif; ?>
											<?php if ( $byline && $date ) : ?>
												<span class="ts-category-posts__meta-sep" aria-hidden="true"></span>
											<?php endif; ?>
											<?php if ( $date ) : ?>
												<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $post_id ) ); ?>">
													<?php echo esc_html( $date ); ?>
												</time>
											<?php endif; ?>
										</p>
										<?php if ( $show_been_seen_logo ) : ?>
											<img
												class="ts-category-posts__been-seen-logo"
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
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( $can_view_all ) : ?>
			<p class="ts-view-all">
				<button class="ts-text-cta ts-view-all__button" type="button" data-view-all aria-expanded="false">
					<?php esc_html_e( 'View all', 'travelseen' ); ?>
				</button>
			</p>
		<?php endif; ?>
	</div>
</section>
<?php
wp_reset_postdata();
