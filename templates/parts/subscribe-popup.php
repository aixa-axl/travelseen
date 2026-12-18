<?php
/**
 * Site-wide Subscribe popup (Header & Footer → Subscribe popup).
 *
 * Opens from nav Subscribe and optionally on first visit.
 *
 * @package TravelSeen
 */

if ( ! travelseen_subscribe_popup_enabled() ) {
	return;
}

$image          = get_field( 'subscribe_popup_image', 'option' );
$eyebrow        = get_field( 'subscribe_popup_eyebrow', 'option' );
$heading_1      = get_field( 'subscribe_popup_heading_1', 'option' );
$heading_2      = get_field( 'subscribe_popup_heading_2', 'option' );
$text           = get_field( 'subscribe_popup_text', 'option' );
$crm_embed      = get_field( 'subscribe_popup_crm_embed', 'option' );
$privacy_text   = get_field( 'subscribe_popup_privacy_text', 'option' );
$privacy_link   = get_field( 'subscribe_popup_privacy_link', 'option' );
$show_social    = get_field( 'subscribe_popup_show_social', 'option' );
$first_visit    = get_field( 'subscribe_popup_first_visit', 'option' );
$delay          = get_field( 'subscribe_popup_delay', 'option' );

$image_url = travelseen_image_url( $image, 'full' );
$image_alt = travelseen_image_alt( $image );

$eyebrow   = is_string( $eyebrow ) ? trim( $eyebrow ) : '';
$heading_1 = is_string( $heading_1 ) ? trim( $heading_1 ) : '';
$heading_2 = is_string( $heading_2 ) ? trim( $heading_2 ) : '';
$text      = is_string( $text ) ? trim( $text ) : '';
$crm_embed = is_string( $crm_embed ) ? trim( $crm_embed ) : '';
if ( '' === $crm_embed ) {
	$crm_embed = travelseen_subscribe_popup_default_crm_embed();
}

if ( '' === $eyebrow ) {
	$eyebrow = __( 'Travel Seen', 'travelseen' );
}
if ( '' === $heading_1 ) {
	$heading_1 = '*Love* to travel?';
}
if ( '' === $heading_2 ) {
	$heading_2 = "You've come to the *right place*";
}
if ( '' === $text ) {
	$text = __( 'Sign up for a little escapism with our Travel Edit, sent right to your inbox every week.', 'travelseen' );
}
if ( '' === $privacy_text || ! is_string( $privacy_text ) ) {
	$privacy_text = 'Unsubscribe any time. Read our [privacy] here';
}

$delay = is_numeric( $delay ) ? max( 0, (int) $delay ) : 2000;
$show_social = null === $show_social ? true : (bool) $show_social;
$first_visit = null === $first_visit ? true : (bool) $first_visit;

$paragraphs = array();
$normalized = str_replace( array( "\r\n", "\r" ), "\n", $text );
$normalized = preg_replace( '/<br\s*\/?>\s*<br\s*\/?>/i', "\n\n", $normalized );
$normalized = wp_strip_all_tags( $normalized );
$chunks     = preg_split( '/\n\s*\n+/', $normalized ) ?: array();
foreach ( $chunks as $chunk ) {
	$chunk = trim( $chunk );
	if ( '' !== $chunk ) {
		$paragraphs[] = $chunk;
	}
}
if ( ! $paragraphs && '' !== $text ) {
	$paragraphs[] = wp_strip_all_tags( $text );
}

$privacy_html   = '';
$privacy_label  = ! empty( $privacy_link['title'] ) ? $privacy_link['title'] : __( 'Privacy Policy', 'travelseen' );
$privacy_url    = ! empty( $privacy_link['url'] ) ? $privacy_link['url'] : '';
$privacy_target = ! empty( $privacy_link['target'] ) ? $privacy_link['target'] : '';

