<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }

/**
 * Plugin bridge — writes a hashed `presets-{hash}.css` to wp-content/uploads/unysonplus/
 * and enqueues it under the handle `unysonplus-presets`. The Asset Optimizer
 * extension absorbs the handle into the combined site CSS automatically.
 *
 * Contents: :root CSS variables and utility-class rules derived from the
 * Font Size + Color + Spacing + Button presets (plugin defaults or
 * user-overridden, see presets.php).
 *
 * Mobile auto-scaling: a second :root block under @media (max-width: 767.98px)
 * shrinks every --font-size-* token via the tiered scaler. Utility classes
 * reference the variables and inherit the mobile shrink for free.
 *
 * Fallback: if the uploads dir is not writable, the emit function falls back
 * to the original behaviour of echoing an inline <style id="unysonplus-presets">
 * during wp_head / admin_head.
 */

if ( ! function_exists( 'unysonplus_corner_smoothing_field' ) ) :
	/**
	 * Smooth corners (roadmap 7c): the "Corner smoothing" field every preset with a corner radius carries, next to the
	 * radius. The value is a name, so a preset reads the same in an export and in the Preset Library.
	 */
	function unysonplus_corner_smoothing_field() {
		return array(
			'type'    => 'short-select',
			'label'   => __( 'Corner Smoothing', 'fw' ),
			'value'   => '',
			'choices' => array(
				''         => __( 'Off (round)', 'fw' ),
				'soft'     => __( 'Soft', 'fw' ),
				'squircle' => __( 'Squircle', 'fw' ),
				'strong'   => __( 'Strong', 'fw' ),
			),
			'help'    => __( 'Shapes the rounded corners as one continuous curve (a squircle) instead of a quarter circle, as on app icons. It reshapes the corner radius above, so the corners read a little tighter: raise the radius slightly to keep the same softness. Browsers that cannot draw it keep the plain rounded corner.', 'fw' ),
			'dynamic_content' => false,
		);
	}
endif;

if ( ! function_exists( 'unysonplus_corner_shape_decl' ) ) :
	/**
	 * The CSS declaration for a Corner Smoothing value, or '' for none. corner-shape: superellipse(k) reshapes the
	 * corners border-radius already rounds (k 1 = a quarter circle, 2 = a squircle); a browser without corner-shape
	 * ignores the declaration and keeps the plain radius, so it needs no fallback.
	 *
	 * @param string $smoothing ''|soft|squircle|strong
	 * @param bool   $important Add !important (for preset rules that already carry it on their radius).
	 * @return string
	 */
	function unysonplus_corner_shape_decl( $smoothing, $important = false ) {
		$k = array( 'soft' => '1.5', 'squircle' => '2', 'strong' => '2.5' );
		$smoothing = is_string( $smoothing ) ? $smoothing : '';
		if ( ! isset( $k[ $smoothing ] ) ) {
			return '';
		}
		return 'corner-shape:superellipse(' . $k[ $smoothing ] . ')' . ( $important ? ' !important' : '' );
	}
endif;

if ( ! function_exists( 'unysonplus_text_style_type_decls' ) ) :
	/**
	 * Typography controls (roadmap 7b) for a Text Style: variable-font axes, OpenType features, text decoration and
	 * truncation, as CSS declarations. Every field is optional; a blank one emits nothing, so the element keeps its own.
	 *
	 * @param array $e A Text Style entry (font_sizes row).
	 * @return string[] Declarations without the trailing semicolon.
	 */
	function unysonplus_text_style_type_decls( $e ) {
		$out = array();
		if ( ! is_array( $e ) ) { return $out; }
		$num = function ( $v, $min, $max ) {
			$v = is_array( $v ) ? ( isset( $v['value'] ) ? $v['value'] : '' ) : $v;
			$v = trim( (string) $v );
			if ( $v === '' || ! is_numeric( $v ) ) { return null; }
			return max( $min, min( $max, 0 + $v ) );
		};
		$len = function ( $v, $units ) {
			if ( is_string( $v ) && isset( $v[0] ) && $v[0] === '{' ) { $d = json_decode( $v, true ); if ( is_array( $d ) ) { $v = $d; } }
			if ( is_array( $v ) ) {
				$n = isset( $v['value'] ) ? trim( (string) $v['value'] ) : '';
				if ( $n === '' || ! is_numeric( $n ) ) { return ''; }
				$u = ( isset( $v['unit'] ) && in_array( $v['unit'], $units, true ) ) ? $v['unit'] : $units[0];
				return $n . $u;
			}
			$v = trim( (string) $v );
			return ( $v !== '' && is_numeric( $v ) ) ? $v . $units[0] : '';
		};

		// Variable-font axes. An exact weight (any number 1-1000) beats the Weight select.
		$w = $num( isset( $e['weight_exact'] ) ? $e['weight_exact'] : '', 1, 1000 );
		if ( $w !== null ) { $out[] = 'font-weight:' . $w; }
		$fw = $num( isset( $e['font_width'] ) ? $e['font_width'] : '', 50, 200 );
		if ( $fw !== null ) { $out[] = 'font-stretch:' . $fw . '%'; }
		$slant = $num( isset( $e['slant'] ) ? $e['slant'] : '', -90, 90 );
		$fs    = isset( $e['font_style'] ) ? (string) $e['font_style'] : '';
		if ( $slant !== null && $slant != 0 ) {
			$out[] = 'font-style:oblique ' . $slant . 'deg';
		} elseif ( in_array( $fs, array( 'normal', 'italic' ), true ) ) {
			$out[] = 'font-style:' . $fs;
		}
		$os = isset( $e['optical_size'] ) ? (string) $e['optical_size'] : '';
		if ( in_array( $os, array( 'auto', 'none' ), true ) ) { $out[] = 'font-optical-sizing:' . $os; }

		// OpenType features (checkboxes: a list of keys, or key => true).
		$f  = ( isset( $e['opentype'] ) && is_array( $e['opentype'] ) ) ? $e['opentype'] : array();
		$on = array();
		foreach ( $f as $k => $v ) {
			if ( is_int( $k ) ) { $on[ (string) $v ] = true; } elseif ( $v && $v !== 'false' ) { $on[ (string) $k ] = true; }
		}
		$numeric = array();
		foreach ( array( 'tnum' => 'tabular-nums', 'pnum' => 'proportional-nums', 'onum' => 'oldstyle-nums', 'lnum' => 'lining-nums', 'zero' => 'slashed-zero', 'frac' => 'diagonal-fractions', 'ordn' => 'ordinal' ) as $k => $css ) {
			if ( ! empty( $on[ $k ] ) ) { $numeric[] = $css; }
		}
		if ( $numeric ) { $out[] = 'font-variant-numeric:' . implode( ' ', $numeric ); }
		if ( ! empty( $on['c2sc'] ) ) { $out[] = 'font-variant-caps:all-small-caps'; }
		elseif ( ! empty( $on['smcp'] ) ) { $out[] = 'font-variant-caps:small-caps'; }
		$lig = array();
		if ( ! empty( $on['noliga'] ) ) { $lig[] = 'no-common-ligatures'; }
		if ( ! empty( $on['dlig'] ) ) { $lig[] = 'discretionary-ligatures'; }
		if ( $lig ) { $out[] = 'font-variant-ligatures:' . implode( ' ', $lig ); }
		$ss = array();
		foreach ( array( 'ss01', 'ss02', 'ss03', 'ss04', 'ss05', 'swsh', 'salt' ) as $k ) {
			if ( ! empty( $on[ $k ] ) ) { $ss[] = '"' . $k . '" 1'; }
		}
		if ( $ss ) { $out[] = 'font-feature-settings:' . implode( ',', $ss ); }

		// Text decoration.
		$line = isset( $e['decoration_line'] ) ? (string) $e['decoration_line'] : '';
		if ( in_array( $line, array( 'none', 'underline', 'overline', 'line-through' ), true ) ) { $out[] = 'text-decoration-line:' . $line; }
		$ds = isset( $e['decoration_style'] ) ? (string) $e['decoration_style'] : '';
		if ( in_array( $ds, array( 'solid', 'double', 'dotted', 'dashed', 'wavy' ), true ) ) { $out[] = 'text-decoration-style:' . $ds; }
		if ( ! empty( $e['decoration_color'] ) ) {
			$c = function_exists( 'unysonplus_preset_color_to_css' )
				? unysonplus_preset_color_to_css( $e['decoration_color'] )
				: ( is_array( $e['decoration_color'] ) ? ( isset( $e['decoration_color']['custom'] ) ? $e['decoration_color']['custom'] : '' ) : (string) $e['decoration_color'] );
			$c = trim( (string) $c );
			if ( $c !== '' && preg_match( '/^[#a-z0-9(),.%\s\-]+$/i', $c ) ) { $out[] = 'text-decoration-color:' . $c; }
		}
		$th = $len( isset( $e['decoration_thickness'] ) ? $e['decoration_thickness'] : '', array( 'px', 'em' ) );
		if ( $th !== '' ) { $out[] = 'text-decoration-thickness:' . $th; }
		$uo = $len( isset( $e['underline_offset'] ) ? $e['underline_offset'] : '', array( 'px', 'em' ) );
		if ( $uo !== '' ) { $out[] = 'text-underline-offset:' . $uo; }

		// Truncation: one line with an ellipsis, or clamp to N lines.
		$tr = isset( $e['truncate'] ) ? (string) $e['truncate'] : '';
		if ( $tr === '1' ) {
			$out[] = 'overflow:hidden';
			$out[] = 'white-space:nowrap';
			$out[] = 'text-overflow:ellipsis';
		} elseif ( in_array( $tr, array( '2', '3', '4', '5', '6' ), true ) ) {
			$out[] = 'display:-webkit-box';
			$out[] = '-webkit-box-orient:vertical';
			$out[] = '-webkit-line-clamp:' . $tr;
			$out[] = 'line-clamp:' . $tr;
			$out[] = 'overflow:hidden';
		}
		return $out;
	}
endif;

if ( ! function_exists( 'unysonplus_text_style_is_set' ) ) :
	/** True when a Text Style sets ANY property, so it is offered in the Text Style dropdown. */
	function unysonplus_text_style_is_set( $e ) {
		if ( ! is_array( $e ) ) { return false; }
		$filled = function ( $v ) {
			if ( is_array( $v ) ) {
				if ( array_key_exists( 'value', $v ) ) { return trim( (string) $v['value'] ) !== ''; }
				return ! empty( array_filter( $v, function ( $x ) { return ! is_array( $x ) && trim( (string) $x ) !== ''; } ) );
			}
			return trim( (string) $v ) !== '';
		};
		foreach ( array( 'size', 'weight', 'line_height', 'letter_spacing', 'transform', 'color' ) as $k ) {
			if ( isset( $e[ $k ] ) && $filled( $e[ $k ] ) ) { return true; }
		}
		return ! empty( unysonplus_text_style_type_decls( $e ) );
	}
endif;

if ( ! function_exists( 'unysonplus_p3_color' ) ) :
	/**
	 * Wide-gamut colour (roadmap 7d): the Display P3 version of a Color Preset for screens that can show it.
	 * $mode: 'vivid' keeps the colour's lightness and hue (OKLCH) and raises its chroma to the edge of the P3 gamut;
	 * 'subtle' goes half way there; 'custom' validates $custom (a color(display-p3 r g b) or oklch(L C H) value).
	 * Near-greys (chroma under 0.02) are left alone. Returns '' when there is nothing to add.
	 *
	 * @param string $hex    The preset's sRGB colour (#rgb / #rrggbb).
	 * @param string $mode   '' | 'subtle' | 'vivid' | 'custom'
	 * @param string $custom The custom value for 'custom'.
	 * @return string A CSS colour, or ''.
	 */
	function unysonplus_p3_color( $hex, $mode, $custom = '' ) {
		if ( 'custom' === $mode ) {
			$c = strtolower( trim( (string) $custom ) );
			if ( preg_match( '/^color\(\s*display-p3\s+[0-9.]+%?\s+[0-9.]+%?\s+[0-9.]+%?(\s*\/\s*[0-9.]+%?)?\s*\)$/', $c )
				|| preg_match( '/^oklch\(\s*[0-9.]+%?\s+[0-9.]+%?\s+[0-9.]+(deg)?(\s*\/\s*[0-9.]+%?)?\s*\)$/', $c ) ) {
				return preg_replace( '/\s+/', ' ', $c );
			}
			return '';
		}
		if ( 'vivid' !== $mode && 'subtle' !== $mode ) { return ''; }
		$h = ltrim( trim( (string) $hex ), '#' );
		if ( strlen( $h ) === 3 ) { $h = $h[0] . $h[0] . $h[1] . $h[1] . $h[2] . $h[2]; }
		if ( ! preg_match( '/^[0-9a-f]{6}$/i', $h ) ) { return ''; }
		$lin = function ( $c ) { $c /= 255; return $c <= 0.04045 ? $c / 12.92 : pow( ( $c + 0.055 ) / 1.055, 2.4 ); };
		$r = $lin( hexdec( substr( $h, 0, 2 ) ) ); $g = $lin( hexdec( substr( $h, 2, 2 ) ) ); $b = $lin( hexdec( substr( $h, 4, 2 ) ) );
		// linear sRGB -> OKLab -> OKLCH
		$cb = function ( $x ) { return $x < 0 ? -pow( -$x, 1 / 3 ) : pow( $x, 1 / 3 ); };
		$l_ = $cb( 0.4122214708 * $r + 0.5363325363 * $g + 0.0514459929 * $b );
		$m_ = $cb( 0.2119034982 * $r + 0.6806995451 * $g + 0.1073969566 * $b );
		$s_ = $cb( 0.0883024619 * $r + 0.2817188376 * $g + 0.6299787005 * $b );
		$L  = 0.2104542553 * $l_ + 0.7936177850 * $m_ - 0.0040720468 * $s_;
		$A  = 1.9779984951 * $l_ - 2.4285922050 * $m_ + 0.4505937099 * $s_;
		$B  = 0.0259040371 * $l_ + 0.7827717662 * $m_ - 0.8086757660 * $s_;
		$C0 = sqrt( $A * $A + $B * $B );
		if ( $C0 < 0.02 ) { return ''; }
		$H = atan2( $B, $A );
		// OKLCH -> linear Display P3 (via linear sRGB).
		$p3 = function ( $C ) use ( $L, $H ) {
			$a = $C * cos( $H ); $b = $C * sin( $H );
			$l = pow( $L + 0.3963377774 * $a + 0.2158037573 * $b, 3 );
			$m = pow( $L - 0.1055613458 * $a - 0.0638541728 * $b, 3 );
			$s = pow( $L - 0.0894841775 * $a - 1.2914855480 * $b, 3 );
			$R = 4.0767416621 * $l - 3.3077115913 * $m + 0.2309699292 * $s;
			$G = -1.2684380046 * $l + 2.6097574011 * $m - 0.3413193965 * $s;
			$Bb = -0.0041960863 * $l - 0.7034186147 * $m + 1.7076147010 * $s;
			return array(
				0.8224621 * $R + 0.1775380 * $G,
				0.0331941 * $R + 0.9668058 * $G,
				0.0170827 * $R + 0.0723974 * $G + 0.9105199 * $Bb,
			);
		};
		$inside = function ( $v ) { foreach ( $v as $x ) { if ( $x < -0.000001 || $x > 1.000001 ) { return false; } } return true; };
		$lo = $C0; $hi = 0.5;
		for ( $i = 0; $i < 32; $i++ ) { $mid = ( $lo + $hi ) / 2; if ( $inside( $p3( $mid ) ) ) { $lo = $mid; } else { $hi = $mid; } }
		$C = 'vivid' === $mode ? $lo : $C0 + ( $lo - $C0 ) / 2;
		$enc = function ( $x ) { $x = max( 0, min( 1, $x ) ); return $x <= 0.0031308 ? 12.92 * $x : 1.055 * pow( $x, 1 / 2.4 ) - 0.055; };
		$v = $p3( $C );
		return sprintf( 'color(display-p3 %s %s %s)', round( $enc( $v[0] ), 4 ), round( $enc( $v[1] ), 4 ), round( $enc( $v[2] ), 4 ) );
	}
endif;

if ( ! function_exists( 'unysonplus_scope_preset_css' ) ) :
	/**
	 * Resolves a preset's selector tokens and scopes any rule that would otherwise be global.
	 *
	 * Saved preset / hover-animation CSS is written against {{SELECTOR}} ({{BTN}} is the legacy
	 * alias). A token in another case or spacing ({{ selector }}), a Sass-style `&:hover`, or a
	 * hand-written `:hover { … }` used to reach the sheet as a BARE `:hover` rule, which matches
	 * <html> and <body>: every page, wp-admin included, lifted, scaled and animated on hover.
	 * Here every token variant resolves to $scope, and every selector that starts with `:` or `&`
	 * is prefixed with it. @media / @supports blocks are walked; @keyframes are left as they are.
	 *
	 * @param string $css   The saved CSS.
	 * @param string $scope The preset's selector, e.g. `.btnfx-c-lift`.
	 * @param array  $extra Further token => value pairs, e.g. array( '{{ANIM}}' => 'btnfxc-lift' ).
	 * @return string
	 */
	function unysonplus_scope_preset_css( $css, $scope, $extra = array() ) {
		$css = preg_replace( '/\{\{\s*(SELECTOR|BTN)\s*\}\}/i', $scope, (string) $css );
		foreach ( $extra as $token => $value ) {
			$name = trim( $token, '{} ' );
			$css  = preg_replace( '/\{\{\s*' . preg_quote( $name, '/' ) . '\s*\}\}/i', $value, $css );
		}

		$out   = '';
		$buf   = '';
		$stack = array(); // one entry per open block: 'rule' | 'group' (@media, @supports) | 'raw' (@keyframes …)
		$len   = strlen( $css );
		for ( $i = 0; $i < $len; $i++ ) {
			$ch = $css[ $i ];
			if ( '{' === $ch ) {
				$parent = $stack ? end( $stack ) : 'group';
				$head   = trim( $buf );
				if ( 'group' !== $parent ) {
					$stack[] = 'raw';
				} elseif ( '' !== $head && '@' === $head[0] ) {
					$stack[] = preg_match( '/^@(media|supports|layer|container)\b/i', $head ) ? 'group' : 'raw';
				} else {
					$parts = array();
					foreach ( explode( ',', $head ) as $sel ) {
						$sel = trim( $sel );
						if ( '' === $sel || '&' === $sel ) {
							$sel = $scope;
						} elseif ( '&' === $sel[0] ) {
							$sel = $scope . ltrim( substr( $sel, 1 ) );
						} elseif ( ':' === $sel[0] ) {
							$sel = $scope . $sel;
						}
						$parts[] = $sel;
					}
					$buf     = implode( ', ', $parts );
					$stack[] = 'rule';
				}
				$out .= $buf . '{';
				$buf  = '';
			} elseif ( '}' === $ch ) {
				$out .= $buf . '}';
				$buf  = '';
				array_pop( $stack );
			} else {
				$buf .= $ch;
			}
		}
		return $out . $buf;
	}
