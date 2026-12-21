<?php
/**
 * Layout: Meet the Author / Author Profile.
 *
 * Full-bleed background with a centered white author panel.
 * Mobile: stacked portrait above copy.
 * Tablet/desktop: side-by-side; bio (or link) aligns to the portrait bottom.
 *
 * Without a link: eyebrow + name + role at top, bio at bottom (author profile).
 * With a link: eyebrow + name + role + bio at top, “More from…” at bottom right.
 *
 * Fields: background, portrait, eyebrow, name, role, bio, link_label, link_url.
 *
 * @package TravelSeen
 */

$background = get_sub_field( 'background' );
$portrait   = get_sub_field( 'portrait' );
$eyebrow    = get_sub_field( 'eyebrow' );
$name       = get_sub_field( 'name' );
$role       = get_sub_field( 'role' );
$bio        = get_sub_field( 'bio' );
$link_label = get_sub_field( 'link_label' );
$link_url   = get_sub_field( 'link_url' );

$bg_url       = travelseen_image_url( $background, 'full' );
$bg_alt       = travelseen_image_alt( $background );
$portrait_url = travelseen_image_url( $portrait, 'large' );
$portrait_alt = travelseen_image_alt( $portrait );

$eyebrow    = is_string( $eyebrow ) ? trim( $eyebrow ) : '';
$name       = is_string( $name ) ? trim( $name ) : '';
$role       = is_string( $role ) ? trim( $role ) : '';
$bio        = is_string( $bio ) ? trim( $bio ) : '';
$link_label = is_string( $link_label ) ? trim( $link_label ) : '';
$link_url   = is_string( $link_url ) ? trim( $link_url ) : '';

$show_link = ( '' !== $link_label && '' !== $link_url );
$has_bio   = ( '' !== $bio );

if ( ! $bg_url ) {
	return;
}

if ( '' === $portrait_alt && '' !== $name ) {
	$portrait_alt = $name;
}

$has_copy = ( '' !== $eyebrow || '' !== $name || '' !== $role || $has_bio || $show_link );
$is_hero  = is_page() && function_exists( 'get_row_index' ) && 1 === (int) get_row_index();
?>
<section
	class="ts-meet-author relative w-full overflow-hidden bg-primary text-primary<?php echo $is_hero ? ' ts-meet-author--hero' : ''; ?>"
	aria-label="<?php esc_attr_e( 'Meet the author', 'travelseen' ); ?>"
>
	<img
		src="<?php echo esc_url( $bg_url ); ?>"
		alt="<?php echo esc_attr( $bg_alt ); ?>"
		class="absolute inset-0 size-full object-cover"
	/>

	<div class="relative z-10 flex items-center justify-center px-6 py-20 md:px-10 md:py-24 xl:px-[120px] xl:py-[120px]<?php echo $is_hero ? ' min-h-[100vh]' : ''; ?>">
		<div class="ts-meet-author__card flex w-[260px] flex-col gap-4 bg-white p-4 md:w-auto md:max-w-[640px] md:flex-row md:items-stretch md:gap-5 md:p-5 xl:max-w-none xl:gap-6 xl:p-6">
			<?php if ( $portrait_url ) : ?>
				<div class="ts-meet-author__portrait relative aspect-square w-full shrink-0 overflow-hidden md:aspect-[228/269] md:w-[200px] xl:w-[238px]">
					<img
						src="<?php echo esc_url( $portrait_url ); ?>"
						alt="<?php echo esc_attr( $portrait_alt ); ?>"
						class="absolute inset-0 size-full object-cover"
						loading="lazy"
						decoding="async"
					/>
				</div>
			<?php endif; ?>

			<?php if ( $has_copy ) : ?>
				<div class="ts-meet-author__copy flex w-full flex-col gap-4 text-primary md:min-w-0 md:flex-1 md:justify-between md:gap-6 xl:w-[356px] xl:flex-none">
					<div class="ts-meet-author__top flex flex-col gap-4">
						<div class="flex flex-col gap-1 md:gap-2">
							<?php if ( '' !== $eyebrow ) : ?>
								<p class="m-0 font-sans text-xs font-semibold uppercase leading-normal text-primary xl:text-sm">
									<?php echo esc_html( $eyebrow ); ?>
								</p>
							<?php endif; ?>

							<?php if ( '' !== $name || '' !== $role ) : ?>
								<div class="flex flex-col gap-1 md:gap-2">
									<?php if ( '' !== $name ) : ?>
										<p class="m-0 font-display text-[22px] font-normal leading-none text-primary md:text-[28px] xl:text-[32px]">
											<?php echo esc_html( $name ); ?>
										</p>
									<?php endif; ?>
									<?php if ( '' !== $role ) : ?>
										<p class="m-0 font-sans text-xs leading-normal text-primary xl:text-sm">
											<?php echo esc_html( $role ); ?>
										</p>
									<?php endif; ?>
								</div>
							<?php endif; ?>
						</div>

						<?php if ( $has_bio && $show_link ) : ?>
							<div class="ts-meet-author__bio font-sans text-xs leading-normal text-primary xl:text-sm">
								<?php echo wp_kses_post( wpautop( $bio ) ); ?>
							</div>
						<?php endif; ?>
					</div>

					<?php if ( $has_bio && ! $show_link ) : ?>
						<div class="ts-meet-author__bio font-sans text-xs leading-normal text-primary xl:text-sm">
							<?php echo wp_kses_post( wpautop( $bio ) ); ?>
						</div>
					<?php endif; ?>

					<?php if ( $show_link ) : ?>
						<p class="ts-meet-author__link m-0 self-end">
							<a
								href="<?php echo esc_url( $link_url ); ?>"
								class="inline-flex items-center gap-1 font-sans text-xs leading-normal text-primary no-underline transition hover:opacity-80 xl:text-sm"
							>
								<span><?php echo esc_html( $link_label ); ?></span>
								<span aria-hidden="true">→</span>
							</a>
						</p>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
