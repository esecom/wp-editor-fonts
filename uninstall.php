<?php
/**
 * Removes the settings when the plugin is deleted. Uploaded font files stay in the media library.
 *
 * @package ESEcom\EditorFonts
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'esecom_editor_fonts' );
