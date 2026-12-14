<?php
/**
 * Plugin Name:       [ESeCom] Editor Fonts
 * Plugin URI:        https://github.com/esecom/wp-editor-fonts
 * Description:       Makes your website's fonts selectable in the block editor – for classic themes such as Kadence, which manage fonts in the Customizer instead of theme.json. Own font files can be added and are served locally.
 * Version:           1.1.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            ES eCommerce
 * Author URI:        https://es-ecommerce.de
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       esecom-editor-fonts
 * Domain Path:       /languages
 *
 * Copyright (C) 2026 ES eCommerce – https://es-ecommerce.de
 * Contact / support: support@esecom.de
 *
 * @package ESEcom\EditorFonts
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ESECOM_EDITOR_FONTS_VERSION', '1.1.0' );
define( 'ESECOM_EDITOR_FONTS_FILE', __FILE__ );
define( 'ESECOM_EDITOR_FONTS_DIR', plugin_dir_path( __FILE__ ) );
define( 'ESECOM_EDITOR_FONTS_URL', plugin_dir_url( __FILE__ ) );

require_once ESECOM_EDITOR_FONTS_DIR . 'includes/class-settings.php';
require_once ESECOM_EDITOR_FONTS_DIR . 'includes/class-fonts.php';
require_once ESECOM_EDITOR_FONTS_DIR . 'includes/class-uploads.php';
require_once ESECOM_EDITOR_FONTS_DIR . 'admin/class-admin.php';

add_action(
	'init',
	static function () {
		load_plugin_textdomain( 'esecom-editor-fonts', false, dirname( plugin_basename( ESECOM_EDITOR_FONTS_FILE ) ) . '/languages' );
	},
	0
);

add_filter( 'wp_theme_json_data_theme', array( 'ESEcom\EditorFonts\Fonts', 'add_to_theme_json' ) );
ESEcom\EditorFonts\Uploads::init();

if ( is_admin() ) {
	ESEcom\EditorFonts\Admin::init();
}
