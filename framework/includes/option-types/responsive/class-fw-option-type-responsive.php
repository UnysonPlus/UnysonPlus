<?php if ( ! defined( 'FW' ) ) die( 'Forbidden' );

/**
 * Class Option Type Responsive
 *
 * A generic per-device WRAPPER around a single inner control (image-picker,
 * select, short-select, …). It renders that control once per device layer —
 * Phone (base) / Tablet (md) / Desktop (lg) — behind the shared device-tabs
 * switcher, and stores one value per layer:
 *
 *     array( 'base' => <val>, 'md' => <val|''>, 'lg' => <val|''> )
 *
 * Mobile-first / Bootstrap-native, exactly like the `spacing` option type this
 * is modelled on: `base` applies at all widths; an empty `md`/`lg` means
 * "inherit the smaller layer", so nothing is emitted for it. The consumer
 * (a shortcode view) reads the three raw tokens and maps them to whatever
 * breakpoint-infixed utility class fits its context (e.g. justify-content-md-*
 * vs align-items-md-*), which is why this type stays token-agnostic — it never
 * bakes a class name, it just holds a value per device.
 *
 * Usage (in an options array):
 *
 *     'content_h' => array(
 *         'type'  => 'responsive',
 *         'label' => __( 'Content Alignment', 'fw' ),
 *         'value' => array( 'base' => 'default', 'md' => '', 'lg' => '' ),
 *         'inner' => array(
 *             'type'    => 'image-picker',
 *             'choices' => $halign_choices,
 *         ),
 *     ),
 *
 * Migration note: converting an existing single-value option to this type is a
 * value-shape change. `normalize_value()` tolerates a legacy scalar (folds it
 * into `base`) so a pre-existing saved value never triggers a PHP error or a
 * blank modal, and the first save persists the new `{base,md,lg}` shape.
 *
 * The device switcher reuses framework/includes/device-tabs.php +
 * framework/static/js/fw-device-tabs.js (synced to the builder's global device
 * toggle). Panel show/hide is handled generically by fw-device-tabs.css, so this
 * type ships almost no CSS of its own.
 */

if ( ! class_exists( 'Fw_Option_Type_Responsive' ) ) :

class Fw_Option_Type_Responsive extends FW_Option_Type {

	/**
	 * Per-device layers. key = device-tabs panel token; the Bootstrap infix a
	 * consumer would use is '' (base), 'md', 'lg', 'xl' (≥768 / ≥992 / ≥1200).
	 */
	const DEVICES = array( 'base', 'sm', 'md', 'lg', 'xl', 'xxl', 'xxxl' );

	/** The four tiers every value carries (the extra ones are saved only when set). */
	const CORE = array( 'base', 'md', 'lg', 'xl' );

	/** The tiers this site edits (breakpoints.php: the core four, plus sm / xxl / xxxl with More screen sizes). */
	private function active() {
		return function_exists( 'fw_breakpoints_active' ) ? fw_breakpoints_active() : self::CORE;
	}

	public function get_type() {
		return 'responsive';
	}

	/**
	 * Resolve the inner control config from the option definition, forcing off
	 * the inner label/desc (the wrapper supplies the option label; the inner is
	 * just the control repeated per device).
	 */
	private function inner_option( $option ) {
		$inner = ( isset( $option['inner'] ) && is_array( $option['inner'] ) )
			? $option['inner']
			: array( 'type' => 'short-select', 'choices' => array() );

		if ( empty( $inner['type'] ) ) {
			$inner['type'] = 'short-select';
		}
		$inner['label'] = false;
		$inner['desc']  = false;

		return $inner;
	}

	/**
	 * The devices this option edits: $option['devices'] (a subset of base/md/lg/xl),
	 * or all four. Unknown keys are ignored; an empty or invalid list means all.
	 *
	 * @param array $option
	 * @return string[]
	 */
	private function devices( $option ) {
		$want = ( isset( $option['devices'] ) && is_array( $option['devices'] ) ) ? array_values( array_intersect( self::DEVICES, $option['devices'] ) ) : array();
		return $want ? $want : $this->active();
	}

	/**
	 * @internal
	 */
	protected function _get_defaults() {
		return array(
			'value' => array_fill_keys( self::CORE, '' ),
			'inner' => array( 'type' => 'short-select', 'choices' => array() ),
		);
	}