if ( $privacy_url && false !== strpos( $privacy_text, '[privacy]' ) ) {
	$link = sprintf(
		'<a href="%s"%s>%s</a>',
		esc_url( $privacy_url ),
		$privacy_target ? ' target="' . esc_attr( $privacy_target ) . '" rel="noopener noreferrer"' : '',
		esc_html( $privacy_label )
	);
	$privacy_html = str_replace( '[privacy]', $link, esc_html( $privacy_text ) );
} elseif ( $privacy_url ) {
	$privacy_html = esc_html( $privacy_text ) . ' <a href="' . esc_url( $privacy_url ) . '"'
		. ( $privacy_target ? ' target="' . esc_attr( $privacy_target ) . '" rel="noopener noreferrer"' : '' )
		. '>' . esc_html( $privacy_label ) . '</a>';
} else {
	$privacy_html = esc_html( str_replace( '[privacy]', $privacy_label, $privacy_text ) );
}

$close_icon = TRAVELSEEN_URI . '/assets/images/icons/close.svg';
?>
<div
	id="ts-subscribe-popup"
	class="ts-subscribe-popup<?php echo $image_url ? '' : ' ts-subscribe-popup--no-bg'; ?>"
	role="dialog"
	aria-modal="true"
	aria-labelledby="ts-subscribe-popup-title"
	aria-hidden="true"
	hidden
	data-subscribe-popup
	data-first-visit="<?php echo $first_visit ? '1' : '0'; ?>"
	data-delay="<?php echo esc_attr( (string) $delay ); ?>"
>
	<div class="ts-subscribe-popup__backdrop" data-subscribe-close></div>

	<div class="ts-subscribe-popup__stage">
		<?php if ( $image_url ) : ?>
			<img
				src="<?php echo esc_url( $image_url ); ?>"
				alt="<?php echo esc_attr( $image_alt ); ?>"
				class="ts-subscribe-popup__bg"
				width="1190"
				height="747"
				decoding="async"
			/>
		<?php endif; ?>

		<div class="ts-subscribe-popup__dialog" role="document">
			<button type="button" class="ts-subscribe-popup__close" data-subscribe-close>
				<span class="sr-only"><?php esc_html_e( 'Close subscribe form', 'travelseen' ); ?></span>
				<img src="<?php echo esc_url( $close_icon ); ?>" alt="" width="24" height="24" class="block size-6" />
			</button>

			<div class="ts-subscribe-popup__card">
				<div class="ts-subscribe-popup__copy">
					<?php if ( $eyebrow ) : ?>
						<p class="ts-subscribe-popup__eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
					<?php endif; ?>

					<h2 id="ts-subscribe-popup-title" class="ts-subscribe-popup__heading">
						<span class="ts-subscribe-popup__heading-line ts-subscribe-popup__heading-line--lg">
							<?php echo travelseen_format_inline( $heading_1 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
						<?php if ( $heading_2 ) : ?>
							<span class="ts-subscribe-popup__heading-line ts-subscribe-popup__heading-line--md">
								<?php echo travelseen_format_inline( $heading_2 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</span>
						<?php endif; ?>
					</h2>

					<?php if ( $paragraphs ) : ?>
						<div class="ts-subscribe-popup__text">
							<?php foreach ( $paragraphs as $paragraph ) : ?>
								<p><?php echo nl2br( esc_html( $paragraph ) ); ?></p>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>

				<div class="ts-subscribe-popup__form">
					<?php if ( $crm_embed ) : ?>
						<div class="ts-newsletter-embed ts-subscribe-popup__embed">
							<?php echo $crm_embed; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Reach CRM embed from ACF (editors only). ?>
						</div>
					<?php endif; ?>

					<?php if ( $privacy_html ) : ?>
						<p class="ts-subscribe-popup__privacy">
							<?php echo $privacy_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built with esc_html / esc_url above. ?>
						</p>
					<?php endif; ?>

					<?php if ( $show_social ) : ?>
						<div class="ts-subscribe-popup__social">
							<p class="ts-subscribe-popup__social-label"><?php esc_html_e( 'Follow us', 'travelseen' ); ?></p>
							<?php travelseen_the_social_icons( 'm-0 flex list-none items-center gap-6 p-0', 18 ); ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</div>
