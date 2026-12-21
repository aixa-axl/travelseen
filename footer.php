<?php
/**
 * Theme footer — desktop / tablet / mobile from TravelSeen Figma.
 *
 * Options (Header & Footer → Footer):
 * footer_logo, footer_address, footer_col_*_heading, footer_col_*_links,
 * footer_atol_text, footer_trust_logo_1, footer_trust_logo_2, footer_copyright.
 * Social icons reuse header_social.
 *
 * @package TravelSeen
 */

$footer_logo = function_exists( 'get_field' ) ? get_field( 'footer_logo', 'option' ) : null;
$header_logo = function_exists( 'get_field' ) ? get_field( 'header_logo', 'option' ) : null;
$logo        = travelseen_image_url( $footer_logo ) ? $footer_logo : $header_logo;

$address = function_exists( 'get_field' ) ? get_field( 'footer_address', 'option' ) : '';
if ( ! $address ) {
	$address = "Didsbury Business Centre,\n137 Barlow Moor Road,\nDidsbury, Manchester,\nM20 2PW";
}

$col_1       = function_exists( 'get_field' ) ? get_field( 'footer_col_1_heading', 'option' ) : '';
$col_2       = function_exists( 'get_field' ) ? get_field( 'footer_col_2_heading', 'option' ) : '';
$col_3       = function_exists( 'get_field' ) ? get_field( 'footer_col_3_heading', 'option' ) : '';
$col_1_links = function_exists( 'get_field' ) ? get_field( 'footer_col_1_links', 'option' ) : array();
$col_2_links = function_exists( 'get_field' ) ? get_field( 'footer_col_2_links', 'option' ) : array();
$col_3_links = function_exists( 'get_field' ) ? get_field( 'footer_col_3_links', 'option' ) : array();

if ( ! $col_1 ) {
	$col_1 = __( 'Explore', 'travelseen' );
}
if ( ! $col_2 ) {
	$col_2 = __( 'TravelSeen', 'travelseen' );
}
if ( ! $col_3 ) {
	$col_3 = __( 'Useful information', 'travelseen' );
}

$atol = function_exists( 'get_field' ) ? get_field( 'footer_atol_text', 'option' ) : '';
if ( ! $atol ) {
	$atol = 'Some of the flights and flight-inclusive holidays on this website are financially protected by the ATOL scheme. But ATOL protection does not apply to all holiday and travel services listed on this website. This website will provide you with information on the protection that applies in the case of each holiday and travel service offered before you make your booking. If you do not receive an ATOL Certificate then the booking will not be ATOL protected. If you do receive an ATOL Certificate but all the parts of your trip are not listed on it, those parts will not be ATOL protected. Please see our booking conditions for information, or for more information about financial protection and the ATOL Certificate go to: www.caa.co.uk.';
}

$trust_1     = function_exists( 'get_field' ) ? get_field( 'footer_trust_logo_1', 'option' ) : null;
$trust_2     = function_exists( 'get_field' ) ? get_field( 'footer_trust_logo_2', 'option' ) : null;
$trust_1_url = travelseen_trust_logo_url( $trust_1, 'atol-protected.png' );
$trust_2_url = travelseen_trust_logo_url( $trust_2, 'travel-trust-association.png' );

$copyright = function_exists( 'get_field' ) ? get_field( 'footer_copyright', 'option' ) : '';
if ( ! $copyright ) {
	$copyright = 'TravelSeen';
}

$menu_link_utils = ' [&>li>a]:font-sans [&>li>a]:text-xs [&>li>a]:uppercase [&>li>a]:leading-tight [&>li>a]:text-white [&>li>a]:no-underline [&>li>a]:hover:underline [&>li>a]:focus-visible:underline xl:[&>li>a]:text-sm xl:[&>li>a]:leading-normal';
$col_list        = 'm-0 flex list-none flex-wrap items-center justify-center gap-4 p-0 md:justify-start xl:flex-col xl:items-start xl:gap-3';
?>
</main>

