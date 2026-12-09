<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * Backend functionality
 * PHP Version: 7.4 or higher
 */
final class _FW_Component_Backend {

	/**
	 * @var FW_Settings_Form
	 */
	private ?FW_Settings_Form $settings_form = null;

	private array $available_render_designs = [
		'default', 'taxonomy', 'customizer', 'empty'
	];

	private string $default_render_design = 'default';

	/**
	 * The singleton instance of Parsedown class that is used across
	 * whole framework.
	 *
	 * @since 2.6.9
	 */
	private ?Parsedown $markdown_parser = null;

	/**
	 * Contains all option types
	 * @var FW_Option_Type[]
	 */
	private array $option_types = [];

	/**
	 * @var FW_Option_Type_Undefined
	 */
	private ?FW_Option_Type_Undefined $undefined_option_type = null;

	/**
	 * Store container types for registration, until they will be required
	 * @var array|false
	 *      array Can have some pending container types in it
	 *      false Container types already requested and were registered, so do not use pending anymore
	 */
	private array|false $container_types_pending_registration = [];

	/**
	 * Contains all container types
	 * @var FW_Container_Type[]
	 */
	private array $container_types = [];

	/**
	 * @var FW_Container_Type_Undefined
	 */
	private ?FW_Container_Type_Undefined $undefined_container_type = null;

	private bool $static_registered = false;

	/**
	 * @var FW_Access_Key
	 */
	private ?FW_Access_Key $access_key = null;

	/**
	 * @internal
	 */
	public function _get_settings_page_slug(): string {
		/** Filters the admin slug used for the framework's Settings page (default 'fw-settings'). */
		return apply_filters('fw_get_settings_page_slug', 'fw-settings');
	}

	/**
	 * @return string
	 * @since 2.6.3
	 */
	public function get_options_name_attr_prefix(): string {
		return 'fw_options';
	}

	/**
	 * @return string
	 * @since 2.6.3
	 */
	public function get_options_id_attr_prefix(): string {
		return 'fw-option-';
	}

	private function get_current_edit_taxonomy(): array {
		static $cache_current_taxonomy_data = null;

		if ($cache_current_taxonomy_data !== null) {
			return $cache_current_taxonomy_data;
		}

		$result = [
			'taxonomy' => null,
			'term_id'  => 0,
		];

		do {
			if (!is_admin()) {
				break;
			}

			// code from /wp-admin/admin.php line 110
			{
				if (isset($_REQUEST['taxonomy']) && taxonomy_exists((string) $_REQUEST['taxonomy'])) {
					$taxnow = (string) $_REQUEST['taxonomy'];
				} else {
					$taxnow = '';
				}
			}

			if (empty($taxnow)) {
				break;
			}

			$result['taxonomy'] = $taxnow;

			if (empty($_REQUEST['tag_ID'])) {
				return $result;
			}

			// code from /wp-admin/edit-tags.php
			{
				$tag_ID = (int) $_REQUEST['tag_ID'];
			}

			$result['term_id'] = $tag_ID;
		} while (false);

		$cache_current_taxonomy_data = $result;

		return $cache_current_taxonomy_data;
	}

	public function __construct() {}

	/**
	 * @internal
	 */
	public function _init(): void {
		if (is_admin()) {
			$this->settings_form = new FW_Settings_Form_Theme('theme-settings');
		}

		$this->add_actions();
		$this->add_filters();
	}

	/**
	 * @internal
	 */
	public function _after_components_init(): void {}

	private function get_access_key(): FW_Access_Key {
		if (!$this->access_key) {
			$this->access_key = new FW_Access_Key('fw_backend');
		}

		return $this->access_key;
	}

	private function add_actions(): void {
		if (is_admin()) {
			add_action('add_meta_boxes', [$this, '_action_create_post_meta_boxes'], 10, 2);
			add_action('init', [$this, '_action_init'], 20);
			add_action(
				'admin_enqueue_scripts',
				[$this, '_action_admin_register_scripts'],
				/**
				 * Usually when someone register/enqueue a script/style to be used in other places
				 * in 'admin_enqueue_scripts' actions with default (not set) priority 10, they use priority 9.
				 * Use here priority 8, in case those scripts/styles used in actions with priority 9
				 * are using scripts/styles registered here
				 */
				8
			);
			add_action(
				'admin_enqueue_scripts',
				[$this, '_action_admin_enqueue_scripts'],
				/**
				 * In case some custom defined option types are using script/styles registered
				 * in actions with default priority 10 (make sure the enqueue is executed after register)
				 */
				11
			);

			// render and submit options from javascript
			{
				add_action('wp_ajax_fw_backend_options_render', [$this, '_action_ajax_options_render']);
				add_action('wp_ajax_fw_backend_options_get_values', [$this, '_action_ajax_options_get_values']);
				add_action('wp_ajax_fw_backend_options_get_values_json', [$this, '_action_ajax_options_get_values_json']);
			}
		}

		add_action('save_post', [$this, '_action_save_post'], 7, 3);
		add_action('wp_restore_post_revision', [$this, '_action_restore_post_revision'], 10, 2);
		add_action('_wp_put_post_revision', [$this, '_action__wp_put_post_revision']);

		add_action('customize_register', [$this, '_action_customize_register'], 7);
	}

	private function add_filters(): void {
		if (is_admin()) {
			add_filter('admin_footer_text', [$this, '_filter_admin_footer_text'], 11);
			add_filter('update_footer', [$this, '_filter_footer_version'], 11);
		}
	}

	/**
	 * @param string|FW_Option_Type $option_type_class
	 * @param string|null $type
	 *
	 * @internal
	 */
	private function register_option_type(string $option_type_class, ?string $type = null): void {
		if ($type === null) {
			try {
				$type = $this->get_instance($option_type_class)->get_type();
			} catch (FW_Option_Type_Exception_Invalid_Class $exception) {
				if (!is_subclass_of($option_type_class, 'FW_Option_Type')) {
					trigger_error('Invalid option type class ' . $option_type_class, E_USER_WARNING);
					return;
				}
			}
		}

		if (isset($this->option_types[$type])) {
			trigger_error('Option type "' . $type . '" already registered', E_USER_WARNING);
			return;
		}

		$this->option_types[$type] = $option_type_class;
	}

	/**
	 * @param string|FW_Container_Type $container_type_class
	 * @param string|null $type
	 *
	 * @internal
	 */
	private function register_container_type(string $container_type_class, ?string $type = null): void {
		if ($type === null) {
			try {
				$type = $this->get_instance($container_type_class)->get_type();
			} catch (FW_Option_Type_Exception_Invalid_Class $exception) {
				if (!is_subclass_of($container_type_class, 'FW_Container_Type')) {
					trigger_error('Invalid container type class ' . $container_type_class, E_USER_WARNING);
					return;
				}
			}
		}

		if (isset($this->container_types[$type])) {
			trigger_error('Container type "' . $type . '" already registered', E_USER_WARNING);
			return;
		}

		$this->container_types[$type] = $container_type_class;
	}

	/**
	 * Whether the backend options-editing runtime is allowed to register /
	 * enqueue on the FRONT END for the current request.
	 *
	 * The runtime (fw / fw.OptionsModal / fw-backend-options / reactive options +
	 * every option-type's statics) is normally admin-only. A front-end editor —
	 * e.g. the Live Page Editor extension, which renders the options UI on the
	 * site itself — can opt a specific request in via this filter instead of
	 * re-registering every handle by hand. Only honored during wp_enqueue_scripts
	 * so the registration timing matches the admin (admin_enqueue_scripts) flow.
	 *
	 * @return bool
	 */
	private function allow_frontend_options_runtime(): bool
	{
		/** Filters whether the options-UI static assets may register on the front end, for front-end editors like the Live Page Editor. */
		return (bool) apply_filters('fw:backend:enqueue-options-on-frontend', false)
			&& (doing_action('wp_enqueue_scripts') || did_action('wp_enqueue_scripts'));
	}

