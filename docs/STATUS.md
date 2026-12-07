# DigiFlash, DigiFusion and their Pro plugins: fixes, AI keys in Connectors, the new admin look

One plan for the four products, kept here; `~/Documents/GitHub/DigiFusion/docs/STATUS.md` points to it. Delete a step once it is done and add one line under "Done".

**Goal:** the admin screens of the two themes and their Pro plugins in the look of DigiCommerce 1.1.0 (`~/Documents/GitHub/DigiCommerce/docs/DESIGN.md`), the defects of the audit fixed, AI keys in Settings > Connectors, then free versions on WordPress.org and Pro versions on digihold.me.

**Owner's request (2026-12-07):** the same redesign and corrections as DigiCommerce and DigiConsent, then the updates (WordPress.org, digihold.me for Pro).

## Test bed

- `cd ~/Documents/GitHub/DigiFlash && ~/Documents/GitHub/DigiAgent/node_modules/.bin/wp-env start`, http://localhost:8894 (admin / password). It mounts both themes and both Pro plugins, Plugin Check and Theme Check. One theme at a time: DigiFlash with DigiFlash Pro, or DigiFusion with DigiFusion Pro.
- WP-CLI: `docker exec wp-env-digiflash-9e5090d8-cli-1 wp ...`. Log: `.../wp-content/debug.log`.
- Pro licenses are set active in the test database (`digiflash_pro_license_status`, `digifusion_pro_license_status`).
- Screenshots and save tests: the scripts of the DigiCommerce work (`~/Documents/GitHub/DigiCommerce/docs/tools/`), with cookies from this site's CLI container.

## State at the start (2026-12-07)

- Repositories brought level with what is published: DigiFlash 1.0.8 (WordPress.org), DigiFusion 1.1.2 (WordPress.org, already level), DigiFlash Pro 1.0.4 (product 963) and DigiFusion Pro 1.0.3 (product 743). DigiFlash Pro also holds code editor work of 2025-11 that was never released (a warning about PHP snippets and page targeting); it stays.
- Theme Check: both themes pass (DigiFusion has five recommendations only). Plugin Check: DigiFlash Pro 141 errors (52 patterns without ABSPATH guard, 40 pattern images loaded from two stock photo sites, 16 text domain, 9 escaping, 3 five star links), DigiFusion Pro 37 (16 text domain, 6 five star links, 2 escaping, 2 `register_setting` without sanitizer, header).
- Both AI writers keep their own OpenAI and Anthropic keys in options (`digiflash_ai_openai_api_key`, `..._anthropic_api_key`, same for DigiFusion) and hardcode models with prices (GPT-5 family, Claude 4 family). The owner's rule: keys in Settings > Connectors, as DigiAgent and DigiBlocks Pro do.

## Plan, in order

