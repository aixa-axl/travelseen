<?php
/**
 * Layout: Category Posts.
 *
 * Heading + optional featured story + card grid.
 * Filter auto-loaded posts by category and/or author,
 * or use Last 30 days (Trending) feed: any post from the last 30 days
 * (Trending category/tag optional), minus Exclude from Trending / Jenside / Been & Seen.
 *
 * Fields: heading, feed_source, category, author, posts, posts_per_page, show_featured, show_view_all.
 *
 * @package TravelSeen
 */

$heading        = get_sub_field( 'heading' );
$feed_source    = get_sub_field( 'feed_source' );
$category       = get_sub_field( 'category' );
$author         = get_sub_field( 'author' );
$selected       = get_sub_field( 'posts' );
$posts_per_page = get_sub_field( 'posts_per_page' );
$show_featured  = get_sub_field( 'show_featured' );
$show_view_all  = (bool) get_sub_field( 'show_view_all' );

$heading = is_string( $heading ) ? trim( $heading ) : '';

if ( is_array( $feed_source ) ) {
	$feed_source = isset( $feed_source['value'] ) ? $feed_source['value'] : (string) reset( $feed_source );
}
$feed_source = is_string( $feed_source ) ? sanitize_key( $feed_source ) : 'manual';
if ( ! in_array( $feed_source, array( 'manual', 'last_30_days' ), true ) ) {
	$feed_source = 'manual';
}

// Default on so existing layouts (saved before this field) keep the featured story.
if ( null === $show_featured || '' === $show_featured ) {
	$show_featured = true;
} else {
	$show_featured = (bool) $show_featured;
}

$term = null;
if ( $category instanceof WP_Term ) {
	$term = $category;
} elseif ( is_numeric( $category ) ) {
	$maybe = get_term( (int) $category, 'category' );
	if ( $maybe instanceof WP_Term && ! is_wp_error( $maybe ) ) {
		$term = $maybe;
	}
}

$author_user = null;
if ( $author instanceof WP_User ) {
	$author_user = $author;
} elseif ( is_object( $author ) && isset( $author->ID ) ) {
	$maybe_user = get_userdata( (int) $author->ID );
	if ( $maybe_user instanceof WP_User ) {
		$author_user = $maybe_user;
	}
} elseif ( is_array( $author ) && ! empty( $author['ID'] ) ) {
	$maybe_user = get_userdata( (int) $author['ID'] );
	if ( $maybe_user instanceof WP_User ) {
		$author_user = $maybe_user;
	}
} elseif ( is_numeric( $author ) ) {
	$maybe_user = get_userdata( (int) $author );
	if ( $maybe_user instanceof WP_User ) {
		$author_user = $maybe_user;
	}
}

if ( '' === $heading ) {
	if ( 'last_30_days' === $feed_source ) {
		$heading = '*Trending*';
	} elseif ( $author_user instanceof WP_User ) {
		$first = travelseen_author_first_name( $author_user );
		if ( '' !== $first ) {
			/* translators: %s: author first name */
			$heading = sprintf( __( 'The *latest* from %s', 'travelseen' ), $first );
		}
	} elseif ( $term instanceof WP_Term ) {
		/* translators: %s: category name */
		$heading = sprintf( __( 'The *latest* in %s', 'travelseen' ), strtolower( $term->name ) );
	}
}

$posts = array();

if ( 'last_30_days' === $feed_source ) {
	if ( $show_view_all || '' === $posts_per_page || null === $posts_per_page || false === $posts_per_page ) {
		$per_page = -1;
	} else {
		$per_page = (int) $posts_per_page;
	}
	$posts = travelseen_trending_last_days_posts( $per_page, 30 );
} else {
	if ( is_array( $selected ) && $selected ) {
		foreach ( $selected as $post ) {
			if ( $post instanceof WP_Post ) {
				$posts[] = $post;
			} elseif ( is_numeric( $post ) ) {
				$obj = get_post( (int) $post );
				if ( $obj instanceof WP_Post && 'publish' === $obj->post_status ) {
					$posts[] = $obj;
				}
			}
		}
	}

	if ( ! $posts ) {
		// Empty / 0 / null → all matching posts (WP uses -1).
		// View all needs the full list so the first 12 can be shown and the rest revealed.
		if ( $show_view_all || '' === $posts_per_page || null === $posts_per_page || false === $posts_per_page ) {
			$per_page = -1;
		} else {
			$per_page = (int) $posts_per_page;
			if ( $per_page <= 0 ) {
				$per_page = -1;
			}
		}

		$query_args = array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => $per_page,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'orderby'             => 'date',
			'order'               => 'DESC',
		);

		if ( $term instanceof WP_Term ) {
			$query_args['cat'] = (int) $term->term_id;
		}

		if ( $author_user instanceof WP_User ) {
			$query_args = travelseen_query_args_for_author( $query_args, (int) $author_user->ID );
		}

		// Latest from Jen posts only appear on Jenside Track.
		if ( ! travelseen_is_latest_from_jen_term( $term ) ) {
			$query_args = travelseen_query_args_exclude_latest_from_jen( $query_args );
		}

		$query_args = travelseen_query_args_exclude_featured( $query_args );

		$query = new WP_Query( $query_args );
		foreach ( $query->posts as $post ) {
			if ( $post instanceof WP_Post ) {
				$posts[] = $post;
			}
		}
		wp_reset_postdata();
	}
}

$posts = travelseen_posts_without_featured( $posts );

if ( ! $posts ) {
	return;
}

include TRAVELSEEN_DIR . '/templates/parts/latest-posts-feed.php';
