<?php if ( ! defined( 'FW' ) ) die( 'Forbidden' );

/**
 * CSS for the extra tiers (roadmap 8e, More screen sizes): Phone landscape (`sm`), Wide (`xxl`) and Full HD (`xxxl`).
 *
 * The layout classes (fw-span-xl-6, fw-flex-xl-row, section--cols-xl-center …) exist in the static stylesheets for
 * md / lg / xl only. Rather than ship three more copies to every site, this file GENERATES them from the xl rules,
 * only on a site that turns More screen sizes on:
 *
 *   1. every rule inside an open-ended `@media (min-width:1200px)` block of the source sheets whose selector carries
 *      an `-xl` class infix is rewritten to `-sm` / `-xxl` / `-xxxl` (rules for a class the sheets already have, such
 *      as Bootstrap's fw-col-sm-6, are skipped);
 *   2. because a later sheet wins at equal specificity, the `sm` rules would beat the static md / lg / xl ones, so the
 *      md / lg / xl rules of the same class families are repeated after them (order: sm, md, lg, xl, xxl, xxxl).
 *
 * The result is cached in uploads/unysonplus/css/ (keyed by the sources' dates and the widths) and enqueued last.
 * Filter `fw:breakpoints:css_sources` to add a sheet.
 */

if ( ! function_exists( 'fw_breakpoints_css_sources' ) ) :
	function fw_breakpoints_css_sources() {
		$fw = fw_get_framework_directory( '' );
		return array_values( array_filter( (array) apply_filters( 'fw:breakpoints:css_sources', array(
			$fw . '/extensions/builder/static/css/frontend-grid.css',
			$fw . '/extensions/shortcodes/shortcodes/section/static/css/styles.css',
		) ), 'is_readable' ) );
	}
endif;

if ( ! function_exists( 'fw_breakpoints_css_blocks' ) ) :
	/**
	 * The open-ended min-width blocks of a stylesheet: [ [ 'min' => 768, 'rules' => [ [ selector, body ], … ] ], … ].
	 * Nested at-rules inside a block are skipped (the layout sheets have none).
	 */
	function fw_breakpoints_css_blocks( $css ) {
		$css    = preg_replace( '#/\*.*?\*/#s', '', $css );
		$blocks = array();
		if ( ! preg_match_all( '/@media\s*\(\s*min-width\s*:\s*(\d+)px\s*\)\s*\{/', $css, $m, PREG_OFFSET_CAPTURE ) ) {
			return $blocks;
		}
		foreach ( $m[0] as $i => $hit ) {
			$start = $hit[1] + strlen( $hit[0] );
			$depth = 1;
			$j     = $start;
			$len   = strlen( $css );
			while ( $depth > 0 && $j < $len ) {
				$c = $css[ $j ];
				if ( '{' === $c ) { $depth++; } elseif ( '}' === $c ) { $depth--; }
				$j++;
			}
			$body  = substr( $css, $start, $j - 1 - $start );
			$rules = array();
			if ( preg_match_all( '/([^{}@]+)\{([^{}]*)\}/', $body, $rm, PREG_SET_ORDER ) ) {
				foreach ( $rm as $r ) {
					$rules[] = array( trim( $r[1] ), trim( $r[2] ) );
				}
			}
			$blocks[] = array( 'min' => (int) $m[1][ $i ][0], 'rules' => $rules );
		}
		return $blocks;
	}
endif;