	/**
	 * Register framework backend static assets (scripts/styles).
	 *
	 * @internal
	 */
	private function register_static(): void
	{
		if (
			! doing_action('admin_enqueue_scripts')
			&& ! did_action('admin_enqueue_scripts')
			&& ! $this->allow_frontend_options_runtime()
		) {
			/**
			 * Do not wp_enqueue/register_...() because at this point not all handles have been registered
			 * and maybe they are used in dependencies in handles that are going to be enqueued.
			 * So as a result some handles will not be enqueued because of not registered dependencies.
			 */
			return;
		}

		if ($this->static_registered) {
			return;
		}

		/**
		 * Register styles/scripts only in admin area. On the front end this is
		 * normally disallowed (these assets are backend-only and may change), but
		 * a request can explicitly opt in via the
		 * `fw:backend:enqueue-options-on-frontend` filter — see
		 * allow_frontend_options_runtime() — so a front-end options editor can
		 * reuse the framework's own registration instead of duplicating it.
		 */
		if (! is_admin() && ! $this->allow_frontend_options_runtime()) {
			$this->static_registered = true;
			return;
		}

		wp_register_script(
			'fw-events',
			fw_get_framework_asset_uri('/static/js/fw-events.js'),
			[],
			fw()->manifest->get_version(),
			true
		);

		{
			wp_register_style(
				'fw-tooltip',
				fw_get_framework_asset_uri('/static/css/fw-tooltip.css'),
				[],
				fw()->manifest->get_version()
			);

			/**
			 * Floating UI — the positioning engine behind fw-tooltip.
			 * Two files by necessity: the UMD `dom` build reads window.FloatingUICore,
			 * so `core` has to be registered as its dependency rather than merged.
			 */
			wp_register_script(
				'fw-floating-ui-core',
				fw_get_framework_directory_uri('/static/libs/floating-ui/floating-ui.core.umd.min.js'),
				[],
				fw()->manifest->get_version()
			);
			wp_register_script(
				'fw-floating-ui',
				fw_get_framework_directory_uri('/static/libs/floating-ui/floating-ui.dom.umd.min.js'),
				['fw-floating-ui-core'],
				fw()->manifest->get_version()
			);

			/**
			 * The framework tooltip: $.fn.fwTooltip, in static/js/fw-tooltip.js.
			 *
			 * Named for what it does rather than for the library underneath — the
			 * previous implementation put its vendor in the handle, the class names
			 * and the plugin method, so when that vendor stopped being maintained the
			 * naming advertised it. Floating UI is an implementation detail here.
			 */
			wp_register_script(
				'fw-tooltip',
				fw_get_framework_asset_uri('/static/js/fw-tooltip.js'),
				['jquery', 'fw-floating-ui'],
				fw()->manifest->get_version()
			);
		}

		/**
		 * Important!
		 * Call wp_enqueue_media() before wp_enqueue_script('fw') (or using 'fw' in your script dependencies)
		 * otherwise fw.OptionsModal won't work
		 */
		{
			/**
			 * 'media-views' is a STYLE dependency, not an optional nicety.
			 *
			 * fw.css does not style the modal from scratch — fw.Modal / fw.soleModal /
			 * fw.confirm render WordPress's own `.media-modal` markup, and fw.css only
			 * layers overrides on top of it (`body > .fw-modal > .media-modal`, the
			 * backdrop rules, the confirm variants). The rules that make a modal a
			 * modal — position:fixed, the backdrop, the centering — come from core's
			 * 'media-views' stylesheet.
			 *
			 * Without it the dialog still opens and is still in the DOM, but renders
			 * as position:static content in normal document flow at the bottom of the
			 * page. On an admin page that never calls wp_enqueue_media() that made
			 * fw.confirm() unusable — the shortcodes settings page's Delete guard
			 * appeared as stray unstyled text instead of a dialog, so the destructive
			 * action could not be confirmed.
			 *
			 * Declaring it here fixes the whole class of page rather than one caller.
			 * It is style-only (no media JS), and pages that already call
			 * wp_enqueue_media() are unaffected — the handle is simply already enqueued.
			 * The note below still stands for the SCRIPT side: fw.OptionsModal needs
			 * the media JS, which only wp_enqueue_media() provides.
			 */
			// Version fw.css / fw-modal-frame.js with the SERVED file's mtime on top of the manifest
			// version, so an edit to these core assets busts the browser cache between releases (the
			// manifest version alone stays fixed until a release — which left the old min served after
			// a fix). Prod serves the .min; keep the max mtime of source + min so editing either busts.
			$fw_dir  = fw_get_framework_directory( '/static' );
			$fw_ver  = fw()->manifest->get_version();
			$fw_mt   = function ( $rel ) use ( $fw_dir, $fw_ver ) {
				$mt = 0;
				foreach ( array( $rel, preg_replace( '/\.(css|js)$/', '.min.$1', $rel ) ) as $p ) {
					if ( is_file( $fw_dir . $p ) ) { $mt = max( $mt, (int) filemtime( $fw_dir . $p ) ); }
				}
				return $mt ? $fw_ver . '.' . $mt : $fw_ver;
			};

			wp_register_style(
				'fw',
				fw_get_framework_asset_uri('/static/css/fw.css'),
				['fw-tooltip', 'media-views'],
				$fw_mt( '/css/fw.css' )
			);

			wp_register_script(
				'fw-reactive-options-registry',
				fw_get_framework_asset_uri('/static/js/fw-reactive-options-registry.js'),
				['fw', 'fw-events'],
				false
			);

			wp_register_script(
				'fw-reactive-options-simple-options',
				fw_get_framework_asset_uri('/static/js/fw-reactive-options-simple-options.js'),
				['fw', 'fw-events', 'fw-reactive-options-undefined-option'],
				false
			);

			wp_register_script(
				'fw-reactive-options-undefined-option',
				fw_get_framework_asset_uri('/static/js/fw-reactive-options-undefined-option.js'),
				['fw', 'fw-events', 'fw-reactive-options-registry'],
				false
			);

			wp_register_script(
				'fw-reactive-options',
				fw_get_framework_asset_uri('/static/js/fw-reactive-options.js'),
				[
					'fw', 'fw-events', 'fw-reactive-options-undefined-option',
					'fw-reactive-options-simple-options'
				],
				false
			);

			/**
			 * fw-oo — the Backbone-free primitives fw.js is built on (fw.Events,
			 * fw.Class, fw.View). Replaces the framework's use of Backbone.Model /
			 * Backbone.View.
			 */
			wp_register_script(
				'fw-oo',
				fw_get_framework_asset_uri('/static/js/fw-oo.js'),
				array(),
				fw()->manifest->get_version(),
				false
			);

			/**
			 * fw-modal-frame — fw.ModalFrame, the plain-JavaScript replacement for
			 * wp.media.view.MediaFrame that the options modal is built on. Depends on
			 * fw-oo (fw.View) and jQuery only; notably NOT on backbone or wp.media.
			 */
			wp_register_script(
				'fw-modal-frame',
				fw_get_framework_asset_uri('/static/js/fw-modal-frame.js'),
				array( 'jquery', 'fw-oo' ),
				$fw_mt( '/js/fw-modal-frame.js' ),
				false
			);

			wp_register_script(
				'fw',
				fw_get_framework_asset_uri('/static/js/fw.js'),
				// jquery-ui-draggable is required: fw.OptionsModal's draggable/centered
				// panel attaches jQuery UI draggable. In wp-admin it happens to be loaded
				// by other admin scripts, but on a front-end options editor (Live Editor)
				// it isn't — without it the panel's draggable IIFE bails and the panel
				// opens un-centered, un-draggable, with no backdrop. Declaring it here
				// guarantees it wherever fw.js loads. (WP registers the handle on the
				// front end too, so this only prints it when fw.js is actually enqueued.)
				// 'backbone' is deliberately NOT a dependency any more: fw.js builds on
				// fw-oo (fw.Class / fw.View) and fw-modal-frame instead of
				// Backbone.Model / Backbone.View / wp.media.view.MediaFrame.
				//
				// 'underscore' is GONE as of 2.16.13: fw.js is now genuinely
				// Underscore-free (the ~25 _.bind / _.extend / _.filter calls are
				// native bind/Object.assign/Array.prototype.filter), and it ships its
				// own fw.template / fw.escapeHtml / fw.throttle / fw.debounce helpers.
				//
				// HISTORY — do not repeat it: Underscore originally arrived here
				// transitively as a dependency OF backbone. Dropping backbone silently
				// dropped Underscore too, and on pages where nothing else happened to
				// enqueue it `_` was undefined — fw.confirm() threw and the Extensions
				// manager's Remove button broke with no visible error.
				//
				// The lesson, now enforced: ANY script that uses `_` must declare
				// 'underscore' in its OWN dependency array. Never rely on inheriting it
				// through 'fw'. (The remaining Underscore users — the builder canvas,
				// page-builder, forms, crm, megamenu — each declare it.)
				['jquery', 'jquery-ui-draggable', 'fw-events', 'fw-oo', 'fw-modal-frame', 'fw-tooltip'],
				fw()->manifest->get_version(),
				false // false fixes https://github.com/ThemeFuse/Unyson/issues/1625#issuecomment-224219454
			);

			wp_localize_script('fw', '_fw_localized', [
				'FW_URI'     => fw_get_framework_directory_uri(),
				'SITE_URI'   => site_url(),
				/** Filters the URL of the loader/spinner image passed to framework JavaScript (default the framework logo SVG). */
				'LOADER_URI' => apply_filters('fw_loader_image', fw_get_framework_directory_uri() . '/static/img/logo.svg'),
				'l10n'       => array_merge(
					$l10n = [
						'modal_save_btn' => __('Save', 'fw'),
						'done'     => __('Done', 'fw'),
						'ah_sorry' => __('Ah, Sorry', 'fw'),
						'reset'    => __('Reset', 'fw'),
						'apply'    => __('Apply', 'fw'),
						'cancel'   => __('Cancel', 'fw'),
						'ok'       => __('Ok', 'fw'),
					],
					/**
					 * fixes https://github.com/ThemeFuse/Unyson/issues/2381
					 * @since 2.6.14
					 */
					apply_filters('fw_js_l10n', $l10n)
				),
				'options_modal' => [
					/**
					 * Filters whether the options modal's default Reset button is disabled.
					 *
					 * @since 2.6.13
					 */
					'default_reset_bnt_disabled' => apply_filters('fw:option-modal:default:reset-btn-disabled', false),
				],
			]);
		}

		{
			wp_register_style(
				'fw-backend-options',
				fw_get_framework_asset_uri('/static/css/backend-options.css'),
				['fw'],
				fw()->manifest->get_version()
			);

			/**
			 * The admin refresh ships in two layers on top of backend-options.css:
			 * `-grid` de-Bootstraps the option row (float grid -> CSS Grid) and
			 * `-skin` paints it. Both DEPEND on 'fw-backend-options' rather than
			 * merely listing it, because between rules of equal specificity the one
			 * printed last wins -- the skin has to cascade after the base it
			 * overrides, and a dependency is what guarantees that ordering.
			 */
			wp_register_style(
				'fw-backend-options-grid',
				fw_get_framework_asset_uri('/static/css/backend-options-grid.css'),
				['fw-backend-options'],
				fw()->manifest->get_version()
			);

			wp_register_style(
				'fw-backend-options-skin',
				fw_get_framework_asset_uri('/static/css/backend-options-skin.css'),
				['fw-backend-options-grid'],
				fw()->manifest->get_version()
			);

			wp_register_script(
				'fw-backend-options',
				fw_get_framework_asset_uri('/static/js/backend-options.js'),
				['fw', 'fw-events', 'fw-reactive-options', 'postbox', 'jquery-ui-tabs'],
				fw()->manifest->get_version(),
				true
			);

			wp_localize_script('fw', '_fw_backend_options_localized', [
				'lazy_tabs' => fw()->theme->get_config('lazy_tabs'),
				'nonce'     => wp_create_nonce( 'fw_backend_options' ),
			]);
		}

		{
			/**
			 * Structural styles ship with the engine; the framework's own appearance
			 * lives in the option-type stylesheets that depend on this handle.
			 */
			wp_register_style(
				'fw-select-base',
				fw_get_framework_directory_uri('/static/libs/tom-select/tom-select.base.css'),
				[],
				fw()->manifest->get_version()
			);
			wp_register_style(
				'fw-select',
				fw_get_framework_asset_uri('/static/css/fw-select.css'),
				['fw-select-base'],
				fw()->manifest->get_version()
			);

			/**
			 * The engine, then the framework adapter. As with fw-tooltip, the handle
			 * is named for the control rather than the library behind it — see
			 * static/js/fw-select.js.
			 */
			wp_register_script(
				'fw-select-engine',
				fw_get_framework_directory_uri('/static/libs/tom-select/tom-select.complete.min.js'),
				[],
				fw()->manifest->get_version(),
				true
			);
			wp_register_script(
				'fw-select',
				fw_get_framework_asset_uri('/static/js/fw-select.js'),
				['jquery', 'fw-select-engine'],
				fw()->manifest->get_version(),
				true
			);
		}

		wp_register_style(
			'font-awesome',
			fw_get_framework_directory_uri('/static/libs/font-awesome/css/font-awesome.min.css'),
			[],
			fw()->manifest->get_version()
		);

		/**
		 * backwards compatibility, in case extensions are not up-to-date
		 * todo: remove in next major version
		 * https://github.com/ThemeFuse/Unyson/issues/2198
		 * @deprecated
		 */
		wp_register_style('fw-font-awesome', fw_get_framework_directory_uri('/static/libs/font-awesome/css/font-awesome.min.css'));

		/**
		 * The 'backbone-relational' handle and its vendored library were removed
		 * in 2.16.17. Its only consumer was the builder's `_items` HasMany
		 * relation, which is now fw.Class's `nested` declaration (builder 1.2.76),
		 * leaving the script registered but never enqueued and the file dead
		 * weight in every release ZIP.
		 *
		 * Note for anyone restoring it: the framework's code is Backbone-free as
		 * of 2.16.16 — 'backbone' itself is still WordPress's own handle and is
		 * untouched, it is simply no longer a dependency of anything here.
		 */

		wp_register_script(
			'fw-form-helpers',
			fw_get_framework_asset_uri('/static/js/fw-form-helpers.js'),
			['jquery'],
			fw()->manifest->get_version(),
			true
		);

		wp_register_style(
			'fw-unycon',
			fw_get_framework_directory_uri('/static/libs/unycon/unycon.css'),
			[],
			fw()->manifest->get_version()
		);

		$this->static_registered = true;
	}