	/**
	 * Merge a saved value over the {base,md,lg,xl} shape. Tolerates a legacy scalar
	 * (folds it into `base`) so converting an existing option to this type never
	 * errors on a pre-existing value. A pre-xl saved value simply has no `xl` key,
	 * which stays '' here and inherits `lg` downstream — no migration needed.
	 */
	private function normalize_value( $saved ) {
		$out = array_fill_keys( self::DEVICES, '' );

		if ( is_array( $saved ) ) {
			$has_device_key = false;
			foreach ( self::DEVICES as $k ) {
				// Keep the per-device value as-is — a SCALAR (select / image-picker /
				// short-select) OR an ARRAY (a composite inner such as unit-input, whose
				// value is { value, unit }). The input side already round-trips both via
				// the inner control's own get_value_from_input().
				if ( isset( $saved[ $k ] ) ) {
					$out[ $k ] = $saved[ $k ];
					$has_device_key = true;
				}
			}
			// Legacy COMPOSITE array fold: a value saved before this option became responsive
			// (e.g. a multi-picker { position, relative:{…} } or a unit-input { value, unit })
			// has none of the device keys — fold the whole array into `base` so the existing
			// pick is preserved, exactly as a legacy scalar folds. (The array analog of the
			// string branch below.)
			if ( ! $has_device_key && ! empty( $saved ) ) {
				$out['base'] = $saved;
			}
		} elseif ( is_string( $saved ) && $saved !== '' ) {
			$out['base'] = $saved; // legacy scalar → base layer
		}

		return $out;
	}

