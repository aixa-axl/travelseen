<?php
/**
 * Main template fallback.
 *
 * @package TravelSeen
 */

get_header();
?>

<div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
	<?php if ( have_posts() ) : ?>
		<div class="space-y-10">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class( 'space-y-4' ); ?>>
					<h1 class="text-3xl font-semibold tracking-tight text-slate-900">
						<a class="hover:underline" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h1>
					<div class="prose max-w-none text-slate-700">
						<?php the_excerpt(); ?>
					</div>
				</article>
				<?php
			endwhile;
			?>
		</div>
	<?php else : ?>
		<p class="text-slate-600"><?php esc_html_e( 'No posts found.', 'travelseen' ); ?></p>
	<?php endif; ?>
</div>

<?php
get_footer();