	/**
	 * @param string $class
	 *
	 * @return FW_Option_Type|FW_Container_Type
	 * @throws FW_Option_Type_Exception_Invalid_Class
	 */
	protected function get_instance(string $class): FW_Option_Type|FW_Container_Type
	{
		if (!class_exists($class) || 
			(!is_subclass_of($class, FW_Option_Type::class) && !is_subclass_of($class, FW_Container_Type::class))) {
			throw new FW_Option_Type_Exception_Invalid_Class($class);
		}

		return new $class;
	}


	public function _filter_admin_footer_text(string $html): string
	{
		if (
			(
				current_user_can('update_themes')
				|| current_user_can('update_plugins')
			)
			&&
			fw_current_screen_match([
				'only' => [
					['parent_base' => fw()->extensions->manager->get_page_slug()] // Unyson Extensions page
				]
			])
		) {
			return (empty($html) ? '' : $html . '<br/>')
				. '<em>'
				. str_replace(
					[
						'{wp_review_link}',
						'{facebook_share_link}',
						'{twitter_share_link}',
					],
					[
						fw_html_tag('a', [
							'target' => '_blank',
							'href'   => 'https://wordpress.org/support/view/plugin-reviews/unyson?filter=5#postform',
						], __('leave a review', 'fw')),
						fw_html_tag('a', [
							'target' => '_blank',
							'href'   => 'https://www.facebook.com/sharer/sharer.php?' . http_build_query([
								'u' => 'http://unyson.io',
							]),
							'onclick' => 'return !window.open(this.href, \'Facebook\', \'width=640,height=300\')',
						], __('Facebook', 'fw')),
						fw_html_tag('a', [
							'target' => '_blank',
							'href'   => 'https://twitter.com/home?' . http_build_query([
								'status' => __('Unyson WordPress Framework is the fastest and easiest way to develop a premium theme. I highly recommend it', 'fw')
									. ' http://unyson.io/ #UnysonWP',
							]),
							'onclick' => 'return !window.open(this.href, \'Twitter\', \'width=640,height=430\')',
						], __('Twitter', 'fw')),
					],
					__('If you like Unyson, {wp_review_link}, share on {facebook_share_link} or {twitter_share_link}.', 'fw')
				)
				. '</em>';
		}

		return $html;
	}

	/**
	 * Print framework version in the admin footer
	 *
	 * @param string $html
	 *
	 * @return string
	 * @internal
	 */
	public function _filter_footer_version(string $html): string
	{
		if (current_user_can('update_themes') || current_user_can('update_plugins')) {
			return (empty($html) ? '' : $html . ' | ') . fw()->manifest->get_name() . ' ' . fw()->manifest->get_version();
		}

		return $html;
	}

	/**
	 * @param string $post_type
	 * @param WP_Post|null $post
	 */
	public function _action_create_post_meta_boxes(string $post_type, ?WP_Post $post = null): void
	{
		if ('comment' === $post_type || (isset($_GET['vc_action']) && $_GET['vc_action'] === 'vc_inline')) {
			/**
			 * 1. https://github.com/ThemeFuse/Unyson/issues/3052
			 * 2. This is wrong, comment is not a post(type) it is stored in a separate db table and has a separate meta (wp_comments and wp_commentmeta)
			 */
			return;
		}

		if (!($post instanceof WP_Post)) {
			return;
		}

		$options = fw()->theme->get_post_options($post_type);

		if (empty($options)) {
			return;
		}

		$collected = [];

		fw_collect_options($collected, $options, [
			'limit_option_types'    => false,
			'limit_container_types' => false,
			'limit_level'           => 1,
		]);

		if (empty($collected)) {
			return;
		}

		$values = fw_get_db_post_option($post->ID);

		foreach ($collected as $id => &$option) {
			if (isset($option['options']) && ($option['type'] === 'box' || $option['type'] === 'group')) {
				$context  = $option['context'] ?? 'normal';
				$priority = $option['priority'] ?? 'default';

				add_meta_box(
					"fw-options-box-{$id}",
					empty($option['title']) ? ' ' : $option['title'],
					[$this, 'render_meta_box'],
					$post_type,
					$context,
					$priority,
					['fw_box_html' => $this->render_options($option['options'], $values)]
				);
			} else { // this is not a box, wrap it in auto-generated box
				add_meta_box(
					'fw-options-box:auto-generated:' . time() . ':' . fw_unique_increment(),
					' ',
					[$this, 'render_meta_box'],
					$post_type,
					'normal',
					'default',
					$this->render_options([$id => $option], $values)
				);
			}
		}
	}

