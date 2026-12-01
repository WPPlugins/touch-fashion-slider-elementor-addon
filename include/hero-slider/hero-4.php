<?php
if ( empty( $settings['tfsel_hero_4'] ) ) {
	return;
}
$options = $this->tfsel_slider_options( $settings, 4, 'fade' );
$nav = $this->tfsel_nav_visibility( $settings );
$height = $this->tfsel_inline_height( $settings );
$position = $settings['card_position'] ?? 'left';
?>
<div class="swiper-container tfsel-slider-container tfsel-hero-4 tfsel-card-<?php echo esc_attr( $position ); ?>" data-tfsel-options="<?php echo esc_attr( wp_json_encode( $options ) ); ?>" <?php if ( $height ) : ?>style="height:<?php echo esc_attr( $height ); ?>;"<?php endif; ?>>
	<div class="swiper-wrapper">
		<?php foreach ( $settings['tfsel_hero_4'] as $item ) :
			$image_url = isset( $item['slide_image']['url'] ) ? $item['slide_image']['url'] : '';
			$image_position = $item['image_position'] ?? 'center center';
			$accent = $item['accent_color'] ?? '#ffffff';
			$link = $item['slide_url'] ?? array( 'url' => '#' );
		?>
		<div class="swiper-slide">
			<div class="tfsel-hero-4-media tfsel-animated-media" style="background-image:url('<?php echo esc_url( $image_url ); ?>');background-position:<?php echo esc_attr( $image_position ); ?>;"></div>
			<div class="tfsel-overlay"></div>
			<div class="tfsel-hero-4-stage">
				<div class="tfsel-hero-4-card tfsel-animated-content">
					<?php if ( ! empty( $item['slide_badge'] ) ) : ?><div class="tfsel-hero-4-badge" style="color:<?php echo esc_attr( $accent ); ?>;"><?php echo esc_html( $item['slide_badge'] ); ?></div><?php endif; ?>
					<h2><?php echo esc_html( $item['slide_title'] ?? '' ); ?></h2>
					<p class="tfsel-hero-4-description"><?php echo esc_html( $item['slide_subtitle'] ?? '' ); ?></p>
					<?php if ( ! empty( $item['slide_btn_text'] ) ) : ?><a class="tfsel-hero-4-button" style="--tfsel-accent:<?php echo esc_attr( $accent ); ?>;"<?php echo $this->tfsel_link_attributes( $link ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $item['slide_btn_text'] ); ?><span aria-hidden="true">↗</span></a><?php endif; ?>
				</div>
			</div>
		</div>
		<?php endforeach; ?>
	</div>
	<div class="tfsel-hero-4-controls">
		<?php if ( $nav['dots'] ) : ?><div class="tfsel-pagination swiper-pagination"></div><?php endif; ?>
		<?php if ( $nav['arrows'] ) : ?>
		<div class="tfsel-hero-4-arrows">
			<button type="button" class="tfsel-nav-button tfsel-prev" aria-label="<?php echo esc_attr__( 'Previous slide', 'touch-fashion-slider' ); ?>">‹</button>
			<button type="button" class="tfsel-nav-button tfsel-next" aria-label="<?php echo esc_attr__( 'Next slide', 'touch-fashion-slider' ); ?>">›</button>
		</div>
		<?php endif; ?>
	</div>
</div>
