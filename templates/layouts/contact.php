<?php
/**
 * Layout: Contact.
 *
 * Mobile: intro → conversation → form → specialists → CTAs.
 * Desktop: intro above; left copy + CTAs, right Fluent Forms embed.
 *
 * Fields: intro, conversation_heading, conversation_text,
 * specialists_heading, specialists_text, specialists_hours,
 * whatsapp_link, call_link, form_shortcode.
 *
 * @package TravelSeen
 */

$intro                = get_sub_field( 'intro' );
$conversation_heading = get_sub_field( 'conversation_heading' );
$conversation_text    = get_sub_field( 'conversation_text' );
$specialists_heading  = get_sub_field( 'specialists_heading' );
$specialists_text     = get_sub_field( 'specialists_text' );
$specialists_hours    = get_sub_field( 'specialists_hours' );
$whatsapp_link        = get_sub_field( 'whatsapp_link' );
$call_link            = get_sub_field( 'call_link' );
$form_shortcode       = get_sub_field( 'form_shortcode' );

$intro                = is_string( $intro ) ? trim( $intro ) : '';
$conversation_heading = is_string( $conversation_heading ) ? trim( $conversation_heading ) : '';
$conversation_text    = is_string( $conversation_text ) ? trim( $conversation_text ) : '';
$specialists_heading  = is_string( $specialists_heading ) ? trim( $specialists_heading ) : '';
$specialists_text     = is_string( $specialists_text ) ? trim( $specialists_text ) : '';
$specialists_hours    = is_string( $specialists_hours ) ? trim( $specialists_hours ) : '';
$form_shortcode       = is_string( $form_shortcode ) ? trim( $form_shortcode ) : '';

$wa_url    = ! empty( $whatsapp_link['url'] ) ? $whatsapp_link['url'] : '';
$wa_label  = ! empty( $whatsapp_link['title'] ) ? $whatsapp_link['title'] : __( 'Open WhatsApp', 'travelseen' );
$wa_target = ! empty( $whatsapp_link['target'] ) ? $whatsapp_link['target'] : '';
$wa_rel    = '_blank' === $wa_target ? 'noopener noreferrer' : '';

$call_url    = ! empty( $call_link['url'] ) ? $call_link['url'] : '';
$call_label  = ! empty( $call_link['title'] ) ? $call_link['title'] : __( 'Call now', 'travelseen' );
$call_target = ! empty( $call_link['target'] ) ? $call_link['target'] : '';
$call_rel    = '_blank' === $call_target ? 'noopener noreferrer' : '';

$has_conversation = ( '' !== $conversation_heading || '' !== $conversation_text );
$has_actions      = ( ( $wa_url && '' !== $wa_label ) || ( $call_url && '' !== $call_label ) );
$has_specialists  = ( '' !== $specialists_heading || '' !== $specialists_text || '' !== $specialists_hours || $has_actions );
$has_form         = ( '' !== $form_shortcode );

if ( '' === $intro && ! $has_conversation && ! $has_specialists && ! $has_form ) {
	return;
}
?>
<section class="ts-contact" aria-label="<?php esc_attr_e( 'Contact', 'travelseen' ); ?>">
	<div class="ts-contact__grid">
		<?php if ( '' !== $intro ) : ?>
			<p class="ts-contact__intro">
				<?php echo travelseen_format_title( $intro ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
			</p>
		<?php endif; ?>

		<?php if ( $has_conversation ) : ?>
			<div class="ts-contact__conversation">
				<?php if ( '' !== $conversation_heading ) : ?>
					<h2 class="ts-contact__heading">
						<?php echo travelseen_format_title( $conversation_heading ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
					</h2>
				<?php endif; ?>
				<?php if ( '' !== $conversation_text ) : ?>
					<p class="ts-contact__text"><?php echo esc_html( $conversation_text ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $has_form ) : ?>
			<div class="ts-contact__form">
				<div class="ts-contact__embed">
					<?php echo do_shortcode( $form_shortcode ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fluent Forms shortcode. ?>
				</div>
			</div>
		<?php endif; ?>

		<?php if ( $has_specialists ) : ?>
			<div class="ts-contact__specialists">
				<?php if ( '' !== $specialists_heading ) : ?>
					<h2 class="ts-contact__heading">
						<?php echo travelseen_format_title( $specialists_heading ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
					</h2>
				<?php endif; ?>
				<?php if ( '' !== $specialists_text ) : ?>
					<p class="ts-contact__text"><?php echo esc_html( $specialists_text ); ?></p>
				<?php endif; ?>
				<?php if ( '' !== $specialists_hours ) : ?>
					<p class="ts-contact__hours"><?php echo esc_html( $specialists_hours ); ?></p>
				<?php endif; ?>

				<?php if ( $has_actions ) : ?>
					<div class="ts-contact__actions">
						<?php if ( $wa_url && '' !== $wa_label ) : ?>
							<a
								class="ts-contact__btn ts-contact__btn--whatsapp"
								href="<?php echo esc_url( $wa_url ); ?>"
								<?php echo $wa_target ? ' target="' . esc_attr( $wa_target ) . '"' : ''; ?>
								<?php echo $wa_rel ? ' rel="' . esc_attr( $wa_rel ) . '"' : ''; ?>
							>
								<svg class="ts-contact__wa-icon" width="21" height="21" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
									<path fill="currentColor" d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.435 9.884-9.85 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
								</svg>
								<span><?php echo esc_html( $wa_label ); ?></span>
							</a>
						<?php endif; ?>

						<?php if ( $call_url && '' !== $call_label ) : ?>
							<a
								class="ts-contact__btn ts-contact__btn--call"
								href="<?php echo esc_url( $call_url ); ?>"
								<?php echo $call_target ? ' target="' . esc_attr( $call_target ) . '"' : ''; ?>
								<?php echo $call_rel ? ' rel="' . esc_attr( $call_rel ) . '"' : ''; ?>
							><?php echo esc_html( $call_label ); ?></a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
