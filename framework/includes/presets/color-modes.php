<?php if ( ! defined( 'FW' ) ) die( 'Forbidden' );

/**
 * Colour modes (roadmap 8d): more than one set of values for the Theme Settings colours (Light, Dark, a second
 * brand…), switched for the whole site, a page, or a Section / Div, and optionally picked by a visitor's dark-mode
 * preference.
 *
 * Saved in Theme Settings → Colors → Colour Modes (`color_modes`, an addable box) and `color_mode_site`. A mode only
 * re-binds CSS variables, so everything already drawn with the palette (`var(--color-{slug})`, `.text-{slug}`,
 * `.bg-{slug}`, buttons and boxes whose presets use palette colours) follows it:
 *
 *   :root[data-fw-mode="dark"]            the site's mode, or a page's (printed on <html>)
 *   .fw-mode-dark                          a Section / Div (its own colours, text and background)
 *   :root:root[data-bs-theme="dark"]       the mode marked "Dark mode", when the visitor's toggle says dark
 *   @media (prefers-color-scheme: dark)    the same, from the device setting, on sites without the toggle
 *
 * Each mode can set: a new value for any palette colour, the page surfaces (background, text, muted text, borders,
 * header, footer, cards and menus) and other CSS variables (`--h1-font-size: 3rem`, for sizes). Empty = unchanged.
 */

if ( ! function_exists( 'unysonplus_color_mode_slug' ) ) :
	function unysonplus_color_mode_slug( $name ) {
		return trim( preg_replace( '/[^a-z0-9]+/', '-', strtolower( (string) $name ) ), '-' );
	}
endif;

if ( ! function_exists( 'unysonplus_color_mode_value' ) ) :
	/** A colour or length a mode may set: no braces, semicolons or tags; '' when empty or unsafe. */
	function unysonplus_color_mode_value( $v ) {
		if ( is_array( $v ) ) { // a compact colour value { predefined, custom }
			$v = function_exists( 'unysonplus_resolve_preset_color' ) ? unysonplus_resolve_preset_color( $v ) : ( $v['custom'] ?? '' );
		}
		$v = trim( (string) $v );
		if ( $v === '' || preg_match( '/[{};<>\\\\]|\/\*|expression\s*\(|url\s*\(/i', $v ) ) {
			return '';
		}
		return substr( $v, 0, 200 );
	}
endif;

if ( ! function_exists( 'unysonplus_color_mode_surfaces' ) ) :
	/** Surface field => the theme / Bootstrap variables it sets. */
	function unysonplus_color_mode_surfaces() {
		return array(
			'bg'          => array( '--color-bg', '--site-bg-color', '--bs-body-bg' ),
			'text'        => array( '--color-text', '--bs-body-color', '--bs-heading-color' ),
			'muted'       => array( '--color-muted', '--bs-secondary-color' ),
			'border'      => array( '--color-border', '--bs-border-color' ),
			'surface'     => array( '--menu-dropdown-bg', '--mm-panel-bg', '--drawer-bg', '--bs-tertiary-bg' ),
			'header_bg'   => array( '--header-bg', '--header-sticky-bg' ),
			'footer_bg'   => array( '--footer-bg' ),
			'footer_text' => array( '--footer-color', '--footer-link-color' ),
		);
	}
endif;

if ( ! function_exists( 'unysonplus_get_color_modes' ) ) :
	/**
	 * The saved modes, cleaned: [ slug => [ 'name', 'vars' => [ '--x' => value ], 'text' => bool, 'bg' => bool,
	 * 'dark' => bool, 'auto_dark' => bool ] ]. Read raw from the store (no option-type round trip), like the palette.
	 */
	function unysonplus_get_color_modes() {
		$raw   = function_exists( 'unysonplus_preset_store_get' ) ? unysonplus_preset_store_get( 'color_modes', array() ) : array();
		$cache = array();
		foreach ( is_array( $raw ) ? $raw : array() as $m ) {
			if ( ! is_array( $m ) || empty( $m['name'] ) ) { continue; }
			$slug = unysonplus_color_mode_slug( $m['name'] );
			if ( $slug === '' || isset( $cache[ $slug ] ) ) { continue; }
			$vars = array();
			// Palette colours: one picker per Color Preset, stored by preset slug.
			foreach ( ( isset( $m['colors'] ) && is_array( $m['colors'] ) ) ? $m['colors'] : array() as $cslug => $cv ) {
				$cslug = unysonplus_color_mode_slug( $cslug );
				$val   = unysonplus_color_mode_value( $cv );
				if ( $cslug !== '' && $val !== '' ) { $vars[ '--color-' . $cslug ] = $val; }
			}
			// Page surfaces.
			$surf = ( isset( $m['surfaces'] ) && is_array( $m['surfaces'] ) ) ? $m['surfaces'] : $m;
			$set  = array();
			foreach ( unysonplus_color_mode_surfaces() as $field => $names ) {
				$val = unysonplus_color_mode_value( isset( $surf[ $field ] ) ? $surf[ $field ] : '' );
				if ( $val === '' ) { continue; }
				$set[ $field ] = true;
				foreach ( $names as $n ) { $vars[ $n ] = $val; }
			}
			// Other variables, one "--name: value" a line (sizes, radii, anything the theme reads from a variable).
			foreach ( preg_split( '/[\r\n]+/', (string) ( isset( $m['vars'] ) ? $m['vars'] : '' ) ) as $line ) {
				if ( ! preg_match( '/^\s*(--[a-zA-Z0-9_-]+)\s*:\s*(.+?)\s*;?\s*$/', $line, $mm ) ) { continue; }
				$val = unysonplus_color_mode_value( $mm[2] );
				if ( $val !== '' ) { $vars[ $mm[1] ] = $val; }
			}
			$cache[ $slug ] = array(
				'name'      => sanitize_text_field( (string) $m['name'] ),
				'vars'      => $vars,
				'text'      => ! empty( $set['text'] ),
				'bg'        => ! empty( $set['bg'] ),
				'dark'      => isset( $m['dark'] ) && ( $m['dark'] === 'yes' || $m['dark'] === true ),
				'auto_dark' => isset( $m['auto_dark'] ) && ( $m['auto_dark'] === 'yes' || $m['auto_dark'] === true ),
			);
		}
		return $cache;
	}
