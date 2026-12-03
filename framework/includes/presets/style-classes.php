<?php if ( ! defined( 'FW' ) ) die( 'Forbidden' );

/**
 * Classes (roadmap 8f): named styles you give to elements. Styling a class restyles every element that has it.
 *
 * Saved in Theme Settings → Components → Classes (`style_classes`, an addable box). Each class has a name, optional
 * style fields (one list, unysonplus_style_class_fields(), drives the Theme Settings form, the CSS and the Live
 * Editor's class editor) and Custom CSS. A COMBO class names a base class (`extends`): it only applies to elements that
 * have both, and adds to the base (`.c-card.c-card-featured`).
 *
 * Elements carry their classes in the `style_classes` att (Advanced tab), printed as `c-{slug}` on the wrapper by
 * sc_build_wrapper_attr(). The CSS is part of the generated preset CSS, after the presets, so for one property the
 * order is: preset < class < combo class < the element's own settings.
 */

if ( ! function_exists( 'unysonplus_style_class_slug' ) ) :
	function unysonplus_style_class_slug( $name ) {
		return trim( preg_replace( '/[^a-z0-9]+/', '-', strtolower( (string) $name ) ), '-' );
	}
endif;

if ( ! function_exists( 'unysonplus_style_class_fields' ) ) :
	/**
	 * The style fields a class can set: key => [ label, kind (color|length|text|select), css property, group,
	 * choices (select), hover (applies on :hover) ].
	 */
	function unysonplus_style_class_fields() {
		$sel = function ( $choices ) { return array_merge( array( '' => __( '—', 'fw' ) ), $choices ); };
		return apply_filters( 'unysonplus_style_class_fields', array(
			'color'          => array( __( 'Text colour', 'fw' ), 'color', 'color', 'colors' ),
			'bg'             => array( __( 'Background', 'fw' ), 'color', 'background-color', 'colors' ),
			'border_color'   => array( __( 'Border colour', 'fw' ), 'color', 'border-color', 'colors' ),
			'hover_color'    => array( __( 'Text colour on hover', 'fw' ), 'color', 'color', 'colors', null, true ),
			'hover_bg'       => array( __( 'Background on hover', 'fw' ), 'color', 'background-color', 'colors', null, true ),
			'padding'        => array( __( 'Padding', 'fw' ), 'length', 'padding', 'box' ),
			'margin'         => array( __( 'Margin', 'fw' ), 'length', 'margin', 'box' ),
			'border_width'   => array( __( 'Border width', 'fw' ), 'length', 'border-width', 'box' ),
			'border_style'   => array( __( 'Border style', 'fw' ), 'select', 'border-style', 'box', $sel( array( 'solid' => __( 'Solid', 'fw' ), 'dashed' => __( 'Dashed', 'fw' ), 'dotted' => __( 'Dotted', 'fw' ), 'none' => __( 'None', 'fw' ) ) ) ),
			'radius'         => array( __( 'Corner radius', 'fw' ), 'length', 'border-radius', 'box' ),
			'shadow'         => array( __( 'Shadow', 'fw' ), 'text', 'box-shadow', 'box' ),
			'max_width'      => array( __( 'Max width', 'fw' ), 'length', 'max-width', 'box' ),
			'font_size'      => array( __( 'Font size', 'fw' ), 'length', 'font-size', 'type' ),
			'font_weight'    => array( __( 'Font weight', 'fw' ), 'select', 'font-weight', 'type', $sel( array( '300' => '300', '400' => '400', '500' => '500', '600' => '600', '700' => '700', '800' => '800' ) ) ),
			'line_height'    => array( __( 'Line height', 'fw' ), 'length', 'line-height', 'type' ),
			'letter_spacing' => array( __( 'Letter spacing', 'fw' ), 'length', 'letter-spacing', 'type' ),
			'text_align'     => array( __( 'Text align', 'fw' ), 'select', 'text-align', 'type', $sel( array( 'left' => __( 'Left', 'fw' ), 'center' => __( 'Centre', 'fw' ), 'right' => __( 'Right', 'fw' ) ) ) ),
			'text_transform' => array( __( 'Letter case', 'fw' ), 'select', 'text-transform', 'type', $sel( array( 'none' => __( 'As typed', 'fw' ), 'uppercase' => __( 'UPPERCASE', 'fw' ), 'capitalize' => __( 'Capitalise', 'fw' ) ) ) ),
			'opacity'        => array( __( 'Opacity', 'fw' ), 'text', 'opacity', 'type' ),
		) );
	}
