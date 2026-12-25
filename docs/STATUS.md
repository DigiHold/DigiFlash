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

## Left to do

1. **DigiFlash 1.2.0 on WordPress.org.** Uploaded on 2026-12-09 (automated scan: Pass), ticket https://themes.trac.wordpress.org/ticket/303820. An update of a theme already listed goes live about 6 hours after upload; check that the theme page and the API show 1.2.0, and answer the reviewer there if asked. Themes are released by upload at https://wordpress.org/themes/upload/, with the theme folder at the root of the zip, never by SVN.
2. **AI writer with a real key.** Tested with refused keys only (no cost). One draft with the owner's OpenAI key and one with Anthropic, on a short length.
3. **Pattern images of DigiFlash Pro.** 40 images load from two stock photo sites (Plugin Check, Offloading). Bundling them in the plugin or the media library would clear it.

## Done

- 2026-12-25, for the next release notes: the notice that asked for a review 2 weeks after activation is gone, with its CSS, its script and its build commands. Changelog line: "Removed: The notice that asked for a review on WordPress.org.". The link to the reviews in the footer of the DigiFlash screen stays.
- 2026-12-07: repositories level with the published versions, test bed, baseline of Theme Check and Plugin Check.
- 2026-12-07: audit fixes (code snippets, Site Builder, DigiFusion colors and cart, license check), AI keys in Settings > Connectors with models from each provider, new dashboards and Pro screens, two code reviews and their fixes, Theme Check with no REQUIRED, Plugin Check with only the updater (and the remote pattern images of DigiFlash Pro).
- 2026-12-07: tests passed: 34 checks of code snippets, 10 of AI keys per Pro, the Site Builder (render, purge, one cache row, Author refused), updates from the published 1.0.8/1.0.4 and 1.1.2/1.0.3 in place with data kept, both mixes of old and new versions, PHP 7.4 syntax, screens at 1440 and 390.
- 2026-12-07: DigiFlash Pro 1.1.0 (product 963) and DigiFusion Pro 1.1.0 (product 743) published on digihold.me, backups in `/root/backups/2026-12-07-flash-fusion-110/`, the update route serves the new zips.
- 2026-12-09: DigiFlash 1.1.0 and DigiFusion 1.2.0 live on WordPress.org.
- 2026-12-09: DigiFlash 1.2.0 (three mobile menus for the Navigation overlay of WordPress 7.0) uploaded to WordPress.org; DigiFlash Pro 1.2.0 (login page designer with live preview, AI spending limits) published on digihold.me (product 963), installed on digihold.me and updated on the digiflash.me demo through its license. Backups in `/root/backups/2026-12-09-flash-120/`. Docs online: mobile-menu-overlays, login-page-designer, ai-spending-limits, plus the two AI writer pages rewritten for 1.1.0 and later; their sources are in `docs/new-features/`.
- 2026-12-07: digihold.me itself runs DigiFlash 1.1.0 and DigiFlash Pro 1.1.0 (backup in `/root/backups/2026-12-07-digihold-flash-110/`). Its 16 snippets run; "Security codes" and "Font Swap" had lost their runtime files and run again since 1.1.0 writes them back. PHP snippets are read only there because wp-config sets `DISALLOW_FILE_EDIT`.