	public function render_meta_box($post, array $args): void
	{
		if (empty($args['args'])) {
			return;
		}

		if (isset($args['args']['fw_box_html'])) {
			echo $args['args']['fw_box_html'];
		} elseif (!is_array($args['args'])) {
			echo $args['args'];
		}
	}

	/**
	 * @param object $term
	 */
	public function _action_create_taxonomy_options(object $term): void
	{
		$options = fw()->theme->get_taxonomy_options($term->taxonomy);

		if (empty($options)) {
			return;
		}

		$collected = [];

		fw_collect_options($collected, $options, [
			'limit_option_types'    => false,
			'limit_container_types' => false,
			'limit_level'           => 1,
		]);

		if (empty($collected)) {
			return;
		}

		$values = fw_get_db_term_option($term->term_id, $term->taxonomy);

		// fixes word_press style: .form-field input { width: 95% }
		echo '<style type="text/css">.fw-option-type-radio input, .fw-option-type-checkbox input { width: auto; }</style>';

		/** Fires before taxonomy term options are rendered on the term-edit screen. */
		do_action('fw_backend_options_render:taxonomy:before');
		echo $this->render_options($collected, $values, [], 'taxonomy');
		/** Fires after taxonomy term options are rendered on the term-edit screen. */
		do_action('fw_backend_options_render:taxonomy:after');
	}

	/**
	 * @param string $taxonomy
	 */
	public function _action_create_add_taxonomy_options(string $taxonomy): void
	{
		$options = fw()->theme->get_taxonomy_options($taxonomy);

		if (empty($options)) {
			return;
		}

		$collected = [];

		fw_collect_options($collected, $options, [
			'limit_option_types'    => false,
			'limit_container_types' => false,
			'limit_level'           => 1,
		]);

		if (empty($collected)) {
			return;
		}

		// fixes word_press style: .form-field input { width: 95% }
		echo '<style type="text/css">.fw-option-type-radio input, .fw-option-type-checkbox input { width: auto; }</style>';

		do_action('fw_backend_options_render:taxonomy:before');

		echo '<div class="fw-force-xs">';
		echo $this->render_options($collected, [], [], 'taxonomy');
		echo '</div>';

		do_action('fw_backend_options_render:taxonomy:after');

		echo '<script type="text/javascript">'
			. 'jQuery(function($){'
			. '    $("#submit").on("click", function(){'
			. '        $("html, body").animate({ scrollTop: $("#col-left").offset().top });'
			. '    });'
			. '});'
			. '</script>';
	}


		public function _action_init(): void
	{
		$current_edit_taxonomy = $this->get_current_edit_taxonomy();

		if ($current_edit_taxonomy['taxonomy']) {
			add_action(
				$current_edit_taxonomy['taxonomy'] . '_edit_form',
				[$this, '_action_create_taxonomy_options']
			);

			if (fw()->theme->get_config('taxonomy_create_has_unyson_options', true)) {
				add_action(
					$current_edit_taxonomy['taxonomy'] . '_add_form_fields',
					[$this, '_action_create_add_taxonomy_options']
				);
			}
		}

		if (!empty($_POST)) {
			// is form submit
			add_action('edited_term', [$this, '_action_term_edit'], 10, 3);

			if ($current_edit_taxonomy['taxonomy']) {
				add_action(
					'create_' . $current_edit_taxonomy['taxonomy'],
					[$this, '_action_save_taxonomy_fields']
				);
			}
		}
	}

	/**
	 * Save meta from $_POST to fw options (post meta)
	 * @param int $post_id
	 * @param WP_Post $post
	 * @param bool $update
	 */
	public function _action_save_post(int $post_id, WP_Post $post, bool $update): void
	{
		if (
			isset($_POST['post_ID'])
			&&
			intval($_POST['post_ID']) === $post_id
			&&
			!empty($_POST[$this->get_options_name_attr_prefix()]) // this happens on Quick Edit
		) {
			/**
			 * This happens on regular post form submit
			 * All data from $_POST belongs this $post
			 * so we save them in its post meta
			 */

			static $post_options_save_happened = false;
			if ($post_options_save_happened) {
				/**
				 * Prevent multiple options save for same post
				 * It can happen from a recursion or wp_update_post() for same post id
				 */
				return;
			}
			$post_options_save_happened = true;

			$old_values = (array) fw_get_db_post_option($post_id);

			fw_set_db_post_option(
				$post_id,
				null,
				fw_get_options_values_from_input(
					fw()->theme->get_post_options($post->post_type)
				)
			);

			/**
			 * @deprecated
			 * Use the 'fw_post_options_update' action
			 */
			do_action('fw_save_post_options', $post_id, $post, $old_values);
		} elseif ($original_post_id = wp_is_post_autosave($post_id)) {
			do {
				$parent = get_post($post->post_parent);

				if (!$parent instanceof WP_Post) {
					break;
				}

				if (isset($_POST['post_ID']) && intval($_POST['post_ID']) === $parent->ID) {
					// ok
				} else {
					break;
				}

				if (empty($_POST[$this->get_options_name_attr_prefix()])) {
					// this happens on Quick Edit
					break;
				}

				fw_set_db_post_option(
					$post->ID,
					null,
					fw_get_options_values_from_input(
						fw()->theme->get_post_options($parent->post_type)
					)
				);
			} while (false);
		} elseif ($original_post_id = wp_is_post_revision($post_id)) {
			/**
			 * Do nothing, the
			 * - '_wp_put_post_revision'
			 * - 'wp_restore_post_revision'
			 * actions will handle this
			 */
		} else {
			/**
			 * This happens on:
			 * - post add (auto-draft): do nothing
			 * - revision restore: do nothing, that is handled by the 'wp_restore_post_revision' action
			 */
		}
	}

	/**
	 * @param int $revision_id
	 */
	public function _action__wp_put_post_revision(int $revision_id): void
	{
		/**
		 * Copy options meta from post to revision
		 */
		fw_set_db_post_option(
			$revision_id,
			null,
			(array) fw_get_db_post_option(
				wp_is_post_revision($revision_id),
				null,
				[]
			)
		);
	}

	/**
	 * @param int $post_id
	 * @param int $revision_id
	 */
	public function _action_restore_post_revision(int $post_id, int $revision_id): void
	{
		/**
		 * Copy options meta from revision to post
		 */
		fw_set_db_post_option(
			$post_id,
			null,
			(array) fw_get_db_post_option($revision_id, null, [])
		);
	}

	/**
	 * Update all post meta `fw_option:<option-id>` with values from post options that has the 'save-in-separate-meta' parameter
	 *
	 * @param int $post_id
	 *
	 * @return bool
	 * @deprecated since 2.5.0
	 */
	public function _sync_post_separate_meta(int $post_id): bool
	{
		if (!($post_type = get_post_type($post_id))) {
			return false;
		}

		$meta_prefix = 'fw_option:';
		$only_options = fw_extract_only_options(fw()->theme->get_post_options($post_type));
		$separate_meta_options = [];

		// Collect all options that needs to be saved in separate meta
		{
			$options_values = fw_get_db_post_option($post_id);

			foreach ($only_options as $option_id => $option) {
				if (
					isset($option['save-in-separate-meta'])
					&& $option['save-in-separate-meta']
					&& array_key_exists($option_id, $options_values)
				) {
					if (defined('WP_DEBUG') && WP_DEBUG) {
						FW_Flash_Messages::add(
							'save-in-separate-meta:deprecated',
							'<p>The <code>save-in-separate-meta</code> option parameter is <strong>deprecated</strong>.</p>'
							. '<p>Please replace</p>'
							. '<pre>\'save-in-separate-meta\' => true</pre>'
							. '<p>with</p>'
							. '<pre>\'fw-storage\' => array('
							. "\n	'type' => 'post-meta',"
							. "\n	'post-meta' => 'fw_option:{your-option-id}',"
							. "\n)</pre>"
							. '<p>in <code>{theme}' . fw_get_framework_customizations_dir_rel_path('/theme/options/posts/' . $post_type . '.php') . '</code></p>'
							. '<p><a href="' . esc_attr('http://manual.unyson.io/en/latest/options/storage.html#content') . '" target="_blank">' . esc_html__('Info about fw-storage', 'fw') . '</a></p>',
							'warning'
						);
					}

					$separate_meta_options[$meta_prefix . $option_id] = $options_values[$option_id];
				}
			}

			unset($options_values);
		}

		// Delete meta that starts with $meta_prefix
		{
			/** @var wpdb $wpdb */
			global $wpdb;

			foreach (
				$wpdb->get_results(
					$wpdb->prepare(
						"SELECT meta_key " .
						"FROM {$wpdb->postmeta} " .
						"WHERE meta_key LIKE %s AND post_id = %d",
						$wpdb->esc_like($meta_prefix) . '%',
						$post_id
					)
				) as $row
			) {
				if (
					array_key_exists($row->meta_key, $separate_meta_options)
					|| (
						($option_id = substr($row->meta_key, 10))
						&& isset($only_options[$option_id]['fw-storage'])
					)
				) {
					/**
					 * This meta exists and will be updated below.
					 * Do not delete for performance reasons, instead of delete->insert will be performed only update
					 */
					continue;
				} else {
					// this option does not exist anymore
					delete_post_meta($post_id, $row->meta_key);
				}
			}
		}

		foreach ($separate_meta_options as $meta_key => $option_value) {
			fw_update_post_meta($post_id, $meta_key, $option_value);
		}

		return true;
	}

