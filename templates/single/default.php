<?php
/**
 * Default single post (non Been & Seen).
 *
 * @package TravelSeen
 */
?>
<article <?php post_class( 'mx-auto w-full max-w-site px-4 py-12 md:px-5 md:py-16' ); ?>>
	<header class="mb-8 max-w-3xl">
		<h1 class="m-0 font-display text-[28px] font-normal leading-[1.1] text-primary md:text-[36px] xl:text-[48px]">
			<?php echo travelseen_format_title( get_the_title() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
		</h1>
		<p class="mt-3 font-sans text-sm text-muted">
			<?php
			echo esc_html(
				sprintf(
					/* translators: 1: author, 2: date */
					__( 'By %1$s · %2$s', 'travelseen' ),
					get_the_author(),
					get_the_date()
				)
			);
			?>
		</p>
	</header>

	<?php if ( has_post_thumbnail() ) : ?>
		<figure class="mb-10 overflow-hidden">
			<?php the_post_thumbnail( 'full', array( 'class' => 'h-auto w-full object-cover' ) ); ?>
		</figure>
	<?php endif; ?>

	<div class="prose prose-primary max-w-3xl font-sans text-base leading-normal text-primary">
		<?php the_content(); ?>
	</div>
</article>