endif;

if ( ! function_exists( 'unysonplus_build_presets_css_string' ) ) :
	/**
	 * Builds the preset CSS as a string (no echo, no file write).
	 *
	 * @param bool $pretty When true emits indented/multi-line CSS. Defaults to WP_DEBUG.
	 * @return string CSS body without the surrounding <style> tag. Empty string if no presets.
	 */
	function unysonplus_build_presets_css_string( $pretty = null ) {
		if ( $pretty === null ) {
			$pretty = defined( 'WP_DEBUG' ) && WP_DEBUG;
		}
		$font_sizes    = function_exists( 'unysonplus_get_font_size_presets' ) ? unysonplus_get_font_size_presets() : array();
		$color_presets = function_exists( 'unysonplus_get_color_presets' )     ? unysonplus_get_color_presets()     : array();

		$tokens        = array();
		$utility_rules = array();

		// --- Text Styles (font-size scale + optional weight / line-height /
		// letter-spacing / text-transform). Each property is OPT-IN: a style emits
		// only the props that are filled in, scoped to its own class, so any blank
		// prop INHERITS from the element's tag token (a blank weight ≠ thin). Size
		// still keeps a --font-size-{slug} token (+ !important) so it also feeds
		// mobile scaling and beats Bootstrap / component utilities.
		// (Stored under the legacy `font_sizes` key — a size-only Text Style.) ---
		$text_style_extra_css = ''; // freeform per-Text-Style Custom CSS, folded into $button_extra_css below
		// Resolve a Text Style length value (Size / Letter-spacing) that may be a unit-input { value, unit },
		// a JSON string of the same, a legacy bare number, or an already-typed length. $legacy_unit is the
		// unit assumed for a bare legacy number ('px' for Size, 'em' for tracking).
		$ts_len = function ( $v, $legacy_unit = 'px' ) {
			if ( is_string( $v ) ) {
				$t = trim( $v );
				if ( isset( $t[0] ) && $t[0] === '{' ) { $d = json_decode( $t, true ); if ( is_array( $d ) ) { $v = $d; } }
			}
			if ( is_array( $v ) ) {
				$n = isset( $v['value'] ) ? trim( (string) $v['value'] ) : '';
				if ( $n === '' ) { return ''; }
				return $n . ( isset( $v['unit'] ) && $v['unit'] !== '' ? (string) $v['unit'] : $legacy_unit );
			}
			$v = trim( (string) $v );
			if ( $v === '' ) { return ''; }
			return is_numeric( $v ) ? $v . $legacy_unit : preg_replace( '/[^0-9a-z.%\-]/i', '', $v );
		};
		if ( is_array( $font_sizes ) ) {
			foreach ( $font_sizes as $entry ) {
				// Resolve the target selector: an explicit class (e.g. Bootstrap
				// `display-1`) or a `.font-{slug}` derived from the style name.
				if ( ! empty( $entry['class'] ) ) {
					$class_literal = preg_replace( '/[^a-zA-Z0-9_-]/', '', trim( $entry['class'] ) );
					if ( $class_literal === '' ) { continue; }
					$slug     = strtolower( $class_literal );
					$selector = '.' . $class_literal;
				} elseif ( ! empty( $entry['name'] ) ) {
					$slug = trim( preg_replace( '/[^a-z0-9]+/', '-', strtolower( $entry['name'] ) ), '-' );
					if ( $slug === '' ) { continue; }
					$selector = ".font-{$slug}";
				} else {
					continue;
				}

				$decls = array();

				// Size — token + !important (also feeds mobile scaling). Now a unit-input { value, unit }
				// (px/rem/em); a legacy bare number is still read as px.
				if ( isset( $entry['size'] ) ) {
					$size_value = $ts_len( $entry['size'], 'px' );
					if ( $size_value !== '' ) {
						$var_name            = "--font-size-{$slug}";
						$tokens[ $var_name ] = $size_value;
						$decls[]             = "font-size:var({$var_name}) !important";
					}
				}
				// Weight — numeric. No !important needed: `:root .{class}` (0,2,0)
				// already outranks Bootstrap's .display-N (0,1,0) and the tag-token
				// weight override (hN.heading-title = 0,1,1), while element Custom CSS
				// can still win. Blank ⇒ not emitted ⇒ inherits the tag weight.
				if ( ! empty( $entry['weight'] ) && is_numeric( $entry['weight'] ) ) {
					$decls[] = 'font-weight:' . (int) $entry['weight'];
				}
				// Line-height — unitless number or an explicit length/percentage.
				if ( isset( $entry['line_height'] ) && trim( (string) $entry['line_height'] ) !== '' ) {
					$decls[] = 'line-height:' . preg_replace( '/[^0-9a-z.%\-]/i', '', trim( (string) $entry['line_height'] ) );
				}
				// Letter-spacing — now a unit-input { value, unit } (em/px/rem); a legacy bare number is read
				// as em (tracking). unysonplus_css_length would assume px, so resolve via $ts_len with an em legacy.
				if ( isset( $entry['letter_spacing'] ) ) {
					$ls = $ts_len( $entry['letter_spacing'], 'em' );
					if ( $ls !== '' ) { $decls[] = 'letter-spacing:' . $ls; }
				}
				// Text-transform — whitelisted keyword.
				if ( ! empty( $entry['transform'] ) && in_array( $entry['transform'], array( 'none', 'uppercase', 'lowercase', 'capitalize' ), true ) ) {
					$decls[] = 'text-transform:' . $entry['transform'];
				}
				// Colour — a compact preset value ({ predefined slug → var(--color-*), or custom hex/rgba }) or a
				// raw string. NOT !important (unlike size/weight): the `:root .{class}` selector (0,2,0) already
				// outranks Bootstrap + tag/utility colour defaults, so the preset colour applies by default — but
				// a PER-ELEMENT explicit colour (an inline `style="color:…"`, e.g. a light heading on a dark
				// section) MUST win. `!important` here forced every element on the preset to the preset colour,
				// overriding light-on-dark text; a size preset should size, not dictate colour over an override.
				if ( ! empty( $entry['color'] ) ) {
					$col_css = function_exists( 'unysonplus_preset_color_to_css' )
						? unysonplus_preset_color_to_css( $entry['color'] )
						: ( is_array( $entry['color'] ) ? ( $entry['color']['custom'] ?? '' ) : (string) $entry['color'] );
					$col_css = trim( (string) $col_css );
					if ( $col_css !== '' ) { $decls[] = 'color:' . $col_css; }
				}
				// Typography controls (7b): variable-font axes, OpenType features, decoration, truncation.
				$decls = array_merge( $decls, unysonplus_text_style_type_decls( $entry ) );

				if ( ! empty( $decls ) ) {
					$utility_rules[ ":root {$selector}" ] = implode( ';', $decls ) . ';';
				}

				// Custom CSS — freeform escape hatch for anything the fields don't cover. `selector` (or the
				// button-style `{{SELECTOR}}`) → the style's real selector; a bare declaration block (no braces)
				// is wrapped in the style's rule. Emitted into the raw sink so full rules / pseudo-states work.
				if ( ! empty( $entry['custom_css'] ) ) {
					$ccss = trim( (string) $entry['custom_css'] );
					if ( $ccss !== '' ) {
						if ( strpos( $ccss, '{' ) === false ) {
							$text_style_extra_css .= "\n{$selector}{" . rtrim( $ccss, "; \t\n\r" ) . ";}";
						} else {
							$text_style_extra_css .= "\n" . unysonplus_scope_preset_css( str_replace( 'selector', '{{SELECTOR}}', $ccss ), $selector );
						}
					}
				}
			}
		}

		// --- Color presets ---
		$color_slug_to_hex = array();
		$p3_tokens         = array(); // wide-gamut (7d): --color-{slug} for P3 screens, emitted in its own @media block
		if ( is_array( $color_presets ) ) {
			foreach ( $color_presets as $entry ) {
				if ( empty( $entry['color'] ) || empty( $entry['name'] ) ) { continue; }
				$slug = trim( preg_replace( '/[^a-z0-9]+/', '-', strtolower( $entry['name'] ) ), '-' );
				if ( $slug === '' ) { continue; }

				$hex = function_exists( 'sanitize_hex_color' ) ? sanitize_hex_color( $entry['color'] ) : $entry['color'];
				if ( empty( $hex ) ) { $hex = $entry['color']; }

				$tokens[ "--color-{$slug}" ] = $hex;
				// Specificity boost (`:root`) + !important so preset utilities
				// reliably override Bootstrap utilities and component CSS.
				$utility_rules[ ":root .text-{$slug}" ] = "color:var(--color-{$slug}) !important;";
				$utility_rules[ ":root .bg-{$slug}" ]   = "background-color:var(--color-{$slug}) !important;";

				$color_slug_to_hex[ $slug ] = $hex;

				// Wide-gamut colour (7d): a Display P3 version for screens that can show it; the hex stays everywhere else.
				$p3 = unysonplus_p3_color( $hex, isset( $entry['wide_gamut'] ) ? (string) $entry['wide_gamut'] : '', isset( $entry['p3'] ) ? (string) $entry['p3'] : '' );
				if ( $p3 !== '' ) { $p3_tokens[ "--color-{$slug}" ] = $p3; }
			}
		}

		// --- Button color presets -> .btn-{id} + .btn-outline-{id} rules ---
		// Each saved entry's color fields hold Color Preset slugs (Phase 5.1+).
		// Resolver below also accepts raw hex (`#…`) for back-compat during the
		// hex→slug migration window. Hover fields fall back to the normal value
		// when empty.
		//
		// CASCADE: button preset rules carry NO `!important` and use a plain
		// `.btn-primary` selector (specificity 0,1,0). They win by SPECIFICITY,
		// not load order: the button extension's stock `.btn-*` colour skins are
		// wrapped in `:where()` (specificity 0) in its base stylesheet, so a
		// preset — and equally a child theme's own plain `.btn-primary { … }` —
		// always beats them regardless of which file the browser loads first.
		// This is deliberately order-independent: when the Asset Optimizer isn't
		// combining CSS, the raw enqueue order can put the presets file BEFORE the
		// button base, and a plain (non-:where) stock skin would then revert
		// buttons to Bootstrap blue/grey. `:where()` removes that hazard with no
		// `!important` arms race (which would otherwise make presets
		// un-overridable by child themes, defeating a parent/child setup).
		$button_presets = function_exists( 'unysonplus_get_button_color_presets' )
			? unysonplus_get_button_color_presets()
			: array();
		// Compact color picker shape: { predefined: slug|class, custom: hex }. The logic now
		// lives in unysonplus_resolve_preset_color() (presets/color-presets.php) so the CSS
		// pipeline and anything else that has to turn a saved colour value into a literal
		// colour — e.g. the block style variations published from the Section Styles — share
		// ONE implementation and cannot drift apart. Kept as a closure so the call sites below
		// are untouched.
		// Palette colours come out as var(--color-{slug}, #hex) so preset-styled buttons, boxes, tables and section
		// styles follow a Colour Mode (8d); identical rendering when no mode applies.
		$resolve_btn_color = function ( $v ) {
			if ( function_exists( 'unysonplus_resolve_preset_color_css' ) ) { return unysonplus_resolve_preset_color_css( $v ); }
			return function_exists( 'unysonplus_resolve_preset_color' ) ? unysonplus_resolve_preset_color( $v ) : '';
		};
		$button_extra_css = $text_style_extra_css; // freeform per-preset custom CSS (seeded with Text Style Custom CSS), appended at assembly

		// numeric -> px; pass other CSS units through untouched.
		$len = function ( $v ) {
			$v = trim( (string) $v );
			if ( $v === '' ) { return ''; }
			return preg_match( '/^-?[0-9.]+$/', $v ) ? $v . 'px' : $v;
		};

		// Typography-v2 value -> declarations. Preset typography is IDENTITY only
		// (family / weight / letter-spacing / style). font-size + line-height are
		// the SIZE axis (.btn-{slug}); they are intentionally not emitted here so
		// the two axes stay orthogonal even for presets saved before the split.
		$font_decls = function ( $f ) use ( $len ) {
			$d = array();
			if ( ! is_array( $f ) ) { return $d; }
			if ( ! empty( $f['family'] ) )                              { $d[] = 'font-family:' . $f['family']; }
			if ( ! empty( $f['weight'] ) )                             { $d[] = 'font-weight:' . $f['weight']; }
			if ( isset( $f['letter-spacing'] ) && $f['letter-spacing'] !== '' ) { $d[] = 'letter-spacing:' . $len( (string) $f['letter-spacing'] ); }
			if ( ! empty( $f['style'] ) && $f['style'] !== 'normal' )  { $d[] = 'font-style:' . $f['style']; }
			return $d;
		};

		// One interaction state -> declarations.
		// SKIN only: colors / border (color, style, width) / box-shadow.
		// Dimensional props (padding, font-size, border-radius) live on the SIZE
		// axis (.btn-{slug}), so they are intentionally NOT emitted here.
		$state_decls = function ( $st ) use ( $resolve_btn_color, $len ) {
			$d = array();
			if ( ! is_array( $st ) ) { return $d; }

			$text = $resolve_btn_color( isset( $st['text_color'] )   ? $st['text_color']   : '' );
			$bg   = $resolve_btn_color( isset( $st['bg_color'] )     ? $st['bg_color']     : '' );
			$bdr  = $resolve_btn_color( isset( $st['border_color'] ) ? $st['border_color'] : '' );
			$tt   = isset( $st['text_transform'] ) ? trim( (string) $st['text_transform'] ) : '';
			$bs   = isset( $st['border_style'] )   ? (string) $st['border_style']           : '';
			// border-width is a unit-input value { value, unit } (legacy: string).
			$bw   = ( isset( $st['border_width'] ) && class_exists( 'FW_Option_Type_Unit_Input' ) )
				? FW_Option_Type_Unit_Input::to_string( $st['border_width'] )
				: ( isset( $st['border_width'] ) && ! is_array( $st['border_width'] ) ? (string) $st['border_width'] : '' );

			if ( $text !== '' ) { $d[] = "color:{$text}"; }
			// The fill colour is published as a property as well, so a LAYERED background can follow the picker:
			// a gradient-border button paints its inner fill as a background-image layer that sits ON TOP of
			// background-color, which made the Background Color control look dead.
			if ( $bg !== '' )   { $d[] = "background-color:{$bg}"; $d[] = "--btn-bg:{$bg}"; }
			// Optional gradient layers OVER the solid color (background-image), so the
			// resolved bg_color above remains a fallback. Empty value emits nothing.
			if ( isset( $st['gradient'] ) && class_exists( 'FW_Option_Type_Gradient_V2' ) ) {
				$grad = FW_Option_Type_Gradient_V2::to_css( $st['gradient'] );
				if ( $grad !== '' ) {
					$d[] = "background-image:{$grad}";
					// A gradient with NO solid fill: the real background-color is transparent. Say so, or the
					// button base's zero-specificity `:where(.btn-primary){background-color:#0d6efd}` fallback
					// shows through a translucent gradient as a blue tint.
					if ( $bg === '' ) { $d[] = 'background-color:transparent'; }
				}
			}
			if ( $tt !== '' )   { $d[] = "text-transform:{$tt}"; }

			if ( $bs !== '' && $bs !== 'none' ) {
				$d[] = "border-style:{$bs}";
				$w = $len( $bw );
				if ( $w !== '' )   { $d[] = "border-width:{$w}"; }
				// A gradient-border button keeps `border-color: transparent` so its ring shows through the edge;
				// hardcoding that disabled the Border Color control, so the colour is published as a property too.
				if ( $bdr !== '' ) { $d[] = "border-color:{$bdr}"; $d[] = "--btn-border:{$bdr}"; }
			} elseif ( $bs === 'none' ) {
				$d[] = 'border:0';
			} else {
				if ( $bw !== '' )  { $d[] = 'border-width:' . $len( $bw ); }
				// A gradient-border button keeps `border-color: transparent` so its ring shows through the edge;
				// hardcoding that disabled the Border Color control, so the colour is published as a property too.
				if ( $bdr !== '' ) { $d[] = "border-color:{$bdr}"; $d[] = "--btn-border:{$bdr}"; }
			}

			if ( class_exists( 'FW_Option_Type_Box_Shadow' ) && isset( $st['box_shadow'] ) ) {
				$sh = FW_Option_Type_Box_Shadow::to_css( $st['box_shadow'] );
				if ( $sh !== '' ) { $d[] = "box-shadow:{$sh}"; }
			}

			return $d;
		};

		// id => readable css slug (preset name → .btn-primary, etc.).
		$btn_slug_map = function_exists( 'unysonplus_button_preset_slug_map' )
			? unysonplus_button_preset_slug_map()
			: array();

		if ( is_array( $button_presets ) ) {
			foreach ( $button_presets as $bp ) {
				if ( ! is_array( $bp ) || empty( $bp['id'] ) ) { continue; }
				$id = preg_replace( '/[^a-zA-Z0-9_-]/', '', (string) $bp['id'] );
				if ( $id === '' ) { continue; }

				// Name-based class slug (falls back to the id when unmapped).
				$slug = isset( $btn_slug_map[ $id ] ) ? $btn_slug_map[ $id ] : $id;

				// Migrate legacy flat presets (normal_*/hover_* keys) to states.
				if ( ! isset( $bp['states'] ) && class_exists( 'FW_Option_Type_Button_Presets' ) ) {
					$bp = FW_Option_Type_Button_Presets::maybe_migrate_flat( $bp );
				}
				$states = isset( $bp['states'] ) && is_array( $bp['states'] ) ? $bp['states'] : array();
				$def    = isset( $states['default'] ) && is_array( $states['default'] ) ? $states['default'] : array();

				$transition = isset( $bp['transition'] ) ? trim( (string) $bp['transition'] ) : '';
				$font       = isset( $bp['font'] ) ? $bp['font'] : array();

				/* ---- base: .btn-{slug} (font + transition + default state) ---- */
				$base = $font_decls( $font );
				if ( $transition !== '' ) {
					$tv = preg_match( '/^[0-9.]+$/', $transition ) ? $transition . 'ms' : $transition;
					$base[] = "transition:all {$tv} ease";
				}
				$base = array_merge( $base, $state_decls( $def ) );
				// The preset selector is DOUBLED (`.btn-x.btn-x`, specificity 0,2,0): the shortcodes' static `.btn` skin
				// (font-weight:400, the grey hairline) loads after the generated tokens and, at equal specificity, its
				// order won — a preset's 700 weight rendered 400 (a finding filed on three converted sites).
				$ps = ".btn-{$slug}.btn-{$slug}";
				if ( $base ) { $utility_rules[ $ps ] = implode( ';', $base ) . ';'; }

				/* ---- interaction states (diffs) ---- */
				$state_sel = array(
					'hover'    => "{$ps}:hover",
					'active'   => "{$ps}:active",
					'focus'    => "{$ps}:focus",
					'disabled' => "{$ps}:disabled,{$ps}.disabled",
				);
				foreach ( $state_sel as $state => $sel ) {
					$sv = isset( $states[ $state ] ) ? $states[ $state ] : array();
					$decls = $state_decls( $sv );
					if ( $decls ) { $utility_rules[ $sel ] = implode( ';', $decls ) . ';'; }
				}

				/* ---- outline variant (text+border take the default bg; bg transparent) ---- */
				$nb = $resolve_btn_color( isset( $def['bg_color'] ) ? $def['bg_color'] : '' );
				$nt = $resolve_btn_color( isset( $def['text_color'] ) ? $def['text_color'] : '' );
				if ( $nb !== '' ) {
					$utility_rules[ ".btn-outline-{$slug}" ] = "color:{$nb};background-color:transparent;border-color:{$nb};";
					$op = array();
					if ( $nt !== '' ) { $op[] = "color:{$nt}"; }
					$op[] = "background-color:{$nb}";
					$op[] = "border-color:{$nb}";
					$utility_rules[ ".btn-outline-{$slug}:hover" ] = implode( ';', $op ) . ';';
				}

				/* ---- freeform custom CSS ---- */
				$custom_css = isset( $bp['custom_css'] ) ? (string) $bp['custom_css'] : '';
				if ( trim( $custom_css ) !== '' ) {
					$custom_css = preg_replace( '#</?(style|script)[^>]*>#i', '', $custom_css );
					$custom_css = str_replace( array( '<', '>' ), '', $custom_css );
					$button_extra_css .= "\n" . unysonplus_scope_preset_css( $custom_css, $ps );
				}
			}
		}

		// --- Button size presets -> .btn-{slug} typography/box rules ---
		// Each saved entry's `slug` becomes the CSS class suffix. Like the color
		// presets above, these carry NO `!important` — they beat the button
		// extension's stock .btn-sm/.btn-lg on source order (presets enqueue
		// after the extension base CSS) while staying overridable by the theme /
		// child theme (which enqueue after the presets).
		$button_sizes = function_exists( 'unysonplus_get_button_size_presets' )
			? unysonplus_get_button_size_presets()
			: array();
		if ( is_array( $button_sizes ) ) {
			// A size value may be a unit-input array { value, unit } (current),
			// a 4-side padding array { top,right,bottom,left } (legacy padding),
			// or a plain string (legacy font_size/radius). Resolve any of them.
			$size_len = function ( $v ) {
				if ( is_array( $v ) && class_exists( 'FW_Option_Type_Unit_Input' ) ) {
					return FW_Option_Type_Unit_Input::to_string( $v );
				}
				return is_array( $v ) ? '' : trim( (string) $v );
			};

			foreach ( $button_sizes as $bs ) {
				if ( ! is_array( $bs ) || empty( $bs['slug'] ) ) { continue; }
				$slug = preg_replace( '/[^a-zA-Z0-9_-]/', '', (string) $bs['slug'] );
				if ( $slug === '' ) { continue; }

				$parts = array();

				$fs = $size_len( $bs['font_size'] ?? '' );
				if ( $fs !== '' ) { $parts[] = "font-size:{$fs}"; }

				if ( ! empty( $bs['line_height'] ) ) { $parts[] = "line-height:{$bs['line_height']}"; }

				// Padding: new shape is padding_y / padding_x; legacy is a 4-side
				// padding{top,right,bottom,left} array.
				$py = $size_len( $bs['padding_y'] ?? '' );
				$px = $size_len( $bs['padding_x'] ?? '' );
				if ( $py !== '' || $px !== '' ) {
					$parts[] = 'padding:' . ( $py !== '' ? $py : '0' ) . ' ' . ( $px !== '' ? $px : '0' );
				} elseif ( is_array( $bs['padding'] ?? null )
				     && isset( $bs['padding']['top'], $bs['padding']['right'], $bs['padding']['bottom'], $bs['padding']['left'] )
				     && ( $bs['padding']['top'] !== '' || $bs['padding']['right'] !== '' || $bs['padding']['bottom'] !== '' || $bs['padding']['left'] !== '' ) ) {
					$parts[] = "padding:{$bs['padding']['top']} {$bs['padding']['right']} {$bs['padding']['bottom']} {$bs['padding']['left']}";
				}

				$rad = $size_len( $bs['border_radius'] ?? '' );
				if ( $rad !== '' ) { $parts[] = "border-radius:{$rad}"; }
				$cs = unysonplus_corner_shape_decl( $bs['corner_smoothing'] ?? '' );
				if ( $cs !== '' ) { $parts[] = $cs; }

				$min_w = $size_len( $bs['min_width'] ?? '' );
				if ( $min_w !== '' ) { $parts[] = "min-width:{$min_w}"; }

				$max_w = $size_len( $bs['max_width'] ?? '' );
				if ( $max_w !== '' ) { $parts[] = "max-width:{$max_w}"; }

				// MIN HEIGHT — a FIXED button height (a source `h-11` = 44px), which the source sizes by height
				// + flex-centring rather than vertical padding. Centre the content to that height so the button
				// matches the source exactly (no padding-Y guesswork). Flex is added only when a height is set.
				$min_h = $size_len( $bs['min_height'] ?? '' );
				if ( $min_h !== '' ) { $parts[] = "min-height:{$min_h}"; $parts[] = 'display:inline-flex'; $parts[] = 'align-items:center'; $parts[] = 'justify-content:center'; }

				if ( ! empty( $parts ) ) {
					$utility_rules[ ".btn-{$slug}" ] = implode( ';', $parts ) . ';';
				}
				// The base `.btn{display:inline-block}` is a single class at the SAME specificity as `.btn-{slug}` and
				// loads after the presets CSS, so it silently beat the inline-flex above — the label sat at the TOP of
				// the min-height box. `.btn.btn-{slug}` (two classes) wins regardless of load order.
				if ( $min_h !== '' ) {
					$utility_rules[ ".btn.btn-{$slug}" ] = 'display:inline-flex;align-items:center;justify-content:center;';
				}
			}
		}

		// --- Column border presets -> .boxp-{slug} + .boxp-{slug}:hover rules ---
		// Each saved preset is a reusable column "card" border (Theme Settings →
		// General → Borders). border_color is a compact-picker value resolved via
		// $resolve_btn_color; border_width / border_radius are unit-input; box_shadow
		// rides FW_Option_Type_Box_Shadow::to_css. The hover state holds only the
		// diffs (border/shadow) and transitions from the base via `transition`.
		$border_presets  = function_exists( 'unysonplus_get_border_presets' )      ? unysonplus_get_border_presets()      : array();
		$border_slug_map = function_exists( 'unysonplus_border_preset_slug_map' )  ? unysonplus_border_preset_slug_map()  : array();

		// 'all' -> `border`, otherwise the single physical side.
		$border_side_prop = function ( $sides ) {
			switch ( $sides ) {
				case 'top':    return 'border-top';
				case 'end':    return 'border-right';
				case 'bottom': return 'border-bottom';
				case 'start':  return 'border-left';
				default:       return 'border';
			}
		};
		// One state -> border declarations on the chosen side(s) + box-shadow.
		$border_state_decls = function ( $st, $sides ) use ( $resolve_btn_color, $len, $border_side_prop ) {
			$d = array();
			if ( ! is_array( $st ) ) { return $d; }
			$prop  = $border_side_prop( $sides );
			$style = isset( $st['border_style'] ) ? (string) $st['border_style'] : '';
			$color = $resolve_btn_color( isset( $st['border_color'] ) ? $st['border_color'] : '' );
			$bw    = ( isset( $st['border_width'] ) && class_exists( 'FW_Option_Type_Unit_Input' ) )
				? FW_Option_Type_Unit_Input::to_string( $st['border_width'] )
				: ( isset( $st['border_width'] ) && ! is_array( $st['border_width'] ) ? (string) $st['border_width'] : '' );
			$w = $len( $bw );

			if ( $style !== '' ) {
				$d[] = "{$prop}:" . ( $w !== '' ? $w : '1px' ) . " {$style} " . ( $color !== '' ? $color : 'currentColor' ) . ' !important';
			} else {
				if ( $w !== '' )     { $d[] = "{$prop}-width:{$w} !important"; }
				if ( $color !== '' ) { $d[] = "{$prop}-color:{$color} !important"; }
			}

			if ( class_exists( 'FW_Option_Type_Box_Shadow' ) && isset( $st['box_shadow'] ) ) {
				$sh = FW_Option_Type_Box_Shadow::to_css( $st['box_shadow'] );
				if ( $sh !== '' ) { $d[] = "box-shadow:{$sh} !important"; }
			}
			return $d;
		};

		// Resolve a spacing 'padding' class (p-4 / pt-2 …) to a CSS declaration,
		// looking the slug's size up in the spacing scale — the same source the
		// spacing widget uses (Theme Settings → Spacing, else plugin defaults, else
		// Bootstrap 0–5). Returns e.g. 'padding:1.5rem' or null.
		$pad_scale_map = array();
		$pad_scale_src = function_exists( 'unysonplus_get_spacing_scale' ) ? unysonplus_get_spacing_scale() : array();
		if ( ! is_array( $pad_scale_src ) || empty( $pad_scale_src ) ) {
			$pad_scale_src = array(
				array( 'name' => '0', 'size' => '0' ),      array( 'name' => '1', 'size' => '0.25rem' ),
				array( 'name' => '2', 'size' => '0.5rem' ), array( 'name' => '3', 'size' => '1rem' ),
				array( 'name' => '4', 'size' => '1.5rem' ), array( 'name' => '5', 'size' => '3rem' ),
			);
		}
		foreach ( $pad_scale_src as $e ) {
			if ( ! is_array( $e ) || ! isset( $e['name'] ) || $e['name'] === '' ) { continue; }
			$sslug = strtolower( preg_replace( '/[^a-zA-Z0-9_-]/', '', (string) $e['name'] ) );
			if ( $sslug !== '' ) { $pad_scale_map[ $sslug ] = isset( $e['size'] ) ? (string) $e['size'] : ''; }
		}
		$pad_prop = array( 'p' => 'padding', 'pt' => 'padding-top', 'pe' => 'padding-right', 'pb' => 'padding-bottom', 'ps' => 'padding-left' );
		$resolve_pad_class = function ( $cls ) use ( $pad_prop, $pad_scale_map ) {
			$cls = trim( (string) $cls );
			if ( $cls === '' ) { return null; }
			if ( ! preg_match( '/^(p|pt|pe|pb|ps)-(.+)$/', $cls, $m ) ) { return null; }
			$slug = strtolower( $m[2] );
			if ( ! isset( $pad_scale_map[ $slug ] ) ) { return null; }
			return $pad_prop[ $m[1] ] . ':' . $pad_scale_map[ $slug ];
		};

		// A box preset's background-pro value -> CSS background declarations (color, then
		// image over gradient). Self-contained — no shortcodes-ext dependency — so the fill
		// is emitted wherever this preset CSS is built/cached. Video is never emitted (a CSS
		// class can't host a <video>; it's disabled on the box-preset field anyway).
		$bg_pro_decls = function ( $bgv ) {
			if ( ! is_array( $bgv ) ) { return ''; }
			$out   = '';
			$cv    = ( isset( $bgv['color']['value'] ) && is_array( $bgv['color']['value'] ) ) ? $bgv['color']['value'] : array();
			$color = ! empty( $cv['custom'] ) ? (string) $cv['custom'] : ( ! empty( $cv['predefined'] ) ? (string) $cv['predefined'] : '' );
			if ( $color !== '' ) { $out .= 'background-color:' . $color . ';'; }

			$images = array();
			$img    = isset( $bgv['image']['src']['url'] ) ? (string) $bgv['image']['src']['url'] : '';
			if ( $img !== '' ) { $images[] = 'url(' . $img . ')'; }
			$stops = isset( $bgv['gradient']['data']['stops'] ) ? $bgv['gradient']['data']['stops'] : null;
			if ( is_array( $stops ) && count( $stops ) >= 2 && class_exists( 'FW_Option_Type_Gradient_V2' ) ) {
				$grad = FW_Option_Type_Gradient_V2::to_css( $bgv['gradient']['data'] );
				if ( $grad ) { $images[] = $grad; }
			}
			if ( $images ) {
				$out .= 'background-image:' . implode( ', ', $images ) . ';';
				if ( $img !== '' ) {
					$pos  = isset( $bgv['image']['position'] )   ? (string) $bgv['image']['position']   : 'center center';
					$rep  = isset( $bgv['image']['repeat'] )     ? (string) $bgv['image']['repeat']     : 'no-repeat';
					$att  = isset( $bgv['image']['attachment'] ) ? (string) $bgv['image']['attachment'] : 'scroll';
					$ssel = isset( $bgv['image']['size']['selected'] ) ? (string) $bgv['image']['size']['selected'] : 'cover';
					$size = ( $ssel === 'custom' ) ? ( isset( $bgv['image']['size']['custom'] ) ? (string) $bgv['image']['size']['custom'] : 'auto' ) : $ssel;
					if ( $pos )  { $out .= 'background-position:' . $pos . ';'; }
					if ( $rep )  { $out .= 'background-repeat:' . $rep . ';'; }
					if ( $att )  { $out .= 'background-attachment:' . $att . ';'; }
					if ( $size ) { $out .= 'background-size:' . $size . ';'; }
				}
			}
			return $out;
		};

		if ( is_array( $border_presets ) ) {
			foreach ( $border_presets as $bp ) {
				if ( ! is_array( $bp ) || empty( $bp['id'] ) ) { continue; }
				$id = preg_replace( '/[^a-zA-Z0-9_-]/', '', (string) $bp['id'] );
				if ( $id === '' ) { continue; }
				$slug = isset( $border_slug_map[ $id ] ) ? $border_slug_map[ $id ] : $id;

				$states = isset( $bp['states'] ) && is_array( $bp['states'] ) ? $bp['states'] : array();
				$def    = isset( $states['default'] ) && is_array( $states['default'] ) ? $states['default'] : array();
				$hover  = isset( $states['hover'] )   && is_array( $states['hover'] )   ? $states['hover']   : array();

				$sides      = isset( $bp['border_sides'] ) ? (string) $bp['border_sides'] : 'all';
				$transition = isset( $bp['transition'] ) ? trim( (string) $bp['transition'] ) : '';

				/* ---- base: .boxp-{slug} (radius + transition + default state) ---- */
				$base   = array();
				$radius = ( isset( $bp['border_radius'] ) && class_exists( 'FW_Option_Type_Unit_Input' ) )
					? FW_Option_Type_Unit_Input::to_string( $bp['border_radius'] )
					: ( isset( $bp['border_radius'] ) && ! is_array( $bp['border_radius'] ) ? (string) $bp['border_radius'] : '' );
				$radius = $len( $radius );
				if ( $radius !== '' ) { $base[] = "border-radius:{$radius} !important"; }
				$cs = unysonplus_corner_shape_decl( isset( $bp['corner_smoothing'] ) ? $bp['corner_smoothing'] : '', true );
				if ( $cs !== '' ) { $base[] = $cs; }

				// Padding (spacing value, mode 'padding') -> per-side declarations.
				// Emitted WITHOUT !important on purpose: the column's own Margin &
				// Padding (Bootstrap `.p-*` utilities, which ARE !important) then
				// overrides the preset's padding whenever set, while the preset still
				// supplies a sensible default when it isn't. 'all' (shorthand) is
				// emitted first so a per-side value overrides it.
				$pad_tree = ( isset( $bp['padding']['padding'] ) && is_array( $bp['padding']['padding'] ) ) ? $bp['padding']['padding'] : array();
				foreach ( array( 'all', 'top', 'right', 'bottom', 'left' ) as $slot ) {
					$dec = $resolve_pad_class( isset( $pad_tree[ $slot ] ) ? $pad_tree[ $slot ] : '' );
					if ( $dec !== null ) { $base[] = $dec; }
				}

				if ( $transition !== '' ) {
					$tv     = preg_match( '/^[0-9.]+$/', $transition ) ? $transition . 'ms' : $transition;
					$base[] = "transition:all {$tv} ease !important";
				}
				$base = array_merge( $base, $border_state_decls( $def, $sides ) );

				// Default-state background fill (box preset) — color/gradient/image. Emitted WITH !important,
				// like the preset's border/radius: an explicitly-chosen Box Preset fill must beat a shortcode's
				// generic card default of EQUAL specificity that loads later in the cascade (e.g. the theme's
				// `.icon-box{background:#fff}` card style, which otherwise painted a dark-glass card white). The
				// element's OWN Background option is emitted scoped (higher specificity) so it still overrides.
				if ( isset( $def['background'] ) ) {
					$bg_decls = rtrim( $bg_pro_decls( $def['background'] ), ';' );
					if ( $bg_decls !== '' ) {
						$bg_decls = implode( ';', array_filter( array_map( function ( $d ) {
							$d = trim( $d );
							return ( $d === '' || strpos( $d, '!important' ) !== false ) ? $d : $d . ' !important';
						}, explode( ';', $bg_decls ) ) ) );
						$base[] = $bg_decls;
					}
				}

				if ( $base ) { $utility_rules[ ".boxp-{$slug}" ] = implode( ';', $base ) . ';'; }

				/* ---- hover diffs (border + background) ---- */
				$hov = $border_state_decls( $hover, $sides );
				if ( isset( $hover['background'] ) ) {
					$bg_decls = rtrim( $bg_pro_decls( $hover['background'] ), ';' );
					if ( $bg_decls !== '' ) {
						// !important so the HOVER fill beats the DEFAULT-state fill (itself !important, to override a
						// shortcode's generic card default) - without it the default state won even on hover.
						$bg_decls = implode( ';', array_filter( array_map( function ( $d ) {
							$d = trim( $d );
							return ( $d === '' || strpos( $d, '!important' ) !== false ) ? $d : $d . ' !important';
						}, explode( ';', $bg_decls ) ) ) );
						$hov[] = $bg_decls;
					}
				}
				if ( $hov ) { $utility_rules[ ".boxp-{$slug}:hover" ] = implode( ';', $hov ) . ';'; }

				/* ---- Hover Animation (the SHARED library) → re-targeted onto this box ---- */
				// The preset picked a built-in `.btnfx-*` effect or a custom `.btnfx-c-*` one — the same list the
				// Button shortcode offers. Its rules are cloned with `.boxp-{slug}` as the selector (built-ins from
				// hover-fx.css, incl. the @keyframes they animate; customs re-rendered with {{SELECTOR}} = the box),
				// so a card lifts / glows / tilts exactly like a button would, with no extra class on the element.
				$hanim = isset( $bp['hover_animation'] ) ? preg_replace( '/[^a-z0-9-]/', '', strtolower( (string) $bp['hover_animation'] ) ) : '';
				if ( $hanim !== '' && function_exists( 'unysonplus_hover_fx_css_for' ) ) {
					$hcss = unysonplus_hover_fx_css_for( $hanim, ".boxp-{$slug}" );
					if ( $hcss !== '' ) { $button_extra_css .= "\n" . $hcss; }
				}

				/* ---- structured hover effects (Box Style → Hover Effects) ---- */
				// A curated set of named advanced hovers layered ON TOP of the Hover
				// state's border/shadow diffs — Lift · Zoom Media · Tilt · Glow · Shine.
				// Emitted as a raw block (not $utility_rules) so combined transforms, the
				// Shine ::before pseudo, and a reduced-motion guard all fit in one place;
				// it sits AFTER the flat rules in the output, so it composes/overrides
				// cleanly. Value is a multi-select array (tolerates a legacy scalar).
				$fx = isset( $bp['hover_fx'] ) ? $bp['hover_fx'] : array();
				if ( is_string( $fx ) ) { $fx = ( $fx === '' ) ? array() : array( $fx ); }
				if ( ! is_array( $fx ) ) { $fx = array(); }
				$fx = array_values( array_filter( array_map( 'strval', $fx ) ) );
				if ( $fx ) {
					$sel   = ".boxp-{$slug}";
					$block = '';

					// base needs relative + clip for Shine / Zoom Media.
					$base_extra = array();
					if ( in_array( 'shine', $fx, true ) || in_array( 'zoom', $fx, true ) ) {
						$base_extra[] = 'position:relative';
						$base_extra[] = 'overflow:hidden';
					}
					if ( $base_extra ) { $block .= "{$sel}{" . implode( ';', $base_extra ) . ';}'; }

					// Lift + Tilt compose into a single box transform (perspective first).
					$tf = array();
					if ( in_array( 'tilt', $fx, true ) ) { $tf[] = 'perspective(600px)'; }
					if ( in_array( 'lift', $fx, true ) ) { $tf[] = 'translateY(-6px)'; }
					if ( in_array( 'tilt', $fx, true ) ) { $tf[] = 'rotateX(4deg)'; }
					if ( $tf ) { $block .= "{$sel}:hover{transform:" . implode( ' ', $tf ) . ' !important;}'; }

					// Glow — merge with the preset's own hover (else default) shadow so it
					// isn't clobbered; derive the halo color from the hover/default border
					// color, falling back to the brand blue.
					if ( in_array( 'glow', $fx, true ) ) {
						$shadow_css = '';
						if ( class_exists( 'FW_Option_Type_Box_Shadow' ) ) {
							if ( isset( $hover['box_shadow'] ) ) { $shadow_css = FW_Option_Type_Box_Shadow::to_css( $hover['box_shadow'] ); }
							if ( $shadow_css === '' && isset( $def['box_shadow'] ) ) { $shadow_css = FW_Option_Type_Box_Shadow::to_css( $def['box_shadow'] ); }
						}
						$glow_color = $resolve_btn_color( isset( $hover['border_color'] ) ? $hover['border_color'] : ( isset( $def['border_color'] ) ? $def['border_color'] : '' ) );
						if ( $glow_color === '' ) { $glow_color = 'rgba(47,116,230,0.45)'; }
						$glow     = '0 0 24px ' . $glow_color;
						$combined = ( $shadow_css !== '' ) ? ( $shadow_css . ', ' . $glow ) : $glow;
						$block   .= "{$sel}:hover{box-shadow:{$combined} !important;}";
					}

					// Zoom Media — scale an inner image/video; the box (overflow:hidden) clips.
					if ( in_array( 'zoom', $fx, true ) ) {
						$m      = "{$sel} img,{$sel} video,{$sel} .wp-post-image";
						$block .= "{$m}{transition:transform .5s ease;transform-origin:center center;}";
						$block .= "{$sel}:hover img,{$sel}:hover video,{$sel}:hover .wp-post-image{transform:scale(1.06) !important;}";
					}

					// Shine — a diagonal sheen sweeps across the box on hover.
					if ( in_array( 'shine', $fx, true ) ) {
						$block .= "{$sel}::before{content:'';position:absolute;top:0;left:-75%;width:50%;height:100%;background:linear-gradient(100deg,transparent,rgba(255,255,255,0.35),transparent);transform:skewX(-20deg);pointer-events:none;transition:left .6s ease;z-index:2;}";
						$block .= "{$sel}:hover::before{left:125%;}";
					}

					// Reduced-motion — neutralize every fx.
					$block .= "@media (prefers-reduced-motion:reduce){{$sel},{$sel}:hover,{$sel} img,{$sel} video,{$sel} .wp-post-image{transition:none !important;transform:none !important;}{$sel}::before{display:none !important;}}";

					$button_extra_css .= "\n" . $block;
				}

				/* ---- freeform custom CSS ---- */
				$custom_css = isset( $bp['custom_css'] ) ? (string) $bp['custom_css'] : '';
				if ( trim( $custom_css ) !== '' ) {
					$custom_css = preg_replace( '#</?(style|script)[^>]*>#i', '', $custom_css );
					$custom_css = str_replace( array( '<', '>' ), '', $custom_css );
					$button_extra_css .= "\n" . unysonplus_scope_preset_css( $custom_css, ".boxp-{$slug}" );
				}
			}
		}

			// --- Icon Badge presets -> .iconb-{slug} + .iconb-{slug}:hover rules ---
			// Each saved preset is a reusable icon "badge": a fixed-size shaped tile
			// (circle / rounded / square / hexagon) with a centered glyph. Reuses the
			// box-preset resolvers above — $border_state_decls (all sides), $bg_pro_decls
			// (tile fill) and $resolve_btn_color (icon color, palette-linked). The tile is
			// laid out with inline-flex so the glyph centers; badge_size sets width/height,
			// icon_size sizes the glyph (font-icon + inline SVG). The hover state carries
			// only the diffs (fill / icon color / border / shadow).
			$icon_badges         = function_exists( 'unysonplus_get_icon_badge_presets' )      ? unysonplus_get_icon_badge_presets()      : array();
			$icon_badge_slug_map = function_exists( 'unysonplus_icon_badge_preset_slug_map' )  ? unysonplus_icon_badge_preset_slug_map()  : array();

			$ib_unit_str = function ( $v ) {
				if ( is_array( $v ) && class_exists( 'FW_Option_Type_Unit_Input' ) ) { return FW_Option_Type_Unit_Input::to_string( $v ); }
				return is_array( $v ) ? '' : (string) $v;
			};
			// shape -> border-radius / clip-path base decl (with !important so it shapes
			// the icon wrapper reliably over the icon element's own radius).
			$ib_shape_decl = function ( $shape, $corner ) {
				switch ( $shape ) {
					case 'hexagon': return 'clip-path:polygon(50% 0,100% 25%,100% 75%,50% 100%,0 75%,0 25%)';
					case 'square':  return 'border-radius:' . ( $corner !== '' ? $corner : '0' ) . ' !important';
					case 'rounded': return 'border-radius:' . ( $corner !== '' ? $corner : '25%' ) . ' !important';
					default:        return 'border-radius:50% !important'; // circle
				}
			};

			if ( is_array( $icon_badges ) ) {
				foreach ( $icon_badges as $bp ) {
					if ( ! is_array( $bp ) || empty( $bp['id'] ) ) { continue; }
					$id = preg_replace( '/[^a-zA-Z0-9_-]/', '', (string) $bp['id'] );
					if ( $id === '' ) { continue; }
					$slug = isset( $icon_badge_slug_map[ $id ] ) ? $icon_badge_slug_map[ $id ] : $id;
					$sel  = ".iconb-{$slug}";

					$states = isset( $bp['states'] ) && is_array( $bp['states'] ) ? $bp['states'] : array();
					$def    = isset( $states['default'] ) && is_array( $states['default'] ) ? $states['default'] : array();
					$hover  = isset( $states['hover'] )   && is_array( $states['hover'] )   ? $states['hover']   : array();

					$shape      = isset( $bp['badge_shape'] ) ? (string) $bp['badge_shape'] : 'circle';
					$transition = isset( $bp['transition'] ) ? trim( (string) $bp['transition'] ) : '';
					$size       = $len( $ib_unit_str( isset( $bp['badge_size'] ) ? $bp['badge_size'] : '' ) );
					$corner     = $len( $ib_unit_str( isset( $bp['border_radius'] ) ? $bp['border_radius'] : '' ) );

					/* ---- base: .iconb-{slug} (layout + shape + default state) ---- */
					$base = array(
						'display:inline-flex !important', 'align-items:center', 'justify-content:center',
						'box-sizing:border-box', 'flex:0 0 auto',
					);
					if ( $size !== '' ) { $base[] = "width:{$size} !important"; $base[] = "height:{$size} !important"; }
					$base[] = $ib_shape_decl( $shape, $corner );
					// Smooth corners only where the badge has corners to smooth (square / rounded).
					if ( 'square' === $shape || 'rounded' === $shape ) {
						$cs = unysonplus_corner_shape_decl( isset( $bp['corner_smoothing'] ) ? $bp['corner_smoothing'] : '', true );
						if ( $cs !== '' ) { $base[] = $cs; }
					}
					if ( $transition !== '' ) {
						$tv     = preg_match( '/^[0-9.]+$/', $transition ) ? $transition . 'ms' : $transition;
						$base[] = "transition:all {$tv} ease";
					}
					$base = array_merge( $base, $border_state_decls( $def, 'all' ) );
					if ( isset( $def['background'] ) ) {
						$bg_decls = rtrim( $bg_pro_decls( $def['background'] ), ';' );
						if ( $bg_decls !== '' ) { $base[] = $bg_decls; }
					}
					$dcolor = $resolve_btn_color( isset( $def['icon_color'] ) ? $def['icon_color'] : '' );
					if ( $dcolor !== '' ) { $base[] = "color:{$dcolor} !important"; }

					if ( $base ) { $utility_rules[ $sel ] = implode( ';', $base ) . ';'; }

					/* ---- icon sizing (font glyph + inline SVG) ---- */
					$icon = $len( $ib_unit_str( isset( $bp['icon_size'] ) ? $bp['icon_size'] : '' ) );
					if ( $icon !== '' ) {
						$button_extra_css .= "\n{$sel} svg{width:{$icon} !important;height:{$icon} !important}";
						// Glyph COLOUR by the SVG's own paint model: OUTLINE icons (lucide et al. ship
						// `fill="none"` + `stroke="currentColor"`) get their STROKE coloured — forcing
						// `fill:currentColor` there turned every outline icon into a solid blob; SOLID icons
						// get their FILL coloured. currentColor = the badge's icon colour set above.
						$button_extra_css .= "\n{$sel} svg[fill=\"none\"]{stroke:currentColor}";
						$button_extra_css .= "\n{$sel} svg:not([fill=\"none\"]){fill:currentColor}";
						$button_extra_css .= "\n{$sel} i,{$sel} [class*=\"fa-\"]{font-size:{$icon} !important;line-height:1}";
					}

					/* ---- hover diffs (border + fill + icon color) ---- */
					$hov = $border_state_decls( $hover, 'all' );
					if ( isset( $hover['background'] ) ) {
						$bg_decls = rtrim( $bg_pro_decls( $hover['background'] ), ';' );
						if ( $bg_decls !== '' ) { $hov[] = $bg_decls; }
					}
					$hcolor = $resolve_btn_color( isset( $hover['icon_color'] ) ? $hover['icon_color'] : '' );
					if ( $hcolor !== '' ) { $hov[] = "color:{$hcolor} !important"; }
					if ( $hov ) { $utility_rules[ "{$sel}:hover" ] = implode( ';', $hov ) . ';'; }

					/* ---- structured hover effects (Lift · Pop · Glow · Shine) ---- */
					$fx = isset( $bp['hover_fx'] ) ? $bp['hover_fx'] : array();
					if ( is_string( $fx ) ) { $fx = ( $fx === '' ) ? array() : array( $fx ); }
					if ( ! is_array( $fx ) ) { $fx = array(); }
					$fx = array_values( array_filter( array_map( 'strval', $fx ) ) );
					if ( $fx ) {
						$block = '';
						if ( in_array( 'shine', $fx, true ) ) { $block .= "{$sel}{position:relative;overflow:hidden;}"; }

						$tf = array();
						if ( in_array( 'lift', $fx, true ) ) { $tf[] = 'translateY(-4px)'; }
						if ( in_array( 'pop', $fx, true ) )  { $tf[] = 'scale(1.12)'; }
						if ( $tf ) { $block .= "{$sel}:hover{transform:" . implode( ' ', $tf ) . ' !important;}'; }

						if ( in_array( 'glow', $fx, true ) ) {
							$shadow_css = '';
							if ( class_exists( 'FW_Option_Type_Box_Shadow' ) ) {
								if ( isset( $hover['box_shadow'] ) ) { $shadow_css = FW_Option_Type_Box_Shadow::to_css( $hover['box_shadow'] ); }
								if ( $shadow_css === '' && isset( $def['box_shadow'] ) ) { $shadow_css = FW_Option_Type_Box_Shadow::to_css( $def['box_shadow'] ); }
							}
							$glow_color = $hcolor !== '' ? $hcolor : ( $dcolor !== '' ? $dcolor : 'rgba(47,116,230,0.45)' );
							$glow       = '0 0 20px ' . $glow_color;
							$combined   = ( $shadow_css !== '' ) ? ( $shadow_css . ', ' . $glow ) : $glow;
							$block     .= "{$sel}:hover{box-shadow:{$combined} !important;}";
						}

						if ( in_array( 'shine', $fx, true ) ) {
							$block .= "{$sel}::before{content:'';position:absolute;top:0;left:-75%;width:50%;height:100%;background:linear-gradient(100deg,transparent,rgba(255,255,255,0.4),transparent);transform:skewX(-20deg);pointer-events:none;transition:left .6s ease;z-index:2;}";
							$block .= "{$sel}:hover::before{left:125%;}";
						}

						$block .= "@media (prefers-reduced-motion:reduce){{$sel},{$sel}:hover{transition:none !important;transform:none !important;}{$sel}::before{display:none !important;}}";
						$button_extra_css .= "\n" . $block;
					}

					/* ---- freeform custom CSS ---- */
					$custom_css = isset( $bp['custom_css'] ) ? (string) $bp['custom_css'] : '';
					if ( trim( $custom_css ) !== '' ) {
						$custom_css = preg_replace( '#</?(style|script)[^>]*>#i', '', $custom_css );
						$custom_css = str_replace( array( '<', '>' ), '', $custom_css );
						$button_extra_css .= "\n" . unysonplus_scope_preset_css( $custom_css, $sel );
					}
				}
			}

			// --- Section Style presets -> .section--{slug} rules (a reusable section
			// "skin", Theme Settings → Components → Section Styles). Background is a
			// background-pro value ($bg_pro_decls); text/heading/link/border colors are
			// compact-picker values ($resolve_btn_color); border_width/radius are unit-
			// input; padding is a spacing value (mode 'padding', $resolve_pad_class). No
			// !important, so a section's own one-off Background / Spacing still wins. The
			// three seeded defaults reproduce the old hardcoded .section--alt|light|dark.
			$section_styles   = function_exists( 'unysonplus_get_section_style_presets' )     ? unysonplus_get_section_style_presets()     : array();
			$section_slug_map = function_exists( 'unysonplus_section_style_preset_slug_map' ) ? unysonplus_section_style_preset_slug_map() : array();

			$unit_len = function ( $u ) use ( $len ) {
				// A unit-input value can arrive as a JSON STRING ('{"value":"1","unit":"px"}')
				// when it rode inside a multi-inline row saved before that control decoded
				// its children. Decode it so the length resolves instead of leaking JSON.
				if ( is_string( $u ) ) {
					$t = trim( $u );
					if ( isset( $t[0] ) && $t[0] === '{' ) {
						$d = json_decode( $t, true );
						if ( is_array( $d ) && ( isset( $d['value'] ) || isset( $d['unit'] ) ) ) { $u = $d; }
					}
				}
				if ( is_array( $u ) && class_exists( 'FW_Option_Type_Unit_Input' ) ) {
					return $len( FW_Option_Type_Unit_Input::to_string( $u ) );
				}
				return $len( is_array( $u ) ? '' : (string) $u );
			};

			if ( is_array( $section_styles ) ) {
				foreach ( $section_styles as $sp ) {
					if ( ! is_array( $sp ) || empty( $sp['id'] ) ) { continue; }
					$id = preg_replace( '/[^a-zA-Z0-9_-]/', '', (string) $sp['id'] );
					if ( $id === '' ) { continue; }
					$slug = isset( $section_slug_map[ $id ] ) ? $section_slug_map[ $id ] : $id;
					$sel  = ".section--{$slug}";

					$base = array();
					if ( isset( $sp['background'] ) ) {
						$bg_decls = rtrim( $bg_pro_decls( $sp['background'] ), ';' );
						if ( $bg_decls !== '' ) { $base[] = $bg_decls; }
					}
					$tc = $resolve_btn_color( isset( $sp['text_color'] ) ? $sp['text_color'] : '' );
					if ( $tc !== '' ) { $base[] = 'color:' . $tc; }
					// Border is the combined multi-inline row { width, style, color } applied to
					// the edge(s) chosen in Border Sides at the reach set by Border Extent;
					// tolerate the legacy flat border_style/width/color too. Emitted only when
					// a style is chosen (None = no border), as before.
					$bd     = ( isset( $sp['border'] ) && is_array( $sp['border'] ) ) ? $sp['border'] : array();
					$bstyle = isset( $bd['style'] ) ? (string) $bd['style'] : ( isset( $sp['border_style'] ) ? (string) $sp['border_style'] : '' );
					if ( $bstyle !== '' ) {
						$bw_src = array_key_exists( 'width', $bd ) ? $bd['width'] : ( isset( $sp['border_width'] ) ? $sp['border_width'] : '' );
						$bc_src = array_key_exists( 'color', $bd ) ? $bd['color'] : ( isset( $sp['border_color'] ) ? $sp['border_color'] : '' );
						$bw   = $unit_len( $bw_src );
						$bc   = $resolve_btn_color( $bc_src );
						$bval = ( $bw !== '' ? $bw : '1px' ) . ' ' . $bstyle . ' ' . ( $bc !== '' ? $bc : 'currentColor' );

						// Sides: array of top/right/bottom/left. Legacy presets (no border_sides)
						// = all four (identical to the old all-around border). Tolerate the legacy
						// single-select strings ('top'|'bottom'|'both'). An explicit empty array
						// = no border.
						$sides_raw = array_key_exists( 'border_sides', $sp ) ? $sp['border_sides'] : null;
						$sides     = array();
						if ( is_array( $sides_raw ) ) {
							foreach ( array( 'top', 'right', 'bottom', 'left' ) as $s ) {
								if ( in_array( $s, $sides_raw, true ) ) { $sides[] = $s; }
							}
						} elseif ( is_string( $sides_raw ) && $sides_raw !== '' ) {
							$sides = ( $sides_raw === 'both' )
								? array( 'top', 'bottom' )
								: ( in_array( $sides_raw, array( 'top', 'right', 'bottom', 'left' ), true ) ? array( $sides_raw ) : array() );
						} elseif ( $sides_raw === null ) {
							$sides = array( 'top', 'right', 'bottom', 'left' );
						}

						$do_top   = in_array( 'top', $sides, true );
						$do_bot   = in_array( 'bottom', $sides, true );
						$do_left  = in_array( 'left', $sides, true );
						$do_right = in_array( 'right', $sides, true );

						// Left/right are vertical — always real borders (Extent caps only the
						// horizontal reach).
						if ( $do_left )  { $base[] = 'border-left:' . $bval; }
						if ( $do_right ) { $base[] = 'border-right:' . $bval; }

						// Extent (top/bottom only): full = edge to edge; container/custom = a
						// centered pseudo-element capped at the max width.
						$ext   = ( isset( $sp['border_extent'] ) && is_array( $sp['border_extent'] ) ) ? $sp['border_extent'] : array();
						$emode = isset( $ext['mode'] ) ? (string) $ext['mode'] : 'full';
						$emax  = '';
						if ( $emode === 'container' ) {
							$emax = 'var(--container-max-desktop, var(--site-max-width, 1170px))';
						} elseif ( $emode === 'custom' ) {
							$emax = isset( $ext['custom']['border_extent_width'] ) ? $unit_len( $ext['custom']['border_extent_width'] ) : '';
						}

						if ( $emode === 'full' || $emax === '' ) {
							if ( $do_top ) { $base[] = 'border-top:' . $bval; }
							if ( $do_bot ) { $base[] = 'border-bottom:' . $bval; }
						} else {
							if ( $do_top || $do_bot ) { $base[] = 'position:relative'; }
							$pd = 'content:"";display:block;max-width:' . $emax . ';margin-inline:auto;border-top:' . $bval;
							if ( $do_top ) { $utility_rules[ "{$sel}::before" ] = $pd . ';'; }
							if ( $do_bot ) { $utility_rules[ "{$sel}::after" ]  = $pd . ';'; }
						}
					}
					$br = $unit_len( isset( $sp['border_radius'] ) ? $sp['border_radius'] : '' );
					if ( $br !== '' ) { $base[] = 'border-radius:' . $br; }
					$cs = unysonplus_corner_shape_decl( isset( $sp['corner_smoothing'] ) ? $sp['corner_smoothing'] : '' );
					if ( $cs !== '' ) { $base[] = $cs; }
					$pad_tree = ( isset( $sp['padding']['padding'] ) && is_array( $sp['padding']['padding'] ) ) ? $sp['padding']['padding'] : array();
					foreach ( array( 'all', 'top', 'right', 'bottom', 'left' ) as $slot ) {
						$dec = $resolve_pad_class( isset( $pad_tree[ $slot ] ) ? $pad_tree[ $slot ] : '' );
						if ( $dec !== null ) { $base[] = $dec; }
					}
					if ( $base ) { $utility_rules[ $sel ] = implode( ';', $base ) . ';'; }

					$lc = $resolve_btn_color( isset( $sp['link_color'] ) ? $sp['link_color'] : '' );
					if ( $lc !== '' ) { $utility_rules[ "{$sel} a" ] = 'color:' . $lc . ';'; }
					$hc = $resolve_btn_color( isset( $sp['heading_color'] ) ? $sp['heading_color'] : '' );
					if ( $hc !== '' ) { $utility_rules[ "{$sel} :is(h1,h2,h3,h4,h5,h6)" ] = 'color:' . $hc . ';'; }
				}
			}

			// --- Container Width presets -> .section--cw-{slug} rules on the section's inner
			// .fw-container (Theme Settings → Components → Section Styles → Container Widths). A named
			// library width is REUSABLE, so it's generated ONCE here (shared + cached in presets-{hash}.css)
			// instead of being duplicated as a per-section rule in every page-{id}.css. The section view
			// adds `.section--cw-{slug}` for a preset; only a Custom (arbitrary) width still routes to the
			// per-page file (sc_section_dynamic_css). The child combinator (0,2,0) out-specificities the
			// grid's `body .fw-container` (0,1,1). Content-width model: the value IS the content width with
			// the gutter added outside (matches the global Container Width decision + the Custom path).
			if ( function_exists( 'unysonplus_container_width_map' ) ) {
				foreach ( unysonplus_container_width_map() as $cw_slug => $cw_px ) {
					$cw_slug = preg_replace( '/[^a-zA-Z0-9_-]/', '', (string) $cw_slug );
					$cw_px   = trim( (string) $cw_px );
					if ( $cw_slug === '' || ! preg_match( '/^\d*\.?\d+(px|rem|em|%|vw)$/', $cw_px ) ) { continue; }
					$utility_rules[ ".section--cw-{$cw_slug} > .fw-container" ] =
						'max-width:calc(' . $cw_px . ' + 2 * var(--container-gutter, clamp(1.25rem, 3vw, 2rem)));margin-left:auto;margin-right:auto;';
				}
			}

		// --- Table presets -> .tbl-{slug} rules (applied to the table wrapper) ---
		// Each saved preset is a reusable table look (Theme Settings → Components →
		// Tables). Colors are compact-picker values resolved via $resolve_btn_color;
		// widths/radius/font-size are unit-input; box_shadow rides
		// FW_Option_Type_Box_Shadow::to_css. The class sits on the .table wrapper and
		// styles the inner <table> + thead/tbody/tfoot/caption via descendant rules.
		$table_presets  = function_exists( 'unysonplus_get_table_presets' )     ? unysonplus_get_table_presets()     : array();
		$table_slug_map = function_exists( 'unysonplus_table_preset_slug_map' ) ? unysonplus_table_preset_slug_map() : array();

		$tp_len = function ( $u ) use ( $len ) {
			if ( is_array( $u ) && class_exists( 'FW_Option_Type_Unit_Input' ) ) {
				return $len( FW_Option_Type_Unit_Input::to_string( $u ) );
			}
			return $len( is_array( $u ) ? '' : (string) $u );
		};
		// "{w} {style} {color}" border shorthand (or '' when style is empty).
		$tp_border = function ( $style, $width, $color ) use ( $tp_len, $resolve_btn_color ) {
			$style = (string) $style;
			if ( $style === '' ) { return ''; }
			$w = $tp_len( $width );
			$c = $resolve_btn_color( $color );
			return ( $w !== '' ? $w : '1px' ) . ' ' . $style . ' ' . ( $c !== '' ? $c : 'currentColor' );
		};

		if ( is_array( $table_presets ) ) {
			foreach ( $table_presets as $tp ) {
				if ( ! is_array( $tp ) || empty( $tp['id'] ) ) { continue; }
				$id = preg_replace( '/[^a-zA-Z0-9_-]/', '', (string) $tp['id'] );
				if ( $id === '' ) { continue; }
				$slug = isset( $table_slug_map[ $id ] ) ? $table_slug_map[ $id ] : $id;
				$sel  = ".tbl-{$slug}";

				$sec = ( isset( $tp['sections'] ) && is_array( $tp['sections'] ) ) ? $tp['sections'] : array();
				$get = function ( $name ) use ( $sec ) { return isset( $sec[ $name ] ) && is_array( $sec[ $name ] ) ? $sec[ $name ] : array(); };
				$header = $get( 'header' ); $body = $get( 'body' ); $striped = $get( 'striped' );
				$hover = $get( 'hover' ); $footer = $get( 'footer' ); $caption = $get( 'caption' );

				/* ---- wrapper frame: border + radius (clipped) + shadow ---- */
				$frame = array();
				$ob = $tp_border( $tp['outer_border_style'] ?? '', $tp['outer_border_width'] ?? '', $tp['outer_border_color'] ?? '' );
				if ( $ob !== '' ) { $frame[] = "border:{$ob} !important"; }
				$radius = $tp_len( $tp['border_radius'] ?? '' );
				if ( $radius !== '' ) { $frame[] = "border-radius:{$radius} !important"; $frame[] = 'overflow:hidden !important'; }
				$cs = unysonplus_corner_shape_decl( $tp['corner_smoothing'] ?? '', true );
				if ( $cs !== '' ) { $frame[] = $cs; }
				if ( class_exists( 'FW_Option_Type_Box_Shadow' ) && isset( $tp['outer_shadow'] ) ) {
					$sh = FW_Option_Type_Box_Shadow::to_css( $tp['outer_shadow'] );
					if ( $sh !== '' ) { $frame[] = "box-shadow:{$sh} !important"; }
				}
				if ( $frame ) { $utility_rules[ $sel ] = implode( ';', $frame ) . ';'; }

				/* ---- inner table ---- */
				$tbl = array( 'width:100% !important', 'border-collapse:collapse !important', 'margin:0 !important' );
				$fs  = $tp_len( $tp['cell_font_size'] ?? '' );
				if ( $fs !== '' ) { $tbl[] = "font-size:{$fs} !important"; }
				$utility_rules[ "{$sel} > table" ] = implode( ';', $tbl ) . ';';

				/* ---- cell base: padding + grid lines ---- */
				// The preset OWNS the cell rules: zero the shortcode's base borders (td border-top / th 2px
				// bottom) first, so a "none" preset shows no lines and a horizontal preset draws only its own.
				$cell = array( 'border:0 !important' );
				$py = $tp_len( $tp['cell_padding_y'] ?? '' );
				$px = $tp_len( $tp['cell_padding_x'] ?? '' );
				if ( $py !== '' || $px !== '' ) {
					$cell[] = 'padding:' . ( $py !== '' ? $py : '0' ) . ' ' . ( $px !== '' ? $px : '0' ) . ' !important';
				}
				$grid_lines = isset( $tp['grid_lines'] ) ? (string) $tp['grid_lines'] : 'none';
				if ( $grid_lines !== 'none' ) {
					$gstyle = isset( $tp['grid_style'] ) && $tp['grid_style'] !== '' ? (string) $tp['grid_style'] : 'solid';
					$gline  = $tp_border( $gstyle, $tp['grid_width'] ?? '', $tp['grid_color'] ?? '' );
					if ( $gline !== '' ) {
						if ( $grid_lines === 'horizontal' || $grid_lines === 'both' ) { $cell[] = "border-bottom:{$gline} !important"; }
						if ( $grid_lines === 'vertical'   || $grid_lines === 'both' ) { $cell[] = "border-right:{$gline} !important"; }
					}
				}
				$utility_rules[ "{$sel} th,{$sel} td" ] = implode( ';', $cell ) . ';';

				/* ---- header ---- */
				$hd = array();
				$hbg = $resolve_btn_color( $header['bg_color'] ?? '' );   if ( $hbg !== '' ) { $hd[] = "background-color:{$hbg} !important"; }
				$htc = $resolve_btn_color( $header['text_color'] ?? '' ); if ( $htc !== '' ) { $hd[] = "color:{$htc} !important"; }
				if ( ! empty( $header['font_weight'] ) )    { $hd[] = 'font-weight:' . preg_replace( '/[^a-z0-9]/i', '', (string) $header['font_weight'] ) . ' !important'; }
				if ( ! empty( $header['text_transform'] ) ) { $hd[] = 'text-transform:' . preg_replace( '/[^a-z]/i', '', (string) $header['text_transform'] ) . ' !important'; }
				$hb = $tp_border( $header['border_style'] ?? '', $header['border_width'] ?? '', $header['border_color'] ?? '' );
				if ( $hb !== '' ) { $hd[] = "border-bottom:{$hb} !important"; }
				if ( $hd ) { $utility_rules[ "{$sel} > table > thead > tr > th,{$sel} > table > thead > tr > td" ] = implode( ';', $hd ) . ';'; }

				/* ---- body ---- */
				$bd = array();
				$bbg = $resolve_btn_color( $body['bg_color'] ?? '' );   if ( $bbg !== '' ) { $bd[] = "background-color:{$bbg} !important"; }
				$btc = $resolve_btn_color( $body['text_color'] ?? '' ); if ( $btc !== '' ) { $bd[] = "color:{$btc} !important"; }
				$transition = isset( $tp['transition'] ) ? trim( (string) $tp['transition'] ) : '';
				if ( $transition !== '' ) {
					$tv   = preg_match( '/^[0-9.]+$/', $transition ) ? $transition . 'ms' : $transition;
					$bd[] = "transition:background-color {$tv} ease,color {$tv} ease";
				}
				if ( $bd ) { $utility_rules[ "{$sel} > table > tbody > tr > td" ] = implode( ';', $bd ) . ';'; }

				/* ---- striped ---- */
				if ( isset( $striped['enabled'] ) && $striped['enabled'] === 'yes' ) {
					$sbg = $resolve_btn_color( $striped['bg_color'] ?? '' );
					if ( $sbg !== '' ) { $utility_rules[ "{$sel} > table > tbody > tr:nth-child(2n) > td" ] = "background-color:{$sbg} !important;"; }
				}

				/* ---- row hover ---- */
				$hv = array();
				$vbg = $resolve_btn_color( $hover['bg_color'] ?? '' );   if ( $vbg !== '' ) { $hv[] = "background-color:{$vbg} !important"; }
				$vtc = $resolve_btn_color( $hover['text_color'] ?? '' ); if ( $vtc !== '' ) { $hv[] = "color:{$vtc} !important"; }
				if ( $hv ) { $utility_rules[ "{$sel} > table > tbody > tr:hover > td" ] = implode( ';', $hv ) . ';'; }

				/* ---- footer ---- */
				$ft = array();
				$fbg = $resolve_btn_color( $footer['bg_color'] ?? '' );   if ( $fbg !== '' ) { $ft[] = "background-color:{$fbg} !important"; }
				$ftc = $resolve_btn_color( $footer['text_color'] ?? '' ); if ( $ftc !== '' ) { $ft[] = "color:{$ftc} !important"; }
				if ( ! empty( $footer['font_weight'] ) ) { $ft[] = 'font-weight:' . preg_replace( '/[^a-z0-9]/i', '', (string) $footer['font_weight'] ) . ' !important'; }
				$fb = $tp_border( $footer['border_style'] ?? '', $footer['border_width'] ?? '', $footer['border_color'] ?? '' );
				if ( $fb !== '' ) { $ft[] = "border-top:{$fb} !important"; }
				if ( $ft ) { $utility_rules[ "{$sel} > table > tfoot > tr > th,{$sel} > table > tfoot > tr > td" ] = implode( ';', $ft ) . ';'; }

				/* ---- caption ---- */
				$cp = array();
				$cc = $resolve_btn_color( $caption['color'] ?? '' ); if ( $cc !== '' ) { $cp[] = "color:{$cc} !important"; }
				$cfs = $tp_len( $caption['font_size'] ?? '' );       if ( $cfs !== '' ) { $cp[] = "font-size:{$cfs} !important"; }
				if ( ! empty( $caption['font_style'] ) )             { $cp[] = 'font-style:' . preg_replace( '/[^a-z]/i', '', (string) $caption['font_style'] ) . ' !important'; }
				if ( $cp ) { $utility_rules[ "{$sel} caption" ] = implode( ';', $cp ) . ';'; }

				/* ---- freeform custom CSS ---- */
				$custom_css = isset( $tp['custom_css'] ) ? (string) $tp['custom_css'] : '';
				if ( trim( $custom_css ) !== '' ) {
					$custom_css = preg_replace( '#</?(style|script)[^>]*>#i', '', $custom_css );
					$custom_css = str_replace( array( '<', '>' ), '', $custom_css );
					$button_extra_css .= "\n" . unysonplus_scope_preset_css( $custom_css, $sel );
				}
			}
		}

		// --- Custom hover animations -> .btnfx-c-{slug} rules ---
		// User-authored effects from the SHARED library (Theme Settings → Components → Hover
		// Animations — one list for buttons and boxes). Their CSS uses {{SELECTOR}}/{{ANIM}}
		// tokens ({{BTN}} still accepted), is scrubbed of markup/script tricks, and is
		// appended to the preset stylesheet (loaded front end + admin), so they appear
		// in the Button shortcode's Hover Animation dropdown next to the built-ins.
		$custom_anims  = function_exists( 'unysonplus_get_custom_hover_animations' ) ? unysonplus_get_custom_hover_animations() : array();
		$anim_slug_map = function_exists( 'unysonplus_custom_hover_animation_slug_map' ) ? unysonplus_custom_hover_animation_slug_map() : array();
		if ( is_array( $custom_anims ) ) {
			foreach ( $custom_anims as $ca ) {
				if ( ! is_array( $ca ) || empty( $ca['id'] ) ) { continue; }
				$id = preg_replace( '/[^a-zA-Z0-9_-]/', '', (string) $ca['id'] );
				if ( $id === '' || ! isset( $anim_slug_map[ $id ] ) ) { continue; }
				$slug = $anim_slug_map[ $id ];

				$anim_css = isset( $ca['css'] ) ? (string) $ca['css'] : '';
				if ( trim( $anim_css ) === '' ) { continue; }

				// Scrub: no markup, no script/import/expression/protocol tricks.
				$anim_css = preg_replace( '#</?(style|script)[^>]*>#i', '', $anim_css );
				$anim_css = str_replace( array( '<', '>' ), '', $anim_css );
				$anim_css = preg_replace( '/@import\b/i', '', $anim_css );
				$anim_css = preg_replace( '/javascript\s*:/i', '', $anim_css );
				$anim_css = preg_replace( '/expression\s*\(/i', '', $anim_css );

				// Tokens -> concrete, per-entry namespaced selectors ({{BTN}} = legacy alias of {{SELECTOR}}).
				$anim_css = unysonplus_scope_preset_css( $anim_css, ".btnfx-c-{$slug}", array( '{{ANIM}}' => "btnfxc-{$slug}" ) );

				$button_extra_css .= "\n" . $anim_css;
			}
		}

		// --- Background Patterns -> scoped `.pattern-{slug}` blocks (Theme Settings →
		// Components → Background Patterns). Each saved pattern's pasted CSS is scoped to
		// `.pattern-{slug}` and its @keyframes / SVG-filter ids namespaced by
		// unysonplus_pattern_scope(), then appended RAW (it's a full block — its own rules +
		// @keyframes + @media — not a single selector→decls entry, so it can't go through
		// $utility_rules). The pattern's HTML + SVG defs are emitted by the render layer
		// (Section / Container / body); here we only emit the CSS so the classes exist. ---
		$patterns  = function_exists( 'unysonplus_get_pattern_presets' )     ? unysonplus_get_pattern_presets()     : array();
		$pat_slugs = function_exists( 'unysonplus_pattern_preset_slug_map' ) ? unysonplus_pattern_preset_slug_map() : array();
		if ( is_array( $patterns ) && ! empty( $patterns ) && function_exists( 'unysonplus_pattern_scope' ) ) {
			// Base layer mechanics (emitted once): the pattern renders as an aria-hidden
			// `.pattern-layer` behind the host's content. The host carries `.upw-has-pattern`
			// (Section / Container / body wrapper); its non-layer children ride above at z-index 1.
			$button_extra_css .= "\n.pattern-layer{position:absolute;inset:0;z-index:0;overflow:hidden;pointer-events:none;}"
				. "\n.pattern-layer--fixed{position:fixed;z-index:-1;}" // whole-site background (behind everything)
				. "\n.upw-has-pattern{position:relative;}"
				. "\n.upw-has-pattern>:not(.pattern-layer):not(.sc-shape-divider){position:relative;z-index:1;}";

			foreach ( $patterns as $p ) {
				if ( ! is_array( $p ) || empty( $p['id'] ) ) { continue; }
				$id = preg_replace( '/[^a-zA-Z0-9_-]/', '', (string) $p['id'] );
				if ( $id === '' || ! isset( $pat_slugs[ $id ] ) ) { continue; }

				$css_in = isset( $p['css'] ) ? (string) $p['css'] : '';
				if ( trim( $css_in ) === '' ) { continue; }

				$scoped = unysonplus_pattern_scope(
					isset( $p['html'] ) ? (string) $p['html'] : '',
					$css_in,
					$pat_slugs[ $id ]
				);
				if ( ! empty( $scoped['css'] ) ) {
					$button_extra_css .= "\n" . trim( $scoped['css'] );
				}
			}
		}

		// --- Image Styles -> `.imgs-{slug}` token bundles + one shared `.imgs-wrap` base ---
		// Token-bundle model: each preset emits ONLY CSS custom properties; the single
		// base rule (emitted once) consumes them so radius / mask / filter / scrim apply
		// uniformly to any element's image wrapper. A power user overrides one var in an
		// element's Custom CSS. Angular masks use clip-path; organic masks use a
		// self-contained SVG data-URI (CSP-safe); duotone is a grayscale image + a
		// mix-blend `color` tint layer.
		$image_styles = function_exists( 'unysonplus_get_image_style_presets' )      ? unysonplus_get_image_style_presets()      : array();
		$imgs_slugs   = function_exists( 'unysonplus_image_style_preset_slug_map' )  ? unysonplus_image_style_preset_slug_map()  : array();
		if ( is_array( $image_styles ) && ! empty( $image_styles ) ) {
			$imgs_aspect  = array( '1-1' => '1/1', '4-3' => '4/3', '3-2' => '3/2', '16-9' => '16/9', '3-4' => '3/4' );
			$imgs_filter  = array(
				'grayscale' => 'grayscale(1)', 'sepia' => 'sepia(.7)', 'contrast' => 'contrast(1.4)',
				'saturate'  => 'saturate(1.8)', 'blur' => 'blur(2px)', 'duotone' => 'grayscale(1) contrast(1.05)',
			);
			// Shape / mask now comes from the SHARED mask library (also used by Image Box).
			$imgs_masklib = function_exists( 'sc_image_mask_library' ) ? sc_image_mask_library() : array();
			// Shared base rule (once). Class on the image WRAPPER; the <img> inside reads the
			// inherited custom props; ::before = duotone tint, ::after = scrim; isolation
			// contains the blend so it can't leak to siblings.
			// overflow LEVER, default VISIBLE: the wrapper no longer clips by default, so a box-shadow /
			// glow on the image renders instead of being cut at the wrapper box. This is safe because the
			// <img> carries its own border-radius (stays rounded without the clip) and no built-in image
			// style relies on the wrapper clip (crop = object-fit, masks shape the <img>). The ONE case
			// that still needs clipping is a hover-ZOOM crop (`:hover img{transform:scale(...)}`) — set
			// `--imgs-overflow:hidden` on that image so the zoom stays inside the frame.
			$button_extra_css .= "\n.imgs-wrap{position:relative;display:block;isolation:isolate;overflow:var(--imgs-overflow,visible);border-radius:var(--imgs-radius,0);corner-shape:var(--imgs-corner,round)}"
				// NOTE: aspect-ratio + object-fit are intentionally NOT here. They are emitted
				// per-slug below, ONLY for presets that define a crop (an aspect ratio or a square
				// mask). A blanket `aspect-ratio:var(--imgs-aspect,auto)` mis-sizes a fixed-dimension
				// <img> (the `auto` fallback made a 560px-wide photo render ~1500px tall), so non-crop
				// styles (rounded/pill/filters/scrim) must keep the image's natural ratio.
				. "\n.imgs-wrap>img,.imgs-wrap img{display:block;width:100%;height:auto;border-radius:var(--imgs-radius,0);corner-shape:var(--imgs-corner,round);filter:var(--imgs-filter,none);clip-path:var(--imgs-clip,none);-webkit-mask-image:var(--imgs-mask,none);mask-image:var(--imgs-mask,none);-webkit-mask-size:contain;mask-size:contain;-webkit-mask-repeat:no-repeat;mask-repeat:no-repeat;-webkit-mask-position:center;mask-position:center}"
				. "\n.imgs-wrap::before{content:'';position:absolute;inset:0;border-radius:var(--imgs-radius,0);corner-shape:var(--imgs-corner,round);background:var(--imgs-duo,transparent);mix-blend-mode:color;pointer-events:none}"
				. "\n.imgs-wrap::after{content:'';position:absolute;inset:0;border-radius:var(--imgs-radius,0);corner-shape:var(--imgs-corner,round);background:var(--imgs-scrim,transparent);pointer-events:none}";

			foreach ( $image_styles as $s ) {
				if ( ! is_array( $s ) || empty( $s['id'] ) ) { continue; }
				$id = preg_replace( '/[^a-zA-Z0-9_-]/', '', (string) $s['id'] );
				if ( $id === '' || ! isset( $imgs_slugs[ $id ] ) ) { continue; }
				$slug = $imgs_slugs[ $id ];
				$vars = array();
				$aspect_css = ''; // set when this preset defines a crop (aspect ratio / square mask)

				$ar = isset( $s['aspect'] ) ? (string) $s['aspect'] : 'auto';
				if ( isset( $imgs_aspect[ $ar ] ) ) { $vars[] = '--imgs-aspect:' . $imgs_aspect[ $ar ]; $aspect_css = $imgs_aspect[ $ar ]; }

				/* Shape / Mask from the shared library: radius → --imgs-radius, clip → --imgs-clip,
				   svg → --imgs-mask; a "square" shape forces --imgs-aspect:1/1 (emitted AFTER the
				   aspect field so it wins). mask=none uses the simple custom `radius` field. */
				// mask is a multi-picker { mask:'key', custom:{custom_svg,custom_clip} } — tolerate a legacy scalar.
				$mraw = isset( $s['mask'] ) ? $s['mask'] : 'none';
				$mask = is_array( $mraw ) ? ( isset( $mraw['mask'] ) ? (string) $mraw['mask'] : 'none' ) : (string) $mraw;
				$mdef = isset( $imgs_masklib[ $mask ] ) ? $imgs_masklib[ $mask ] : array( 'kind' => 'none' );
				$mask_square = false;
				if ( $mask === 'custom' ) {
					$mcustom = ( is_array( $mraw ) && isset( $mraw['custom'] ) && is_array( $mraw['custom'] ) ) ? $mraw['custom'] : array();
					$c_svg  = trim( (string) ( isset( $mcustom['custom_svg'] ) ? $mcustom['custom_svg'] : '' ) );
					$c_clip = trim( (string) ( isset( $mcustom['custom_clip'] ) ? $mcustom['custom_clip'] : '' ) );
					if ( $c_svg !== '' ) {
						if ( stripos( $c_svg, '<svg' ) !== false ) {
							// Prefer the strong core allowlist sanitiser (always loaded); the image-box
							// denylist / naive regex are only fallbacks (never hit on a normal build).
							$clean = function_exists( 'fw_upw_sanitize_svg' )
								? fw_upw_sanitize_svg( $c_svg )
								: ( function_exists( 'sc_imgbox_sanitize_svg' ) ? sc_imgbox_sanitize_svg( $c_svg ) : preg_replace( '#<(script|style)[^>]*>.*?</\1>#is', '', $c_svg ) );
							if ( trim( (string) $clean ) !== '' ) { $vars[] = '--imgs-mask:url("data:image/svg+xml,' . rawurlencode( $clean ) . '")'; }
						} else {
							$u = preg_replace( '/["\'\s()]/', '', $c_svg ); // url-safe
							if ( $u !== '' ) { $vars[] = '--imgs-mask:url("' . $u . '")'; }
						}
					} elseif ( $c_clip !== '' ) {
						$clip = function_exists( 'sc_imgbox_sanitize_clip' ) ? sc_imgbox_sanitize_clip( $c_clip ) : preg_replace( '/[^a-zA-Z0-9%.,()\/\s"\'#-]/', '', $c_clip );
						if ( trim( (string) $clip ) !== '' ) { $vars[] = '--imgs-clip:' . $clip; }
					}
				} elseif ( $mdef['kind'] === 'radius' ) {
					$vars[] = '--imgs-radius:' . $mdef['value'];
					$mask_square = ! empty( $mdef['square'] );
				} elseif ( $mdef['kind'] === 'clip' ) {
					$vars[] = '--imgs-clip:' . $mdef['value'];
					$mask_square = ! empty( $mdef['square'] );
				} elseif ( $mdef['kind'] === 'svg' && ! empty( $mdef['value'] ) ) {
					$vars[] = '--imgs-mask:' . $mdef['value'];
					$mask_square = ! empty( $mdef['square'] );
				} else {
					// mask = none → simple custom corner radius, if any.
					$rad = $len( isset( $s['radius'] ) ? (string) $s['radius'] : '' );
					if ( $rad !== '' ) { $vars[] = '--imgs-radius:' . $rad; }
				}
				if ( $mask_square ) { $vars[] = '--imgs-aspect:1/1'; $aspect_css = '1/1'; }
				// Corner Smoothing (7c): reshapes whatever rounded corners the radius or a radius mask gave.
				$imgs_cs = unysonplus_corner_shape_decl( isset( $s['corner_smoothing'] ) ? $s['corner_smoothing'] : '' );
				if ( $imgs_cs !== '' ) { $vars[] = '--imgs-corner:' . substr( $imgs_cs, strlen( 'corner-shape:' ) ); }

				$filter = isset( $s['filter'] ) ? (string) $s['filter'] : 'none';
				if ( isset( $imgs_filter[ $filter ] ) ) { $vars[] = '--imgs-filter:' . $imgs_filter[ $filter ]; }
				if ( $filter === 'duotone' ) {
					$duo = $resolve_btn_color( isset( $s['duo_color'] ) ? $s['duo_color'] : '' );
					if ( $duo !== '' ) { $vars[] = '--imgs-duo:' . $duo; }
				}

				$scrim = isset( $s['scrim'] ) ? (string) $s['scrim'] : 'none';
				if ( $scrim !== 'none' ) {
					$sc = $resolve_btn_color( isset( $s['scrim_color'] ) ? $s['scrim_color'] : '' );
					if ( $sc === '' ) { $sc = '#0b0b0f'; }
					$grad = array(
						'bottom' => "linear-gradient(180deg,transparent 55%,{$sc})",
						'top'    => "linear-gradient(0deg,transparent 55%,{$sc})",
						'radial' => "radial-gradient(120% 100% at 50% 100%,{$sc},transparent 60%)",
					);
					if ( isset( $grad[ $scrim ] ) ) { $vars[] = '--imgs-scrim:' . $grad[ $scrim ]; }
				}

				if ( ! empty( $vars ) ) {
					$button_extra_css .= "\n.imgs-{$slug}{" . implode( ';', $vars ) . ";}";
				}

				// Crop presets only: give the <img> the ratio box + object-fit. Emitted here (not in
				// the shared base rule) so non-crop styles keep the image's natural ratio and a
				// fixed-width <img> isn't stretched by an `aspect-ratio:auto` fallback.
				if ( $aspect_css !== '' ) {
					$button_extra_css .= "\n.imgs-{$slug}>img,.imgs-{$slug} img{aspect-ratio:{$aspect_css};object-fit:cover;}";
				}

				/* ---- freeform per-preset Custom CSS (advanced) ----
				   {{SELECTOR}} → the wrapper class .imgs-{slug}; sanitised like the Box
				   Preset custom CSS (no <style>/<script>, no raw angle brackets). */
				$imgs_css = isset( $s['custom_css'] ) ? (string) $s['custom_css'] : '';
				if ( trim( $imgs_css ) !== '' ) {
					$imgs_css = preg_replace( '#</?(style|script)[^>]*>#i', '', $imgs_css );
					$imgs_css = str_replace( array( '<', '>' ), '', $imgs_css );
					$button_extra_css .= "\n" . unysonplus_scope_preset_css( $imgs_css, ".imgs-{$slug}" );
				}
			}
		}

		// --- Spacing scale -> CSS variables + Bootstrap-class overrides ---
		// Emits `:root { --spacer-{slug} }` plus utility rules that override
		// Bootstrap's `.m-N` / `.p-N` / `.mt-N` etc. Our presets-css now loads
		// AFTER Bootstrap (`unysonplus_enqueue_preset_css` hooks priority 20
		// in `framework/includes/bootstrap.php`'s sibling
		// `unysonplus_enqueue_bootstrap` at priority 5), so plain `.m-N` at
		// the same specificity as Bootstrap's `.m-N` wins via source order
		// — no `:root` boost needed. We keep `!important` because user-saved
		// custom slugs (`.m-huge` etc.) need to win over any utility rule
		// regardless of cascading order from child themes or theme overrides.
		//
		// Rules are emitted in by-property order (least-specific shorthand
		// first, single-side last) so that, with equal specificity, source
		// order makes `.mt-N` reliably override `.m-M`. Matches Bootstrap's
		// own utility ordering so users get the same mental model.
		// Per-breakpoint spacing utilities (mobile-first). The base layer (no
		// infix) is emitted flat into $utility_rules and applies at all widths;
		// the responsive layers (md ≥768px, lg ≥992px) are stashed in
		// $responsive_spacing keyed by min-width and emitted inside @media blocks
		// further down. The spacing option type's per-device tabs save
		// breakpoint-infixed class names (`m-md-3`, `pt-lg-2`, `m-xl-3`) that these
		// rules back. md/lg/xl are emitted (the tiers the control exposes); sm/xxl
		// can be added here if the UI ever grows them.
		$responsive_spacing = array();
		$spacing_scale = function_exists( 'unysonplus_get_spacing_scale' ) ? unysonplus_get_spacing_scale() : array();
		if ( is_array( $spacing_scale ) ) {
			$prop_order = array( 'm', 'mx', 'my', 'mt', 'mb', 'ms', 'me',
			                     'p', 'px', 'py', 'pt', 'pb', 'ps', 'pe' );

			// Build the ordered selector→body map for one breakpoint infix
			// ('' = base, 'md', 'lg'). Body is identical across breakpoints;
			// only the selector carries the Bootstrap infix.
			$build_spacing = function ( $infix ) use ( $spacing_scale, $prop_order, &$tokens ) {
				$buckets = array_fill_keys( $prop_order, array() );
				$seg     = ( $infix === '' ) ? '' : '-' . $infix;

				foreach ( $spacing_scale as $entry ) {
					if ( ! is_array( $entry ) ) { continue; }
					if ( ! isset( $entry['name'] ) || $entry['name'] === '' ) { continue; }
					// Arbitrary-value scale entries (name like `[40px]`) render via the per-page
					// dynamic-CSS arbitrary-spacing handler, not this global utility gen — a
					// `--spacer-[40px]` custom-property name is invalid, and the class must stay
					// escaped as `.pt-\[40px\]`. Skipping here keeps ONE class + one render path
					// (the same `pt-[40px]` the Site Converter emits).
					if ( strpos( (string) $entry['name'], '[' ) !== false ) { continue; }
					if ( ! isset( $entry['size'] ) || $entry['size'] === '' ) { continue; }

					$slug = preg_replace( '/[^a-zA-Z0-9_-]/', '', (string) $entry['name'] );
					if ( $slug === '' ) { continue; }
					$slug = strtolower( $slug );

					$value = $entry['size'];
					$var   = "var(--spacer-{$slug})";

					// The --spacer-{slug} token is breakpoint-independent; emit it
					// once (on the base pass) into the shared $tokens map.
					if ( $infix === '' ) {
						$tokens[ "--spacer-{$slug}" ] = $value;
					}

					// Margin
					$buckets['m'][  ".m{$seg}-{$slug}"  ] = "margin:{$var} !important;";
					$buckets['mx'][ ".mx{$seg}-{$slug}" ] = "margin-right:{$var} !important;margin-left:{$var} !important;";
					$buckets['my'][ ".my{$seg}-{$slug}" ] = "margin-top:{$var} !important;margin-bottom:{$var} !important;";
					$buckets['mt'][ ".mt{$seg}-{$slug}" ] = "margin-top:{$var} !important;";
					$buckets['mb'][ ".mb{$seg}-{$slug}" ] = "margin-bottom:{$var} !important;";
					$buckets['ms'][ ".ms{$seg}-{$slug}" ] = "margin-inline-start:{$var} !important;";
					$buckets['me'][ ".me{$seg}-{$slug}" ] = "margin-inline-end:{$var} !important;";

					// Padding
					$buckets['p'][  ".p{$seg}-{$slug}"  ] = "padding:{$var} !important;";
					$buckets['px'][ ".px{$seg}-{$slug}" ] = "padding-right:{$var} !important;padding-left:{$var} !important;";
					$buckets['py'][ ".py{$seg}-{$slug}" ] = "padding-top:{$var} !important;padding-bottom:{$var} !important;";
					$buckets['pt'][ ".pt{$seg}-{$slug}" ] = "padding-top:{$var} !important;";
					$buckets['pb'][ ".pb{$seg}-{$slug}" ] = "padding-bottom:{$var} !important;";
					$buckets['ps'][ ".ps{$seg}-{$slug}" ] = "padding-inline-start:{$var} !important;";
					$buckets['pe'][ ".pe{$seg}-{$slug}" ] = "padding-inline-end:{$var} !important;";
				}

				$rules = array();
				foreach ( $prop_order as $prop ) {
					foreach ( $buckets[ $prop ] as $sel => $body ) {
						$rules[ $sel ] = $body;
					}
				}
				return $rules;
			};

			// Base layer → flat utility rules (all widths).
			foreach ( $build_spacing( '' ) as $sel => $body ) {
				$utility_rules[ $sel ] = $body;
			}

			// Responsive layers → @media (min-width) blocks. Keyed by min-width
			// so the emitter can sort ascending (md before lg) — at equal
			// specificity + !important, the later (larger) breakpoint wins where
			// both queries match, giving the correct mobile-first cascade.
			$responsive_spacing[768]  = $build_spacing( 'md' );
			$responsive_spacing[992]  = $build_spacing( 'lg' );
			$responsive_spacing[1200] = $build_spacing( 'xl' );
			// More screen sizes (breakpoints.php): Phone landscape / Wide / Full HD, only when the site edits them.
			// Keyed by width, so the emitter's ksort puts Phone landscape before Tablet (mobile-first).
			if ( function_exists( 'fw_breakpoints_more_enabled' ) && fw_breakpoints_more_enabled() ) {
				foreach ( array( 'sm', 'xxl', 'xxxl' ) as $xt ) {
					$responsive_spacing[ fw_breakpoint_min( $xt ) ] = $build_spacing( $xt );
				}
			}
		}

		// --- Gap scale -> CSS variables + row gutter override machinery ---
		// All three layers route through Bootstrap's `--bs-gutter-x` /
		// `--bs-gutter-y` custom properties so that Bootstrap's own
		// `.row > *` padding calc (and our `.fw-row > *` mirror in
		// `framework/extensions/builder/static/css/frontend-grid.css`) reads
		// the overridden values automatically — we never touch column
		// padding rules directly.
		//
		// Presets-css loads AFTER Bootstrap (priority 20 vs Bootstrap's 5),
		// so the cascade is decided by:
		//
		//   1. Site default (`.row, .fw-row`, specificity 0,1,0): beats
		//      Bootstrap's own `.row` on source order.
		//
		//   2. Per-section modifier (`.section--gap-{slug} .row`,
		//      specificity 0,2,0): beats the site default on specificity.
		//
		//   3. Per-row utility (`.g-{slug}` etc., specificity 0,1,0 + !important):
		//      `!important` beats the per-section modifier's higher
		//      specificity — this is the only layer that needs !important
		//      because users add `.g-N` to one specific row to override the
		//      section default it sits inside.
		$gap_scale = function_exists( 'unysonplus_get_gap_scale' ) ? unysonplus_get_gap_scale() : array();
		if ( is_array( $gap_scale ) && ! empty( $gap_scale ) ) {
			$default_gap   = function_exists( 'unysonplus_get_default_gap' )   ? unysonplus_get_default_gap()   : '';
			$default_gap_x = function_exists( 'unysonplus_get_default_gap_x' ) ? unysonplus_get_default_gap_x() : '';
			$default_gap_y = function_exists( 'unysonplus_get_default_gap_y' ) ? unysonplus_get_default_gap_y() : '';

			// Sanitize the picked slugs so a tampered DB value can't inject
			// arbitrary chars into a selector or var() reference.
			$default_gap   = preg_replace( '/[^a-zA-Z0-9_-]/', '', (string) $default_gap );
			$default_gap_x = preg_replace( '/[^a-zA-Z0-9_-]/', '', (string) $default_gap_x );
			$default_gap_y = preg_replace( '/[^a-zA-Z0-9_-]/', '', (string) $default_gap_y );

			// Tokens + utility / modifier classes per scale entry.
			$valid_slugs = array();
			foreach ( $gap_scale as $entry ) {
				if ( ! is_array( $entry ) ) { continue; }
				if ( ! isset( $entry['name'] ) || $entry['name'] === '' ) { continue; }
				if ( ! isset( $entry['size'] ) || $entry['size'] === '' ) { continue; }

				$slug = preg_replace( '/[^a-zA-Z0-9_-]/', '', (string) $entry['name'] );
				if ( $slug === '' ) { continue; }
				$slug = strtolower( $slug );

				$value = $entry['size'];
				$var   = "var(--gap-{$slug})";

				$tokens[ "--gap-{$slug}" ] = $value;
				$valid_slugs[ $slug ]      = true;

				// Per-row utility classes (override Bootstrap's stock `.g-N` AND
				// our per-section modifier). `!important` because the per-section
				// modifier below has higher specificity (0,2,0 > 0,1,0); without
				// !important the per-section rule would win on a row inside a
				// section, even though "user added .g-N to this specific row"
				// is the more intentional override.
				$utility_rules[ ".g-{$slug}" ]  = "--bs-gutter-x:{$var} !important;--bs-gutter-y:{$var} !important;";
				$utility_rules[ ".gx-{$slug}" ] = "--bs-gutter-x:{$var} !important;";
				$utility_rules[ ".gy-{$slug}" ] = "--bs-gutter-y:{$var} !important;";

				// Flexbox `gap:` utilities for the column / flexbox CONTENT gap (the space
				// between a column's stacked/inline elements). Distinct from the row-gutter
				// .g-* above and from Bootstrap's fixed .gap-N — these resolve to the theme
				// Gap-Scale var. Per-breakpoint, mobile-first: base applies at all widths;
				// md/lg go into the responsive @media blocks via $responsive_spacing.
				// House-namespaced `fw-gap-*` is the primary (emitted by the modern Div);
				// `sc-cgap-*` stays as an alias so existing markup + other shortcodes keep working.
				// Also expose the gap as `--fw-flex-gap` so a flex Div's width-span children can subtract it
				// from their width (a flex-wrap row of `50%` items + a gap would otherwise overflow and wrap
				// to one-per-row). Inherited by children; defaults to 0 where no gap class is present.
				$utility_rules[ ".fw-gap-{$slug}, .sc-cgap-{$slug}" ] = "gap:{$var} !important;--fw-flex-gap:{$var};";
				// …and publish it to the DIRECT CHILDREN as `--fw-parent-gap`: the span-width calc must read the ROW's gap,
				// but a cell that carries its own `fw-gap-*` (its column gap) redefined the inherited `--fw-flex-gap` on
				// itself — a 2-col row with 32px between 16px-gap cells subtracted 16, overflowed, and stacked to one
				// column (a real-site audit). A child-only var is never shadowed by the cell's own gap class.
				$utility_rules[ ".fw-gap-{$slug} > *, .sc-cgap-{$slug} > *" ] = "--fw-parent-gap:{$var};";
				if ( ! isset( $responsive_spacing[768] ) ) { $responsive_spacing[768] = array(); }
				if ( ! isset( $responsive_spacing[992] ) ) { $responsive_spacing[992] = array(); }
				if ( ! isset( $responsive_spacing[1200] ) ) { $responsive_spacing[1200] = array(); }
				$responsive_spacing[768][ ".fw-gap-md-{$slug}, .sc-cgap-md-{$slug}" ] = "gap:{$var} !important;--fw-flex-gap:{$var};";
				$responsive_spacing[768][ ".fw-gap-md-{$slug} > *, .sc-cgap-md-{$slug} > *" ] = "--fw-parent-gap:{$var};";
				$responsive_spacing[992][ ".fw-gap-lg-{$slug}, .sc-cgap-lg-{$slug}" ] = "gap:{$var} !important;--fw-flex-gap:{$var};";
				$responsive_spacing[992][ ".fw-gap-lg-{$slug} > *, .sc-cgap-lg-{$slug} > *" ] = "--fw-parent-gap:{$var};";
				$responsive_spacing[1200][ ".fw-gap-xl-{$slug}, .sc-cgap-xl-{$slug}" ] = "gap:{$var} !important;--fw-flex-gap:{$var};";
				$responsive_spacing[1200][ ".fw-gap-xl-{$slug} > *, .sc-cgap-xl-{$slug} > *" ] = "--fw-parent-gap:{$var};";

				// Per-section modifier classes — scope the gap to every .row
				// inside a section. No !important: specificity (0,2,0) beats
				// the site default's (0,1,0), and the per-row utility above
				// uses !important to win over us when needed.
				$utility_rules[ ".section--gap-{$slug} .row, .section--gap-{$slug} .fw-row" ]     = "--bs-gutter-x:{$var};--bs-gutter-y:{$var};";
				$utility_rules[ ".section--gap-x-{$slug} .row, .section--gap-x-{$slug} .fw-row" ] = "--bs-gutter-x:{$var};";
				$utility_rules[ ".section--gap-y-{$slug} .row, .section--gap-y-{$slug} .fw-row" ] = "--bs-gutter-y:{$var};";

				// Per-device overrides for the Section Gap (mobile-first). Emitted inside the
				// md / lg @media blocks (via $responsive_spacing) so a section can set a
				// different gap per breakpoint; they come after the base rule above, so at
				// their breakpoint they win on source order without needing !important.
				if ( ! isset( $responsive_spacing[768] ) ) { $responsive_spacing[768] = array(); }
				if ( ! isset( $responsive_spacing[992] ) ) { $responsive_spacing[992] = array(); }
				if ( ! isset( $responsive_spacing[1200] ) ) { $responsive_spacing[1200] = array(); }
				$responsive_spacing[768][ ".section--gap-md-{$slug} .row, .section--gap-md-{$slug} .fw-row" ] = "--bs-gutter-x:{$var};--bs-gutter-y:{$var};";
				$responsive_spacing[992][ ".section--gap-lg-{$slug} .row, .section--gap-lg-{$slug} .fw-row" ] = "--bs-gutter-x:{$var};--bs-gutter-y:{$var};";
				$responsive_spacing[1200][ ".section--gap-xl-{$slug} .row, .section--gap-xl-{$slug} .fw-row" ] = "--bs-gutter-x:{$var};--bs-gutter-y:{$var};";
				// Per-device Gap X / Y overrides (single-axis) — mirror the both-axis md/lg/xl above.
				$responsive_spacing[768][ ".section--gap-x-md-{$slug} .row, .section--gap-x-md-{$slug} .fw-row" ] = "--bs-gutter-x:{$var};";
				$responsive_spacing[992][ ".section--gap-x-lg-{$slug} .row, .section--gap-x-lg-{$slug} .fw-row" ] = "--bs-gutter-x:{$var};";
				$responsive_spacing[1200][ ".section--gap-x-xl-{$slug} .row, .section--gap-x-xl-{$slug} .fw-row" ] = "--bs-gutter-x:{$var};";
				$responsive_spacing[768][ ".section--gap-y-md-{$slug} .row, .section--gap-y-md-{$slug} .fw-row" ] = "--bs-gutter-y:{$var};";
				$responsive_spacing[992][ ".section--gap-y-lg-{$slug} .row, .section--gap-y-lg-{$slug} .fw-row" ] = "--bs-gutter-y:{$var};";
				$responsive_spacing[1200][ ".section--gap-y-xl-{$slug} .row, .section--gap-y-xl-{$slug} .fw-row" ] = "--bs-gutter-y:{$var};";
				// The same gap classes for Phone landscape / Wide / Full HD (More screen sizes, breakpoints.php).
				if ( function_exists( 'fw_breakpoints_more_enabled' ) && fw_breakpoints_more_enabled() ) {
					foreach ( array( 'sm', 'xxl', 'xxxl' ) as $xt ) {
						$xw = fw_breakpoint_min( $xt );
						if ( ! isset( $responsive_spacing[ $xw ] ) ) { $responsive_spacing[ $xw ] = array(); }
						$responsive_spacing[ $xw ][ ".fw-gap-{$xt}-{$slug}, .sc-cgap-{$xt}-{$slug}" ] = "gap:{$var} !important;--fw-flex-gap:{$var};";
						$responsive_spacing[ $xw ][ ".fw-gap-{$xt}-{$slug} > *, .sc-cgap-{$xt}-{$slug} > *" ] = "--fw-parent-gap:{$var};";
						$responsive_spacing[ $xw ][ ".section--gap-{$xt}-{$slug} .row, .section--gap-{$xt}-{$slug} .fw-row" ] = "--bs-gutter-x:{$var};--bs-gutter-y:{$var};";
						$responsive_spacing[ $xw ][ ".section--gap-x-{$xt}-{$slug} .row, .section--gap-x-{$xt}-{$slug} .fw-row" ] = "--bs-gutter-x:{$var};";
						$responsive_spacing[ $xw ][ ".section--gap-y-{$xt}-{$slug} .row, .section--gap-y-{$xt}-{$slug} .fw-row" ] = "--bs-gutter-y:{$var};";
					}
				}
			}

			// Site-wide default gutter on every .row. Resolve the three fields
			// (Default Gap / Default Gap X / Default Gap Y) to a single
			// effective {X, Y} pair — X/Y win when set, fall through to
			// Default Gap otherwise — and emit one combined rule. No
			// !important: presets-css loads AFTER Bootstrap (priority 20 vs 5),
			// so this `.row` rule beats Bootstrap's stock `.row { --bs-gutter-x: 1.5rem }`
			// on source order at the same specificity.
			$eff_x = ( $default_gap_x !== '' && isset( $valid_slugs[ $default_gap_x ] ) ) ? $default_gap_x : ( ( $default_gap !== '' && isset( $valid_slugs[ $default_gap ] ) ) ? $default_gap : '' );
			$eff_y = ( $default_gap_y !== '' && isset( $valid_slugs[ $default_gap_y ] ) ) ? $default_gap_y : ( ( $default_gap !== '' && isset( $valid_slugs[ $default_gap ] ) ) ? $default_gap : '' );

			if ( $eff_x !== '' || $eff_y !== '' ) {
				$body = '';
				if ( $eff_x !== '' ) { $body .= "--bs-gutter-x:var(--gap-{$eff_x});"; }
				if ( $eff_y !== '' ) { $body .= "--bs-gutter-y:var(--gap-{$eff_y});"; }
				$utility_rules[ ".row, .fw-row" ] = $body;
			}
		}

		// --- Fluid typography for font-size preset tokens ---
		// Rewrite each --font-size-* token to an accessibility-safe clamp() that
		// scales from a mobile floor up to the authored size, replacing the old
		// single-breakpoint (max-width:767.98px) step-down (which left tablets on
		// desktop sizes). Non px/rem/em values are left untouched.
		if ( function_exists( 'unysonplus_fluid_font_clamp' ) && function_exists( 'unysonplus_mobile_font_size_scale' ) ) {
			foreach ( $tokens as $name => $value ) {
				if ( strpos( $name, '--font-size-' ) !== 0 ) { continue; }
				$desktop_px = function_exists( 'unysonplus_font_size_to_px' ) ? unysonplus_font_size_to_px( $value ) : null;
				if ( $desktop_px === null || $desktop_px <= 0 ) { continue; }
				$mobile_px = unysonplus_mobile_font_size_scale( $desktop_px, 'font_size_preset' );
				$clamp     = unysonplus_fluid_font_clamp( $desktop_px, $mobile_px );
				if ( $clamp !== null ) { $tokens[ $name ] = $clamp; }
			}
		}

		// Site-wide Custom CSS (the theme contributes its Theme Settings → Misc
		// → Custom CSS through this filter). Folded into the presets file so it
		// rides the same combiner-absorbed, cacheable handle and is no longer
		// emitted as its own inline <style> block in wp_head.
		/** Filters the global custom CSS string folded into the cacheable presets stylesheet. */
		$global_extra = trim( (string) apply_filters( 'unysonplus_global_css', '' ) );

		if ( empty( $tokens ) && empty( $utility_rules ) && $global_extra === '' ) { return ''; }

		if ( $pretty ) {
			$css = "";
			if ( ! empty( $tokens ) ) {
				$css .= ":root {\n";
				foreach ( $tokens as $name => $value ) { $css .= "\t{$name}: {$value};\n"; }
				$css .= "}\n";
			}
			if ( ! empty( $p3_tokens ) ) {
				$css .= "@media (color-gamut: p3) {\n@supports (color: color(display-p3 1 1 1)) {\n:root {\n";
				foreach ( $p3_tokens as $name => $value ) { $css .= "\t{$name}: {$value};\n"; }
				$css .= "}\n}\n}\n";
			}
			foreach ( $utility_rules as $sel => $body ) { $css .= "{$sel} { {$body} }\n"; }
			if ( ! empty( $responsive_spacing ) ) {
				ksort( $responsive_spacing, SORT_NUMERIC );
				foreach ( $responsive_spacing as $minw => $rules ) {
					if ( empty( $rules ) ) { continue; }
					$css .= "@media (min-width: {$minw}px) {\n";
					foreach ( $rules as $sel => $body ) { $css .= "\t{$sel} { {$body} }\n"; }
					$css .= "}\n";
				}
			}
			if ( ! empty( $button_extra_css ) ) { $css .= trim( $button_extra_css ) . "\n"; }
		} else {
			$css = '';
			if ( ! empty( $tokens ) ) {
				$css .= ':root{';
				foreach ( $tokens as $name => $value ) { $css .= $name . ':' . $value . ';'; }
				$css .= '}';
			}
			if ( ! empty( $p3_tokens ) ) {
				$css .= '@media (color-gamut:p3){@supports (color:color(display-p3 1 1 1)){:root{';
				foreach ( $p3_tokens as $name => $value ) { $css .= $name . ':' . $value . ';'; }
				$css .= '}}}';
			}
			foreach ( $utility_rules as $sel => $body ) { $css .= $sel . '{' . $body . '}'; }
			if ( ! empty( $responsive_spacing ) ) {
				ksort( $responsive_spacing, SORT_NUMERIC );
				foreach ( $responsive_spacing as $minw => $rules ) {
					if ( empty( $rules ) ) { continue; }
					$css .= '@media (min-width:' . $minw . 'px){';
					foreach ( $rules as $sel => $body ) { $css .= $sel . '{' . $body . '}'; }
					$css .= '}';
				}
			}
			if ( ! empty( $button_extra_css ) ) { $css .= trim( $button_extra_css ); }
		}

		// Classes (8f): after every preset rule, so a class beats a preset and an element's own settings beat both.
		if ( function_exists( 'unysonplus_style_classes_css' ) ) {
			$css .= unysonplus_style_classes_css();
		}

		// Colour Modes (8d): each mode re-binds the palette / surface variables for :root[data-fw-mode], .fw-mode-{slug}
		// and (the Dark mode) the visitor's toggle or device setting. After the tokens, before the site's Custom CSS.
		if ( function_exists( 'unysonplus_color_modes_css' ) ) {
			$css .= unysonplus_color_modes_css();
		}

		// Append site-wide Custom CSS last so it can override any preset rule.
		if ( $global_extra !== '' ) {
			$css .= ( $pretty ? "\n" : '' ) . $global_extra;
		}

		return $css;
	}
