=== OpenSlider ===
Contributors: vynatics
Tags: carousel, elementor, hero slider, slider, swiper
Requires at least: 6.2
Requires PHP: 7.4
Tested up to: 7.1
Stable tag: 3.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A standalone visual WordPress slider builder with prebuilt templates and advanced customizations.

== Description ==
A standalone visual WordPress slider builder with prebuilt templates, a slider manager, live responsive previews, and a shortcode for every published slider. No premium license or page-builder dependency.

== Installation ==
1. Go to Plugins > Add New Plugin > Upload Plugin and select the ZIP file.
2. Activate OpenSlider. Open OpenSlider in the left admin sidebar.
3. Choose a template or create a blank slider, edit slides and settings, and click Publish slider.
4. Copy the shortcode from All Sliders and paste it in a WordPress Shortcode block, Elementor Shortcode widget, or another shortcode-compatible area.
Example: [openslider id="123"] (replace 123 with the actual slider ID).
For PHP theme templates: echo do_shortcode('[openslider id="123"]');

Existing [corsys_slider id="123"] shortcodes remain supported. OpenSlider standalone storage keys are retained. This development build has not yet integrated the legacy Touch Slider Elementor widget or its migration code. Do not replace a production Touch Slider installation with this build. If another independently installed OpenSlider plugin exists, check for shortcode conflicts before activation.

== Features ==
* Dashboard with totals, recent sliders and template shortcuts.
* Six templates: Cinematic Hero, Editorial Split, Product Carousel, 3D Coverflow, Testimonials, Creative Showcase.
* Searchable, sortable, status-filterable and paginated slider manager; copy shortcode, edit, duplicate, delete.
* Live desktop/tablet/mobile preview, per-slide images, background videos, gradients, headlines, descriptions, links and entrance animations.
* Drag-and-drop slide order, accessible move buttons, add, duplicate and remove; maximum 100 slides per slider.
* Swiper slide, fade, coverflow, cards, creative, cube and flip effects; responsive slides per view, spacing, heights, navigation, autoplay, progress, pagination, keyboard, mousewheel and touch/mouse drag.
* JSON import/export (media URLs are references; media files are not embedded). Draft sliders are not publicly rendered.
* Force slider animations is ON by default; it overrides common theme reduced-motion CSS only within the plugin. Turn OFF in Motion to honor visitor reduced-motion settings. Visitors can pause autoplay/video. No site-wide WordPress settings or theme files are altered. A theme that hides a parent element or applies JavaScript animation restrictions may still require custom integration.

== Swiper dependency and privacy ==
This build uses the official Swiper 11.2.10 ESM bundle and CSS from https://cdn.jsdelivr.net/npm/swiper@11.2.10/ by default. The visitor's browser requests those files on pages that render a slider. The CDN may receive standard request metadata such as IP address and user agent. The editor also requests these assets. No accounts, analytics or telemetry are built into the plugin. A working network/CDN and a compatible Content Security Policy are required unless self-hosted. The plugin avoids replacing any existing global Swiper JavaScript object. The original Swiper library is MIT-licensed: https://github.com/nolimits4web/swiper/blob/v11.2.10/LICENSE

For fully local Swiper: obtain the official npm package `swiper@11.2.10` (`npm pack swiper@11.2.10`), extract its contents, and copy the entire package directory contents to `touch-fashion-slider-elementor-addon/assets/vendor/` (including swiper-bundle.min.css, swiper-bundle.min.mjs, modules/, shared/ and LICENSE). The plugin automatically switches to that local directory when the two entry files exist. Do not copy only the .mjs entry file, since its imports require the remaining files. No external library binaries are bundled in this ZIP. If Swiper is blocked, the first slide remains visible as a noninteractive fallback.

== Notes ==
* Template thumbnails are photographic illustrations; the editable presets contain abstract artwork and example text, not real endorsements. Replace samples before publishing.
* Some effects only support one slide per view. With too few slides for Swiper's true loop, the plugin uses rewind instead.
* Video backgrounds are muted and loaded only when their slide becomes active. Browser policies may prevent playback. Media files remain in WordPress when sliders are deleted.
* Plugin administration is restricted to manage_options. Sliders are saved as private custom-post-type records and post metadata; only published records can render through the shortcode. Deactivation does not delete your work.
* The plugin uses standard WordPress hooks; themes must call wp_head() and wp_footer().

== Changelog ==
= 3.0.0 =
* OpenSlider standalone builder development build with Vynatics author and contributor branding.
* Aligns the package folder and text domain with the existing WordPress.org listing.
* Legacy Elementor compatibility and directory compliance validation are pending.
