<?php
/**
 * Layout: The Jenside Track.
 *
 * Fields: heading_prefix, heading_emphasis, heading_suffix, portrait, eyebrow,
 * bio, link, category, post_label, posts, posts_count.
 *
 * @package TravelSeen
 */

$heading_prefix   = get_sub_field( 'heading_prefix' );
$heading_emphasis = get_sub_field( 'heading_emphasis' );
$heading_suffix   = get_sub_field( 'heading_suffix' );
$portrait         = get_sub_field( 'portrait' );
$eyebrow          = get_sub_field( 'eyebrow' );
$bio              = get_sub_field( 'bio' );
$link             = get_sub_field( 'link' );
$category         = get_sub_field( 'category' );
$post_label       = get_sub_field( 'post_label' );
$selected         = get_sub_field( 'posts' );
$posts_count      = get_sub_field( 'posts_count' );

if ( '' === $posts_count || null === $posts_count ) {
	$posts_count = 2;
}

if ( ! $post_label ) {
	$post_label = __( 'Latest from Jen', 'travelseen' );
}

$term_ids = array();
if ( $category instanceof WP_Term ) {
	$term_ids[] = (int) $category->term_id;
} elseif ( is_numeric( $category ) ) {
	$term_ids[] = (int) $category;
} elseif ( is_array( $category ) ) {
	$term_ids = travelseen_term_ids_from_field( $category );
}

$posts = travelseen_category_recent_posts( $selected, (int) $posts_count, $term_ids );

$portrait_url = travelseen_image_url( $portrait, 'large' );
$portrait_alt = travelseen_image_alt( $portrait );
if ( '' === $portrait_alt ) {
	$portrait_alt = __( 'Jennifer Atkinson', 'travelseen' );
}

$cta_url    = ! empty( $link['url'] ) ? $link['url'] : '';
$cta_label  = ! empty( $link['title'] ) ? $link['title'] : __( 'Explore the Jenside Track →', 'travelseen' );
$cta_target = ! empty( $link['target'] ) ? $link['target'] : '';
$cta_rel    = '_blank' === $cta_target ? 'noopener noreferrer' : '';

if ( ! $cta_url && $category instanceof WP_Term ) {
	$cta_url = get_term_link( $category );
	if ( is_wp_error( $cta_url ) ) {
		$cta_url = '';
	}
}

$has_heading = $heading_prefix || $heading_emphasis || $heading_suffix;

