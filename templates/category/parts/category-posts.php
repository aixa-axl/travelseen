<?php
/**
 * Category archive fallback — latest posts listing.
 *
 * Used only when a category has no dedicated landing page.
 * Heading + featured story + card grid for the current category.
 *
 * @package TravelSeen
 */

$term = get_queried_object();
if ( ! ( $term instanceof WP_Term ) ) {
	return;
}

$term_id = (int) $term->term_id;

/* translators: %s: category name */
$heading       = sprintf( __( 'The *latest* in %s', 'travelseen' ), strtolower( $term->name ) );
$show_view_all = true;

$query_args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => -1,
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

include TRAVELSEEN_DIR . '/templates/parts/latest-posts-feed.php';
