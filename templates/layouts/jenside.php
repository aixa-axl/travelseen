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
$heading_emphasis = travelseen_heading_emphasis( get_sub_field( 'heading_emphasis' ) );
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

// Brand title fallbacks (ACF defaults only apply when the layout is first added).
if ( null === $heading_prefix || false === $heading_prefix || '' === trim( (string) $heading_prefix ) ) {
	$heading_prefix = 'The ';
}
if ( ! $heading_emphasis ) {
	$heading_emphasis = 'Jenside';
}
if ( null === $heading_suffix || false === $heading_suffix || '' === trim( (string) $heading_suffix ) ) {
	$heading_suffix = ' Track';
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
<section class="ts-jenside overflow-hidden bg-primary text-secondary">
	<?php // Wordmarks are full-bleed on the section (100% width), not the max-w-site content frame. ?>
	<?php if ( $has_heading ) : ?>
		<p class="ts-jenside-wordmark-top" aria-hidden="true">
			<span class="ts-jenside-wordmark-fit">
				<span><?php echo esc_html( $heading_prefix ); ?></span><em><?php echo esc_html( $heading_emphasis ); ?></em>
			</span>
		</p>
		<p class="ts-jenside-wordmark-bottom" aria-hidden="true">
			<span class="ts-jenside-wordmark-fit"><?php echo esc_html( trim( $heading_suffix ) ); ?></span>
		</p>
	<?php endif; ?>

	<div class="ts-jenside-frame relative mx-auto w-full max-w-site">
		<div class="ts-jenside-shell relative z-10">
		<?php if ( $has_heading ) : ?>
			<h2 class="m-0 font-display text-[42px] leading-none text-white xl:sr-only">
				<span><?php echo esc_html( $heading_prefix ); ?></span><em class="italic"><?php echo esc_html( $heading_emphasis ); ?></em><span><?php echo esc_html( $heading_suffix ); ?></span>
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
									class="ts-text-cta text-secondary no-underline"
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
				// Do not use $post — that overwrites the global page and breaks layouts below.
				foreach ( $posts as $index => $card_post ) :
					if ( ! ( $card_post instanceof WP_Post ) ) {
						continue;
					}
					$post_id       = $card_post->ID;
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
