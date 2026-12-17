<?php
/**
 * Category archive template.
 *
 * Page-backed categories (Been & Seen, Destinations, Hotels and stays,
 * Lifestyle, Trending) redirect to their dedicated pages in
 * template_redirect. This file is only a fallback for any other category.
 *
 * @package TravelSeen
 */

get_header();

include TRAVELSEEN_DIR . '/templates/category/parts/category-posts.php';

get_footer();
