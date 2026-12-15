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
$wordmark    = TRAVELSEEN_URI . '/assets/images/jenside-wordmark.svg';
$track_mark  = TRAVELSEEN_URI . '/assets/images/jenside-track-wordmark.svg';

if ( ! $has_heading && ! $portrait_url && ! $bio && ! $posts ) {
	return;
}
?>
<section class="ts-jenside overflow-hidden bg-primary text-secondary">
	<div class="ts-jenside-frame relative mx-auto w-full max-w-site">
		<?php // Desktop wordmarks — Figma 1280 frame coords. ?>
		<?php if ( $has_heading ) : ?>
			<img
				class="pointer-events-none absolute left-[505px] top-[-14px] z-0 hidden w-[799px] max-w-none select-none xl:block"
				src="<?php echo esc_url( $wordmark ); ?>"
				alt=""
				aria-hidden="true"
				width="799"
				height="276"
				decoding="async"
			/>
			<img
				class="pointer-events-none absolute left-[628px] top-[830px] z-0 hidden w-[659px] max-w-none select-none xl:block"
				src="<?php echo esc_url( $track_mark ); ?>"
				alt=""
				aria-hidden="true"
				width="659"
				height="222"
				decoding="async"
			/>
		<?php endif; ?>

		<div class="ts-jenside-shell relative z-10">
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
			<div class="ts-jenside-intro">
				<?php if ( $portrait_url ) : ?>
					<div class="ts-jenside-portrait relative w-full overflow-hidden bg-white/10">
						<img
							class="absolute inset-0 size-full object-cover object-top grayscale"
							src="<?php echo esc_url( $portrait_url ); ?>"
							alt="<?php echo esc_attr( $portrait_alt ); ?>"
							loading="lazy"
							decoding="async"
						/>
					</div>
				<?php endif; ?>

				<?php if ( $eyebrow ) : ?>
					<p class="ts-jenside-eyebrow m-0 font-sans text-xs font-semibold uppercase leading-normal text-gold xl:text-sm">
						<?php echo esc_html( $eyebrow ); ?>
					</p>
				<?php endif; ?>

				<?php if ( $bio || $cta_url ) : ?>
					<div class="flex flex-col gap-1.5 text-secondary xl:gap-5">
						<?php if ( $bio ) : ?>
							<p class="m-0 text-justify font-sans text-xs leading-[1.2] xl:text-sm"><?php echo esc_html( $bio ); ?></p>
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
					$slot_class    = ( 0 === (int) $index ) ? 'ts-jenside-post-a' : 'ts-jenside-post-b';
					if ( '' === $thumb_alt ) {
						$thumb_alt = $title;
					}
					?>
					<article class="<?php echo esc_attr( $slot_class ); ?>">
						<a class="ts-jenside-card-link group" href="<?php echo esc_url( $permalink ); ?>">
							<div class="ts-jenside-card-image relative w-full overflow-hidden bg-white/10 <?php echo $text_first_xl ? 'order-1 xl:order-2' : 'order-1'; ?>">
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

							<div class="flex flex-col gap-1 xl:gap-1 xl:p-2 <?php echo $text_first_xl ? 'order-2 xl:order-1' : 'order-2'; ?>">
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
			<?php endif; ?>
		</div>
	</div>
	</div>
</section>