if ( ! $has_heading && ! $portrait_url && ! $bio && ! $posts ) {
	return;
}
?>
<section class="ts-jenside relative overflow-hidden bg-primary text-secondary">
	<?php if ( $has_heading ) : ?>
		<div class="pointer-events-none absolute inset-x-0 top-0 z-0 hidden select-none overflow-hidden xl:block" aria-hidden="true">
			<p class="m-0 whitespace-nowrap px-2 pt-2 font-display text-[clamp(80px,14vw,180px)] leading-none text-white">
				<?php if ( $heading_prefix ) : ?>
					<span><?php echo esc_html( $heading_prefix ); ?></span>
				<?php endif; ?>
				<?php if ( $heading_emphasis ) : ?>
					<em class="not-italic italic"><?php echo esc_html( $heading_emphasis ); ?></em>
				<?php endif; ?>
			</p>
		</div>
		<?php if ( $heading_suffix ) : ?>
			<div class="pointer-events-none absolute bottom-0 right-0 z-0 hidden select-none overflow-hidden xl:block" aria-hidden="true">
				<p class="m-0 pr-2 pb-2 text-right font-display text-[clamp(80px,14vw,180px)] leading-none text-white">
					<?php echo esc_html( trim( $heading_suffix ) ); ?>
				</p>
			</div>
		<?php endif; ?>
	<?php endif; ?>

	<div class="relative z-10 mx-auto flex w-full max-w-site flex-col gap-10 px-6 py-8 md:px-5 md:py-12 xl:gap-0 xl:px-5 xl:pb-16 xl:pt-48">
		<?php if ( $has_heading ) : ?>
			<h2 class="m-0 font-display text-[42px] leading-none text-white xl:sr-only">
				<?php if ( $heading_prefix ) : ?>
					<span><?php echo esc_html( $heading_prefix ); ?></span>
				<?php endif; ?>
				<?php if ( $heading_emphasis ) : ?>
					<em class="not-italic italic"><?php echo esc_html( $heading_emphasis ); ?></em>
				<?php endif; ?>
				<?php if ( $heading_suffix ) : ?>
					<span><?php echo esc_html( $heading_suffix ); ?></span>
				<?php endif; ?>
			</h2>
		<?php endif; ?>

		<div class="ts-jenside-layout">
			<div class="flex flex-col gap-3.5">
				<?php if ( $portrait_url ) : ?>
					<div class="ts-jenside-portrait relative w-full overflow-hidden bg-white/10">
						<img
							class="absolute inset-0 size-full object-cover grayscale"
							src="<?php echo esc_url( $portrait_url ); ?>"
							alt="<?php echo esc_attr( $portrait_alt ); ?>"
							loading="lazy"
							decoding="async"
						/>
					</div>
				<?php endif; ?>

				<?php if ( $eyebrow ) : ?>
					<p class="m-0 font-sans text-xs font-semibold uppercase leading-normal text-gold xl:text-sm">
						<?php echo esc_html( $eyebrow ); ?>
					</p>
				<?php endif; ?>

				<?php if ( $bio || $cta_url ) : ?>
					<div class="flex flex-col gap-1.5 text-secondary xl:gap-5">
						<?php if ( $bio ) : ?>
							<p class="m-0 font-sans text-xs leading-[1.2] xl:text-sm"><?php echo esc_html( $bio ); ?></p>
						<?php endif; ?>
						<?php if ( $cta_url ) : ?>
							<p class="m-0 text-right font-sans text-base leading-none">
								<a
									class="text-secondary no-underline transition hover:opacity-80"
									href="<?php echo esc_url( $cta_url ); ?>"
									<?php echo $cta_target ? ' target="' . esc_attr( $cta_target ) . '"' : ''; ?>
									<?php echo $cta_rel ? ' rel="' . esc_attr( $cta_rel ) . '"' : ''; ?>
								><?php echo esc_html( $cta_label ); ?></a>
							</p>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( $posts ) : ?>
				<div class="ts-jenside-posts">
					<?php
					foreach ( $posts as $index => $post ) :
						$post_id       = $post->ID;
						$permalink     = get_permalink( $post_id );
						$title         = get_the_title( $post_id );
						$byline        = travelseen_post_byline( $post_id );
						$date          = get_the_date( 'F j, Y', $post_id );
						$thumb_id      = get_post_thumbnail_id( $post_id );
						$thumb_url     = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'travelseen-card' ) : '';
						$thumb_alt     = $thumb_id ? trim( (string) get_post_meta( $thumb_id, '_wp_attachment_image_alt', true ) ) : '';
						$text_first_xl = ( 0 === (int) $index );
						if ( '' === $thumb_alt ) {
							$thumb_alt = $title;
						}
						?>
						<article class="<?php echo $text_first_xl ? 'ts-jenside-post-a' : 'ts-jenside-post-b'; ?>">
							<a class="group flex h-full flex-col bg-primary text-inherit no-underline xl:min-h-[435px]" href="<?php echo esc_url( $permalink ); ?>">
								<div class="ts-jenside-card-image relative w-full overflow-hidden bg-white/10 <?php echo $text_first_xl ? 'order-1 xl:order-2 xl:flex-1' : 'order-1 xl:flex-1'; ?>">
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

								<div class="flex flex-col gap-1 p-0 xl:p-2 <?php echo $text_first_xl ? 'order-2 xl:order-1' : 'order-2'; ?>">
									<?php if ( $post_label ) : ?>
										<p class="m-0 font-sans text-xs font-bold leading-normal text-white">
											<?php echo esc_html( $post_label ); ?>
										</p>
									<?php endif; ?>
									<h3 class="m-0 font-display text-[28px] leading-none text-white xl:text-4xl">
										<?php echo travelseen_format_title( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
									</h3>
									<?php if ( $byline || $date ) : ?>
										<div class="font-sans text-xs leading-[1.2] text-gold xl:text-sm">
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
					?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
