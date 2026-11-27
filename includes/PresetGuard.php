<?php
/**
 * Ignore color presets the active theme no longer provides.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio;

defined( 'ABSPATH' ) || exit;

/**
 * Removes references to missing theme presets (colors, gradients, spacing,
 * font sizes, corner radii and dimensions) from the plugin's blocks.
 *
 * Values picked from a theme's presets are stored by slug ("soft"). After a
 * theme switch, a slug the new theme lacks becomes an undefined CSS variable,
 * so a button's text can inherit the same color as its background. Dropping
 * those references lets the active theme's own styles apply instead. The
 * editor applies the same rule when it loads the block (preset-guard.js).
 */
final class PresetGuard {

	/**
	 * Block attributes that store a preset slug, and the preset type.
	 */
	const SLUG_ATTRIBUTES = array(
		'textColor'       => 'color',
		'backgroundColor' => 'color',
		'borderColor'     => 'color',
		'gradient'        => 'gradient',
	);

	/**
	 * Theme settings that hold each preset type, by type.
	 */
	const PRESET_PATHS = array(
		'color'         => array( 'color', 'palette' ),
		'gradient'      => array( 'color', 'gradients' ),
		'spacing'       => array( 'spacing', 'spacingSizes' ),
		'font-size'     => array( 'typography', 'fontSizes' ),
		'border-radius' => array( 'border', 'radiusSizes' ),
		'dimension'     => array( 'dimensions', 'dimensionSizes' ),
	);

	/**
	 * Register hooks.
	 */
	public static function register_hooks(): void {
		// Before core turns element colors into CSS (priority 10).
		add_filter( 'render_block_data', array( self::class, 'filter_block_data' ), 5 );
		add_action( 'enqueue_block_editor_assets', array( self::class, 'expose_preset_slugs' ) );
	}

	/**
	 * Clean the attributes of the plugin's blocks before they render.
	 *
	 * @param array $parsed_block Parsed block.
	 * @return array
	 */
	public static function filter_block_data( $parsed_block ) {
		if ( ! is_array( $parsed_block ) || 0 !== strpos( (string) ( $parsed_block['blockName'] ?? '' ), 'wpdefcs/' ) ) {
			return $parsed_block;
		}

		$parsed_block['attrs'] = self::remove_missing_presets( (array) ( $parsed_block['attrs'] ?? array() ) );

		return $parsed_block;
	}

	/**
	 * Give the editor the same list of available presets.
	 */
	public static function expose_preset_slugs(): void {
		$script = sprintf(
			'window.wpdefcsPresetSlugs = %s;',
			wp_json_encode( array_map( 'array_keys', self::get_preset_slugs() ) )
		);

		foreach ( \WP_Block_Type_Registry::get_instance()->get_all_registered() as $name => $block_type ) {
			if ( 0 === strpos( $name, 'wpdefcs/' ) ) {
				foreach ( $block_type->editor_script_handles as $handle ) {
					wp_add_inline_script( $handle, $script, 'before' );
				}
			}
		}
	}

	/**
	 * Remove preset references that the active theme does not define.
	 *
	 * @param array $attributes Block attributes.
	 * @return array
	 */
	public static function remove_missing_presets( array $attributes ): array {
		$slugs = self::get_preset_slugs();

		foreach ( self::SLUG_ATTRIBUTES as $name => $type ) {
			if ( isset( $attributes[ $name ] ) && is_string( $attributes[ $name ] ) && ! isset( $slugs[ $type ][ $attributes[ $name ] ] ) ) {
				unset( $attributes[ $name ] );
			}
		}

		// The blocks' own color attributes, such as a card border color.
		foreach ( $attributes as $name => $value ) {
			if ( is_string( $value ) && self::is_missing_preset( $value, $slugs ) ) {
				unset( $attributes[ $name ] );
			}
		}

		if ( isset( $attributes['style'] ) && is_array( $attributes['style'] ) ) {
			$attributes['style'] = self::clean_style( $attributes['style'], $slugs );

			if ( ! $attributes['style'] ) {
				unset( $attributes['style'] );
			}
		}

		return $attributes;
	}

	/**
	 * Preset slugs available on this site, by type and keyed by slug.
	 *
	 * Every origin counts: WordPress keeps printing the default palette's
	 * variables even when a theme hides that palette from the editor.
	 *
	 * @return array<string, array<string, true>>
	 */
	private static function get_preset_slugs(): array {
		$slugs = array_fill_keys( array_keys( self::PRESET_PATHS ), array() );

		foreach ( self::PRESET_PATHS as $type => $path ) {
			foreach ( (array) wp_get_global_settings( $path ) as $presets ) {
				foreach ( (array) $presets as $preset ) {
					if ( isset( $preset['slug'] ) ) {
						$slugs[ $type ][ (string) $preset['slug'] ] = true;
					}
				}
			}
		}

		return $slugs;
	}

	/**
	 * Drop "var:preset|color|…" and other preset values that point to missing
	 * presets, and any groups left empty.
	 *
	 * @param array $style Style attribute, or part of it.
	 * @param array $slugs Available slugs by type.
	 * @return array
	 */
	private static function clean_style( array $style, array $slugs ): array {
		foreach ( $style as $key => $value ) {
			if ( is_array( $value ) ) {
				$value = self::clean_style( $value, $slugs );

				if ( $value ) {
					$style[ $key ] = $value;
				} else {
					unset( $style[ $key ] );
				}
			} elseif ( is_string( $value ) && self::is_missing_preset( $value, $slugs ) ) {
				unset( $style[ $key ] );
			}
		}

		return $style;
	}

	/**
	 * Whether a value references a preset that is missing.
	 *
	 * @param string $value Stored value.
	 * @param array  $slugs Available slugs by type.
	 * @return bool
	 */
	private static function is_missing_preset( string $value, array $slugs ): bool {
		return (bool) preg_match( '/^var:preset\|(' . implode( '|', array_keys( self::PRESET_PATHS ) ) . ')\|(.+)$/', $value, $matches )
			&& ! isset( $slugs[ $matches[1] ][ $matches[2] ] );
	}
}