endif;

if ( ! function_exists( 'unysonplus_preset_css_hash' ) ) :
	/**
	 * Stable content hash of every input that drives the preset CSS.
	 * Used as the filename suffix so a preset change yields a new URL
	 * (auto cache-bust for browsers, CDN, and the Asset Optimizer combiner).
	 */
	function unysonplus_preset_css_hash() {
		$inputs = array(
			'schema'    => 28, // 28: Classes (8f); // 26-27: Colour Modes (8d), palette colours in preset CSS as var(); // bumped: corner smoothing (7c) on the image-style base rule, Text Style typography controls (7b), wide-gamut colour block (7d)
			'pretty'    => defined( 'WP_DEBUG' ) && WP_DEBUG,
			'global'    => (string) apply_filters( 'unysonplus_global_css', '' ),
			'fonts'     => function_exists( 'unysonplus_get_font_size_presets' )    ? unysonplus_get_font_size_presets()    : array(),
			'colors'    => function_exists( 'unysonplus_get_color_presets' )        ? unysonplus_get_color_presets()        : array(),
			'modes'     => function_exists( 'unysonplus_get_color_modes' )          ? unysonplus_get_color_modes()          : array(),
			'classes'   => function_exists( 'unysonplus_get_style_classes' )        ? unysonplus_get_style_classes()        : array(),
			'btn_color' => function_exists( 'unysonplus_get_button_color_presets' ) ? unysonplus_get_button_color_presets() : array(),
			'border'    => function_exists( 'unysonplus_get_border_presets' )       ? unysonplus_get_border_presets()       : array(),
			'table'     => function_exists( 'unysonplus_get_table_presets' )        ? unysonplus_get_table_presets()        : array(),
			'cwidths'   => function_exists( 'unysonplus_get_container_width_presets' ) ? unysonplus_get_container_width_presets() : array(),
			'btn_size'  => function_exists( 'unysonplus_get_button_size_presets' )  ? unysonplus_get_button_size_presets()  : array(),
			'btn_anim'  => function_exists( 'unysonplus_get_custom_hover_animations' ) ? unysonplus_get_custom_hover_animations() : array(),
			'spacing'   => function_exists( 'unysonplus_get_spacing_scale' )        ? unysonplus_get_spacing_scale()        : array(),
			'gap'       => function_exists( 'unysonplus_get_gap_scale' )            ? unysonplus_get_gap_scale()            : array(),
			'gap_def'   => function_exists( 'unysonplus_get_default_gap' )          ? unysonplus_get_default_gap()          : '',
			'gap_def_x' => function_exists( 'unysonplus_get_default_gap_x' )        ? unysonplus_get_default_gap_x()        : '',
			'gap_def_y' => function_exists( 'unysonplus_get_default_gap_y' )        ? unysonplus_get_default_gap_y()        : '',
			'patterns'  => function_exists( 'unysonplus_get_pattern_presets' )      ? unysonplus_get_pattern_presets()      : array(),
			'imgstyles' => function_exists( 'unysonplus_get_image_style_presets' ) ? unysonplus_get_image_style_presets() : array(),
			// Section Styles BUILD the .section--{slug} rules below (see the Section Style presets block),
			// so they must also be hashed here. While they were missing, editing a Section Style in Theme
			// Settings left the hash unchanged, unysonplus_ensure_preset_css_file() short-circuited on
			// file_exists(), and the front end kept serving the previous colours indefinitely - and a
			// RENAME was worse than a recolour, because the emitted selector changed while the cached file
			// did not, so sections fell back to the theme's hardcoded .section--alt|light|dark defaults.
			'sections'  => function_exists( 'unysonplus_get_section_style_presets' ) ? unysonplus_get_section_style_presets() : array(),
		);
		return substr( md5( wp_json_encode( $inputs ) ), 0, 12 );
	}
