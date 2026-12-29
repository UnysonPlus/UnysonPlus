<?php if (!defined('FW')) die('Forbidden');

class FW_Option_Type_Multi_Picker extends FW_Option_Type
{
	/**
	 * Shared `lazy_choices` schemas, while a container renders several copies of the same picker
	 * (the Animations tab's twelve Background slots carried the same ~170 KB of choice schemas
	 * twelve times). Inside a scope each distinct schema is kept here once and the choice groups
	 * carry only `optionsRef`; the container prints the kept schemas with lazy_scope_scripts().
	 * Outside a scope nothing changes.
	 *
	 * @var array[] stack of open scopes, each key => options JSON
	 */
	private static $lazy_scopes = array();

	/** Start sharing lazy schemas until lazy_scope_end(). Scopes may nest. */
	public static function lazy_scope_begin() {
		self::$lazy_scopes[] = array();
	}

	/** @return array key => options JSON kept since the matching lazy_scope_begin(). */
	public static function lazy_scope_end() {
		return self::$lazy_scopes ? (array) array_pop( self::$lazy_scopes ) : array();
	}

	/** The kept schemas as inert JSON blocks, to print in the same markup as the pickers. */
	public static function lazy_scope_scripts( array $kept ) {
		$out = '';
		foreach ( $kept as $key => $json ) {
			$out .= '<script type="application/json" class="fw-mp-shared-schema" data-key="' . esc_attr( $key ) . '">' . $json . '</script>';
		}
		return $out;
	}

	/**
	 * @internal
	 */
	public function _get_backend_width_type()
	{
		return 'full';
	}

	/**
	 * @internal
	 */
	protected function _get_defaults()
	{
		return array(
			'picker' => array(
				'default' => array(
					'type' => 'select',
					'choices' => array()
				)
			),
			'choices' => array(),
			'hide_picker' => false,
			/**
			 * Display separators between options
			 */
			'show_borders' => false,
			/**
			 * Popover display mode: render the picker + its revealed sub-options inside
			 * a collapsible panel behind a compact trigger (which shows the current
			 * pick). Keeps a tab/section compact when the picker has many image tiles.
			 * The value model, inputs and getValue are UNCHANGED — only presentation —
			 * so it round-trips identically to the normal multi-picker.
			 */
			'popover' => false,
			'value' => array()
		);
	}

	/**
	 * @internal
	 * {@inheritdoc}
	 */
	protected function _enqueue_static($id, $option, $data)
	{
		static $enqueue = true;
		$uri = fw_get_framework_directory_uri('/includes/option-types/' . $this->get_type());

		if ($enqueue) {
			wp_enqueue_style(
				'fw-option-type-' . $this->get_type(),
				$uri . '/static/css/multi-picker.css',
				array(),
				fw()->manifest->get_version()
			);

			wp_enqueue_script(
				'fw-option-type-' . $this->get_type(),
				$uri . '/static/js/multi-picker.js',
				array('jquery', 'fw-events'),
				fw()->manifest->get_version(),
				true
			);

			$enqueue = false;
		}

		fw()->backend->enqueue_options_static($this->prepare_option($id, $option));

		return true;
	}

	public function _get_data_for_js($id, $option, $data = array()) {
		return false;
	}

	/**
	 * Hide label for each multi-picker by default
	 */
	public function _default_label($id, $option) {
		return false;
	}