1. **Audit fixes.** The audit of 2026-12-07, each fix tested on the test site. Delete a line once fixed.
   - DigiFlash Pro code editor (`class-digiflash-pro-code-editor.php`): PHP and JS snippets need only `manage_options` (1006, caps 398-410), add `unfiltered_html`, `DISALLOW_FILE_EDIT`/`MODS` and super admin on multisite. Custom PHP is never syntax checked, runs everywhere, lives in uploads out of recovery mode (1036-1038, 150-187, 1533): check it before saving, catch errors. Automatic code runs outside try/catch (1496-1504). Snippets attach on `wp`, so Init, WP Loaded, Admin Init and Admin Enqueue hooks never run (102, 1504, options 641-647). Custom PHP on "Entire Website" skips the role check (181-187). Duplicate and the syntax error branch strip backslashes (2167-2170, 1048). Deactivation deletes the runtime files and custom snippets are never rebuilt (184, 1587, 1469). HTML snippets lose script, meta, link, style through `wp_kses_post` (1697). Targeting column reads `_digiflash_specific_pages` that nothing writes (`code-page.php:323`). Only special pages ticked runs everywhere (1822-1828). Bulk actions accept any post ID (2200-2224).
   - DigiFlash Pro: license bypass by substring of `HTTP_HOST` (`digiflash-pro.php:72-105`, `shop.devis-pro.fr` matches `.dev`). AI requests: `edit_posts` only and no rate limit (both Pro).
   - DigiFusion Pro builder: `digi_builder` uses post caps, is in REST, meta needs `edit_posts`, hook name is free text (`class-digifusion-pro-builder.php:203-213, 241-292`, `builder-cache.php:283`, `builder.php:978`). Cache purge deletes `wp_options` rows only, so object caches keep old headers 12 hours and a trashed header still renders (`builder-cache.php:621-652`, `builder.php:1249`). A transient per builder for each page, term and author (`builder-cache.php:368`). AI class named `DigiBlocks_AI` (`class-digifusion-pro-ai.php:15`).
   - DigiFusion theme: `digifusion_menu_colors` has no sanitizer over REST and goes raw into inline CSS (`class-digifusion-page-settings.php:142-163, 303-385`, `dynamic-css.php:600`). `customize_save_after` calls a missing `generate_css_file()` (`class-digifusion-woocommerce.php:431`). Hooked rules print only when a customizer value differs from its default (`dynamic-css.php:415-417`). Product name into `innerHTML` (`resources/js/woocommerce.js:146,150,548,552`). AJAX writes any theme mod unsanitized (`customizer.php:1246-1263`). Guest cart AJAX skips the nonce (`class-digifusion-woocommerce.php:719-723, 771-775`). Google Fonts from fonts.googleapis.com by default (`fonts.php:190,227`, `customizer.php:669`). Unescaped output (`page-header.php:89,95`, `header.php:87`).
   - DigiFlash theme: "Upgrade" button in the Site Editor navigation (`functions.php:20-66`). Five star review notice on every admin screen (`class-digiflash-review-notice.php:99-126`). Footer five star links (done in the new dashboard).
2. **AI keys in Connectors, models from the provider.** In both Pro plugins: read keys like core (environment, constant, `connectors_ai_{vendor}_api_key`), take the OpenAI and Claude cards of Settings > Connectors on `wp_connectors_init` when no provider plugin holds them, check a typed key and clear it when refused (code to start from: `DigiBlocks-Pro/includes/class-digiblocks-pro-ai-image.php` and `DigiAgent/src/Connectors/`), move the old keys there once, list models from `GET /v1/models` (cached), no price anywhere. The AI tab keeps: on or off, provider among those with a key, model, post types, length.
3. **Theme dashboards.** One header partial per theme (name, screens as underlined tabs, two help links), the tokens of `DESIGN.md` with each brand colour, the dashboard as a list of actions and the recommended plugins, a footer without five star links, the filters `*_dashboard` and `*_promo` kept. Pro adds its tabs through a filter.
4. **Pro screens.** DigiFlash Pro: AI, Code snippets (list and editor boxes), License. DigiFusion Pro: AI, License, Site Builder (its list and boxes take the header). A newer Pro with an older theme shows a notice and keeps every feature running.
5. **Checks.** Theme Check and Plugin Check clean (the updater line is expected for Pro), text domains, ABSPATH guards in the patterns, translator comments.
6. **Tests.** Every tab saved untouched leaves the options the same; the AI writer with a real key; snippets of each type and the builder display rules on the front; old theme with new Pro and the reverse; PHP 7.4 and 8.3; log empty.
7. **Release.** Themes 1.1.0 through the theme SVN (`https://themes.svn.wordpress.org/<slug>/<version>/`), Pro 1.1.0 on products 963 and 743 (zip with the plugin folder at its root, version on top of `digi_files[0].versions`, backups first).

## Done

- 2026-12-07: repositories level with the published versions, test bed, baseline of Theme Check and Plugin Check.