endif;

if ( ! function_exists( 'unysonplus_style_class_value' ) ) :
	/** One field's value as CSS ('' when empty or unsafe). Colours may be a palette slug, a compact value or a colour. */
	function unysonplus_style_class_value( $kind, $v ) {
		if ( $kind === 'color' ) {
			if ( is_array( $v ) || ( is_string( $v ) && preg_match( '/^[a-z0-9-]+$/', $v ) && function_exists( 'unysonplus_color_preset_slug_map' ) && isset( unysonplus_color_preset_slug_map()[ $v ] ) ) ) {
				$c = function_exists( 'unysonplus_resolve_preset_color_css' ) ? unysonplus_resolve_preset_color_css( $v ) : '';
				if ( $c !== '' ) { return $c; }
				if ( is_array( $v ) ) { return ''; }
			}
		}
		if ( is_array( $v ) ) {
			$v = isset( $v['value'] ) ? $v['value'] . ( isset( $v['unit'] ) ? $v['unit'] : '' ) : '';
		}
		$v = trim( (string) $v );
		if ( $v === '' || preg_match( '/[{};<>\\\\]|\/\*|expression\s*\(|javascript:/i', $v ) ) {
			return '';
		}
		if ( $kind === 'length' && preg_match( '/^-?\d+(\.\d+)?$/', $v ) && $v !== '0' ) {
			$v .= 'px'; // a bare number is pixels
		}
		return substr( $v, 0, 200 );
	}
endif;

if ( ! function_exists( 'unysonplus_get_style_classes' ) ) :
	/**
	 * The saved classes, cleaned: [ slug => [ 'name', 'extends' => base slug|'', 'decls' => [ prop => value ],
	 * 'hover' => [ prop => value ], 'custom_css' => string, 'raw' => the saved row ] ], in the saved order.
	 */
	function unysonplus_get_style_classes() {
		$raw    = function_exists( 'unysonplus_preset_store_get' ) ? unysonplus_preset_store_get( 'style_classes', array() ) : array();
		$fields = unysonplus_style_class_fields();
		$out    = array();
		foreach ( is_array( $raw ) ? $raw : array() as $row ) {
			if ( ! is_array( $row ) || empty( $row['name'] ) ) { continue; }
			$slug = unysonplus_style_class_slug( $row['name'] );
			if ( $slug === '' || isset( $out[ $slug ] ) ) { continue; }
			$decls = array();
			$hover = array();
			foreach ( $fields as $key => $f ) {
				$val = unysonplus_style_class_value( $f[1], isset( $row[ $key ] ) ? $row[ $key ] : '' );
				if ( $val === '' ) { continue; }
				if ( ! empty( $f[5] ) ) { $hover[ $f[2] ] = $val; } else { $decls[ $f[2] ] = $val; }
			}
			$out[ $slug ] = array(
				'name'       => sanitize_text_field( (string) $row['name'] ),
				'extends'    => unysonplus_style_class_slug( isset( $row['extends'] ) ? $row['extends'] : '' ),
				'decls'      => $decls,
				'hover'      => $hover,
				'custom_css' => isset( $row['custom_css'] ) ? (string) $row['custom_css'] : '',
				'raw'        => $row,
			);
		}
		// A combo whose base is missing (or itself) is a plain class.
		foreach ( $out as $slug => $c ) {
			if ( $c['extends'] !== '' && ( $c['extends'] === $slug || ! isset( $out[ $c['extends'] ] ) ) ) {
				$out[ $slug ]['extends'] = '';
			}
		}
		return $out;
	}
endif;