if ( ! function_exists( 'fw_breakpoints_css_build' ) ) :
	/** Build the extra-tier CSS from the source sheets (uncached). */
	function fw_breakpoints_css_build() {
		$infix_re = '/(?<=[a-z0-9])-xl(?=-|[^a-z0-9_-]|$)/';
		$family   = function ( $sel, $tier ) {
			// The class families in a selector for one tier: ".fw-span-md-6" -> "fw-span" (tier md).
			$out = array();
			if ( preg_match_all( '/\.([a-z][a-z0-9_-]*?)-' . $tier . '(?=-|[^a-z0-9_-]|$)/', $sel, $mm ) ) {
				foreach ( $mm[1] as $f ) { $out[ $f ] = true; }
			}
			return $out;
		};
		$existing = '';
		$by_min   = array();
		foreach ( fw_breakpoints_css_sources() as $file ) {
			$css       = (string) file_get_contents( $file );
			$existing .= $css;
			foreach ( fw_breakpoints_css_blocks( $css ) as $b ) {
				if ( ! isset( $by_min[ $b['min'] ] ) ) { $by_min[ $b['min'] ] = array(); }
				$by_min[ $b['min'] ] = array_merge( $by_min[ $b['min'] ], $b['rules'] );
			}
		}
		$xl_rules = array();
		foreach ( array( 1200 ) as $w ) {
			foreach ( isset( $by_min[ $w ] ) ? $by_min[ $w ] : array() as $r ) {
				if ( preg_match( $infix_re, $r[0] ) ) { $xl_rules[] = $r; }
			}
		}
		if ( ! $xl_rules ) {
			return '';
		}

		// One tier: rewrite the xl rules, dropping a selector part whose class the sheets already define.
		$tier_rules = function ( $tier ) use ( $xl_rules, $infix_re, $existing ) {
			$out = array();
			foreach ( $xl_rules as $r ) {
				$parts = array();
				foreach ( explode( ',', $r[0] ) as $part ) {
					if ( ! preg_match( $infix_re, $part ) ) { continue; } // a part with no -xl class is not tiered
					$new = preg_replace( $infix_re, '-' . $tier, trim( $part ) );
					if ( preg_match_all( '/\.([a-z][a-z0-9_-]*-' . $tier . '(?:-[a-z0-9_-]+)?)/', $new, $cm ) ) {
						$dup = false;
						foreach ( $cm[1] as $cls ) {
							if ( preg_match( '/\.' . preg_quote( $cls, '/' ) . '(?![a-z0-9_-])/', $existing ) ) { $dup = true; break; }
						}
						if ( $dup ) { continue; }
					}
					$parts[] = $new;
				}
				if ( $parts ) { $out[] = array( implode( ',', $parts ), $r[1] ); }
			}
			return $out;
		};
		$print = function ( $min, $rules ) {
			if ( ! $rules ) { return ''; }
			$css = '@media (min-width:' . (int) $min . 'px){';
			foreach ( $rules as $r ) { $css .= $r[0] . '{' . $r[1] . '}'; }
			return $css . "}\n";
		};

		$out = "/* Unyson+ More screen sizes (generated from the xl rules; breakpoints-css.php) */\n";

		// Phone landscape, then the md / lg / xl rules of the same families again so they still win above it.
		$sm = $tier_rules( 'sm' );
		$out .= $print( fw_breakpoint_min( 'sm' ), $sm );
		// A flex row's Responsive Collapse stacks its children to full width below Tablet (with !important). A width
		// set for Phone landscape is an explicit choice for 576-767px, so it beats the collapse there.
		$beat = array();
		foreach ( $sm as $r ) {
			if ( ! preg_match( '/^\.(fw-span|fw-fifth|fw-w)-sm-[a-z0-9_-]+$/', $r[0] ) ) { continue; }
			$decl = array();
			foreach ( array_filter( array_map( 'trim', explode( ';', $r[1] ) ) ) as $d ) {
				if ( 0 === stripos( $d, 'width:' ) && false !== strpos( $r[1], '--fw-span-pct' ) ) {
					// Keep the flex row's gap-aware width (frontend-grid.css: span % minus its share of the gap).
					$d = 'width:calc(var(--fw-span-pct,100%) - var(--fw-parent-gap,var(--fw-flex-gap,0px)) * (1 - var(--fw-span-frac,1)))';
				}
				$decl[] = ( 0 === strpos( $d, '--' ) || false !== stripos( $d, '!important' ) ) ? $d : $d . '!important';
			}
			$decl[] = 'flex-basis:auto!important';
			if ( false === stripos( $r[1], 'max-width' ) ) { $decl[] = 'max-width:none!important'; }
			$beat[] = array( '.fw-flex.fw-collapse > ' . $r[0], implode( ';', $decl ) );
		}
		if ( $beat ) {
			$out .= '@media (min-width:' . fw_breakpoint_min( 'sm' ) . 'px) and (max-width:' . ( fw_breakpoint_min( 'md' ) - 0.02 ) . 'px){';
			foreach ( $beat as $r ) { $out .= $r[0] . '{' . $r[1] . '}'; }
			$out .= "}
";
		}
		$fams = array();
		foreach ( $sm as $r ) { $fams += $family( $r[0], 'sm' ); }
		if ( $fams ) {
			foreach ( array( 'md' => 768, 'lg' => 992, 'xl' => 1200 ) as $t => $w ) {
				$again = array();
				foreach ( isset( $by_min[ $w ] ) ? $by_min[ $w ] : array() as $r ) {
					if ( array_intersect_key( $family( $r[0], $t ), $fams ) ) { $again[] = $r; }
				}
				$out .= $print( $w, $again );
			}
		}
		// Wide and Full HD come after everything, so they need no repeat.
		$out .= $print( fw_breakpoint_min( 'xxl' ), $tier_rules( 'xxl' ) );
		$out .= $print( fw_breakpoint_min( 'xxxl' ), $tier_rules( 'xxxl' ) );
		return $out;
	}
endif;

if ( ! function_exists( 'fw_breakpoints_css_file' ) ) :
	/** The cached file: [ 'path', 'url' ] (built on first use and whenever a source or a width changes), or null. */
	function fw_breakpoints_css_file() {
		if ( ! function_exists( 'fw_upw_uploads_dir' ) ) {
			return null;
		}
		$key = '';
		foreach ( fw_breakpoints_css_sources() as $f ) { $key .= $f . '|' . filemtime( $f ) . ';'; }
		$key .= wp_json_encode( fw_breakpoints() ) . '|' . filemtime( __FILE__ ); // a generator change rebuilds it too
		$hash = substr( md5( $key ), 0, 12 );
		$dir  = fw_upw_uploads_dir( 'css' );
		$path = $dir['path'] . '/breakpoints-more-' . $hash . '.css';
		if ( ! file_exists( $path ) ) {
			if ( ! wp_mkdir_p( $dir['path'] ) ) { return null; }
			foreach ( (array) glob( $dir['path'] . '/breakpoints-more-*.css' ) as $old ) { @unlink( $old ); }
			if ( false === @file_put_contents( $path, fw_breakpoints_css_build() ) ) { return null; }
		}
		return array( 'path' => $path, 'url' => $dir['url'] . '/breakpoints-more-' . $hash . '.css' );
	}
endif;

if ( ! function_exists( 'fw_breakpoints_css_enqueue' ) ) :
	/** Enqueued last (priority 9999), so the generated rules come after the sheets they were made from. */
	function fw_breakpoints_css_enqueue() {
		if ( ! function_exists( 'fw_breakpoints_more_enabled' ) || ! fw_breakpoints_more_enabled() ) {
			return;
		}
		$f = fw_breakpoints_css_file();
		if ( $f ) {
			wp_enqueue_style( 'fw-breakpoints-more', $f['url'], array(), (string) filemtime( $f['path'] ) );
		}
	}
	add_action( 'wp_enqueue_scripts', 'fw_breakpoints_css_enqueue', 9999 );
endif;
