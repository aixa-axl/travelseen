<?php
/**
 * Theme footer.
 *
 * @package TravelSeen
 */
?>
</main>

<footer class="mt-auto border-t border-slate-200 bg-slate-50">
	<div class="mx-auto grid max-w-6xl gap-8 px-4 py-10 sm:px-6 md:grid-cols-3 lg:px-8">
		<div>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer_col_1',
					'container'      => false,
					'menu_class'     => 'flex flex-col gap-2 text-sm text-slate-700',
					'fallback_cb'    => false,
					'depth'          => 1,
				)
			);
			?>
		</div>
		<div>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer_col_2',
					'container'      => false,
					'menu_class'     => 'flex flex-col gap-2 text-sm text-slate-700',
					'fallback_cb'    => false,
					'depth'          => 1,
				)
			);
			?>
		</div>
		<div>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer_col_3',
					'container'      => false,
					'menu_class'     => 'flex flex-col gap-2 text-sm text-slate-700',
					'fallback_cb'    => false,
					'depth'          => 1,
				)
			);
			?>
		</div>
	</div>

	<div class="border-t border-slate-200">
		<div class="mx-auto flex max-w-6xl flex-col gap-4 px-4 py-6 text-sm text-slate-600 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></p>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer_legal',
					'container'      => false,
					'menu_class'     => 'flex flex-wrap gap-4',
					'fallback_cb'    => false,
					'depth'          => 1,
				)
			);
			?>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
