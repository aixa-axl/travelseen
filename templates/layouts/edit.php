<?php
/**
 * Layout: The TravelSeen Edit.
 *
 * Fields: heading, subtitle, tags, posts, posts_count.
 * Topic nav filters the feed in-place (WordPress tags).
 * Default panel: latest unused post per topic (first is featured).
 * If shared latest posts leave the row short, fill with the next
 * most recent posts from those topics.
 * Filtered panel: latest posts from the selected tag.
 *
 * @package TravelSeen
 */

$heading     = get_sub_field( 'heading' );
$subtitle    = get_sub_field( 'subtitle' );
$tags        = get_sub_field( 'tags' );
$selected    = get_sub_field( 'posts' );
$posts_count = get_sub_field( 'posts_count' );

// Back-compat if an older layout row still has categories saved.
if ( ( ! is_array( $tags ) || ! $tags ) && function_exists( 'get_sub_field' ) ) {
	$legacy = get_sub_field( 'categories' );
	if ( is_array( $legacy ) && $legacy ) {
		$tags = $legacy;
	}
}

if ( '' === $posts_count || null === $posts_count ) {
	$posts_count = 4;
}

$posts_count = max( 1, (int) $posts_count );
$term_ids    = travelseen_term_ids_from_field( $tags );
$nav_terms   = travelseen_edit_nav_terms( $term_ids, 'post_tag' );

$default_posts = travelseen_trending_posts( $selected, $posts_count, $term_ids, 'post_tag' );

// Manual picks stay as chosen. Auto feeds prefer each tag's latest post,
// then fill to the post count only when no other tag has an unused latest post.
if ( ( ! is_array( $selected ) || ! $selected ) && count( $default_posts ) < $posts_count ) {
	$fill_term_ids = $term_ids;
	if ( ! $fill_term_ids ) {
		foreach ( $nav_terms as $term ) {
			$fill_term_ids[] = (int) $term->term_id;
		}
	}
	$default_posts = travelseen_edit_backfill_posts( $default_posts, $posts_count, $fill_term_ids );
}

$filter_feeds = array();
foreach ( $nav_terms as $term ) {
	$filter_feeds[ (int) $term->term_id ] = travelseen_trending_posts( null, $posts_count, array( (int) $term->term_id ), 'post_tag' );
}

if ( ! $default_posts && ! $heading && ! $subtitle && ! $nav_terms ) {
	return;
}
?>
<section class="bg-white text-primary" data-edit-section>
	<div class="ts-section !items-stretch gap-7 xl:gap-20 xl:pb-20 xl:pt-10">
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

		<div class="ts-edit-panels w-full" data-edit-panels>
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