	/**
	 * @param int $term_id
	 */
	public function _action_save_taxonomy_fields(int $term_id): void
	{
		if (
			isset($_POST['action'])
			&& 'add-tag' === $_POST['action']
			&& isset($_POST['taxonomy'])
			&& ($taxonomy = get_taxonomy($_POST['taxonomy']))
			&& current_user_can($taxonomy->cap->edit_terms)
		) { /* ok */ } else {
			return;
		}

		$options = fw()->theme->get_taxonomy_options($taxonomy->name);
		if (empty($options)) {
			return;
		}

		fw_set_db_term_option(
			$term_id,
			$taxonomy->name,
			null,
			fw_get_options_values_from_input($options)
		);

		/** Fires after a taxonomy term's options are saved, passing the term id and taxonomy name. */
		do_action('fw_save_term_options', $term_id, $taxonomy->name, []);
	}

	public function _action_term_edit(int $term_id, int $tt_id, string $taxonomy): void
	{
		if (
			isset($_POST['action'])
			&& 'editedtag' === $_POST['action']
			&& isset($_POST['taxonomy'])
			&& ($taxonomy = get_taxonomy($_POST['taxonomy']))
			&& current_user_can($taxonomy->cap->edit_terms)
		) { /* ok */ } else {
			return;
		}

		if (intval(FW_Request::POST('tag_ID')) != $term_id) {
			// the $_POST values belongs to another term, do not save them into this one
			return;
		}

		$options = fw()->theme->get_taxonomy_options($taxonomy->name);
		if (empty($options)) {
			return;
		}

		$old_values = (array) fw_get_db_term_option($term_id, $taxonomy->name);

		fw_set_db_term_option(
			$term_id,
			$taxonomy->name,
			null,
			fw_get_options_values_from_input($options)
		);

		do_action('fw_save_term_options', $term_id, $taxonomy->name, $old_values);
	}

	public function _action_admin_register_scripts(): void
	{
		$this->register_static();
	}

	public function _action_admin_enqueue_scripts(): void
	{
		/**
		 * Consistent control heights across the Unyson+ backend.
		 *
		 * WordPress 7.0 raised select and .button to a 40px minimum height while
		 * text inputs stayed at 30px, so any row mixing them renders ragged. The
		 * stylesheet corrects that, scoped to our own admin surfaces — see the
		 * file header. Enqueued on every admin page because option-framework
		 * controls appear on post, term and theme screens too, not only on the
		 * Unyson+ pages.
		 */
		wp_enqueue_style(
			'fw-admin-controls',
			fw_get_framework_asset_uri('/static/css/admin-controls.css'),
			[],
			fw()->manifest->get_version()
		);

		/**
		 * Enqueue settings options static in <head>
		 * @see FW_Settings_Form_Theme::_action_admin_enqueue_scripts()
		 */

		/**
		 * Enqueue post options static in <head>
		 */
		{
			if ('post' === get_current_screen()->base && get_the_ID()) {
				fw()->backend->enqueue_options_static(
					fw()->theme->get_post_options(get_post_type())
				);

				/** Fires after a post-edit screen's option static assets are enqueued, passing the current post. */
				do_action('fw_admin_enqueue_scripts:post', get_post());
			}
		}

		/**
		 * Enqueue term options static in <head>
		 */
		{
			if (
				in_array(get_current_screen()->base, ['edit-tags', 'term'], true)
				&& get_current_screen()->taxonomy
			) {
				fw()->backend->enqueue_options_static(
					fw()->theme->get_taxonomy_options(get_current_screen()->taxonomy)
				);

				/** Fires after a term/taxonomy screen's option static assets are enqueued, passing the taxonomy. */
				do_action('fw_admin_enqueue_scripts:term', get_current_screen()->taxonomy);
			}
		}
	}


	/**
	 * Render options html from input json
	 *
	 * POST vars:
	 * - options: '[{option_id: {...}}, {option_id: {...}}, ...]'                  // Required // String JSON
	 * - values:  {option_id: value, option_id: {...}, ...}                        // Optional // Object
	 * - data:    {id_prefix: 'fw_options-a-b-', name_prefix: 'fw_options[a][b]'}  // Optional // Object
	 */
	public function _action_ajax_options_render(): void
	{
		check_ajax_referer( 'fw_backend_options', '_nonce' );

		/**
		 * Filters the capability required to use the backend option-render/value-processing AJAX endpoints (default edit_posts).
		 *
		 * Defense-in-depth: the nonce alone gates these endpoints, so any
		 * logged-in user able to obtain it could drive option rendering /
		 * value processing. Require an editing capability as well. Filterable
		 * so contexts that need a different capability can adjust it.
		 */
		if ( ! current_user_can( apply_filters( 'fw_backend_options_ajax_capability', 'edit_posts' ) ) ) {
			wp_send_json_error( array( 'message' => __( 'You are not allowed to do this.', 'fw' ) ), 403 );
		}

		// options
		{
			if (!isset($_POST['options'])) {
				wp_send_json_error([
					'message' => 'No options'
				]);
			}

			$options = json_decode(FW_Request::POST('options'), true);

			if (!$options) {
				wp_send_json_error([
					'message' => 'Wrong options'
				]);
			}
		}

		// values
		{
			if (isset($_POST['values'])) {
				$values = FW_Request::POST('values');

				if (is_string($values)) {
					$values = json_decode($values, true);
				}

				if (!is_array($values)) {
					$values = [];
				}
			} else {
				$values = [];
			}

			/** Filters the option values used when rendering options over AJAX; returning non-null overrides the default extracted values. */
			$filtered_values = apply_filters(
				'fw:ajax_options_render:values',
				null,
				$options,
				$values
			);

			$values = $filtered_values ?? array_intersect_key(
				$values,
				fw_extract_only_options($options)
			);
		}

		// data
		{
			$data = $_POST['data'] ?? [];
		}

		// Remote tabs: an options modal asks for only the first tab of each tab
		// set; the other tabs come back empty and are fetched when opened
		// (backend-options.js). Builds a fraction of the panel, so it opens faster.
		$GLOBALS['fw_backend_options_remote_tabs'] = !empty($_POST['remote_tabs']);

		$html = fw()->backend->render_options($options, $values, $data);

		$GLOBALS['fw_backend_options_remote_tabs'] = false;

		wp_send_json_success([
			'html' => $html,
			/** @since 2.6.1 */
			'default_values' => fw_get_options_values_from_input($options, []),
		]);
	}

	/**
	 * Get options values from html generated with 'fw_backend_options_render' ajax action
	 *
	 * POST vars:
	 * - options: '[{option_id: {...}}, {option_id: {...}}, ...]' // Required // String JSON
	 * - fw_options... // Use a jQuery "ajax form submit" to emulate real form submit
	 *
	 * Tip: Inside form html, add: <input type="hidden" name="options" value="[...json...]">
	 */
	public function _action_ajax_options_get_values(): void
	{
		check_ajax_referer( 'fw_backend_options', '_nonce' );

		/**
		 * Defense-in-depth: the nonce alone gates these endpoints, so any
		 * logged-in user able to obtain it could drive option rendering /
		 * value processing. Require an editing capability as well. Filterable
		 * so contexts that need a different capability can adjust it.
		 */
		if ( ! current_user_can( apply_filters( 'fw_backend_options_ajax_capability', 'edit_posts' ) ) ) {
			wp_send_json_error( array( 'message' => __( 'You are not allowed to do this.', 'fw' ) ), 403 );
		}

		// options
		{
			if (!isset($_POST['options'])) {
				wp_send_json_error([
					'message' => 'No options'
				]);
			}

			$options = FW_Request::POST('options');

			if (is_string($options)) {
				$options = json_decode($options, true);
			}

			if (!$options) {
				wp_send_json_error([
					'message' => 'Wrong options'
				]);
			}
		}

		// name_prefix
		{
			$name_prefix = $_POST['name_prefix'] ?? $this->get_options_name_attr_prefix();
		}

		$input = FW_Request::POST(fw_html_attr_name_to_array_multi_key($name_prefix), []);

		/**
		 * Phase 3b: server-side validation gate.
		 *
		 * Only runs when the caller opts in with `_fw_validate` (the options-modal
		 * save path sets it). Reset and other getValuesFromServer callers omit it,
		 * so their behaviour is unchanged. Backward compatible: when no option
		 * declares validation and nothing hooks `fw_option_value_error`, the error
		 * map is empty and the normal save proceeds.
		 */
		if ( ! empty( $_POST['_fw_validate'] ) ) {
			$errors = fw_get_options_errors_from_input( $options, $input );

			if ( ! empty( $errors ) ) {
				wp_send_json_error([
					'errors'  => $errors,
					'message' => __( 'Please fix the highlighted fields.', 'fw' ),
				]);
			}
		}

		wp_send_json_success([
			'values' => fw_get_options_values_from_input( $options, $input )
		]);
	}

