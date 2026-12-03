<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }

/** Color presets — defaults + getter + slug map. Loaded by ../presets.php. */

if ( ! function_exists( 'unysonplus_default_color_presets' ) ) :
	/** Returns the default filterable list of named color presets. */
	function unysonplus_default_color_presets() {
		/** Filters the built-in default named color palette (Primary, Secondary, and the Material-style hues) before user overrides. */
		return apply_filters( 'unysonplus_default_color_presets', array(
			// Semantic Bootstrap-derived colours — prepended so they're the
			// FIRST picks across every shortcode's Color Preset selector.
			// Sites that customise these via Theme Settings → Color Presets
			// flow through the unysonplus-presets stylesheet automatically
			// (the `text-primary` / `bg-primary` utility classes override
			// Bootstrap's own definitions via :root specificity + !important).
			array( 'name' => 'Primary',     'color' => '#0d6efd' ),
			array( 'name' => 'Secondary',   'color' => '#6c757d' ),
			array( 'name' => 'Accent',      'color' => '#fd7e14' ),
			array( 'name' => 'Muted',       'color' => '#5f6773' ), // AA on white (5.7:1) — #adb5bd was 2.07:1 and failed every meta/byline consuming it
			array( 'name' => 'Black',       'color' => '#000'    ),
			array( 'name' => 'White',       'color' => '#fff'    ),
			array( 'name' => 'Gray',        'color' => '#636c72' ),
			array( 'name' => 'Light Gray',  'color' => '#bdbdbd' ),
			array( 'name' => 'Red',         'color' => '#dc3545' ),
			array( 'name' => 'Pink',        'color' => '#e91e63' ),
			array( 'name' => 'Purple',      'color' => '#9c27b0' ),
			array( 'name' => 'Deep Purple', 'color' => '#673ab7' ),
			array( 'name' => 'Indigo',      'color' => '#3f51b5' ),
			array( 'name' => 'Blue',        'color' => '#286090' ),
			array( 'name' => 'Light Blue',  'color' => '#03a9f4' ),
			array( 'name' => 'Cyan',        'color' => '#00bcd4' ),
			array( 'name' => 'Teal',        'color' => '#009688' ),
			array( 'name' => 'Green',       'color' => '#5cb85c' ),
			array( 'name' => 'Light Green', 'color' => '#8bc34a' ),
			array( 'name' => 'Lime',        'color' => '#cddc39' ),
			array( 'name' => 'Yellow',      'color' => '#ffeb3b' ),
			array( 'name' => 'Amber',       'color' => '#ffc107' ),
			array( 'name' => 'Orange',      'color' => '#ff9800' ),
			array( 'name' => 'Deep Orange', 'color' => '#ff5722' ),
			array( 'name' => 'Brown',       'color' => '#795548' ),
			array( 'name' => 'Blue Gray',   'color' => '#607d8b' ),
		) );
	}
endif;

if ( ! function_exists( 'unysonplus_get_color_presets' ) ) :
	/** Returns the current color presets, preferring saved Theme Settings values over the defaults. */
	function unysonplus_get_color_presets() {
		if ( function_exists( 'fw_get_db_settings_option' ) ) {
			$saved = unysonplus_preset_store_get( 'theme_colors', null );
			if ( is_array( $saved ) && ! empty( $saved ) ) {
				/** Filters the effective named color presets (saved Theme Settings values or defaults) returned to consumers. */
				return apply_filters( 'unysonplus_color_presets', $saved );
			}
		}
		return apply_filters( 'unysonplus_color_presets', unysonplus_default_color_presets() );
	}
endif;

if ( ! function_exists( 'unysonplus_color_preset_slug_map' ) ) :
	/**
	 * Returns a flat [ slug => hex ] lookup of the current Color Presets.
	 * Slug is derived from the preset name the same way css-tokens.php emits
	 * `:root --color-{slug}` (lower, strip non-alnum, join with '-').
	 */
	function unysonplus_color_preset_slug_map() {
		$out = array();
		if ( ! function_exists( 'unysonplus_get_color_presets' ) ) { return $out; }
		foreach ( unysonplus_get_color_presets() as $entry ) {
			if ( empty( $entry['name'] ) || empty( $entry['color'] ) ) { continue; }
			$slug = trim( preg_replace( '/[^a-z0-9]+/', '-', strtolower( $entry['name'] ) ), '-' );
			if ( $slug === '' ) { continue; }
			$out[ $slug ] = $entry['color'];
		}
		return $out;
	}
endif;

if ( ! function_exists( 'unysonplus_resolve_preset_color' ) ) :
	/**
	 * Resolve a compact colour-picker value to a literal CSS colour.
	 *
	 * Accepts the shapes the option types actually save:
	 *   array( 'predefined' => <slug|utility-class>, 'custom' => <hex> )  — custom wins
	 *   '#rrggbb'                                                        — passed through
	 *   '<slug>' / 'text-<slug>' / 'bg-<slug>' / 'border-<slug>' / 'btn-<slug>'
	 *
	 * Named slugs resolve through unysonplus_color_preset_slug_map(), the same helper the
	 * CSS pipeline derives `--color-{slug}` from, so a resolved colour can never drift from
	 * the token it is named after. Returns '' when nothing resolves, so callers can treat
	 * "no colour" as "emit nothing" rather than guessing a default.
	 *
	 * @param mixed $v
	 * @return string
	 */
	function unysonplus_resolve_preset_color( $v ) {
		$map = function_exists( 'unysonplus_color_preset_slug_map' ) ? unysonplus_color_preset_slug_map() : array();

		if ( is_array( $v ) ) {
			$custom = isset( $v['custom'] ) ? trim( (string) $v['custom'] ) : '';
			if ( $custom !== '' ) { return $custom; }
			$v = isset( $v['predefined'] ) ? trim( (string) $v['predefined'] ) : '';
		}

		$v = (string) $v;
		if ( $v === '' ) { return ''; }
		if ( $v[0] === '#' ) { return $v; }
		if ( isset( $map[ $v ] ) ) { return $map[ $v ]; }

		// Tolerate utility-class style values like text-blue / bg-blue / border-blue.
		$slug = preg_replace( '/^(text|bg|background|border|btn)-/', '', $v );
		return isset( $map[ $slug ] ) ? $map[ $slug ] : '';
	}
endif;

if ( ! function_exists( 'unysonplus_resolve_preset_color_css' ) ) :
	/**
	 * Like unysonplus_resolve_preset_color(), but a palette colour comes back as `var(--color-{slug}, #hex)` for use
	 * in generated CSS: it renders the same, and follows a Colour Mode (8d) that re-binds the palette. A custom
	 * colour or a hex stays literal. Use the literal resolver where a real colour value is needed (block style
	 * variations, colour maths).
	 */
	function unysonplus_resolve_preset_color_css( $v ) {
		$map = function_exists( 'unysonplus_color_preset_slug_map' ) ? unysonplus_color_preset_slug_map() : array();
		if ( is_array( $v ) ) {
			$custom = isset( $v['custom'] ) ? trim( (string) $v['custom'] ) : '';
			if ( $custom !== '' ) { return $custom; }
			$v = isset( $v['predefined'] ) ? trim( (string) $v['predefined'] ) : '';
		}
		$v = (string) $v;
		if ( $v === '' || $v[0] === '#' ) { return $v; }
		$slug = isset( $map[ $v ] ) ? $v : preg_replace( '/^(text|bg|background|border|btn)-/', '', $v );
		return isset( $map[ $slug ] ) ? 'var(--color-' . $slug . ',' . $map[ $slug ] . ')' : '';
	}
endif;