	/**
	 * @internal
	 * {@inheritdoc}
	 */
	protected function _render($id, $option, $data)
	{
		/**
		 * Robustness: an option converted from a scalar type (select / image-picker /
		 * radio) to a multi-picker can still carry a legacy scalar saved value (e.g.
		 * "comet"). The render path below treats $data['value'] as an array
		 * (value[$picker_key] + value[$choice_id]); a raw scalar blows up array access
		 * on PHP 8 and blanks the whole page. Coerce a non-array value into the expected
		 * {picker_key: scalar} shape so the legacy pick still resolves and renders.
		 */
		if ( ! is_array($data['value']) ) {
			$picker_key = null;
			if ( is_array($option['picker']) ) {
				reset($option['picker']);
				$picker_key = key($option['picker']);
			}
			$data['value'] = ( $picker_key !== null && $data['value'] !== '' && $data['value'] !== null )
				? array( $picker_key => $data['value'] )
				: array();
		}

		$options_array = $this->prepare_option($id, $option);

		unset($option['attr']['name'], $option['attr']['value']);

		if ($option['show_borders']) {
			$option['attr']['class'] .= ' fw-option-type-multi-picker-with-borders';
		} else {
			$option['attr']['class'] .= ' fw-option-type-multi-picker-without-borders';
		}

		$option['attr']['class'] .= is_array(
			$option['picker']
		) ? '' : ' fw-option-type-multi-picker-dynamic';

		// Allow picker to be another option in the same context
		// JS will watch its changes accordingly
		if (is_string($option['picker'])) {
			$option['attr']['data-fw-dynamic-picker-path'] = $option['picker'];
		}

		/**
		 * Leave only select choice options to be rendered in the browser
		 * the rest move to attr[data-options-template] to be rendered on choice change.
		 * This should improve page loading speed.
		 */
		$theme_has_lazy_multi_picker = fw()->theme->get_config(
			'lazy_multi_picker', true
		);

		if (is_array($option['picker']) && $theme_has_lazy_multi_picker) {
			{
				reset($option['picker']);
				$picker_key   = key($option['picker']);
				$picker_type  = $option['picker'][$picker_key]['type'];
				$picker       = $option['picker'][$picker_key];

				if ( ! is_string($picker_value = fw()->backend->option_type($picker_type)->get_value_from_input(
					$picker, isset($data['value'][$picker_key]) ? $data['value'][$picker_key] : null
				))) {
					/**
					 * Extract the string value that is used as array key
					 */
					switch ($picker_type) {
						case 'icon':
							$picker_value = fw_akg('type', $picker_value, 'icon-font');
							break;
						default:
							if ( ! is_string($picker_value = apply_filters(
								'fw:option-type:multi-picker:string-value:'. $picker_type, // @since 2.5.8
								$picker_value
							))) {
								trigger_error(
									'[multi-picker] Cannot detect string value for picker type '. $picker_type,
									E_USER_WARNING
								);
								$picker_value = '?';
							}
					}
				}
			}

			$skip_first = true;
			foreach ($options_array as $group_id => &$group) {
				if ($skip_first) {
					$skip_first = false;
					continue; // first is picker
				}

				if ($group_id === $id .'-'. $picker_value) {
					continue; // skip selected choice options
				}

				$group_data = array(
					'id_prefix'   => $data['id_prefix'] . $id . '-',
					'name_prefix' => $data['name_prefix'] . '[' . $id . ']',
				);

				/**
				 * `lazy_choices` — ship the unselected choice's SCHEMA instead of its
				 * rendered HTML, and render it on demand when the choice is picked.
				 *
				 * The `data-options-template` path below still renders every choice
				 * server-side; it only moves the result into an attribute, which spares
				 * the browser some DOM nodes but costs exactly the same render time and
				 * transfers exactly the same bytes (slightly more, once escaped). On a
				 * picker with many choices that dominates everything: the Animations tab
				 * measured ~5 MB and ~840 ms per element modal, of which ~95% was markup
				 * for choices the user had not selected and that the save path ignores.
				 *
				 * This is safe precisely because of that last point — see
				 * _get_value_from_input(), which persists ONLY the selected choice's
				 * sub-values. The picker itself is never deferred, so the picker's own
				 * value is always in the form; and the selected choice's group is always
				 * present, either from the initial render or after the JS fetches it on
				 * change. An unselected choice's inputs could never have been saved
				 * anyway, so nothing that mattered is being withheld.
				 *
				 * (An earlier attempt at deferring WHOLE FIELDS did lose data — a field
				 * absent from the form derives its default, which reset newly-added
				 * animations to "none". That failure mode cannot occur here, because
				 * only never-read sub-options are deferred, never a picker.)
				 *
				 * Opt-in per option, so nothing changes for the many multi-pickers that
				 * are small enough not to care.
				 */
				if ( ! empty( $option['lazy_choices'] ) ) {
					$schema = array(
						'options' => $options_array[$group_id]['options'],
						'values'  => is_array( $data['value'] ) ? $data['value'] : array(),
						'data'    => $group_data,
					);
					if ( self::$lazy_scopes ) {
						$json = json_encode( $schema['options'], JSON_HEX_TAG | JSON_HEX_AMP );
						$key  = md5( $json );
						self::$lazy_scopes[ count( self::$lazy_scopes ) - 1 ][ $key ] = $json;
						unset( $schema['options'] );
						$schema['optionsRef'] = $key;
					}
					$options_array[$group_id]['attr']['data-options-schema'] = json_encode( $schema );

					// Same as the eager path below: empty the group so the final
					// render_options() does not emit these options after all.
					$options_array[$group_id]['options'] = array();

					continue;
				}

				$options_array[$group_id]['attr']['data-options-template'] = fw()->backend->render_options(
					$options_array[$group_id]['options'], $data['value'], $group_data
				);

				$options_array[$group_id]['options'] = array();
			}
		}

		$html = '<div ' . fw_attr_to_html($option['attr']) . '>' .
			fw()->backend->render_options($options_array, $data['value'], array(
				'id_prefix' => $data['id_prefix'] . $id . '-',
				'name_prefix' => $data['name_prefix'] . '[' . $id . ']',
			)) .
		'</div>';

		// Popover display mode — wrap the (always-in-DOM) multi-picker in a collapsible
		// panel behind a compact trigger. Inputs are unchanged, so the value collection
		// / save round-trip is identical to the normal multi-picker.
		if ( ! empty($option['popover']) && is_array($option['picker']) ) {
			reset($option['picker']);
			$picker_key = key($option['picker']);
			$selected   = isset($data['value'][$picker_key]) ? $data['value'][$picker_key] : '';
			$pchoices   = isset($option['picker'][$picker_key]['choices']) ? $option['picker'][$picker_key]['choices'] : array();

			// Resolve the selected choice's label — searching category GROUPS (image-picker choices
			// can be nested as { label, choices } for optgroups) as well as the flat top level.
			$find_label = function ( $choices, $key ) use ( &$find_label ) {
				if ( isset( $choices[ $key ] ) ) {
					$c = $choices[ $key ];
					if ( is_array( $c ) && ! isset( $c['choices'] ) ) {
						return isset( $c['label'] ) ? $c['label'] : $key;
					}
					if ( ! is_array( $c ) ) {
						return (string) $c;
					}
				}
				foreach ( $choices as $c ) {
					if ( is_array( $c ) && isset( $c['choices'] ) && is_array( $c['choices'] ) ) {
						$found = $find_label( $c['choices'], $key );
						if ( $found !== null ) {
							return $found;
						}
					}
				}
				return null;
			};

			$summary = '';
			if ( is_string( $selected ) && $selected !== '' ) {
				$lbl = $find_label( $pchoices, $selected );
				if ( $lbl !== null ) {
					$summary = $lbl;
				}
			}

			$placeholder = isset($option['placeholder']) ? (string) $option['placeholder'] : '';

			$html =
				'<div class="fw-mp-pop">'
				. '<div class="fw-mp-pop-trigger" tabindex="0" role="button">'
					. '<span class="fw-mp-pop-summary"'
						. ( $placeholder !== '' ? ' data-placeholder="' . fw_htmlspecialchars($placeholder) . '"' : '' )
						. '>' . fw_htmlspecialchars($summary) . '</span>'
					. '<span class="fw-mp-pop-caret dashicons dashicons-arrow-down-alt2"></span>'
				. '</div>'
				. '<div class="fw-mp-pop-panel">' . $html . '</div>'
				. '</div>';
		}

		return $html;
	}