endif;

if ( ! function_exists( 'unysonplus_ensure_preset_css_file' ) ) :
	/**
	 * Ensures `wp-content/uploads/unysonplus/presets-{hash}.css` exists for the
	 * current preset state. Lazily purges stale `presets-*.css` files in the
	 * same directory whenever a new hash is generated.
	 *
	 * @return array|false ['url' => string, 'path' => string, 'hash' => string] on success,
	 *                     false on any filesystem failure (caller should fall back to inline).
	 */
	function unysonplus_ensure_preset_css_file() {
		$upload = wp_upload_dir();
		if ( ! empty( $upload['error'] ) ) {
			return false;
		}

		$hash = unysonplus_preset_css_hash();
		$dir  = trailingslashit( $upload['basedir'] ) . 'unysonplus/css';
		$file = 'presets-' . $hash . '.css';
		$path = $dir . '/' . $file;
		$url  = trailingslashit( $upload['baseurl'] ) . 'unysonplus/css/' . $file;

		if ( file_exists( $path ) ) {
			return array( 'url' => $url, 'path' => $path, 'hash' => $hash );
		}

		if ( ! wp_mkdir_p( $dir ) ) {
			return false;
		}

		// Build the CSS body and prepend a tiny header so the file is
		// self-describing when opened in DevTools.
		$css = unysonplus_build_presets_css_string();
		if ( $css === '' ) {
			return false;
		}
		$header = "/* unysonplus presets - auto-generated, do not edit. hash={$hash} */\n";

		// Self-heal: delete any other presets-*.css from a previous hash so the
		// uploads dir doesn't accumulate stale generations. Best-effort.
		$old_files = glob( $dir . '/presets-*.css' );
		if ( is_array( $old_files ) ) {
			foreach ( $old_files as $old ) {
				if ( $old !== $path ) {
					@unlink( $old );
				}
			}
		}

		$written = @file_put_contents( $path, $header . $css, LOCK_EX );
		if ( $written === false ) {
			return false;
		}

		return array( 'url' => $url, 'path' => $path, 'hash' => $hash );
	}
