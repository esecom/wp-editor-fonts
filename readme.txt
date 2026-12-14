=== [ESeCom] Editor Fonts ===
Contributors: esecom
Tags: fonts, block editor, kadence, typography, local fonts
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Use your website's fonts in the block editor – for classic themes such as Kadence. Add own font files, served locally without Google.

== Description ==

Classic themes such as Kadence manage fonts in the Customizer, not in a theme.json. The block editor therefore offers no font choice at all under Typography → Font – even though the fonts are loaded on the website.

ESeCom Editor Fonts closes this gap:

* **Kadence fonts automatically** – all fonts chosen in the Kadence Customizer (body, headings, navigation, buttons …) appear in the editor. Kadence keeps loading them, as before.
* **Own fonts** – upload WOFF2, WOFF, TTF or OTF files to the media library and use them on the website and in the editor. Several files with the same name form one family (regular, bold, italic, variable fonts).
* **Local, without Google** – own fonts are served from your website. No connection to Google Fonts or other services, which helps with privacy law such as the GDPR.
* **Fonts loaded elsewhere** – fonts that another plugin already loads can be added without a file, just to make them selectable.
* **Update-safe** – the fonts are added through a WordPress filter, not by editing the theme. Theme updates do not remove them.
* **Preview** – the settings page shows all fonts that the editor offers.

Fonts selected in the editor are saved the WordPress way (class `has-<font>-font-family`), so content keeps its font when you switch to a block theme with the same fonts later.

= For developers =

Other themes can be supported with the filter `esecom_editor_fonts_families`:

`add_filter( 'esecom_editor_fonts_families', function ( $families ) {
	$families['inter'] = array( 'name' => 'Inter', 'slug' => 'inter', 'fontFamily' => 'Inter, sans-serif' );
	return $families;
} );`

= Made by ES eCommerce =

ESeCom Editor Fonts is developed by [ES eCommerce](https://es-ecommerce.de), a web agency from Germany. We build WordPress websites, online shops and custom plugins. Source code and issues: [GitHub](https://github.com/esecom/wp-editor-fonts).

== Installation ==

1. Install the plugin under Plugins → Add New, or upload the folder `esecom-editor-fonts` to `/wp-content/plugins/`.
2. Activate it.
3. With Kadence, the Customizer fonts are available in the editor right away. Own fonts: Appearance → Editor fonts.

== Frequently Asked Questions ==

= Which themes are supported? =

The fonts of Kadence are detected automatically. With any other theme, add the fonts under Appearance → Editor fonts – with a font file, or without one if the theme already loads the font. Block themes have their own font management (Appearance → Editor → Styles), there you do not need this plugin.

= Where do I get font files? =

From the designer or font vendor, or for open source fonts e.g. from Google Fonts (download, then upload here). WOFF2 is the smallest format and works in all current browsers. Check the licence of the font for use on websites.

= Why can only administrators upload font files? =

Font files are not allowed in the media library by default. The plugin allows them only for users who may change the settings, and checks the file signature.

= Does the plugin load fonts from Google? =

No. Fonts chosen in the Kadence Customizer are loaded by Kadence as before (Kadence has an option to host them locally). Own fonts are always served from your website.

= What happens to my content if I deactivate the plugin? =

The text keeps the font class, but the font is no longer offered in the editor, and own fonts are no longer loaded. The text then appears in the theme's font.

== Screenshots ==

1. Settings: fonts of the Kadence Customizer and own font files.
2. The fonts in the block editor under Typography → Font.

== Changelog ==

= 1.1.0 =
* First release on WordPress.org.
* Fonts of the Kadence Customizer are detected automatically.
* Own fonts with font files (WOFF2, WOFF, TTF, OTF), served locally.
* Settings page with preview, English and German (informal and formal).

= 1.0.0 =
* Internal version with fixed fonts for one website.

== Copyright ==

[ESeCom] Editor Fonts – Copyright (C) 2026 ES eCommerce – https://es-ecommerce.de
Contact / support: support@esecom.de
