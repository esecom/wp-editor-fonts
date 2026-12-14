<?php
/**
 * Settings page "Appearance → Editor fonts".
 *
 * @package ESEcom\EditorFonts
 */

namespace ESEcom\EditorFonts;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin screen.
 */
class Admin {

	const PAGE = 'esecom-editor-fonts';

	/**
	 * Register hooks.
	 */
	public static function init(): void {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register_setting' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( ESECOM_EDITOR_FONTS_FILE ), array( __CLASS__, 'action_links' ) );
	}

	/**
	 * Menu entry under Appearance.
	 */
	public static function menu(): void {
		add_theme_page(
			__( 'Editor fonts', 'esecom-editor-fonts' ),
			__( 'Editor fonts', 'esecom-editor-fonts' ),
			'manage_options',
			self::PAGE,
			array( __CLASS__, 'render' )
		);
	}

	/**
	 * Settings API.
	 */
	public static function register_setting(): void {
		register_setting(
			self::PAGE,
			Settings::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( Settings::class, 'sanitize' ),
				'default'           => array(),
			)
		);
	}

	/**
	 * Link "Settings" in the plugin list.
	 *
	 * @param array $links Links.
	 * @return array
	 */
	public static function action_links( $links ) {
		array_unshift(
			$links,
			sprintf( '<a href="%s">%s</a>', esc_url( admin_url( 'themes.php?page=' . self::PAGE ) ), esc_html__( 'Settings', 'esecom-editor-fonts' ) )
		);

		return $links;
	}

	/**
	 * Scripts and styles of the settings page.
	 *
	 * @param string $hook Current admin page.
	 */
	public static function assets( $hook ): void {
		if ( 'appearance_page_' . self::PAGE !== $hook ) {
			return;
		}

		wp_enqueue_media();
		wp_enqueue_style( 'esecom-editor-fonts-admin', ESECOM_EDITOR_FONTS_URL . 'assets/css/admin.css', array(), self::version( 'assets/css/admin.css' ) );
		wp_enqueue_script( 'esecom-editor-fonts-admin', ESECOM_EDITOR_FONTS_URL . 'assets/js/admin.js', array( 'media-editor', 'wp-i18n' ), self::version( 'assets/js/admin.js' ), true );
		wp_set_script_translations( 'esecom-editor-fonts-admin', 'esecom-editor-fonts', ESECOM_EDITOR_FONTS_DIR . 'languages' );

		// Own font files for the preview on this page.
		$css = '';
		foreach ( Settings::get()['fonts'] as $row ) {
			if ( '' !== $row['url'] ) {
				$css .= sprintf(
					"@font-face{font-family:'%s';font-weight:%s;font-style:%s;font-display:swap;src:url('%s');}\n",
					$row['name'],
					$row['weight'],
					$row['style'],
					esc_url( $row['url'] )
				);
			}
		}
		if ( '' !== $css ) {
			wp_add_inline_style( 'esecom-editor-fonts-admin', $css );
		}
	}

	/**
	 * Asset version: plugin version plus file time.
	 *
	 * @param string $file Path relative to the plugin folder.
	 */
	private static function version( string $file ): string {
		$mtime = file_exists( ESECOM_EDITOR_FONTS_DIR . $file ) ? filemtime( ESECOM_EDITOR_FONTS_DIR . $file ) : false;

		return ESECOM_EDITOR_FONTS_VERSION . ( $mtime ? '.' . $mtime : '' );
	}

	/**
	 * Render the page.
	 */
	public static function render(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$settings = Settings::get();
		$kadence  = Fonts::kadence_families();
		$is_kad   = function_exists( 'Kadence\kadence' );
		$families = Fonts::families();
		$name     = Settings::OPTION;
		?>
		<div class="wrap esecom-ef">
			<h1><?php esc_html_e( 'Editor fonts', 'esecom-editor-fonts' ); ?></h1>
			<p class="esecom-ef-intro"><?php esc_html_e( 'The fonts listed here appear in the block editor under Typography → Font. Classic themes such as Kadence manage their fonts in the Customizer, so the editor does not offer them without this plugin.', 'esecom-editor-fonts' ); ?></p>

			<form method="post" action="options.php">
				<?php settings_fields( self::PAGE ); ?>

				<h2><?php esc_html_e( 'Fonts of the theme', 'esecom-editor-fonts' ); ?></h2>
				<?php if ( $is_kad ) : ?>
					<label class="esecom-ef-check">
						<input type="hidden" name="<?php echo esc_attr( $name ); ?>[kadence]" value="0">
						<input type="checkbox" name="<?php echo esc_attr( $name ); ?>[kadence]" value="1" <?php checked( $settings['kadence'] ); ?>>
						<?php esc_html_e( 'Offer the fonts chosen in the Kadence Customizer', 'esecom-editor-fonts' ); ?>
					</label>
					<p class="description">
						<?php
						if ( $kadence ) {
							/* translators: %s: list of font names */
							printf( esc_html__( 'Found: %s. Kadence loads these fonts itself.', 'esecom-editor-fonts' ), esc_html( implode( ', ', wp_list_pluck( $kadence, 'name' ) ) ) );
						} else {
							esc_html_e( 'No fonts set in the Kadence Customizer yet.', 'esecom-editor-fonts' );
						}
						?>
						<a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[section]=kadence_customizer_general_typography' ) ); ?>"><?php esc_html_e( 'Open the Customizer', 'esecom-editor-fonts' ); ?></a>
					</p>
				<?php else : ?>
					<input type="hidden" name="<?php echo esc_attr( $name ); ?>[kadence]" value="<?php echo $settings['kadence'] ? '1' : '0'; ?>">
					<p class="description"><?php esc_html_e( 'The fonts of the Kadence theme are detected automatically. Your current theme is not supported for automatic detection – add its fonts below.', 'esecom-editor-fonts' ); ?></p>
				<?php endif; ?>

				<h2><?php esc_html_e( 'Own fonts', 'esecom-editor-fonts' ); ?></h2>
				<p class="description"><?php esc_html_e( 'One row per font file. Rows with the same name form one font family (e.g. regular and bold). Without a file, the font must already be loaded by the theme or another plugin. Font files are served from your own website – no connection to Google or other services.', 'esecom-editor-fonts' ); ?></p>

				<table class="widefat esecom-ef-table">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Name', 'esecom-editor-fonts' ); ?></th>
							<th><?php esc_html_e( 'Fallback', 'esecom-editor-fonts' ); ?></th>
							<th><?php esc_html_e( 'Weight', 'esecom-editor-fonts' ); ?></th>
							<th><?php esc_html_e( 'Style', 'esecom-editor-fonts' ); ?></th>
							<th><?php esc_html_e( 'Font file (WOFF2, WOFF, TTF, OTF)', 'esecom-editor-fonts' ); ?></th>
							<th><span class="screen-reader-text"><?php esc_html_e( 'Remove', 'esecom-editor-fonts' ); ?></span></th>
						</tr>
					</thead>
					<tbody id="esecom-ef-rows">
						<?php
						foreach ( $settings['fonts'] as $i => $row ) {
							self::row( (string) $i, $row );
						}
						?>
					</tbody>
				</table>
				<template id="esecom-ef-row-template"><?php self::row( '__i__', array() ); ?></template>
				<p><button type="button" class="button" id="esecom-ef-add"><?php esc_html_e( 'Add font', 'esecom-editor-fonts' ); ?></button></p>

				<?php submit_button(); ?>
			</form>

			<h2><?php esc_html_e( 'Preview: fonts in the editor', 'esecom-editor-fonts' ); ?></h2>
			<?php if ( $families ) : ?>
				<ul class="esecom-ef-preview">
					<?php foreach ( $families as $family ) : ?>
						<li>
							<span class="esecom-ef-preview-name"><?php echo esc_html( $family['name'] ); ?></span>
							<span class="esecom-ef-preview-sample" style="font-family: <?php echo esc_attr( $family['fontFamily'] ); ?>"><?php esc_html_e( 'The quick brown fox jumps over the lazy dog – 0123456789', 'esecom-editor-fonts' ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
				<p class="description"><?php esc_html_e( 'Fonts loaded by the theme are only shown correctly on the website and in the editor; here they may appear in a substitute font.', 'esecom-editor-fonts' ); ?></p>
			<?php else : ?>
				<p><?php esc_html_e( 'No fonts yet.', 'esecom-editor-fonts' ); ?></p>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * One table row of an own font.
	 *
	 * @param string $index Row index ("__i__" in the template).
	 * @param array  $row   Values.
	 */
	private static function row( string $index, array $row ): void {
		$row     = wp_parse_args(
			$row,
			array(
				'name'     => '',
				'fallback' => 'sans-serif',
				'weight'   => '400',
				'style'    => 'normal',
				'url'      => '',
			)
		);
		$base    = Settings::OPTION . '[fonts][' . $index . ']';
		$weights = array(
			'100'     => '100 Thin',
			'200'     => '200 Extra Light',
			'300'     => '300 Light',
			'400'     => '400 Regular',
			'500'     => '500 Medium',
			'600'     => '600 Semi Bold',
			'700'     => '700 Bold',
			'800'     => '800 Extra Bold',
			'900'     => '900 Black',
			'100 900' => __( '100–900 (variable font)', 'esecom-editor-fonts' ),
		);
		?>
		<tr class="esecom-ef-row">
			<td><input type="text" name="<?php echo esc_attr( $base ); ?>[name]" value="<?php echo esc_attr( $row['name'] ); ?>" placeholder="Barlow" aria-label="<?php esc_attr_e( 'Name', 'esecom-editor-fonts' ); ?>"></td>
			<td>
				<select name="<?php echo esc_attr( $base ); ?>[fallback]" aria-label="<?php esc_attr_e( 'Fallback', 'esecom-editor-fonts' ); ?>">
					<?php foreach ( Settings::FALLBACKS as $fallback ) : ?>
						<option value="<?php echo esc_attr( $fallback ); ?>" <?php selected( $row['fallback'], $fallback ); ?>><?php echo esc_html( $fallback ); ?></option>
					<?php endforeach; ?>
				</select>
			</td>
			<td>
				<select name="<?php echo esc_attr( $base ); ?>[weight]" aria-label="<?php esc_attr_e( 'Weight', 'esecom-editor-fonts' ); ?>">
					<?php foreach ( $weights as $value => $label ) : ?>
						<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $row['weight'], (string) $value ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</td>
			<td>
				<select name="<?php echo esc_attr( $base ); ?>[style]" aria-label="<?php esc_attr_e( 'Style', 'esecom-editor-fonts' ); ?>">
					<option value="normal" <?php selected( $row['style'], 'normal' ); ?>><?php esc_html_e( 'Normal', 'esecom-editor-fonts' ); ?></option>
					<option value="italic" <?php selected( $row['style'], 'italic' ); ?>><?php esc_html_e( 'Italic', 'esecom-editor-fonts' ); ?></option>
				</select>
			</td>
			<td class="esecom-ef-file">
				<input type="url" name="<?php echo esc_attr( $base ); ?>[url]" value="<?php echo esc_attr( $row['url'] ); ?>" placeholder="<?php esc_attr_e( 'optional', 'esecom-editor-fonts' ); ?>" aria-label="<?php esc_attr_e( 'Font file', 'esecom-editor-fonts' ); ?>">
				<button type="button" class="button esecom-ef-pick"><?php esc_html_e( 'Choose file', 'esecom-editor-fonts' ); ?></button>
			</td>
			<td><button type="button" class="button-link esecom-ef-remove" aria-label="<?php esc_attr_e( 'Remove', 'esecom-editor-fonts' ); ?>"><span class="dashicons dashicons-trash" aria-hidden="true"></span></button></td>
		</tr>
		<?php
	}
}
