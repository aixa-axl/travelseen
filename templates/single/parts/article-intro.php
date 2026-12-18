<?php
/**
 * Article single — intro / title card.
 *
 * Topics (tags first, then categories) → byline → title → standfirst.
 * No Been & Seen logo (standard posts only).
 *
 * @package TravelSeen
 */

$post_id = get_the_ID();

$title = get_the_title( $post_id );

$standfirst = '';
if ( function_exists( 'get_field' ) ) {
	$standfirst = get_field( 'article_standfirst', $post_id );
}
$standfirst = is_string( $standfirst ) ? trim( $standfirst ) : '';
if ( '' === $standfirst ) {
	$standfirst = get_the_excerpt( $post_id );
}
$standfirst = is_string( $standfirst ) ? trim( $standfirst ) : '';

$author = '';
if ( function_exists( 'get_field' ) ) {
	$author = get_field( 'article_author', $post_id );
}
$author = is_string( $author ) ? trim( $author ) : '';
if ( '' === $author ) {
	$author = travelseen_post_byline( $post_id );
	// Strip leading "By " — template adds it.
	if ( 0 === stripos( $author, 'By ' ) ) {
		$author = trim( substr( $author, 3 ) );
	}
}

$date       = get_the_date( 'F j, Y', $post_id );
$date_short = get_the_date( 'd F Y', $post_id );

// Article page: all categories then tags (no card limit). Categories link to archives.
$topics = travelseen_post_topic_items( $post_id, 0 );

if ( '' === $title && '' === $standfirst ) {
	return;
}
?>
<section class="ts-article-intro bg-white text-primary" aria-label="<?php esc_attr_e( 'Article introduction', 'travelseen' ); ?>">
	<div class="ts-article-intro__inner mx-auto flex w-full max-w-site flex-col items-center px-6 pb-4 pt-10 md:px-10 md:pb-10 md:pt-16 xl:px-10 xl:pb-10 xl:pt-20">
		<?php if ( $topics ) : ?>
			<p class="ts-article-intro__cats m-0 flex flex-wrap items-center justify-center gap-x-2 gap-y-1 font-sans text-xs font-semibold uppercase leading-normal text-primary md:gap-x-3 xl:text-sm">
				<?php
				$i     = 0;
				$count = count( $topics );
				foreach ( $topics as $topic ) :
					$name = isset( $topic['name'] ) ? (string) $topic['name'] : '';
					$url  = isset( $topic['url'] ) ? (string) $topic['url'] : '';
					if ( '' === $name ) {
						++$i;
						continue;
					}
					if ( '' !== $url ) :
						?>
						<a class="ts-article-intro__cat-link" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $name ); ?></a>
					<?php else : ?>
						<span><?php echo esc_html( $name ); ?></span>
					<?php endif; ?>
					<?php if ( $i < $count - 1 ) : ?>
						<span class="ts-article-intro__cat-sep" aria-hidden="true">·</span>
					<?php endif; ?>
					<?php
					++$i;
				endforeach;
				?>
			</p>
		<?php endif; ?>

		<?php if ( $author || $date ) : ?>
			<div class="ts-article-intro__byline mt-3 flex w-full flex-col items-center gap-1 font-sans text-xs leading-tight text-muted md:mt-4 md:flex-row md:flex-wrap md:justify-center md:gap-3 xl:text-sm">
				<?php if ( $author ) : ?>
					<p class="m-0">
						<?php echo esc_html( sprintf( /* translators: %s: author name */ __( 'By %s', 'travelseen' ), $author ) ); ?>
					</p>
				<?php endif; ?>
				<?php if ( $author && $date ) : ?>
					<span class="ts-article-intro__byline-sep hidden md:inline" aria-hidden="true">·</span>
				<?php endif; ?>
				<?php if ( $date ) : ?>
					<p class="ts-article-intro__date-desktop m-0 hidden md:block">
						<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $post_id ) ); ?>">
							<?php echo esc_html( $date ); ?>
						</time>
					</p>
					<p class="ts-article-intro__date-mobile m-0 md:hidden">
						<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $post_id ) ); ?>">
							<?php
							echo esc_html(
								sprintf(
									/* translators: %s: published date */
									__( 'Published %s', 'travelseen' ),
									$date_short
								)
							);
							?>
						</time>
					</p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( '' !== $title ) : ?>
			<h1 class="ts-article-intro__title mt-6 m-0 w-full max-w-[340px] text-center font-display font-normal leading-[1.1] text-primary md:mt-8 md:max-w-[640px] xl:mt-8 xl:max-w-[800px]">
				<?php echo travelseen_format_title( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
			</h1>
		<?php endif; ?>

		<?php if ( '' !== $standfirst ) : ?>
			<p class="ts-article-intro__standfirst mt-4 m-0 w-full max-w-[280px] text-center font-display text-sm italic leading-[1.25] text-primary md:mt-6 md:max-w-[480px] md:text-lg xl:max-w-[560px] xl:text-xl">
				<?php echo travelseen_format_title( $standfirst ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
			</p>
		<?php endif; ?>
	</div>
</section>