	public function get_type()
	{
		return 'multi-picker';
	}

	/**
	 * @param array $option
	 * @param array $picker
	 * @param string $picker_type
	 * @return array( 'choice_id' => array( Choice Options ) )
	 */
	private function get_picker_choices($option) {
		return $option['choices'];

		switch($picker_type) {
			case 'switch':
				$picker_choices = array_intersect_key($option['choices'], array(
					$picker['left-choice']['value']  => array(),
					$picker['right-choice']['value'] => array()
				));
				break;
			case 'select':
			case 'short-select':
				// we need to treat the case with optgroups
				$collected_choices = array();
				foreach ($picker['choices'] as $key => $value) {
					if (is_array($value) && isset($value['choices'])) {
						// we have an optgroup
						$collected_choices = array_merge($collected_choices, $value['choices']);
					} else {
						$collected_choices[$key] = $value;
					}
				}
				$picker_choices = array_intersect_key($option['choices'], $collected_choices);
				break;
			case 'radio':
			case 'image-picker':
				$picker_choices = array_intersect_key($option['choices'], $picker['choices']);
				break;
			case 'icon':
				$picker_choices = array_intersect_key(
					$option['choices'],
					array(
						'icon-font' => array(),
						'custom-upload' => array()
					)
				);
				break;
			default:
				$picker_choices = apply_filters(
					'fw_option_type_multi_picker_choices:'. $picker_type,
					$option['choices'],
					array(
						'picker' => $picker,
						'option' => $option,
					)
				);
		}

		return $picker_choices;
	}