	/**
	 * Get options values from html generated with 'fw_backend_options_render' ajax action
	 *
	 * POST vars:
	 * - options: '[{option_id: {...}}, {option_id: {...}}, ...]' // Required // String JSON
	 * - values: {option_id: {...}}
	 *
	 * Tip: Inside form html, add: <input type="hidden" name="options" value="[...json...]">
	 */
	public function _action_ajax_options_get_values_json(): void
	{
		check_ajax_referer( 'fw_backend_options', '_nonce' );

		/**
		 * Defense-in-depth: the nonce alone gates these endpoints, so any
		 * logged-in user able to obtain it could drive option rendering /
		 * value processing. Require an editing capability as well. Filterable
		 * so contexts that need a different capability can adjust it.
		 */
		if ( ! current_user_can( apply_filters( 'fw_backend_options_ajax_capability', 'edit_posts' ) ) ) {
			wp_send_json_error( array( 'message' => __( 'You are not allowed to do this.', 'fw' ) ), 403 );
		}

		// options
		{
			if (!isset($_POST['options'])) {
				wp_send_json_error([
					'message' => 'No options'
				]);
			}

			$options = FW_Request::POST('options');

			if (is_string($options)) {
				$options = json_decode($options, true);
			}

			if (!$options) {
				wp_send_json_error([
					'message' => 'Wrong options'
				]);
			}
		}

		// values
		{
			if (!isset($_POST['values'])) {
				wp_send_json_error([
					'message' => 'No values'
				]);
			}

			$values = FW_Request::POST('values');

			if (is_string($values)) {
				$values = json_decode($values, true);
			}

			if (!is_array($values)) {
				wp_send_json_error([
					'message' => 'Wrong values'
				]);
			}
		}

		wp_send_json_success([
			'values' => fw_get_options_values_from_input(
				$options,
				$values
			)
		]);
	}


	/**
	 * Render options array and return the generated HTML
	 *
	 * @param array $options
	 * @param array $values Correct values returned by fw_get_options_values_from_input()
	 * @param array $options_data {id_prefix => ..., name_prefix => ...}
	 * @param string|null $design
	 *
	 * @return string|false HTML
	 */
	public function render_options(array $options, array $values = [], array $options_data = [], ?string $design = null): string|false
	{
		if (empty($design)) {
			$design = $this->default_render_design;
		}

		if (!doing_action('admin_enqueue_scripts') && !did_action('admin_enqueue_scripts') && !$this->allow_frontend_options_runtime()) {
			/**
			 * Do not wp_enqueue/register_...() because at this point not all handles has been registered
			 * and maybe they are used in dependencies in handles that are going to be enqueued.
			 * So as a result some handles will not be equeued because of not registered dependecies.
			 */
		} else {
			/**
			 * register scripts and styles
			 * in case if this method is called before enqueue_scripts action
			 * and option types has some of these in their dependencies
			 */
			$this->register_static();
			wp_enqueue_media();
			wp_enqueue_style('fw-backend-options');
			wp_enqueue_style('fw-backend-options-skin');
			wp_enqueue_script('fw-backend-options');
		}

		$collected = [];
		fw_collect_options($collected, $options, [
			'limit_option_types' => false,
			'limit_container_types' => false,
			'limit_level' => 1,
			'info_wrapper' => true,
		]);

		if (empty($collected)) {
			return false;
		}

		$html = '';
		$option = reset($collected);

		$collected_type = [
			'group' => $option['group'] ?? null,
			'type'  => $option['option']['type'] ?? null,
		];
		$collected_type_options = [
			$option['id'] ?? '' => &$option['option']
		];

		while ($collected_type_options) {
			$option = next($collected);

			if ($option) {
				if (
					($option['group'] ?? null) === $collected_type['group']
					&& ($option['option']['type'] ?? null) === $collected_type['type']
				) {
					$collected_type_options[$option['id'] ?? ''] = &$option['option'];
					continue;
				}
			}

			switch ($collected_type['group']) {
				case 'container':
					if ($design === 'taxonomy') {
						$html .= fw_render_view(
							fw_get_framework_directory('/views/backend-container-design-' . $design . '.php'),
							[
								'type' => $collected_type['type'],
								'html' => $this->container_type($collected_type['type'])->render(
									$collected_type_options,
									$values,
									$options_data
								),
							]
						);
					} else {
						$html .= $this->container_type($collected_type['type'])->render(
							$collected_type_options,
							$values,
							$options_data
						);
					}
					break;

				case 'option':
					foreach ($collected_type_options as $id => &$_option) {
						$data = $options_data; // do not change directly to not affect next loops

						/** Filters an early override for an option's value during backend rendering; a non-null return replaces the computed value. */
						$maybe_future_value = apply_filters(
							'fw:render_options:option_value',
							null,
							$values,
							$_option,
							$id
						);

						if (!$maybe_future_value) {
							$maybe_future_value = $values[$id] ?? null;
						}

						$data['value'] = $maybe_future_value;

						$html .= $this->render_option($id, $_option, $data, $design);
					}
					unset($_option);
					break;

				default:
					$html .= '<p><em>' . __('Unknown collected group', 'fw') . ': ' . $collected_type['group'] . '</em></p>';
			}

			unset($collected_type, $collected_type_options);

			if ($option) {
				$collected_type = [
					'group' => $option['group'] ?? null,
					'type'  => $option['option']['type'] ?? null,
				];
				$collected_type_options = [
					$option['id'] ?? '' => &$option['option']
				];
			} else {
				$collected_type_options = [];
			}
		}

		return $html;
	}

	/**
	 * Enqueue options static
	 *
	 * Useful when you have dynamic options html on the page (for e.g. options modal)
	 * and in order to initialize that html properly, the option types scripts styles must be enqueued on the page
	 *
	 * @param array|null $options
	 */
	public function enqueue_options_static(?array $options = null): void
	{
		$options ??= []; // treat null as empty array

		static $static_enqueue = true;

		if (!doing_action('admin_enqueue_scripts') && !did_action('admin_enqueue_scripts') && !$this->allow_frontend_options_runtime()) {
			/**
			 * Do not wp_enqueue/register_...() because at this point not all handles has been registered
			 * and maybe they are used in dependencies in handles that are going to be enqueued.
			 * So as a result some handles will not be equeued because of not registered dependecies.
			 */
			return;
		} else {
			/**
			 * register scripts and styles
			 * in case if this method is called before enqueue_scripts action
			 * and option types has some of these in their dependencies
			 */
			if ($static_enqueue) {
				$this->register_static();
				wp_enqueue_media();
				wp_enqueue_style('fw-backend-options');
			wp_enqueue_style('fw-backend-options-skin');
				wp_enqueue_script('fw-backend-options');
				$static_enqueue = false;
			}
		}

		$collected = [];
		fw_collect_options($collected, $options, [
			'limit_option_types' => false,
			'limit_container_types' => false,
			'limit_level' => 0,
			'callback' => [__CLASS__, '_callback_fw_collect_options_enqueue_static'],
		]);

		unset($collected);
	}

	/**
	 * @internal
	 * @param array $data
	 */
	public static function _callback_fw_collect_options_enqueue_static(array $data): void
	{
		if (($data['group'] ?? null) === 'option') {
			fw()->backend->option_type($data['option']['type'] ?? '')->enqueue_static($data['id'] ?? '', $data['option'] ?? []);
		} elseif (($data['group'] ?? null) === 'container') {
			fw()->backend->container_type($data['option']['type'] ?? '')->enqueue_static($data['id'] ?? '', $data['option'] ?? []);
		}
	}

	/**
	 * Render option enclosed in backend design
	 *
	 * @param string $id
	 * @param array $option
	 * @param array $data
	 * @param string|null $design default or taxonomy
	 *
	 * @return string
	 */
	public function render_option(string $id, array $option, array $data = [], ?string $design = null): string
	{
		$maybe_forced_design = fw()->backend->option_type($option['type'] ?? '')->get_forced_render_design();

		if (empty($design)) {
			$design = $this->default_render_design;
		}

		if ($maybe_forced_design) {
			$design = $maybe_forced_design;
		}

		if (!doing_action('admin_enqueue_scripts') && !did_action('admin_enqueue_scripts') && !$this->allow_frontend_options_runtime()) {
			/**
			 * Do not wp_enqueue/register_...() because at this point not all handles has been registered
			 * and maybe they are used in dependencies in handles that are going to be enqueued.
			 * So as a result some handles will not be equeued because of not registered dependecies.
			 */
		} else {
			$this->register_static();
		}

		if (!in_array($design, $this->available_render_designs, true)) {
			trigger_error('Invalid render design specified: ' . $design, E_USER_WARNING);
			$design = $this->default_render_design;
		}

		$data['id_prefix'] = $data['id_prefix'] ?? $this->get_options_id_attr_prefix();

		/** Filters the data array passed to an option's render view just before the option markup is generated. */
		$data = apply_filters('fw:backend:option-render:data', $data);

		return fw_render_view(fw_get_framework_directory('/views/backend-option-design-' . $design . '.php'), [
			'id' => $id,
			'option' => $option,
			'data' => $data,
		]);
	}


