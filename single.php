<?php
/**
 * Single post template.
 *
 * Been & Seen posts use the diary template; other posts use the article template.
 *
 * @package TravelSeen
 */

get_header();

if ( have_posts() ) :
	while ( have_posts() ) :
		the_post();

		if ( travelseen_post_has_been_seen( get_the_ID() ) ) {
			include TRAVELSEEN_DIR . '/templates/single/been-seen.php';
		} else {
			include TRAVELSEEN_DIR . '/templates/single/default.php';
		}
	endwhile;
endif;

get_footer();
