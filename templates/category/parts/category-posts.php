<?php
/**
 * Category archive — latest posts listing.
 *
 * Heading + featured story + card grid. Pulls posts in the current category.
 * ACF: cat_posts_heading, cat_posts_per_page.
 *
 * @package TravelSeen
 */

$term = get_queried_object();
if ( ! ( $term instanceof WP_Term ) ) {
	return;
}

$term_id = (int) $term->term_id;
$acf_id  = 'category_' . $term_id;

$heading  = '';
$per_page = 10;

if ( function_exists( 'get_field' ) ) {
	$heading  = get_field( 'cat_posts_heading', $acf_id );
	$per_page = get_field( 'cat_posts_per_page', $acf_id );
}

$heading = is_string( $heading ) ? trim( $heading ) : '';

// Empty / 0 / -1 → all posts in this category (WP uses -1).
if ( '' === $per_page || null === $per_page || false === $per_page ) {
	$per_page = 10;
} else {
	$per_page = (int) $per_page;
	if ( $per_page <= 0 ) {
		$per_page = -1;
	}
}

if ( '' === $heading ) {
	/* translators: %s: category name */
	$heading = sprintf( __( 'The *latest* in %s', 'travelseen' ), strtolower( $term->name ) );
}

$query_args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => $per_page,
	'cat'                 => $term_id,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
	'orderby'             => 'date',
	'order'               => 'DESC',
);

// Latest from Jen posts only appear on Jenside Track — hide from other category pages.
if ( ! travelseen_is_latest_from_jen_term( $term ) ) {
	$query_args = travelseen_query_args_exclude_latest_from_jen( $query_args );
}

$query = new WP_Query( $query_args );

if ( ! $query->have_posts() ) {
	return;
}

$posts = array();
foreach ( $query->posts as $post ) {
	if ( $post instanceof WP_Post ) {
		$posts[] = $post;
	}
}

if ( ! $posts ) {
	return;
}

$featured        = array_shift( $posts );
$rest            = $posts;
$been_seen_logo  = TRAVELSEEN_URI . '/assets/images/logo-been-seen.png';
?>
<section class="ts-category-posts bg-white text-primary" aria-label="<?php esc_attr_e( 'Latest articles', 'travelseen' ); ?>">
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
			$feat_cat            = travelseen_post_category_label( $feat_id, $feat_been_seen_logo );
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
								<div class="ts-category-posts__meta-text">
									<?php if ( $feat_by ) : ?>
										<p class="m-0"><?php echo esc_html( $feat_by ); ?></p>
									<?php endif; ?>
									<?php if ( $feat_date ) : ?>
										<p class="m-0">
											<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $feat_id ) ); ?>">
												<?php echo esc_html( $feat_date ); ?>
											</time>
										</p>
									<?php endif; ?>
								</div>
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
			<div class="ts-category-posts__grid" role="list">
				<?php foreach ( $rest as $post ) : ?>
					<?php
					$post_id             = $post->ID;
					$permalink           = get_permalink( $post_id );
					$show_been_seen_logo = travelseen_post_has_been_seen( $post_id );
					$cat_label           = travelseen_post_category_label( $post_id, $show_been_seen_logo );
					$byline              = travelseen_post_byline( $post_id );
					$date                = get_the_date( 'F j, Y', $post_id );
					$title               = get_the_title( $post_id );
					$thumb_id            = get_post_thumbnail_id( $post_id );
					$thumb_url           = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'travelseen-card' ) : '';
					$thumb_alt           = $thumb_id ? trim( (string) get_post_meta( $thumb_id, '_wp_attachment_image_alt', true ) ) : '';
					if ( '' === $thumb_alt ) {
						$thumb_alt = $title;
					}
					?>
					<article class="ts-category-posts__card<?php echo $show_been_seen_logo ? ' ts-category-posts__card--been-seen' : ''; ?>" role="listitem">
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
								<?php if ( $byline || $date || $show_been_seen_logo ) : ?>
									<div class="ts-category-posts__meta<?php echo $show_been_seen_logo ? ' ts-category-posts__meta--with-logo' : ''; ?>">
										<div class="ts-category-posts__meta-text">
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
	</div>
</section>
<?php
wp_reset_postdata();
