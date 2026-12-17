<?php
/**
 * Layout: Meet our contributors.
 *
 * Header (eyebrow + heading + text) above a contributor grid.
 * Mobile: stacked. Tablet: 2-up. Desktop: 3-up.
 *
 * Fields: eyebrow, heading, text, contributors (image, name, role, bio, link).
 *
 * @package TravelSeen
 */

$eyebrow     = get_sub_field( 'eyebrow' );
$heading     = get_sub_field( 'heading' );
$text        = get_sub_field( 'text' );
$contributors = get_sub_field( 'contributors' );

$eyebrow = is_string( $eyebrow ) ? trim( $eyebrow ) : '';
$heading = is_string( $heading ) ? trim( $heading ) : '';
$text    = is_string( $text ) ? trim( $text ) : '';

$people = array();
if ( is_array( $contributors ) ) {
	foreach ( $contributors as $row ) {
		$image = isset( $row['image'] ) ? $row['image'] : null;
		$name  = isset( $row['name'] ) && is_string( $row['name'] ) ? trim( $row['name'] ) : '';
		$role  = isset( $row['role'] ) && is_string( $row['role'] ) ? trim( $row['role'] ) : '';
		$bio   = isset( $row['bio'] ) && is_string( $row['bio'] ) ? trim( $row['bio'] ) : '';
		$link  = isset( $row['link'] ) && is_array( $row['link'] ) ? $row['link'] : array();

		$img_url = travelseen_image_url( $image, 'large' );
		$img_alt = travelseen_image_alt( $image );
		if ( '' === $img_alt && '' !== $name ) {
			$img_alt = $name;
		}

		$link_url    = ! empty( $link['url'] ) ? $link['url'] : '';
		$link_label  = ! empty( $link['title'] ) ? $link['title'] : '';
		$link_target = ! empty( $link['target'] ) ? $link['target'] : '';
		$link_rel    = '_blank' === $link_target ? 'noopener noreferrer' : '';

		if ( ! $img_url && '' === $name && '' === $role && '' === $bio && ! ( $link_url && '' !== $link_label ) ) {
			continue;
		}

		$people[] = array(
			'img_url'     => $img_url,
			'img_alt'     => $img_alt,
			'name'        => $name,
			'role'        => $role,
			'bio'         => $bio,
			'link_url'    => $link_url,
			'link_label'  => $link_label,
			'link_target' => $link_target,
			'link_rel'    => $link_rel,
		);
	}
}

$has_header = ( '' !== $eyebrow || '' !== $heading || '' !== $text );

if ( ! $has_header && ! $people ) {
	return;
}
?>
<section class="ts-contributors" aria-label="<?php esc_attr_e( 'Meet our contributors', 'travelseen' ); ?>">
	<div class="ts-contributors__inner">
		<?php if ( $has_header ) : ?>
			<header class="ts-contributors__header">
				<?php if ( '' !== $eyebrow ) : ?>
					<p class="ts-contributors__eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
				<?php endif; ?>
				<?php if ( '' !== $heading ) : ?>
					<h2 class="ts-contributors__heading">
						<?php echo travelseen_format_title( $heading ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
					</h2>
				<?php endif; ?>
				<?php if ( '' !== $text ) : ?>
					<p class="ts-contributors__text"><?php echo esc_html( $text ); ?></p>
				<?php endif; ?>
			</header>
		<?php endif; ?>

		<?php if ( $people ) : ?>
			<ul class="ts-contributors__grid">
				<?php foreach ( $people as $person ) : ?>
					<li class="ts-contributors__card">
						<?php if ( $person['img_url'] ) : ?>
							<div class="ts-contributors__media">
								<img
									src="<?php echo esc_url( $person['img_url'] ); ?>"
									alt="<?php echo esc_attr( $person['img_alt'] ); ?>"
									class="ts-contributors__img"
									loading="lazy"
									decoding="async"
								/>
							</div>
						<?php endif; ?>

						<div class="ts-contributors__body">
							<?php if ( '' !== $person['name'] ) : ?>
								<h3 class="ts-contributors__name">
									<?php echo travelseen_format_title( $person['name'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
								</h3>
							<?php endif; ?>
							<?php if ( '' !== $person['role'] ) : ?>
								<p class="ts-contributors__role"><?php echo esc_html( $person['role'] ); ?></p>
							<?php endif; ?>
							<?php if ( '' !== $person['bio'] ) : ?>
								<p class="ts-contributors__bio"><?php echo esc_html( $person['bio'] ); ?></p>
							<?php endif; ?>
							<?php if ( $person['link_url'] && '' !== $person['link_label'] ) : ?>
								<a
									class="ts-contributors__link"
									href="<?php echo esc_url( $person['link_url'] ); ?>"
									<?php echo $person['link_target'] ? ' target="' . esc_attr( $person['link_target'] ) . '"' : ''; ?>
									<?php echo $person['link_rel'] ? ' rel="' . esc_attr( $person['link_rel'] ) . '"' : ''; ?>
								><?php echo esc_html( $person['link_label'] ); ?></a>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
