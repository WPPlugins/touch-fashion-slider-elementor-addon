<?php
if ( empty( $settings['tfsel_hero_3'] ) ) {
	return;
}
$options = $this->tfsel_slider_options( $settings, 3, 'slide' );
$nav = $this->tfsel_nav_visibility( $settings );
$height = $this->tfsel_inline_height( $settings );
$image_side = $settings['image_side'] ?? 'right';
$show_number = isset( $settings['show_slide_number'] ) && 'yes' === $settings['show_slide_number'];
?>
<div class="swiper-container tfsel-slider-container tfsel-hero-3 tfsel-image-<?php echo esc_attr( $image_side ); ?>" data-tfsel-options="<?php echo esc_attr( wp_json_encode( $options ) ); ?>" <?php if ( $height ) : ?>style="height:<?php echo esc_attr( $height ); ?>;"<?php endif; ?>>
	<div class="swiper-wrapper">
		<?php foreach ( $settings['tfsel_hero_3'] as $index => $item ) :
			$image_url = isset( $item['slide_image']['url'] ) ? $item['slide_image']['url'] : '';
			$position = $item['image_position'] ?? 'center center';
			$accent = $item['accent_color'] ?? '#ff5c5c';
			$link = $item['slide_url'] ?? array( 'url' => '#' );
		?>
		<div class="swiper-slide">
			<div class="tfsel-hero-3-content tfsel-animated-content">
				<?php if ( ! empty( $item['slide_eyebrow'] ) ) : ?><div class="tfsel-eyebrow" style="color:<?php echo esc_attr( $accent ); ?>;"><?php echo esc_html( $item['slide_eyebrow'] ); ?></div><?php endif; ?>
				<h2><?php echo esc_html( $item['slide_title'] ?? '' ); ?></h2>
				<p class="tfsel-description"><?php echo esc_html( $item['slide_subtitle'] ?? '' ); ?></p>
				<?php if ( ! empty( $item['slide_btn_text'] ) ) : ?><a class="tfsel-hero-3-button" style="--tfsel-accent:<?php echo esc_attr( $accent ); ?>;"<?php echo $this->tfsel_link_attributes( $link ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $item['slide_btn_text'] ); ?></a><?php endif; ?>
				<?php if ( $show_number ) : ?><span class="tfsel-hero-3-number" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span><?php endif; ?>
			</div>
			<div class="tfsel-hero-3-media tfsel-animated-media" style="background-image:url('<?php echo esc_url( $image_url ); ?>');background-position:<?php echo esc_attr( $position ); ?>;"></div>
		</div>
		<?php endforeach; ?>
	</div>
	<div class="tfsel-hero-3-controls">
		<?php if ( $nav['dots'] ) : ?><div class="tfsel-pagination swiper-pagination"></div><?php endif; ?>
		<?php if ( $nav['arrows'] ) : ?>
		<div class="tfsel-hero-3-arrows">
			<button type="button" class="tfsel-nav-button tfsel-prev" aria-label="<?php echo esc_attr__( 'Previous slide', 'touch-fashion-slider' ); ?>">←</button>
			<button type="button" class="tfsel-nav-button tfsel-next" aria-label="<?php echo esc_attr__( 'Next slide', 'touch-fashion-slider' ); ?>">→</button>
		</div>
		<?php endif; ?>
	</div>
</div>