	private function prepare_option($id, $option)
	{
		if (empty($option['picker'])) {
			trigger_error(
				sprintf(__('No \'picker\' key set for multi-picker option: %s', 'fw'), $id),
				E_USER_ERROR
			);
		}
		
		/**
		 * @since 2.6.11
		 */
		$option = $this->prepare_choices($option);


		$picker_choices = $this->get_picker_choices(
			$option
		);

		$hide_picker = '';
		$show_borders = '';

		if (
			1 === count($picker_choices)
			&&
			isset($option['hide_picker'])
			&&
			true === $option['hide_picker']
		) {
			$hide_picker = 'fw-hidden';
		}

		if (
			isset($option['show_borders'])
			&&
			true === $option['show_borders']
		) {
			$show_borders = 'fw-show-borders fw-option-type-multi-show-borders';
		}

		$choices_groups = array();

		foreach ($picker_choices as $key => $set) {
			if (!empty($set)) {
				$choices_groups[$id . '-' . $key] = array(
					'type'    => 'group',
					'attr'    => array(
						'class' => 'choice-group',
						'data-choice-key' => $key,
					),
					'options' => array(
						$key => array(
							'type'          => 'multi',
							'attr'          => array('class' => $show_borders),
							'label'         => false,
							'desc'          => false,
							'inner-options' => $set
						)
					)
				);
			}
		}

		$picker_group = null;

		if (is_array($option['picker'])) {
			{
				reset($option['picker']);
				$picker_key  = key($option['picker']);
				$picker      = $option['picker'][$picker_key];
				$picker_type = $picker['type'];
			}

			$picker_group = array(
				$id . '-picker' => array(
					'type'    => 'group',
					'desc'    => false,
					'label'   => false,
					'attr'    => array('class' => $show_borders .' '. $hide_picker .' picker-group picker-type-'. $picker_type),
					'options' => array($picker_key => $picker)
				)
			);

		}

		return $picker_group ? array_merge($picker_group, $choices_groups) : $choices_groups;
	}
	
	/**
	 * Prepare `choices` array.
	 *
	 * @since 2.6.11
	 * @param array $option Options.
	 * @return array
	 */
	protected function prepare_choices($option) {
		$result = array();
		$choices = fw_akg('choices', $option);

		if (is_array($choices)) {
			foreach ($choices as $key => $settings) {
				if (isset($settings['for']) && isset($settings['options'])) {
					if (is_array($settings['for'])) {
						// Insert location: after/before.
						$location = fw_akg('location', $settings, 'before');
						
						foreach ($settings['for'] as $name) {
							if (isset($choices[$name])) {
								if ('before' === $location) {
									$result[$name] = array_merge(
										$settings['options'], $choices[$name]
									);
								} else {
									$result[$name] = array_merge(
										$choices[$name], $settings['options']
									);
								}
							} else {
								if (isset($result[$name])) {
									if ('before' === $location) {
										$result[$name] = array_merge(
											$settings['options'], $result[$name]
										);
									} else {
										$result[$name] = array_merge(
											$result[$name], $settings['options']
										);
									}
								} else {
									$result[$name] = $settings['options'];
								}
							}
						}
					}
				} else {
					if ( ! isset($result[$key]) ) {
						$result[$key] = $settings;
					}
				}
			}
		}

		// Replace old `choices` with new structure.
		fw_aks('choices', $result, $option);
		
		return $option;
	}

