<?php
/**
 * Page template.
 *
 * Next: ACF Pro flexible content field `page_sections` will drive layouts
 * loaded from templates/layouts/{layout}.php. Do not hardcode page content here.
 *
 * @package TravelSeen
 */

get_header();

if ( have_posts() ) :
	while ( have_posts() ) :
		the_post();

		// ACF Pro + flexible layouts come next. Loop page_sections when present.
		if ( function_exists( 'have_rows' ) && have_rows( 'page_sections' ) ) :
			while ( have_rows( 'page_sections' ) ) :
				the_row();

				$layout      = get_row_layout();
				$layout_file = TRAVELSEEN_DIR . '/templates/layouts/' . $layout . '.php';

				if ( $layout && file_exists( $layout_file ) ) {
					include $layout_file;
				}
			endwhile;
		endif;
	endwhile;
endif;

get_footer();