<footer class="mt-auto bg-primary text-white">
	<div class="mx-auto flex max-w-site flex-col gap-10 px-4 py-10 md:gap-12 md:px-8 xl:gap-[80px] xl:px-11 xl:pb-8 xl:pt-8">

		<div class="flex flex-col gap-10 xl:gap-20">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="mx-auto block no-underline xl:mx-0">
				<span class="xl:hidden">
					<?php travelseen_the_logo( $logo, 'h-[33px] w-[221px] max-w-full object-contain', 'footer' ); ?>
				</span>
				<span class="hidden xl:block">
					<?php travelseen_the_logo( $logo, 'h-[54px] w-[357px] max-w-full object-contain', 'footer' ); ?>
				</span>
			</a>

			<div class="flex flex-col items-center gap-4 xl:hidden">
				<?php travelseen_the_social_icons( 'm-0 flex list-none items-center justify-center gap-4 p-0', 19 ); ?>
				<p class="m-0 whitespace-pre-line text-center font-sans text-xs leading-normal text-white"><?php echo esc_html( $address ); ?></p>
			</div>

			<hr class="w-full border-0 border-t border-white/40 xl:hidden" />

			<div class="flex flex-col items-center gap-10 md:grid md:grid-cols-2 md:items-start md:gap-x-8 md:gap-y-10 xl:flex xl:flex-row xl:items-start xl:justify-between xl:gap-0">
				<div class="hidden w-[205px] shrink-0 flex-col gap-10 xl:flex">
					<p class="m-0 whitespace-pre-line font-sans text-sm leading-normal text-white"><?php echo esc_html( $address ); ?></p>
					<?php travelseen_the_social_icons( 'm-0 flex w-48 list-none items-center justify-between p-0', 26 ); ?>
				</div>

				<div class="flex w-full flex-col items-center gap-4 md:items-start xl:w-[180px] xl:gap-10">
					<p class="m-0 font-display text-[23px] leading-none text-white xl:text-4xl"><?php echo esc_html( $col_1 ); ?></p>
					<?php
					if ( ! travelseen_the_link_rows( $col_1_links, $col_list, 'ts-footer-link' ) ) {
						travelseen_the_menu( 'footer_col_1', $col_list . $menu_link_utils );
					}
					?>
				</div>

				<div class="flex w-full flex-col items-center gap-4 md:items-start xl:w-[180px] xl:gap-10">
					<p class="m-0 font-display text-[23px] leading-none text-white xl:text-4xl"><?php echo esc_html( $col_2 ); ?></p>
					<?php
					if ( ! travelseen_the_link_rows( $col_2_links, $col_list, 'ts-footer-link' ) ) {
						travelseen_the_menu( 'footer_col_2', $col_list . $menu_link_utils );
					}
					?>
				</div>

				<div class="flex w-full flex-col items-center gap-4 md:col-span-2 md:items-start xl:col-auto xl:w-[180px] xl:gap-10">
					<p class="m-0 max-w-[180px] text-center font-display text-[23px] leading-none text-white md:text-left xl:text-4xl"><?php echo esc_html( $col_3 ); ?></p>
					<?php
					if ( ! travelseen_the_link_rows( $col_3_links, $col_list, 'ts-footer-link' ) ) {
						travelseen_the_menu( 'footer_col_3', $col_list . $menu_link_utils );
					}
					?>
				</div>
			</div>
		</div>

		<hr class="w-full border-0 border-t border-white/40 xl:hidden" />

		<div class="flex flex-col gap-4">
			<div class="flex flex-col gap-4 xl:flex-row xl:items-start xl:gap-10">
				<p class="order-2 m-0 flex-1 text-justify font-sans text-xs leading-normal text-secondary xl:order-1 xl:text-left"><?php echo esc_html( $atol ); ?></p>
				<div class="order-1 flex items-center gap-4 xl:order-2 xl:gap-6">
					<img src="<?php echo esc_url( $trust_1_url ); ?>" alt="<?php esc_attr_e( 'ATOL Protected', 'travelseen' ); ?>" class="h-9 w-9 object-contain xl:h-[76px] xl:w-[75px]" width="75" height="76" />
					<img src="<?php echo esc_url( $trust_2_url ); ?>" alt="<?php esc_attr_e( 'Travel Trust Association', 'travelseen' ); ?>" class="h-[35px] w-[65px] object-contain xl:h-[72px] xl:w-[134px]" width="134" height="72" />
				</div>
			</div>
			<p class="m-0 font-sans text-xs uppercase leading-tight text-white xl:text-sm">
				&copy; <?php echo esc_html( sprintf( 'Copyright %s {%s}', $copyright, gmdate( 'Y' ) ) ); ?>
			</p>
		</div>
	</div>
</footer>

<?php include TRAVELSEEN_DIR . '/templates/parts/subscribe-popup.php'; ?>

<?php wp_footer(); ?>
</body>
</html>
