=== EWEB - ACF Path Dynamic Tags ===
Contributors: Yisus-Develop
Tags: elementor, acf, dynamic tags, repeater, group
Requires at least: 5.0
Tested up to: 6.4
Stable tag: 1.1.3
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Adds advanced Elementor Dynamic Tags to retrieve ACF values using path syntax, including nested Group and Repeater support.

== Description ==

EWEB - ACF Path Dynamic Tags extends Elementor with custom dynamic tags for complex ACF data retrieval.

It registers:

* `ACF Path: Text`
* `ACF Path: URL`
* `ACF Path: Image URL`

Main capabilities:

* Path-based field resolution (`group.subfield`)
* Repeater index targeting for nested values
* ACF options-page support
* Post ID override support for template contexts
* Auto-discovery of ACF field paths in a selector

== Installation ==

1. Upload plugin files to the `/wp-content/plugins/eweb-acf-path-dynamic-tags/` directory.
2. Activate the plugin through the "Plugins" screen in WordPress.
3. In Elementor, use the Dynamic Tags picker and select the new tags under the ACF Path group.

== Usage ==

1. Open an Elementor widget field that supports dynamic tags.
2. Select one of the ACF Path tags.
3. Choose a field path from the selector, or use manual fallback.
4. If needed, set:
   - Repeater index
   - Post ID override
   - Options page mode

== Changelog ==

= 1.1.3 =
* Compatibility registration improvements across Elementor versions.
* Group registration stability improvements.

= 1.1.2 =
* Syntax and internal structure fixes.

= 1.1.1 =
* Template-context availability improvements.
* Added options-page support.

= 1.1.0 =
* Added selector-based field path controls.
* Added repeater index support.

= 1.0.0 =
* Initial public release with Text, URL and Image URL tags.