endif;

if ( ! function_exists( 'unysonplus_styling_presets_enabled' ) ) :
	/**
	 * Master switch for the whole styling layer (Styling tab + preset pickers +
	 * Component Presets editor + this preset stylesheet). Default ON. Off = the
	 * "bare, structure-only page builder" mode (Page Builder settings →
	 * Styling Presets). A non-null default short-circuits the ext-settings read so
	 * it never loads the settings schema (avoids firing fw_option_types_init early).
	 */
	function unysonplus_styling_presets_enabled() {
		if ( function_exists( 'fw_get_db_ext_settings_option' ) && function_exists( 'fw_ext' ) && fw_ext( 'page-builder' ) ) { // guard: page-builder must be active or fw_get_db_ext_settings_option() warns "Invalid extension" on a fresh install
			// Opt-OUT checkbox `disable_styling_presets` (default false = enabled).
			$disabled = fw_get_db_ext_settings_option( 'page-builder', 'disable_styling_presets', false );
			return ! ( $disabled === true || $disabled === '1' || $disabled === 1 || $disabled === 'yes' );
		}
		return true;
	}
endif;

if ( ! function_exists( 'unysonplus_enqueue_preset_css' ) ) :
	/**
	 * Enqueues the generated preset CSS file under the handle `unysonplus-presets`.
	 * Hooked early on wp_enqueue_scripts / admin_enqueue_scripts so the Asset
	 * Optimizer absorbs the handle at its priority-9999 pass.
	 *
	 * If the file write fails, the inline fallback below handles emission.
	 */
	function unysonplus_enqueue_preset_css() {
		if ( ! unysonplus_styling_presets_enabled() ) {
			return; // bare mode — no preset stylesheet
		}
		$file = unysonplus_ensure_preset_css_file();
		if ( $file === false ) {
			return;
		}
		// Pass null for $ver because the hash is already in the filename — no
		// need for a `?ver=` query string that would defeat the immutable URL.
		wp_enqueue_style( 'unysonplus-presets', $file['url'], array(), null );
	}
