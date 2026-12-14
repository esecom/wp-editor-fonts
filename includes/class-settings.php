<?php
/**
 * Settings of the plugin (one option).
 *
 * @package ESEcom\EditorFonts
 */

namespace ESEcom\EditorFonts;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Reads and sanitises the option "esecom_editor_fonts".
 *
 * Structure:
 *   kadence => bool   Take over the fonts chosen in the Kadence Customizer.
 *   fonts   => list   Own fonts, one row per font file (rows with the same name form one family):
 *                     name, fallback, weight, style, url (empty = font is loaded elsewhere).
 */
class Settings {

	const OPTION = 'esecom_editor_fonts';

	const FALLBACKS = array( 'sans-serif', 'serif', 'monospace', 'cursive', 'system-ui' );

	/**
	 * Current settings with defaults.
	 *
	 * @return array{kadence: bool, fonts: array<int, array<string, string>>}
	 */
	public static function get(): array {
		$value = get_option( self::OPTION, array() );

		return self::sanitize( is_array( $value ) ? $value : array() );
	}

	/**
	 * Sanitise raw input (also used as sanitize_callback of the setting).
	 *
	 * @param mixed $input Raw value.
	 * @return array{kadence: bool, fonts: array<int, array<string, string>>}
	 */
	public static function sanitize( $input ): array {
		$input = is_array( $input ) ? $input : array();
		$fonts = array();

		foreach ( (array) ( $input['fonts'] ?? array() ) as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}

			// Family names: letters, digits, spaces, dashes – no quotes or commas (they would break the CSS).
			$name = trim( preg_replace( '/[^\p{L}\p{N} \-_]/u', '', (string) ( $row['name'] ?? '' ) ) );
			if ( '' === $name ) {
				continue;
			}

			$weight = (string) ( $row['weight'] ?? '400' );
			$style  = (string) ( $row['style'] ?? 'normal' );
			$fall   = (string) ( $row['fallback'] ?? 'sans-serif' );

			$fonts[] = array(
				'name'     => mb_substr( $name, 0, 60 ),
				'fallback' => in_array( $fall, self::FALLBACKS, true ) ? $fall : 'sans-serif',
				'weight'   => preg_match( '/^[1-9]00( [1-9]00)?$/', $weight ) ? $weight : '400',
				'style'    => 'italic' === $style ? 'italic' : 'normal',
				'url'      => esc_url_raw( (string) ( $row['url'] ?? '' ), array( 'https', 'http' ) ),
			);
		}

		return array(
			'kadence' => ! isset( $input['kadence'] ) || ! empty( $input['kadence'] ),
			'fonts'   => $fonts,
		);
	}
}
