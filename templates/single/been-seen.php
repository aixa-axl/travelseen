<?php
/**
 * Been & Seen travel diary — single post.
 *
 * Diary body uses `bs_sections`. Shared page layouts (`page_sections`)
 * render below — Meet the author, Posts, Newsletter, etc.
 *
 * @package TravelSeen
 */

include TRAVELSEEN_DIR . '/templates/single/parts/been-seen-hero.php';
include TRAVELSEEN_DIR . '/templates/single/parts/been-seen-intro.php';
include TRAVELSEEN_DIR . '/templates/single/parts/been-seen-content.php';

if ( function_exists( 'have_rows' ) && have_rows( 'page_sections' ) ) :
	while ( have_rows( 'page_sections' ) ) :
		the_row();

		$layout      = get_row_layout();
		$layout_file = TRAVELSEEN_DIR . '/templates/layouts/' . $layout . '.php';

		if ( $layout && file_exists( $layout_file ) ) {
			include $layout_file;
			wp_reset_postdata();
		}
	endwhile;
endif;