endif;

if ( ! function_exists( 'unysonplus_inline_preset_css_fallback' ) ) :
	/**
	 * Inline `<style id="unysonplus-presets">` fallback that only fires when
	 * the file-based enqueue didn't take (read-only filesystem, etc.).
	 *
	 * Hooked at wp_head / admin_head priority 2 — after wp_enqueue_scripts
	 * has run at priority 1 — so wp_style_is( 'enqueued' ) is reliable here.
	 */
	function unysonplus_inline_preset_css_fallback() {
		if ( ! unysonplus_styling_presets_enabled() ) {
			return; // bare mode — no preset stylesheet
		}
		if ( wp_style_is( 'unysonplus-presets', 'enqueued' ) ) {
			return;
		}
		$css = unysonplus_build_presets_css_string();
		if ( $css === '' ) {
			return;
		}
		echo '<style id="unysonplus-presets">' . $css . '</style>';
	}
endif;

// Late priority so presets land AFTER:
//   - Plugin-bundled Bootstrap (priority 5 in framework/includes/bootstrap.php)
//   - Theme stylesheets (priority 10 by convention)
//   - Plugin extension stylesheets (frontend-grid, breadcrumbs, forms — priority 10)
//   - Per-shortcode CSS (priority 30, hard-coded by Unyson's shortcodes
//     extension at framework/extensions/shortcodes/class-fw-extension-shortcodes.php
//     so it can `wp_add_inline_style('theme-style-handle', ...)` in
//     `fw_ext_shortcodes_enqueue_static:{name}` hooks)
//
// Priority 35 puts us past all four layers and gives child themes / late
// per-page customisations a clean window (priority 40+) to override presets.
// With presets winning source order, the spacing/gap utility rules drop
// their previous `:root` boost and (mostly) `!important` — see the cascade
// notes at the top of `unysonplus_build_presets_css_string()`.
add_action( 'wp_enqueue_scripts',    'unysonplus_enqueue_preset_css', 35 );
add_action( 'admin_enqueue_scripts', 'unysonplus_enqueue_preset_css', 35 );
add_action( 'wp_head',               'unysonplus_inline_preset_css_fallback', 99 );
add_action( 'admin_head',            'unysonplus_inline_preset_css_fallback', 99 );

