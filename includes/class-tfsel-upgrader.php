<?php
/**
 * Legacy data migration for Touch Slider for Elementor.
 *
 * @package TouchSliderForElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Migrates v1 widget instances to the new single widget format.
 */
final class TFS_EL_Upgrader {

	/**
	 * Migrate Elementor data only on posts that actually reference a v1 widget.
	 *
	 * Invalid or undecodable Elementor data is never overwritten.
	 */
	public static function migrate_legacy_elementor_data() {
		global $wpdb;

		$hero_one = '%' . $wpdb->esc_like( 'touch-fashion-slider-hero-slider-1' ) . '%';
		$hero_two = '%' . $wpdb->esc_like( 'touch-fashion-slider-hero-slider-2' ) . '%';

		// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$post_ids = $wpdb->get_col(
			$wpdb->prepare(
				"SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = %s AND (meta_value LIKE %s OR meta_value LIKE %s)",
				'_elementor_data',
				$hero_one,
				$hero_two
			)
		);
		// phpcs:enable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching

		if ( empty( $post_ids ) ) {
			return;
		}

		foreach ( array_unique( array_map( 'absint', $post_ids ) ) as $post_id ) {
			$raw = get_post_meta( $post_id, '_elementor_data', true );

			if ( ! is_string( $raw ) || '' === $raw ) {
				continue;
			}

			$data = json_decode( $raw, true );
			if ( ! is_array( $data ) ) {
				continue;
			}

			$changed = false;
			$data    = self::walk_elements( $data, $changed );

			if ( $changed ) {
				update_post_meta( $post_id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
			}
		}
	}

	/**
	 * Recursively process Elementor elements.
	 *
	 * @param array $elements Elements array.
	 * @param bool  $changed  Whether data changed.
	 * @return array
	 */
	private static function walk_elements( array $elements, &$changed ) {
		foreach ( $elements as &$element ) {
			if ( ! is_array( $element ) ) {
				continue;
			}

			if ( isset( $element['widgetType'] ) ) {
				$widget_type = (string) $element['widgetType'];

				if ( 'touch-fashion-slider-hero-slider-1' === $widget_type ) {
					$element['widgetType'] = 'touch-slider';
					$element['settings']   = self::convert_settings(
						isset( $element['settings'] ) && is_array( $element['settings'] ) ? $element['settings'] : array(),
						'legacy-split'
					);
					$changed               = true;
				} elseif ( 'touch-fashion-slider-hero-slider-2' === $widget_type ) {
					$element['widgetType'] = 'touch-slider';
					$element['settings']   = self::convert_settings(
						isset( $element['settings'] ) && is_array( $element['settings'] ) ? $element['settings'] : array(),
						'legacy-cinematic'
					);
					$changed               = true;
				}
			}

			if ( ! empty( $element['elements'] ) && is_array( $element['elements'] ) ) {
				$element['elements'] = self::walk_elements( $element['elements'], $changed );
			}
		}
		unset( $element );

		return $elements;
	}

