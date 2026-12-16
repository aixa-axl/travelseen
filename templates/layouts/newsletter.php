<?php
/**
 * Layout: Newsletter signup (Weekly Travel Edit).
 *
 * Desktop: full-bleed image with teal card overlay (email + subscribe).
 * Mobile/tablet: stacked image + teal panel (name fields + ghost subscribe + social).
 *
 * Fields: image, eyebrow, heading, heading_emphasis, text, form_action,
 * button_label, privacy_text, privacy_link, show_social.
 *
 * @package TravelSeen
 */

$image            = get_sub_field( 'image' );
$eyebrow          = get_sub_field( 'eyebrow' );
$heading          = get_sub_field( 'heading' );
$heading_emphasis = get_sub_field( 'heading_emphasis' );
$text             = get_sub_field( 'text' );
$form_action      = get_sub_field( 'form_action' );
$button_label     = get_sub_field( 'button_label' );
$privacy_text     = get_sub_field( 'privacy_text' );
$privacy_link     = get_sub_field( 'privacy_link' );
$show_social      = get_sub_field( 'show_social' );

$image_url = travelseen_image_url( $image, 'full' );
if ( ! $image_url ) {
	return;
}

$image_alt = travelseen_image_alt( $image );

if ( ! is_string( $button_label ) || '' === $button_label ) {
	$button_label = __( 'Subscribe', 'travelseen' );
}

$form_action = is_string( $form_action ) ? trim( $form_action ) : '';
$mail_icon   = TRAVELSEEN_URI . '/assets/images/icons/mail.svg';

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

$form_id = 'ts-newsletter-' . uniqid();
?>
<section class="ts-newsletter bg-secondary text-white">
	<div class="ts-newsletter-shell relative w-full overflow-hidden">
		<div class="ts-newsletter-media relative w-full overflow-hidden">
			<img
				src="<?php echo esc_url( $image_url ); ?>"
				alt="<?php echo esc_attr( $image_alt ); ?>"
				class="absolute inset-0 size-full object-cover"
				width="1280"
				height="632"
				loading="lazy"
				decoding="async"
			/>
		</div>

		<div class="ts-newsletter-card relative z-10 flex w-full flex-col bg-[#3a6878] text-white xl:absolute xl:right-[30px] xl:top-[27px] xl:w-[338px] xl:justify-between xl:px-6 xl:py-3">
			<div class="flex w-full flex-col gap-1 px-4 pt-10 text-center xl:gap-4 xl:px-0 xl:pt-0">
				<?php if ( $eyebrow ) : ?>
					<p class="m-0 font-sans text-xs font-semibold uppercase leading-normal text-white xl:text-sm">
						<?php echo esc_html( $eyebrow ); ?>
					</p>
				<?php endif; ?>

				<?php if ( $heading || $heading_emphasis ) : ?>
					<h2 class="m-0 font-display text-[23px] leading-none text-white xl:text-[36px]">
						<?php if ( $heading ) : ?>
							<span class="block"><?php echo esc_html( $heading ); ?></span>
						<?php endif; ?>
						<?php if ( $heading_emphasis ) : ?>
							<em class="block font-display italic"><?php echo esc_html( $heading_emphasis ); ?></em>
						<?php endif; ?>
					</h2>
				<?php endif; ?>

				<?php if ( $text ) : ?>
					<p class="m-0 font-sans text-xs leading-[1.2] text-white xl:text-sm">
						<?php echo esc_html( $text ); ?>
					</p>
				<?php endif; ?>
			</div>

			<form
				id="<?php echo esc_attr( $form_id ); ?>"
				class="ts-newsletter-form flex w-full flex-col gap-4 px-4 pb-10 pt-4 xl:gap-4 xl:px-0 xl:pb-0 xl:pt-0"
				method="post"
				<?php echo $form_action ? ' action="' . esc_url( $form_action ) . '" target="_blank" rel="noopener noreferrer"' : ''; ?>
			>
				<label class="flex flex-col gap-1 font-sans text-xs leading-normal text-white xl:hidden">
					<span><?php esc_html_e( 'First name', 'travelseen' ); ?></span>
					<input
						type="text"
						name="FNAME"
						autocomplete="given-name"
						placeholder="<?php esc_attr_e( 'Your first name', 'travelseen' ); ?>"
						class="ts-newsletter-input"
					/>
				</label>

				<label class="flex flex-col gap-1 font-sans text-xs leading-normal text-white xl:hidden">
					<span><?php esc_html_e( 'Last name', 'travelseen' ); ?></span>
					<input
						type="text"
						name="LNAME"
						autocomplete="family-name"
						placeholder="<?php esc_attr_e( 'Your last name', 'travelseen' ); ?>"
						class="ts-newsletter-input"
					/>
				</label>

				<div class="flex flex-col gap-2 xl:gap-0.5">
					<label class="font-sans text-xs leading-normal text-white xl:text-sm" for="<?php echo esc_attr( $form_id ); ?>-email">
						<?php esc_html_e( 'Email address', 'travelseen' ); ?>
					</label>

					<div class="flex w-full flex-col gap-2 xl:flex-row xl:items-stretch xl:gap-0 xl:bg-white">
						<input
							id="<?php echo esc_attr( $form_id ); ?>-email"
							type="email"
							name="EMAIL"
							autocomplete="email"
							required
							placeholder="<?php esc_attr_e( 'Your email address', 'travelseen' ); ?>"
							class="ts-newsletter-input xl:min-h-0 xl:flex-1 xl:border-0 xl:bg-transparent xl:px-2 xl:py-2 xl:text-sm xl:placeholder:text-primary/60"
						/>

						<button type="submit" class="ts-newsletter-submit-ghost xl:hidden">
							<img src="<?php echo esc_url( $mail_icon ); ?>" alt="" width="20" height="20" class="block size-5" />
							<span><?php echo esc_html( $button_label ); ?></span>
						</button>

						<button type="submit" class="ts-newsletter-submit hidden xl:inline-flex">
							<img src="<?php echo esc_url( $mail_icon ); ?>" alt="" width="20" height="20" class="block size-5" />
							<span><?php echo esc_html( $button_label ); ?></span>
						</button>
					</div>
				</div>

				<?php if ( $privacy_html ) : ?>
					<p class="m-0 text-center font-sans text-xs leading-[1.2] text-white xl:text-justify">
						<?php echo $privacy_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built with esc_html / esc_url above. ?>
					</p>
				<?php endif; ?>

				<?php if ( $show_social ) : ?>
					<div class="flex items-start justify-center gap-2 pt-4 xl:hidden">
						<p class="m-0 font-sans text-xs font-semibold uppercase leading-normal text-white">
							<?php esc_html_e( 'Follow us', 'travelseen' ); ?>
						</p>
						<?php travelseen_the_social_icons( 'm-0 flex list-none items-center gap-2 p-0', 18 ); ?>
					</div>
				<?php endif; ?>
			</form>
		</div>
	</div>
</section>