	/**
	 * Render a meta box
	 *
	 * @param string $id
	 * @param string $title
	 * @param string $content HTML
	 * @param array|null $other Optional elements
	 *
	 * @return string Generated meta box html
	 */
	public function render_box(string $id, string $title, string $content, ?array $other = null): string
	{
		if (!function_exists('add_meta_box')) {
			trigger_error(
				'Try call this method later (\'admin_init\' action), add_meta_box() function does not exists yet.',
				E_USER_WARNING
			);
			return '';
		}

		$other = array_merge([
			'html_before_title' => false,
			'html_after_title'  => false,
			'attr'              => [],
		], $other ?? []);

		$placeholders = [
			'id'                 => '{{meta_box_id}}',
			'title'              => '{{meta_box_title}}',
			'content'            => '{{meta_box_content}}',
			'html_before_title'  => '{{meta_box_html_before_title}}',
			'html_after_title'   => '{{meta_box_html_after_title}}',
			'attr'               => '{{meta_box_attr}}',
			'attr_class'         => '{{meta_box_attr_class}}',
		];

		$cache_key = 'fw_meta_box_template';

		try {
			$meta_box_template = FW_Cache::get($cache_key);
		} catch (FW_Cache_Not_Found_Exception $e) {
			$temp_screen_id = 'fw-temp-meta-box-screen-id-' . fw_unique_increment();
			$context        = 'normal';

			add_meta_box(
				$placeholders['id'],
				$placeholders['title'],
				[$this, 'render_meta_box'],
				$temp_screen_id,
				$context,
				'default',
				$placeholders['content']
			);

			ob_start();
			do_meta_boxes($temp_screen_id, $context, null);
			$meta_box_template = ob_get_clean();

			remove_meta_box($id, $temp_screen_id, $context);

			// remove wrapper div, leave only meta box div
			$meta_box_template = str_replace(
				'<div id="' . $context . '-sortables" class="meta-box-sortables">',
				'',
				$meta_box_template
			);

			$meta_box_template = explode('</div>', $meta_box_template);
			array_pop($meta_box_template);
			$meta_box_template = implode('</div>', $meta_box_template);

			// add 'fw-postbox' class and some attr related placeholders
			$meta_box_template = str_replace(
				'class="postbox ',
				$placeholders['attr'] . ' class="postbox fw-postbox' . $placeholders['attr_class'],
				$meta_box_template
			);

			// add html_before|after_title placeholders.
			// The before/after-title <small> wrappers are where box options inject their header
			// controls — for the addable-box that's the Duplicate + Delete (×) buttons — and the
			// class-less <span> in between is what the addable-box title-preview JS writes into.
			// WordPress has changed the postbox title markup over versions: classic WP emitted
			// `<h2 class="hndle">{title}</h2>`, while WP 5.5+ wraps it in a `.postbox-header` and
			// adds attributes/an id to the <h2 class="hndle …"> (and sometimes a native <span>).
			// The original EXACT string match only matched classic markup, so on modern WP it
			// silently failed and the controls were dropped EVERYWHERE box options render (Theme
			// Settings preset grids AND the page-builder Advanced tab's Custom HTML Attributes) —
			// leaving no way to remove a row.
			//
			// The injection MUST be scoped to the <h2 class="hndle"> content: the title placeholder
			// ALSO appears inside the postbox toggle button's aria-label / screen-reader text
			// ("Toggle panel: {title}"). A blanket str_replace there dumps <small>/<span> markup
			// into an attribute — which breaks the tag and leaks a stray `">` into the row — and
			// duplicates the controls into the screen-reader text. So match only the h2's own
			// content, via a regex that tolerates the extra <h2> attributes and an optional native
			// <span>, and replace just that one occurrence.
			$before_after =
				'<small class="fw-html-before-title">' . $placeholders['html_before_title'] . '</small>'
				. '<span>' . $placeholders['title'] . '</span>'
				. '<small class="fw-html-after-title">' . $placeholders['html_after_title'] . '</small>';

			$count   = 0;
			$patched = preg_replace(
				'~(<h2\b[^>]*\bhndle\b[^>]*>)\s*(?:<span>\s*)?'
					. preg_quote($placeholders['title'], '~')
					. '(?:\s*</span>)?\s*(</h2>)~',
				'${1}' . $before_after . '${2}',
				$meta_box_template,
				1,
				$count
			);

			if ($patched !== null && $count > 0) {
				$meta_box_template = $patched;
			} else {
				// Fallback: classic WP exact markup (no <h2> attributes, no <span>).
				$meta_box_template = str_replace(
					'<h2 class="hndle">' . $placeholders['title'] . '</h2>',
					'<h2 class="hndle">' . $before_after . '</h2>',
					$meta_box_template
				);
			}

			FW_Cache::set($cache_key, $meta_box_template);
		}

		// prepare attributes
		$attr_class = '';
		if (isset($other['attr']['class'])) {
			$attr_class = ' ' . $other['attr']['class'];
			unset($other['attr']['class']);
		}
		unset($other['attr']['id']);

		// replace placeholders with data/content
		return str_replace(
			[
				$placeholders['id'],
				$placeholders['title'],
				$placeholders['content'],
				$placeholders['html_before_title'],
				$placeholders['html_after_title'],
				$placeholders['attr'],
				$placeholders['attr_class'],
			],
			[
				esc_attr($id),
				$title,
				$content,
				$other['html_before_title'],
				$other['html_after_title'],
				fw_attr_to_html($other['attr'] ?? []),
				esc_attr($attr_class)
			],
			$meta_box_template
		);
	}

	/**
	 * @param FW_Access_Key $access_key
	 * @param string|FW_Option_Type $option_type_class
	 * @param string|null $type
	 *
	 * @internal
	 */
	public function _register_option_type(FW_Access_Key $access_key, $option_type_class, ?string $type = null): void
	{
		if ($access_key->get_key() !== 'fw_option_type') {
			trigger_error('Call denied', E_USER_ERROR);
		}

		$this->register_option_type($option_type_class, $type);
	}

	/**
	 * @param FW_Access_Key $access_key
	 * @param string|FW_Container_Type $container_type_class
	 *
	 * @internal
	 */
	public function _register_container_type(FW_Access_Key $access_key, $container_type_class): void
	{
		if ($access_key->get_key() !== 'fw_container_type') {
			trigger_error('Call denied', E_USER_ERROR);
		}

		$this->register_container_type($container_type_class);
	}

	/**
	 * @param string $type
	 * @return FW_Option_Type
	 */
	public function option_type(string $type): FW_Option_Type
	{
		static $did_options_init = false;
		if (!$did_options_init) {
			$did_options_init = true;
			/** Fires once, the first time an option type is requested, so extensions can register their option types. */
			do_action('fw_option_types_init');
		}

		if (isset($this->option_types[$type])) {
			if (is_string($this->option_types[$type])) {
				$this->option_types[$type] = $this->get_instance($this->option_types[$type]);
				$this->option_types[$type]->_call_init($this->get_access_key());
			}
			return $this->option_types[$type];
		}

		/** Filters whether an admin flash warning is shown for an undefined option type; passes the type. */
		if (is_admin() && apply_filters('fw_backend_undefined_option_type_warn_user', true, $type)) {
			FW_Flash_Messages::add(
				'fw-get-option-type-undefined-' . $type,
				sprintf(__('Undefined option type: %s', 'fw'), $type),
				'warning'
			);
		}

		return $this->undefined_option_type ??= new FW_Option_Type_Undefined();
	}

	/**
	 * Return an array with all option types names
	 *
	 * @return array
	 *
	 * @since 2.6.11
	 */
	public function get_option_types(): array
	{
		$this->option_type('text'); // trigger init
		return array_keys($this->option_types);
	}

	/**
	 * Return an array with all container types names
	 *
	 * @return array
	 *
	 * @since 2.6.11
	 */
	public function get_container_types(): array
	{
		$this->container_type('box'); // trigger init
		return array_keys($this->container_types);
	}

	/**
	 * @param string $type
	 * @return FW_Container_Type
	 */
	public function container_type(string $type): FW_Container_Type
	{
		static $did_containers_init = false;
		if (!$did_containers_init) {
			$did_containers_init = true;
			/** Fires once on first container-type access to let code register custom container types. */
			do_action('fw_container_types_init');
		}

		if (isset($this->container_types[$type])) {
			if (is_string($this->container_types[$type])) {
				$this->container_types[$type] = $this->get_instance($this->container_types[$type]);
				$this->container_types[$type]->_call_init($this->get_access_key());
			}
			return $this->container_types[$type];
		}

		if (is_admin()) {
			FW_Flash_Messages::add(
				'fw-get-container-type-undefined-' . $type,
				sprintf(__('Undefined container type: %s', 'fw'), $type),
				'warning'
			);
		}

		return $this->undefined_container_type ??= new FW_Container_Type_Undefined();
	}

