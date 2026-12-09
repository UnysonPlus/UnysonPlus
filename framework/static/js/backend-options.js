/**
 * Included on pages where backend options are rendered
 */

var fwBackendOptions = {
	/**
	 * @deprecated Tabs are lazy loaded https://github.com/ThemeFuse/Unyson/issues/1174
	 */
	openTab: function(tabId) { console.warn('deprecated'); }
};

jQuery(document).ready(function($){
	var localized = _fw_backend_options_localized;

	/**
	 * Functions
	 */
	{
		/**
		 * Make fw-postbox to close/open on click
		 *
		 * (fork from /wp-admin/js/postbox.js)
		 */
		function addPostboxToggles($boxes) {
			/** Remove events added by /wp-admin/js/postbox.js */
			$boxes.find('h2, h3, .handlediv, .hndle').off('click.postboxes');

			var eventNamespace = '.fw-backend-postboxes';

			$boxes.find('.postbox-header .hndle, .postbox-header .handlediv').on('mouseover', function () {
				$(this).off('click.postboxes');
			})

			// make postboxes to close/open on click
			$boxes.off('click'+ eventNamespace); // remove already attached, just to be sure, prevent multiple execution
			$boxes.find('.postbox-header .hndle, .postbox-header .handlediv').on( 'click', function( e ) {

					var $box = $(this).closest('.fw-postbox');

					if ($box.parent().is('.fw-backend-postboxes') && !$box.siblings().length) {
						// Do not close if only one box https://github.com/ThemeFuse/Unyson/issues/1094
						$box.removeClass('closed');
					} else {
						$box.toggleClass('closed');
					}

					var isClosed = $box.hasClass('closed');

					$box.trigger('fw:box:'+ (isClosed ? 'close' : 'open'));
					$box.trigger('fw:box:toggle-closed', {isClosed: isClosed});
				});
		}

		/** Remove box header if title is empty */
		function hideBoxEmptyTitles($boxes) {
			$boxes.find('> .hndle > span').each(function(){
				var $this = $(this);

				if (!( $this.html() || '' ).trim().length) {
					$this.closest('.postbox').addClass('fw-postbox-without-name');
				}
			});
		}
	}

	/** Init tabs */
	(function(){
		var htmlAttrName = 'data-fw-tab-html',
			initTab = function($tab) {
				var html;

				if (html = $tab.attr(htmlAttrName)) {
					fwEvents.trigger('fw:options:init', {
						$elements: $tab.removeAttr(htmlAttrName).html(html),
						/**
						 * Sometimes we want to perform some action just when
						 * lazy tabs are rendered. It's important in those cases
						 * to distinguish regular fw:options:init events from
						 * the ones that will render tabs. Passing by this little
						 * detail may break some widgets because fw:options:init
						 * event may be fired even when tabs are not yet rendered.
						 *
						 * That's how you can be sure that you'll run a piece
						 * of code just when tabs will be arround 100%.
						 *
						 * fwEvents.on('fw:options:init', function (data) {
						 *   if (! data.lazyTabsUpdated) {
						 *     return;
						 *   }
						 *
						 *   // Do your business
						 * });
						 *
						 */
						lazyTabsUpdated: true
					});
				}
			},
			initAllTabs = function ($el) {
				var selector = '.fw-options-tab[' + htmlAttrName + ']', $tabs;

				// fixes https://github.com/ThemeFuse/Unyson/issues/1634
				$el.each(function(){
					if ($(this).is(selector)) {
						initTab($(this));
					}
				});

				// initialized tabs can contain tabs, so init recursive until nothing is found
				while (($tabs = $el.find(selector)).length) {
					$tabs.each(function(){ initTab($(this)); });
				}
			};

		fwEvents.on('fw:options:init:tabs', function (data) {
			initAllTabs(data.$elements);
		});

		fwEvents.on('fw:options:init', function (data) {
			var $tabs = data.$elements.find('.fw-options-tabs-wrapper:not(.initialized)');

			if (localized.lazy_tabs) {
				$tabs.tabs({
					create: function (event, ui) {
						initTab(ui.panel);
					},
					activate: function (event, ui) {
						initTab(ui.newPanel);
						ui.newPanel.closest('.fw-options-tabs-contents')[0].scrollTop = 0
					}
				});

				$tabs
					.closest('form')
					.off('submit.fw-tabs')
					.on('submit.fw-tabs', function (e) {
						if (!$(this).hasClass('prevent-all-tabs-init')) {
							// All options needs to be present in html to be sent in POST on submit
							initAllTabs($(this));
						}
						// A NATIVE (non-ajax) submit (an ajax form carries `prevent-all-tabs-init` and packs in fw-form-helpers.js) packs the option fields into one `fw_options_json` input and disables the
						// originals — thousands of fields past a host's `max_input_vars` were silently dropped (the ajax path
						// packs in fw-form-helpers.js; the server unpacks either — includes/options-post-pack.php).
						if (!$(this).hasClass('prevent-all-tabs-init') && !e.isDefaultPrevented() && !$(this).data('fw-packed') && typeof window.fwForm === 'object' && typeof window.fwForm.packOptions === 'function') {
							var $f = $(this), $opts = $f.find('[name]').filter(function () { return !this.disabled && window.fwForm.isPackable(this.name); });
							if ($opts.length) {
								var pairs = $opts.serializeArray().map(function (fld) { return [fld.name, fld.value]; });
								$f.append($('<input type="hidden" name="fw_options_json">').val(JSON.stringify(pairs)));
								$opts.prop('disabled', true);
								$f.data('fw-packed', true);
							}
						}
					});
			} else {
				$tabs.tabs({
					activate: function (event, ui) {
						ui.newPanel.closest('.fw-options-tabs-contents')[0].scrollTop = 0
					}
				});
			}

			$tabs.each(function () {
				var $this = $(this);

				if (!$this.parent().closest('.fw-options-tabs-wrapper').length) {
					// add special class to first level tabs
					$this.addClass('fw-options-tabs-first-level');
				}
			});

			$tabs.addClass('initialized');
		});
	})();

	/**
	 * Remote tabs. An options modal's panel arrives with only the first tab of
	 * each tab set built; the others are empty, marked data-fw-tab-remote, and
	 * fetched here when opened (or as soon as the pointer rests on the tab's
	 * name). A panel is about a fifth of the size, so the modal opens faster.
	 * Saving keeps the values of tabs that were never loaded (fw.js,
	 * OptionsModal.getValuesFromServer).
	 */
	(function(){
		var attr = 'data-fw-tab-remote';

		function findTab(options, id) {
			if (!options || typeof options !== 'object') return null;

			var list = Array.isArray(options) ? options : [options];

			for (var i = 0; i < list.length; i++) {
				var entry = list[i];

				if (!entry || typeof entry !== 'object') continue;

				for (var key in entry) {
					var def = entry[key];

					if (!def || typeof def !== 'object') continue;

					if (key === id && def.type === 'tab') return def;

					if (def.options) {
						var found = findTab(def.options, id);
						if (found) return found;
					}
				}
			}

			return null;
		}

		function requestFor($panel) {
			var modal = $panel.closest('form').data('modal'),
				def = modal ? findTab(modal.get('options'), $panel.attr(attr)) : null;

			return def ? { options: def.options, values: modal.get('values') || {} } : null;
		}

		/**
		 * Background preload. Once the first tab is shown and the browser is
		 * idle, ONE request fetches the whole panel (every tab built); each
		 * remote tab then fills from it, so a click opens at once. One request
		 * rather than one per tab: on most hosts WordPress start-up is the
		 * larger part of a request's time.
		 */
		function fullPanelFor($form) {
			var promise = $form.data('fwFullPanel');

			if (promise) return promise;

			var modal = $form.data('modal');

			if (!modal) return null;

			var deferred = jQuery.Deferred();

			$form.data('fwFullPanel', deferred.promise());

			fw.options.fetchHtml(modal.get('options'), modal.get('values') || {})
				.done(function (html) {
					try {
						// A detached document is inert: its scripts and images do not load.
						var doc = document.implementation.createHTMLDocument('');
						doc.body.innerHTML = html;
						deferred.resolve(doc);
					} catch (e) {
						deferred.reject(e);
					}
				})
				.fail(function (error) { deferred.reject(error); });

			return deferred.promise();
		}

		function tabHtmlFrom(doc, tabId) {
			var el = doc.getElementById('fw-options-tab-' + tabId);

			if (!el) return null;

			return el.hasAttribute('data-fw-tab-html') ? el.getAttribute('data-fw-tab-html') : el.innerHTML;
		}

		function schedulePreload($form) {
			if (!$form.length || $form.data('fwFullPanel') || $form.data('fwPreloadScheduled')) return;

			$form.data('fwPreloadScheduled', true);

			var run = function () {
				if (!$form.closest('body').length || !$form.find('[' + attr + ']').length) return;

				var promise = fullPanelFor($form);

				if (promise) promise.fail(function () {
					// Let the per-tab fetch take over.
					$form.removeData('fwFullPanel');
				});
			};

			// Wait for the first tab's scripts to settle, then use idle time.
			setTimeout(function () {
				if (window.requestIdleCallback) {
					window.requestIdleCallback(run, { timeout: 1500 });
				} else {
					run();
				}
			}, 300);
		}

		function fillPanel($panel, html) {
			$panel.removeAttr(attr + ' data-fw-tab-ids').removeData('fwTabLoading').html(html);
			fwEvents.trigger('fw:options:init', { $elements: $panel, lazyTabsUpdated: true });
		}

		function fetchSingleTab($panel) {
			var req = requestFor($panel);

			if (!req) {
				$panel.removeData('fwTabLoading').empty();
				return;
			}

			fw.options.fetchHtml(req.options, req.values, { remote_tabs: true })
				.done(function (html) { fillPanel($panel, html); })
				.fail(function (error) {
					$panel.removeData('fwTabLoading')
						.html('<p class="fw-text-danger" style="padding:20px;">' + String(error) + '</p>');
				});
		}

		function loadRemoteTab($panel) {
			if (!$panel || !$panel.length || !$panel.attr(attr) || $panel.data('fwTabLoading')) return;

			var tabId = $panel.attr(attr),
				$form = $panel.closest('form'),
				// Opened before the preload began: begin it now and wait on it,
				// rather than a one-tab request with the preload racing behind it.
				full = $form.data('fwFullPanel') || fullPanelFor($form);

			$panel.data('fwTabLoading', true)
				.html('<div class="fw-options-tab-loading" style="padding:40px;text-align:center;"><span class="spinner is-active" style="float:none;margin:0;"></span></div>');

			if (!full) {
				fetchSingleTab($panel);
				return;
			}

			full.done(function (doc) {
				var html = tabHtmlFrom(doc, tabId);

				if (html === null) {
					fetchSingleTab($panel);
				} else {
					fillPanel($panel, html);
				}
			}).fail(function () {
				fetchSingleTab($panel);
			});
		}

		fwEvents.on('fw:options:init', function (data) {
			data.$elements.find('.fw-options-tabs-wrapper:not(.fw-remote-tabs-bound)').each(function () {
				var $wrapper = $(this).addClass('fw-remote-tabs-bound');

				if ($wrapper.find('[' + attr + ']').length) {
					schedulePreload($wrapper.closest('form'));
				}

				$wrapper.on('tabsactivate', function (e, ui) {
					if (ui && ui.newPanel && $(e.target).is($wrapper)) {
						loadRemoteTab(ui.newPanel);
					}
				});

				// Pointer resting on a tab's name: start fetching it.
				$wrapper.children('.fw-options-tabs-list').on('mouseenter', 'a', function () {
					var $panel = $wrapper.find(this.getAttribute('href')).first();

					if ($panel.attr(attr) && !$panel.data('fwTabLoading') && !$panel.closest('form').data('fwFullPanel')) {
						var req = requestFor($panel);
						if (req) fw.options.fetchHtml.prefetch(req.options, req.values, { remote_tabs: true });
					}
				});
			});
		});
	})();

	/** Init boxes */
	fwEvents.on('fw:options:init', function (data) {
		var $boxes = data.$elements.find('.fw-postbox:not(.initialized)');

		hideBoxEmptyTitles(
			$boxes.filter('.fw-backend-postboxes > .fw-postbox')
		);

		addPostboxToggles($boxes);

		/**
		 * leave open only first boxes
		 */
		$boxes
			.filter('.fw-backend-postboxes > .fw-postbox:not(.fw-postbox-without-name):not(:first-child):not(.prevent-auto-close)')
			.addClass('closed');

		$boxes.addClass('initialized');

		// trigger on box custom event for others to do something after box initialized
		$boxes.trigger('fw-options-box:initialized');
	});

	/** Init options */
	fwEvents.on('fw:options:init', function (data) {
		data.$elements.find('.fw-backend-option:not(.initialized)')
			// do nothing, just a the initialized class to make the fadeIn css animation effect
			.addClass('initialized');
	});

	/** Fixes */
	fwEvents.on('fw:options:init', function (data) {
		{
			var eventNamespace = '.fw-backend-postboxes';

			data.$elements.find('.postbox:not(.fw-postbox) .fw-option')
				.closest('.postbox:not(.fw-postbox)')

				/**
				 * Add special class to first level postboxes that contains framework options (on post edit page)
				 */
				.addClass('postbox-with-fw-options')

				/**
				 * Prevent event to be propagated to first level WordPress sortable (on edit post page)
				 * If not prevented, boxes within options can be dragged out of parent box to first level boxes
				 */
				.off('mousedown'+ eventNamespace) // remove already attached (happens when this script is executed multiple times on the same elements)
				.on('mousedown'+ eventNamespace, '.fw-postbox > .hndle, .fw-postbox > .handlediv', function(e){
					e.stopPropagation();
				});
		}

		/**
		 * disable sortable (drag/drop) for postboxes created by framework options
		 * (have no sense, the order is not saved like for first level boxes on edit post page)
		 */
		{
			var $sortables = data.$elements
				.find('.postbox:not(.fw-postbox) .fw-postbox, .fw-options-tabs-wrapper .fw-postbox')
				.closest('.fw-backend-postboxes')
				.not('.fw-sortable-disabled');

			$sortables.each(function(){
				try {
					$(this).sortable('destroy');
				} catch (e) {
					// happens when not initialized
				}
			});

			$sortables.addClass('fw-sortable-disabled');
		}

		/** hide bottom border from last option inside box */
		{
			data.$elements.find('.postbox-with-fw-options > .inside, .fw-postbox > .inside')
				.append('<div class="fw-backend-options-last-border-hider"></div>');
		}

		hideBoxEmptyTitles(
			data.$elements.find('.postbox-with-fw-options')
		);
	});

	/**
	 * Help tips (i)
	 */
	(function(){
		fwEvents.on('fw:options:init', function (data) {
			var $helps = data.$elements.find('.fw-option-help:not(.initialized)');

			fw.tooltip($helps);

			$helps.addClass('initialized');
		});
	})();

	$('#side-sortables').addClass('fw-force-xs');
});
