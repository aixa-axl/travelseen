<?php
/**
 * Theme footer.
 *
 * Options (Header & Footer → Footer):
 * footer_logo, footer_col_*_heading, footer_col_*_links,
 * footer_copyright, footer_legal_links.
 *
 * @package TravelSeen
 */

$footer_logo = function_exists( 'get_field' ) ? get_field( 'footer_logo', 'option' ) : null;
$header_logo = function_exists( 'get_field' ) ? get_field( 'header_logo', 'option' ) : null;
$logo        = travelseen_image_url( $footer_logo ) ? $footer_logo : $header_logo;

$col_1       = function_exists( 'get_field' ) ? get_field( 'footer_col_1_heading', 'option' ) : '';
$col_2       = function_exists( 'get_field' ) ? get_field( 'footer_col_2_heading', 'option' ) : '';
$col_3       = function_exists( 'get_field' ) ? get_field( 'footer_col_3_heading', 'option' ) : '';
$col_1_links = function_exists( 'get_field' ) ? get_field( 'footer_col_1_links', 'option' ) : array();
$col_2_links = function_exists( 'get_field' ) ? get_field( 'footer_col_2_links', 'option' ) : array();
$col_3_links = function_exists( 'get_field' ) ? get_field( 'footer_col_3_links', 'option' ) : array();
$legal_links = function_exists( 'get_field' ) ? get_field( 'footer_legal_links', 'option' ) : array();
$copyright   = function_exists( 'get_field' ) ? get_field( 'footer_copyright', 'option' ) : '';

if ( ! $copyright ) {
	$copyright = get_bloginfo( 'name' );
}

$link_class  = 'flex flex-col gap-2 text-sm text-slate-700';
$legal_class = 'flex flex-wrap gap-4';
?>
</main>

<footer class="mt-auto border-t border-slate-200 bg-slate-50">
	<div class="mx-auto grid max-w-6xl gap-8 px-4 py-10 sm:px-6 md:grid-cols-4 lg:px-8">
		<div>
			<a class="inline-block text-base font-semibold tracking-tight text-slate-900" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php travelseen_the_logo( $logo, 'h-8 w-auto' ); ?>
			</a>
		</div>

		<nav aria-label="<?php echo esc_attr( $col_1 ? $col_1 : __( 'Footer column 1', 'travelseen' ) ); ?>">
			<?php if ( $col_1 ) : ?>
				<p class="mb-3 text-sm font-semibold text-slate-900"><?php echo esc_html( $col_1 ); ?></p>
			<?php endif; ?>
			<?php
			if ( ! travelseen_the_link_rows( $col_1_links, $link_class ) ) {
				travelseen_the_menu( 'footer_col_1', $link_class );
			}
			?>
		</nav>

		<nav aria-label="<?php echo esc_attr( $col_2 ? $col_2 : __( 'Footer column 2', 'travelseen' ) ); ?>">
			<?php if ( $col_2 ) : ?>
				<p class="mb-3 text-sm font-semibold text-slate-900"><?php echo esc_html( $col_2 ); ?></p>
			<?php endif; ?>
			<?php
			if ( ! travelseen_the_link_rows( $col_2_links, $link_class ) ) {
				travelseen_the_menu( 'footer_col_2', $link_class );
			}
			?>
		</nav>

		<nav aria-label="<?php echo esc_attr( $col_3 ? $col_3 : __( 'Footer column 3', 'travelseen' ) ); ?>">
			<?php if ( $col_3 ) : ?>
				<p class="mb-3 text-sm font-semibold text-slate-900"><?php echo esc_html( $col_3 ); ?></p>
			<?php endif; ?>
			<?php
			if ( ! travelseen_the_link_rows( $col_3_links, $link_class ) ) {
				travelseen_the_menu( 'footer_col_3', $link_class );
			}
			?>
		</nav>
	</div>

	<div class="border-t border-slate-200">
		<div class="mx-auto flex max-w-6xl flex-col gap-4 px-4 py-6 text-sm text-slate-600 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( $copyright ); ?></p>
			<?php
			if ( ! travelseen_the_link_rows( $legal_links, $legal_class ) ) {
				travelseen_the_menu( 'footer_legal', $legal_class );
			}
			?>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