	/**
	 * @param WP_Customize_Manager $wp_customize
	 * @internal
	 */
	public function _action_customize_register($wp_customize): void
	{
		if (is_admin()) {
			add_action('admin_enqueue_scripts', [$this, '_action_enqueue_customizer_static']);
		}

		$this->customizer_register_options(
			$wp_customize,
			fw()->theme->get_customizer_options()
		);
	}

	/**
	 * @internal
	 */
	public function _action_enqueue_customizer_static(): void
	{
		$options_for_enqueue = [];
		$customizer_options = fw()->theme->get_customizer_options();

		/**
		 * In customizer options is allowed to have container with unspecified (or not existing) 'type'
		 * fw()->backend->enqueue_options_static() tries to enqueue both options and container static
		 * not existing container types will throw notices.
		 * To prevent that, extract and send it only options (without containers)
		 */
		fw_collect_options($options_for_enqueue, $customizer_options, [
			'callback' => [__CLASS__, '_callback_fw_collect_options_enqueue_static'],
		]);

		unset($options_for_enqueue, $customizer_options);

		wp_enqueue_script(
			'fw-backend-customizer',
			fw_get_framework_asset_uri('/static/js/backend-customizer.js'),
			/**
			 * 'backbone' was declared here but backend-customizer.js never used
			 * it — no Backbone call, no Underscore call, no wp.customize usage.
			 * It only forced Backbone onto the customizer screen. Removed in
			 * 2.16.16; nothing depends on this handle, so nothing inherited it.
			 * (The inverse of the 2.16.13 lesson: declare what you use, and
			 * only what you use.)
			 */
			['jquery', 'fw-events', 'fw-backend-options'],
			fw()->manifest->get_version(),
			true
		);

		wp_localize_script(
			'fw-backend-customizer',
			'_fw_backend_customizer_localized',
			[
				/** Filters the debounce timeout (ms) before a customizer option change is applied (default 333). */
				'change_timeout' => apply_filters('fw_customizer_option_change_timeout', 333),
			]
		);

		/** Fires after customizer backend option scripts are enqueued. */
		do_action('fw_admin_enqueue_scripts:customizer');
	}


	/**
	 * @param WP_Customize_Manager $wp_customize
	 * @param array|null $options
	 * @param array|null $parent_data {'type':'...','id':'...'}
	 */
	private function customizer_register_options(WP_Customize_Manager $wp_customize, ?array $options, ?array $parent_data = null): void
	{
		$options = $options ?? [];

		$collected = [];

		fw_collect_options($collected, $options, [
			'limit_option_types' => false,
			'limit_container_types' => false,
			'limit_level' => 1,
			'info_wrapper' => true,
		]);

		if (empty($collected)) {
			return;
		}

		foreach ($collected as &$opt) {
			switch ($opt['group'] ?? '') {
				case 'container':
					// Check if has container options
					$_collected = [];
					fw_collect_options($_collected, $opt['option']['options'] ?? [], [
						'limit_option_types' => [],
						'limit_container_types' => false,
						'limit_level' => 1,
						'limit' => 1,
						'info_wrapper' => false,
					]);

					$has_containers = !empty($_collected);
					unset($_collected);

					$children_data = [
						'group' => 'container',
						'id' => $opt['id'] ?? '',
					];

					$args = [
						'title' => empty($opt['option']['title'] ?? null)
							? fw_id_to_title($opt['id'] ?? '')
							: $opt['option']['title'],
						'description' => empty($opt['option']['desc'] ?? null)
							? ''
							: $opt['option']['desc'],
					];

					if (isset($opt['option']['wp-customizer-args']) && is_array($opt['option']['wp-customizer-args'])) {
						$args = array_merge($opt['option']['wp-customizer-args'], $args);
					}

					if ($has_containers) {
						if ($parent_data) {
							trigger_error(($opt['id'] ?? '') .' panel can\'t have a parent ('. ($parent_data['id'] ?? '') .')', E_USER_WARNING);
							break;
						}

						$wp_customize->add_panel($opt['id'] ?? '', $args);
						$children_data['customizer_type'] = 'panel';
					} else {
						if ($parent_data) {
							if (($parent_data['customizer_type'] ?? '') === 'panel') {
								$args['panel'] = $parent_data['id'] ?? '';
							} else {
								trigger_error(($opt['id'] ?? '') .' section can have only panel parent ('. ($parent_data['id'] ?? '') .')', E_USER_WARNING);
								break;
							}
						}

						$wp_customize->add_section($opt['id'] ?? '', $args);
						$children_data['customizer_type'] = 'section';
					}

					$this->customizer_register_options(
						$wp_customize,
						$opt['option']['options'] ?? [],
						$children_data
					);

					unset($children_data);
					break;

				case 'option':
					$setting_id = ($this->get_options_name_attr_prefix() ?? '') .'['. ($opt['id'] ?? '') .']';

					$args_control = [
						'label' => empty($opt['option']['label'] ?? null)
							? fw_id_to_title($opt['id'] ?? '')
							: $opt['option']['label'],
						'description' => empty($opt['option']['desc'] ?? null)
							? ''
							: $opt['option']['desc'],
						'settings' => $setting_id,
					];

					if (isset($opt['option']['wp-customizer-args']) && is_array($opt['option']['wp-customizer-args'])) {
						$args_control = array_merge($opt['option']['wp-customizer-args'], $args_control);
					}

					if ($parent_data) {
						if (($parent_data['customizer_type'] ?? '') === 'section') {
							$args_control['section'] = $parent_data['id'] ?? '';
						} else {
							trigger_error('Invalid control parent: '. ($parent_data['customizer_type'] ?? ''), E_USER_WARNING);
							break;
						}
					} else { // the option is not placed in a section, create a section automatically
						$args_control['section'] = 'fw_option_auto_section_'. ($opt['id'] ?? '');

						$wp_customize->add_section($args_control['section'], [
							'title' => empty($opt['option']['label'] ?? null)
								? fw_id_to_title($opt['id'] ?? '')
								: $opt['option']['label'],
						]);
					}

					$args_setting = [
						'default' => fw()->backend->option_type($opt['option']['type'] ?? '')->get_value_from_input($opt['option'] ?? [], null),
						'fw_option' => $opt['option'] ?? [],
						'fw_option_id' => $opt['id'] ?? '',
					];

					if (isset($opt['option']['wp-customizer-setting-args']) && is_array($opt['option']['wp-customizer-setting-args'])) {
						$args_setting = array_merge($opt['option']['wp-customizer-setting-args'], $args_setting);
					}

					$wp_customize->add_setting(
						new _FW_Customizer_Setting_Option(
							$wp_customize,
							$setting_id,
							$args_setting
						)
					);

					unset($args_setting);

					// control must be registered after setting
					$wp_customize->add_control(
						new _FW_Customizer_Control_Option_Wrapper(
							$wp_customize,
							$opt['id'] ?? '',
							$args_control
						)
					);
					break;

				default:
					trigger_error('Unknown group: '. ($opt['group'] ?? ''), E_USER_WARNING);
			}
		}
	}

	/**
	 * For e.g. an option-type was rendered using 'customizer' design,
	 * but inside it uses render_options() but it doesn't know the current render design
	 * and the options will be rendered with 'default' design.
	 * This method allows to specify the default design that will be used if not specified on render_options()
	 * @param null|string $design
	 * @internal
	 */
	public function _set_default_render_design(?string $design = null): void
	{
		if (empty($design) || !in_array($design, $this->available_render_designs, true)) {
			$this->default_render_design = 'default';
		} else {
			$this->default_render_design = $design;
		}
	}

	/**
	 * Get markdown parser with autoloading and caching
	 *
	 * Usage:
	 *   fw()->backend->get_markdown_parser()
	 *
	 * @param bool $fresh_instance Whether to force return a fresh instance of the class
	 *
	 * @return Parsedown
	 *
	 * @since 2.6.9
	 */
	public function get_markdown_parser(bool $fresh_instance = false): Parsedown
	{
		if ($fresh_instance || $this->markdown_parser === null) {
			$this->markdown_parser = new Parsedown();

			/**
			 * Harden the shared Markdown parser against stored XSS.
			 * Extension README/docs may come from third parties (installable
			 * from an arbitrary GitHub URL / uploaded zip), so raw HTML in the
			 * Markdown must not be trusted. Safe mode escapes inline HTML; the
			 * render site additionally runs the output through wp_kses_post().
			 * NOTE: safe mode alone has documented bypasses — keep both layers.
			 */
			if (method_exists($this->markdown_parser, 'setSafeMode')) {
				$this->markdown_parser->setSafeMode(true);
			}
			if (method_exists($this->markdown_parser, 'setMarkupEscaped')) {
				$this->markdown_parser->setMarkupEscaped(true);
			}
		}

		return $this->markdown_parser;
	}
	
}