if ( ! function_exists( 'unysonplus_style_class_selector' ) ) :
	/** `.c-card` or, for a combo, `.c-card.c-card-featured`. */
	function unysonplus_style_class_selector( $slug, $classes = null ) {
		$classes = null === $classes ? unysonplus_get_style_classes() : $classes;
		$c = isset( $classes[ $slug ] ) ? $classes[ $slug ] : null;
		return ( $c && $c['extends'] !== '' ) ? '.c-' . $c['extends'] . '.c-' . $slug : '.c-' . $slug;
	}
endif;

if ( ! function_exists( 'unysonplus_style_classes_css' ) ) :
	/** The CSS for every class: plain classes first, then combos (they add to their base). */
	function unysonplus_style_classes_css( $classes = null ) {
		$classes = null === $classes ? unysonplus_get_style_classes() : $classes;
		$css     = '';
		foreach ( array( false, true ) as $combos ) {
			foreach ( $classes as $slug => $c ) {
				if ( ( $c['extends'] !== '' ) !== $combos ) { continue; }
				$sel = unysonplus_style_class_selector( $slug, $classes );
				if ( $c['decls'] ) {
					$d = '';
					foreach ( $c['decls'] as $p => $v ) { $d .= $p . ':' . $v . ';'; }
					$css .= $sel . '{' . $d . '}';
				}
				if ( $c['hover'] ) {
					$d = '';
					foreach ( $c['hover'] as $p => $v ) { $d .= $p . ':' . $v . ';'; }
					$css .= $sel . ':hover{' . $d . '}';
				}
				$cc = trim( $c['custom_css'] );
				if ( $cc !== '' && ! preg_match( '/<\/?style|<script/i', $cc ) ) {
					// "selector" (or {{SELECTOR}}) = the class's own selector; a bare declaration list wraps in it.
					if ( strpos( $cc, '{' ) === false ) {
						$css .= $sel . '{' . rtrim( $cc, "; \t\n\r" ) . ';}';
					} elseif ( function_exists( 'unysonplus_scope_preset_css' ) ) {
						$css .= unysonplus_scope_preset_css( str_replace( 'selector', '{{SELECTOR}}', $cc ), $sel );
					}
				}
			}
		}
		return $css;
	}
endif;

if ( ! function_exists( 'unysonplus_style_class_choices' ) ) :
	/** For a select: slug => name (combos read "Base › Combo"). */
	function unysonplus_style_class_choices() {
		$classes = unysonplus_get_style_classes();
		$out     = array();
		foreach ( $classes as $slug => $c ) {
			$out[ $slug ] = $c['extends'] !== '' && isset( $classes[ $c['extends'] ] ) ? $classes[ $c['extends'] ]['name'] . ' › ' . $c['name'] : $c['name'];
		}
		return $out;
	}
endif;

if ( ! function_exists( 'unysonplus_style_class_names' ) ) :
	/** The wrapper classes for an element's `style_classes` value (an array or a space / comma list of slugs). */
	function unysonplus_style_class_names( $value ) {
		if ( is_string( $value ) ) { $value = preg_split( '/[\s,]+/', $value ); }
		if ( ! is_array( $value ) || ! $value ) { return array(); }
		$classes = unysonplus_get_style_classes();
		$out     = array();
		foreach ( $value as $v ) {
			$slug = unysonplus_style_class_slug( is_string( $v ) ? $v : '' );
			if ( $slug === '' || ! isset( $classes[ $slug ] ) ) { continue; }
			// A combo brings its base along, so picking "Card › Featured" alone still works.
			if ( $classes[ $slug ]['extends'] !== '' ) { $out[] = 'c-' . $classes[ $slug ]['extends']; }
			$out[] = 'c-' . $slug;
		}
		return array_values( array_unique( $out ) );
	}
endif;

