(function($, fwe) {

	/**
	 * Pending `lazy_choices` renders.
	 *
	 * Exposed on fw so the options modal can refuse to save while a choice's
	 * options are still in flight — otherwise a fast Save after switching choice
	 * would serialize a form that does not yet contain that choice's inputs, and
	 * the server would derive their defaults.
	 */
	window.fw = window.fw || {};
	fw.lazyChoices = fw.lazyChoices || {
		pending: 0,
		/** @return {boolean} true when a choice render is in flight. */
		isPending: function () { return this.pending > 0; },
		/** @param {Function} cb Called once nothing is in flight. */
		whenSettled: function (cb) {
			var self = this;
			if (!self.pending) { return cb(); }
			var timer = setInterval(function () {
				if (!self.pending) { clearInterval(timer); cb(); }
			}, 30);
		}
	};

	/**
	 * Render one choice group's options on the server and inject them.
	 *
	 * @param {jQuery} $group The .choice-group carrying data-options-schema.
	 */
	var sharedSchemas = {};

	/**
	 * @param {string} key
	 * @param {jQuery} $group
	 * @return {Object|null} the options of a shared lazy schema
	 */
	function sharedSchema(key, $group) {
		if (sharedSchemas[key]) { return sharedSchemas[key]; }
		var sel = 'script.fw-mp-shared-schema[data-key="' + String(key).replace(/[^a-f0-9]/g, '') + '"]',
			$s = $group.closest('.upw-anim-stack').find(sel);
		if (!$s.length) { $s = $(sel); }
		if (!$s.length) { return null; }
		try {
			sharedSchemas[key] = JSON.parse($s.first().text());
		} catch (e) {
			return null;
		}
		return sharedSchemas[key];
	}

	function fetchChoiceOptions($group) {
		var raw = $group.attr('data-options-schema');

		if (!raw) { return; }

		// Claim it immediately: a second call while this one is in flight would
		// otherwise render the same options twice into the same group.
		$group.removeAttr('data-options-schema');

		var schema;

		try {
			schema = JSON.parse(raw);
		} catch (e) {
			window.console && console.error('[multi-picker] bad lazy schema', e);
			return;
		}

		// Shared schema (see multi-picker::lazy_scope_begin): the options sit once in a
		// <script class="fw-mp-shared-schema"> beside the pickers that use them.
		if (schema && schema.optionsRef && !schema.options) {
			schema.options = sharedSchema(schema.optionsRef, $group);
			if (!schema.options) {
				$group.attr('data-options-schema', raw);
				window.console && console.error('[multi-picker] shared schema not found', schema.optionsRef);
				return;
			}
		}

		fw.lazyChoices.pending++;

		$group.addClass('is-loading');

		$.ajax({
			url: ajaxurl,
			type: 'POST',
			dataType: 'json',
			data: {
				action: 'fw_backend_options_render',
				_nonce: (typeof _fw_backend_options_localized !== 'undefined'
					? _fw_backend_options_localized.nonce : ''),
				options: JSON.stringify(schema.options || {}),
				values: JSON.stringify(schema.values || {}),
				data: schema.data || {}
			}
		}).done(function (response) {
			if (!response || !response.success) { return; }

			$group.html(response.data.html);

			fwe.trigger('fw:options:init', { $elements: $group });
		}).fail(function (xhr, status, error) {
			// Put the schema back so a later attempt can retry rather than
			// silently leaving the choice with no inputs at all.
			$group.attr('data-options-schema', raw);
			window.console && console.error('[multi-picker] lazy choice render failed', status, error);
		}).always(function () {
			fw.lazyChoices.pending--;
			$group.removeClass('is-loading');
		});
	}

	// Popover display mode — toggle the collapsible panel (bound once at load).
	$(document)
		.on('click.fwMpPop', '.fw-mp-pop > .fw-mp-pop-trigger', function () {
			$(this).closest('.fw-mp-pop').toggleClass('is-open');
		})
		.on('keydown.fwMpPop', '.fw-mp-pop > .fw-mp-pop-trigger', function (e) {
			if (e.which === 13 || e.which === 32) {
				e.preventDefault();
				$(this).closest('.fw-mp-pop').toggleClass('is-open');
			}
		})
		.on('mousedown.fwMpPopOut', function (e) {
			$('.fw-mp-pop.is-open').each(function () {
				if (!$.contains(this, e.target)) { $(this).removeClass('is-open'); }
			});
		});

	fwe.on('fw:options:init', function(data) {

		data.$elements
			.find(
				'.fw-option-type-multi-picker:not(.fw-option-initialized)'
			)
			.not(
				'.fw-option-type-multi-picker-dynamic'
			)
			.each(initSimpleMultiPicker)
			.addClass('fw-option-initialized');

		data.$elements
			.find(
				'.fw-option-type-multi-picker.fw-option-type-multi-picker-dynamic'
			)
			.not(
				'.fw-option-initialized'
			)
			.each(initDynamicMultiPicker)
			.addClass('fw-option-initialized');

	});

	fwe.on('fw:options:teardown', function (data) {

		data.$elements
			.find(
				'.fw-option-type-multi-picker.fw-option-type-multi-picker-dynamic'
			).filter('.fw-option-initialized')
			.each(function () {
				if ($(this).data().fwPickerListener) {
					fw.options.off.change($(this).data().fwPickerListener);
				}
			})
	})

	function initDynamicMultiPicker () {
		var $container = $(this);

		$container.closest(
			'.fw-backend-option-type-multi-picker'
		).addClass('fw-option-type-multi-picker-dynamic-container');

		$container.addClass('fw-option-initialized');

		var optionDescriptor = fw.options.getOptionDescriptor($container[0]);

		var pickerDescriptor = fw.options.findOptionInSameContextFor(
			optionDescriptor.el,
			$container.attr('data-fw-dynamic-picker-path')
		);

		$container.find('> .choice-group').first().addClass('chosen');

		$container.data('fw-picker-listener', handleChange);

		fw.options.on.change($container.data().fwPickerListener);

		chooseGroupForOptionDescriptor(pickerDescriptor);

		function handleChange (optionDescriptor) {
			if (pickerDescriptor.el === optionDescriptor.el) {
				setTimeout(function () {
					chooseGroupForOptionDescriptor(optionDescriptor);
				}, 0);
			}
		}

		function chooseGroupForOptionDescriptor (optionDescriptor) {
			fw.options.getValueForEl(pickerDescriptor.el).then(function (value) {
				// TODO: implement interfaces for multiple compound option types
				if (pickerDescriptor.type === 'icon') {
					chooseGroup(
						value.value.type === 'none' ? '' : value.value.type
					);
				} else {
					if (typeof value.value !== 'string') {
						throw "Your picker returned a non-string value. In order for it to work with multi-pickers it should yield string values";
					}

					chooseGroup(value.value);
				}
			});

			function chooseGroup(groupId) {
				var $choicesGroups = $container.find('> .choice-group');

				var $choicesToReveal = $container.find(
					'.choice-group[data-choice-key="'+ groupId +'"]'
				);

				$choicesGroups.removeClass('chosen');
				$choicesToReveal.addClass('chosen');

				if ($choicesToReveal.length) {
					$container.addClass('has-choice');

					$container.closest(
						'.fw-backend-option-type-multi-picker'
					).addClass('fw-has-dynamic-choice');
				} else {
					$container.removeClass('has-choice');

					$container.closest(
						'.fw-backend-option-type-multi-picker'
					).removeClass('fw-has-dynamic-choice');
				}
			};
		}

	}

	function initSimpleMultiPicker() {
		var $this = $(this);

		var elements = {
			$pickerGroup: $this.find('> .picker-group'),
			$choicesGroups: $this.find('> .choice-group')
		};

		var chooseGroup = function(groupId) {
			var $choicesToReveal = elements.$choicesGroups.filter('.choice-group[data-choice-key="'+ groupId +'"]');

			/**
			 * The group options html was rendered in an attribute to make page load faster.
			 * Move the html from attribute in group and init options with js.
			 */
			if ($choicesToReveal.attr('data-options-template')) {
				$choicesToReveal.html(
					$choicesToReveal.attr('data-options-template')
				);

				$choicesToReveal.removeAttr('data-options-template');

				fwEvents.trigger('fw:options:init', {
					$elements: $choicesToReveal
				});
			} else if ($choicesToReveal.attr('data-options-schema')) {
				/**
				 * `lazy_choices`: this choice shipped as a SCHEMA rather than as
				 * rendered HTML (see multi-picker::_render). Render it now, on the
				 * server, and inject the result.
				 *
				 * Only ever the SELECTED choice is fetched, and the save path reads
				 * only the selected choice's sub-values — so by the time a value can
				 * be collected, its inputs are in the form. `fw.lazyChoices.pending`
				 * gates the modal's Save against the race where someone picks a
				 * choice and submits before this request lands.
				 */
				fetchChoiceOptions($choicesToReveal);
			}

			elements.$choicesGroups.removeClass('chosen');
			$choicesToReveal.addClass('chosen');

			if ($choicesToReveal.length) {
				$this.addClass('has-choice');
			} else {
				$this.removeClass('has-choice');
			}
		};


		var pickerType = elements.$pickerGroup.attr('class').match(/picker-type-(\S+)/)[1];

		var flows = {
			'switch': function() {
				elements.$pickerGroup.find(':checkbox').on('change', function() {
					var $this = $(this),
						checked = $(this).is(':checked'),
						value = JSON.parse($this.attr('data-switch-'+ (checked ? 'right' : 'left') +'-value-json'));

					chooseGroup(value);
				}).trigger('change');
			},
			'select': function() {
				elements.$pickerGroup.find('select').on('change', function() {
					chooseGroup(this.value);
				}).trigger('change');
			},
			'short-select': function() {
				this.select();
			},
			'radio': function() {
				elements.$pickerGroup.find(':radio').on('change', function() {
					chooseGroup(this.value);
				}).filter(':checked').trigger('change');
			},
			'image-picker': function() {
				elements.$pickerGroup.find('select').on('change', function() {
					chooseGroup(this.value);
				}).trigger('change');
			},
			'icon': function () {
				var iconV2Selector = '.fw-option-type-icon-v2 > input';

				elements.$pickerGroup.find(iconV2Selector).on('change', function() {
					var type = JSON.parse(this.value)['type'];
					chooseGroup(type);
				}).trigger('change');
			}
		};

		if (! pickerType) {
			console.error('unknown multi-picker type:', pickerType);
		} else {
			if (flows[pickerType]) {
				flows[pickerType]();
			} else {
				var eventName = 'fw:option-type:multi-picker:init:'+ pickerType;

				if (fwe.hasListeners(eventName)) {
					fwe.trigger(eventName, {
						'$pickerGroup': elements.$pickerGroup,
						'chooseGroup': chooseGroup
					});
				} else {
					console.error('uninitialized multi-picker type:', pickerType);
				}
			}
		}

		// Popover display mode: reflect the picked label into the compact trigger. Bind ONLY the
		// popover whose panel directly hosts THIS multi-picker — i.e. no other multi-picker sits
		// between this one and the panel — so a NESTED picker's value can't leak into an ancestor
		// popover's trigger (e.g. a gallery grid's nested "Columns" into the "Design" trigger).
		var $panel = $this.closest('.fw-mp-pop-panel');
		if ($panel.length && $this.parentsUntil($panel).filter('.fw-option-type-multi-picker').length === 0) {
			var $pop = $panel.closest('.fw-mp-pop');

			// Restore the option row's side padding (the grid layout zeroes it).
			$this.closest('.fw-backend-option').addClass('fw-mp-pop-option');

			var $pickerSelect = elements.$pickerGroup.find('select').first();
			var updateSummary = function () {
				var label = ($pickerSelect.find('option:selected').text() || '').replace(/\s+/g, ' ').replace(/^ | $/g, '');
				$pop.children('.fw-mp-pop-trigger').find('.fw-mp-pop-summary').text(label);
			};
			$pickerSelect.on('change', updateSummary);
			updateSummary();
			// NOTE: click-again-to-deselect now lives in the image-picker option type itself
			// (image-picker/static/js/scripts.js), scoped to popover contexts — so it covers this
			// multi-picker popover AND the standalone `popover` option type from one place.
		}
	};

	fw.options.register('multi-picker', {
		getValue: fw.options.get('multi').getValue
	})
})(jQuery, fwEvents);