endif;

if ( ! function_exists( 'unysonplus_color_mode_choices' ) ) :
	/** For a select: '' => the default colours, then every saved mode. */
	function unysonplus_color_mode_choices( $default_label = null ) {
		$out = array( '' => null === $default_label ? __( 'Default colours', 'fw' ) : $default_label );
		foreach ( unysonplus_get_color_modes() as $slug => $m ) {
			$out[ $slug ] = $m['name'];
		}
		return $out;
	}
endif;

if ( ! function_exists( 'unysonplus_color_modes_css' ) ) :
	/** The CSS for every mode (appended to the generated preset CSS). */
	function unysonplus_color_modes_css() {
		$css = '';
		foreach ( unysonplus_get_color_modes() as $slug => $m ) {
			if ( empty( $m['vars'] ) ) { continue; }
			$decl = '';
			foreach ( $m['vars'] as $n => $v ) { $decl .= $n . ':' . $v . ';'; }
			$css .= ':root[data-fw-mode="' . $slug . '"],.fw-mode-' . $slug . '{' . $decl . '}';
			// A Section / Div in a mode paints its own text and background (the page's were computed outside it).
			$own = ( $m['text'] ? 'color:var(--color-text);' : '' ) . ( $m['bg'] ? 'background-color:var(--color-bg);' : '' );
			if ( $own !== '' ) { $css .= '.fw-mode-' . $slug . '{' . $own . '}'; }
			if ( $m['dark'] ) {
				// The visitor's toggle (data-bs-theme on <html>); :root:root outranks the theme's fixed dark palette.
				$css .= ':root:root[data-bs-theme="dark"]{' . $decl . '}';
				if ( $m['auto_dark'] ) {
					// No toggle on the page: follow the device setting.
					$css .= '@media (prefers-color-scheme:dark){:root:root:not([data-bs-theme]){' . $decl . '}}';
				}
			}
		}
		return $css;
	}
endif;

if ( ! function_exists( 'unysonplus_color_mode_current' ) ) :
	/** The mode for this request: the page's own, else the site's, else ''. */
	function unysonplus_color_mode_current() {
		$modes = unysonplus_get_color_modes();
		if ( ! $modes ) { return ''; }
		$mode = '';
		if ( is_singular() && function_exists( 'fw_get_db_post_option' ) ) {
			$p = fw_get_db_post_option( get_queried_object_id(), 'color_mode', '' );
			if ( is_string( $p ) && $p !== '' ) { $mode = $p; }
		}
		if ( $mode === '' ) {
			$s = function_exists( 'unysonplus_preset_store_get' ) ? unysonplus_preset_store_get( 'color_mode_site', '' ) : '';
			$mode = is_string( $s ) ? $s : '';
		}
		$mode = unysonplus_color_mode_slug( $mode );
		return isset( $modes[ $mode ] ) ? $mode : '';
	}
endif;

if ( ! function_exists( 'unysonplus_color_mode_html_attr' ) ) :
	/** data-fw-mode on <html> (through language_attributes, which every theme prints there). */
	function unysonplus_color_mode_html_attr( $output ) {
		if ( is_admin() ) { return $output; }
		$mode = unysonplus_color_mode_current();
		return $mode === '' ? $output : $output . ' data-fw-mode="' . esc_attr( $mode ) . '"';
	}
	add_filter( 'language_attributes', 'unysonplus_color_mode_html_attr', 20 );
endif;

if ( ! function_exists( 'unysonplus_color_mode_class' ) ) :
	/** The class a Section / Div adds for its "Colour mode" option ('' when none or unknown). */
	function unysonplus_color_mode_class( $value ) {
		$slug = unysonplus_color_mode_slug( is_string( $value ) ? $value : '' );
		$modes = unysonplus_get_color_modes();
		return ( $slug !== '' && isset( $modes[ $slug ] ) ) ? 'fw-mode-' . $slug : '';
	}
endif;

if ( ! function_exists( 'unysonplus_color_mode_option' ) ) :
	/** The "Colour mode" select for an element's Styling tab, or a page's settings. */
	function unysonplus_color_mode_option( $desc = '', $default_label = '' ) {
		return array(
			'label'   => __( 'Colour mode', 'fw' ),
			'type'    => 'select',
			'value'   => '',
			'choices' => unysonplus_color_mode_choices( $default_label !== '' ? $default_label : __( 'Same as the page', 'fw' ) ),
			'desc'    => $desc !== '' ? $desc : __( 'Show this part in one of the Colour Modes set in Theme Settings → Colors (a dark band on a light page, a second brand). Everything inside follows the mode\'s colours.', 'fw' ),
		);
	}
endif;