if ( ! function_exists( 'unysonplus_style_class_usage' ) ) :
	/**
	 * Where the classes are used: [ slug => [ 'elements' => n, 'pages' => [ post_id => title ] ] ], read from every
	 * builder page and template. Cached for an hour (and dropped when a page or the classes are saved).
	 */
	function unysonplus_style_class_usage( $fresh = false ) {
		$cached = $fresh ? false : get_transient( 'upw_style_class_usage' );
		if ( is_array( $cached ) ) { return $cached; }
		global $wpdb;
		$rows = $wpdb->get_results( $wpdb->prepare(
			"SELECT pm.post_id, pm.meta_value FROM {$wpdb->postmeta} pm JOIN {$wpdb->posts} p ON p.ID = pm.post_id
			 WHERE pm.meta_key = %s AND pm.meta_value LIKE %s AND p.post_status IN ('publish','draft','private','pending','future') AND p.post_type <> 'revision'",
			'fw:opt:ext:pb:page-builder:json',
			'%' . $wpdb->esc_like( 'style_classes' ) . '%'
		) );
		$out  = array();
		$walk = function ( $items, $post_id ) use ( &$walk, &$out ) {
			foreach ( (array) $items as $it ) {
				if ( ! is_array( $it ) ) { continue; }
				$sc = isset( $it['atts']['style_classes'] ) ? $it['atts']['style_classes'] : null;
				if ( is_string( $sc ) ) { $sc = preg_split( '/[\s,]+/', $sc ); }
				foreach ( is_array( $sc ) ? $sc : array() as $slug ) {
					$slug = unysonplus_style_class_slug( $slug );
					if ( $slug === '' ) { continue; }
					if ( ! isset( $out[ $slug ] ) ) { $out[ $slug ] = array( 'elements' => 0, 'pages' => array() ); }
					$out[ $slug ]['elements']++;
					$out[ $slug ]['pages'][ $post_id ] = get_the_title( $post_id );
				}
				if ( ! empty( $it['_items'] ) ) { $walk( $it['_items'], $post_id ); }
			}
		};
		foreach ( (array) $rows as $r ) {
			$items = json_decode( (string) $r->meta_value, true );
			if ( is_array( $items ) ) { $walk( $items, (int) $r->post_id ); }
		}
		set_transient( 'upw_style_class_usage', $out, HOUR_IN_SECONDS );
		return $out;
	}
	add_action( 'save_post', function () { delete_transient( 'upw_style_class_usage' ); } );
	add_action( 'fw_settings_form_saved', function () { delete_transient( 'upw_style_class_usage' ); } );
endif;

if ( ! function_exists( 'unysonplus_style_class_save' ) ) :
	/**
	 * Create or update one class by name (the Live Editor's class editor). $row holds the fields to set; an empty
	 * field clears it. Returns the cleaned class list, or a WP_Error.
	 */
	function unysonplus_style_class_save( $name, array $row, $old_slug = '' ) {
		$name = trim( wp_strip_all_tags( (string) $name ) );
		$slug = unysonplus_style_class_slug( $name );
		if ( $slug === '' ) {
			return new WP_Error( 'upw_class_name', __( 'A class needs a name with letters or numbers.', 'fw' ) );
		}
		$list   = fw_get_db_settings_option( 'style_classes', array() );
		$list   = is_array( $list ) ? array_values( $list ) : array();
		$fields = unysonplus_style_class_fields();
		$keep   = array( 'name' => $name, 'extends' => unysonplus_style_class_slug( isset( $row['extends'] ) ? $row['extends'] : '' ), 'custom_css' => isset( $row['custom_css'] ) ? (string) $row['custom_css'] : '' );
		foreach ( $fields as $key => $f ) {
			$keep[ $key ] = isset( $row[ $key ] ) ? $row[ $key ] : '';
		}
		$find = $old_slug !== '' ? unysonplus_style_class_slug( $old_slug ) : $slug;
		$done = false;
		foreach ( $list as $i => $r ) {
			if ( is_array( $r ) && unysonplus_style_class_slug( isset( $r['name'] ) ? $r['name'] : '' ) === $find ) {
				$list[ $i ] = array_merge( $r, $keep );
				$done       = true;
				break;
			}
		}
		if ( ! $done ) { $list[] = $keep; }
		fw_set_db_settings_option( 'style_classes', $list );
		do_action( 'fw_settings_form_saved', array() ); // rebuilds the generated CSS
		return unysonplus_get_style_classes();
	}
endif;
