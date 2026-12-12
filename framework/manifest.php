<?php if (!defined('FW')) die('Forbidden');

$manifest = array();
$manifest['name'] = __('Unyson+', 'fw');
$manifest['version']    = '3.0.88';

/**
 * Changelog
 * 3.0.74 - More screen sizes, colour modes, reusable classes and languages. Core adds an
 *          optional seven-tier breakpoint map (phone landscape, large and full-HD screens on top
 *          of the usual three), with device tabs in the responsive and spacing options and in the
 *          Live Editor; Colour Modes (named palettes switched per section, page or site); Style
 *          Classes (named, stackable style sets in Theme Settings, with a Classes panel in the
 *          Live Editor). Also ships the new Languages extension (a language per page, linked
 *          translations, /fr/-style addresses, hreflang, translated menus, a Language Switcher),
 *          whole-page A/B tests with Keep A / Keep B in Visitor Insights, a Get started checklist
 *          in the Live Editor, and phone layout fixes for the Motion Gallery and its options.
 *
 * 3.0.73 - Design tools on the canvas, working together, and motion that converts. Ships
 *          Shortcodes 1.16.27, Live Editor 0.3.35, AI Assistant 1.0.64, Snippets 1.0.28,
 *          Site Converter 1.12.13 and Animation Engine 1.5.41. Core adds the vector-svg option
 *          type: a drawing editor (pen with curve handles, rectangle, ellipse, polygon, star,
 *          union / subtract / intersect / exclude, undo) whose value is clean, sanitised inline
 *          SVG, used by the new Vector Shape element. Also in this release: components with
 *          properties and variants, Save as image, AI layout proposals (make responsive,
 *          design variations) previewed on the canvas, Freeform sections (place elements by
 *          dragging, stacked in reading order on small screens), presence, pinned comments and
 *          staging copies in the Live Editor, and recorded entrance motion in conversions
 *          (native Interactions with the source's timing).
 *
 * 3.0.72 - The Animation Engine replaces its third-party scroll library with its own
 *          scroll core and moves every module onto one motion core, and Theme Settings
 *          gains new design controls. Ships Animation Engine 1.5.37, Shortcodes 1.16.25 and Live Editor
 *          0.3.30. Scroll Motion, Motion Sequence and gallery chaining run on the
 *          engine's own scroll core (upwScroll / upwSplit; the third-party library loads only
 *          for a Motion Snippet), and every module shares one frame loop, one in-view watcher and
 *          one set of easing curves. Presets with a corner radius gain Corner Smoothing
 *          (squircle corners); Text Styles gain variable-font axes, OpenType features,
 *          text decoration and truncation; Color Presets can be vivid on wide-gamut
 *          screens; every element gains one Effects tab; Interactions gain component
 *          triggers and a "page starts loading" trigger.
 *
 * 3.0.70 - Animation Engine: springs everywhere, More properties, Set / Lottie / Rive
 *          steps and Bursts. Ships Animation Engine 1.5.23, Shortcodes 1.16.18 and
 *          Live Editor 0.3.17. Interactions, States and Scroll Keyframes use the shared
 *          easing picker, which gains the Kinetic Scenes Motion design curves, the
 *          older Classic curves and a custom cubic-bezier; Scroll Motion offers the
 *          springs too. Interaction steps and states gain More properties (size,
 *          radius, skew, 3D tilt, colours, filters, a clip reveal) and new actions:
 *          Set something instantly, Control its Lottie / Rive animation, Burst from it.
 *          The Lottie element gains a Controlled by Interactions trigger and el.fwLottie;
 *          Confetti gains a Bursts group; the Rive element no longer logs a console
 *          error for files without a View Model.
 *
 * 3.0.69 - Extensions on demand, and the Shop and Payments extensions in the catalog.
 *          fw_ext_ensure_active( $name ) (includes/extension-on-demand.php) downloads
 *          and activates an extension the first time a feature needs it, so a hidden
 *          shared extension such as Payments is switched on by the feature that takes
 *          money (Membership, Forms, Shop) instead of by the owner. The Extensions
 *          catalog lists Shop (products, a cart and checkout, delivery and orders)
 *          and the hidden Payments core they all use.
 *
 * 3.0.67 - Full-size popups and option columns. A shortcode can now set
 *          'popup_size' => 'full' (also allowed as a popup container's
 *          modal-size): the modal fills the window, 30px in from each edge,
 *          and is not draggable. New 'column' container type: adjacent column
 *          containers render side by side as one row (width as "n/d", optional
 *          sticky, stack_first for the narrow layout, stack_below in px), and
 *          their options save flat, exactly as if no column wrapped them. The
 *          Motion Gallery uses both: its Design tab shows the settings on the
 *          left and the live preview on the right.
 *
 * 3.0.58 -Extension uninstall.php. When an extension is deleted from the
 *          Extensions screen, the manager now runs the extension's own
 *          uninstall.php just before deleting its folder, the way WordPress runs a
 *          plugin's, with FW_EXTENSION_UNINSTALL defined. It runs even when the
 *          extension is inactive (its classes are never loaded then, so the file
 *          stands alone), never on deactivation or update, and an error in it never
 *          stops the uninstall. The SEO extension uses it for its opt-in "delete
 *          all SEO data". Documented under Developers -> Extension uninstall.php.
 *
 * 3.0.55 -Admin Menu (Unyson+ -> Admin Menu), with two tabs. Menus: per role,
 *          drag the WordPress menu into a new order, rename items, change their
 *          icons, hide items and sub-items, reorder sub-items, and drag a sub-item
 *          (an extension screen such as SEO) out to a top-level item of its own,
 *          with a live preview, copy from another role and reset. Applied on the
 *          server, so it works with or without the Admin Skin, whose groups become
 *          drop targets (its own skin-only layout is imported once). Roles: what
 *          each role opens to. Apps register a workspace (fw_register_workspace();
 *          the CRM and Membership do), and a role that opens to one lands on it
 *          after login, gets a trimmed menu and admin bar and the app in focus
 *          mode; administrators switch back from the admin bar. A role can also be
 *          kept out of wp-admin (members: sent to their account page, no toolbar),
 *          and apps offer one-click set-ups ("Run the site as a CRM", "Run a
 *          members' site"). Hiding a menu is not access control; roles are.
 *          Code: framework/includes/workspaces/.
 *
 * 3.0.54 -The one-click "Connect AI" setup page is removed. It switched the
 *          theme and turned on a fixed set of ten extensions, which most sites
 *          do not need, and it repeated the AI Assistant's own settings. Its
 *          connection check now lives in AI Assistant -> Settings -> Outside AI
 *          programs (AI Assistant 1.0.45). Core keeps a dismissible "Build this
 *          site with an AI app?" notice that links to the Extensions screen while
 *          the AI Assistant is not active (class-unysonplus-ai-notice.php).
 *
 * 3.0.50 -Front-end PHP sessions are now RESUMED, never minted. The Flash
 *          Messages hook started a session on every front-end request so that a
 *          message read during rendering would not hit "headers already sent".
 *          session_start() emits Set-Cookie, though, and a response carrying
 *          Set-Cookie is one that Cloudflare, LiteSpeed, Varnish and WordPress
 *          page caches all refuse to store - so every site running the
 *          framework was uncacheable at the edge. Measured on a live site:
 *          every page returned Set-Cookie: PHPSESSID, Cache-Control: no-store
 *          and cf-cache-status: DYNAMIC, with 2.1s to first byte against 0.2s
 *          for the same page once cacheable. The hook now starts a session only
 *          when the visitor already carries the session cookie - which means
 *          only someone who has just submitted something. Forms are unaffected:
 *          FW_Flash_Messages::add() starts the session itself on wp_loaded,
 *          long before output, so the redirect target still finds and prints
 *          the message. Admin is unchanged. FW_Session::start_session() also
 *          bails when headers_sent(), so a future caller in the wrong place
 *          loses a message rather than printing a PHP warning on a live page.
 *
 * 3.0.42 - Short Links joins the Extensions catalog. A core-only install can
 *          now download it from Unyson+ → Extensions like the other add-ons:
 *          branded short links on the site's own domain with click tracking,
 *          reports, CSV / JSON import and export, and a REST API with API keys
 *          and signed webhooks. The extension itself lives in its own
 *          repository; core only gains its catalog entry and card icon.
 *
 * 3.0.29 - PHP baseline raised to 8.0. The plugin now declares the standard
 *          `Requires PHP: 8.0` header (previously it carried only a non-standard
 *          "PHP Version:" note, so WordPress never enforced a minimum), and a
 *          runtime guard shows an admin notice and skips loading the framework on
 *          PHP below 8.0 instead of risking a fatal from 8.x-only syntax. The
 *          bundled licence is GPLv3 (see framework/LICENSE); the plugin header and
 *          readme.txt, which still said GPL2/GPLv2, were corrected to match.
 *
 * 3.0.13 - Release milestone: delivers Theme Builder 1.1.49. The Theme Builder's
 *          admin surface is rebuilt around a Divi-style canvas of Template cards
 *          with actionable Header/Body/Footer slots, alongside a Tree view of the
 *          site's own template hierarchy that shows both which Template wins
 *          where and where the coverage gaps are. Conditions are edited as rows
 *          rather than two walls of checkboxes, can now be combined with AND as
 *          well as OR, and gain author, author-archive and page-template rules
 *          plus every public taxonomy. Templates can be switched off or given a
 *          tie-break priority, presets say which Templates depend on them, and
 *          cards carry live front-end thumbnails. No stored data changes shape:
 *          existing Templates keep their exact behaviour.
 *
 * 3.0.12 - Theme Settings option search. The settings screen had grown past the
 *          point where scanning the side navigation was a reliable way to find a
 *          field, so a filter-as-you-type box now sits above the tab list: it
 *          matches an option's label, description or tab path, shows the trail
 *          the option lives under, then opens the tabs in turn and scrolls to the
 *          row. The index is built in PHP from the same options array the form
 *          renders from, because lazy_tabs parks each tab's markup in a data
 *          attribute until that tab is opened -- a DOM search would only ever see
 *          the tab you are already on, and the pre-rendered HTML runs to tens of
 *          megabytes. The Extensions manager's first submenu entry is also named
 *          "Extensions" now instead of repeating the parent menu's title; its
 *          slug is unchanged, so existing links keep working.
 * 2.16.31 - Nine extensions that shipped with the plugin were invisible in the
 *          Extensions manager: Newsletter / Subscriber CRM, Animated Icons,
 *          Animation Engine, Chat, Gutenberg Blocks, Live Page Editor,
 *          Snippets, Template Library and WooCommerce. Being bundled in the
 *          plugin folder does nothing on its own — an extension is only offered
 *          for download if it has an entry in available-extensions.php, and
 *          none of these ever got one, so there was no way to install them from
 *          a core-only site. Each now has an entry pointing at its own GitHub
 *          repo, plus a thumbnail in the existing 256x256 style.
 * 2.16.20 - Rate limiting for the framework's public AJAX endpoints. The six
 *          wp_ajax_nopriv_* actions (newsletter signup, posts load-more and filter,
 *          portfolio load, WooCommerce load-more and quick view) all verified a
 *          nonce, but a nonce is printed into the page every visitor receives — it
 *          proves a request came from a page we rendered, not that it is the first
 *          of thousands. That mattered most for the newsletter handler, which sends
 *          mail through wp_mail() on every successful call. Three new core helpers
 *          in framework/includes/rate-limit.php are available to extension authors:
 *          fw_rate_limit_exceeded( $action, $limit, $window ) counts a hit and
 *          reports whether the caller is over budget, fw_rate_limit_ajax() is the
 *          one-line guard that ends the request with a 429 and a JSON error, and
 *          fw_rate_limit_id() returns the salted-hash identity a limit counts
 *          against (the IP is never stored in cleartext). Two filters:
 *          `fw_rate_limit` adjusts or disables a limit (return 0 to switch one off)
 *          and `fw_rate_limit_client_ip` supplies the real address behind a proxy —
 *          REMOTE_ADDR is used by default because X-Forwarded-For is caller-controlled.
 *          Users who can edit_posts are exempt, and the limiter fails open, so a
 *          misbehaving cache costs throttling rather than the front end.
 *
 * 2.16.19 - Backbone, backbone-relational and Underscore are now gone from the entire
 *          framework — not just the core. The builder canvas (builder.js, helpers.js
 *          and the flexbox page-builder item) was the last holdout; it now runs on
 *          fw.Class / fw.View / fw.Collection from fw-oo.js, with the single
 *          backbone-relational HasMany relation replaced by a declarative `nested`
 *          option on fw.Class. Every builder.classes.* name and signature is preserved,
 *          so the 23 files that extend them — 14 form-builder item types, 5
 *          page-builder item types, the newsletter-crm email builder, the section-like
 *          factory and the contact-form item — needed no changes. The vendored
 *          backbone-relational library is deleted and its script handle unregistered,
 *          and no script handle anywhere declares 'backbone' or 'underscore'. Three
 *          further helpers join the four added in 2.16.13: fw.clone(), fw.isObject()
 *          and fw.isEmpty(), matching Underscore's semantics (fw.isEmpty() checks
 *          length for arrays/strings/arguments only, so fw.isEmpty({length: 0}) is
 *          false). IMPORTANT for extension authors: a script using `_` or `Backbone`
 *          must declare 'underscore' / 'backbone' in its OWN wp_enqueue_script
 *          dependency array — neither is inherited via 'fw' any more. WordPress still
 *          loads both for its media library, so wp_enqueue_media() pages are unaffected.
 *          The page-builder persistence format is unchanged and was verified
 *          byte-identical against the real backbone-relational across load, mutation
 *          and round-trip. jquery-ui-sortable / draggable are deliberately untouched.
 * 2.16.14 - Extensions manager: deleting a bundled extension no longer removes it from
 *          the list. The page renders installed extensions from each extension's own
 *          manifest.php but available ones from a hand-maintained catalog, and
 *          uninstalling recursively deletes the extension folder — so a bundled
 *          extension missing from that catalog (eleven of them were, including Mega
 *          Menu) vanished from the UI permanently once deleted, recoverable only by
 *          reinstalling the plugin. Bundled extensions are now catalogued from their
 *          manifests automatically and remembered in an option, which is what survives
 *          the folder being deleted; the download source comes from each manifest's
 *          existing github_update value. Mega Menu and Forms were additionally flagged
 *          hidden in the catalog, and a hardcoded rule suppressed Mega Menu unless the
 *          theme declared it — both inherited from upstream Unyson and both removed.
 * 2.16.13 - The framework core no longer depends on Underscore, completing the
 *          dependency removal begun in 2.16.11. The ~25 _.bind / _.extend / _.filter
 *          calls in fw.js — plus every _.* call in fw-reactive-options*.js and the
 *          twelve core option types that used them — are now native (Function.bind,
 *          Object.assign, Array.prototype.filter/map/reduce/forEach). The 'fw' script
 *          handle no longer declares 'underscore'. Four helpers replace the Underscore
 *          functions that have no one-line native equivalent, and are available to
 *          extension authors: fw.template() (an _.template()-compatible compiler,
 *          including custom delimiters, the `variable` option, `with`-scoped bare
 *          identifiers and print() — the addable-box / addable-popup item-title
 *          templates are user-authored and stored in the database, so their syntax is
 *          unchanged), fw.escapeHtml(), fw.throttle() and fw.debounce(). IMPORTANT for
 *          extension authors: any script that uses `_` must now declare 'underscore' in
 *          its OWN wp_enqueue_script dependency array — it is no longer inherited via
 *          'fw'. The bundled extensions that needed it (megamenu, the shortcodes editor
 *          integration, three page-builder scripts) were updated accordingly; the
 *          builder canvas, forms and newsletter-crm already declared it and are
 *          untouched. Underscore itself is still loaded by WordPress for the media
 *          library and by those extensions, so nothing else changes.
 * 2.16.11 - The framework core no longer depends on Backbone. fw.Modal was built on
 *          Backbone.Model / Backbone.View and wp.media.view.MediaFrame, which made
 *          Backbone a hard dependency of the most-used piece of admin UI. Two new
 *          scripts replace it: fw-oo.js (fw.Events / fw.Class / fw.View — the
 *          Backbone-shaped primitives the framework actually used, with the same
 *          signatures, including the events hash and the event-map form of
 *          on/once/off/listenTo) and fw-modal-frame.js (fw.ModalFrame + fw.ModalToolbar,
 *          reproducing the media frame's DOM and the slice of its API the framework
 *          consumes). The 'fw' script handle no longer declares 'backbone'. This is
 *          intended to be invisible: the markup, CSS class names, public API and every
 *          modal event are unchanged, so third-party option types and extensions keep
 *          working. Code that treated a modal as a genuine Backbone.Model — an
 *          instanceof check, or a Backbone-only method such as save()/fetch()/toJSON
 *          semantics — is the one thing that will not carry over. Set
 *          window.FW_LEGACY_MEDIA_MODAL = true (or append ?fw-legacy-modal=1 to an
 *          admin URL) to fall back to the wp.media frame while adapting. Note that
 *          Backbone still loads on pages that use the WordPress media library and for
 *          the page-builder items, which are unchanged.
 *
 * 2.15.92 - Update guard. A confirmation dialog now appears before a MANUAL update of
 *          the plugin from wp-admin — the Plugins page "update now" link and bulk
 *          "Update" action, plus the Dashboard -> Updates screen — reminding the user
 *          to back up their files and database first, with Proceed / Cancel buttons. It
 *          works by wrapping wp.updates.updatePlugin() and intercepting the update-core
 *          form submit; background auto-updates run headless and are intentionally not
 *          intercepted. The title/message are filterable via fw_update_guard_title and
 *          fw_update_guard_message. Lives in framework/includes/update-guard/ (admin-only).
 * 2.15.81 - Post Types and Custom Fields: a large batch across both extensions.
 *          Post Types gains a Blueprints tab (eleven one-click content-type packs
 *          that install the post type, its taxonomies and a matching field group
 *          together), a Tools tab (JSON export/import that also reads Custom Post
 *          Type UI exports, a "Get PHP code" generator, and a key-rename migration
 *          that moves existing content with the key), save-time validation that
 *          reports why a row will not register instead of failing silently, an
 *          Enabled toggle plus a restore path so removing a row is recoverable, and
 *          the previously-missing register_post_type()/register_taxonomy() arguments
 *          (URL slug, with_front, archive slug, built-in taxonomy attachment, label
 *          overrides, a single-select taxonomy term box, and more). The deferred
 *          rewrite flush moved from `init` priority 20 to `wp_loaded`: flushing
 *          mid-`init` regenerated the rules from whatever had registered so far and
 *          silently dropped the rewrite rules of any plugin registering later.
 *          Custom Fields gains eighteen field types, most of them exposing option
 *          types the framework already shipped - notably Related posts, Taxonomy
 *          terms and Users, which drive multi-select in its posts/taxonomy/users
 *          population modes to give AJAX-searched relationship pickers. A new shared
 *          helper fw_upw_post_type_choices() (framework/includes/post-type-choices.php)
 *          replaces the post-type chooser that was duplicated in both extensions.
 *
 * 2.15.79 - Animation Engine: three new capabilities. A new Text Effects effect `spotlight_text`
 *           renders a radial gradient clipped to a heading's glyphs that tracks the live pointer (the
 *           "spotlight text" look), falling back to a static centered gradient under reduced motion. A
 *           new site-wide Viewport Units module publishes stable `--vh`/`--vw` custom properties on the
 *           root element (jump-free full-height on mobile plus a `--vw` for fluid sizing in custom CSS;
 *           opt-in toggle). A new per-element Scroll Variable module publishes an element's in-view
 *           progress (0 to 1) to a CSS custom property you name, for driving bespoke scroll-bound CSS.
 *           All three are opt-in / additive - no existing page changes unless a builder enables them.
 *
 * 2.15.74 - Consolidated the icon option type into ONE folder. The `icon-v2` and `icon-v3` folders
 *           are gone; everything now lives under `includes/option-types/icon/` — the engine class
 *           (FW_Option_Type_Icon, merged from the old FW_Option_Type_Icon_v3), the support classes
 *           (renamed FW_Icon_Favorites_Manager / FW_Icon_Packs_Loader), the shared SVG-pack engine +
 *           bundled icon data (Lucide/Tabler/FA), the FA4→FA6 migration, the pack installer, and the
 *           picker assets/views. Autoload, bootstrap requires, hooks, and the picker's asset path were
 *           rewired accordingly; the dead old stock `icon` assets (backend.js/css) were removed. Purely
 *           structural — no behavior or value-shape change. (The internal `fw-icon-v3-*` CSS/JS/template
 *           names are kept as-is; they're an internal prefix, also referenced by the live editor.)
 *
 * 2.15.73 - Retired the icon-v2 and icon-v3 option-type IDS. There is now ONE icon option type —
 *           `icon`. Every shortcode, the megamenu, the site converter, the multi-picker/multi-inline
 *           option types, and the theme now declare `'type' => 'icon'` (previously `icon-v2`); the
 *           dev-only icon-v3-test shortcode is removed. `icon-v2`/`icon-v3` are no longer registered
 *           (they resolve to FW_Option_Type_Undefined — graceful, not fatal). The modern engine class
 *           physically stays in the icon-v3 folder (FW_Option_Type_Icon subclasses it), so this is an
 *           id/wiring change, not an engine move. Fully data-safe: `icon`/`icon-v2`/`icon-v3` already
 *           shared one value shape + engine, so no saved value needs migration and every stored icon
 *           renders identically. All runtime option_type('icon-v2'/'icon-v3') calls (shortcode views,
 *           pack counts, the favorites AJAX, the picker templates, theme header/logo helpers) were
 *           repointed to `icon`.
 *
 * 2.15.72 - Uploads consolidated under one folder. Everything the plugin (and the parent theme)
 *           writes to wp-content/uploads now lives under a single uploads/unysonplus/<subdir>/
 *           parent — icon-packs, lottie, rive, templates, designs, shortcodes, asset-optimizer, css
 *           (preset/page + header-footer generated CSS) and presets (theme Preset Library) — instead
 *           of a dozen scattered uploads/unysonplus-* siblings. New shared helper
 *           fw_upw_uploads_dir($subdir) (framework/includes/uploads-dir.php) is the one place that
 *           builds these paths; every dir helper now routes through it. A one-time migration
 *           (fw_upw_migrate_uploads(), on admin_init, guarded by option
 *           unysonplus_uploads_consolidated_v1) renames the legacy sibling folders + loose
 *           uploads/unysonplus/*.css into the new layout. Almost all of these URLs are recomputed per
 *           request (regenerable caches / re-downloadable content), so the move is transparent; the
 *           only DB-stored URLs — Lottie/Rive `src` — are rewritten on read by
 *           fw_upw_normalize_legacy_upload_url(), so values saved before the move still resolve.
 *
 * 2.15.71 - Animated Icons: Rive (.riv) support. Adds Rive as a fourth animation technology in the
 *           Animated Icons extension — interactive, vector, state-machine-capable animations played
 *           with the bundled @rive-app/canvas runtime (MIT; rive.js + rive.wasm under
 *           framework/static/libs/rive, loaded only when a Rive icon is present). New value type
 *           { type:'rive', src, trigger }; frontend renders a <span class="upw-rive"> hydrated onto a
 *           <canvas> by the new upw-rive.js (which pins the WASM to the bundled copy — no CDN). The
 *           Animated tab now hosts BOTH Lottie and Rive: when both are enabled it shows a small
 *           technology selector to switch panels; each is gated by its own toggle via new
 *           fw_icon_lottie_enabled() / fw_icon_rive_enabled() helpers (fw_icon_animated_enabled() is
 *           now derived as "either on"). Rive is OFF by default even when the extension is active,
 *           because its runtime is heavy (~2 MB WASM). New .riv upload endpoint
 *           (wp_ajax_fw_icon_rive_upload) validates the "RIVE" file fingerprint, capability + nonce
 *           gated, stored under uploads/unysonplus-rive/. Also fixed: the picker seed now round-trips
 *           lottie/rive src+trigger so reopening a stored animated value pre-fills its panel.
 *
 * 2.15.70 - Animated Icons: two more technologies. The extension's Settings page now toggles
 *           three animation technologies instead of one: Lottie (as before), plus new "Animated
 *           SVG (SMIL)" and "Animated raster (GIF/APNG/WebP)". Animated SVG is gated by a new
 *           `fw_icon_svg_animation_enabled` filter: when on, the shared SVG sanitizer keeps SMIL
 *           tags (<animate>, <animateTransform>, <animateMotion>, <set>, <mpath>) and restores
 *           their camelCase attribute names (attributeName / repeatCount / keyTimes / …) that
 *           wp_kses lowercases, so a pasted/uploaded animated SVG plays — while scripts, event
 *           handlers, <foreignObject> and external refs stay stripped exactly as before. When off,
 *           animation tags are removed (the SVG still renders, static). SMIL only for now; CSS
 *           <style> keyframes are not preserved. Animated raster already worked via the image
 *           upload (the browser animates the <img>); a `fw_icon_raster_enabled` filter now surfaces
 *           a Custom-tab hint pointing authors at it. Both new kinds reuse the existing svg /
 *           custom-upload value shapes and render paths — no picker or frontend changes needed.
 *
 * 2.15.69 - New "Animated Icons" extension — animated icons are now opt-in. The Animated (Lottie)
 *           tab in the icon picker, its ~168 KB player runtime, and the Lottie upload endpoint are
 *           gated behind a new `fw_icon_animated_enabled` filter that defaults OFF, so a site that
 *           doesn't use animated icons keeps a lean picker (Icons / Emoji / Custom / Favorites) with
 *           no animation runtime loaded in admin. Activating the bundled, inactive-by-default
 *           "Animated Icons" extension (framework/extensions/animated-icons) flips the gate on and
 *           adds a Settings page for choosing which animation technologies are enabled (Lottie today;
 *           Rive / animated-SVG can plug in as future toggles). Core still ships the tab markup, JS
 *           handlers and bundled player — only their activation moved — and the FRONT-END render of
 *           already-saved animated icons is deliberately NOT gated, so activating or deactivating the
 *           extension never breaks pages that already use one. New public gate: fw_icon_animated_enabled().
 *
 * 2.15.62 - Icon-pack uploader now imports an IcoMoon selection.json natively. The custom-pack
 *           upload (Theme Settings -> Icons -> Upload) previously accepted only our own
 *           { name => svg } / { title, svg_open, icons } shapes; an IcoMoon export fell through
 *           as a flat map, every value was an array (not markup), and the user got a baffling
 *           "No valid SVG icons found." fw_icon_pack_install_from_json() now detects an IcoMoon
 *           file (its `icons` LIST of { icon:{ paths, width }, properties:{ name } } entries plus
 *           the `IcoMoonType` marker) and converts it up front: paths become inner <path> markup
 *           inside a viewBox sized from the project `height`, non-square glyphs get a centring
 *           translate, names are slugged from properties.name, and the pack title falls back to
 *           the file's own font-family. Since IcoMoon is the format users get when they buy or
 *           build an icon set, "upload the set you purchased" now just works.
 * 2.15.59 - Date & time option types modernised onto Air Datepicker; new `time-picker` type.
 *           The `date-picker`, `datetime-picker` and `datetime-range` option types now run on
 *           Air Datepicker (vanilla, no jQuery / moment.js), replacing the legacy
 *           bootstrap-datepicker and xdsoft jquery.datetimepicker + moment.js stacks. Stored value
 *           formats are unchanged (no migration). The date-picker input is now editable and allows
 *           past dates by default; datetime-range is now a single native range input storing a
 *           [from, to] array. New thin `time-picker` option type (a datetime-picker locked to
 *           time-only) gives a clean 'type' => 'time-picker' — set format 'h:i A' for 12-hour
 *           AM/PM. Also fixed the gradient primary-to-secondary colour sync (it called a stale
 *           Iris method after the Coloris migration and threw), hardened the multi-select renderer
 *           against stored XSS, and removed the orphaned rgba-color-picker wp-color-picker-alpha
 *           script.
 *
 * 2.15.53 - Icon option types unified on the modern engine. The `icon` (original stock font
 *           picker) and `icon-v2` (the production type used by ~23 shortcodes + the megamenu)
 *           types now RUN the canonical modern icon engine that previously lived only in
 *           `icon-v3`: merged Icons/Custom tabs, Emoji, Animated (Lottie), favorites, and SVG
 *           upload. Both keep their type ids, so every consumer — divider, the post-types CPT
 *           menu-icon picker, and all icon-v2 shortcodes — upgrades automatically with no
 *           shortcode edits. Implemented by making FW_Option_Type_Icon and
 *           FW_Option_Type_Icon_v2 thin subclasses of FW_Option_Type_Icon_v3 (overriding only
 *           get_type()); the engine loads its assets from the fixed icon-v3 folder under shared
 *           handles and registers one JS handler per id, so all three ids share a single picker
 *           instance with no re-registration clash. Backward compatibility is 100%: the stock
 *           `icon` type's legacy scalar values (e.g. 'fa fa-star') are bridged to the canonical
 *           {type:'icon-font',…} array by normalize_value(), icon-v2's stored array shape is a
 *           strict subset of the engine's, and every consumer already reads either shape.
 *
 * 2.15.49 - Template Library: rich in-builder panel. When the Template Library extension is active it now
 *           replaces the page-builder's plain "Templates" text-list button with a full panel — thumbnail
 *           cards, search, category + kind (Sections/Columns/Full) filters, one-click Insert (append or
 *           replace-page), inline Install for catalog templates you haven't downloaded, a thumbnail
 *           lightbox, and a "My Templates" view for the user's own saved templates (Insert/Export/Delete/
 *           Import). It is entirely self-contained in the extension (hides the native button via CSS on
 *           the builder init event and mounts its own), so deactivating the extension restores the native
 *           inserter. Insertion reuses the builder's own rootItems.add()/reset() API (with fresh
 *           unique_ids generated per insert so repeated inserts never collide), and My-Templates actions
 *           reuse the builder's existing per-kind endpoints — nothing forks the builder core. New AJAX:
 *           fw_tpl_lib_builder_data (edit_posts).
 *
 * 2.15.48 - New "Template Library" extension. A browsable library of premade page-builder templates
 *           (sections, columns, whole pages), shipped inactive by default (activate it under Unyson+ →
 *           Extensions). It reuses two things the builder already has, so there is no new insertion
 *           code: (1) a remote-fetch installer modeled on the icon-pack installer — a GitHub
 *           `catalog.json` (UnysonPlus/UnysonPlus-Templates) is fetched with a 12h transient, and each
 *           template's export envelope is downloaded on demand into
 *           wp-content/uploads/unysonplus-templates/<slug>/ (atomic temp-dir + rename), so the plugin
 *           stays lean; and (2) the builder's native predefined-templates filter
 *           (`fw_ext_builder:predefined_templates:page-builder:<kind>`) — installed and bundled
 *           templates appear read-only under the builder's Templates menu and drop onto the canvas with
 *           the existing JS. A dedicated admin page (Unyson+ → Template Library) is a searchable,
 *           category-filtered card grid with thumbnails and Install / Remove. A few starter templates
 *           ship bundled so the library is useful even offline; the resolver treats bundled and
 *           downloaded templates identically (downloaded wins on a slug clash). Filters:
 *           `fw_tpl_lib_catalog_url`, `fw_tpl_lib_install_dir`.
 *
 * 2.15.46 - Site Converter: "Attach media" uploader + video-hero backgrounds. The Convert box has an
 *           optional media uploader — attach the real hero video(s) / poster images when the source
 *           loads them from an external CDN (e.g. a Google Stitch cinematic video). On selection they
 *           are sideloaded into the Media Library (Media::sideload_upload) and a basename→attachment
 *           map is stashed; at build time the mapper rewrites captured media whose source URL filename
 *           matches an upload to the Library copy (media_image / media_video), and — the fidelity win —
 *           a full-screen background <video> (absolute + object-cover, flagged `bg` by both the JS
 *           extractor and the PHP stitch parser) is wired into the SECTION background video
 *           (autoplay/muted/loop) instead of a content media_video block. Works on every path (URL,
 *           rendered file, offline file). No uploads = unchanged behavior.
 *
 * %s - rgba-color-picker also swapped to Coloris. The alpha colour picker now shares the
 *          same Coloris engine as color-picker (a scoped instance with format:'rgb' + opacity),
 *          so it keeps emitting its stored `rgba(r,g,b,a)` shape and all ~18 consumers
 *          (background-pro overlays, hero overlays, multi-inline border colours, button
 *          presets, the predefined-colors alpha variant) are unchanged. It reuses the
 *          color-picker's bundled Coloris + shared init (no more wp-color-picker-alpha / Iris),
 *          and its swatch grid is the Color Presets too. get_value_from_input now also accepts
 *          rgb() (Coloris emits rgb() for a fully-opaque colour, rgba() once it has alpha) —
 *          both are valid CSS, so consumers handle either.
 * %s - Color picker swapped from Iris/wpColorPicker to Coloris (modern, vanilla, MIT,
 *          bundled locally). Every `color-picker` control now shows the theme's Color Presets as
 *          a wrapping swatch GRID (all of them, clickable), fixing Iris's single-row squish.
 *          Opacity is opt-in per option via `'alpha' => true` (default off): off keeps the
 *          6-digit hex behaviour every consumer expects; on shows the slider and stores an
 *          8-digit #rrggbbaa. Value stays a plain colour string in the input, so the save path
 *          and all consumers are unchanged; get_value_from_input now accepts 3/4/6/8-digit hex.
 *          Coloris binds via document focus-delegation (works in page-builder modals); init runs
 *          on window load (Coloris builds its picker on its own DOM-ready, so configuring earlier
 *          threw). wrap:false avoids choking on detached builder-template inputs; a small preview
 *          paints each input with its colour. 'wp-color-picker' is kept as a compat dependency
 *          (box-shadow / gradient-v2 / rgba still call jQuery .wpColorPicker()), and the legacy
 *          `gradient` type's fw:color:picker:changed live-preview event is still fired.
 * 2.15.34 - Typography Size becomes a unit-input (px / rem / em). The `typography` option
 *          type gains two format switches. `size_format` (default 'unit') renders the Size
 *          field as a unit-input so authors can size type in rem/em, not just px; set it to
 *          'number' where a consumer needs a raw pixel NUMBER (the cursor engine, which feeds
 *          size into JS, opts out this way). The value becomes a { value, unit } array, but a
 *          legacy bare-number save is fully tolerated: the editor normalizes it (shown as px)
 *          before the unit-input renders — so there is NO editor-load migration — and a new
 *          framework helper fw_typography_size_css() (plus the theme's unysonplus_css_length)
 *          resolves int / {value,unit} / JSON / length-string to a CSS length in every
 *          consumer (theme font-size tokens, header/footer custom styling, countdown, counter),
 *          emitting exactly as before for untouched values. `color_format` (default 'picker')
 *          documents that the Color field uses the basic color-picker (whose swatch row now
 *          shows the Color Presets); 'preset' is reserved for a future reference-storing mode.
 * 2.15.32 - Color pickers show the theme's Color Presets as swatches. The basic
 *          `color-picker` option type now defaults its Iris swatch row (the boxes under the
 *          picker) to ALL of the current Color Presets instead of WordPress's stock 8 colours,
 *          so every plain colour control across the framework offers the brand palette as
 *          quick-picks. The presets are ordered semantic-first (primary / secondary / accent /
 *          muted / neutrals). An option can still override with its own `'palettes' => [..]`
 *          array or hide the row with `'palettes' => false`. Guarded with function_exists, so
 *          it falls back to WP's defaults when the presets component isn't loaded. (Iris renders
 *          them in its native single row, so with many presets the swatches get thin — a
 *          roomier grid layout is a later polish.) Note: this stores the resolved HEX when a
 *          swatch is clicked (a quick-pick convenience) - it is NOT live-linked to the preset;
 *          use the reference-storing predefined-colors picker when the value must follow edits.
 * 2.15.29 - Typography option type promoted to the canonical name. UnysonPlus is a fresh
 *          restart of Unyson, so the `-v2` option-type suffixes are being retired. The rich
 *          typography control (family + Google-font variation/subset + size / line-height /
 *          letter-spacing + color) that shipped as `typography-v2` is now the implementation
 *          behind the clean `typography` type - use `'type' => 'typography'` in new code.
 *          `typography-v2` still works: it is now a thin DEPRECATION ALIAS
 *          (FW_Option_Type_Typography_v2) that subclasses FW_Option_Type_Typography and only
 *          overrides get_type(), sharing the same view, editor JS/CSS, google-fonts and value
 *          logic (the enqueue + view are pinned to the `typography` asset folder so the alias
 *          reuses them). Value shape is unchanged and the option type string isn't stored, so
 *          no data migration is needed - existing `typography-v2` schemas and saved values keep
 *          rendering identically. The old, weaker `typography` (v1) implementation
 *          (size/family/style/color only) is replaced. This is the pilot for retiring the other
 *          `-v2`/`-v3` option types the same way.
 * 2.15.28 - Box Presets: structured hover effects. Each Box Preset (Theme Settings -> Components
 *          -> Box Presets) gains a "Hover Effects" multi-select layered on top of the Hover state's
 *          border/shadow diffs - Lift (raises the card), Zoom Media (scales an inner image while the
 *          box clips), Tilt (subtle 3D tilt), Glow (a colored halo merged into the hover shadow, hue
 *          taken from the hover border color), and Shine (a diagonal sheen swept via a ::before
 *          pseudo). Combine freely; Lift + Tilt compose into one transform. The CSS is emitted by
 *          css-tokens as a raw block (so combined transforms, the Shine pseudo, and a
 *          prefers-reduced-motion guard that neutralizes every effect all live together) and the
 *          in-editor live preview reflects Lift / Tilt / Glow / Shine. This is the first axis of the
 *          unified card/box design system - box styling stays engine-independent (a card always has
 *          at least this hover), while the Animation Engine Hover module will surface as a separate
 *          per-card picker for the richer animated effects.
 * 2.15.6 - Draggable, non-blocking page-builder options panel. The element-edit modal is now a
 *          floating panel you can drag by its header (jQuery UI). It opens centred every time and
 *          can be parked mostly off-screen - a grabbable strip of the header always stays on-screen
 *          so it can never be lost, and it re-clamps on window resize. Its dark full-screen backdrop
 *          no longer blocks: the builder canvas stays visible AND clickable while you edit
 *          (Divi/Elementor-style); the backdrop returns only as a dim FOCUS layer while the cursor
 *          is inside the panel, fading out when it leaves (and never intercepting clicks). An
 *          "Apply" button (save + live re-render WITHOUT
 *          closing) now shows by default. Scoped via the `.fw-modal-draggable` class that is added
 *          only to fw options modals, so the WP media library keeps its normal blocking backdrop.
 * 2.15.1 - New `svg-code` option type (registered by the Shortcodes extension). An inline-SVG
 *          field: paste <svg> markup, OR upload a .svg that is read CLIENT-SIDE (FileReader)
 *          straight into the field - the file never touches the media library, so it needs no
 *          "Safe SVG" plugin and no SVG-mime allowance. Sanitised server-side (sc_icon_sanitize_svg)
 *          with a live preview + drag-and-drop. Used by the SVG Morph shortcode's per-shape
 *          "Upload / paste SVG" source (replacing the media uploader).
 * 2.14.96 - New `multi-inline` option type. The canonical, convention-compliant successor to the
 *          legacy `fw-multi-inline` (same control - N child fields laid out side-by-side on one
 *          row, e.g. the padding/margin T/R/B/L box or a border width/style/color row - but with a
 *          proper id and `FW_Option_Type_Multi_Inline` class name). Standalone by design, so it
 *          loads on any theme regardless of load order. Also a SUPERSET of the child types the old
 *          type handled: adds `unit-input` (passes through units/min/max/step) and the palette-
 *          linked `predefined-colors-color-picker-compact` (passes through picker/choices), so a
 *          border row can be width(unit-input) + style(select) + color(compact preset) on one line.
 *          `fw-multi-inline` still works; existing call sites are being migrated to `multi-inline`
 *          one-by-one, after which the old type becomes a thin deprecated alias. New options should
 *          use `'type' => 'multi-inline'`.
 * 2.14.94 - SVG Morph shortcode (Animation Engine). A new [svg_morph] page-builder element that
 *          morphs an SVG shape into another - a liquid blob loop, circle-to-square, heart-to-star,
 *          or your own paths. Filled or outline; triggers loop / hover / on-view / click. The
 *          runtime samples each shape into N points and cyclically aligns consecutive rings (so the
 *          morph never twists or tears) then interpolates - no morph library. Distinct from SVG
 *          Draw (which only traces a fixed outline). On-demand assets, reduced-motion safe.
 * 2.14.93 - New `medium-select` option type. A select sized between the full-width `select` and
 *          the ~100px `short-select` — it applies the shared `fw-option-width-medium` class
 *          (50% width, min 300px) via a thin subclass of the Select type. For dropdowns that need
 *          more room than short-select but shouldn't span the whole row (e.g. the header/footer
 *          border-style pickers).
 * 2.14.92 - Motion Path module (Animation Engine). A new per-element effect (Animations tab ->
 *          Motion Path) that sends any element travelling along an SVG path instead of a straight
 *          tween: eight preset shapes (wave, arc, loop, S-curve, zigzag, spiral, circle, incline)
 *          or a custom path "d". Three drive modes - scroll-scrubbed (position tied to the
 *          scrollbar), loop (travels the path forever), or on-view (plays once on enter) - plus a
 *          start offset, direction, easing, path size, and an "Align to path" option that rotates
 *          the element to the path tangent so it noses along the curve. Pure SVG geometry
 *          (getPointAtLength) with one data-driven runtime; on-demand assets, reduced-motion safe.
 * 2.14.87 - Section Styles preset library. The Section's "Section Variant" dropdown is
 *          now backed by a customizable preset library (Theme Settings -> Components ->
 *          Section Styles) instead of a hardcoded Default/Alt/Light/Dark select. Each
 *          preset is a reusable section skin - a Background-Pro fill (color/gradient/
 *          image), text / heading / link colors, its own border (style/width/color/
 *          radius) and a padding size - that css-tokens.php turns into a `.section--{slug}`
 *          rule. Users retint the three built-ins or add their own branded bands, which
 *          appear in the dropdown automatically. The three seeded defaults keep the slugs
 *          alt/light/dark so existing sections render identically (no migration), and the
 *          old hardcoded variant CSS is retained as a zero-specificity `:where()` fallback
 *          so the generated presets (or a child theme) always win. Getter/seed/slug-map/
 *          choices/resolver live in framework/includes/presets/section-style-presets.php.
 *
 * 2.14.69 - Animated (Lottie) icons in the icon-v3 picker. New "Animated" tab: paste
 *          a LottieFiles/Lordicon .json URL or upload a Lottie .json (stored under
 *          uploads/unysonplus-lottie/ via the capability+nonce-gated
 *          fw_icon_lottie_upload AJAX), pick a play trigger (loop / once / hover /
 *          click) and speed, with a live preview in the modal. Value shape
 *          { type:'lottie', src, trigger, speed }; sc_icon_render() renders it as a
 *          <span class="upw-lottie" data-...> that the bundled lottie-web player (SVG
 *          light build, ~168 KB, in framework/static/libs/lottie/) hydrates - loaded
 *          lazily only when an animated icon is actually output. Currently reachable
 *          via the icon-v3 dev picker; ships to every element when icon-v3 is promoted.
 *
 * 2.14.63 - Icon-pack card previews. Each "Available to install" card now shows a
 *          small strip of 5 sample glyphs rendered in that pack's own style (stroke
 *          vs fill, weight), so you can see what a set looks like before installing.
 *          The preview is a compact, self-contained SVG embedded per pack in the
 *          remote catalog.json (a nested-<svg> row using currentColor, so it themes
 *          with the admin) and generated by the pack build script. It is sanitised
 *          through the shared wp_kses SVG allowlist before it reaches the admin DOM;
 *          that allowlist gained `x`/`y` on <svg> so nested-svg positioning survives
 *          sanitising. No extra requests — the strip rides along in the catalog fetch.
 *
 * 2.14.62 - Custom icon-pack upload. The Icon Library panel gained an "Upload your
 *          own pack" form: pick a .json file (a flat { name => markup } map or a
 *          self-describing { title, svg_open, icons } bundle) and it installs as a
 *          local pack alongside the catalog/bundled ones — toggle, Remove, a "Custom"
 *          badge, and full picker integration. Each icon is hardened on the way in:
 *          script/style/foreignObject blocks are dropped whole, the markup runs through
 *          the wp_kses SVG allowlist (sc_icon_sanitize_svg — strips on* handlers etc.),
 *          hardcoded colours become currentColor, and viewBox casing is restored after
 *          kses lowercasing. New AJAX action `upload` (capability + nonce gated, 8 MB
 *          cap) on fw_icon_pack_manage; every manage action now returns the fresh pack
 *          list so a just-uploaded pack renders without a reload.
 *
 * 2.14.60 - Unified icon-library panel (Theme Settings -> Icons -> Icon Library).
 *          Folds the old "Enabled libraries" checklist into the installer, so ONE
 *          panel now governs every library: bundled webfonts (Font Awesome,
 *          Dashicons, …) and bundled SVG (Lucide/Tabler) get an On/Off toggle;
 *          installed SVG packs get a toggle + Remove; catalog packs get Install.
 *          The panel is now a sub-tab of Icons for consistency with the other
 *          settings tabs. The on/off state moved OUT of the Theme Settings blob into
 *          its own per-theme option (`upw_icon_packs_enabled_{theme-id}`), managed by
 *          the fw_icon_pack_manage AJAX (new enable/disable actions) — because a
 *          field-less value in the settings form would be wiped on Save; existing
 *          `icon_packs_enabled` curations migrate over on first read. The redundant
 *          checkbox option type in the Icons tab is gone.
 *
 * 2.14.59 - Icon-pack installer UI (Theme Settings -> Icons). Adds the front half
 *          of the on-demand installer shipped in 2.14.58: a WordPress-Plugins-style
 *          card grid listing bundled packs (Lucide/Tabler, non-removable), installed
 *          (downloaded) packs with a Remove button, and catalog packs with an Install
 *          button. pack-installer.php now enqueues installer.js/.css on the settings
 *          page and localizes the payload (registered packs + installed slugs +
 *          remote catalog); the Icons tab renders a full-width `html-full` container
 *          the JS populates. Install/Remove hit the existing fw_icon_pack_manage AJAX
 *          and flip the card in place. Because the container sits inside a LAZY tab
 *          (its HTML is injected only when Icons is first opened), the JS renders via
 *          a MutationObserver (plus the fw:options:init event) rather than a single
 *          document-ready pass. When the catalog is unreachable the panel degrades to
 *          bundled-only + a notice. Still pending: the external catalog repo itself.
 *
 * 2.14.58 - On-demand SVG icon-pack installer (icon-v3). The plugin now bundles
 *          only Lucide + Tabler and keeps every other pack in an external catalog,
 *          downloading a pack on demand into wp-content/uploads/unysonplus-icon-packs/
 *          <slug>/ instead of shipping it — so a site carries only the icon sets it
 *          uses and the plugin never bloats as the catalog grows. The shared SVG
 *          engine (svg-packs.php) gained fw_icon_svg_pack_install_dir() +
 *          fw_icon_svg_pack_file(), which resolve a pack's JSON from the bundled
 *          data/ dir OR the installed uploads dir transparently, so downloaded packs
 *          behave exactly like bundled ones. New includes/option-types/icon-v3/
 *          includes/pack-installer.php adds: fw_icon_pack_catalog() (12h-cached remote
 *          fetch of catalog.json, catalog URL filterable via fw_icon_pack_catalog_url),
 *          fw_icon_pack_install()/uninstall() (atomic temp-dir write, then rename;
 *          writes a per-pack meta.json carrying title + svg_open), a fw_icon_svg_packs
 *          filter that registers installed packs with no network call, and a
 *          capability+nonce-gated fw_icon_pack_manage AJAX endpoint. Backend only for
 *          now — the Theme Settings installer UI + external catalog repo land next.
 *
 * 2.14.56 - icon-v3 SVG browsing is now lazy-loaded: selecting a single library
 *          (Lucide ~2k, Tabler ~5k) loads the icons in 120-per batch and pulls
 *          the next batch as you scroll near the bottom (infinite scroll), so
 *          you can browse every glyph without knowing its name. The SVG search
 *          action gained an `offset` param + a { items, total, has_more }
 *          response for the browse path; the merged font+SVG keyword search
 *          stays capped (no pagination). Only affects icon-v3.
 *
 * 2.14.53 - icon-v3 is now a LIVE, independently-registered option type (was a
 *          dormant copy in 2.14.52). Its classes, hook class (.fw-icon-v3-picker),
 *          AJAX actions (fw_icon_v3_*), template ids and CSS/JS namespaces are
 *          all renamed to v3, so it runs alongside the stable icon-v2 on the same
 *          page with zero clashes; it reuses the shared engine (svg-packs /
 *          pack-settings / fa-migrate) and font packs rather than duplicating
 *          them. A minimal "Icon V3 Test" page-builder element (shortcode tag
 *          icon_v3_test, in the Media Elements tab) is included so the v3 picker
 *          can be exercised without touching the 17 production icon-v2 elements.
 *
 * 2.14.52 - Icon option types re-split for stability. The tab-merge work
 *          (unified Icons tab + merged Custom tab) is frozen into a NEW
 *          `icon-v3` option type (option-types/icon-v3/) for continued
 *          development, and `icon-v2` is restored to the last known-good build
 *          (Font Awesome 6 + Lucide/Tabler in a separate "SVG Icons" tab +
 *          separate "Custom SVG"/"Custom Upload" tabs). The 17 shortcodes that
 *          use `icon-v2` keep their picker and every already-placed icon still
 *          renders (value shapes are unchanged). The brief `icon` reclaim is
 *          reverted: `icon` resolves to the stock FW_Option_Type_Icon again.
 *          icon-v3 is a dormant copy (not registered), so it can't clash with
 *          icon-v2; it will be finalised and swapped in later.
 *
 * 2.14.51 - Icon picker: the "Custom SVG" and "Custom Upload" tabs are merged
 *          into one "Custom" tab (an SVG paste/upload section on top, a WP-media
 *          image uploader below, each with its own preview) — trimming the tab
 *          bar ahead of an Animated Icons tab. Buttons are now "Upload SVG file"
 *          and "Upload image". The image section keeps the
 *          data-fw-option-id="upload-custom-icon-recents" marker the JS uses to
 *          tag a picked image as a custom-upload and to re-open the tab for a
 *          stored upload, and tab-activate no longer forces a type on the Custom
 *          tab (so opening a stored image value isn't clobbered to svg). Also:
 *          the merged Icons search now spans BOTH font packs and every SVG pack
 *          at once (grouped by library), and the toolbar dropdown/search heights
 *          + result padding were aligned.
 *
 * 2.14.49 - The icon picker's "Icon Fonts" and "SVG Icons" tabs are merged into
 *          one "Icons" tab with an optgrouped dropdown (an "Icon Fonts" group +
 *          an "SVG Icons" group), listing only enabled packs. Picking a font
 *          pack drives the existing client-side filter (stores an icon-font
 *          value); picking an SVG pack drives the AJAX search (stores an svg
 *          library value) — the JS switches mode by the option's data-type and
 *          pre-selects the right pack when re-opening a stored value. Emoji stays
 *          its own tab. Also fixes a latent crash where re-opening a stored FA6
 *          icon (fas/far/fab prefix) threw in the old pack-sync code.
 *
 * 2.14.48 - Multi-pack inline-SVG engine + Font Awesome 6, and a second SVG
 *          library (Tabler). The icon picker's old Lucide-only tab is now a
 *          generic "SVG Icons" tab with a pack dropdown, driven by a registry
 *          (includes/option-types/icon-v2/includes/svg-packs.php) that any pack
 *          joins via the fw_icon_svg_packs filter by dropping two JSON files in
 *          data/ (<slug>-icons.json + <slug>-search.json). Lucide (~1,900) and
 *          Tabler (~5,000 outline) ship bundled; fw_icon_svg_pack_markup(),
 *          _search() and _all() resolve any '<pack>/<name>' id to inline <svg>
 *          (currentColor). The AJAX search action became fw_icon_v2_svg_search
 *          (pack-aware; the old fw_icon_v2_lucide_search name is kept as an
 *          alias). Font Awesome was upgraded 4.7 -> 6.7.2 Free (solid / regular /
 *          brands, so x-twitter et al. exist); the bundle includes FA's official
 *          v4-shims so legacy `fa fa-*` classes still render, and a new
 *          fw_fa4_to_fa6() (includes/option-types/icon-v2/includes/fa-migrate.php)
 *          rewrites stored FA4 classes to their FA6 equivalents at render.
 *          pack_name_for() gained match_prefixes so every fa* prefix resolves to
 *          the Font Awesome pack. Existing pages are unaffected.
 *
 * 2.14.46 - Icon libraries are now selectable in Theme Settings -> Icons. A new
 *          top-level "Icons" settings tab (schema in the shortcodes extension) lists
 *          every icon library — the webfont packs (Dashicons, Font Awesome, Entypo …)
 *          plus the bundled SVG libraries (Lucide) — as a checklist, defaulting to
 *          all-on so existing sites are unchanged. includes/option-types/icon-v2/
 *          includes/pack-settings.php (loaded from bootstrap) reads that checklist and
 *          (a) feeds the fw:option_type:icon-v2:filter_packs hook so the picker's Icon
 *          Fonts dropdown only offers enabled font packs, and (b) exposes
 *          unysonplus_any_font_pack_enabled() / unysonplus_icon_pack_enabled() which
 *          the picker template uses to show/hide the Icon Fonts and Lucide tabs.
 *          Disabling a library only hides it when picking NEW icons — icons already
 *          placed on pages keep rendering (markup/CSS resolve against the full pack
 *          list). Emoji / Custom SVG / Custom Upload / Favorites always show.
 *
 * 2.14.44 - Custom SVG tab gains an "Upload .svg file" button. It reads the chosen
 *          file client-side (FileReader) into the paste textarea/value — no media
 *          upload, so it works even on sites that block the SVG mime type — and
 *          stores it as { type:'svg', svg-source:'upload', markup }, sanitised on
 *          save + render like a paste.
 *
 * 2.14.41 - Icon picker gains the bundled Lucide library as a searchable grid tab.
 *          The new "Lucide" tab (after Icon Fonts) searches the ~1,994-glyph set
 *          as-you-type via a new wp_ajax_fw_icon_v2_lucide_search action
 *          (debounced; returns up to 150 { name, id, markup } entries from
 *          fw_icon_lucide_search()), and renders inline-SVG tiles reusing the
 *          icon-fonts grid styling. Picking one stores { type:'svg',
 *          svg-source:'library', svg-id:'lucide/<name>', markup } — the frontend
 *          resolves it through sc_icon_render()/fw_icon_lucide_markup(), so it
 *          recolours via currentColor. prepareForPick opens a library value on the
 *          Lucide tab and pasted-markup on Custom SVG; the grid lazy-loads its
 *          defaults the first time the tab is shown. Still to come: SVG file
 *          upload, and retiring the per-element Custom Icon field.
 *
 * 2.14.37 - Icon picker gains Emoji and Custom SVG tabs. The picker modal now has an
 *          "Emoji" tab (type/paste any emoji -> { type:'emoji', char }) and a "Custom
 *          SVG" tab (paste inline <svg> markup -> { type:'svg', svg-source:'inline',
 *          markup }, sanitised on save + render). The tab->value-type mapping was made
 *          MARKER-based instead of the old hard-coded tab-index check, so adding tabs
 *          can't break the existing icon-font / upload selection; the new tabs sit last
 *          so the indices prepareForPick still relies on are unchanged. The option
 *          swatch previews emoji (the glyph) and SVG (inline markup). Still to come:
 *          the Lucide search grid, SVG file upload, opening straight to the emoji/SVG
 *          tab when editing such a value, and retiring the per-element Custom Icon field.
 *
 * 2.14.36 - Icon type gains emoji + SVG value kinds (foundation). The engine now
 *          stores/round-trips two new value shapes — `{ type:'emoji', char }` and
 *          `{ type:'svg', svg-source, svg-id | markup | url }` — alongside icon-font
 *          and custom-upload; inline/pasted SVG markup is sanitised on the way in.
 *          Bundled the Lucide icon library (~1,994 ISC-licensed glyphs) under
 *          includes/option-types/icon-v2/data/ as a compact name->inner-markup map
 *          plus a search-keyword map; includes/option-types/icon-v2/includes/lucide.php
 *          (loaded from bootstrap) exposes fw_icon_lucide_markup() (name -> inline
 *          <svg> using currentColor), fw_icon_lucide_all() and fw_icon_lucide_search().
 *          The shortcodes helper's sc_icon_svg_library_markup() resolves `lucide/*`
 *          ids through it, so sc_icon_render() already displays a picked Lucide / SVG /
 *          emoji everywhere. Still to come (Phase 2B UI): the picker-modal tabs that
 *          let users CHOOSE emoji / Lucide / custom SVG, and retiring the per-element
 *          Custom Icon field.
 *
 * 2.14.35 - Reclaimed the `icon` option type. The legacy Font Awesome 4 `icon` picker is
 *          retired and the clean `icon` id now resolves to the modern engine
 *          (FW_Option_Type_Icon_v2), registered a second time under `icon` alongside its
 *          `icon-v2` alias — so `type => 'icon'` gives the searchable multi-pack picker while
 *          all existing `icon-v2` consumers keep working. The picker JS now binds via a stable
 *          `.fw-icon-picker` hook class (rendered by the shared view) instead of the per-id
 *          `.fw-option-type-icon-v2`, so both ids get the picker; the templates print once per
 *          request. Legacy scalar values ('fa fa-linux', 'dashicons dashicons-book') are
 *          migrated to the array shape on the fly by FW_Option_Type_Icon_v2::normalize_value()
 *          across the render, input and JSON paths, so pre-existing saves never fatal on
 *          $value['type']. The two former FA4 consumers moved over: the divider shortcode
 *          (renders through sc_icon_render(), which tolerates both shapes) and the post-types
 *          menu-icon field (reads either shape in resolve_menu_icon()). The old
 *          FW_Option_Type_Icon class file stays on disk (autoloadable) but is no longer
 *          registered.
 *
 * 2.14.21 - New `responsive` option type — a generic per-device wrapper (Phone / Tablet / Desktop)
 *          around any single inner control (image-picker, select, …). Stores one value per layer,
 *          array( base, md, lg ), mobile-first: base applies at all widths, md/lg override upward, a
 *          blank device inherits the smaller one. Built on the shared device-tabs component + the same
 *          Bootstrap-infix model the `spacing` type uses, and tolerates a legacy scalar so converting
 *          an existing option to it never errors. First adopter: the Column's Content Alignment, which
 *          is now settable per device (emitting justify-content-{md,lg}-* / align-items-{md,lg}-*). The
 *          per-device value is opt-in and additive — a column that only sets the base value renders
 *          exactly as before, so the clean DOM is preserved.
 * 2.14.6 - background-pro video: added back three visitor-facing playback options — Mute (Sound vs
 *          Muted, default muted), Loop (default on) and Allow pause (default off). Autoplay + play-
 *          inline stay forced (that's what makes it a background). By default the video is now purely
 *          decorative: it ignores clicks so an embedded YouTube/Vimeo player never shows a play/pause
 *          icon or steals a click (pointer-events are swallowed on the media + Formstone's click-shield).
 *          "Allow pause" tags the wrapper with data-bg-video-interactive, which re-enables pointer
 *          events so a click toggles play/pause. Sound-on is honoured but warned in the desc — browsers
 *          only autoplay muted video, so unmuting usually defers playback until the visitor interacts.
 * 2.14.5 - background-pro video: dropped the Loop / Autoplay / Mute / Play-Inline toggles too — a
 *          background video is always muted, autoplaying, looping and inline (that's what makes it a
 *          background, and browsers only autoplay muted video), so those are forced on at render time.
 *          This also fixes videos that never played because an untoggled switch round-tripped as an
 *          empty/"no" value. Plus a tab-dot fix: the "has value" dots now update live for the Color
 *          tab (swatch clicks weren't caught), and the new Overlay and the Video tabs (Video keyed off
 *          the removed Enable checkbox; Overlay had no case) — the listener is broadened and the
 *          detectors read the real inputs (rgba tint / gradient output, oembed URL / upload sources).
 *
 * 2.14.3 - background-pro video no longer needs an "Enable Video" toggle — it turns on automatically
 *          as soon as a source is set (External URL, or a self-hosted MP4 / WebM). The switch is
 *          removed (it was easy to leave off, and its state could round-trip awkwardly); the frontend
 *          gate (sc_bg_pro_video_attr) and the tab "has value" dot now key off a present source
 *          instead of the flag. Existing videos with a source keep working.
 *
 * 2.14.2 - background-pro gains an Overlay layer (new "Overlay" tab). A semi-transparent colour
 *          (rgba) and/or a gradient rendered ON TOP of the image — the tint you need for legible
 *          text over hero images, which the stacking order (image over gradient over colour)
 *          previously made impossible. Rendered by sc_bg_pro_style(), which prepends the overlay
 *          (gradient over colour) to the background-image list so it sits topmost; the overlay colour
 *          is emitted as a flat linear-gradient. Every consumer of the control (Section, Flexbox)
 *          gets it automatically; existing values are untouched (empty overlay = no change).
 *
 * 2.13.95 - New framework option type: position-box. A compact, Elementor-style inline row of four
 *           unit inputs (Top / Right / Bottom / Left) for CSS position offsets — each side a nested
 *           unit-input (number + unit dropdown) with an "auto" unit that compiles to the CSS keyword.
 *           Registered eagerly in bootstrap (alongside spacing/background-pro); compile a saved value
 *           with FW_Option_Type_Position_Box::css_map(). Consumed by the shortcodes Advanced tab's
 *           Position control (see the Shortcodes 1.8.70 changelog).
 *
 * 2.13.78 - Site Converter hero-fidelity fixes (decompose path): (1) the announcement pill now
 *           reproduces its source colors (fill/border/text + the "New" tag) so it's visible instead of
 *           a near-invisible empty soft tint, and picks the bordered `outline` style when the source has
 *           a border; (2) a WIDE media widget (image_overlay player/graphic, source `w-full max-w-[…]`)
 *           gets its OWN full-width column with the card flex-centered, so it fills + centers instead of
 *           being squeezed to the centered column's content width; (3) a decomposed paragraph reproduces
 *           its vertical margin (mb-…) so hero body copy keeps its spacing. Also (shortcodes/button):
 *           `.btn.has-icon` drops `justify-content:center` so an icon button/CTA follows natural
 *           alignment instead of always centering its icon+label.
 *
 * 2.13.70 - Built-in Theme Settings, and Miscellaneous features that work on any theme. Custom CSS,
 *           Custom Scripts, Analytics & Tracking, Performance, 404 Page (page-selector), Maintenance
 *           Mode, Export/Import and Reset are now provided by the plugin and injected into Appearance
 *           -> Theme Settings -> Miscellaneous (merged into the theme's own Misc tab when present, so
 *           it mixes plugin- and theme-provided sub-tabs; created outright on a non-Unyson theme).
 *           They reuse the same theme-scoped misc_* storage keys, so existing saved values carry over
 *           with no migration. The built-in Theme Settings code is split into per-feature files under
 *           shortcodes/includes/theme-settings/ (named like the theme's own option files) and loaded
 *           via upw_ts_get_options(). Custom CSS folds into the combined presets stylesheet;
 *           Scripts/Analytics emit on wp_head / wp_body_open / wp_footer; Performance applies wp-core
 *           tweaks; Maintenance serves a 503 splash via template_redirect; the 404 page-selector
 *           renders the chosen page on any theme via a template_include override; Export/Import and
 *           Reset operate on the theme-settings store. (Dark Mode, the 404 default-template switches,
 *           Developer Tools and Scroll-to-top remain theme-side by design.)
 * 2.13.58 - Component Presets now live in Theme Settings (theme-scoped). The Color, Typography,
 *           Spacing, Button, Box and Table presets moved out of the dedicated "Component Presets"
 *           admin page into Appearance -> Theme Settings -> Components, and are now stored per-theme
 *           (fw_theme_settings_options:{theme-id}) instead of the theme-independent extension store —
 *           so each theme keeps its own presets and a theme switch resets/restores them. The plugin
 *           force-enables the Theme Settings page under ANY active theme (fw_theme_settings_menu_register
 *           filter), so the presets (and the page) are available even on non-Unyson themes. A one-time
 *           migration seeds the active theme from the legacy store, which is left intact as a backup;
 *           the old ?page=fw-component-presets URL redirects to Theme Settings.
 * 2.13.57 - Site Converter: icon_box icon color from the source. A decomposed card's icon now takes the
 *           source icon's REST color — resolved from its Tailwind token class (e.g. `text-outline` → gray)
 *           via the parsed config — instead of the shortcode's default (green) preset. Hover variants
 *           (`group-hover:text-primary`) are correctly ignored (the compiled BASE state is used). Fixes
 *           Material-Symbols feature-card icons converting as green.
 *
 * 2.13.56 - Site Converter: section CSS-class mapper. A decomposed section now reproduces its source
 *           section's FULL container styling — max-width, horizontal + vertical padding, border, border
 *           color, radius, background — onto the builder's centered .fw-container, not just vertical
 *           rhythm. A border-width is given an explicit border-style:solid (+ box-sizing:border-box) so a
 *           `border-y` / `border` actually renders (Tailwind's preflight is scoped to .sc-tw and isn't
 *           carried into the scoped #id rules). Fixes e.g. the Stitch "trusted by" strip losing its
 *           border + max-w-[1280px]. Layout utilities (flex/grid/gap/text-align) are deliberately NOT
 *           carried (the builder's row/column owns layout); vertical margin stays on the section element.
 *
 * 2.13.55 - Site Converter: editable DECOMPOSE mapping restored as the default. A raw Stitch/HTML
 *           upload again decomposes into editable page-builder elements (icon_box / special_heading /
 *           button / columns) instead of verbatim code-blocks, so the builder stays clean + editable.
 *           The local auto-capture path (2.13.52) is kept but OFF by default — the pixel-faithful render
 *           is now opt-in: run capture.mjs and upload the resulting convert-bundle.zip (still detected
 *           and imported directly). Also kept from the capture work: the mirrored source footer keeps
 *           its own link colors (sc-raw-footer), and the post-convert result summary shows again (the
 *           redirect carries fw-sc-done).
 *
 * 2.13.52 - "Auto-run capture on upload" (local — no running service needed). When you upload a raw
 *           Stitch/HTML export (a .zip containing code.html) AND a local capture engine is configured
 *           (Site Converter options: Node binary path + capture-script folder) with PHP exec() usable,
 *           the Convert handler now shells out to `node capture.mjs` on the uploaded file itself,
 *           rendering it in headless Chrome to capture the REAL runtime CSS (Tailwind CDN etc., which
 *           is NOT in the file), and imports the faithful bundle directly — no manual capture.mjs, no
 *           serve.mjs. It falls back to the capture-service URL, or the offline PHP parse, where
 *           Node/exec aren't available (e.g. shared cPanel). Also: a pre-built convert-bundle.zip is
 *           now detected on upload (FW_Site_Converter_Bundle::looks_like_bundle) and imported directly
 *           instead of being mis-routed to the Stitch parser (the "No Stitch code.html found to
 *           convert" error when uploading a finished bundle).
 *
 * 2.13.11 - File uploads now use the URL-path engine. When the capture service is running, a
 *           "Convert from a file" upload (a Google Stitch .zip, or pasted code.html) is sent to the
 *           service's new POST /capture-file endpoint, which unzips it, opens the HTML in headless
 *           Chrome, and runs the SAME deterministic extractor the URL path uses — so a file gets the
 *           full-fidelity result (live computed CSS, dynamic header/footer with a real WP nav menu +
 *           footer widget areas, real colors/fonts) instead of the weaker static Tailwind parse. The
 *           returned bundle is applied through the URL-path actions (analyze_apply design → review →
 *           build_mapping). The offline PHP parser remains the fallback when the service is down, so
 *           "works offline" still holds. Engine fixes that made this possible (capture.mjs): retry a
 *           page.evaluate when a late CDN runtime (Tailwind Play) destroys the context, and wait until
 *           styling is actually APPLIED (not just network-idle) before extracting.
 *
 * 2.13.4 - AI Assist for "Convert from a URL". The URL flow now has the same optional AI
 *          refinement the file-upload flow already offered: tick "AI assist" and, after the
 *          capture, the converter hands the draft mapping (each section carries its rawHtml)
 *          to the capture service's /ai-convert endpoint, where Claude refines the
 *          section→element mapping and authors a high-fidelity stylesheet. The refined
 *          mapping drives the review editor (an "AI-refined" badge marks it) and the
 *          AI-authored CSS is merged into the child theme's SECTIONS block at build time —
 *          after the deterministic per-section CSS, so it wins the cascade. The header/footer
 *          keep the dynamic WordPress mirror (real menu + widgets). AI is best-effort: any
 *          failure (no backend, network) falls back to the deterministic mapping with no AI
 *          CSS. The backend (Claude Code subscription or Anthropic API key) stays in the
 *          local capture service on the user's machine, never in WordPress; the AI status
 *          shows next to the checkbox from /health (aiReady / aiBackend).
 *
 * 2.12.94 - Extension Manager: install third-party extensions. A new "Install Extension"
 *           button on the Extensions screen opens an installer that accepts a .zip upload
 *           or a public GitHub repo URL (latest release, else default-branch archive),
 *           validates the archive's manifest.php (parsed safely, never executed), guards
 *           against shadowing a bundled/available extension, and copies it into
 *           framework/extensions/ — where discovery, the plugin-update backup/restore, and
 *           the standard per-card Delete already apply. The installed extension lands
 *           inactive; activating it enforces its manifest requirements as usual. This lets
 *           "wants" ship as separate, activatable extensions instead of bloating the core
 *           plugin (the WebGL element is the first such extension). Mirrors the proven
 *           shortcodes zip/GitHub installer; gated on install_plugins + nonce + direct
 *           filesystem access.
 * 2.12.87 - Site Converter: the Convert tool is now unified + extensible + AI-assisted. (1) ONE
 *           "Site Converter" tab converts two ways — upload an export file or point at a live URL —
 *           and the file path AUTO-DETECTS the builder (FW_Site_Converter_Sources adapter registry,
 *           filterable via fw_site_converter_sources; Google Stitch today, generic-HTML fallback, more
 *           later). (2) The file flow gains a "Review mapping first" editor (correct each section's
 *           element before building) sharing the same child-theme generation. (3) An optional "Use AI"
 *           checkbox: the local capture service (unysonplus-site-capture) now exposes POST /ai-convert
 *           (to-ai.mjs) that, with the user's ANTHROPIC_API_KEY held LOCALLY (never in WordPress),
 *           asks Claude to refine the section mapping and write CSS matching the original design; the
 *           plugin folds that CSS into the generated child theme. The model works at the mapping + CSS
 *           level, so the deterministic engine still emits the page-builder nodes. AI off → unchanged.
 * 2.12.84 - Site Converter / Stitch: the Google Stitch import now generates AND activates a
 *           CHILD THEME (the Stitch palette, fonts, and header/footer chrome), instead of only
 *           writing custom CSS to the active theme — so "upload the .zip → Convert" produces a
 *           complete, ready-to-use site in one step. The tokens are mapped to the theme
 *           generator's design-config (accent detected from the markup's most-saturated inline
 *           color when the palette is neutral; fonts fall back to the Google-Fonts URL; the theme
 *           name is the brand from the page <title>; the header is detected as pill vs bar with
 *           its CTA). The converter's header/footer menus are built by the generated theme on
 *           activation (no duplicate menus). The admin card is simplified to a single "Convert to
 *           WordPress" button, with the paste-HTML field and the Claude-refinement bundle download
 *           moved under "Advanced options".
 * 2.12.82 - Site Converter: import a Google Stitch design straight into WordPress
 *           (new "Convert a Google Stitch screen" tool + the FW_Site_Converter_Stitch
 *           engine). Stitch is a first-class, deterministic input: the design tokens
 *           come from the export's inline tailwind.config JSON (and/or a sibling
 *           DESIGN.md), sections are comment-labelled, and the markup is clean
 *           semantic HTML — so the converter maps it to a child theme + page-builder
 *           Full Page with NO AI. It reads both Stitch export layouts (a flat
 *           single-frame folder and a multi-screen project), turns the palette/fonts/
 *           spacing into the child theme's misc_custom_css :root variables, scans the
 *           images, walks each band into the Mapper's role tree (pill -> overline,
 *           h1/h2 -> Special Heading, p -> Text Block, CTA -> Button, a grid of cards
 *           -> Icon Box columns, img -> media), and builds the header/footer nav into
 *           menus — then either imports it in one shot or downloads a draft bundle to
 *           refine pages.json with Claude and re-import. A LOCAL, privacy-safe
 *           self-learning loop (fw_site_converter_stitch_rules) lets corrections and
 *           Claude-assisted runs improve the no-AI mapping on this install, with NO
 *           telemetry — global gains ship only via curated maintainer releases.
 * 2.12.78 - New "Theme Builder" extension (foundation) — the UnysonPlus take on
 *           Divi's Theme Builder, and a replacement for the former "Header &
 *           Footer Builder" extension (which is removed; it was never used in
 *           production, so there is no migration). Theme Builder OWNS the
 *           header/footer pieces now: it re-registers the up_header / up_footer
 *           CPTs and the fw_ext_hfbuilder_render() render path under the SAME
 *           names, so the theme's existing header/footer integration keeps working
 *           with no edits, plus the UP_HFBUILDER_OWNS_CPTS sentinel. It adds two
 *           new CPTs — up_body (a full-page Body Template, page-builder authored)
 *           and up_template (a "Template": references a header/body/footer part +
 *           a block of conditional assignment rules, stored as data only). A new
 *           conditional resolver (FW_Theme_Builder_Resolver) matches each
 *           published Template's Use On / Exclude From rules against the request
 *           using native WordPress conditionals, ranks by specificity and returns
 *           the winning part ids. This release is the backend foundation: the
 *           Theme Builder admin grid, the conditions UI, and the front-end render
 *           wiring (header/footer consult + body template_include) land next, so
 *           the resolver is built but not yet consulted on the front end.
 * 2.12.76 - New `fw.confirm()` helper (framework/static/js/fw.js) — a styled,
 *           promise-based replacement for the native blocking confirm(), built on
 *           fw.soleConfirm with a native confirm() fallback. Call
 *           `fw.confirm( message, onConfirm, opts )`; because the dialog is async
 *           the action runs in the onConfirm callback, and opts supports
 *           severity / okHTML / cancelHTML / customClass / onCancel. Every native
 *           confirm() across the framework was converted to it for a consistent
 *           on-brand look: the Extensions manager "remove extension" prompt (this
 *           also fixes a latent bug where clicking Cancel still ran the uninstall),
 *           the button / table / border preset "remove preset" prompts, and (in
 *           the Shortcodes and Sidebars extensions) the delete / reset prompts. The
 *           live editor already used its own styled confirm and is unchanged; the
 *           single native prompt() (Live Editor "template name") is left for a
 *           later pass since it needs a text-input dialog, not a yes/no confirm.
 * 2.12.72 - New `fw_image_tag()` helper (framework/helpers/general.php) — a
 *           shared, modern <img> builder used by shortcodes (media-image,
 *           reviews-table …). Adds responsive `srcset`/`sizes` via
 *           wp_get_attachment_image (with a 1x/2x density srcset for exact px
 *           crops when the source is large enough), `width`/`height` attributes
 *           for CLS, `fetchpriority="high"` + eager loading for above-the-fold
 *           images (lazy + async otherwise), inline CSS for non-px units, and a
 *           graceful fallback when GD/Imagick (fw_resize) is unavailable. The
 *           media-image shortcode renders through it and gains a "Loading
 *           Priority" option; the casino reviews-table logos/screenshots use it
 *           too (first-row logo auto-flagged as the LCP image).
 * 2.12.68 - New `split-slider` option type — a visual, draggable N-pane width
 *           control on the 100%-rule (not the 12-column grid). Generalises the
 *           two-pane `column-split` into an arbitrary number of named columns:
 *           N panes with (N-1) drag handles, +/- buttons to add/remove a column
 *           (within `min`/`max`, default 1–5), per-segment editable names, and
 *           keyboard nudging. Stored value is an array of segments
 *           ([{w,name},…]) whose integer widths always sum to 100 (normalised in
 *           PHP `_get_value_from_input` and mirrored in the JS so a drag, an
 *           add/remove, or a hand-saved value all stay consistent). Config:
 *           `value`, `min`, `max`, `step`, `min_width`, `allow_names`. Built for
 *           the casino reviews-table row builder (size columns visually, then drop
 *           elements into them) but reusable anywhere a free-ratio column split is
 *           wanted.
 * 2.12.14 - Server-side options validation (Phase 3b) — an opt-in, authoritative
 *           layer on top of the client-side inline validation. New public API:
 *           option types gain `get_value_error()` / overridable
 *           `_get_value_error()` (default: no error), a new helper
 *           `fw_get_options_errors_from_input( $options, $input )` returns a
 *           { option_id => message } map, and a `fw_option_value_error` filter
 *           (`apply_filters( 'fw_option_value_error', $error, $id, $input_value,
 *           $option )`) is the place to add custom checks that the browser can't
 *           do (uniqueness, existence, external-API, cross-field). The options
 *           AJAX save (`fw_backend_options_get_values`) now runs this gate ONLY
 *           when the caller sends `_fw_validate` (the options-modal save sets it),
 *           returning `wp_send_json_error( array( 'errors' => ... ) )`; reset and
 *           other getValuesFromServer callers are unaffected. The modal renders
 *           those per-field errors inline via the new `fw.showOptionsErrors()`,
 *           reusing the Phase 3 error UI. Declarative JSON-safe rules
 *           (`'validation' => array( 'required'|'email'|'url'|'pattern'|'message' )`)
 *           are supported for defense-in-depth; authoritative checks belong in the
 *           filter, never in the option array (which is client-tamperable on the
 *           modal save path). Fully backward compatible: with no rules/filters the
 *           error map is empty and saves behave exactly as before.
 * 2.12.12 - Inline field validation in the options modal. The backend options
 *           <form> now renders with `novalidate` and a new client-side
 *           validator (`fw.validateOptionsForm`, in framework/static/js/fw.js)
 *           runs on save: any option input carrying standard HTML5 constraints
 *           is checked via the Constraint Validation API, and invalid fields get
 *           a styled inline error next to the field (instead of the browser's
 *           native bubble), the first error's tab is revealed + scrolled into
 *           view (`fw.revealOptionField`), a summary toast is shown, and the
 *           save is aborted before hitting the server. Errors auto-clear as each
 *           field becomes valid again. Authors opt a field in via its `attr`,
 *           e.g. `'attr' => array( 'required' => 'required' )`,
 *           `'attr' => array( 'type' => 'email' )`, or a `pattern` plus an
 *           optional `data-fw-error-message` for a custom message. Purely
 *           client-side — the PHP save path is unchanged.
 * 2.12.7 - New `fw.notify()` toast helper (framework/static/js/fw.js) — a
 *          non-blocking, top-center notification primitive modeled on
 *          `fw.loading`. Call `fw.notify(message, type, opts)` where type is
 *          'info' | 'success' | 'warning' | 'error'; errors are sticky by
 *          default, others auto-hide after 6s, and reusing an `id` replaces the
 *          previous toast so retry loops don't stack duplicates. Messages are
 *          HTML-escaped, the toast carries role="alert"/"status" for screen
 *          readers, and it sits above the wp.media modal stack. First consumer:
 *          the option-modal save/reset error paths in `fw.OptionsModal`, which
 *          previously used blocking `alert()` dialogs. Styles live in
 *          framework/static/css/fw.css (.fw-notify*). This is the first step of
 *          an incremental modal-UX modernization; the underlying architecture
 *          (wp.media frame + PHP-rendered option types) is unchanged.
 * 2.11.81 - Converter admin page (Unyson+ → Convert) reorganized into three
 *           tabs — Convert / Manual tools / Diagnostics. The Convert tab now
 *           leads with the "Capture service — set up once" box (moved above the
 *           Site Analyzer, where setup naturally happens first) and a plain-
 *           language "why does this need a local Node service?" explainer. The
 *           piecemeal importers (bundle .zip, header/footer theme, images,
 *           styling presets, theme settings, pages, menus) are tucked into the
 *           Manual tools tab as collapsible cards; the Theme Settings doctor and
 *           a capture-service health check live under Diagnostics. Every JSON
 *           paste box is now a syntax-highlighted editor (WordPress core's
 *           bundled CodeMirror, no new dependency) with an "Import from file…"
 *           button that reads a .json straight into the editor — copy-paste is
 *           now optional. Tab state persists in the URL hash.
 *
 * 2.11.40 - Nested columns. A page-builder column can now host other columns
 *           (one level deep), not just leaf elements — drag a column onto the
 *           interior of another column in the classic builder, or onto a
 *           column's body in the live editor. The items-corrector recurses into
 *           a column's children and synthesizes an inner .fw-row around nested
 *           columns at save/render time (Bootstrap-style nested grids reset to
 *           12 units, so existing width fractions just work); a column with only
 *           leaf items is untouched, so this is fully backward-compatible. The
 *           one-level cap is enforced editor-side: a column already inside a
 *           column won't accept further columns. Section-like items are still
 *           kept out of columns. Drop/move/validation paths in both editors now
 *           emit `[nested-col]` console.debug traces (toggle with
 *           window.fwNestedColDebug = false) to make a refused drop diagnosable.
 *
 * 2.11.8 - Plugin is now fully self-sufficient from Bootstrap — the bundled
 *          Bootstrap 5 stylesheet (framework/static/css/bootstrap.min.css) and
 *          its enqueue (framework/includes/bootstrap.php) are removed, along
 *          with the Page Builder "Dequeue Bootstrap 5 CSS" setting. The handful
 *          of Bootstrap classes shortcodes actually used are now provided by the
 *          plugin itself: the `.btn` base + variants live in the Button
 *          shortcode CSS (CTA / Carousel depend on it); Tabs ship their own CSS
 *          + vanilla-JS switching (data-fw-toggle, no Bootstrap JS); Testimonials
 *          render the carousel via the already-bundled Splide instead of the
 *          Bootstrap-JS carousel; and the cross-cutting flex/display/alignment/
 *          sizing/ratio/image/radius/shadow utilities plus `row-cols-*` and
 *          numeric `g-*` gutters are ported into the always-loaded
 *          builder/static/css/frontend-grid.css (the .fw- grid sheet), which the
 *          consuming shortcodes enqueue as a dependency. Notification, Table and
 *          Calendar were already self-contained. Themes that shipped their own
 *          Bootstrap are unaffected; themes that leaned on the plugin's copy
 *          should provide their own.
 *
 * 2.10.79 - Border Presets are now Box Presets. The reusable card-style preset (border,
 *           corner radius, padding, box-shadow, hover) gains an optional Background Fill —
 *           a Background Pro field (color / gradient / image; video is disabled since a
 *           preset is applied as a CSS class and can't host a <video>). The generated class
 *           was renamed `.colb-{name}` -> `.boxp-{name}`, and the settings section + every
 *           picker (Column "Box Preset", Table "Frame", and now the Countdown timer) are
 *           relabeled accordingly. The fill is emitted WITHOUT !important (like padding) so
 *           a consuming element can still override it. Internal identifiers (the
 *           border-presets option type, store key, getters, the `border_preset` option key)
 *           are unchanged. Also adds a reusable `disable` attribute to the Background Pro
 *           option type (`'disable' => 'video'` or an array) that hides layers.
 *
 * 2.10.64 - New shortcode: Animated Counter — a number that counts from a start value to
 *           a target when scrolled into view (IntersectionObserver), with an optional
 *           icon, prefix/suffix and caption label (e.g. "45,280 Total Raised", "96% SLA",
 *           "4.2h Avg"). Highly customizable: start value, easing (ease-out / linear /
 *           ease-in-out), decimals, thousands separator, duration; full number + label
 *           typography (color / size / weight / font-family / letter-spacing), icon &
 *           label position, and alignment. A simple content shortcode under Content
 *           Elements; honors prefers-reduced-motion and degrades to a static number with
 *           no JS. The Site Converter maps captured stat tiles (4.2h / 96% / 500+) onto
 *           it, so converted stat bands animate in the source's accent color.
 * 2.10.61 - Site Converter: the feature-grid / bento archetype. The capture now records
 *           EVERY grid of tiles in a section (a bento is several stacked grids — a
 *           showcase + feature row, a stat band, a feature row), each tile typed
 *           (feature / stat / showcase). The mapper reproduces each grid as its own row:
 *           features → icon_box, stats (4.2h / 96% / 500+) → a big accent number with its
 *           label (.sc-stat), showcase → image + heading/text. This fixes the asymmetric
 *           bento the old single-grid card scan turned into a jumble.
 * 2.10.60 - Site Converter: a second body archetype — process / steps. The mapper now
 *           recognizes a "steps / how it works" section (≥2 cards carrying step numbers,
 *           or a matching heading) and renders each step's NUMBER (01/02/03 — captured
 *           from the source) as the icon_box "icon". Plain-text numbers are esc_html-safe
 *           in custom_icon (unlike the ligature spans that broke earlier), and the
 *           generated theme styles .sc-steps as a big faint accent step marker.
 * 2.10.58 - Site Converter: a Site Analyzer — convert a site by URL from the admin. The
 *           Convert page now has a URL input + "Analyze & convert" button. Because JS
 *           apps need a real browser to render (which WordPress can't), it calls a small
 *           local capture service (the design-capture tool's new serve.mjs) — the admin
 *           page runs in the user's own browser, so it reaches http://localhost directly
 *           even though the remote WP server can't. The service renders + builds the
 *           bundle; the new fw_sc_analyze_apply AJAX endpoint applies it through the
 *           bundle importer and shows the usual per-phase summary. Manual zip upload
 *           stays as the no-service fallback.
 * 2.10.57 - Site Converter: decorative-background capture. The scan now finds a
 *           section's pattern overlay — a self-contained SVG data-URI or repeating
 *           gradient (e.g. the hero's faint "+" grid) with its repeat + opacity — and
 *           the generated theme reproduces it verbatim as a `.sc-hero::before` layer.
 *           The pattern value is validated (data-URI SVG / gradient only, length-capped,
 *           injection tokens rejected) before it's embedded in the theme CSS.
 * 2.10.56 - Site Converter: deeper, automatic style capture so the hero reproduces the
 *           source without hand-tuning. The capture now records a heading's INLINE
 *           FORMATTING as safe semantic HTML (e.g. "<strong>Routing with a</strong>
 *           <br><em>Pulse.</em>") instead of flattening it to plain text, and reads the
 *           overline's computed style (filled / uppercase). The generated theme renders
 *           the hero overline as the captured filled pill kicker, applies the source's
 *           body background color (not white), and rounds the hero image — all from the
 *           capture, no per-section input. (special_heading's title is wp_kses_post'd, so
 *           the strong / em / br survive — unlike icon_box's esc_html'd custom_icon.)
 * 2.10.53 - Site Converter, body conversion polish + the section-archetype approach.
 *           The generated theme now loads the source's icon webfont (Material Symbols)
 *           and styles the converted icon_box card glyphs, and it styles a recognized
 *           HERO section (.sc-hero) — bigger display-size headline, accent overline
 *           pill, full-width media below. The body mapper (design-capture tool) gained
 *           a section classifier: it identifies the hero section by its anatomy
 *           (leading section, prominent heading, overline/CTAs) and maps each element
 *           precisely, instead of one generic algorithm for every section — the first
 *           of a set of reusable section recognizers. Generic sections also stopped
 *           inheriting the source export's leftover CSS classes.
 * 2.10.50 - Site Converter: converted pages now carry the source's IMAGERY. The Pages
 *           importer re-points any source image URL in a builder tree at the imported
 *           Media Library attachment (matched by the source-URL postmeta the media
 *           phase records), so a page's <img> tags resolve to local attachments rather
 *           than hot-linking the source. The design-capture tool emits a media.json and
 *           places each section's image into the Home page; the one-shot bundle imports
 *           media first, then the page, so the images are already in the library when
 *           the page is built.
 * 2.10.48 - Site Converter: the converted theme is now fully self-sufficient, and the
 *           Convert bundle can build it. (1) The generated theme bootstraps its HEADER
 *           menu too (not just the footer) — the captured top nav becomes an editable
 *           "Header" menu assigned to the header location on activation — so activating
 *           the theme brings up the whole chrome (header nav + footer columns) with
 *           nothing to re-import. Both menu bootstraps share one code generator. (2) The
 *           Bundle importer gained a theme phase: a bundle carrying theme-design.json
 *           (or design-config.json) is run through the Theme generator, so one .zip
 *           builds the child/standalone theme AND the Home page (pages.json) in a single
 *           upload. The design-capture tool emits a ready convert-bundle.zip.
 * 2.10.47 - Site Converter Theme generator: the footer is now reproduced as an
 *           EDITABLE replica. The captured footer's link columns become a real
 *           WordPress "Footer" menu, its social links and the copyright tagline are
 *           carried as a starting point, and the brand + "© {year}" line render
 *           dynamically from the Site Title. The generated theme registers an
 *           sc_footer menu location and bakes an after_switch_theme bootstrap that
 *           builds + assigns the Footer menu on activation (idempotent) — sidestepping
 *           WordPress's nav_menu_locations reset on theme switch, so the user edits it
 *           under Appearance → Menus instead of re-importing. Footer column / social
 *           styling added to the generated chrome CSS.
 * 2.10.46 - Site Converter Theme generator: the header now faithfully reproduces the
 *           source's logo and button STYLING (still the site's own logo/brand at
 *           render). The captured logo's font / size / weight / color / letter-spacing
 *           are applied to the site's text logo (header.logo), and the source CTA
 *           button's background / text color / radius / padding / weight are copied to
 *           the header button (header.cta.style) — a pill button's absurd reported
 *           radius (e.g. 3.35e7px) is clamped to 9999px. The nav keeps rendering the
 *           live WordPress menu assigned to the header location. Captured from
 *           computed styles; both the PHP from_capture mapper and the design-capture
 *           tool emit the new header.logo / header.cta.style.
 * 2.10.45 - Site Converter: the Theme generator now accepts a raw design-capture
 *           directly (the "capture → generate" path). The capture tool
 *           (tools/design-capture) renders a source site and writes a
 *           design-capture.json; the generator auto-detects that payload and maps it
 *           to a design-config (FW_Site_Converter_Theme_Generator::from_capture) —
 *           pulling the heading/body fonts (incl. the source's own Google Fonts URL,
 *           skipping icon fonts), the palette (foreground/--primary accent/background
 *           and footer colors), header position (sticky) and the CTA (label + a
 *           de-branded, origin-stripped href). Stylings only: the logo/brand stay the
 *           site's own. The capture tool also emits a ready design-config.json so the
 *           pipeline is one pass; both files feed the "Generate theme" tool.
 * 2.10.44 - Site Converter: new header/footer Theme generator. The Convert page
 *           (Unyson+ → Convert) can now turn a "design config" (the chrome half of
 *           a site capture — header layout/style, CTA, fonts, colors, footer,
 *           carried CSS) into a real WordPress theme that reproduces the source
 *           site's header and footer DESIGN — never its content (the logo stays the
 *           site's own custom_logo / Site Title; the footer brand is the Site Title).
 *           The user picks the conversion target up front: "Unyson+ Theme & a Child
 *           Theme" (a lightweight child of unysonplus-theme — four overridden files)
 *           or a "Standalone WordPress theme" (a self-contained copy of the theme
 *           tree, de-parented, with the chrome overlaid). Both still run on the
 *           Unyson+ plugin + page builder. Output installs straight into
 *           wp-content/themes or downloads as a .zip. Implemented in the
 *           site-converter extension (FW_Site_Converter_Theme_Generator); the
 *           generated chrome CSS is scoped body:not(.wp-admin) so the asset
 *           optimizer can't bleed it into wp-admin.
 * 2.10.43 - Extended the `fw:backend:enqueue-options-on-frontend` opt-in (2.10.42)
 *           to the per-option-type and per-container static enqueues. Both
 *           FW_Option_Type::enqueue_static() and FW_Container_Type::enqueue_static()
 *           had their own admin_enqueue_scripts guard that the 2.10.42 change (which
 *           only touched the backend component) didn't cover, so on a front-end
 *           editor the base options runtime loaded but every option type's own JS/CSS
 *           (e.g. the wp-editor TinyMCE init, color pickers) silently did not — their
 *           `fw:options:init` handlers were never registered. Both guards now also
 *           pass when the filter returns true during wp_enqueue_scripts. Default
 *           false; wp-admin unchanged.
 * 2.10.42 - New `fw:backend:enqueue-options-on-frontend` filter lets a single
 *           front-end request opt into loading the backend options-editing runtime
 *           (fw.OptionsModal + every option-type's JS/CSS) on the site itself,
 *           instead of wp-admin only. The backend component's register_static(),
 *           enqueue_options_static(), render_options() and render_option() guards
 *           now also pass when this filter returns true during wp_enqueue_scripts,
 *           so consumers reuse the framework's own registration (always matching the
 *           installed version) rather than hand-duplicating every handle. Added for
 *           the Live Page Editor extension, which renders option modals on the live
 *           page; default false, so wp-admin behaviour is unchanged.
 * 2.10.35 - Extended the preset Duplicate action (2.10.34) to border presets and table
 *           presets, and added an opt-in Duplicate control to the generic addable-box
 *           option type (set `box-duplicate => true`): it clones a box as a new entry
 *           (fresh increment index) carrying its live values, re-pointing input names
 *           by prefix and ids by the per-box index. Shortcode Settings enable it on the
 *           Color, Font Size, Spacing and Gap preset lists, so every preset manager now
 *           has a one-click duplicate.
 * 2.10.34 - Button presets gain a Duplicate action: a duplicate icon in each preset's
 *           header clones it as a NEW preset (a fresh unique index, so it saves
 *           separately) carrying all its current values — name, per-state colors, font,
 *           transition and custom CSS. Implemented by syncing live form values into the
 *           DOM before cloning, then re-pointing the box index in every name / id / for.
 *           This is the reusable pattern the other preset managers (color / border /
 *           table / font-size / spacing) will follow.
 * 2.10.32 - Registered the Site Converter extension in the extension manager's
 *           available-extensions registry (with its GitHub download source). It now
 *           shows the Remove (trash) action when deactivated and updates through the
 *           GitHub auto-updater — matching Asset Optimizer — instead of needing a
 *           manual plugin re-upload.
 * 2.10.31 - New `column-split` option type: a draggable two-pane split bar — drag the
 *           divider to set how a row is shared between a LEFT and RIGHT pane, each
 *           labelled with a dashicon/image + text (e.g. "Image | Content"). It stores a
 *           single integer (the left pane's column span out of `denominator`, default
 *           12), so it drop-in replaces a column-count slider with NO value migration.
 *           Config: value / denominator / min / max / show_fraction / panes
 *           ([left,right] each {label,icon}). Reusable for any two-up split; first used
 *           by Image Content's "Image / Content Split". Assets ship un-minified (kept
 *           out of build-manifest), so there is no `.min` sibling to maintain.
 * 2.10.29 - Build fix: rebuilt the minified `.min.js` siblings for the slider and
 *           dynamic-content option types. Production serves the `.min` (via
 *           build-manifest.php + fw_get_framework_asset_uri() when SCRIPT_DEBUG is
 *           off), so JS changes are inert on live sites until the `.min` is rebuilt —
 *           the slider fraction labels (2.10.28) and the dynamic-content select-type
 *           params for the permalink picker (2.10.27) only edited the un-minified
 *           source, so they did not actually run until now.
 * 2.10.28 - Slider option type gains an optional `fw_fraction_of` property: when set,
 *           the slider DISPLAYS its value as the lowest-form fraction of value/N (e.g.
 *           6 -> "1/2", 4 -> "1/3") while the stored value stays the integer — labels
 *           only, no value-shape change. Used by Image Content's "Image / Content
 *           Split" so the split reads as familiar fractions (1/2, 1/3, 1/4 …) instead
 *           of "6 / 12".
 * 2.10.27 - Dynamic Content: live link permalinks, a "Last Updated" tag, and
 *           select-type picker params. A new "Links" group registers a Permalink tag
 *           per public post type ({type}_permalink) — e.g. "Page Permalink" — each with
 *           a gear dropdown of that type's published items that resolves to a live
 *           get_permalink(). Because link fields are plain text (Dynamic Content already
 *           applies to them), dropping {{page_permalink|id=42}} into any link field keeps
 *           the URL correct when the target's slug later changes — no bespoke "link"
 *           option type needed. The dropdown is built only in admin (the frontend resolver
 *           runs no extra queries) and capped at 200 items by title (filter
 *           fw:dynamic-content:permalink_choices_limit). Added a "Last Updated" tag (WP
 *           post_modified — the latest time the post's Update button was pressed) with a
 *           date-format param. To power the dropdowns, the picker's gear form now renders
 *           select params (a param may be type=select with an ordered choices array of
 *           {value,label}); see framework/includes/dynamic-content/tags/links.php.
 * 2.10.26 - New "Site Converter" extension (Unyson+ -> Convert) — the admin home for the
 *           AI-generated-site -> WordPress importer (roadmap #2 of the conversion
 *           initiative). This first release ships the Media tool: fetch a source site's
 *           images into the Media Library, either by scanning a page URL (collects every
 *           img/srcset/CSS-url reference) or from a pasted URL list. Imports are de-duped by
 *           source URL (recorded as the `_unysonplus_source_url` postmeta), so re-running is
 *           safe and images referenced on several pages reuse one attachment. The reusable
 *           engine (FW_Site_Converter_Media: sideload / import_urls / scan_html / absolutize
 *           / rewrite) is static so a future "Convert bundle" importer and WP-CLI can share
 *           it. Presets import, menu import, and the one-shot bundle are the next slices.
 * 2.10.13 - Section family overhaul. (1) The Bleed Layout was extracted from the
 *           standard Section into its own "Bleed Section" element (a section-like
 *           shortcode that holds rows/columns; its content-side background is a
 *           full background-pro control, the image side bleeds to the viewport
 *           edge). The standard Section no longer carries the Bleed tab/markup.
 *           (2) The standard Section gains Min Height (Auto / 40 / 60 / 80 / 100vh)
 *           + Content Vertical Align, so it can do full-screen "hero" sections.
 *           (3) The "Hero Section" element was removed — the upgraded Section
 *           (background-pro image with Fixed = parallax, color/gradient/video,
 *           min-height + vertical-align) fully supersedes it. (4) Masonry Section's
 *           Background Color was upgraded to the full background-pro control.
 *           A shared emitter (sc_bg_pro_style / sc_bg_pro_video_attr in
 *           shortcode-styling-helper.php) backs the background-pro CSS across
 *           Section / Masonry / Bleed. (5) The image upload control now previews
 *           the FULL image (aspect-preserved 'large' size) filling the option
 *           container instead of a cropped 50x50 square, with a new
 *           `thumb_max_width` option attribute to cap it.
 *
 * 2.10.12 - Section background is now a single "Background" control (the
 *           background-pro option type) on the Layout tab: color, gradient,
 *           image (with position / size / repeat / attachment — Fixed gives a
 *           parallax effect) and looping video layers that stack as CSS (image
 *           over gradient over color) alongside the existing Formstone video
 *           player. It replaces the old separate Background Color / Image /
 *           Video fields and the Styling-tab preset Background Color. Existing
 *           sections are migrated automatically and losslessly: a shared mapper
 *           (section/includes/migration.php) synthesizes a background-pro value
 *           from the legacy atts, so old sections show their background
 *           pre-filled in the editor and render identically until re-saved (the
 *           stored legacy atts are left untouched). background-pro's
 *           _enqueue_static now also loads its gradient / upload / oembed /
 *           multi-inline child assets (plus wp_enqueue_media) and force-enqueues
 *           on post-edit screens, so the control is fully functional inside
 *           shortcode modals. Note: a migrated palette-preset colour becomes a
 *           static hex (it no longer tracks live palette changes). Hero and
 *           Masonry sections and the Section bleed layout are unchanged.
 *
 * 2.10.1 - Per-device spacing overrides + compact Margin/Padding control. The
 *          spacing option type gains a Phone / Tablet / Desktop switcher (synced
 *          to the page builder's global device toggle) so margin and padding can
 *          differ per breakpoint. The cascade is mobile-first and Bootstrap-
 *          native: the existing base value applies at all widths (values saved
 *          before this release are unchanged), while the Tablet (>= 768px) and
 *          Desktop (>= 992px) layers store breakpoint-infixed utility classes
 *          (m-md-3, pt-lg-2) now emitted by css-tokens.php inside min-width
 *          @media blocks. The control's tall plus-cross layout is replaced by a
 *          compact inline row per section with a link toggle (one "All" value vs
 *          four per-side values). A reusable fw-device-tabs component
 *          (framework/includes/device-tabs.php + framework/static/js/fw-device-
 *          tabs.js) backs the switcher so typography / background controls can
 *          adopt per-device editing later.
 *
 * 2.9.92 - New asset build pipeline (build/). A small Node toolchain (esbuild +
 *          PostCSS/autoprefixer/cssnano, run via `npm run build`) autoprefixes
 *          and minifies the core backend stylesheets, writing *.min.css siblings
 *          next to the readable source. New public helper
 *          fw_get_framework_asset_uri( $rel_path ) serves the .min build when it
 *          exists and SCRIPT_DEBUG is off, else falls back to the unminified
 *          source — so the plugin works with or without a build, and a missing
 *          .min never 404s. Wired for fw.css / backend-options.css /
 *          option-types.css (~20% smaller, and autoprefixer finishes the vendor-
 *          prefix normalization in the output). build/node_modules is dev-only
 *          and must be excluded from the uploaded zip (see build/README.md).
 *
 * 2.9.84 - New "Header & Footer Builder" extension. Adds two private, page-builder-
 *          authored post types (Header Preset / Footer Preset) modeled on the
 *          Snippets extension: each preset is built with the visual builder and
 *          rendered (auto-section-stripped) via fw_ext_hfbuilder_render() into the
 *          theme's <header>/<footer>. A header preset also carries a Type
 *          (standard-top / sidebar / off-canvas / fullscreen-overlay / mega) and a
 *          scroll Behavior, emitted as wrapper classes + data-attrs for the theme's
 *          CSS/JS. The builder palette on the preset edit screens is trimmed (via
 *          the fw_ext_shortcodes_disable_shortcodes filter, scoped to those CPTs)
 *          so header/footer-irrelevant elements (accordion, tabs, posts grid, …)
 *          are hidden; the list is filterable (fw_ext_hfbuilder_disabled_elements).
 *          Pairs with the new Header/Footer Elements shortcodes (2.9.83).
 *
 * 2.9.75 - Plugin version sync for the Breadcrumbs extension upgrade (1.0.18):
 *          schema.org BreadcrumbList structured data (Microdata / JSON-LD),
 *          new presentation + behavior options, a [breadcrumbs] shortcode, and
 *          an arguments array for fw_ext_breadcrumbs(). See the breadcrumbs
 *          extension manifest for details.
 *
 * 2.9.53 - Custom Fields: group-level Description (rendered as a note atop the
 *          meta box) and Display title (overrides the meta box heading); a
 *          per-group "Show in REST API" toggle that exposes the group's field
 *          values under `unysonplus_fields` on the targeted post types; and
 *          Import / Export of all field groups as JSON (Tools section — export
 *          downloads a file, import appends or replaces). Conditional logic and
 *          label/instruction placement are intentionally deferred (no native
 *          show_if in this fork; the former needs a dedicated JS engine).
 *
 * 2.9.52 - Custom Fields: new "Repeater" field type. Sub-fields are defined with
 *          a simple "name | Label | type" line list (types: text, textarea,
 *          wysiwyg, number, url, email, image, file, gallery, color, date,
 *          switch, checkbox). On the edit screen the repeater renders as an
 *          inline addable-box of rows; the saved value is an array of rows
 *          (each keyed by sub-field name), read with fw_get_field() and looped.
 *
 * 2.9.51 - Custom Fields: optional location refinements per group. Beyond the
 *          "Show on post types" target, a group can also narrow by "Page
 *          templates" and/or "Post statuses" — evaluated against the post being
 *          edited, so the group (and its hide-on-screen rules) only apply when
 *          the post matches. Empty refinements always match.
 *
 * 2.9.50 - Custom Fields: per-group "Hide on screen" setting. Checkboxes for
 *          Excerpt, Discussion, Comments, Revisions, Slug, Author, Format, Page
 *          Attributes, Featured Image, Categories, Tags and Send Trackbacks;
 *          when an active group targets a post type, the chosen core meta boxes
 *          are removed from that edit screen (late `add_meta_boxes` hook +
 *          remove_meta_box).
 *
 * 2.9.49 - Custom Fields: added width-variant text/select field types
 *          (medium-width text, short-width text, short-width select) and two
 *          field-group settings — an "Active" toggle (inactive groups are
 *          skipped, default on) and an "Order" number (groups with a lower
 *          number render first when several apply to the same post type). Each
 *          field type now also carries a per-field "Dynamic Content" checkbox
 *          (on by default) for the types that support it.
 *
 * 2.9.44 - Custom Fields extension is now functional (was a scaffold). The
 *          admin page (Unyson+ -> Custom Fields) is an addable-popup of Field
 *          Groups; each group has a title, a "show on post types" multi-select,
 *          a meta-box position, and an inline addable-box of fields. Each field
 *          has a label, a name (its meta key), a type from a curated list (text,
 *          textarea, WYSIWYG, number, url, email, image, file, gallery, select,
 *          radio, checkbox, checkboxes, switch, color, date), optional choices
 *          and instructions. On the fw_post_options filter each matching group
 *          becomes a `box`, so the existing meta-box engine renders the fields
 *          and saves to post meta. Read values with the new fw_get_field( $name
 *          [, $post_id [, $default ]] ) helper. Stored in the extension settings
 *          store under `field_groups`.
 *
 * 2.9.40 - New `medium-text` option type. A text input sized between
 *          `short-text` (~100px) and the full-width `text` — roughly half the
 *          regular width with a ~300px minimum (about 3x short-text). Useful for
 *          fields like labels that are cramped in short-text but don't need the
 *          whole column. Implemented as a FW_Option_Type_Text subclass that adds
 *          a `.fw-option-width-medium` wrapper class; registered in hooks.php and
 *          the option-types autoloader alongside the other simple types.
 *
 * 2.9.35 - New bundled extensions: "Post Types" and "Custom Fields", surfaced
 *          under the Unyson+ menu in the order Post Types, Custom Fields,
 *          Shortcodes, Component Presets. Post Types is a no-code custom post
 *          type creator: an admin page (Unyson+ -> Post Types) renders an
 *          addable-popup of definitions (singular/plural labels, key, supports,
 *          public, has_archive, hierarchical, REST, menu icon/position), stored
 *          in the extension settings store and registered via register_post_type()
 *          on `init`, with a deferred flush_rewrite_rules() after edits and an
 *          fw_ext_post_types_args filter. It also anchors the Unyson+ submenu
 *          order (admin_menu priority 999) via the fw_unysonplus_admin_submenu_order
 *          filter, because WordPress' position-key ordering is load-order
 *          dependent across independent extensions. Custom Fields ships as a
 *          scaffold for now (menu slot + planning page); the ACF-style Field
 *          Group builder that injects fields through the existing fw_post_options
 *          meta-box engine lands next. Both extensions must be activated under
 *          Unyson+ -> Extensions.
 *
 * 2.9.34 - Page Builder Settings styling fields are now OPT-OUT (unchecked by
 *          default, on by default): renamed `enqueue_bootstrap` → `disable_bootstrap`
 *          ("Dequeue Bootstrap 5 CSS") and the 2.9.31 `styling_presets` →
 *          `disable_styling_presets` ("Disable Styling Presets"). Reads inverted in
 *          bootstrap.php and unysonplus_styling_presets_enabled() (default false =
 *          enabled). Pre-launch, no migration.
 *
 * 2.9.31 - New "Styling Presets" master switch (Page Builder settings, beside
 *          "Bootstrap 5 Stylesheet"), default ON. It governs the whole styling
 *          layer as one coherent unit so it can be turned off for a bare,
 *          structure-only page builder — for developers who bring their own theme
 *          CSS and style via each element's CSS ID / Class (Advanced tab). When
 *          OFF: presets.css stops enqueuing (front end + admin + inline fallback);
 *          the per-shortcode Styling tab and the Button / Border / Table preset
 *          pickers are stripped from every shortcode via one central
 *          fw_shortcode_get_options filter; and the Component Presets editor page
 *          is hidden. The Animation tab is intentionally NOT affected — its
 *          Animate.css is conditionally enqueued (loads only when an element
 *          animates), so it's already zero-cost when ignored. Read via
 *          unysonplus_styling_presets_enabled() (page-builder ext setting
 *          `styling_presets`, default true). Note: bare mode unstyles preset-based
 *          classes and the Unyson+ theme depends on these tokens, so it's meant
 *          for non-Unyson themes (shortcodes 1.5.72).
 *
 * 2.9.18 - Discoverability: added a dedicated "Component Presets" item under the
 *          Unyson+ menu that opens the preset editor (Colors / Typography /
 *          Spacing / Buttons / Borders / Tables) directly. Previously the editor
 *          (the Shortcodes extension Settings form from 2.9.17) was only reachable
 *          by URL — the extension card's "Settings" link is intentionally pointed
 *          at the enable/disable page, so there was no menu path to the presets
 *          (shortcodes 1.5.60).
 *
 * 2.9.17 - Shortcode preset settings are now PLUGIN-owned and theme-independent.
 *          The preset libraries (Color Presets, Typography/font-sizes, Spacing,
 *          Gap, Button Presets, Button Sizes, Hover Animations, Border Presets,
 *          Table Presets) used to be defined by the Unyson+ theme and stored
 *          theme-scoped (fw_theme_settings_options:{theme}), with a stale
 *          duplicate fallback schema injected into Theme Settings on other themes
 *          (its old addable-box button template caused the
 *          "[Template Error] normal_text_color is not defined" under non-Unyson+
 *          themes). They now live in ONE place: the Shortcodes extension Settings
 *          form (framework/extensions/shortcodes/settings-options.php, schema in
 *          includes/components-options.php), rendered by Unyson core and stored in
 *          the theme-independent fw_ext_settings_options:shortcodes store. The
 *          getters in framework/includes/presets.php read via a new
 *          unysonplus_preset_store_get() seam, so shortcode styling (and the
 *          css-tokens.php pipeline) works identically under ANY active theme.
 *          The stale Theme-Settings injection (shortcode-options/) was removed and
 *          help-text links now point at Unyson+ → Extensions → Shortcodes →
 *          Settings. No data migration (pre-launch). Theme side: the preset option
 *          fragments + the Components tab were removed; the theme keeps its own
 *          base typography/layout and consumes presets via the plugin getters
 *          (shortcodes 1.5.59, theme 2.1.80).
 *
 * 2.9.16 - Table Presets — a third reusable component-preset library, mirroring
 *          Button Presets and Border Presets. A new `table-presets` option type
 *          (Theme Settings → Components → Tables) lets you build named table looks
 *          with a live mini-table preview; each produces a `.tbl-{name}` class. A
 *          preset carries SECTION skins (Header, Body, Striped, Row Hover, Footer,
 *          Caption) plus shared structure (cell padding, grid lines, outer frame,
 *          corner radius, shadow, cell font size), a transition, and a
 *          {{SELECTOR}} Custom CSS field; colors reference your Color Presets or a
 *          custom value. Pick one on a Table via the new `table-style-picker`
 *          field (Table Options → Table Preset), and optionally stack a Border
 *          Preset around it via the new Frame field (the table is wrapped in a
 *          `.colb-{slug}` box, so the two never conflict). Five built-ins ship
 *          (Clean Lines, Bordered Grid, Minimal, Striped, Dark Header) via
 *          framework/includes/presets.php; css-tokens.php emits the `.tbl-{slug}`
 *          rules into the cached presets stylesheet (schema bumped 9 → 10).
 *
 *          Reorg: Theme Settings gained a top-level "Components" tab and the
 *          existing Buttons + Borders preset panels moved there (next to Tables).
 *          Pure relocation — option keys (button_colors, button_sizes,
 *          button_animations, border_presets, table_presets) are unchanged, so
 *          saved presets are preserved (shortcodes 1.5.58, theme 2.1.79).
 *
 * 2.9.13 - Table shortcode rebuild (part 2 of 2): the tabular editor and front
 *          end gain the data-entry + presentation features. EDITOR: Import a table
 *          three ways — paste an HTML / Word / Google-Docs table (parsed, keeping
 *          bold/italic/links via an inline allowlist), upload a .csv (delimiter
 *          auto-detected), or paste a range straight from Excel / Sheets onto the
 *          grid (TSV expands cells in place). Export the table back out as CSV
 *          (download) or copy to clipboard (TSV). Cells can be merged / unmerged
 *          (Shift+click a range → Merge) with colspan/rowspan, and the editor keeps
 *          merges self-consistent through row/column edits. FRONT END: views/
 *          tabular.php is a full rewrite — real <thead> (N header rows) / <tbody> /
 *          <tfoot> (N footer rows), per-column alignment + width (<colgroup>), and
 *          colspan/rowspan output. A new "Table Options" tab adds display toggles
 *          (zebra / hover / bordered / compact / sticky header / caption + position)
 *          and visitor features (sorting, search/filter, pagination + rows-per-page,
 *          length selector, info line). The visitor features are powered by a small
 *          dependency-free enhancer (static/js/datatable.js) enqueued only when a
 *          table opts in and has no merged cells — no DataTables.net library is
 *          bundled (shortcodes 1.5.55).
 *
 * 2.9.12 - Table shortcode rebuild (part 1 of 2): the "tabular data" mode gets a
 *          brand-new spreadsheet editor, replacing the old cell-by-cell grid. It is
 *          a real <table> with inline-editable cells, a toolbar, drag-to-reorder
 *          rows, per-row/per-column popover menus (insert / duplicate / move / delete),
 *          per-column alignment, and Header-rows / Footer-rows counters. The editor is
 *          JSON-backed (a single hidden field) instead of one rendered option per cell,
 *          which is the groundwork for the upcoming HTML/Word + CSV import, Excel-paste,
 *          export, and DataTables (sort / search / paginate) features. Pricing-table
 *          mode is untouched (its legacy grid still embeds button / switch / pricing
 *          rows and serializes exactly as before), and tables saved previously keep
 *          working — FW_Option_Type_Table::get_value_from_json() reads the same
 *          {cols, rows, content} db shape and only adds optional align / colspan /
 *          rowspan / header-footer keys. Cell HTML is sanitized server-side with
 *          wp_kses (a safe inline allowlist) on save (shortcodes 1.5.54).
 * 2.9.5  - New `border-style-picker` option type: a popover-style dropdown that
 *          previews each Border Preset as a real bordered box next to its name
 *          (the .colb-{slug} CSS, already loaded in admin, paints itself). Mirrors
 *          the button-style-picker. The column's Styling → Border Preset field now
 *          uses it instead of a plain <select> (shortcodes 1.5.46). Saved value is
 *          unchanged (the .colb-{name} class), so rendering is unaffected.
 *
 * 2.9.0  - Border Presets: the per-preset Padding field is now the full `spacing`
 *          control (mode 'padding') — per-side (all / top / right / bottom / left)
 *          off your Spacing scale, for maximum customization, instead of a single
 *          all-sides value. css-tokens resolves each saved class (p-4 / pt-2 …) to a
 *          length via the spacing scale and still emits it WITHOUT !important, so the
 *          column's own Margin & Padding overrides it when set.
 *
 * 2.8.99 - Border Presets: each preset now also carries a Padding field, so a
 *          "card" preset isn't cramped out of the box (the four built-ins ship with
 *          sensible padding). It's emitted WITHOUT !important, so the column's own
 *          Margin & Padding (Styling tab) overrides the preset's padding whenever
 *          set — preset padding is the fallback, the column wins.
 *
 * 2.8.98 - New "Border Presets" feature for columns (mirrors Button Presets). A new
 *          `border-presets` option type (Theme Settings → General → Borders) lets you
 *          build reusable column "card" border styles — border (sides/style/width/
 *          color), corner radius and box-shadow, each with Default + Hover states and
 *          a {{SELECTOR}} Custom CSS field — with a live preview. Predefined presets
 *          (Card, Outline, Soft Shadow, Hover Lift) ship in framework/includes/
 *          presets.php; saved presets emit `.colb-{name}` + `.colb-{name}:hover` rules
 *          via css-tokens.php (folded into the cached presets stylesheet). Columns pick
 *          one in Styling → Border Preset (shortcodes 1.5.44 + theme 2.1.77).
 *
 * 2.8.97 - Popover option type: fixed the big gap before the help "?" icon — the
 *          input cell was full-width (width-type 'full') so the icon floated to the
 *          far right while the trigger was only 280px; it's now 'auto' (cell shrinks
 *          to the trigger) with a definite 260px trigger width. Plus column Mobile
 *          Order extended to 1–12 and Mobile Order / Position made short-selects
 *          (shortcodes 1.5.43, builder 1.2.48).
 *
 * 2.8.79 - Device preview toggle (Desktop / Tablet / Phone) for the page builder
 *          (see page-builder 1.6.19 + shortcodes 1.5.33): re-previews the canvas at
 *          each breakpoint so responsive column widths/offsets and masonry column
 *          counts are visible while editing. Plugin version bumped for the bundled-
 *          extension change.
 *
 * 2.8.75 - New "Masonry Section" Layout Element (see shortcodes 1.5.29 +
 *          page-builder 1.6.18): a section-like element that packs its columns
 *          into a left-to-right CSS-grid masonry so short items tuck up beside
 *          taller ones instead of leaving gaps. Plugin version bumped to ship the
 *          bundled-extension change.
 *
 * 2.8.71 - Plugin version sync for recent extension work + first page-builder
 *          modernization step. The editor canvas now lays out column rows with real
 *          flexbox (equal-height columns, clean wrapping) to match the flexbox
 *          frontend, gated by the existing Bootstrap-3 Legacy Mode setting — see
 *          page-builder 1.6.14. Also folds in the recent Column responsive layout /
 *          picker work (shortcodes 1.5.21–1.5.28). Going forward, the plugin version
 *          is bumped whenever a bundled extension changes, so it no longer lags behind.
 *
 * 2.8.70 - Popover option type: tabs. The `popover` type gains an optional `tabs`
 *          config (array of tab_key => array('label','options')) that organizes its
 *          hosted controls into Background-Pro-style tabs inside the panel. Tab
 *          grouping is visual only — all options share one name prefix, so the value
 *          stays a flat hash keyed by inner option id (ids must be unique across tabs).
 *          Single flat-option popovers keep their value passthrough; multi/tabbed ones
 *          keep a static trigger label (no single value to summarise). JS adds tab
 *          switching; CSS adds the tab bar styling.
 *
 * 2.8.66 - New `popover` option type. A reusable wrapper that collapses an inner option
 *          into a compact trigger field (a short read-only input showing the current
 *          selection); clicking it expands an in-flow panel hosting the real control —
 *          like the color picker's collapsed dropdown, but anchored inline (distinct
 *          from the modal `popup` type). With a single inner option it passes the value
 *          straight through, so it's a drop-in replacement for that option (same saved
 *          value); 2+ inner options yield a hash keyed by id (groundwork for a future
 *          tabs/array UX). The panel's inner HTML is rendered lazily into a
 *          data-options-template attribute and injected + re-`fw:options:init`'d on first
 *          open (the multi-picker trick), so heavy controls stay out of the DOM until
 *          opened. New files under framework/includes/option-types/popover/; registered
 *          in includes/hooks.php + autoload.php. First consumer: the Column element's
 *          width/offset pickers (shortcodes 1.5.21).
 *
 * 2.8.64 - Map option type: free OpenStreetMap picker fallback. When no Google Maps
 *          API key is configured, the location picker (the "Add/Edit Location" map used
 *          by the [map] shortcode and any other consumer of the `map` option type) now
 *          renders with Leaflet + OpenStreetMap instead of failing, with free Nominatim
 *          address search (geocode on Enter, reverse-geocode on pin drag) and a
 *          draggable marker. The saved value shape is identical to the Google picker
 *          (location/venue/address/city/state/country/zip + coordinates), so it is a
 *          true drop-in. When a key IS present the original Google picker is used
 *          unchanged. New file
 *          framework/includes/option-types/map/static/js/scripts-osm.js; selection logic
 *          lives in FW_Option_Type_Map::_enqueue_static(). Nominatim is called sparingly
 *          (only on Enter / field blur) to respect its ~1 req/sec usage policy. Pairs
 *          with the shortcodes extension's selectable Map Engine (shortcodes 1.5.4).
 *
 * 2.8.63 - Dynamic Content in the classic editor. The dynamic-tags picker, which until
 *          now appeared only next to Unyson option fields, is now also available on the
 *          native WordPress post editor: an "Insert Dynamic Content" button is added to
 *          the classic editor's media-buttons row (main "content" editor only — Rich
 *          Editor option fields keep their own relocated icon, no duplicate) and opens
 *          the exact same searchable popover, inserting the {{token}} into the active
 *          TinyMCE instance. To make tokens typed into the body actually work, {{tokens}}
 *          are now resolved on the frontend in post content and excerpts via new
 *          'the_content' / 'the_excerpt' filters (priority 9, before do_shortcode; gated
 *          to a literal '{{' so they no-op otherwise). New file
 *          framework/includes/dynamic-content/classic-editor.php (loaded from
 *          bootstrap.php); the classic-trigger wiring lives in the existing
 *          dynamic-content.js, reusing openPicker()/insertToken() with the editor's wrap
 *          element as a synthetic descriptor.
 *
 * 2.8.46 - Per-element Custom CSS + consolidated dynamic-CSS pipeline. Page-builder
 *          elements gain a "Custom CSS" field (Advanced tab) whose rules are scoped
 *          to the element via the `selector` keyword — so styling now travels inside
 *          the builder JSON and rides template export/import for free, rendering on
 *          every page the element appears on. A new per-page pipeline
 *          (framework/includes/dynamic-css.php) walks the builder JSON, scopes each
 *          element's CSS to its prefix-independent `.u{hash}` class, and writes one
 *          hashed `uploads/unysonplus/page-{id}-{hash}.css` (handle
 *          `unysonplus-dynamic`, inline fallback when uploads is read-only). It also
 *          folds the theme's page background + "Custom CSS (this page only)" in via
 *          the new `unysonplus_page_css` filter. The global layer (site-wide Custom
 *          CSS) folds into the existing presets file through the new
 *          `unysonplus_global_css` filter (css-tokens.php). Net result: view-source
 *          collapses from several inline <style> blocks to one global + one per-page
 *          stylesheet, both absorbed by the Asset Optimizer combiner.
 *
 * 2.8.41 - Dynamic Content. New Elementor-Pro-style "dynamic tags" capability:
 *          Text, Short Text, Textarea, and Rich Editor option fields now show a
 *          small picker icon (on by default; opt out per field with
 *          'dynamic_content' => false). Clicking it opens a searchable popover of
 *          grouped tags and inserts a token such as {{site_name}},
 *          {{current_year}}, {{post_meta|key=subtitle|fallback=N/A}}, or a
 *          WooCommerce product field. Tokens resolve to live values at render time
 *          inside the shortcode / page-builder path (filter
 *          'fw_shortcode_render_view:atts'), so the value inherits the view's
 *          existing wp_kses_post() / esc_attr() escaping. One registry is the
 *          single source of truth for both the picker and the resolver
 *          (framework/includes/dynamic-content/), and tags are registered on the
 *          'fw:dynamic-content:tags' filter — adding a provider later (ACF, Pods,
 *          Toolset) is one file, no core changes. v1 ships Core (Post / Site /
 *          Author / Date & Time) + an Unyson+ custom-field tag + WooCommerce
 *          (loaded only when WooCommerce is active). Unknown tokens are left
 *          literally (never fatal). See shortcodes 1.4.86.
 *
 * 2.8.38 - Page-Builder Templates: Import / Export. The existing Templates
 *          dropdown (next to "Sort Sections" in the page-builder header)
 *          now lets users export a saved template to a `.json` file and
 *          import a previously-exported file on another install, so
 *          templates can be shared between sites and teammates without a
 *          database export. Each of the three template kinds (Full,
 *          Sections, Columns) gets the same two affordances: a small
 *          download icon next to each saved-template row, and an
 *          "Import…" button above the saved list that opens an OS file
 *          picker. Exports wrap the saved option-row (`title` + `json` +
 *          `created`) in a small `_fw_template_export` envelope that
 *          records the kind, builder type, plugin version, and timestamp;
 *          imports validate that envelope before writing to `wp_options`
 *          and route a wrong-kind file to a clear error ("This is a
 *          Section template — open the Sections list to import it").
 *          File extension is plain `.json` so it's editable / readable.
 *          The deterministic option-key derivation (`md5($json)`) means
 *          re-importing the same file is idempotent — no duplicate rows.
 *          Implementation lives next to the existing save / load / delete
 *          AJAX handlers in each component class (the Full component is
 *          the only one that uses `check_ajax_referer`; Section / Column
 *          match their existing pattern of capability-check only). See
 *          builder ext 1.2.43, shortcodes 1.4.83.
 *
 * 2.8.26 - Drag-helper drift hunt, round 2. The user reported the 2.8.25
 *          diagnostic (disabling the three new section-sorter / section-
 *          like-factory page-builder admin assets) did NOT eliminate the
 *          drift — so those files are NOT the cause. RESTORED those enqueues
 *          in `class-fw-option-type-page-builder.php`. Then diffed every
 *          remaining drag-relevant file in CURRENT against OLD 2.7.40 and
 *          found two CSS-only additions that don't exist in OLD:
 *          (a) `builder/static/css/builder.css` — a new
 *              `.fw-option-type-builder .builder-items .builder-item
 *              .builder-item span { width: 100% }` rule;
 *          (b) `shortcodes/.../page-builder/static/css/styles.css` — new
 *              `border-radius: .25rem;` and `margin: .25rem;` declarations
 *              on `.fw-option-type-builder.fw-option-type-page-builder
 *              .builder-item-type`.
 *          Both are commented out behind TEMP diagnostic markers tagged
 *          with this version. The `.builder-item-type` margin is the prime
 *          suspect: that element is what jQuery UI clones as the drag
 *          helper, and a non-zero margin on the source shifts the cursor-
 *          to-helper offset each time the helper crosses into a connected
 *          sortable (each column's `.builder-items` is its own sortable —
 *          drift would accumulate per crossing exactly as the user
 *          describes). The `span { width: 100% }` rule is the secondary
 *          suspect because it changes the layout of nested column-item
 *          titles, which can shift items' offsets that jQuery UI sortable's
 *          intersect math reads each refresh. See builder 1.2.32,
 *          shortcodes 1.4.79, page-builder 1.6.10.
 *
 * 2.8.25 - TEMPORARY DIAGNOSTIC for the residual page-builder drag-helper
 *          drift (restored in 2.8.26 — was NOT the cause). After 2.8.24's
 *          revert of the override layer the user confirmed the drift is
 *          still present in CURRENT plugin but does NOT exist in an OLD
 *          2.7.40 copy, narrowing the regression to something added between
 *          OLD and CURRENT that is NOT in `builder.js` (the user copied
 *          OLD's builder.js in) or `initialize-builder.js` (reverted in
 *          2.8.24). The only delta in the page-builder static dir is three
 *          files I added earlier this session: `section-like-factory.js`,
 *          `section-sorter.js`, `section-sorter.css`. Their enqueues in
 *          `class-fw-option-type-page-builder.php` are commented out with
 *          TEMP markers so the user can confirm whether disabling them
 *          eliminates the drift. The PHP-side registry / base class are
 *          left in place. Restore (or replace with a real fix) next round
 *          once we know which side it's on. See shortcodes 1.4.78,
 *          page-builder 1.6.9.
 *
 * 2.8.24 - Page Builder drag helper drift — actually fixed by reverting the
 *          override layer we'd been iterating on. The user pulled down an OLD
 *          copy of unysonplus (2.7.40) and confirmed the drift bug does NOT
 *          exist there; jQuery UI's default positioning works fine in this
 *          DOM/CSS context. Copying OLD's builder.js into CURRENT didn't
 *          help either — proving the regression was in initialize-builder.js
 *          (where the thumbnail draggable lives) and in the additions to
 *          builder.js's sortable, not in the rearrange/FLIP logic. Removed:
 *          • `appendTo: '.fw-option-type-builder'` from both the draggable
 *            and the sortable
 *          • the `_fwHelperAnchor` cursor-vs-helper anchor recording in
 *            both `start` handlers
 *          • the `drag` callback (draggable) and `sort` callback (sortable)
 *            that re-pinned the helper every tick using that anchor
 *          • the anchor cleanup in both `stop` handlers
 *          The diagnostic overlay from 2.8.22 caught the actual flaw in the
 *          override (anchor drifting to `(-804, -269)` via repeated re-
 *          recording across nested-sortable start events). Rather than
 *          patch it further, dropping the entire override layer restores
 *          OLD's behavior — which works. Independently-correct
 *          improvements are KEPT: the simple→column hierarchy guard, the
 *          defensive FLIP-transform sweep at drag start, the
 *          `refreshPositions(true)` in the guard's early-return, and the
 *          `window.fwDragDebug` overlay (gated behind `_fwDragDebug`, off
 *          by default). See builder 1.2.31.
 *
 * 2.8.23 - Page Builder drag helper drift — actually fixed this time. The
 *          diagnostic overlay from 2.8.22 caught the root cause within one
 *          test drag: jQuery UI fires the SORTABLE's `start` event once per
 *          nested-sortable hand-off, not once per drag. The overlay showed
 *          `s.start: 15` for a 7-pass test (each column has its own nested
 *          sortable, and `connectToSortable` fires that sortable's
 *          `_mouseStart` the first time the cursor enters it). Our `start`
 *          handler was re-recording the cursor-vs-helper anchor on every
 *          fire — and at that moment jQuery UI has only partially
 *          initialized the sortable's offsets, so each re-record captured
 *          a slightly-wrong anchor. The overlay also showed the anchor
 *          drifting to nonsense values like `(-804, -269)` while the
 *          per-tick re-pin was correctly aligning the helper to that bad
 *          anchor — explaining the visible drift while every tick read
 *          delta ≈ 0. Fix: record the anchor only if it isn't already set,
 *          and clear it on `stop`. Each drag now uses a single anchor
 *          captured at the FIRST `start` (draggable's, or sortable's if
 *          it's an existing-item reorder). See builder 1.2.30.
 *
 * 2.8.22 - Debug-only: add a diagnostic overlay for page-builder drag-helper
 *          drift. OFF by default. Toggle by typing
 *          `window._fwDragDebug = true` in the browser console; the overlay
 *          appears in the top-right and shows real-time event counters
 *          (draggable.start/drag/stop, sortable.start/sort/stop), the
 *          cursor / helper / anchor coordinates, and the delta (cursor -
 *          anchor - helperOffset). The delta should stay at (0, 0); any
 *          non-zero value is the drift, in pixels and direction, with the
 *          overlay border / text turning amber the instant it appears so
 *          the offending tick is unambiguous. `window.fwDragDebug.reset()`
 *          zeroes the counters between drags. Set `_fwDragDebug = false`
 *          to remove the overlay (no other side-effects). See
 *          builder 1.2.29.
 *
 * 2.8.21 - Page Builder drag helper: residual drift across column crossings
 *          (visible in the user's 7-pass screenshot stack, helper moving
 *          progressively higher above the cursor) is now eliminated by
 *          treating the cursor as the sole source of truth for helper
 *          position every mousemove tick. The 2.8.19 / 2.8.20 rounds
 *          stabilized the helper's offsetParent, which knocked the drift
 *          down but couldn't reach the part coming from jQuery UI
 *          sortable's internal offset bookkeeping in nested-sortable
 *          hand-offs (each column has its own nested sortable; small
 *          recompute errors compounded per crossing). At drag start we now
 *          record where the cursor sits inside the helper, then on every
 *          `drag` (draggable) / `sort` (sortable) tick we forcibly re-set
 *          `style.left` / `style.top` so the cursor stays at that anchor.
 *          The override runs after jQuery UI's own _mouseDrag positioning,
 *          so it overwrites whatever it computed before the browser paints.
 *          See builder 1.2.28.
 *
 * 2.8.20 - Follow-up to 2.8.19: the previous fix appended the drag helper
 *          to `<body>` to stabilize its offsetParent, but that pulled the
 *          floating thumbnail outside the scoped CSS
 *          (`.fw-option-type-builder .builder-item-type { … }`) so the
 *          clone rendered without its border / box. Switch the appendTo
 *          target to `.fw-option-type-builder` instead — same stability
 *          benefit (only the inner `.builder-items-types` flips between
 *          static and fixed positioning, not the outer builder wrapper),
 *          and the helper stays inside the scoped CSS so it keeps its
 *          styling. The two companion fixes from 2.8.19 (defensive
 *          `.builder-item` transform sweep at drag start and
 *          `this.refreshPositions(true)` in the simple-only guard's
 *          early-return) are unchanged. See builder 1.2.27.
 *
 * 2.8.19 - Page Builder: the dragged element's visual helper (the floating
 *          clone that follows the cursor) no longer drifts away from the
 *          cursor across container crossings. Two contributing fixes:
 *          (1) the helper is now pinned to <body> for both the thumbnail
 *          draggable and the items sortable (`appendTo: 'body'`), so its
 *          offsetParent stays the document instead of the metabox tabs
 *          wrapper that the data-fixed-header logic flips between static
 *          and position:fixed on scroll; each previous flip shifted the
 *          helper relative to the cursor and the shifts accumulated.
 *          (2) On every drag start, all `.builder-item` elements have any
 *          residual inline `transform` / `transition` styles cleared
 *          defensively, so a previously-interrupted FLIP animation can't
 *          leave a stale visual offset that throws off
 *          getBoundingClientRect reads during the new drag. Also, the
 *          simple-only hierarchy guard's early-return now calls
 *          `this.refreshPositions(true)` to keep cached item rects in
 *          sync. See builder 1.2.26.
 *
 * 2.8.18 - Page Builder: dragging a Content/Media Elements thumbnail (e.g.
 *          Text Block) from the metabox-holder no longer makes the columns
 *          inside surrounding sections shuffle while the cursor passes over
 *          them. The simple→column hierarchy guard inside _rearrange (added
 *          1.2.21, re-scoped 1.2.24) read the dragged type only from
 *          `fw-source-item-type` stashed in `start` — which is set for
 *          existing-item reorders but skipped for thumbnail draggables. Now
 *          the guard also reads `data-builder-item-type` (the same attribute
 *          the receive handler uses) as a fallback, so the simple→column
 *          rule applies to first-drop too. Placeholder only commits when the
 *          cursor enters a column's .builder-items; while it's over section /
 *          root areas, it stays put — no column re-layout under the cursor.
 *          Layout Elements (Section/Column thumbnails) are unaffected. See
 *          builder 1.2.25.
 *
 * 2.8.17 - button-style-picker gained an `allow_none` config (default true). When
 *          false, the dropdown has no empty "— None —" row and an empty value is not
 *          accepted (falls back to the field default). Lets the Button shortcode's
 *          Style picker require a real preset; Size/other pickers keep their None /
 *          Normal row unchanged. Pairs with shortcodes 1.4.77.
 *
 * 2.8.16 - Fixed: custom hover animations had no effect (front end or admin preview)
 *          because the preset-CSS cache key (unysonplus_preset_css_hash) did not
 *          include the button_animations option — so a new/changed animation reused
 *          the existing presets-{hash}.css and the generated .btnfx-c-{slug} rules
 *          were never written. The hash now factors in the custom animations
 *          (schema bumped 6 to 7 to force one regeneration), so saving an animation
 *          produces a fresh stylesheet and the effect applies everywhere.
 *
 * 2.8.15 - Custom button hover animations: users can now add their own effects from
 *          Theme Settings to Buttons to Hover Animations (a repeatable Name + CSS
 *          editor) - no child stylesheet needed. presets.php gains the getter
 *          (unysonplus_get_custom_hover_animations, key button_animations), a slug
 *          map (id to slug, -2/-3 dedupe), and 5 seeded sample effects (Pulse Ring,
 *          Swing, Rubber Band, Squeeze, Raise and Glow) as editable references.
 *          css-tokens.php generates each into the preset stylesheet as
 *          `.btnfx-c-{slug}`: the CSS uses {{BTN}} (the button) and {{ANIM}} (a
 *          per-entry namespaced keyframes name) tokens, and is scrubbed of markup /
 *          @import / javascript: / expression() before output. Loads on the front
 *          end and in admin (rides the existing presets-*.css), so customs preview
 *          in the Hover Animation dropdown alongside the 22 built-ins. Pairs with
 *          shortcodes 1.4.71.
 *
 * 2.8.14 - New `button-hover-animation` option type: a gradient-style dropdown whose
 *          panel lists the hover effects in a 3-column grid of real buttons, each
 *          animating on hover; selecting writes the btnfx-* class. Replaces the
 *          button-style-picker reuse for the Button shortcode's Hover Animation
 *          field, which never animated: option-type instances are singletons, so the
 *          base enqueue_static() runs _enqueue_static() once per TYPE (with the first
 *          field's option). With three button-style-picker fields, the Hover field's
 *          per-field effect stylesheet was never enqueued. A dedicated type used by a
 *          single field always runs its own _enqueue_static, so it loads its `fx_css`
 *          reliably in the options modal. Registered in autoload.php + hooks.php.
 *          Also reverted the now-unused demo_hover / demo_css machinery from
 *          button-style-picker (kept its name-in-preview + uniform min-width).
 *          Pairs with shortcodes 1.4.69.
 *
 * 2.8.13 - button-style-picker rows/trigger now show the choice NAME inside the
 *          preview button itself (e.g. a Primary button labelled "Primary") instead
 *          of a fixed "Button" text with the name in a separate column — so the
 *          collapsed trigger reads the preset name, not "Button". Previews also get
 *          a uniform min-width and centered text for a tidy, aligned list. The None
 *          row reflects the choices[''] label when set (e.g. "Normal"/"None").
 *          Pairs with shortcodes 1.4.68.
 *
 * 2.8.12 - Fixed: button-style-picker hover-animation previews didn't animate in the
 *          options form because the effect CSS was only enqueued with the rendered
 *          shortcode (front end / canvas), not in the page-builder modal. Added a
 *          `demo_css` config (a stylesheet URL) that the picker now enqueues in its
 *          own _enqueue_static, so the preview effect classes load right where the
 *          options render. The Button shortcode passes its hover-fx.css URL. Pairs
 *          with shortcodes 1.4.67.
 *
 * 2.8.11 - button-style-picker gained an optional `demo_hover` mode: when set, its
 *          previews are allowed to animate and the JS plays each choice's hover
 *          effect (toggling `.is-hover` on the preview) while a row or the trigger
 *          is hovered/focused. Used by the Button shortcode's new Hover Animation
 *          picker so each option shows its motion live. Backward compatible -
 *          default off, so the Style/Size pickers still render static previews.
 *          Pairs with shortcodes 1.4.66.
 *
 * 2.8.10 - The default "Gradient" button preset now also sets a hover gradient: the
 *          hover state reverses the default (swapped stops, same 135deg) for a clear
 *          state change on hover. Because gradients cannot CSS-fade, a distinct flip
 *          reads better than a subtle shift. The $gradient default-preset helper now
 *          takes a hover gradient argument.
 *
 * 2.8.09 - Fixed: a blank Gradient V2 was auto-seeding itself to the starter
 *          (linear, 90deg, #2A7B9B to #EDDD53) instead of staying empty, so every
 *          button-preset state appeared to have a gradient by default. Cause: the
 *          panel pre-rendered the starter stop ROWS even when the value was empty;
 *          wpColorPicker/iris fired its (debounced) change callback on those during
 *          init, which ran updateStopColor to seedIfEmpty and committed the starter.
 *          Now the view renders NO stop rows and a blank preview when the value is
 *          empty (so no pickers exist to fire), an `initializing` guard blocks any
 *          init-time event from seeding (seedIfEmpty / updateStopColor are no-ops
 *          until the first paint finishes), and updateStopColor ignores no-op
 *          re-sets. The starter gradient is still one click away via "+ Add color
 *          stop" / clicking the preview / changing mode or angle (seed-on-
 *          interaction). NOTE: presets already SAVED with the bad starter keep it
 *          until cleared - clear a field with its x, or use Reset Tab Options on the
 *          Buttons tab.
 *
 * 2.8.08 - Added a default "Gradient" button preset (after Danger Outline) that
 *          showcases the new per-state Background Gradient: white text on a 135deg
 *          #667EEA to #764BA2 linear gradient, no solid bg or border. The gradient
 *          sits on the default state with hover left to inherit it (gradients cannot
 *          CSS-transition, so this avoids a hover snap). All other default presets
 *          remain gradient-free - the gradient field stays unset by default, so a
 *          freshly added preset has no gradient until one is chosen.
 *
 * 2.8.07 - Button Presets can now have a per-state Background Gradient (Theme
 *          Settings to Buttons to a preset). Each state tab (default/hover/active/
 *          focus/disabled) gains an optional Gradient V2 field; it is blank by
 *          default, so existing presets are unchanged. When set, the gradient is
 *          emitted as `background-image` LAYERED over the solid bg_color, which
 *          stays as a fallback (the emitter uses background-color, not the
 *          background shorthand, so the two coexist). Added to the option type's
 *          state_options()/state_option_rows() (parsing + asset enqueue are generic,
 *          so no extra wiring), emitted from css-tokens.php's shared $state_decls
 *          via FW_Option_Type_Gradient_V2::to_css() (so it lands on every state and
 *          on the front end, not just admin), and the in-box live preview JS was
 *          taught to read the gradient JSON and paint background-image too. Two
 *          intentional caveats: gradients do NOT fade on hover (CSS cannot
 *          transition background-image, and the preset transition is transition:all),
 *          and gradient stops are literal hex/rgba, so unlike a bg_color palette
 *          slug they do not re-color when a color preset is edited.
 *
 * 2.8.06 - Fixed: dragging a Gradient V2 preview stop marker updated the preview,
 *          the stop's position field, and the saved value, but not the read-out CSS
 *          text input — so the shown code lagged behind the gradient. The drag
 *          handler now writes the rebuilt CSS to the output field (and lastValidCSS)
 *          alongside the preview each move. It stays inline rather than calling
 *          render(), because render() rebuilds the markers and would kill the
 *          in-progress drag.
 *
 * 2.8.05 - Widened the Gradient V2 control 1.5x (min-width 320px to 480px) so the
 *          full generated gradient CSS string fits in the output field without
 *          truncation. The field grows with the container (flex), so this is the
 *          only knob needed; capped at 100% so it still fits narrow option columns.
 *
 * 2.8.04 - Gradient V2's CSS-output field is now EDITABLE: a developer can paste or
 *          type a gradient string and the editor parses it back, auto-adjusting the
 *          mode, angle, and color stops to match. This is the inverse of the
 *          existing builder, so the common "paste a basic 2-stop gradient, then
 *          tweak" flow finally works. A new JS parseGradient() handles
 *          linear/radial, both `Ndeg` and `to top|right|bottom|left` (+corner)
 *          directions, optional stop positions (auto-distributed CSS-style), and
 *          rgba() commas via a depth-aware top-level split. Any color the saved
 *          value cannot store (named like red, hsl(), 8-digit hex) is auto-resolved
 *          through the browser to rgb()/rgba(), which both the picker and the PHP
 *          sanitizer accept; valid 3/6-digit hex is preserved. Updates are live as
 *          you type (preview, markers, mode, angle) and the full stop-row list
 *          rebuilds on blur/Enter, so the color pickers are not destroyed on every
 *          keystroke. Unparseable text shows a red border and, on blur, reverts to
 *          the last valid gradient (empty text clears to no gradient). Pure
 *          addition - the hidden JSON stays the submitted value, so the saved shape
 *          and _get_value_from_input are unchanged.
 *
 * 2.8.03 - Gradient V2 now renders as a compact control: a single read-only input
 *          showing the generated CSS string (e.g. `linear-gradient(90deg, ...)`),
 *          which opens a dropdown panel holding the full editor (preview, mode,
 *          angle, stops). It is BLANK BY DEFAULT — the saved value is now an empty
 *          form (zero stops), and an empty value means "no gradient". A starter
 *          2-stop gradient is shown inside the panel for editing but is only
 *          committed to the value on first interaction (seed-on-interact), so a
 *          field left untouched stays blank. Clearing (the x on the input, or
 *          "Clear gradient" in the panel) returns it to empty. Added a canonical
 *          `FW_Option_Type_Gradient_V2::to_css($value)` static builder (returns ''
 *          when fewer than 2 stops) so consumers share one gradient-string source.
 *          Because of this, Background Pro drops its "Enable Gradient" switch: the
 *          gradient layer is on iff the gradient-v2 value compiles to a real
 *          gradient (>= 2 stops), checked via to_css(); its parser now sanitizes
 *          the sub-value through the gradient-v2 type. The initial paint no longer
 *          fires a change event, so loading a screen with a gradient field doesn't
 *          falsely mark the form dirty. Demo entries updated to show the blank
 *          default (demo.php) and a pre-set round-trip (demo-2.php) - theme 2.1.37.
 *
 * -----------------------------------------------------------------------------
 * 2.8.02 - New reusable `button-style-picker` option type: a custom dropdown
 *          whose trigger and every row render a REAL button preview (a
 *          `<span class="btn {value}">`), so picking a Button Style or Size
 *          shows the actual button instead of a plain text option. It stores the
 *          same class string a select did (e.g. `btn-primary`), so it's a
 *          drop-in — consuming views are unchanged. Works because the generated
 *          preset CSS is already enqueued in wp-admin (css-tokens.php), and the
 *          page-builder modal is an inline overlay, so the previews paint
 *          themselves with no extra admin-CSS emitter. Modeled on the compact
 *          color picker (trigger + listbox panel, hidden input, outside/Esc
 *          close, arrow-key a11y, fw:options:init). The Button shortcode's Style
 *          and Size fields now use it. Registered in autoload.php + hooks.php.
 *          Pairs with shortcodes 1.4.65.
 *
 * -----------------------------------------------------------------------------
 * 2.7.164 - Button preset CSS classes are now readable, name-based slugs instead
 *           of the opaque numeric id: a preset named "Primary" emits
 *           `.btn-primary` (and `.btn-outline-primary`), "Primary Outline" →
 *           `.btn-primary-outline`. Because these intentionally match Bootstrap's
 *           own class names and the generated rules carry !important, they
 *           override Bootstrap's button styles - the whole point of the presets.
 *           New helper unysonplus_button_preset_slug_map() (presets.php) is the
 *           single source of truth: name → lower/hyphenated slug, duplicate names
 *           get -2/-3, empty/symbol names fall back to the id. css-tokens.php
 *           (rule generation), sc_get_button_style_choices() (the Style dropdown's
 *           saved value) and the dropdown-preview emitter all consume it so the
 *           class, the saved value and the preview stay in lockstep. NOTE: not
 *           back-compatible - buttons saved before this reference the old
 *           .btn-{id} class and must have their Style re-picked. Pairs with
 *           shortcodes 1.4.64.
 *
 * -----------------------------------------------------------------------------
 * 2.7.163 - sc_needs_wrapper() fix: shortcodes that gate their wrapper on it
 *           (Text Block, Special Heading) were ALWAYS wrapping, because the
 *           Text/Background color compact-picker atts are always a non-empty
 *           array { predefined:'', custom:'' } even when nothing is picked, so
 *           the naive empty() check tripped. Now those colors run through
 *           sc_normalize_color_value() (set only if it yields a class or inline
 *           style), the remaining scalar styling keys keep the empty() test, and
 *           an Animations check was added (animation.enable === 'yes'). Result: a
 *           Text Block with no Styling/Animation/Advanced option set renders its
 *           raw editor content with NO wrapping <div>. Pairs with shortcodes 1.4.63.
 *
 * -----------------------------------------------------------------------------
 * 2.7.162 - Text Block shortcode: restored the Styling tab (Text/Background
 *           color, Font Size, Margin & Padding) that 2.7.157 wrongly removed.
 *           The intent was only to skip the wrapper when no styling is used -
 *           which the view already does via sc_needs_wrapper() (returns false
 *           when all styling/advanced atts are empty, so plain editor content
 *           renders unwrapped). No view change. Pairs with shortcodes 1.4.62.
 *
 * -----------------------------------------------------------------------------
 * 2.7.161 - Button shortcode: properly fixed icon vertical centering. The prior
 *           two attempts hinged on a `.btn:has(> i)` selector to switch the
 *           button to flex; when :has() did not apply the icon fell back to
 *           vertical-align and sat low - which is why those edits looked like
 *           they did nothing. The view now adds an explicit `has-icon` class to
 *           the button when an icon is present, and the CSS keys the flex
 *           centering off `.btn.has-icon` (icon is its own flex item, centered
 *           on the cross-axis; Dashicons reset to a 1em box that tracks
 *           font-size). Pairs with shortcodes 1.4.61.
 *
 * -----------------------------------------------------------------------------
 * 2.7.160 - Button shortcode: actually fixed the icon vertical centering. The
 *           2.7.159 attempt forced the icon to line-height:1, which shrank its
 *           line box below the label's and dropped the glyph low. Icons now
 *           inherit the button's line-height, so icon and label share an
 *           equal-height line box and their baselines coincide (icon fonts are
 *           baseline-designed like text) - clean centering across every pack.
 *           Pairs with shortcodes 1.4.60.
 *
 * -----------------------------------------------------------------------------
 * 2.7.159 - Button shortcode: fixed the slight vertical misalignment of button
 *           icons. Icon-font glyph boxes aren't centered on the text cap-height,
 *           so vertical-align:middle left them a touch low. When a button
 *           contains an icon it now lays out as an inline-flex row centered on
 *           the cross-axis, with gap for icon/label spacing (icons use
 *           line-height:1 so flex centering lands on the glyph). Pairs with
 *           shortcodes 1.4.59.
 *
 * -----------------------------------------------------------------------------
 * 2.7.158 - Button shortcode: scoped the Styling-tab spacing field to MARGIN
 *           only (mode => margin). Its padding picks emitted pt-/pb- padding
 *           classes onto the same <a> that carries the Size preset (.btn-xl), which
 *           already owns padding - the two collided. Padding now belongs solely
 *           to the Size preset; the instance controls margin (placement). The
 *           spacing option type's margin mode also resets the padding subtree on
 *           save, so re-saving an old button drops its stray p* picks. Pairs with
 *           shortcodes 1.4.58.
 *
 * -----------------------------------------------------------------------------
 * 2.7.157 - Text Block shortcode: removed its Styling tab (Text/Background color,
 *           Font Size, Margin & Padding). The block's content is authored in the
 *           WP editor, which carries its own formatting - a separate styling
 *           layer was redundant and could conflict with the editor output. The
 *           view already only wraps when a CSS ID/Class is set, so no render
 *           change was needed. Pairs with shortcodes 1.4.57.
 *
 * -----------------------------------------------------------------------------
 * 2.7.156 - Button icon + Style-dropdown fixes. (1) The button view now enqueues
 *           the icon-v2 pack CSS when an icon is used, so Linecons / Entypo /
 *           Linearicons / Typicons / Unycon render on the front end (they have no
 *           global handle, unlike Font Awesome / Dashicons - same enqueue the
 *           icon / icon-box views already do). (2) Button icons now scale with the
 *           button font-size and align on the baseline; Dashicons shipped a fixed
 *           20px box that ignored the size - the button stylesheet (now actually
 *           enqueued) resets i / i::before to inherit font-size + line-height. (3)
 *           The Button Style dropdown previews each preset again: its admin
 *           emitter read the old flat normal_*_color keys; rewritten to read the
 *           nested states.default compact values (predefined slug or custom hex),
 *           with outline/link presets previewing as colored text. Removed the
 *           dead sc-button-outline emitter branch. Pairs with shortcodes 1.4.56.
 *
 * -----------------------------------------------------------------------------
 * 2.7.155 - Default button presets: Primary is now the first preset (most-used,
 *           so it leads the Style dropdown) - only the array order changed, each
 *           preset keeps its id so saved buttons stay mapped. Added a "Link"
 *           text-button preset (Bootstrap .btn-link style): no background, no
 *           border, Primary-colored text that darkens to Indigo on hover - for
 *           tertiary / low-emphasis actions. One default; users duplicate it for
 *           other colors.
 *
 * -----------------------------------------------------------------------------
 * 2.7.154 - Button shortcode Styling tab tidied now that the Button Style preset
 *           owns colors per state. Removed the redundant Outline Style picker
 *           (outline presets already appear in the Style dropdown) and the three
 *           per-element color overrides (Link / Label / Icon Color) - icons
 *           inherit the preset text color via currentColor. Added a single
 *           Margin & Padding (spacing) field that auto-applies margin/padding
 *           utility classes to the button wrapper (same pattern as icon-box). Buttons
 *           saved with the old outline/color atts still render - those atts are
 *           simply ignored and color comes from the Style preset. Shared helpers
 *           (sc_color_field_compact / sc_extract_styling_atts) untouched - other
 *           shortcodes keep their color fields. Pairs with shortcodes 1.4.55.
 *
 * -----------------------------------------------------------------------------
 * 2.7.153 - Button width options. Size presets (Theme Settings → Buttons →
 *           Sizes) gained optional Min Width + Max Width unit-input fields,
 *           emitted as min-width / max-width on the .btn-{slug} rule by
 *           css-tokens.php (min-width keeps short-label buttons from looking
 *           tiny; max-width caps growth). The Button shortcode's binary "Full
 *           Width" switch became a "Button Width" select - Auto (fit content) /
 *           Full Width / Custom - with a Custom Width unit-input
 *           (px/%/rem/em/vw) applied as an inline width. Buttons saved before
 *           this still work: the view falls back to the legacy `block` value.
 *
 * -----------------------------------------------------------------------------
 * 2.7.152 - Button + color preset defaults refresh. Renamed the first solid
 *           button preset Default -> Secondary (bg + border = the Secondary
 *           color preset, white text); Primary now uses the Primary color preset
 *           for bg + border. Added six OUTLINE button presets (Secondary /
 *           Primary / Success / Info / Warning / Danger Outline): transparent
 *           background, text + border the same color, 2px solid border (2px reads
 *           as a deliberate outline, not a hairline), filling with the color on
 *           hover. Changed the Red color preset default from #d9534f to #dc3545
 *           (Bootstrap danger).
 *
 * -----------------------------------------------------------------------------
 * 2.7.151 - Buttons fixes + polish. (1) Fixed two errors in Theme Settings →
 *           Buttons → Sizes: the box-title template threw "[Template Error]
 *           padding is not defined" because it evaluated the unit-input
 *           composite (object) fields inside Underscore's with()-scope - the
 *           title now shows just the size name; the visual preview span is
 *           styled server-side by sc_emit_button_size_preview_saved_css(). (2)
 *           Hardened the core text / short-text option type against an array
 *           value (stale data from a key that became a composite type) - it no
 *           longer triggers "Array to string conversion" in simple.php, coercing
 *           non-scalars to ''. (3) Button Presets: gave Transition a sensible
 *           250ms default, and the whole preset header bar is now clickable to
 *           collapse/expand (drag handle + remove icon excluded).
 *
 * -----------------------------------------------------------------------------
 * 2.7.150 - Button Presets: the preset row TITLE is now the quick preview button
 *           itself (it carries the generated style + shows the name), removing
 *           the redundant separate header chip from 2.7.149. Also fixed the
 *           default button color presets, which still used the pre-tabs flat
 *           shape (normal_ / hover_ keys — and the theme copy used raw hex, which
 *           the migration turned into invalid picker values): both
 *           unysonplus_default_button_color_presets() (plugin) and
 *           unysonplus_option_button_color_defaults() (theme, now delegating to
 *           the plugin) emit the nested `states` skin shape with compact-picker
 *           { predefined: <color-preset-slug> } values, so Default/Primary/
 *           Success/Info/Warning/Danger paint correctly out of the box with
 *           sensible hover shifts; active/focus/disabled inherit default.
 *
 * -----------------------------------------------------------------------------
 * 2.7.149 - Buttons UI polish + a typography default fix. typography-v2's
 *           default letter-spacing was -1 (an odd, slightly-tightened default);
 *           changed to 0 so new typography/font fields start neutral. In the
 *           Button Presets editor: removed the stray full-width dividers between
 *           fields inside each state tab (the framework's per-option
 *           border-bottom) by suppressing it within the panels - the same effect
 *           as wrapping them in a borderless `group`, without restructuring the
 *           render. Restored a live mini preview button in each preset's header
 *           (the `.fw-bp-head-btn` chip) so the default-state look is visible
 *           even while the box is collapsed; it shares the generated `.uid` rule
 *           with the body preview and tracks the name + styling live.
 *
 * -----------------------------------------------------------------------------
 * 2.7.148 - Buttons: split the two axes cleanly so they stop overlapping -
 *           Button Presets = the SKIN (per-state colors, border color/style/
 *           width, box-shadow, font identity: family/weight/letter-spacing/
 *           style, text-transform, transition), and Sizes = the DIMENSIONS
 *           (font-size, line-height, padding Y/X, border-radius). Composed like
 *           Bootstrap: class="btn btn-primary btn-lg". Removed font-size, line-
 *           height, padding, margin and border-radius from the preset (radius
 *           now tracks size, per Bootstrap; border-width stays on the skin).
 *           Sizes font-size / padding Y+X / radius are now unit-input controls
 *           (px/em/rem, % for radius); border-width dropped from Sizes. The size
 *           preset data shape changed (padding{t,r,b,l} -> padding_y/padding_x;
 *           font_size/radius -> {value,unit}); css-tokens + the admin size-
 *           preview emitters read it via FW_Option_Type_Unit_Input::to_string
 *           with back-compat for the old string/4-side shapes, so existing DBs
 *           keep rendering. Added a remove-confirmation to button preset rows
 *           (the remove icon sits next to the collapse caret). Preset-CSS cache
 *           schema bumped to 6.
 *
 * -----------------------------------------------------------------------------
 * 2.7.147 - Button Presets polish: the live-preview button no longer stretches
 *           to the full height of the preview stage (it was a flex child picking
 *           up the stage's cross-axis stretch) - pinned with align-self:center +
 *           flex:0 0 auto. Border Width and Border Radius in each state tab now
 *           use the new `unit-input` control (px/em/rem, plus % for radius)
 *           instead of free-text, so values are picked as number + unit. The live
 *           preview JS and css-tokens generator both read the unit-input
 *           { value, unit } shape (via FW_Option_Type_Unit_Input::to_string) and
 *           still accept legacy plain-string values.
 *
 * -----------------------------------------------------------------------------
 * 2.7.146 - New reusable `unit-input` option type: a numeric field paired with a
 *           small, fully-configurable unit dropdown (defaults px / em / rem).
 *           Supply any `units` list - a sequential list or value=>label map - so
 *           it works for CSS lengths, physical measurements (inches/cm/m) or
 *           temperature (c/f). Optional `min`/`max`/`step` number attributes
 *           (step defaults to "any" for decimals). The saved value is always
 *           array{value,unit} for clean round-trips; a static helper
 *           FW_Option_Type_Unit_Input::to_string($v, $separate) compiles it -
 *           `separate=false` joins ("24px"), `separate=true` space-separates
 *           ("24 inches"). Registered in autoload.php + hooks.php. Theme demo
 *           files gained live examples for unit-input (x2), box-shadow and
 *           button-presets.
 *
 * -----------------------------------------------------------------------------
 * 2.7.145 - Button Presets + box-shadow UI polish. box-shadow (already its own
 *           reusable option type) now lays its preview out as a single 300px-wide
 *           row on top with the X/Y/blur/spread/color/inset controls beneath it.
 *           In each Button Preset state tab the fields are now grouped into tidy
 *           rows: Background Color | Text Color side by side, Border Color |
 *           Border Width on one row, Border Style | Border Radius on the next;
 *           Text transform became a short-select dropdown (was free text). Preset
 *           boxes now start collapsed, and expanding one refreshes its CodeMirror
 *           (custom CSS) + live preview so nothing renders zero-height after
 *           initialising while hidden. No saved-value shape change.
 *
 * 2.7.144 - Button Presets, take 2 - turned each preset into a polished button
 *           builder. Preset boxes are now collapsible (click the title or caret).
 *           The five interaction states became real Background-Pro-style content
 *           TABS (Default/Hover/Active/Focus/Disabled); each tab holds everything
 *           style-related for that state: Background/Text colors (compact picker),
 *           Text transform, Spacing (margin+padding), Border Color|Width and
 *           Border Style|Radius (two columns each), and a Box Shadow. The three
 *           typography text fields collapsed into one Font control (typography-v2
 *           with Script/subset + Color hidden). Transition stays a shared field;
 *           Custom CSS now uses the code-editor with a {{SELECTOR}} sample
 *           placeholder that clears on focus. Two new reusable option types back
 *           this: `box-shadow` (structured x/y/blur/spread/color/inset with a
 *           live CSS-string + shadow preview, reuses the rgba picker) and a
 *           `placeholder` config added to `code-editor`. css-tokens.php now
 *           compiles the nested per-state shape - resolving spacing utility
 *           names to lengths, typography, border, radius and box-shadow into
 *           .btn-{id} + :hover/:active/:focus/:disabled (+ .btn-outline-{id}) -
 *           and migrates pre-tab flat presets (normal_ / hover_ keys) into the
 *           new states shape on read. Registered box-shadow in autoload.php +
 *           hooks.php. CSS preset-cache schema bumped to 6.
 *
 * 2.7.143 - Button Presets: new `button-presets` option type (a specialised
 *           addable-box) powering Theme Settings → General → Buttons, replacing
 *           the old "Button Color Presets" addable-box. Each preset now has a
 *           live, auto-updating preview and a rich schema: typography, box
 *           geometry, Default/Hover/Active/Focus/Disabled colors (via the
 *           predefined-colors compact picker so a preset can reference a palette
 *           color OR a custom value), box-shadow, and a {{SELECTOR}}-aware custom
 *           CSS field. css-tokens.php was extended to emit the matching
 *           .btn-{id} / :hover / :active / :focus / :disabled / .btn-outline-{id}
 *           rules and now resolves the compact picker's {predefined,custom}
 *           shape (custom hex wins; otherwise slug→hex) while staying
 *           back-compatible with the previous slug-string values. Registered
 *           via autoload.php (require) and hooks.php (FW_Option_Type::register).
 *
 * 2.7.142 - Reset Tab Options: fixed the reset hitting the wrong tab (the open
 *           tab appeared untouched). Tab ids are NOT unique across the form - the
 *           theme reuses keys like "tab_layout" under General, Header and Footer -
 *           but the handler looked the id up globally with fw_collect_options(),
 *           which keeps the last match, so e.g. resetting General > Layout reset
 *           Footer > Layout instead. The client now sends the full open-tab path
 *           (e.g. "general_settings_container/tab_layout"), built from jQuery UI's
 *           .ui-state-active nav anchors, and _form_save() walks that path level by
 *           level - scoping each lookup to the parent's subtree - to land on the
 *           exact tab. If the open tab can't be determined the reset is refused
 *           rather than risking a wide wipe.
 *
 * 2.7.141 - Reset Tab Options: fixed the reset failing with a blank error modal
 *           after the "Resetting" popup. In _form_save() the tab lookup passed an
 *           inline assignment ($x = $this->get_options()) as the by-reference
 *           $options argument of fw_collect_options(); PHP emitted an "Only
 *           variables should be passed by reference" notice that printed into the
 *           AJAX response and corrupted the JSON, so the client treated a
 *           successful reset as an error. Now a plain variable is passed, and the
 *           container lookup also guards on the ['option']['options'] key.
 *
 * 2.7.140 - Reset Tab Options: the confirm dialog showed the tab name wrapped in
 *           &quot; instead of real quotes. The reset_tab_warning string was piped
 *           through esc_js(), which HTML-encodes " — wrong here because the text
 *           goes straight into a JS confirm(), not into markup. Now the warning
 *           (and the full-reset fallback) are emitted with wp_json_encode() as
 *           proper JS string literals, so the quotes render correctly.
 *
 * 2.7.139 - Theme Settings: split the dangerous "Reset Options" button. The
 *           header/footer button next to Save Changes now reads "Reset Tab
 *           Options" and only resets the innermost open tab to its defaults,
 *           leaving every other tab untouched — so a mis-click no longer wipes
 *           the whole configuration. A new POST flag (_fw_reset_tab_options)
 *           plus a hidden _fw_reset_tab_id field carry the active tab's
 *           container id; FW_Settings_Form::_form_save() locates that container
 *           with fw_collect_options(info_wrapper) and swaps only its option keys
 *           for the values from fw_get_options_values_from_input($sub, array()),
 *           merging over the saved blob. The change is scoped to side-tabs forms
 *           (the full-reset button still renders for tab-less forms), and the
 *           full "reset everything" action is relinquished to the theme, which
 *           now exposes it under Miscellaneous → Reset Settings (it reuses the
 *           untouched _fw_reset_options path + its existing confirm dialog).
 *
 * 2.7.138 - Icon Box: the "Icon Badge" control (Layout tab) is now a visual
 *           image-picker instead of a text dropdown — each of the seven choices
 *           shows an SVG thumbnail of the badge shape (None / Solid + Outline ×
 *           Square/Rounded/Circle) with a hover tooltip carrying the old text
 *           label. New SVGs under icon-box/static/img/badge/. The picker stores
 *           the same plain slug as the old select, so saved boxes keep their
 *           badge and the front-end view/CSS are unchanged. See shortcodes
 *           1.4.53.
 *
 * 2.7.137 - Every shortcode's Styling tab is now organized into option groups:
 *           a "Colors" group (text/background/per-element color presets + the
 *           Font Size preset) and a "Spacings" group (the Margin & Padding
 *           field; for Section, the padding + column-gap controls). Shortcodes
 *           with extra appearance fields that are neither colour nor spacing —
 *           button (style/outline/size/block/state), image-content
 *           (fit/radius/shadow), text-expander (toggle icon / initially open) —
 *           keep those in their own group alongside the Colors group. Groups
 *           are visual-only (`'type' => 'group'`); option keys stay flat in
 *           storage, so saved content and every view.php render unchanged.
 *           See shortcodes 1.4.52.
 *
 * 2.7.136 - Icon Box: renamed the "Icon Fill" feature to "Icon Badge"
 *           throughout — "fill" was misleading for the outline (ring) variants,
 *           which have no fill. Full rename: option keys (icon_fill →
 *           icon_badge, icon_fill_color → icon_badge_color), Layout/Styling tab
 *           labels + descriptions, emitted CSS modifier classes
 *           (icon-box__icon--has-fill → --has-badge, icon-box__icon--fill-* →
 *           --badge-*) and the matching selectors in the icon-box stylesheet,
 *           plus the internal view.php variable names. The seven choice values
 *           (solid-square … outline-circle) and the SVG `fill` presentation
 *           attributes in the custom-icon wp_kses allow-list were intentionally
 *           left alone. view.php carries a clearly-marked TEMP MIGRATION
 *           fallback that reads the legacy icon_fill / icon_fill_color values
 *           so icon boxes saved before the rename keep their badge shape +
 *           colour until re-saved; it is safe to delete later. See
 *           shortcodes 1.4.51.
 *
 * 2.7.135 - Icon Box shortcode gains Icon / Title / Content alignment controls
 *           (Layout tab). Each emits a Bootstrap text utility class
 *           (`text-start` / `text-center` / `text-end`); "Default" emits no
 *           class so existing boxes are untouched. Icon alignment only applies
 *           to the block layouts (Icon above title, Icon between title and
 *           content) — the inline / side layouts position the icon via flexbox.
 *           The top-title and between-title-content CSS dropped their
 *           `align-items: center` so full-width children honour the per-element
 *           text-* classes (default still centered via inherited text-align);
 *           the icon is wrapped in a full-width `.icon-box__icon-align` block
 *           (top-title) / aligned on `.icon-box__divider` (between layout) so
 *           the inline-flex icon responds to text-align. Scoped text-* fallback
 *           rules added to the icon-box stylesheet since the frontend grid CSS
 *           doesn't ship Bootstrap text utilities. See shortcodes 1.4.50.
 *
 * 2.7.134 - Fix (regression): columns could be dragged but not dropped in the
 *           page builder — not between columns, not into another section. The
 *           drag hierarchy guard in builder.js (added v2.7.81, generalized in
 *           v2.7.82) enforced `column → row`, but rows do NOT exist in the
 *           editor tree — the items-corrector synthesizes `[row]` wrappers only
 *           at shortcode-generation time, so in the editor a column's parent is
 *           the SECTION. The guard's `targetParentType === 'row'` check was
 *           therefore always false for columns, blocking every column drop.
 *           Fix: scope the guard to `simple` items only (the only type that
 *           needed it — keeps tall text-blocks from shifting sections and makes
 *           loose root simples snap into a column). Columns / sections /
 *           section-like items now drag with the framework's original freedom;
 *           their invalid drops remain rejected at `receive` via
 *           allowIncomingType / allowDestinationType. See builder 1.2.24.
 *
 * 2.7.133 - Coordinated bump with shortcodes 1.4.49: removed the
 *           `sc_get_styling_fields()` aggregator and inlined every
 *           shortcode's Styling tab (flat field list, no group wrappers),
 *           plus dropped `[special-heading]`'s wrapper Text Color. Saved
 *           values unchanged. See the shortcodes manifest for the full
 *           rationale and the per-shortcode list.
 *
 * 2.7.132 - Coordinated bump with shortcodes 1.4.48: bug fix for
 *           `[icon-box]` Icon Fill Color (Styling tab) emitting an inline
 *           `style="background-color:#…"` for preset picks instead of the
 *           themeable `bg-{slug}` utility class. See shortcodes manifest
 *           for the full explanation.
 *
 * 2.7.131 - Coordinated bump with the shortcodes extension's rollout of the
 *           `predefined-colors-color-picker-compact` option type to every
 *           remaining shortcode (see shortcodes manifest 1.4.47). No
 *           framework-side code changes — all the helper plumbing
 *           (`sc_color_field_compact`, `sc_normalize_color_value`,
 *           `sc_extract_styling_atts`) was already in place from 2.7.129
 *           and 2.7.130. This entry exists so the plugin header version
 *           stays in sync with the framework manifest while the
 *           shortcodes extension absorbs the bulk migration.
 *
 * 2.7.130 - Two changes that unblock the next shortcode (icon-box) on the
 *           compact-picker rollout.
 *           (A) New `sc_extract_styling_atts()` helper in
 *           `shortcode-styling-helper.php` — sibling of
 *           `sc_extract_styling_classes()` that returns BOTH a classes
 *           array AND an inline-styles array. Inner-element views
 *           (title, content, icon) need this so a custom-hex pick from
 *           the new compact picker actually paints the inner element,
 *           instead of being silently dropped the way the legacy
 *           extractor does. Kind ('text' | 'bg') for the style emission
 *           is inferred from the att key (any key containing `bg` gets
 *           `background: …`, everything else gets `color: …`). The
 *           legacy `sc_extract_styling_classes()` is unchanged so
 *           shortcodes that haven't migrated continue to work without
 *           any view edits.
 *           (B) `spacing` option type gains a deeper bottom padding
 *           (8px → 32px) so the trailing `desc` row no longer sits
 *           uncomfortably close to — or partially hidden behind — the
 *           page-builder shortcode modal's sticky Save/Reset footer.
 *           Symptom was the spacing field's "All Sides applies to every
 *           side at once…" description text getting clipped at the
 *           bottom of the modal when Spacing was the last field in the
 *           tab. Pure CSS bump in
 *           `framework/includes/option-types/spacing/static/css/styles.css`;
 *           no PHP changes, no behaviour change anywhere else.
 *
 * 2.7.129 - Begin rolling the shortcode Styling tab over to the new
 *           `predefined-colors-color-picker-compact` option type for
 *           Text Color / Background Color, in place of the legacy plain
 *           `<select>` produced by `sc_color_field()`. Three pieces land
 *           together so the rollout can proceed shortcode-by-shortcode:
 *           (1) New `sc_color_field_compact()` helper in
 *           `shortcode-styling-helper.php` — drop-in replacement for
 *           `sc_color_field()` with the same `kind` ('text'|'bg')
 *           semantics and the same `text-{slug}` / `bg-{slug}` saved
 *           class names. Choices are built from
 *           `unysonplus_color_preset_slug_map()` so the dropdown matches
 *           the live palette. (2) New `sc_normalize_color_value()`
 *           helper that resolves either the legacy plain-string saved
 *           value OR the new `{predefined, custom}` array shape into a
 *           class + style pair. `sc_apply_styling_classes()` (the
 *           `sc_build_wrapper_attr` filter callback) now funnels
 *           text_color / bg_color through this normaliser — preset picks
 *           still emit `class="text-red"` exactly as before; custom-color
 *           picks emit inline `style="color: …"` / `style="background: …"`
 *           appended to whatever the wrapper already carries.
 *           `sc_extract_styling_classes()` gets the same defensive
 *           treatment so view-side extractors don't WSOD when handed an
 *           array. (3) New `compact_colors` boolean on
 *           `sc_get_styling_fields()` — passing `true` swaps both
 *           Text/Background color fields to the compact picker for the
 *           shortcode opting in; default stays `false` so unmigrated
 *           shortcodes keep the legacy <select>. The compact option
 *           type itself gained a legacy-string back-compat shim in
 *           `_render()` and `_get_value_from_input()`: a saved value of
 *           `'text-red'` (string) from before the migration loads
 *           cleanly as `{predefined: 'text-red', custom: ''}` and
 *           normalises to the new array shape on next save. First
 *           consumer of the new flag: `[text-block]` shortcode.
 *
 * 2.7.128 - Renamed `framework/extensions/shortcodes/includes/shortccode-helpers.php`
 *           (double `c` — long-standing typo) to the correctly-spelled
 *           `shortcode-helpers.php`. The file defines `sc_get_option()`
 *           (and a deprecated `c_get_option()`) and is loaded by the
 *           extensions component's `include_extension_directory_all_locations()`
 *           — a `glob( '/includes/*.php' )` over the extension's
 *           directory at activation time. The glob doesn't care what
 *           individual files are named, so no `require_once` / autoload /
 *           manifest entry references the typo'd filename — verified with
 *           two repo-wide greps before renaming. Function definitions
 *           inside the file are byte-identical, so every caller of
 *           `sc_get_option()` (notably `shortcode-option-helpers.php` →
 *           `sc_option_color_palette()`, `sc_option_button_colors()`,
 *           etc.) keeps working unchanged. Pure cosmetic fix to remove
 *           a stumbling block for new contributors browsing the
 *           includes/ directory.
 *
 * 2.7.127 - Simplified the `predefined-colors-color-picker-compact` option
 *           type shipped in 2.7.126. The `display` attribute is gone —
 *           the two modes it gated (`'blocks'` swatch+neutral-label vs
 *           `'text'` colored-label-no-swatch) carried no actual
 *           information advantage over each other, and forced callers
 *           to make a per-context decision. Now there's ONE unified
 *           appearance: every option row shows both the colored swatch
 *           AND the preset's name rendered in that color. Callers that
 *           still pass `display => 'blocks'` / `'text'` have the key
 *           silently ignored — no fatal, no warning. Saved values are
 *           untouched.
 *           One UX hazard the unified design surfaces: near-white
 *           presets (White, Light Gray) become invisible when their
 *           label color matches the panel's white background. Fixed by
 *           detecting light colors at render via a new private
 *           `_color_is_light()` helper on the class (WCAG luminance,
 *           threshold 0.95 — matches the existing `sc_color_is_light()`
 *           convention from 2.7.70). Light options gain a
 *           `pccpc__option--light` class and a `data-light="1"` attr;
 *           the JS mirrors the class onto `.pccpc__trigger` when such a
 *           preset is picked or restored from saved state. CSS paints a
 *           subtle `#dbdbdb` rounded chip behind the label for the light
 *           class so the text stays legible. Cleanup: the
 *           `[data-display="text"]` selectors and the
 *           `data-display` wrapper attribute have been removed from
 *           styles.css and the class respectively. Existing wide
 *           `predefined-colors-color-picker` is untouched.
 *
 * 2.7.126 - New option type `predefined-colors-color-picker-compact` — a
 *           compact dropdown sibling of the existing wide
 *           `predefined-colors-color-picker`. Same composite intent
 *           (presets + a custom color picker, mutually-exclusive halves)
 *           but the preset half collapses to a single trigger button that
 *           opens an overlay panel of options on click, so a Styling tab
 *           with 10+ colour rows stays scannable. Two preview modes via
 *           a `display` option attribute: `'blocks'` (default — colored
 *           squares, for background contexts) or `'text'` (label rendered
 *           in the preset's color, for text-color contexts). Choices
 *           shape is richer than the wide hybrid because the new type
 *           needs three pieces per entry — the SAVED CLASS NAME, the
 *           HUMAN LABEL, and the PREVIEW COLOR — so callers pass
 *           `'class-name' => array( 'label' => '…', 'color' => '#hex' )`.
 *           Saved value is identical to the wide hybrid
 *           (`{ predefined, custom }`); the `predefined` half holds a CSS
 *           class name (e.g. `'text-red'`, `'bg-light-blue'`) that the
 *           consuming view emits VERBATIM as `class="…"`, and the
 *           `custom` half holds a hex/rgba the view emits as inline
 *           `style="color: …"` / `style="background: …"`. This output
 *           contract removes the slug-to-class mapping step that
 *           shortcode views otherwise need. Mutual exclusion mirrors the
 *           wide hybrid: picking a preset clears the custom picker;
 *           touching the custom picker clears the preset. Wired into
 *           the framework via `autoload.php` + `includes/hooks.php`
 *           alongside the existing hybrid. Additive — the wide hybrid
 *           and every existing Styling-tab `<select>` are untouched;
 *           migrating shortcodes to use the new type is a separate task.
 *
 * 2.7.125 - `[icon-box]` shortcode gains an Icon Fill option (Layout tab)
 *           and a paired Icon Fill Color picker (Styling tab). Seven
 *           variants — None plus Solid / Outline × Square / Rounded / Circle
 *           — cover the standard "icon on a coloured chip" look that
 *           features grids and tile sections need. The view resolves the
 *           picked colour preset slug to a hex via
 *           `unysonplus_color_preset_slug_map()` and emits it as an inline
 *           `background-color` (solid variants) or `border-color` + `color`
 *           (outline variants) on the `.icon-box__icon` span. The outline
 *           variant also sets `color` so a font icon or SVG with
 *           `stroke="currentColor"` reads in the same tone as the ring,
 *           rather than the default green that the icon-box's static.css
 *           sets when no Icon Color is picked. Shape geometry is shipped in
 *           the icon-box's own static.css under new `.icon-box__icon--has-
 *           fill` and `.icon-box__icon--fill-{variant}` modifier classes,
 *           so the layout works without any theme-side CSS. The Icon Fill
 *           Color picker uses the existing `sc_color_field( kind=bg )` so
 *           its dropdown options render with a coloured swatch background
 *           in the admin — matching the existing colour-picker pattern of
 *           Title / Content / Icon colours.
 *
 * 2.7.124 - Coupled the page-builder's Bootstrap-3-era "auto-split columns
 *           into separate rows" behaviour to the same setting that already
 *           controls the legacy stylesheet (Page Builder Settings →
 *           "Bootstrap 3 Legacy Mode"). Previously: dropping 8 quarter-width
 *           columns (`1/4` / `col-sm-3`) into a Section produced TWO `.fw-row`
 *           wrappers of 4 columns each — the right pattern for Bootstrap 3's
 *           floated grid, but wrong for Bootstrap 5's flex grid where
 *           `flex-wrap` handles the visual wrapping inside ONE `.fw-row` and
 *           `--bs-gutter-y` only spaces wrapped sub-rows of the same row.
 *           That mismatch is why the new Theme Settings → Default Gap Y (and
 *           per-section gap-y) wasn't taking effect on layouts with more than
 *           one row's worth of columns. The fix is a single short-circuit
 *           added to `Page_Builder_Items_Corrector_Row_Container::column_fits()`
 *           that reads `fw_get_db_ext_settings_option('page-builder',
 *           'load_bootstrap_3_legacy_css', false)` — when unchecked (the
 *           default), the fraction-split logic is skipped and all columns
 *           stay in one row. The existing static developer-only config flag
 *           `disable_columns_auto_wrap` still short-circuits first (kept for
 *           back-compat with any theme that already sets it). Going-forward
 *           only: existing posts whose page-builder data is already
 *           multi-row are not auto-migrated; the corrector only fires on
 *           save, so already-saved structures stay until the user re-edits
 *           that section.
 *
 * 2.7.123 - Follow-up to 2.7.122: the preset-CSS enqueue priority bump (1 → 20)
 *           wasn't late enough. Unyson's shortcodes extension hard-codes its
 *           own per-shortcode static enqueue at `wp_enqueue_scripts` priority
 *           30 (`framework/extensions/shortcodes/class-fw-extension-shortcodes.php`
 *           lines 58-69) so shortcode hooks can `wp_add_inline_style()`
 *           against theme handles — meaning every `fw-shortcode-{tag}-css`
 *           link was still printing AFTER `unysonplus-presets-css`. Real
 *           order observed: parent-style → plugin-extension CSS → presets →
 *           shortcode CSS. That left shortcode styles winning the cascade,
 *           so a saved preset (Default Gap, Section Variant, etc.) couldn't
 *           reliably override a shortcode's own stylesheet. Bumped to
 *           priority 35 so presets land AFTER the priority-30 shortcode
 *           enqueues but still leave a comfortable window (priority 40+)
 *           for child themes to override presets if they want. Inline
 *           fallback stays at `wp_head` priority 99 — already late enough.
 *
 * 2.7.122 - Plugin is now self-contained on Bootstrap 5 — no longer depends
 *           on the active theme shipping it. Three coordinated changes plus
 *           a couple of opportunistic cleanups:
 *           (1) Bundled `bootstrap.min.css` (5.3.3) at
 *           `framework/static/css/bootstrap.min.css` and added a new
 *           `framework/includes/bootstrap.php` that enqueues it at
 *           `wp_enqueue_scripts` priority 5. The enqueue is skipped when
 *           any other code has already registered or enqueued the
 *           `bootstrap` handle (third-party themes with their own
 *           Bootstrap build keep working), and also skipped when the user
 *           has unchecked the new "Bootstrap 5 Stylesheet" checkbox in
 *           Page Builder Settings (power users running Tailwind / custom
 *           CSS can opt out). Default state of the checkbox is on, so
 *           fresh installs and never-saved sites get Bootstrap
 *           automatically. (2) `unysonplus_enqueue_preset_css` priority
 *           bumped from 1 → 20 and the inline fallback from `wp_head`
 *           priority 2 → 99, so the generated `presets-{hash}.css` loads
 *           AFTER plugin shortcodes and the theme — Theme Settings →
 *           Default Gap (and every other preset override) now wins the
 *           cascade naturally on source order instead of having to rely on
 *           `:root` specificity boosts and `!important` declarations.
 *           (3) Stripped the `:root` prefix from every spacing utility
 *           rule (`.m-N` / `.p-N` / etc.) and from the gap site-default +
 *           per-section modifier rules. Spacing utilities keep
 *           `!important` (user-saved custom slugs need to beat any theme
 *           rule); gap rules drop it everywhere except per-row utilities
 *           (`.g-N` / `.gx-N` / `.gy-N`), which keep `!important` so they
 *           can override per-section gap modifiers that have higher
 *           specificity. Preset-CSS hash schema bumped 3 → 4. Pair with
 *           builder 1.2.23 (the `.fw-row` namespace alignment from
 *           `--fw-gutter-x/y` to `--bs-gutter-x/y`) and page-builder
 *           1.6.7 (settings-options.php gained the opt-out checkbox).
 *
 * 2.7.121 - Site-wide Default Gap rule (`:root .row, :root .fw-row`) now
 *           emits with `!important` on the `--bs-gutter-x` / `--bs-gutter-y`
 *           assignments. Specificity alone (0,2,0 vs Bootstrap's 0,1,0)
 *           should have been enough to override Bootstrap's stock 1.5rem
 *           gutter on real-world sites, but in practice we can't guarantee
 *           Bootstrap's `.row` rule isn't being re-emitted somewhere down
 *           the cascade — theme overrides, asset-optimizer concatenations,
 *           and page-builder admin previews can all reshuffle source order
 *           or even republish Bootstrap's rules with extra specificity
 *           boosts. Adding `!important` makes the override decisive
 *           regardless of load order. The per-row utility classes
 *           (`:root .g-N` / `.gx-N` / `.gy-N`) already used `!important`;
 *           per-section modifiers (`:root .section--gap-N .row`, etc.) don't
 *           need it because they win on specificity (0,3,0) against the
 *           site-default rule. Preset CSS hash schema bumped to 3 so the
 *           cached `presets-{hash}.css` file regenerates on every site.
 *
 * 2.7.120 - Added gap-scale preset machinery — a parallel system to
 *           `spacing_scale` but scoped to column-gap values (Bootstrap row
 *           gutters + CSS grid `gap`). Four new getters in
 *           `framework/includes/presets.php`:
 *           `unysonplus_default_gap_scale()` (Bootstrap 5's `$spacers`
 *           verbatim — 0, 0.25, 0.5, 1, 1.5, 3rem), `unysonplus_get_gap_scale()`
 *           (Theme Settings override → defaults, filterable via
 *           `unysonplus_gap_scale`), plus `unysonplus_get_default_gap()`,
 *           `unysonplus_get_default_gap_x()`, `unysonplus_get_default_gap_y()`
 *           for the site-wide Default Gap slug + axis overrides. The X/Y
 *           getters fall through to Default Gap when blank, so a user can
 *           set "horizontal-only" or "vertical-only" overrides without
 *           touching the other axis. `framework/includes/css-tokens.php`
 *           gained a new emit block that produces three layers of rules:
 *           (1) site-wide `:root .row, :root .fw-row` resolved to a single
 *           `{X, Y}` rule via effective-value resolution (no source-order
 *           collisions); (2) per-section modifiers
 *           `:root .section--gap-{slug} .row` (and -x-/-y- variants) used
 *           by the `[section]` shortcode's new Gap fields; (3) per-row
 *           utility classes `:root .g-{slug}` / `.gx-{slug}` / `.gy-{slug}`
 *           that override Bootstrap's stock `.g-N` utilities with our
 *           scale (same `:root` specificity-boost trick the spacing
 *           utilities use). All routed through `--bs-gutter-x` /
 *           `--bs-gutter-y` so Bootstrap's existing `.row > *` column
 *           padding rules pick them up automatically — we never touch
 *           column padding directly. The preset-CSS hash schema is
 *           bumped to 2 and now includes the gap scale + the three
 *           default-gap slugs so any change busts the file cache.
 *
 * 2.7.119 - Fix `spacing` option type silently resetting to default on every
 *           post Update. The page-builder's shortcode re-save path
 *           (`class-page-builder-simple-item.php::get_atts_after_create`)
 *           calls `fw_get_options_values_from_input( $options, array() )` —
 *           an empty input array — to re-run each option's
 *           `_get_value_from_input` on its already-saved value (so any
 *           auto-generated fields can refresh themselves, e.g. `unique`).
 *           FW relays that as `$input_value = null` for every option, with
 *           the previously-saved value pre-merged into `$option['value']`;
 *           composite option types are expected to return `$option['value']`
 *           verbatim when the input isn't an array. The spacing type was
 *           instead returning `$defaults['value']` (every slot empty), so
 *           every time the user hit Update WordPress would zero out the
 *           margin/padding picks on every shortcode in the post. Now
 *           matches the background-pro pattern: when `$input_value` isn't
 *           an array, return `$option['value']`. Picks now survive Update.
 *
 * 2.7.118 - Decouple the `spacing` option type from the shortcodes extension
 *           and the framework's preset getter so it's fully self-contained
 *           within `framework/includes/option-types/spacing/`. Previously
 *           the class called `sc_get_spacing_select_choices()` (lives in
 *           `framework/extensions/shortcodes/includes/shortcode-styling-helper.php`)
 *           and the README pointed users at `sc_styling_help_text()` —
 *           both cross-module reaches. The class now ships with its own
 *           built-in scale (Bootstrap 5's `$spacers` verbatim) and its own
 *           class-name sanitizer, generates choices internally, and exposes
 *           a single escape hatch: the `fw_option_type_spacing_scale`
 *           filter. The shortcodes extension hooks that filter to plug in
 *           `unysonplus_get_spacing_scale()` (Theme Settings → Spacing on
 *           unysonplus-theme, or plugin defaults from
 *           `framework/includes/presets.php` on any other theme) — so the
 *           previous "edit the scale in one place, see it everywhere"
 *           behaviour is preserved, but now via an explicit integration
 *           point instead of a hard-coded call out of the option-types
 *           folder. The README was rewritten to drop the
 *           `sc_styling_help_text` reference, document the default scale,
 *           and show how to override it via the filter.
 *
 * 2.7.117 - Follow-up to 2.7.116: the new composite `spacing` option type
 *           saves its value as one nested `$atts['spacing']` array, but the
 *           `[column]` shortcode was still extracting the legacy flat keys
 *           (`margin`, `margin_top`, `padding_bottom`, …) to push spacing
 *           classes onto its INNER div instead of the outer column wrapper.
 *           Those flat keys no longer exist, so column's inner div was
 *           silently losing its spacing. Added a mirror helper
 *           `sc_extract_spacing_classes( &$atts )` to shortcode-styling-helper.php
 *           that pulls the nested `spacing` att out, flattens it into a flat
 *           class list, and unsets `$atts['spacing']` so the
 *           `sc_apply_styling_classes` filter doesn't re-apply the same
 *           classes to the outer column. `[column]/views/view.php` updated
 *           to use the new helper alongside its existing
 *           `sc_extract_styling_classes()` call for `bg_color`. Other
 *           shortcodes that use `sc_get_styling_fields()` (text-block,
 *           media-image, icon-box, accordion, etc.) were already correct —
 *           they put styling-tab picks on the outer wrapper via the existing
 *           filter, which already knows about the nested shape.
 *
 * 2.7.116 - Added `spacing` composite option type at
 *           `includes/option-types/spacing/`. Replaces the legacy "10 separate
 *           short-select dropdowns inside two nested groups" UI with a single
 *           plus-cross widget: each section (Margin, Padding) has an All Sides
 *           select on top, then Top / Right / Bottom / Left arranged in a 3×3
 *           CSS grid so the position of each input matches the CSS axis it
 *           controls. Two columns side-by-side by default; stacks vertically
 *           below ~600px. A `mode` attribute (`'both'` | `'margin'` | `'padding'`)
 *           scopes the widget — picking a single mode hides the other column
 *           and force-resets its subtree to defaults on save, so a tampered
 *           POST can't smuggle values in via the hidden side. Saved value is
 *           a nested array of Bootstrap utility class names (`m-3`, `pt-2`,
 *           …); per-slot dropdown choices reuse the existing
 *           `sc_get_spacing_select_choices()` so the new widget and the legacy
 *           single-slot `sc_spacing_field()` helper share one source of truth
 *           for the live spacing scale. An empty `advanced` slot is reserved
 *           in the value tree for v2 (e.g. per-breakpoint values) — same
 *           pattern as background-pro. Ships with a per-folder `README.md`
 *           documenting the option-array spec and a copy-pasteable view-side
 *           flatten example, so third-party shortcode authors can pick the
 *           type up without reading the source. Loader entry added to
 *           `framework/bootstrap.php` right after the `background-pro` require
 *           — same eager-load pattern, since plugin-only composite types need
 *           their `FW_Option_Type::register()` call to fire before any
 *           options.php is processed and the case-sensitive autoload switch
 *           in `framework/autoload.php` wouldn't match anyway. The class is
 *           wrapped in a `class_exists` guard for safe theme overrides.
 *
 * 2.7.115 - Moved `predefined-colors` and `predefined-colors-color-picker`
 *           option types from unysonplus-theme into the plugin so any theme
 *           bundled with Unyson+ can use them, and so the `background-pro`
 *           Color tab works under generic themes without a registration gate.
 *           Both classes now live at `includes/option-types/<type>/`, are
 *           wired into the lazy class autoloader in `framework/autoload.php`,
 *           and are registered alongside the other option types in
 *           `framework/includes/hooks.php`. Each class is wrapped in a
 *           `class_exists` guard so a stale theme-side copy on a partially-
 *           upgraded deploy won't trigger a redeclare fatal. All sub-control
 *           CSS/JS enqueues inside the moved classes were rewritten from
 *           `get_template_directory_uri()` to `fw_get_framework_directory_uri()`
 *           — including the cross-dependency from
 *           predefined-colors-color-picker to predefined-colors. Also fixed
 *           a pre-existing `wp_enqueue_style` bug in the originals: the third
 *           argument was being passed the version string instead of the
 *           `$deps` array, so version cache-busting was silently disabled.
 *           Now passes `array()` as deps and the version string as the fourth
 *           argument. `background-pro` was simplified at the same time: the
 *           `file_exists()` enqueue guards and the `predefined-colors-color-
 *           picker` registration gate (with its rgba-color-picker fallback)
 *           were removed, since the dependency types are now always
 *           available. The theme-side directories and the theme's
 *           `inc/hooks.php` `require_once` lines for both types have been
 *           removed.
 *
 * 2.7.114 - `background-pro` polish pass after first real-world use. Four
 *           issues fixed: (1) the Video tab's MP4 / WebM uploaders rendered
 *           as image pickers because `upload` defaults to `images_only=true`
 *           — they now declare `images_only=false` with `files_ext` and
 *           `extra_mime_types` scoped to mp4/webm so the media modal filters
 *           to video files. (2) Added an `oembed` field "External Video URL"
 *           at the top of the Video tab. When set, sections should embed the
 *           remote video (YouTube/Vimeo/Dailymotion via WP's oEmbed) and
 *           ignore the self-hosted sources — saving server bandwidth. The
 *           value is stored under `value.video.external_url` and is sanitized
 *           with `esc_url_raw()` on save. (3) Sub-control descriptions were
 *           rendered with `wp_kses_post()`; on modern WordPress that allows
 *           `<video>` and similar media tags, which meant the Enable Video
 *           desc ("Renders a muted, looping HTML5 <video> element …")
 *           injected a real empty `<video>` element into the panel and ate
 *           vertical space. Descriptions now go through `esc_html()` so HTML
 *           tag names display literally. (4) Color tab now gates the
 *           `predefined-colors-color-picker` sub-control behind a registration
 *           check — that type ships only with unysonplus-theme, so on any
 *           other theme it would have fatalled. The fallback path renders a
 *           plain `rgba-color-picker` that writes to the same nested
 *           `color/value/custom` key, so saved values survive theme switches.
 *           Also added a sensible built-in default palette plus a new filter
 *           `fw_option_type_background_pro_color_palette` so any theme can
 *           supply its own preset colors without depending on the theme-
 *           specific `unysonplus_option_color_palette()` helper.
 *
 * 2.7.113 - Moved the `background-pro` option type from unysonplus-theme into
 *           the plugin. It originated in the theme (alongside fw-multi-inline,
 *           predefined-colors, and predefined-colors-color-picker) but is a
 *           generic, theme-agnostic control — splitting Color / Gradient /
 *           Image / Video into Avada-style sub-tabs that stack as CSS layers —
 *           so any theme bundled with Unyson+ should have access to it.
 *           The class lives at `includes/option-types/background-pro/` and is
 *           required unconditionally from bootstrap.php right after the
 *           fw-multi-inline conditional; the file is wrapped in a
 *           class_exists guard so a stale theme-side copy on a partially-
 *           upgraded deploy won't trigger a redeclare fatal. Two of the
 *           sub-controls (predefined-colors and predefined-colors-color-picker)
 *           still ship only in unysonplus-theme, so their CSS/JS enqueues
 *           remain theme-relative — but each one is now gated by file_exists()
 *           so generic themes silently skip them instead of 404ing on the
 *           asset URL. fw-multi-inline's stylesheet is now loaded from the
 *           plugin's own copy (canonical source) instead of the theme. The
 *           theme's `inc/hooks.php` loader entry for background-pro and the
 *           theme-side directory itself have been removed.
 *
 * 2.7.112 - Added `gradient-v2` option type. The legacy `gradient` only
 *           supported a two-stop HEX-only gradient with no mode, angle, or
 *           alpha control — fine for the simplest "fade A to B" use cases
 *           but inadequate for the rich gradients modern designers expect
 *           (think cssgradient.io). The v2 variant adds unlimited color
 *           stops with per-stop position, linear vs. radial mode, a 0-360°
 *           angle control with draggable knob, RGBA alpha via the existing
 *           wp-color-picker stack (reused from `rgba-color-picker` to avoid
 *           bundling a second picker library), a live preview bar with
 *           draggable stop markers, and click-to-add stop on the preview.
 *           State serializes as a single JSON hidden field
 *           (`{type, angle, stops:[{color, position}, ...]}`) for clean
 *           round-tripping. The legacy `gradient` type and its saved
 *           `{primary, secondary}` values are untouched — `gradient-v2` is
 *           opt-in via `'type' => 'gradient-v2'`. Sample entries added to
 *           the theme's `demo.php` (linear) and `demo-2.php` (radial) for
 *           visual smoke-testing.
 *
 * 2.7.111 - `[section]` shortcode Styling tab trimmed from 13 fields to 3.
 *           The generic `sc_get_styling_fields()` call (text color, bg color
 *           preset, font-size preset, all-sides margin + 4 per-side, all-sides
 *           padding + 4 per-side) was overkill for a page-level layout block —
 *           sections rarely need per-side margins, section-wide font scaling,
 *           or a section-wide text color (the Section Variant on the Layout
 *           tab already handles light/dark text). Replaced with exactly three
 *           fields under a renamed "Spacing & Style" tab: preset Background
 *           Color (`bg-{slug}` utility), Top Spacing (`pt-{n}`), Bottom Spacing
 *           (`pb-{n}`). Field keys stay as the standard `bg_color`,
 *           `padding_top`, `padding_bottom` so saved values on existing
 *           sections survive — only the removed fields' atts (text_color,
 *           font_size_preset, margin*, padding, padding_start, padding_end)
 *           become no-ops on the next save. The legacy Unyson `background_color`
 *           color-picker on the Layout tab is untouched (existing sites
 *           upgrading from stock Unyson keep their saved values) and gets a
 *           new `help` attribute clarifying its legacy role and pointing
 *           editors at the preset alternative.
 *
 * 2.7.110 - Default spacing scale extended from 6 stops (0-5) to 10 stops
 *           (0-9), adding 6: 3.5rem, 7: 4rem, 8: 4.5rem, 9: 5rem in half-rem
 *           steps for finer hero-section padding control. Every shortcode that
 *           uses `sc_spacing_field()` automatically picks up the new stops in
 *           its Margin/Padding dropdowns via `sc_get_spacing_select_choices()`
 *           reading the live scale. Theme Settings → General → Spacing also
 *           grows to 10 rows so users can override the new defaults. Sites
 *           with a saved custom scale are unaffected — their explicit override
 *           wins and the new defaults are only seen on first save / reset.
 *
 * 2.7.109 - `[section]` shortcode gains a Section Variant select at the top
 *           of the Layout tab (Default / Alt / Light / Dark). Picking a
 *           variant adds a `section--{slug}` class to the wrapper, with CSS
 *           defaults of `#f7f7f7` (alt off-white), `#ffffff` + dark text
 *           (light), and `#1a1a1a` + light text + readable blue links
 *           (dark). Each default is wrapped in a `var(--color-section-*, …)`
 *           lookup so theme authors can override the palette site-wide
 *           without touching shortcode CSS — set `--color-section-dark`,
 *           `--color-section-light-text`, etc. on `:root` in your theme.
 *           The Background Color picker still wins on top of any variant
 *           (later in the cascade, inline style attribute) so editors can
 *           pick "Dark" for the structural theme and override the bg for
 *           a one-off colour. Existing sections without a variant render
 *           exactly as before — back-compat is the `''` default value.
 *
 *           Also restructured `section/options.php` to wrap the Layout
 *           and Bleed Layout tabs in `group_*` containers (matching the
 *           Advanced tab's pattern) and switched to modern `[]` array
 *           syntax throughout. Purely cosmetic — saved instances unaffected.
 *
 * 2.7.108 - Default Color Presets gain four semantic entries at the TOP
 *           of the palette: Primary (#0d6efd), Secondary (#6c757d),
 *           Accent (#fd7e14), Muted (#adb5bd). Values are Bootstrap-derived
 *           so the names mean something familiar. Prepended, not replacing
 *           — the existing Black → Blue Gray palette continues unchanged
 *           below them. The four new slugs (`primary`, `secondary`,
 *           `accent`, `muted`) become available everywhere a Color Preset
 *           selector is used, surfaced as `text-primary` / `bg-primary` /
 *           etc. utility classes via the existing unysonplus-presets
 *           pipeline. Site owners customise these via Theme Settings →
 *           Color Presets — the framework's :root + !important rules
 *           override Bootstrap's defaults so a single change updates
 *           every shortcode using those classes.
 *
 * 2.7.107 - `[accordion]` cascade interval tightened from 500 ms to 200 ms
 *           per item. The original 0.5s offset felt sluggish for short
 *           item counts; 0.2s reads as a tight sequential reveal while
 *           still being distinctly perceptible as a cascade. Math now
 *           `base_delay + 0.2s × index` per item.
 *
 * 2.7.106 - `[accordion]` cascade fix: items were all animating at the
 *           same time instead of in sequence. Root cause was the delay
 *           mechanism — view.php was setting the `--animate-delay` CSS
 *           custom property inline on each item, but Animate.css v4
 *           only reads `var(--animate-delay)` from inside its
 *           `.animate__delay-Ns` utility classes (look for
 *           `.animate__animated.animate__delay-1s` in
 *           `framework/extensions/shortcodes/static/css/animate.min.css`).
 *           Plain `.animate__animated` does NOT pick up the variable,
 *           so the per-item delay was a no-op and every item started
 *           animating at intersection-time. Fixed by setting
 *           `animation-delay` (and `-webkit-animation-delay` for
 *           Safari) DIRECTLY in each item's inline style instead of
 *           relying on the CSS variable. Same cascade math (base +
 *           0.5s × index), now actually applied.
 *
 *           Also: removed the "Stagger Item Reveal" switch and its
 *           pure-CSS keyframe fallback (added in 2.7.99 / S). The
 *           cascade behaviour the editor wants happens automatically
 *           whenever the Animations tab is enabled; the standalone
 *           switch was redundant and added a confusing second axis.
 *           Saved instances that had `stagger_reveal=yes` simply have
 *           the att ignored — no fatal, no migration.
 *
 * 2.7.105 - `[accordion]` cascades the Animations-tab effect across items
 *           automatically. Before: picking an entry animation in the
 *           Animations tab animated the WHOLE wrapper as one block.
 *           Now: when the wrapper would have received `sc-anim-pending` +
 *           `data-sc-anim` (i.e., the Animations tab is enabled), the
 *           view captures those hooks off the wrapper and re-attaches
 *           them to each `.accordion-item` with a per-item
 *           `--animate-delay` of `(user-picked delay) + 0.5s × index`.
 *           Each item then triggers its own intersection-driven reveal
 *           via the existing `sc-animations.js`, producing a 500 ms
 *           cascade across the items. No JS changes required — the
 *           shared animations runtime already supports per-element
 *           triggers. The standalone "Stagger Item Reveal" switch
 *           (shipped 2.7.99) keeps its pure-CSS reveal behaviour but
 *           no longer fires alongside the cascade — when an Animations
 *           tab effect is in play, that cascade owns the reveal and
 *           the switch becomes a no-op. Updated the switch's editor-
 *           facing description to spell this out.
 *
 * 2.7.104 - `[column]` adds a "Full Height" switch in a new Layout tab.
 *           When enabled, the inner wrapper receives Bootstrap's `h-100`
 *           class so the styled content area stretches to the full row
 *           height — the standard equal-height-cards pattern. The class
 *           lands on the INNER wrapper (consistent with 2.7.103's routing)
 *           because Bootstrap flex columns already stretch to row height
 *           by default; the inner needs `h-100` to fill the column.
 *           When Full Height is on but no other Styling pick or Inner
 *           Wrapper Class is set, the inner div is force-created with
 *           just `h-100` so the option has something to attach to.
 *
 * 2.7.103 - `[column]` Styling-tab and custom-CSS classes now land on
 *           the INNER wrapper instead of the outer Bootstrap grid div.
 *           The outer column now carries only its `fw-col-*` width
 *           class (plus animation classes, responsive-hide, custom_attrs,
 *           and css_id which are layout-slot concerns and stay on the
 *           outer). Background, all margin presets
 *           (m/mt/me/mb/ms) and padding presets (p/pt/pe/pb/ps), plus the
 *           Advanced-tab CSS Class are now extracted via
 *           `sc_extract_styling_classes` and the user's css_class field
 *           and applied to an inner `<div>` together with the existing
 *           Inner Wrapper Class option. The inner div renders only when
 *           it has at least one class to carry — pure-layout columns
 *           with nothing styled still emit just `<div class="fw-col-12">`
 *           as before. Also reorganised the Advanced tab so Inner
 *           Wrapper Class sits directly below CSS Class inside the
 *           `group_css` block, matching the editor's mental model.
 *           Migration note for hand-written CSS: any selectors that
 *           targeted background / padding / margin directly on
 *           `.fw-col-*` will need to walk one level deeper
 *           (`.fw-col-* > div`) — but custom theme CSS on a grid column
 *           is uncommon, so the blast radius should be small.
 *
 * 2.7.102 - `[icon-box]` Styling tab cleanup. Dropped the default
 *           wrapper-level "Text Color" — per-element Title Color,
 *           Content Color, and Icon Color cover every visible text
 *           element, so the wrapper Text Color just competed with
 *           the per-element picks. Refreshed the field descriptions
 *           to drop the now-stale "Overrides the general Text Color"
 *           phrasing. Same pattern as the recent divider /
 *           call-to-action / accordion / icon cleanups.
 *
 * 2.7.101 - `[divider]` Styling tab cleanup. Dropped the default wrapper-
 *           level "Text Color" — per-element Line Color, Icon Color, and
 *           Divider Text Color cover every visible element, so the
 *           wrapper Text Color just competed with the per-element picks.
 *           Same pattern as the recent call-to-action / accordion /
 *           icon-box / icon cleanups.
 *
 * 2.7.100 - `[call-to-action]` Styling tab cleanup. Dropped the default
 *           wrapper-level "Text Color" field — the per-element Title
 *           Color and Content Color picks already cover both text
 *           elements, so the wrapper Text Color just competed with
 *           them. Also relabelled "Message Color" → "Content Color"
 *           so the Styling tab vocabulary matches the Content tab
 *           (where the body field is "Content"). The stored option
 *           key (`message_color`) is unchanged so saved instances
 *           carry over without migration; only the editor-facing
 *           label moves. Same pattern as the recent `[accordion]` /
 *           `[icon-box]` / `[icon]` cleanups.
 *
 * 2.7.99 - `[accordion]` option-additions batch — five new editor knobs:
 *          (A) Per-item "Open by Default" switch on each addable item.
 *              When ANY item carries the per-item flag, those picks fully
 *              override the shortcode-level Initially Open setting; in
 *              single-open mode (Multiple Open = No) only the FIRST flagged
 *              item wins so the cascade can't break the constraint.
 *          (B) URL Hash Deep-Linking switch (Behaviour tab, default Yes).
 *              On init, if the URL hash matches a header or panel id
 *              inside the accordion, that item is opened and scrolled
 *              into view. On user toggle, `history.replaceState` updates
 *              the hash so links stay shareable. Closing does NOT clear
 *              the hash. Single-open mode auto-closes any current open
 *              first when honouring an inbound hash.
 *          (D) "Show Expand / Collapse All" switch (Behaviour tab, default
 *              No). When on, two convenience buttons appear above the
 *              accordion that open or close every item at once. The
 *              buttons are aria-hidden so screen-reader users aren't
 *              presented with duplicate controls — the per-title path
 *              already handles a11y.
 *          (F) Title Alignment select (Layout tab) — Left (default) /
 *              Center / Right, controls flex justify-content on the
 *              title bar so the icon + number + text all shift together.
 *          (S) Stagger Item Reveal switch (Layout tab) — fades and
 *              slides each item in sequence on first paint, 500 ms apart,
 *              via a pure-CSS keyframe driven by a `--i` index custom
 *              property emitted on each `.accordion-item`. Pairs nicely
 *              with the existing Animations tab. Respects
 *              `prefers-reduced-motion` — all items appear instantly
 *              when the OS setting is on.
 *          Code-quality / a11y improvements (ARIA Accordion Pattern
 *          migration, vanilla-JS rewrite, FOUC bug fix, reduced-motion
 *          for the open/close slide, `.accordion-number` width fix)
 *          intentionally deferred to a separate pass.
 *
 *          Also dropped the default wrapper-level "Text Color" from
 *          `[icon]`'s Styling tab — the named Title Color + Icon Color
 *          fields already cover both inner elements, so a wrapper-level
 *          pick would just compete with the per-element ones. Matches
 *          the same cleanup applied to `[accordion]` and `[icon-box]`
 *          earlier.
 *
 * 2.7.98 - `[accordion]` Title Tag select added to the Layout tab.
 *          Editors can now pick the semantic heading level for every
 *          accordion item title (H2 through H6, defaulting to H3 which
 *          matches the old hardcoded value). The picked tag is whitelist-
 *          validated in view.php before being interpolated into the
 *          opening and closing tags. Use case: accordions placed inside
 *          a section whose own heading is H2 should expose item titles
 *          as H3; accordions inside a deeper card (H3) should drop to
 *          H4, etc. Keeping the title as a real heading element (rather
 *          than a div / span / p) preserves screen-reader heading
 *          navigation. Mirrors the `title_tag` UX already available on
 *          `icon-box` and `special-heading`.
 *
 * 2.7.97 - `[accordion]` Styling tab polish + icon-color fix.
 *          (1) Field labels: "Tab Title Color" → "Title Color",
 *          "Tab Content Color" → "Content Color". Stored option keys
 *          (`tab_title_color`, `tab_content_color`) are unchanged so
 *          existing saved instances are preserved — only the editor-
 *          facing strings move.
 *          (2) Dropped the default wrapper-level `text_color` AND
 *          `bg_color` from the Styling tab (a single wrapper colour
 *          would conflict with the per-element Title/Content picks and
 *          a single background behind both header and body looked wrong)
 *          and added two new background fields: `title_bg_color` (after
 *          Title Color) and `content_bg_color` (after Content Color),
 *          both using `sc_color_field( kind=bg )`. view.php applies them
 *          to the `<h3 class="accordion-title">` bar and the
 *          `<div class="accordion-content">` panel respectively.
 *          (3) Fix: `icon_closed_color` / `icon_open_color` had no
 *          visible effect on the built-in icon styles (plus-minus,
 *          plus-x, chevron, arrow) because those are drawn by CSS
 *          pseudo-elements on `.accordion-icon` using `background:
 *          currentColor` / `border-color: currentColor` — the previous
 *          implementation attached classes to state-spans that only exist
 *          in Custom mode, so the pseudo-elements never picked them up.
 *          New routing: view.php derives the color slug from the picked
 *          preset and sets `--ws-icon-closed-color` / `--ws-icon-open-color`
 *          as CSS variables on the wrapper. styles.css uses those
 *          variables as the `color` on `.accordion-icon` (closed) and
 *          `.accordion-title.ui-state-active .accordion-icon` (open),
 *          so `currentColor` in the pseudo-element rules now resolves
 *          to the picked preset. Works for every icon style; Custom-mode
 *          state spans inherit from `.accordion-icon` for free. Open
 *          color falls back to the Closed color when only the Closed
 *          pick is set.
 *
 * 2.7.96 - Fix: `[calendar]` Navigation Buttons Color (added in 2.7.90)
 *          had no visible effect. The `text-{slug}` preset class was being
 *          written onto the `.btn-group` wrapper, but `<button>` elements
 *          carry user-agent / theme color rules that don't inherit from
 *          a parent, so the cascade never reached the prev / today / next
 *          labels. Moved the class from `.btn-group` to each `<button>`
 *          directly so the rule attaches to the actual coloured element.
 *          `.btn-group` itself stays untouched.
 *
 * 2.7.95 - `[accordion]` items are now wrapped in their own
 *          `<div class="accordion-item">` and a new "Item Spacing" option
 *          (Layout tab) sets the vertical gap between them. The wrapper
 *          matches the Bootstrap 5 accordion convention and unlocks
 *          per-item styling (spacing, plus future per-item background /
 *          border / hover work) without relying on fragile adjacent-sibling
 *          CSS. Item Spacing uses `sc_spacing_field` with `prefix=mb`, so
 *          the dropdown emits a Bootstrap `mb-{slug}` class drawn from the
 *          theme's Spacing presets; the class is applied to every
 *          `.accordion-item` except the last so the final item doesn't
 *          carry a trailing margin. JS was migrated in lock-step: each of
 *          the four `.next('.accordion-content')` calls in scripts.js
 *          becomes `.closest('.accordion-item').find('.accordion-content')`,
 *          which is robust to extra DOM siblings ever appearing between
 *          title and panel. The CSS first-header rule moves from
 *          `.accordion-title:first-child` to
 *          `.accordion-item:first-child .accordion-title`. BREAKING
 *          CHANGE: any custom theme CSS that targeted the title/content
 *          adjacency with `.accordion-title + .accordion-content`
 *          (or `.accordion-content + .accordion-title`) will no longer
 *          match — rewrite those rules as descendant selectors under
 *          `.accordion-item`. README.md updated with the new structural
 *          example, the CSS-hook list, and a migration note.
 *
 * 2.7.94 - `[calendar]` Background Color now lands on the inner calendar
 *          grid (`#cal-day-box` / `.cal-week-box` / `.cal-month-box`)
 *          instead of the outer `.fw-shortcode-calendar-wrapper`. The
 *          old behaviour tinted everything including the page-header
 *          and nav button row above the grid, which read as a
 *          background slab rather than as the calendar's surface.
 *          view.php now extracts the `bg_color` styling pick via
 *          `sc_extract_styling_classes` (so the wrapper does NOT
 *          receive it) and passes the resulting `bg-{slug}` class
 *          through to scripts.js as `data-bg-class`. scripts.js applies
 *          the class to the active view's box inside `onAfterViewLoad`,
 *          which fires after every render — so the bg color survives
 *          prev/next/today navigation re-renders. Heading Color and
 *          Navigation Buttons Color (added in 2.7.90) are unchanged.
 *
 * 2.7.93 - Per-element color styling — second batch — covers five more
 *          shortcodes following the same `special-heading` pattern used
 *          by the 2.7.90 batch (`sc_get_styling_fields` `extras` +
 *          `sc_extract_styling_classes` in the view). Per shortcode:
 *            - `special-heading` : `title_color` is now an explicit field
 *                                  alongside `subtitle_color` (was: the
 *                                  default `text_color` was being routed
 *                                  to title; new behaviour keeps
 *                                  text_color on the wrapper as a base
 *                                  and uses title_color for the override).
 *            - `notification`   : `label_color`, `message_color`,
 *                                 `icon_color`. Applied across all three
 *                                 rendering paths (legacy inline, new
 *                                 inline with custom icon, stacked).
 *                                 Inline + legacy paths wrap the message
 *                                 in a `<span>` only when a message color
 *                                 is picked.
 *            - `tabs`           : `tab_title_color`, `tab_content_color`,
 *                                 applied across all addable tab items in
 *                                 both horizontal and vertical layouts.
 *            - `text-expander`  : `visible_color`, `hidden_color`,
 *                                 `btn_show_color`, `btn_hide_color`.
 *                                 Visible/hidden colors are injected into
 *                                 each parsed `<p>` token's class attr
 *                                 via a new `fw_text_expander_add_class`
 *                                 helper (handles existing class= attrs).
 *                                 Button colors are passed into the
 *                                 button-render closure. Native <details>
 *                                 mode now wraps hidden content in a
 *                                 `<div>` so the hidden color attaches.
 *                                 Existing free-form `btn_color` hex stays
 *                                 as a fallback below the per-button picks.
 *            - `testimonials`   : `title_color` (section heading) plus
 *                                 four per-card colors threaded into
 *                                 `sc_render_card` via the `$args` array
 *                                 (`quote_color_class`,
 *                                 `author_name_color_class`,
 *                                 `author_job_color_class`,
 *                                 `site_link_color_class`). Applied across
 *                                 all three layouts (grid, single,
 *                                 carousel).
 *          The wrapper-level "Text Color" stays as the general base; named
 *          picks override on their target elements. `map`, `media-image`,
 *          `media-video`, `posts`, `row`, `section`, `table`, `team-member`,
 *          `text-block`, `widget-area` are intentionally left alone.
 *
 * 2.7.92 - Hotfix for a fatal "Parse error: syntax error, unexpected token
 *          '<'" in `shortcodes/calendar/views/view.php` introduced by
 *          2.7.90's per-element-styling rollout. The new
 *          `sc_extract_styling_classes` block was wrapped in its own
 *          `<?php … ?>` pair AND immediately re-opened with `<?php`, but
 *          the file's opening `<?php` (line 1) was never closed before
 *          that point, so the inner `<?php` was illegal mid-PHP-block
 *          syntax. Removed the three stray tags so the existing PHP
 *          context flows uninterrupted down to the `?>` on line 33.
 *          Every page rendering `[calendar]`, and every page save whose
 *          content contained `[calendar]`, was WSOD-ing. Verified the
 *          other seven views touched by 2.7.90 (icon, icon-box,
 *          call-to-action, image-content, divider, button, accordion)
 *          do NOT have the same shape.
 *
 * 2.7.91 - Drop `text_color` and `font_size_preset` from the `[column]`
 *          shortcode's Styling tab. Column is purely a layout container;
 *          a wrapper-level typography pick would cascade to every nested
 *          shortcode and element inside the column, which surprised
 *          editors more often than it helped. Margins and Paddings remain.
 *          Child shortcodes that need typography control already own
 *          their own font-size / color knobs (see 2.7.90).
 *
 * 2.7.90 - Per-element color styling rolled out to eight shortcodes. Following
 *          the `special-heading` pattern (`sc_get_styling_fields` `extras` +
 *          `sc_extract_styling_classes` in the view), each shortcode now
 *          injects extra Color Preset selectors into the Styling tab and
 *          routes them to specific inner elements instead of the wrapper,
 *          so editors can color e.g. the title separately from the body.
 *          Per shortcode:
 *            - `icon`         → `title_color`, `icon_color`.
 *            - `icon-box`     → `title_color`, `content_color`, `icon_color`.
 *            - `call-to-action` → `title_color`, `message_color`.
 *            - `image-content`  → `content_color` (added to its existing
 *                                 custom Styling tab; no sc_get_styling_fields).
 *            - `divider`      → `line_color`, `icon_color`,
 *                               `divider_text_color`. `line_color` applies
 *                               to the wrapper so CSS using `currentColor`
 *                               for border-color recolors the line.
 *            - `calendar`     → `heading_color`, `buttons_color`.
 *            - `button`       → `link_color` (the whole `<a>`),
 *                               `label_color` (label `<span>`),
 *                               `icon_color` (icon `<i>`). The label is
 *                               wrapped in a `<span>` only when a label
 *                               color is picked, otherwise rendered inline
 *                               as before.
 *            - `accordion`    → `tab_title_color`, `tab_content_color`,
 *                               `icon_closed_color`, `icon_open_color`.
 *                               Applied across all addable items (per-item
 *                               override is a separate future enhancement).
 *                               The icon-state colors only fire in the
 *                               Custom icon mode (where the open/closed
 *                               state spans are emitted); built-in icon
 *                               styles still inherit the tab-title color.
 *          The wrapper-level "Text Color" from `sc_get_styling_fields` is
 *          kept where it existed (acts as the general base; named picks
 *          override on their target elements). `code-block`, `column`,
 *          and `hero_section` are intentionally untouched.
 *
 * 2.7.89 - Rearchitect `[word_scroll]` to a page-scroll model. The previous
 *          100vh internal scroll container fought the page-builder layout
 *          (sticky lead unable to anchor inside a column, items rendering
 *          stacked with a huge gap, wheel handler not firing). The wrapper
 *          is now a plain block element in the page flow; the lead phrase
 *          is `position: sticky` to the PAGE viewport, and the items list
 *          has `padding-block: calc(50vh - 0.5lh)` so the first and last
 *          items reach viewport centre as the user scrolls the PAGE.
 *          One-item-per-scroll is delivered by `scroll-snap-align: center`
 *          + `scroll-snap-stop: always` on each `<li>` combined with a
 *          page-level `scroll-snap-type: y mandatory` toggled on `<html>`
 *          via IntersectionObserver only while a `.word-scroll` section is
 *          50%+ visible. Items font-size / weight / family / line-height
 *          are copied from the lead's computed styles by scripts.js on
 *          load, resize, and after web-font load, so lead and items
 *          render at identical typography regardless of which heading tag
 *          the editor picks. Removed the `snap` and `start_index` options
 *          (both were tied to the dropped internal scroll container) and
 *          the `.word-scroll-foot` spacer. Existing saved instances
 *          continue to render — `snap` / `start_index` attributes are
 *          silently ignored.
 *
 * 2.7.88 - Three changes to `[word_scroll]`:
 *          (1) Drop the fluid `clamp()` font-size that previously forced
 *          every instance to a hardcoded scale. Lead phrase + items now
 *          inherit the theme's typography for their respective tags, so an
 *          editor switching the heading level from H2 to H1 sees the page's
 *          actual H1 size. The `.fluid` class is no longer added to the
 *          wrapper.
 *          (2) Strict one-item-per-scroll behaviour. CSS uses
 *          `scroll-snap-type: y mandatory` + `scroll-snap-stop: always`
 *          on each item so native touch / keyboard scrolling always lands
 *          on the next item. A vanilla wheel handler in scripts.js advances
 *          exactly one item per wheel tick with a smooth-scroll, throttles
 *          back-to-back ticks via a short lock window, and bubbles wheel
 *          events back to the page at the first/last boundary so the user
 *          can scroll out of the section normally. Also keeps an internal
 *          index in sync with native scroll position so touch/keyboard
 *          users continue from the right item on the next wheel.
 *          (3) Lead phrase now stops scrolling together with the last item.
 *          Restructured the HTML so `.word-scroll-inner` (the sticky
 *          containing block for the lead) ends right at the last item's
 *          centre, and the bottom padding that allows the last item to
 *          reach the viewport centre lives outside it in a new
 *          `.word-scroll-foot` spacer. Beyond that point the lead releases
 *          from sticky and scrolls out of view together with the last item.
 *
 * 2.7.87 - Refine the `[word_scroll]` shortcode UX. The "Lead Phrase
 *          Heading Level" select now includes H1 (page hero use case)
 *          and Paragraph (when the phrase is body copy), in addition to
 *          the existing H2–H6. The page-builder card preview now shows
 *          each scrolling item on its own line under the lead phrase so
 *          editors can see the full list without opening the popup.
 *          The two intimidating "Start Hue (0–360)" / "End Hue (0–360)"
 *          numeric inputs are gone; in their place is a single "Items
 *          Color" dropdown built from `sc_color_field()`, the same
 *          Color Preset selector used elsewhere. Lead phrase and the
 *          final scrolling item keep the theme default rendering; only
 *          the middle items take the picked preset color, and falling
 *          back to `currentColor` when no preset is picked. CSS drops
 *          the `--start / --end / --lightness / --base-chroma / --step`
 *          machinery and uses `color: var(--ws-items-color, currentColor)`
 *          on `li:not(:last-of-type)`. Saved instances of the previous
 *          version with `start_hue` / `end_hue` keys still render — the
 *          unknown keys are silently ignored.
 *
 * 2.7.86 - Hide the internal scrollbar on the `[word_scroll]` snap container.
 *          The wrapper becomes its own 100vh scroll viewport when `snap` is
 *          enabled, which made the browser paint a permanent vertical
 *          scrollbar on the right that conflicted with the design.
 *          Added `scrollbar-width: none` (Firefox), `-ms-overflow-style: none`
 *          (legacy Edge / IE), and a `::-webkit-scrollbar { display: none }`
 *          rule (Chromium / Safari) on `.word-scroll[data-snap="true"]`.
 *          Scrolling and snap behaviour are unchanged.
 *
 * 2.7.85 - Rewrote the `word-scroll-highlighter` shortcode. The previous
 *          implementation was a scroll-revealed `<mark>` highlight over a
 *          single paragraph and didn't match what the feature was meant
 *          to do. Replaced wholesale with a new `[word_scroll]` shortcode
 *          (new folder `shortcodes/word-scroll/`, old folder deleted) that
 *          pairs a sticky lead phrase with a scroll-driven list of items
 *          that animate via the modern view-timeline + an OKLCH hue sweep,
 *          following the danielhaim CodePen pattern. Each item is an
 *          entry in an addable-option list; switches expose snap /
 *          animate / start_hue / end_hue / heading_tag / start_index.
 *          CSS is fully scoped under `.word-scroll` so multiple instances
 *          on one page stay independent and nothing leaks to the page.
 *          JS is vanilla (no jQuery) and only runs when the wrapper is
 *          its own scroll container (data-snap="true"). Old
 *          `[word_scroll_highlighter]` tag is dropped — no migration
 *          since the previous code was effectively unusable before
 *          v2.7.84's hotfix.
 *
 * 2.7.84 - Hotfix for a WSOD when saving any page that contains
 *          `[word_scroll_highlighter]`. The shortcode's view called
 *          `fw_get_db_shortcode_option()`, a function name that was
 *          never defined in the framework, so every save hit
 *          "Call to undefined function" during the page-builder's
 *          post-save shortcode pass. Replaced the five calls with
 *          the standard `! empty( $atts['key'] ) ? … : default`
 *          pattern other shortcodes use; the two integer slider
 *          fields use `isset && !== ''` so a legitimate `0` from
 *          the slider's `min: 0` survives.
 *
 * 2.7.83 - Hotfix to v2.7.82: `Page_Builder_Section_Like_Item` (the abstract
 *          base for section-like variants) tried to register its type and
 *          add corrector filters inside `__construct()`, but the framework's
 *          `FW_Option_Type_Builder_Item::__construct()` is `final` —
 *          activating any plugin that defined a section-like variant
 *          (including the bundled `[hero_section]`) triggered a fatal
 *          "Cannot override final method" error and took the site down.
 *          Moved the registration logic into `_init()`, the framework's
 *          blessed extension point that `_call_init()` invokes on every
 *          item right after instantiation. Behavior is identical; the only
 *          difference is which lifecycle method runs the code.
 *
 * 2.7.82 - Section-like type framework. Unyson now supports registering
 *          multiple section-type shortcodes alongside the built-in `[section]`
 *          (e.g. `[hero_section]`, `[parallax_section]`, etc.), each with its
 *          own background effect and options. Introduces
 *          `FW_Section_Like_Registry` (filterable via `fw_section_like_types`)
 *          and an abstract `Page_Builder_Section_Like_Item` base class that
 *          registers itself in the registry and hooks the items-corrector's
 *          per-type `disable-builder-item-correction` / `manual-builder-item-correction`
 *          filters so its inner rows still get corrected. JS side ships a
 *          parallel `window.fwSectionLikeTypes` registry + `createSectionLikeItem`
 *          factory mirroring the canonical section view. Four previously
 *          hardcoded `'section'` checks were refactored to consult the
 *          registry: section's `allowIncomingType` (so new section types can't
 *          nest inside each other), items-corrector lines 70 + 172 (root
 *          recognition), builder.js `STRICT_HIERARCHY` (rows can land in any
 *          section-like container), and `section-sorter.js` (lists every
 *          section-like item, not only literal sections). Ships `[hero_section]`
 *          as the first working variant: parallax background image with
 *          configurable strength, overlay color, min-height, vertical
 *          alignment. New folder `framework/extensions/shortcodes/shortcodes/hero_section/`.
 *
 * 2.7.81 - Drag-reorder hierarchy lock in the page builder. Each item type can
 *          now only commit its placeholder into the correct parent container
 *          (simple → column, column → row, row → section, section → root) —
 *          enforced inside the custom `_rearrange` override in builder.js.
 *          Fixes two long-standing annoyances when working with tall items:
 *          dragging a long text-block inside a column no longer pushes the
 *          surrounding section down when the cursor briefly leaves the column,
 *          and dragging a root-level simple shortcode no longer reorders
 *          sections aside until the cursor actually enters a valid column.
 *          `start` handler stashes the dragged item type via
 *          `ui.item.data('fw-source-item-type', …)`; `_rearrange` reads it,
 *          resolves the target container's parent model via a DOM walk +
 *          `findItemRecursive`, and blocks cross-level commits before they
 *          start the existing 100ms settle timer. Thumbnail-panel drops are
 *          unaffected (start returns early for them so no data is stashed).
 *
 * 2.7.80 - Page Builder gains a "Sort Sections" dropdown in the builder header,
 *          left of the Templates button. Opens a tooltip list of every root
 *          section with a drag handle, collapse toggle, and click-to-scroll —
 *          so reordering a section out of a 20+ section page no longer requires
 *          holding the mouse while the canvas auto-scrolls. Drag inside the
 *          dropdown calls the same `builder:change` path the canvas drag uses,
 *          so undo/redo and JSON serialization stay consistent. New JS+CSS
 *          live with the page-builder extension; the option-type-page-builder
 *          enqueue pipeline gained one script + one style + a localized l10n
 *          object.
 *
 * 2.7.79 - Add admin notice recommending the Classic Editor plugin
 *          (https://wordpress.org/plugins/classic-editor/) when it isn't
 *          active. With Gutenberg the Page Builder meta box sits below a
 *          second editor, which is confusing for authors. The notice offers
 *          a one-click Install or Activate button (depending on the plugin's
 *          current state), a "Learn more" link, and a per-user persistent
 *          dismiss. Shown only to users with `install_plugins` capability.
 *
 * 2.7.76 - Hotfix follow-up to v2.7.75: switching to unysonplus-theme on a
 *          site running framework v2.7.75 produced a fatal "Cannot redeclare
 *          class FW_Option_Type_FwMultiInline" — because the theme's own
 *          copy of the option type loads AFTER the plugin's bootstrap
 *          (post-`after_setup_theme`) and didn't have a class_exists guard.
 *
 *          The plugin now gates the include with `'unysonplus-theme' !==
 *          get_template()` in bootstrap.php — when the theme is active the
 *          plugin doesn't ship its own copy at all, letting the theme own
 *          the class declaration unambiguously. unysonplus-theme also got
 *          a class_exists guard added to its copy (theme v1.1.9) as a
 *          belt-and-suspenders fix.
 *
 * 2.7.75 - Bundle the `fw-multi-inline` option type into the framework. The
 *          Shortcode Options → Buttons → Sizes tab uses fw-multi-inline for
 *          its Top/Right/Bottom/Left padding control. Previously this type
 *          was only defined by unysonplus-theme, so on generic themes
 *          (twentytwentyfour etc.) users saw the warning
 *          "Undefined option type: fw-multi-inline" and Theme Settings →
 *          Shortcode Options → Buttons wouldn't render.
 *
 *          New files under framework/includes/option-types/fw-multi-inline/
 *          (class, view, CSS) — adapted from the theme's copy to use the
 *          plugin's URI. The class declaration is wrapped in
 *          `class_exists( 'FW_Option_Type_FwMultiInline' )` so it's a no-op
 *          on unysonplus-theme (theme declares it first; plugin's guard
 *          short-circuits) and active on every other theme.
 *
 * 2.7.74 - Theme Settings page renders the "Shortcode Options" tab vertically
 *          (side tabs) on generic themes, matching unysonplus-theme's layout.
 *          Added a new `fw_theme_config` filter in
 *          framework/core/components/theme.php (applied once per request to
 *          the resolved theme config array). Shortcodes extension hooks it
 *          to set `settings_form_side_tabs => true` whenever the plugin is
 *          the one supplying tabs (i.e. on a non-unysonplus theme). On
 *          unysonplus-theme the hook short-circuits — theme's own config
 *          wins.
 *
 * 2.7.73 - Fix follow-up to v2.7.72: on non-Unyson-aware themes (e.g.
 *          twentytwentyfour) the Theme Settings menu under Appearance was
 *          never registered, because the framework's
 *          `FW_Settings_Form_Theme::_action_admin_menu()` hard-bails when the
 *          active theme has no framework-customizations/theme/options/settings.php.
 *          The plugin's injected "Shortcode Options" tab had no host page.
 *          Added a new filter `fw_theme_settings_menu_register` in
 *          framework/core/components/backend/class-fw-settings-form-theme.php
 *          that lets plugins force the menu when they have options to inject.
 *          The shortcodes extension's loader.php hooks this filter to force
 *          registration whenever Shortcode Options would otherwise have
 *          nowhere to render. Generic themes now show Appearance → Theme
 *          Settings → Shortcode Options out of the box.
 *
 * 2.7.72 - Plugin now injects a "Shortcode Options" tab into the existing
 *          Appearance → Theme Settings page on any non-unysonplus theme,
 *          giving users the same UI for managing Color Presets, Font Size
 *          Presets, Spacing Scale, Button Color Presets, and Button Sizes
 *          regardless of which theme they run. Implementation: new
 *          extensions/shortcodes/includes/shortcode-options/{schema,loader}.php
 *          hooks the `fw_settings_options` filter and merges the schema into
 *          theme-provided options. When unysonplus-theme is the active theme
 *          the injection is suppressed (theme already provides equivalent
 *          tabs). Storage is unchanged — same option keys (theme_colors,
 *          font_sizes, spacing_scale, button_colors, button_sizes) saved via
 *          Theme Settings' built-in handler; getters in presets.php read the
 *          same place transparently. Help text in shortcode Styling tab
 *          tooltips now uses the "Add more in Theme Settings → …" wording on
 *          any theme — the GitHub fallback is only emitted if both
 *          sc_theme_provides_settings_ui() and sc_plugin_provides_settings_ui()
 *          return false (edge case: shortcodes extension disabled).
 *
 * 2.7.71 - Styling tab help text is now theme-aware. On unysonplus-theme the
 *          existing "Add more in Theme Settings → …" text stays unchanged.
 *          On any other theme, the same `help` icons now read "Install the
 *          Unyson+ Theme to manage … visually" and link to
 *          https://github.com/UnysonPlus/UnysonPlus-Theme. Detection via new
 *          `sc_theme_provides_settings_ui()` (filterable for third-party
 *          themes that re-implement the Theme Settings UI); copy centralised
 *          in `sc_styling_help_text( $context )`.
 *
 * 2.7.70 - Styling tab polish:
 *          • Luminance threshold for "needs contrast backdrop" tightened from
 *            0.85 → 0.95 in sc_color_is_light(). Yellow / Lime / Light Gray
 *            now render in their actual hue (no backdrop); only true whites
 *            (#fff, Bootstrap Light #f8f9fa) keep the contrast trick.
 *          • Backdrop colour softened from harsh #222 to mid-dark #444 across
 *            all three emitters (color-select, color-preset-select,
 *            button-style-select).
 *          • Removed the "Add more in Theme Settings → Spacing" help link
 *            from the 8 per-side spacing dropdowns (Top / Right / Bottom /
 *            Left × margins + paddings). Help stays on the two All-Sides
 *            fields, which is enough — repeating it on every per-side row
 *            was visual clutter.
 *
 * 2.7.69 - Shortcode Styling tab UX: every preset-picker field (Text Color,
 *          Background Color, Font Size Preset, Margin/Padding, Button Style,
 *          Outline Style, Button Size) now has a `help` link that opens the
 *          relevant Theme Settings tab in a new browser tab — so users can
 *          jump straight to where they can add more presets. Implemented via
 *          new `sc_theme_settings_url( $context )` helper with
 *          `sc_theme_settings_url` filter for non-unysonplus themes.
 *
 *          Visual fix: white / near-white preset options in the dropdowns no
 *          longer appear as blank rows. The `sc_emit_color_*_admin_css` and
 *          `sc_emit_button_style_select_admin_css` emitters now use perceived
 *          luminance (BT.601) to detect light colours and apply a dark
 *          contrast backdrop for the option label, while keeping the swatch
 *          colour. New helper `sc_color_is_light( $hex )`.
 *
 * 2.7.68 - WP.org submission readiness (Phase E.1 — Quick wins):
 *          • Replaced fw_rand_md5() weak randomness (rand/mt_rand/uniqid) with
 *            CSPRNG-backed random_bytes() in framework/helpers/general.php.
 *          • Escaped 6+ unescaped echoes in shortcode/portfolio views
 *            (portfolio/content.php, table/tabular, table/pricing,
 *            table/textarea-cell) using wp_kses_post / esc_html / esc_textarea
 *            per context. Fixed buggy `echo esc_html_e()` in about.php.
 *          • Replaced uniqid()-based DOM IDs with wp_unique_id() in accordion,
 *            tabs, and testimonials shortcode views.
 *          • Added missing 'fw' text domain on 11 _e()/__()/esc_html_e() calls
 *            in framework/views/about.php; routed plugin-install URL through
 *            esc_url() in the same file.
 *
 * 2.7.67 - Security hardening (Phase D — Builder fullscreen, multi-select
 *          autocomplete, Builder templates, Sidebars, Backend options):
 *          added wp_create_nonce + check_ajax_referer to all remaining
 *          mutating AJAX handlers. Each PHP handler is paired with its JS
 *          caller (localized nonce from wp_localize_script) in this release:
 *          • fw_builder_fullscreen_set/unset_storage_item
 *          • fw_option_type_multi_select_autocomplete
 *          • fw_builder_templates_render / fw_builder_templates_full_load /
 *            _save / _delete
 *          • 6 sidebar handlers (add_new / autocomplete / save_preset /
 *            remove_preset / delete / load_preset)
 *          • 3 backend-options handlers (render / get_values /
 *            get_values_json) — Theme Settings save, addable-box re-render,
 *            and reactive-options pipelines all now CSRF-protected.
 *
 * 2.7.66 - Security hardening (Phase D — Mailer): added CSRF nonce protection
 *          to the Mailer test-connection AJAX endpoint. PHP handler now calls
 *          check_ajax_referer( 'fw_ext_mailer_test_connection', '_nonce' );
 *          a fresh nonce is localized via wp_localize_script and posted by the
 *          option-type-mailer JS. First feature area of Phase D — handler /
 *          caller pair locked together in this release.
 *
 * 2.7.65 - Security hardening (Phase C): hardened the public calendar AJAX
 *          endpoint (wp_ajax_nopriv_shortcode_calendar_get_events). Added
 *          provider-slug whitelist via sanitize_key + isset check, is_callable
 *          guard on the resolved callback, and a new
 *          `fw_shortcode_calendar_provider_is_allowed` filter for per-site
 *          opt-out. Keeps the public endpoint functional for legitimate
 *          public-page calendars while preventing arbitrary callback invocation.
 *
 * 2.7.64 - Security hardening (Phase A + B):
 *          • Wrapped internal SQL identifiers through esc_sql() and converted
 *            "SHOW TABLES LIKE" to $wpdb->prepare() in framework/helpers/database.php
 *            and unysonplus.php (legacy fw_termmeta cleanup paths).
 *          • Blocked PHP object injection on legacy termmeta unserialize via
 *            allowed_classes=false.
 *          • Documented FW_Request output-escaping responsibilities in the
 *            class docblock (helpers/class-fw-request.php).
 *          • Escaped $atts in team-member, call-to-action, notification
 *            shortcode views and breadcrumbs view (esc_html / wp_kses_post /
 *            esc_url per context).
 */
