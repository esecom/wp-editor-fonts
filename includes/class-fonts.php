<?php
/**
 * Collects the font families and adds them to the theme data of the block editor.
 *
 * @package ESEcom\EditorFonts
 */

namespace ESEcom\EditorFonts;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Font families from the Kadence Customizer and from the settings.
 */
class Fonts {

	/**
	 * All families in theme.json format (name, slug, fontFamily, optional fontFace).
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public static function families(): array {
		$settings = Settings::get();
		$families = array();

		if ( $settings['kadence'] ) {
			foreach ( self::kadence_families() as $family ) {
				$families[ $family['slug'] ] = $family;
			}
		}

		// Own fonts win over detected ones with the same name (they may bring font files).
		foreach ( self::own_families( $settings['fonts'] ) as $family ) {
			$families[ $family['slug'] ] = $family;
		}

		/**
		 * Filters the font families offered in the block editor.
		 *
		 * Use it to add fonts of other classic themes. Each entry: name, slug, fontFamily
		 * and optionally fontFace (theme.json format).
		 *
		 * @param array $families Families keyed by slug.
		 */
		$families = (array) apply_filters( 'esecom_editor_fonts_families', $families );

		return array_values( $families );
	}

	/**
	 * Families chosen in the Kadence Customizer (body, headings, navigation, buttons …).
	 *
	 * Kadence loads these fonts itself on the website and in the editor, so no font files are needed.
	 *
	 * @return array<int, array<string, string>>
	 */
	public static function kadence_families(): array {
		if ( ! function_exists( 'Kadence\kadence' ) || ! class_exists( 'Kadence\Options\Component' ) ) {
			return array();
		}

		$families = array();

		foreach ( \Kadence\Options\Component::defaults() as $key => $default ) {
			if ( ! is_array( $default ) || ! array_key_exists( 'family', $default ) ) {
				continue;
			}

			$font   = \Kadence\kadence()->option( $key );
			$family = is_array( $font ) ? trim( (string) ( $font['family'] ?? '' ) ) : '';

			if ( '' === $family || 'inherit' === $family ) {
				continue;
			}

			$entry = self::from_kadence( $font );
			if ( $entry ) {
				$families[ $entry['slug'] ] = $entry;
			}
		}

		ksort( $families );

		return array_values( $families );
	}

	/**
	 * Convert one Kadence font setting.
	 *
	 * @param array $font Kadence font setting (family, google, fallback …).
	 * @return array<string, string>|null
	 */
	private static function from_kadence( array $font ): ?array {
		$family = trim( (string) $font['family'] );

		// A font stack such as the default system stack.
		if ( false !== strpos( $family, ',' ) ) {
			$first = trim( strtok( $family, ',' ), " \"'" );
			$name  = in_array( $first, array( '-apple-system', 'system-ui', 'BlinkMacSystemFont' ), true )
				? __( 'System font', 'esecom-editor-fonts' )
				: $first;

			return array(
				'name'       => $name,
				'slug'       => sanitize_title( $name ),
				'fontFamily' => $family,
			);
		}

		$name     = trim( $family, " \"'" );
		$fallback = (string) ( $font['fallback'] ?? '' );
		if ( in_array( $fallback, array( 'display', 'handwriting' ), true ) ) {
			$fallback = 'cursive';
		}
		if ( ! in_array( $fallback, Settings::FALLBACKS, true ) ) {
			$fallback = 'sans-serif';
		}

		return array(
			'name'       => $name,
			'slug'       => sanitize_title( $name ),
			'fontFamily' => self::css_family( $name, $fallback ),
		);
	}

	/**
	 * Group the own font rows into families with font faces.
	 *
	 * @param array<int, array<string, string>> $rows Rows from the settings.
	 * @return array<int, array<string, mixed>>
	 */
	public static function own_families( array $rows ): array {
		$families = array();

		foreach ( $rows as $row ) {
			$slug = sanitize_title( $row['name'] );

			if ( ! isset( $families[ $slug ] ) ) {
				$families[ $slug ] = array(
					'name'       => $row['name'],
					'slug'       => $slug,
					'fontFamily' => self::css_family( $row['name'], $row['fallback'] ),
				);
			}

			if ( '' !== $row['url'] ) {
				$families[ $slug ]['fontFace'][] = array(
					'fontFamily'  => $row['name'],
					'fontWeight'  => $row['weight'],
					'fontStyle'   => $row['style'],
					'fontDisplay' => 'swap',
					'src'         => array( $row['url'] ),
				);
			}
		}

		return array_values( $families );
	}

	/**
	 * CSS value for font-family, e.g. "'Barlow Condensed', sans-serif".
	 *
	 * @param string $name     Family name.
	 * @param string $fallback Generic fallback.
	 */
	public static function css_family( string $name, string $fallback ): string {
		$quoted = preg_match( '/^[A-Za-z][A-Za-z0-9-]*$/', $name ) ? $name : "'" . $name . "'";

		return $quoted . ', ' . $fallback;
	}

	/**
	 * Add the families to the theme data (filter wp_theme_json_data_theme).
	 *
	 * Done through the filter instead of a theme.json, so a theme update cannot overwrite it.
	 * Families the theme already defines are kept.
	 *
	 * @param \WP_Theme_JSON_Data $theme_json Theme data.
	 * @return \WP_Theme_JSON_Data
	 */
	public static function add_to_theme_json( $theme_json ) {
		$ours = self::families();

		if ( empty( $ours ) ) {
			return $theme_json;
		}

		$data     = $theme_json->get_data();
		$existing = $data['settings']['typography']['fontFamilies'] ?? array();
		if ( isset( $existing['theme'] ) ) {
			$existing = $existing['theme'];
		}

		$merged = array();
		foreach ( (array) $existing as $family ) {
			if ( is_array( $family ) && isset( $family['slug'] ) ) {
				$merged[ $family['slug'] ] = $family;
			}
		}
		foreach ( $ours as $family ) {
			if ( ! isset( $merged[ $family['slug'] ] ) ) {
				$merged[ $family['slug'] ] = $family;
			}
		}

		return $theme_json->update_with(
			array(
				'version'  => 3,
				'settings' => array(
					'typography' => array(
						'fontFamilies' => array_values( $merged ),
					),
				),
			)
		);
	}
}