	/**
	 * @internal
	 */
	protected function _render( $id, $option, $data ) {
		$wrapper_attr = $option['attr'];
		unset( $wrapper_attr['value'], $wrapper_attr['name'] );

		$value = $this->normalize_value( $data['value'] );
		$inner = $this->inner_option( $option );

		$wrapper_attr['class'] = trim(
			( isset( $wrapper_attr['class'] ) ? $wrapper_attr['class'] : '' )
			. ' fw-option-type-responsive fw-device-host'
		);

		$id_prefix   = $option['attr']['id'] . '-';
		$name_prefix = $option['attr']['name'];

		ob_start();
		?>
		<div <?php echo fw_attr_to_html( $wrapper_attr ); ?>>
			<div class="fw-option-responsive-head fw-device-head">
				<?php echo fw_render_device_tabs( $option['attr']['id'] ); ?>
			</div>
			<div class="fw-option-responsive-panels">
				<?php
				// Optional device subset ('devices' => array( 'md', 'base' )): the other
				// devices keep their tab (so the switcher stays in step with the builder's
				// global device toggle) but show a short note instead of a control, and
				// always save ''. Used where one device is owned by another field, e.g.
				// the main Image field owns desktop and this option only overrides smaller
				// screens.
				$devices = $this->devices( $option );
				$active  = $this->active();
				foreach ( self::DEVICES as $key ) :
					$panel_val = isset( $value[ $key ] ) ? $value[ $key ] : '';
					if ( ! in_array( $key, $active, true ) ) :
						// A tier this site does not edit (More screen sizes is off): no tab, but a value saved while it
						// was on rides along in a hidden panel, so saving the element does not delete it.
						if ( '' === $panel_val || array() === $panel_val ) { continue; }
						?>
						<div class="fw-option-responsive-panel fw-option-responsive-panel--kept" data-fw-device-kept="<?php echo esc_attr( $key ); ?>" hidden>
							<?php echo fw()->backend->option_type( $inner['type'] )->render(
								$key,
								array_merge( $inner, array( 'value' => $panel_val ) ),
								array( 'id_prefix' => $id_prefix, 'name_prefix' => $name_prefix, 'value' => $panel_val )
							); ?>
						</div>
						<?php
						continue;
					endif;
					if ( ! in_array( $key, $devices, true ) ) :
						?>
						<div class="fw-option-responsive-panel fw-option-responsive-panel--off<?php echo ( $key === 'base' ) ? ' is-active' : ''; ?>" data-fw-device-panel="<?php echo esc_attr( $key ); ?>">
							<p class="fw-option-responsive-note"><?php echo esc_html( isset( $option['off_note'] ) && '' !== $option['off_note'] ? $option['off_note'] : __( 'Not set per device on this screen size.', 'fw' ) ); ?></p>
						</div>
						<?php
						continue;
					endif;
					?>
					<div class="fw-option-responsive-panel<?php echo ( $key === 'base' ) ? ' is-active' : ''; ?>" data-fw-device-panel="<?php echo esc_attr( $key ); ?>">
						<?php echo fw()->backend->option_type( $inner['type'] )->render(
							$key,
							array_merge( $inner, array( 'value' => $panel_val ) ),
							array(
								'id_prefix'   => $id_prefix,
								'name_prefix' => $name_prefix,
								'value'       => $panel_val,
							)
						); ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * @internal
	 *
	 * Parse the base / md / lg layers, each through the inner control's own
	 * validation. Mirrors the spacing type's null-input guard: when FW passes a
	 * non-array `$input_value` (the option key is absent from the submitted form
	 * — notably the page-builder's "re-save existing atts" path), fall back to
	 * `$option['value']` (which FW has already merged the saved value into) so a
	 * re-save preserves the pick instead of silently resetting it to defaults.
	 */
	protected function _get_value_from_input( $option, $input_value ) {
		if ( ! is_array( $input_value ) ) {
			return isset( $option['value'] ) ? $option['value'] : $this->normalize_value( null );
		}

		$inner     = $this->inner_option( $option );
		$inner_opt = array_merge( $inner, array( 'value' => '' ) );
		$out       = array_fill_keys( self::CORE, '' );
		$devices   = $this->devices( $option );
		$active    = $this->active();

		foreach ( self::DEVICES as $k ) {
			// An inactive tier only comes back from its hidden "kept" panel; take it as it is.
			$editable = in_array( $k, $devices, true ) || ! in_array( $k, $active, true );
			if ( isset( $input_value[ $k ] ) && $editable ) {
				$v = fw()->backend->option_type( $inner['type'] )
					->get_value_from_input( $inner_opt, $input_value[ $k ] );
				// The extra tiers are stored only when set, so a value keeps its four-key shape on most sites.
				$blank = ( '' === $v || array() === $v || null === $v || ( is_array( $v ) && array_key_exists( 'value', $v ) && '' === (string) $v['value'] && count( $v ) <= 2 ) );
				if ( in_array( $k, self::CORE, true ) || ! $blank ) {
					$out[ $k ] = $v;
				}
			}
		}

		return $out;
	}

	/**
	 * @internal
	 *
	 * Same explicit-enqueue pattern as spacing / background-pro: pull the shared
	 * device-tabs assets, the inner control's assets, and our (tiny) layout CSS.
	 */
	protected function _enqueue_static( $id, $option, $data ) {
		$fw_uri = fw_get_framework_directory_uri( '/static' );
		$uri    = fw_get_framework_directory_uri( '/includes/option-types/' . $this->get_type() . '/static' );
		$ver    = fw()->manifest->get_version();

		wp_enqueue_style( 'dashicons' );

		wp_enqueue_style(
			'fw-device-tabs',
			$fw_uri . '/css/fw-device-tabs.css',
			array(), $ver
		);
		wp_enqueue_script(
			'fw-device-tabs',
			$fw_uri . '/js/fw-device-tabs.js',
			array( 'jquery', 'fw-events' ),
			$ver,
			true
		);

		// The inner control's own assets (image-picker, select, …).
		$inner = $this->inner_option( $option );
		fw()->backend->option_type( $inner['type'] )->enqueue_static();

		wp_enqueue_style(
			'fw-option-' . $this->get_type(),
			$uri . '/css/styles.css',
			array( 'fw-device-tabs' ), $ver
		);
		// The switcher's relocation into the label column is handled generically by
		// fw-device-tabs.js (the shared .fw-device-head mechanism) — no per-type JS.
	}

	/**
	 * @internal
	 */
	public function _get_backend_width_type() {
		return 'full';
	}
}

FW_Option_Type::register( 'Fw_Option_Type_Responsive' );

/**
 * Force-load the device-tabs + responsive assets on post-edit screens.
 *
 * Same reasoning as the spacing type: generic shortcodes load their option HTML
 * into the page-builder modal via AJAX, and the page-load enqueue walk that is
 * supposed to cover them does not reliably reach a nested custom option type —
 * so the device switcher could be unstyled/inert in those modals. Enqueuing on
 * every post-edit screen guarantees the assets are present before any modal
 * opens; wp_enqueue_* dedupes by handle, so this is a no-op when already loaded.
 */
if ( ! function_exists( 'fw_option_type_responsive_force_admin_enqueue' ) ) {
	function fw_option_type_responsive_force_admin_enqueue() {
		if ( ! function_exists( 'get_current_screen' ) ) {
			return;
		}
		$screen = get_current_screen();
		if ( $screen && $screen->base === 'post' ) {
			fw()->backend->option_type( 'responsive' )->enqueue_static();
		}
	}
	add_action( 'admin_enqueue_scripts', 'fw_option_type_responsive_force_admin_enqueue', 20 );
}

endif; // class_exists guard