if ( ! function_exists( 'unysonplus_hover_fx_parse_css' ) ) :
	/**
	 * Parse a stylesheet into top-level blocks: rules ({ media, selectors[], body }) and
	 * @keyframes ({ name, text }). @media blocks are flattened — their inner rules carry the
	 * media prelude. Comments stripped. Minimal, brace-matched; enough for hover-fx.css.
	 *
	 * @return array{ rules: array, keyframes: array }
	 */
	function unysonplus_hover_fx_parse_css( $css, $media = '' ) {
		$out = array( 'rules' => array(), 'keyframes' => array() );
		$css = preg_replace( '#/\*.*?\*/#s', '', (string) $css );
		$i = 0; $n = strlen( $css );
		while ( $i < $n ) {
			$open = strpos( $css, '{', $i );
			if ( $open === false ) { break; }
			$prelude = trim( substr( $css, $i, $open - $i ) );
			$depth = 1; $j = $open + 1;
			while ( $j < $n && $depth > 0 ) { $c = $css[ $j ]; if ( $c === '{' ) { $depth++; } elseif ( $c === '}' ) { $depth--; } $j++; }
			$body = substr( $css, $open + 1, $j - $open - 2 );
			$i = $j;
			if ( $prelude === '' ) { continue; }
			if ( preg_match( '/^@(?:-webkit-)?keyframes\s+([a-zA-Z0-9_-]+)/', $prelude, $km ) ) {
				$out['keyframes'][ $km[1] ] = $prelude . '{' . $body . '}';
			} elseif ( strpos( $prelude, '@media' ) === 0 || strpos( $prelude, '@supports' ) === 0 ) {
				$inner = unysonplus_hover_fx_parse_css( $body, $prelude );
				$out['rules']     = array_merge( $out['rules'], $inner['rules'] );
				$out['keyframes'] = array_merge( $out['keyframes'], $inner['keyframes'] );
			} elseif ( $prelude[0] !== '@' ) {
				$out['rules'][] = array( 'media' => $media, 'selectors' => array_map( 'trim', explode( ',', $prelude ) ), 'body' => trim( $body ) );
			}
		}
		return $out;
	}
