<?php
/** Legacy Hero Slider 2 template. */
if ( empty( $settings['tfsel_hero_2'] ) || ! is_array( $settings['tfsel_hero_2'] ) ) {
	return;
}

$navigation = isset( $settings['navigation'] ) ? $settings['navigation'] : 'arrows';
$show_arrows = in_array( $navigation, array( 'arrows', 'both' ), true );
$options = array(
	'effect'          => 'slide',
	'direction'       => 'horizontal',
	'speed'           => isset( $settings['speed'] ) ? absint( $settings['speed'] ) : 800,
	'loop'            => false,
	'autoplay'        => false,
	'keyboard'        => true,
	'touch'           => true,
	'grabCursor'      => true,
	'isCards'         => false,
	'legacyParallax'  => true,
	'forceMotion'     => true,
);
if ( ! empty( $settings['_tfsel_options'] ) && is_array( $settings['_tfsel_options'] ) ) {
	$options = array_merge( $options, $settings['_tfsel_options'] );
}
$height = isset( $settings['slider_height'] ) ? $settings['slider_height'] : '100vh';
$is_pro = ! empty( $settings['_tfsel_is_pro'] );
$root_classes = 'swiper swiper-container tfsel-slider tfsel-hero-2' . ( $is_pro ? ' tfsel-slider--pro tfsel-template-legacy-hero-2' : '' );
?>
<div class="<?php echo esc_attr( $root_classes ); ?>" data-tfsel-slider="true" data-settings="<?php echo esc_attr( wp_json_encode( $options ) ); ?>" style="height:<?php echo esc_attr( $height ); ?>;--tfsel-legacy-speed:<?php echo esc_attr( $options['speed'] ); ?>ms;">
	<div class="swiper-wrapper">
		<?php foreach ( $settings['tfsel_hero_2'] as $item ) : ?>
			<?php
			$color_mode = isset( $item['color_mod'] ) ? $item['color_mod'] : 'Default';
			$button_color = 'Custom' === $color_mode && ! empty( $item['button_custom_color'] ) ? $item['button_custom_color'] : ( ! empty( $item['button_color'] ) ? $item['button_color'] : '#dc3545' );
			$button_color = sanitize_hex_color( $button_color ) ? sanitize_hex_color( $button_color ) : '#dc3545';
			$image_url = ! empty( $item['hero_2_image']['url'] ) ? $item['hero_2_image']['url'] : '';
			$link = ! empty( $item['slide_url'] ) && is_array( $item['slide_url'] ) ? $item['slide_url'] : array();
			?>
			<div class="swiper-slide">
				<div class="slide-inner"<?php if ( $image_url ) : ?> style="background-image:url('<?php echo esc_url( $image_url ); ?>');"<?php endif; ?>></div>
				<div class="hero-2-slide-text">
					<?php if ( ! empty( $item['slide_title'] ) ) : ?><h2><?php echo esc_html( $item['slide_title'] ); ?></h2><?php endif; ?>
					<?php if ( ! empty( $item['slide_subtitle'] ) ) : ?><p><?php echo esc_html( $item['slide_subtitle'] ); ?></p><?php endif; ?>
					<?php if ( ! empty( $item['slide_btn_text'] ) ) : ?>
						<a href="<?php echo esc_url( ! empty( $link['url'] ) ? $link['url'] : '#' ); ?>" style="background-color:<?php echo esc_attr( $button_color ); ?>;" class="btn"<?php echo ! empty( $link['is_external'] ) ? ' target="_blank" rel="noopener' . ( ! empty( $link['nofollow'] ) ? ' nofollow' : '' ) . '"' : ( ! empty( $link['nofollow'] ) ? ' rel="nofollow"' : '' ); ?>><?php echo esc_html( $item['slide_btn_text'] ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>

	<?php if ( $show_arrows ) : ?>
		<button class="tfsel-swiper-button-next" type="button" aria-label="<?php echo esc_attr__( 'Next slide', 'touch-fashion-slider' ); ?>"><span></span></button>
		<button class="tfsel-swiper-button-prev" type="button" aria-label="<?php echo esc_attr__( 'Previous slide', 'touch-fashion-slider' ); ?>"><span></span></button>
	<?php endif; ?>
</div>
