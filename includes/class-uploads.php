<?php
/**
 * Allows administrators to upload web font files (WOFF2, WOFF, TTF, OTF) to the media library.
 *
 * @package ESEcom\EditorFonts
 */

namespace ESEcom\EditorFonts;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Font uploads – only for users who may manage the settings.
 */
class Uploads {

	const MIMES = array(
		'woff2' => 'font/woff2',
		'woff'  => 'font/woff',
		'ttf'   => 'font/ttf',
		'otf'   => 'font/otf',
	);

	/**
	 * Register hooks.
	 */
	public static function init(): void {
		add_filter( 'upload_mimes', array( __CLASS__, 'mimes' ) );
		add_filter( 'wp_check_filetype_and_ext', array( __CLASS__, 'check_filetype' ), 10, 3 );
	}

	/**
	 * Add the font types for administrators.
	 *
	 * @param array $mimes Allowed types.
	 * @return array
	 */
	public static function mimes( $mimes ) {
		if ( current_user_can( 'manage_options' ) ) {
			$mimes = array_merge( (array) $mimes, self::MIMES );
		}

		return $mimes;
	}

	/**
	 * PHP's file info does not always know font types; accept them by extension for administrators.
	 *
	 * @param array  $data     Result so far (ext, type, proper_filename).
	 * @param string $file     Full path to the file.
	 * @param string $filename Original file name.
	 * @return array
	 */
	public static function check_filetype( $data, $file, $filename ) {
		if ( ! empty( $data['ext'] ) || ! current_user_can( 'manage_options' ) ) {
			return $data;
		}

		$ext = strtolower( pathinfo( (string) $filename, PATHINFO_EXTENSION ) );

		if ( isset( self::MIMES[ $ext ] ) && self::looks_like_font( (string) $file ) ) {
			$data['ext']  = $ext;
			$data['type'] = self::MIMES[ $ext ];
		}

		return $data;
	}

	/**
	 * Check the file signature, so only real font files get through.
	 *
	 * @param string $file Path to the uploaded file.
	 */
	private static function looks_like_font( string $file ): bool {
		if ( ! is_readable( $file ) ) {
			return false;
		}

		$head = (string) file_get_contents( $file, false, null, 0, 4 ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local upload, 4 bytes.

		return in_array( $head, array( 'wOF2', 'wOFF', 'OTTO', "\x00\x01\x00\x00", 'true' ), true );
	}
}
