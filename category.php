<?php
/**
 * Category archive template.
 *
 * Been & Seen uses a dedicated Page (redirected in template_redirect).
 * Other categories: Category-hero + posts listing, then shared
 * `page_sections` (Newsletter, etc.) from term ACF.
 *
 * @package TravelSeen
 */

get_header();

include TRAVELSEEN_DIR . '/templates/category/parts/category-hero.php';
include TRAVELSEEN_DIR . '/templates/category/parts/category-posts.php';

$term = get_queried_object();
if ( $term instanceof WP_Term && function_exists( 'have_rows' ) && have_rows( 'page_sections', $term ) ) :
	while ( have_rows( 'page_sections', $term ) ) :
		the_row();

		$layout      = get_row_layout();
		$layout_file = TRAVELSEEN_DIR . '/templates/layouts/' . $layout . '.php';

		if ( $layout && file_exists( $layout_file ) ) {
			include $layout_file;
			wp_reset_postdata();
		}
	endwhile;
endif;

get_footer();
