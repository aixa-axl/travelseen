<?php
/**
 * Category archive template.
 *
 * Been & Seen uses a dedicated Page (redirected in template_redirect).
 * Other categories use Category-hero, then more sections as Figma lands.
 *
 * @package TravelSeen
 */

get_header();

include TRAVELSEEN_DIR . '/templates/category/parts/category-hero.php';
include TRAVELSEEN_DIR . '/templates/category/parts/category-posts.php';

get_footer();
