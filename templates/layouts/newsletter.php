<?php
/**
 * Layout: Newsletter signup (Weekly Travel Edit).
 *
 * Desktop: full-bleed image with signup card overlay.
 * Mobile/tablet: stacked image + panel.
 * Form: Reach CRM embed code (ACF).
 *
 * Fields: image, eyebrow, heading, heading_emphasis, text, panel_color,
 * crm_embed, privacy_text, privacy_link, show_social.
 *
 * @package TravelSeen
 */

$image            = get_sub_field( 'image' );
$eyebrow          = get_sub_field( 'eyebrow' );
$heading          = get_sub_field( 'heading' );
$heading_emphasis = get_sub_field( 'heading_emphasis' );
$text             = get_sub_field( 'text' );
$panel_color      = get_sub_field( 'panel_color' );
$crm_embed        = get_sub_field( 'crm_embed' );
$privacy_text     = get_sub_field( 'privacy_text' );
$privacy_link     = get_sub_field( 'privacy_link' );
$show_social      = get_sub_field( 'show_social' );

$image_url = travelseen_image_url( $image, 'full' );
$image_alt = travelseen_image_alt( $image );
$crm_embed = is_string( $crm_embed ) ? trim( $crm_embed ) : '';

$has_image = (bool) $image_url;

$allowed_panels = array( 'teal', 'secondary', 'primary' );
// ACF select may return a string value or, rarely, an array when return_format differs.
if ( is_array( $panel_color ) ) {
	$panel_color = isset( $panel_color['value'] ) ? $panel_color['value'] : (string) reset( $panel_color );
}
$panel_color = is_string( $panel_color ) ? sanitize_key( $panel_color ) : '';
if ( ! in_array( $panel_color, $allowed_panels, true ) ) {
	$panel_color = 'secondary';
}

$panel_hex = array(
	'teal'      => '#3a6878',
	'secondary' => '#f1fafd',
	'primary'   => '#0c1535',
);
$panel_fg = ( 'secondary' === $panel_color ) ? '#0c1535' : '#ffffff';

$privacy_html = '';
if ( is_string( $privacy_text ) && '' !== $privacy_text ) {
	$privacy_label  = ! empty( $privacy_link['title'] ) ? $privacy_link['title'] : __( 'Privacy Policy', 'travelseen' );
	$privacy_url    = ! empty( $privacy_link['url'] ) ? $privacy_link['url'] : '';
	$privacy_target = ! empty( $privacy_link['target'] ) ? $privacy_link['target'] : '';

	if ( $privacy_url && false !== strpos( $privacy_text, '[privacy]' ) ) {
		$link = sprintf(
			'<a href="%s" class="underline"%s>%s</a>',
			esc_url( $privacy_url ),
			$privacy_target ? ' target="' . esc_attr( $privacy_target ) . '" rel="noopener noreferrer"' : '',
			esc_html( $privacy_label )
		);
		$privacy_html = str_replace( '[privacy]', $link, esc_html( $privacy_text ) );
	} elseif ( $privacy_url ) {
		$privacy_html = esc_html( $privacy_text ) . ' <a href="' . esc_url( $privacy_url ) . '" class="underline"'
			. ( $privacy_target ? ' target="' . esc_attr( $privacy_target ) . '" rel="noopener noreferrer"' : '' )
			. '>' . esc_html( $privacy_label ) . '</a>';
	} else {
		$privacy_html = esc_html( str_replace( '[privacy]', $privacy_label, $privacy_text ) );
	}
}

if ( ! $has_image && ! $eyebrow && ! $heading && ! $heading_emphasis && ! $text && ! $crm_embed && ! $privacy_html ) {
	return;
}

// Full class names listed for Tailwind detection / debugging.
$panel_classes = array(
	'teal'      => 'ts-newsletter-card--teal',
	'secondary' => 'ts-newsletter-card--secondary',
	'primary'   => 'ts-newsletter-card--primary',
);
$card_class = 'ts-newsletter-card ' . $panel_classes[ $panel_color ];
?>
<section class="ts-newsletter bg-secondary">
	<div class="ts-newsletter-shell relative w-full overflow-hidden xl:min-h-[632px]">
		<?php if ( $has_image ) : ?>
			<img
				src="<?php echo esc_url( $image_url ); ?>"
				alt="<?php echo esc_attr( $image_alt ); ?>"
				class="ts-newsletter-bg"
				width="1280"
				height="632"
				loading="lazy"
				decoding="async"
			/>
		<?php endif; ?>

		<div
			class="<?php echo esc_attr( $card_class ); ?> relative z-10 flex w-full flex-col xl:absolute xl:right-5 xl:top-8 xl:w-[338px] xl:min-h-[580px] xl:justify-between xl:px-6 xl:py-3"
			style="background-color: <?php echo esc_attr( $panel_hex[ $panel_color ] ); ?>; color: <?php echo esc_attr( $panel_fg ); ?>;"
			data-panel="<?php echo esc_attr( $panel_color ); ?>"
		>
			<div class="ts-newsletter-copy flex w-full flex-col gap-1 px-4 pt-10 text-center xl:gap-3 xl:px-0 xl:pt-0">
				<?php if ( $eyebrow ) : ?>
					<p class="ts-newsletter-fg m-0 font-sans text-xs font-semibold uppercase leading-normal xl:text-sm">
						<?php echo esc_html( $eyebrow ); ?>
					</p>
				<?php endif; ?>

				<?php if ( $heading || $heading_emphasis ) : ?>
					<h2 class="ts-newsletter-fg m-0 font-display text-[23px] leading-none xl:text-[36px]">
						<?php if ( $heading ) : ?>
							<span class="block"><?php echo esc_html( $heading ); ?></span>
						<?php endif; ?>
						<?php if ( $heading_emphasis ) : ?>
							<em class="block font-display italic"><?php echo esc_html( $heading_emphasis ); ?></em>
						<?php endif; ?>
					</h2>
				<?php endif; ?>

				<?php if ( $text ) : ?>
					<p class="ts-newsletter-fg m-0 font-sans text-xs leading-[1.2] xl:text-sm">
						<?php echo esc_html( $text ); ?>
					</p>
				<?php endif; ?>
			</div>

			<div class="ts-newsletter-form flex w-full flex-col gap-6 px-4 pb-10 pt-4 xl:gap-6 xl:px-0 xl:pb-0 xl:pt-0">
				<div class="flex w-full flex-col gap-3">
					<?php if ( $crm_embed ) : ?>
						<div class="ts-newsletter-embed">
							<?php echo $crm_embed; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Reach CRM embed HTML/script from ACF (editors only). ?>
						</div>
					<?php endif; ?>

					<?php if ( $privacy_html ) : ?>
						<p class="ts-newsletter-fg m-0 text-left font-sans text-xs leading-[1.2] xl:text-justify">
							<?php echo $privacy_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built with esc_html / esc_url above. ?>
						</p>
					<?php endif; ?>
				</div>

				<?php if ( $show_social ) : ?>
					<div class="ts-newsletter-social flex items-start justify-center gap-6 xl:justify-start">
						<p class="ts-newsletter-fg m-0 font-sans text-sm font-semibold uppercase leading-normal">
							<?php esc_html_e( 'Follow us', 'travelseen' ); ?>
						</p>
						<?php travelseen_the_social_icons( 'm-0 flex list-none items-center gap-6 p-0', 18 ); ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
