<?php
/**
 * Default single post (non Been & Seen).
 *
 * Hero (featured image) → intro → flexible article body → shared page layouts
 * (Meet the author, Posts, Newsletter, etc.).
 *
 * @package TravelSeen
 */

include TRAVELSEEN_DIR . '/templates/single/parts/article-hero.php';
include TRAVELSEEN_DIR . '/templates/single/parts/article-intro.php';
include TRAVELSEEN_DIR . '/templates/single/parts/article-content.php';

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
