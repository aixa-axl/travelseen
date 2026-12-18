<?php
/**
 * Been & Seen single — intro / title card.
 *
 * Desktop: logo → categories → byline → title → standfirst.
 * Mobile: logo → title → standfirst → categories → byline.
 *
 * @package TravelSeen
 */

$post_id = get_the_ID();

$title = get_the_title( $post_id );

$standfirst = '';
if ( function_exists( 'get_field' ) ) {
	$standfirst = get_field( 'bs_standfirst', $post_id );
}
$standfirst = is_string( $standfirst ) ? trim( $standfirst ) : '';
if ( '' === $standfirst ) {
	$standfirst = get_the_excerpt( $post_id );
}
$standfirst = is_string( $standfirst ) ? trim( $standfirst ) : '';

$author = '';
if ( function_exists( 'get_field' ) ) {
	$author = get_field( 'bs_author', $post_id );
}
$author = is_string( $author ) ? trim( $author ) : '';
if ( '' === $author ) {
	$author = travelseen_post_byline( $post_id );
	// Strip leading "By " — template adds it.
	if ( 0 === stripos( $author, 'By ' ) ) {
		$author = trim( substr( $author, 3 ) );
	}
}

$date = get_the_date( 'F j, Y', $post_id );

// Article page: all categories then tags (no card limit). Categories link to archives.
$topics = travelseen_post_topic_items( $post_id, 0 );

$logo_url = TRAVELSEEN_URI . '/assets/images/logo-been-seen.png';

if ( '' === $title && '' === $standfirst ) {
	return;
}
?>
<section class="ts-bs-post-intro bg-white text-primary" aria-label="<?php esc_attr_e( 'Article introduction', 'travelseen' ); ?>">
	<div class="ts-bs-post-intro__inner mx-auto flex w-full max-w-site flex-col items-center px-6 pb-4 pt-10 md:px-10 md:pb-10 md:pt-16 xl:px-10 xl:pb-10 xl:pt-20">
		<img
			src="<?php echo esc_url( $logo_url ); ?>"
			alt="<?php echo esc_attr__( 'Been & Seen', 'travelseen' ); ?>"
			class="ts-bs-post-intro__logo order-1 h-auto w-[105px] md:w-[140px] xl:w-[173px]"
			width="173"
			height="60"
			decoding="async"
		/>

		<?php if ( $topics || $author || $date ) : ?>
			<div class="ts-bs-post-intro__meta order-3 mt-4 flex w-full flex-col items-start gap-1 md:order-2 md:mt-6 md:items-center md:gap-2 xl:mt-6">
				<?php if ( $topics ) : ?>
					<p class="ts-bs-post-intro__cats m-0 flex flex-wrap items-center gap-x-2 gap-y-1 font-sans text-xs font-semibold uppercase leading-normal text-primary md:justify-center md:gap-x-3 xl:text-sm">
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
								<a class="ts-bs-post-intro__cat-link" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $name ); ?></a>
							<?php else : ?>
								<span><?php echo esc_html( $name ); ?></span>
							<?php endif; ?>
							<?php if ( $i < $count - 1 ) : ?>
								<span class="ts-bs-post-intro__cat-sep" aria-hidden="true">·</span>
							<?php endif; ?>
							<?php
							++$i;
						endforeach;
						?>
					</p>
				<?php endif; ?>

				<?php if ( $author || $date ) : ?>
					<p class="ts-bs-post-intro__byline m-0 flex flex-wrap items-center gap-1 font-sans text-xs leading-tight text-muted md:justify-center md:gap-3 xl:text-sm">
						<?php if ( $author ) : ?>
							<span><?php echo esc_html( sprintf( /* translators: %s: author name */ __( 'By %s', 'travelseen' ), $author ) ); ?></span>
						<?php endif; ?>
						<?php if ( $date ) : ?>
							<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $post_id ) ); ?>">
								<?php echo esc_html( $date ); ?>
							</time>
						<?php endif; ?>
					</p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( '' !== $title ) : ?>
			<h1 class="ts-bs-post-intro__title order-2 mt-4 m-0 w-full max-w-[340px] text-left font-display font-normal leading-[1.1] text-primary md:order-3 md:mt-6 md:max-w-[520px] md:text-center xl:mt-6 xl:max-w-[664px]">
				<?php echo travelseen_format_title( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
			</h1>
		<?php endif; ?>

		<?php if ( '' !== $standfirst ) : ?>
			<p class="ts-bs-post-intro__standfirst order-2 mt-4 m-0 w-full max-w-[218px] text-left font-display text-sm italic leading-none text-primary md:order-4 md:mt-0 md:max-w-[400px] md:text-center md:text-lg xl:max-w-[504px] xl:text-xl">
				<?php echo esc_html( $standfirst ); ?>
			</p>
		<?php endif; ?>
	</div>
</section>
