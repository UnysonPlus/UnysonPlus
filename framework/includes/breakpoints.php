<?php if ( ! defined( 'FW' ) ) die( 'Forbidden' );

/**
 * The breakpoint map (roadmap 8e): ONE list of the responsive tiers, their minimum widths and labels, read by the
 * responsive option type, the device tabs, the CSS that responsive values become, the Live Editor and the Animation
 * Engine. Before it, the widths were copied out in about ten places.
 *
 * Mobile-first, Bootstrap-native keys: `base` applies at every width; each other tier is a min-width override, and an
 * empty tier takes the value of the next smaller one. `sm` (576) and `xxl` (1400) are the grid CSS's own tiers, so the
 * existing utility classes stay valid.
 *
 *   fw_breakpoints()            → [ key => [ 'min' => px, 'label' => …, 'short' => …, 'icon' => dashicon ] ] in order
 *   fw_breakpoint_keys()        → [ 'base', 'sm', 'md', 'lg', 'xl', 'xxl', 'xxxl' ]
 *   fw_breakpoint_min( $key )   → its min width (0 for base)
 *   fw_breakpoint_media( $key ) → '@media (min-width:768px)' ('' for base)
 *   fw_breakpoint_upper( $key ) → the max width up to the next tier ('' for the last), e.g. 991.98
 *
 * Filter `fw:breakpoints` to change the widths (keep the keys and their order).
 */

if ( ! function_exists( 'fw_breakpoints' ) ) :
	function fw_breakpoints() {
		static $bps = null;
		if ( null !== $bps ) {
			return $bps;
		}
		$bps = apply_filters( 'fw:breakpoints', array(
			'base' => array( 'min' => 0,    'label' => __( 'Phone', 'fw' ),           'short' => __( 'Phone', 'fw' ),     'icon' => 'smartphone' ),
			'sm'   => array( 'min' => 576,  'label' => __( 'Phone landscape', 'fw' ), 'short' => __( 'Landscape', 'fw' ), 'icon' => 'smartphone' ),
			'md'   => array( 'min' => 768,  'label' => __( 'Tablet', 'fw' ),          'short' => __( 'Tablet', 'fw' ),    'icon' => 'tablet' ),
			'lg'   => array( 'min' => 992,  'label' => __( 'Desktop', 'fw' ),         'short' => __( 'Desktop', 'fw' ),   'icon' => 'laptop' ),
			'xl'   => array( 'min' => 1200, 'label' => __( 'Large desktop', 'fw' ),   'short' => __( 'Large', 'fw' ),     'icon' => 'desktop' ),
			'xxl'  => array( 'min' => 1400, 'label' => __( 'Wide', 'fw' ),            'short' => __( 'Wide', 'fw' ),      'icon' => 'desktop' ),
			'xxxl' => array( 'min' => 1920, 'label' => __( 'Full HD', 'fw' ),         'short' => __( 'Full HD', 'fw' ),   'icon' => 'desktop' ),
		) );
		return $bps;
	}
endif;

if ( ! function_exists( 'fw_breakpoint_keys' ) ) :
	function fw_breakpoint_keys() {
		return array_keys( fw_breakpoints() );
	}
endif;

if ( ! function_exists( 'fw_breakpoint_min' ) ) :
	function fw_breakpoint_min( $key ) {
		$b = fw_breakpoints();
		return isset( $b[ $key ] ) ? (int) $b[ $key ]['min'] : 0;
	}
endif;

if ( ! function_exists( 'fw_breakpoint_media' ) ) :
	function fw_breakpoint_media( $key ) {
		$min = fw_breakpoint_min( $key );
		return $min > 0 ? '@media (min-width:' . $min . 'px)' : '';
	}
endif;

if ( ! function_exists( 'fw_breakpoint_upper' ) ) :
	/** The width just below the next tier (for a range "this tier only"), or '' for the last tier. */
	function fw_breakpoint_upper( $key ) {
		$keys = fw_breakpoint_keys();
		$i    = array_search( $key, $keys, true );
		if ( false === $i || ! isset( $keys[ $i + 1 ] ) ) {
			return '';
		}
		return ( fw_breakpoint_min( $keys[ $i + 1 ] ) - 0.02 );
	}
endif;

if ( ! function_exists( 'fw_breakpoints_js' ) ) :
	/** The map for scripts: [ { key, min, label, short } ] (printed as window.fwBreakpoints where it is needed). */
	function fw_breakpoints_js() {
		$out = array();
		foreach ( fw_breakpoints() as $k => $b ) {
			$out[] = array( 'key' => $k, 'min' => (int) $b['min'], 'label' => $b['label'], 'short' => $b['short'] );
		}
		return $out;
	}
endif;

if ( ! function_exists( 'fw_breakpoints_more_enabled' ) ) :
	/**
	 * True when the site edits the extra tiers (Phone landscape, Wide, Full HD): Theme Settings → General → Layout →
	 * More screen sizes. Off by default, so the editor keeps its four tabs. Filter `fw:breakpoints:more` to force it.
	 * Turning it off hides and ignores values saved for those tiers; it never deletes them.
	 */
	function fw_breakpoints_more_enabled() {
		static $on = null;
		if ( null === $on ) {
			$v = function_exists( 'fw_get_db_settings_option' ) ? fw_get_db_settings_option( 'general_layout/layout_more_breakpoints', 'no' ) : 'no';
			$on = (bool) apply_filters( 'fw:breakpoints:more', ( $v === 'yes' || $v === true || $v === '1' ) );
		}
		return $on;
	}
endif;

if ( ! function_exists( 'fw_breakpoints_core_keys' ) ) :
	/** The four tiers every site edits. */
	function fw_breakpoints_core_keys() {
		return array( 'base', 'md', 'lg', 'xl' );
	}
endif;

if ( ! function_exists( 'fw_breakpoints_active' ) ) :
	/** The tier keys this site edits, smallest first: the four core ones, plus sm / xxl / xxxl when More screen sizes is on. */
	function fw_breakpoints_active() {
		$more = fw_breakpoints_more_enabled();
		$out  = array();
		foreach ( fw_breakpoint_keys() as $k ) {
			if ( $more || in_array( $k, fw_breakpoints_core_keys(), true ) ) {
				$out[] = $k;
			}
		}
		return $out;
	}
endif;

if ( ! function_exists( 'fw_breakpoint_layers' ) ) :
	/** Active tiers as key => class infix ('' for base, '-md', '-xxl' …), smallest first: what a view loops over. */
	function fw_breakpoint_layers() {
		$out = array();
		foreach ( fw_breakpoints_active() as $k ) {
			$out[ $k ] = ( 'base' === $k ) ? '' : '-' . $k;
		}
		return $out;
	}
endif;

if ( ! function_exists( 'fw_breakpoint_wrap' ) ) :
	/** Wrap CSS rules in the tier's min-width media query (base returns them as they are). Takes a key or an infix. */
	function fw_breakpoint_wrap( $key_or_infix, $rules ) {
		$k = ltrim( (string) $key_or_infix, '-' );
		if ( '' === $k || 'base' === $k || '' === $rules ) {
			return $rules;
		}
		$m = fw_breakpoint_media( $k );
		return $m === '' ? $rules : $m . '{' . $rules . '}';
	}
endif;
