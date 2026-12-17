<?php
/**
 * Layout: The TravelSeen Edit.
 *
 * Fields: heading, subtitle, categories, posts, posts_count.
 * Topic nav filters the feed in-place (not category archive links).
 * Default panel: latest post per topic (first is featured).
 * Filtered panel: latest posts from the selected category.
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

$posts_count = max( 1, (int) $posts_count );
$term_ids    = travelseen_term_ids_from_field( $categories );
$nav_terms   = travelseen_edit_nav_terms( $term_ids );

// Skip Latest from Jen in Edit filters (those posts are Jenside-only).
$nav_terms = array_values(
	array_filter(
		$nav_terms,
		static function ( $term ) {
			return $term instanceof WP_Term && ! travelseen_is_latest_from_jen_term( $term );
		}
	)
);

$default_posts = travelseen_trending_posts( $selected, $posts_count, $term_ids );

$filter_feeds = array();
foreach ( $nav_terms as $term ) {
	$filter_feeds[ (int) $term->term_id ] = travelseen_trending_posts( null, $posts_count, array( (int) $term->term_id ) );
}

if ( ! $default_posts && ! $heading && ! $subtitle && ! $nav_terms ) {
	return;
}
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
					class="ts-edit-filters flex w-full flex-wrap items-start justify-center gap-x-6 gap-y-1.5 font-sans text-xs font-semibold uppercase leading-normal text-primary xl:w-auto xl:justify-end xl:text-sm"
					aria-label="<?php echo esc_attr__( 'Editorial topics', 'travelseen' ); ?>"
					data-edit-filters
				>
					<?php foreach ( $nav_terms as $term ) : ?>
						<button
							type="button"
							class="ts-edit-filter text-primary transition hover:underline"
							data-edit-filter="<?php echo esc_attr( (string) (int) $term->term_id ); ?>"
							aria-pressed="false"
						><?php echo esc_html( $term->name ); ?></button>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>
		</header>

		<div class="ts-edit-panels flex w-full flex-col gap-7 xl:gap-20" data-edit-panels>
			<div
				class="ts-edit-panel flex w-full flex-col gap-7 xl:gap-20"
				data-edit-panel="default"
				data-active="true"
			>
				<?php
				$posts = $default_posts;
				include TRAVELSEEN_DIR . '/templates/layouts/parts/edit-feed.php';
				?>
			</div>

			<?php foreach ( $nav_terms as $term ) : ?>
				<?php
				$term_id = (int) $term->term_id;
				$posts   = isset( $filter_feeds[ $term_id ] ) ? $filter_feeds[ $term_id ] : array();
				if ( ! $posts ) {
					continue;
				}
				?>
				<div
					class="ts-edit-panel flex w-full flex-col gap-7 xl:gap-20"
					data-edit-panel="<?php echo esc_attr( (string) $term_id ); ?>"
					data-active="false"
					hidden
				>
					<?php include TRAVELSEEN_DIR . '/templates/layouts/parts/edit-feed.php'; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