endif;

if ( ! function_exists( 'unysonplus_hover_fx_css_for' ) ) :
	/**
	 * The CSS of ONE hover effect from the shared Hover Animations library, re-targeted onto
	 * $target (e.g. `.boxp-card`): a built-in `btnfx-*` is cloned from hover-fx.css (every rule
	 * whose selector list names the effect class, with that class swapped for $target, plus the
	 * @keyframes those rules animate); a custom `btnfx-c-{slug}` is re-rendered with
	 * {{SELECTOR}} = $target. This is how a Box Preset uses the same library as a button without
	 * any extra class on the element — the preset's own `.boxp-{slug}` carries the motion.
	 *
	 * @param string $fx     'btnfx-lift' | 'btnfx-c-pulse-ring' | …
	 * @param string $target the selector to re-target onto
	 * @return string CSS ('' when unknown)
	 */
	function unysonplus_hover_fx_css_for( $fx, $target ) {
		static $parsed = null;
		$fx     = preg_replace( '/[^a-z0-9-]/', '', strtolower( (string) $fx ) );
		$target = trim( (string) $target );
		if ( $fx === '' || $target === '' || ! preg_match( '/^[.#a-zA-Z0-9_ ,:>+~\[\]="\'-]+$/', $target ) ) { return ''; }

		// CUSTOM (shared library entry) → the same CSS the button gets, with the box as {{SELECTOR}}.
		if ( strpos( $fx, 'btnfx-c-' ) === 0 ) {
			if ( ! function_exists( 'unysonplus_get_custom_hover_animations' ) || ! function_exists( 'unysonplus_custom_hover_animation_slug_map' ) ) { return ''; }
			$want = substr( $fx, 8 );
			$map  = unysonplus_custom_hover_animation_slug_map();
			foreach ( unysonplus_get_custom_hover_animations() as $ca ) {
				if ( ! is_array( $ca ) || empty( $ca['id'] ) ) { continue; }
				$id = preg_replace( '/[^a-zA-Z0-9_-]/', '', (string) $ca['id'] );
				if ( $id === '' || ! isset( $map[ $id ] ) || $map[ $id ] !== $want ) { continue; }
				$css = isset( $ca['css'] ) ? (string) $ca['css'] : '';
				if ( trim( $css ) === '' ) { return ''; }
				$css = preg_replace( '#</?(style|script)[^>]*>#i', '', $css );
				$css = str_replace( array( '<', '>' ), '', $css );
				$css = preg_replace( '/@import\b/i', '', $css );
				$css = preg_replace( '/javascript\s*:/i', '', $css );
				$css = preg_replace( '/expression\s*\(/i', '', $css );
				// keyframes name = the button's (identical @keyframes emitted twice is harmless).
				return unysonplus_scope_preset_css( $css, $target, array( '{{ANIM}}' => "btnfxc-{$want}" ) );
			}
			return '';
		}

		// BUILT-IN → clone from hover-fx.css (parsed once per request).
		if ( $parsed === null ) {
			$file   = dirname( __DIR__ ) . '/extensions/shortcodes/shortcodes/button/static/css/hover-fx.css';
			$parsed = is_file( $file ) ? unysonplus_hover_fx_parse_css( (string) file_get_contents( $file ) ) : array( 'rules' => array(), 'keyframes' => array() );
		}
		$cls_re = '/\.' . preg_quote( $fx, '/' ) . '(?![a-zA-Z0-9_-])/';
		$out = ''; $anims = array(); $by_media = array();
		foreach ( $parsed['rules'] as $r ) {
			$sels = array();
			foreach ( $r['selectors'] as $sel ) { if ( preg_match( $cls_re, $sel ) ) { $sels[] = preg_replace( $cls_re, $target, $sel ); } }
			if ( ! $sels ) { continue; }
			$by_media[ $r['media'] ][] = implode( ',', $sels ) . '{' . $r['body'] . '}';
			if ( preg_match_all( '/animation(?:-name)?\s*:\s*([a-zA-Z0-9_-]+)/', $r['body'], $am ) ) { foreach ( $am[1] as $an ) { $anims[ $an ] = true; } }
		}
		if ( ! $by_media ) { return ''; }
		foreach ( $by_media as $media => $rules ) { $out .= ( $media !== '' ? $media . '{' . implode( '', $rules ) . '}' : implode( '', $rules ) ); }
		foreach ( array_keys( $anims ) as $an ) { if ( isset( $parsed['keyframes'][ $an ] ) ) { $out .= $parsed['keyframes'][ $an ]; } }
		// hover-fx.css guards reduced motion with a generic `[class*=btnfx-]` selector the clone above can't
		// carry (the box has no btnfx- class) — so neutralise the cloned motion for those users here.
		$out .= '@media (prefers-reduced-motion:reduce){' . $target . ',' . $target . ':hover{transition:none !important;transform:none !important;animation:none !important;}}';
		return $out;
	}
endif;
