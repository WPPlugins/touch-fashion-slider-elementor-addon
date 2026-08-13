=== Touch Slider Pro for Elementor ===
Contributors: technodigitz
Tags: elementor slider, fashion slider, hero slider, product carousel, lookbook, responsive slider
Requires at least: 6.0
Tested up to: 7.0
Requires PHP: 7.4
Stable tag: 2.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A premium, responsive fashion and product slider for Elementor with six templates, mobile-specific imagery, advanced navigation, and accessible controls.

== Description ==

Touch Slider Pro 2.0 is a major commercial-readiness upgrade of the original Elementor add-on. It includes a new Fashion Slider Pro widget while retaining the two original widget IDs so existing pages continue to render.

= Premium templates =

* Editorial Split
* Cinematic Fullscreen
* Product Spotlight
* Lookbook Cards
* Glass Luxury
* Vertical Reveal

= Advanced customization =

* Desktop and mobile images per slide
* Image focal-point control
* Slide-specific background, text, accent, and overlay colors
* Primary and secondary calls to action
* Badge, price, kicker, title, and rich description fields
* Responsive slider height and content width
* Card count and spacing controls by device
* Slide or fade transitions
* Horizontal or vertical direction
* Autoplay, pause on hover, loop, keyboard, mousewheel, and touch controls
* Bullets, fraction, or progress pagination
* Typography, borders, shadows, blur, image filters, and button states
* Ken Burns motion and multiple content entrance animations

= Performance and compatibility =

* Assets load only when a slider widget is used
* Uses Elementor's registered Swiper dependency instead of shipping a conflicting global copy
* Multi-instance-safe JavaScript
* Backward-compatible legacy widgets
* Scoped CSS to prevent theme and plugin conflicts
* Responsive and RTL-aware layout foundations
* Reduced-motion support
* Explicit Elementor dependency metadata
* Protected custom-build update identity to prevent accidental WordPress.org overwrite

= Accessibility =

* Carousel, slide, and navigation ARIA semantics
* Keyboard navigation
* Visible focus states
* Screen-reader slide counter updates
* Semantic buttons for slider actions

== Installation ==

1. Upload the plugin ZIP from Plugins > Add New > Upload Plugin.
2. Activate Touch Fashion Slider Pro for Elementor.
3. Open a page with Elementor.
4. Search for “Fashion Slider Pro” under the Touch Fashion Slider category.
5. Select a template, add images and content, then adjust responsive and style controls.

== Upgrade Notice ==

= 2.0.0 =
Major upgrade. Existing Hero Slider 1 and Hero Slider 2 widgets are retained. Back up the site and test the upgrade on staging before deploying to production.

== Frequently Asked Questions ==

= Will my existing sliders keep working? =

Yes. The original Elementor widget IDs and control fields are retained, while their rendering and JavaScript have been repaired and modernized.

= Can I use more than one slider on a page? =

Yes. Version 2.0 initializes every widget instance independently, including mixed legacy and Pro sliders.

= Does it include mobile-specific controls? =

Yes. Each slide can use a separate mobile image, and height, content width, card count, spacing, typography, padding, and navigation size can be customized responsively.

= Does it require Elementor Pro? =

No. It works with the free Elementor plugin.

= Why should I clear Elementor files after upgrading? =

Elementor may retain generated CSS from the previous version. Use Elementor > Tools > Clear Files & Data after upgrading if old styling remains visible.

== Changelog ==

= 2.0.1 =
* Added the original Hero Slider 1 and Hero Slider 2 designs to the Fashion Slider Pro template dropdown.
* Forced scoped slider/content transitions so theme, Elementor, and reduced-motion CSS cannot disable plugin motion.
* Kept standalone legacy widgets and all existing Pro templates unchanged.

= 2.0.0 =
* Added the new Fashion Slider Pro widget.
* Added six switchable premium templates.
* Added mobile-specific images and focal-point controls.
* Added advanced autoplay, navigation, pagination, keyboard, mousewheel, and touch settings.
* Added responsive card layouts and device-specific spacing.
* Added comprehensive typography, panel, button, navigation, image, border, shadow, and blur controls.
* Added content animations and Ken Burns image motion.
* Added semantic carousel markup, ARIA labels, keyboard support, focus states, and reduced-motion support.
* Fixed missing Hero Slider 3 file references that caused runtime failures.
* Fixed deprecated Elementor widget registration.
* Fixed deprecated Elementor scheme APIs.
* Fixed invalid link target and escaping output.
* Fixed multiple-slider JavaScript conflicts.
* Fixed global CSS selectors that affected themes and other plugins.
* Fixed mobile overflow, content clipping, navigation overlap, and image sizing bugs.
* Removed obsolete bundled Font Awesome and Swiper copies.
* Changed asset loading to conditional widget dependencies.
* Retained both original widget IDs for backward compatibility.