	/**
	 * Convert old settings to the unified widget settings.
	 *
	 * @param array  $settings Old settings.
	 * @param string $template New template key.
	 * @return array
	 */
	private static function convert_settings( array $settings, $template ) {
		$legacy_slides = array();

		if ( 'legacy-split' === $template && ! empty( $settings['tfsel_slide'] ) && is_array( $settings['tfsel_slide'] ) ) {
			$legacy_slides = $settings['tfsel_slide'];
		} elseif ( 'legacy-cinematic' === $template && ! empty( $settings['tfsel_hero_2'] ) && is_array( $settings['tfsel_hero_2'] ) ) {
			$legacy_slides = $settings['tfsel_hero_2'];
		}

		$new_slides = array();
		foreach ( $legacy_slides as $slide ) {
			$image = 'legacy-split' === $template
				? ( isset( $slide['slide_image'] ) ? $slide['slide_image'] : array() )
				: ( isset( $slide['hero_2_image'] ) ? $slide['hero_2_image'] : array() );

			$accent = '#d9272e';
			if ( isset( $slide['color_mod'] ) && 'Custom' === $slide['color_mod'] ) {
				$accent = 'legacy-split' === $template
					? ( isset( $slide['slide_custom_color'] ) ? $slide['slide_custom_color'] : $accent )
					: ( isset( $slide['button_custom_color'] ) ? $slide['button_custom_color'] : $accent );
			} elseif ( 'legacy-split' === $template && ! empty( $slide['slide_color'] ) ) {
				$accent = $slide['slide_color'];
			} elseif ( 'legacy-cinematic' === $template && ! empty( $slide['button_color'] ) ) {
				$accent = $slide['button_color'];
			}

			$new_slides[] = array(
				'eyebrow'               => '',
				'title'                 => isset( $slide['slide_title'] ) ? $slide['slide_title'] : '',
				'description'           => isset( $slide['slide_subtitle'] ) ? $slide['slide_subtitle'] : '',
				'image'                 => $image,
				'mobile_image'          => array(),
				'icon'                  => isset( $slide['slide_icon'] ) ? $slide['slide_icon'] : array(),
				'button_text'           => isset( $slide['slide_btn_text'] ) ? $slide['slide_btn_text'] : '',
				'button_url'            => isset( $slide['slide_url'] ) ? $slide['slide_url'] : array(),
				'secondary_button_text' => '',
				'secondary_button_url'  => array(),
				'accent_color'          => $accent,
				'background_color'      => $accent,
				'text_color'            => isset( $settings['text_color'] ) ? $settings['text_color'] : '#ffffff',
				'overlay_color'         => '#000000',
				'overlay_opacity'       => array( 'size' => 0.25, 'unit' => 'px' ),
			);
		}

		$settings['template'] = $template;
		$settings['slides']   = $new_slides;

		// Preserve compatible v1 style customizations under the new control names.
		self::rename_setting_family( $settings, 'tfsel_hero_slider_area_margin', 'slider_margin' );
		self::rename_setting_family( $settings, 'tfsel_hero_slider_area_padding', 'slider_padding' );
		self::rename_setting_family( $settings, 'tfsel_hero_slider_area_radius', 'slider_radius' );
		self::rename_setting_prefix( $settings, 'tfsel_hero_slider_box_shadow_', 'slider_shadow_' );
		self::rename_setting_prefix( $settings, 'tfsel_hero_slider_area_border_', 'slider_border_' );
		self::rename_setting_prefix( $settings, 'title_typo_', 'title_typography_' );
		self::rename_setting_prefix( $settings, 'subtitle_typo_', 'description_typography_' );
		self::rename_setting_prefix( $settings, 'desc_typo_', 'button_typography_' );

		if ( ! empty( $settings['slider_height'] ) && ! is_array( $settings['slider_height'] ) ) {
			$height_string = (string) $settings['slider_height'];
			$height        = preg_replace( '/[^0-9.]/', '', $height_string );
			$unit          = false !== strpos( $height_string, 'vh' ) ? 'vh' : 'px';
			$settings['slider_height'] = array(
				'size' => (float) $height,
				'unit' => $unit,
			);
		}

		unset( $settings['tfsel_slide'], $settings['tfsel_hero_2'], $settings['text_color'] );

		return $settings;
	}

	/**
	 * Rename a responsive Elementor setting and its device variants.
	 *
	 * @param array  $settings Settings array.
	 * @param string $old_name Old control name.
	 * @param string $new_name New control name.
	 */
	private static function rename_setting_family( array &$settings, $old_name, $new_name ) {
		foreach ( array( '', '_tablet', '_mobile' ) as $suffix ) {
			$old_key = $old_name . $suffix;
			if ( array_key_exists( $old_key, $settings ) ) {
				$settings[ $new_name . $suffix ] = $settings[ $old_key ];
				unset( $settings[ $old_key ] );
			}
		}
	}

	/**
	 * Rename all Elementor group-control settings that share a prefix.
	 *
	 * @param array  $settings Settings array.
	 * @param string $old_prefix Old prefix.
	 * @param string $new_prefix New prefix.
	 */
	private static function rename_setting_prefix( array &$settings, $old_prefix, $new_prefix ) {
		foreach ( array_keys( $settings ) as $key ) {
			if ( 0 !== strpos( (string) $key, $old_prefix ) ) {
				continue;
			}

			$new_key              = $new_prefix . substr( (string) $key, strlen( $old_prefix ) );
			$settings[ $new_key ] = $settings[ $key ];
			unset( $settings[ $key ] );
		}
	}
}
