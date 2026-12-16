<?php
/**
 * Layout: Seasonal perspectives (zigzag edit features).
 *
 * Desktop/xl: alternating text/image rows.
 * Mobile/tablet: stacked image above copy.
 *
 * Fields: heading, subtitle, edits (image, eyebrow, title, text, items, link, overlay).
 *
 * @package TravelSeen
 */

$heading  = get_sub_field( 'heading' );
$subtitle = get_sub_field( 'subtitle' );
$edits    = get_sub_field( 'edits' );

$heading  = is_string( $heading ) ? trim( $heading ) : '';
$subtitle = is_string( $subtitle ) ? trim( $subtitle ) : '';
$edits    = is_array( $edits ) ? $edits : array();

if ( '' === $heading && '' === $subtitle && ! $edits ) {
	return;
}
?>
<section class="bg-white text-primary">
	<div class="ts-section !items-stretch gap-10 xl:gap-20">
		<?php if ( '' !== $heading || '' !== $subtitle ) : ?>
			<header class="flex w-full flex-col items-center gap-2 text-center text-primary">
				<?php if ( '' !== $heading ) : ?>
					<h2 class="m-0 max-w-[20ch] font-display text-[23px] font-normal leading-none text-primary md:max-w-none md:text-[28px] xl:text-[32px]">
						<?php echo esc_html( $heading ); ?>
					</h2>
				<?php endif; ?>
				<?php if ( '' !== $subtitle ) : ?>
					<p class="m-0 font-sans text-sm leading-normal text-primary xl:text-base">
						<?php echo esc_html( $subtitle ); ?>
					</p>
				<?php endif; ?>
			</header>
		<?php endif; ?>

		<?php if ( $edits ) : ?>
			<div class="flex w-full flex-col gap-10 xl:gap-20">
				<?php
				foreach ( $edits as $index => $edit ) :
					$image   = isset( $edit['image'] ) ? $edit['image'] : null;
					$eyebrow = isset( $edit['eyebrow'] ) ? trim( (string) $edit['eyebrow'] ) : '';
					$title   = isset( $edit['title'] ) ? trim( (string) $edit['title'] ) : '';
					$text    = isset( $edit['text'] ) ? trim( (string) $edit['text'] ) : '';
					$items   = isset( $edit['items'] ) && is_array( $edit['items'] ) ? $edit['items'] : array();
					$link    = isset( $edit['link'] ) && is_array( $edit['link'] ) ? $edit['link'] : array();
					$overlay = isset( $edit['overlay'] ) ? trim( (string) $edit['overlay'] ) : '';

					$image_url = travelseen_image_url( $image, 'full' );
					$image_alt = travelseen_image_alt( $image );
					if ( '' === $image_alt && '' !== $title ) {
						$image_alt = wp_strip_all_tags( str_replace( '*', '', $title ) );
					}

					$cta_url    = ! empty( $link['url'] ) ? $link['url'] : '';
					$cta_label  = ! empty( $link['title'] ) ? $link['title'] : '';
					$cta_target = ! empty( $link['target'] ) ? $link['target'] : '';
					$cta_rel    = '_blank' === $cta_target ? 'noopener noreferrer' : '';

					$has_copy  = ( '' !== $eyebrow || '' !== $title || '' !== $text || $items || ( $cta_url && '' !== $cta_label ) );
					$image_first = ( 1 === ( (int) $index % 2 ) );

					if ( ! $image_url && ! $has_copy ) {
						continue;
					}

					$row_class = 'ts-season-edit flex w-full flex-col xl:flex-row xl:items-center';
					if ( $image_first ) {
						$row_class .= ' xl:flex-row-reverse';
					}
					?>
					<article class="<?php echo esc_attr( $row_class ); ?>">
						<?php if ( $has_copy ) : ?>
							<div class="ts-season-edit__copy order-2 flex w-full flex-col gap-6 p-2 xl:order-none xl:w-1/2 xl:gap-10 xl:p-6">
								<div class="flex flex-col gap-2 xl:gap-2">
									<?php if ( '' !== $eyebrow ) : ?>
										<p class="m-0 hidden font-sans text-sm font-semibold uppercase leading-normal text-muted xl:block">
											<?php echo esc_html( $eyebrow ); ?>
										</p>
									<?php endif; ?>

									<?php if ( '' !== $title ) : ?>
										<h3 class="m-0 font-display text-[23px] font-normal leading-[1.2] text-primary xl:text-[42px]">
											<?php echo travelseen_format_title( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
										</h3>
									<?php endif; ?>

									<?php if ( '' !== $text ) : ?>
										<div class="ts-season-edit__text font-sans text-xs leading-normal text-primary xl:text-sm">
											<?php echo wp_kses_post( wpautop( $text ) ); ?>
										</div>
									<?php endif; ?>
								</div>

								<?php if ( $items ) : ?>
									<ol class="ts-season-edit__list m-0 flex list-none flex-col p-0">
										<?php
										$n = 0;
										foreach ( $items as $item ) :
											$label = isset( $item['label'] ) ? trim( (string) $item['label'] ) : '';
											if ( '' === $label ) {
												continue;
											}
											++$n;
											?>
											<li class="ts-season-edit__item flex items-center gap-2 py-3">
												<span class="shrink-0 font-sans text-xs font-semibold uppercase leading-normal text-muted xl:text-sm">
													<?php echo esc_html( (string) $n ); ?>
												</span>
												<span class="min-w-0 flex-1 font-display text-lg leading-normal text-primary xl:text-xl">
													<?php echo esc_html( $label ); ?>
												</span>
											</li>
										<?php endforeach; ?>
									</ol>
								<?php endif; ?>

								<?php if ( $cta_url && '' !== $cta_label ) : ?>
									<a
										class="inline-block font-sans text-xs leading-normal text-primary underline transition hover:opacity-80 xl:text-sm"
										href="<?php echo esc_url( $cta_url ); ?>"
										<?php echo $cta_target ? ' target="' . esc_attr( $cta_target ) . '"' : ''; ?>
										<?php echo $cta_rel ? ' rel="' . esc_attr( $cta_rel ) . '"' : ''; ?>
									>
										<?php echo esc_html( $cta_label ); ?>
									</a>
								<?php endif; ?>
							</div>
						<?php endif; ?>

						<?php if ( $image_url ) : ?>
							<div class="ts-season-edit__media order-1 relative w-full overflow-hidden bg-primary/10 xl:order-none xl:h-[516px] xl:w-1/2">
								<img
									src="<?php echo esc_url( $image_url ); ?>"
									alt="<?php echo esc_attr( $image_alt ); ?>"
									class="aspect-[342/466] w-full object-cover xl:absolute xl:inset-0 xl:aspect-auto xl:size-full"
									loading="lazy"
									decoding="async"
								/>

								<?php if ( '' !== $overlay ) : ?>
									<?php
									$overlay_line_1 = $overlay;
									$overlay_line_2 = '';
									if ( preg_match( '/^(.*)\s+(\S+)$/u', $overlay, $overlay_parts ) ) {
										$overlay_line_1 = trim( $overlay_parts[1] );
										$overlay_line_2 = $overlay_parts[2];
									}
									$overlay_pos = $image_first
										? 'bottom-4 left-4 text-left xl:bottom-8 xl:left-10'
										: 'left-4 top-4 text-left xl:bottom-8 xl:left-auto xl:right-10 xl:top-auto xl:text-right';
									?>
									<p class="ts-season-edit__overlay pointer-events-none absolute z-10 m-0 font-display text-white <?php echo esc_attr( $overlay_pos ); ?>">
										<span class="block">
											<?php echo travelseen_format_title( $overlay_line_1 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
										</span>
										<?php if ( '' !== $overlay_line_2 ) : ?>
											<span class="block"><?php echo esc_html( $overlay_line_2 ); ?></span>
										<?php endif; ?>
									</p>
								<?php endif; ?>

								<?php if ( '' !== $eyebrow ) : ?>
									<p class="pointer-events-none absolute bottom-4 right-4 z-10 m-0 font-sans text-xs font-semibold uppercase leading-normal text-white xl:hidden">
										<?php echo esc_html( $eyebrow ); ?>
									</p>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
