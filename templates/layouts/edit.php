<?php
/**
 * Layout: The TravelSeen Edit.
 *
 * Fields: heading, subtitle, categories, posts, posts_count.
 * Auto mode: latest post per category. First post is featured.
 *
 * @package TravelSeen
 */

$heading     = get_sub_field( 'heading' );
$subtitle    = get_sub_field( 'subtitle' );
$categories  = get_sub_field( 'categories' );
$selected    = get_sub_field( 'posts' );
$posts_count = get_sub_field( 'posts_count' );

if ( '' === $posts_count || null === $posts_count ) {
	$posts_count = 4;
}

$term_ids = travelseen_term_ids_from_field( $categories );
$nav_terms = travelseen_edit_nav_terms( $term_ids );
$posts     = travelseen_trending_posts( $selected, (int) $posts_count, $term_ids );

if ( ! $posts && ! $heading && ! $subtitle && ! $nav_terms ) {
	return;
}

$featured = $posts ? array_shift( $posts ) : null;
$rest     = $posts ? $posts : array();
?>
<section class="bg-white text-primary" data-edit-section>
	<div class="ts-section !items-stretch gap-7 xl:gap-20 xl:pb-20 xl:pt-5">
		<header class="flex w-full flex-col items-center gap-3.5 text-center xl:flex-row xl:items-end xl:justify-between xl:gap-6 xl:text-left">
			<div class="flex w-full flex-col gap-1 xl:w-auto">
				<?php if ( $heading ) : ?>
					<h2 class="m-0 font-display text-[31px] leading-none text-primary xl:text-4xl">
						<?php echo esc_html( $heading ); ?>
					</h2>
				<?php endif; ?>
				<?php if ( $subtitle ) : ?>
					<p class="m-0 font-sans text-xs leading-normal text-primary xl:text-sm">
						<?php echo esc_html( $subtitle ); ?>
					</p>
				<?php endif; ?>
			</div>

			<?php if ( $nav_terms ) : ?>
				<nav
					class="flex w-full flex-wrap items-start justify-center gap-x-6 gap-y-1.5 font-sans text-xs font-semibold uppercase leading-normal text-primary xl:w-auto xl:justify-end xl:text-sm"
					aria-label="<?php echo esc_attr__( 'Editorial topics', 'travelseen' ); ?>"
				>
					<?php foreach ( $nav_terms as $term ) : ?>
						<a
							class="text-primary no-underline transition hover:underline"
							href="<?php echo esc_url( get_term_link( $term ) ); ?>"
						><?php echo esc_html( $term->name ); ?></a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>
		</header>

		<?php if ( $featured instanceof WP_Post ) : ?>
			<?php
			$feat_id    = $featured->ID;
			$feat_url   = get_permalink( $feat_id );
			$feat_title = get_the_title( $feat_id );
			$feat_cat   = travelseen_post_category_label( $feat_id );
			$feat_by    = travelseen_post_byline( $feat_id );
			$feat_date  = get_the_date( 'F j, Y', $feat_id );
			$feat_thumb = get_post_thumbnail_id( $feat_id );
			$feat_src   = $feat_thumb ? wp_get_attachment_image_url( $feat_thumb, 'large' ) : '';
			$feat_alt   = $feat_thumb ? trim( (string) get_post_meta( $feat_thumb, '_wp_attachment_image_alt', true ) ) : '';
			if ( '' === $feat_alt ) {
				$feat_alt = $feat_title;
			}
			?>
			<article class="ts-edit-featured w-full">
				<a class="group flex flex-col gap-1 text-inherit no-underline xl:flex-row xl:items-center xl:gap-6" href="<?php echo esc_url( $feat_url ); ?>">
					<div class="ts-edit-featured-image relative w-full overflow-hidden bg-primary/10 xl:w-[66%]">
						<?php if ( $feat_src ) : ?>
							<img
								class="absolute inset-0 size-full object-cover transition duration-500 group-hover:scale-[1.02]"
								src="<?php echo esc_url( $feat_src ); ?>"
								alt="<?php echo esc_attr( $feat_alt ); ?>"
								loading="lazy"
								decoding="async"
							/>
						<?php endif; ?>
					</div>

					<div class="flex w-full flex-col gap-2 xl:w-[34%] xl:justify-center">
						<div class="flex flex-col gap-1 pb-1 text-primary xl:gap-2 xl:pb-2">
							<?php if ( $feat_cat ) : ?>
								<p class="m-0 font-sans text-xs font-bold uppercase leading-normal">
									<?php echo esc_html( $feat_cat ); ?>
								</p>
							<?php endif; ?>
							<h3 class="m-0 font-display text-xl leading-none text-primary xl:text-4xl xl:leading-[0.9]">
								<?php echo travelseen_format_title( $feat_title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
							</h3>
						</div>
						<?php if ( $feat_by || $feat_date ) : ?>
							<div class="font-sans text-xs leading-[1.2] text-muted xl:text-sm">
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
						<?php endif; ?>
					</div>
				</a>
			</article>
		<?php endif; ?>

		<?php if ( $rest ) : ?>
			<div class="ts-edit-grid w-full">
				<?php
				foreach ( $rest as $post ) :
					setup_postdata( $post );
					$post_id   = $post->ID;
					$permalink = get_permalink( $post_id );
					$cat_label = travelseen_post_category_label( $post_id );
					$byline    = travelseen_post_byline( $post_id );
					$date      = get_the_date( 'F j, Y', $post_id );
					$title     = get_the_title( $post_id );
					$thumb_id  = get_post_thumbnail_id( $post_id );
					$thumb_url = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'travelseen-card' ) : '';
					$thumb_alt = $thumb_id ? trim( (string) get_post_meta( $thumb_id, '_wp_attachment_image_alt', true ) ) : '';
					if ( '' === $thumb_alt ) {
						$thumb_alt = $title;
					}
					?>
					<article class="ts-edit-card">
						<a class="group flex h-full flex-col gap-3 text-inherit no-underline" href="<?php echo esc_url( $permalink ); ?>">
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
							<div class="flex flex-col gap-1">
								<?php if ( $cat_label ) : ?>
									<p class="m-0 font-sans text-xs font-bold leading-normal text-primary">
										<?php echo esc_html( $cat_label ); ?>
									</p>
								<?php endif; ?>
								<h3 class="m-0 font-display text-lg leading-none text-primary xl:text-2xl">
									<?php echo travelseen_format_title( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
								</h3>
								<?php if ( $byline || $date ) : ?>
									<div class="font-sans text-xs leading-[1.2] text-muted xl:text-sm">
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
								<?php endif; ?>
							</div>
						</a>
					</article>
					<?php
				endforeach;
				wp_reset_postdata();
				?>
			</div>
		<?php endif; ?>
	</div>
</section>