	/**
	 * @internal
	 */
	protected function _get_value_from_input($option, $input_value)
	{
		$value = array();
		
		/**
		 * @since 2.6.11
		 */
		$option = $this->prepare_choices($option);

		if (is_array($option['picker'])) {
			reset($option['picker']);
			$picker_key  = key($option['picker']);
			$picker_type = $option['picker'][$picker_key]['type'];
			$picker      = $option['picker'][$picker_key];

			if (is_null($input_value) && isset($option['value'][$picker_key])) {
				$value[$picker_key] = $option['value'][$picker_key];
			} else {
				$value[$picker_key] = fw()->backend->option_type($picker_type)->get_value_from_input(
					$picker,
					isset($input_value[$picker_key]) ? $input_value[$picker_key] : null
				);
			}
		}

		// Persist ONLY the selected choice's sub-values. A multi-picker is single-select, so every
		// OTHER choice's reveal values are dead weight — and collecting them all bloats the saved
		// value enormously (e.g. the Entrance picker stores a settings block for ALL ~56 Animate.css
		// effects, ~70KB), which OOMs the page builder when it processes the value on the edit screen.
		// The canonical shape is [ picker => choice, <choice> => [ ...vals ] ]. Only prune when the
		// selection is a clear scalar; otherwise fall back to the original collect-all behaviour.
		$selected_choice = ( isset($value[$picker_key]) && ( is_string($value[$picker_key]) || is_numeric($value[$picker_key]) ) )
			? (string) $value[$picker_key]
			: null;

		foreach (
			$this->get_picker_choices(
				$option
			)
			as $choice_id => $choice_options
		) {
			if ($selected_choice !== null && (string) $choice_id !== $selected_choice) {
				continue; // not the selected choice — don't store its reveal values
			}
			if (is_null($input_value) && isset($option['value'][$choice_id])) {
				$value[$choice_id] = $option['value'][$choice_id];
			} else {
				foreach (fw_extract_only_options($choice_options) as $choice_option_id => $choice_option) {
					$value[$choice_id][$choice_option_id] = fw()->backend->option_type($choice_option['type'])->get_value_from_input(
						$choice_option,
						isset($input_value[$choice_id][$choice_option_id]) ? $input_value[$choice_id][$choice_option_id] : null
					);
				}
			}
		}

		return $value;
	}

	/**
	 * {@inheritdoc}
	 * fixes https://github.com/ThemeFuse/Unyson/issues/1440
	 */
	protected function _storage_load($id, array $option, $value, array $params) {
		/** Filters whether the multi-picker runs storage_load on its inner choice options. */
		if (apply_filters('fw:option-type:multi-picker:fw-storage:process-inner-options', false)) {
			foreach ($option['choices'] as $choice_id => $choice) {
				foreach (fw_extract_only_options($choice) as $opt_id => $opt) {
					$value[$choice_id][$opt_id] = fw()->backend->option_type($opt['type'])->storage_load(
						$opt_id, $opt, $value[$choice_id][$opt_id], $params
					);
				}
			}
		}

		return fw_db_option_storage_load($id, $option, $value, $params);
	}

	/**
	 * {@inheritdoc}
	 * fixes https://github.com/ThemeFuse/Unyson/issues/1440
	 */
	protected function _storage_save($id, array $option, $value, array $params) {
		if (apply_filters('fw:option-type:multi-picker:fw-storage:process-inner-options', false)) {
			foreach ($option['choices'] as $choice_id => $choice) {
				foreach (fw_extract_only_options($choice) as $opt_id => $opt) {
					$value[$choice_id][$opt_id] = fw()->backend->option_type($opt['type'])->storage_save(
						$opt_id, $opt, $value[$choice_id][$opt_id], $params
					);
				}
			}
		}

		return fw_db_option_storage_save($id, $option, $value, $params);
	}
}
