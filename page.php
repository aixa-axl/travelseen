<?php
/**
 * Page template.
 *
 * Flexible field `page_sections` loads templates/layouts/{layout}.php.
 * Do not hardcode page content fallbacks here.
 *
 * @package TravelSeen
 */

get_header();

if ( have_posts() ) :
	while ( have_posts() ) :
		the_post();

		if ( function_exists( 'have_rows' ) && have_rows( 'page_sections' ) ) :
			while ( have_rows( 'page_sections' ) ) :
				the_row();

				$layout      = get_row_layout();
				$layout_file = TRAVELSEEN_DIR . '/templates/layouts/' . $layout . '.php';

				if ( $layout && file_exists( $layout_file ) ) {
					include $layout_file;
					// Layouts that loop posts must not leave the global $post as a card.
					wp_reset_postdata();
				}
			endwhile;
		endif;
	endwhile;
endif;

get_footer();
