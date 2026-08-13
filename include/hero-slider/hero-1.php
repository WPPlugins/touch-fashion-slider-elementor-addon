<?php
/** Legacy Hero Slider 1 template. */
if ( empty( $settings['tfsel_slide'] ) || ! is_array( $settings['tfsel_slide'] ) ) {
	return;
}

$navigation = isset( $settings['navigation'] ) ? $settings['navigation'] : 'both';
$show_dots = in_array( $navigation, array( 'dots', 'both' ), true );
$show_arrows = in_array( $navigation, array( 'arrows', 'both' ), true );
$options = array(
	'effect'         => 'slide',
	'direction'      => 'horizontal',
	'speed'          => isset( $settings['speed'] ) ? absint( $settings['speed'] ) : 800,
	'loop'           => false,
	'autoplay'       => false,
	'keyboard'       => true,
	'touch'          => true,
	'grabCursor'     => true,
	'paginationType' => 'bullets',
	'isCards'        => false,
	'forceMotion'    => true,
);
if ( ! empty( $settings['_tfsel_options'] ) && is_array( $settings['_tfsel_options'] ) ) {
	$options = array_merge( $options, $settings['_tfsel_options'] );
}
$height = isset( $settings['slider_height'] ) ? $settings['slider_height'] : '100vh';
$is_pro = ! empty( $settings['_tfsel_is_pro'] );
$root_classes = 'swiper swiper-container tfsel-slider tfsel-slider-container tfsel-hero-1' . ( $is_pro ? ' tfsel-slider--pro tfsel-template-legacy-hero-1' : '' );
?>
<div class="<?php echo esc_attr( $root_classes ); ?>" data-tfsel-slider="true" data-settings="<?php echo esc_attr( wp_json_encode( $options ) ); ?>" style="height:<?php echo esc_attr( $height ); ?>;--tfsel-legacy-speed:<?php echo esc_attr( $options['speed'] ); ?>ms;">
	<div class="swiper-wrapper">
		<?php foreach ( $settings['tfsel_slide'] as $slide_index => $item ) : ?>
			<?php
			$color_mode = isset( $item['color_mod'] ) ? $item['color_mod'] : 'Default';
			$color = 'Custom' === $color_mode && ! empty( $item['slide_custom_color'] ) ? $item['slide_custom_color'] : ( ! empty( $item['slide_color'] ) ? $item['slide_color'] : '#e83e8c' );
			$color = sanitize_hex_color( $color ) ? sanitize_hex_color( $color ) : '#e83e8c';
			$image_url = ! empty( $item['slide_image']['url'] ) ? $item['slide_image']['url'] : '';
			$link = ! empty( $item['slide_url'] ) && is_array( $item['slide_url'] ) ? $item['slide_url'] : array();
			?>
			<div class="swiper-slide" style="--tfsel-legacy-color:<?php echo esc_attr( $color ); ?>;background-color:<?php echo esc_attr( $color ); ?>;">
				<div class="swiper-item"<?php if ( $image_url ) : ?> style="background-image:url('<?php echo esc_url( $image_url ); ?>');"<?php endif; ?>></div>
				<span class="number" aria-hidden="true">
					<?php if ( ! empty( $settings['_tfsel_use_numeric_marker'] ) ) : ?>
						<?php echo esc_html( str_pad( (string) ( $slide_index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?>
					<?php elseif ( ! empty( $item['slide_icon'] ) && is_array( $item['slide_icon'] ) ) : ?>
						<?php \Elementor\Icons_Manager::render_icon( $item['slide_icon'], array( 'aria-hidden' => 'true' ) ); ?>
					<?php endif; ?>
				</span>
				<div class="slide-text" style="background-color:<?php echo esc_attr( $color ); ?>;">
					<?php if ( ! empty( $item['slide_title'] ) ) : ?><h2><?php echo esc_html( $item['slide_title'] ); ?></h2><?php endif; ?>
					<?php if ( ! empty( $item['slide_subtitle'] ) ) : ?><p><?php echo esc_html( $item['slide_subtitle'] ); ?></p><?php endif; ?>
					<?php if ( ! empty( $item['slide_btn_text'] ) ) : ?>
						<a href="<?php echo esc_url( ! empty( $link['url'] ) ? $link['url'] : '#' ); ?>" class="btn"<?php echo ! empty( $link['is_external'] ) ? ' target="_blank" rel="noopener' . ( ! empty( $link['nofollow'] ) ? ' nofollow' : '' ) . '"' : ( ! empty( $link['nofollow'] ) ? ' rel="nofollow"' : '' ); ?>><?php echo esc_html( $item['slide_btn_text'] ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>

	<?php if ( $show_dots ) : ?><div class="swiper-pagination"></div><?php endif; ?>
	<?php if ( $show_arrows ) : ?>
		<div class="swiper-arrows">
			<button class="swiper-button-prev" type="button" aria-label="<?php echo esc_attr__( 'Previous slide', 'touch-fashion-slider' ); ?>"><span></span></button>
			<button class="swiper-button-next" type="button" aria-label="<?php echo esc_attr__( 'Next slide', 'touch-fashion-slider' ); ?>"><span></span></button>
		</div>
	<?php endif; ?>
</div>
