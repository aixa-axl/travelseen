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

include TRAVELSEEN_DIR . '/templates/parts/latest-posts-feed.php';
