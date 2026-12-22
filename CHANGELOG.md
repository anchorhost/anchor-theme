# Changelog

All notable changes to Anchor Theme are documented here.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and
this project adheres to [Semantic Versioning](https://semver.org/).

## [1.0.17] — 2026-12-22

### Added

- An Email page layout (`template-parts/pages/email.php`, slug `email`): how
  forwarding, email accounts and website email each work, what we do and
  don't do, a mockup of the dashboard's Email forwarding tab with a live chat
  button, and an FAQ. Copy lives in `anchor_email()`.
- Email in the footer's Hosting column and in the command palette.

### Changed

- The home page answer to "Do you provide email hosting?" now covers free
  forwarding, help with email accounts and Mailgun, and links to the page.

## [1.0.16] — 2026-12-04

### Changed

- The AI Relay page is now a marketing page: AI Relay comes with every plan
  and runs in the customer dashboard, so the signup form, card payment and
  build steps are gone (with their Stripe and Turnstile scripts). The hero
  says it is $0 extra, followed by what people ask for, an FAQ and a closing
  call to action. Copy lives in `anchor_ai_relay()`.
- Every plan's includes list "AI Relay" (linked to the page) in place of
  "Premium themes", and the footer's Hosting column links to it.

### Added

- A working mockup of the dashboard's AI Relay screen on the AI Relay page
  (`template-parts/pages/ai-relay/demo.php`, `assets/js/relay-demo.js`):
  switch requests, pin, close, filter, reply with an @site picker, and a New
  request form marked as a demo. Nothing leaves the page. It uses Austin's
  own sites only.

## [1.0.15] — 2026-11-25

### Added

- A heading over the home page reviews ("From people who host here."). Copy
  lives in `anchor_quotes_head()`.
- A free tool can carry `terminal` lines, which gives it the full row with a
  terminal beside its copy. Cove uses it; Disembark and Breakwater sit two
  across below.

### Changed

- The home page reviews now come before the free tools, so they follow the
  hosting sections they talk about.
- Review authors line up along the bottom of each row.

### Fixed

- The gap after the free tools was wider on phones and tablets than on
  desktop.

## [1.0.14] — 2026-11-23

### Added

- Breakwater (spam protection) joins Cove and Disembark in the home page
  free tools section. The cards sit three across on wide screens and stack
  below 1080px, and each card's platform line moved up under its name.

## [1.0.13] — 2026-11-22

### Added

- Free tools section on the home page, after the infrastructure band. Cards
  for Cove (local development) and Disembark (moving WordPress), each with
  its logo, three highlights, platform note and a link out, under "Free · No
  license key · No account". Copy lives in `anchor_free_tools()`.

## [1.0.12] — 2026-11-18

### Added

- Status page design for CaptainCore's `/status/` (`captaincore/status.php`):
  a "System status" hero with the lighthouse illustration, the current state
  as the headline, past incidents grouped by month with impact colours,
  incident pages with every update and the postmortem, and the unsubscribe
  page. Uses the theme's tokens, so it follows light and dark, and works at
  phone width. Without this file the Manager falls back to its plain template.

## [1.0.11] — 2026-11-11

### Changed

- Home hero is now "Layers", replacing the attention panel: an animated
  stack of the layers between a site and the server (you, Anchor,
  CaptainCore, Cloudflare, Kinsta, the server). Problems rise from the
  server and stop at the layer whose job it is; each layer opens a card
  saying who handles what. Copy lives in `anchor_layers()`. Pauses
  offscreen, static with reduced motion.
- Hero type is larger and plainer: the flag is a "Since 2014" pill and a
  readable line, small caps labels are gone, and body text is 15–16px.
- The arrangement section heading reads "Your clients never see a
  hosting problem."

## [1.0.10] — 2026-10-23

### Changed

- Featured image crop (`anchor-featured`) raised from 1200×675 to
  1800×1013 so the single-post hero stays sharp on retina screens.
  Existing images keep their 1200 crop until thumbnails are regenerated.

## [1.0.9] — 2026-10-01

### Added

- AI Relay page layout (slug `ai-relay`, or "AI Relay" in the layout
  picker): explainer, sign in or email signup, a large drag and drop
  zone with per-file uploads, card on file through Stripe, and the
  submission that starts a CaptainCore Manager AI Relay project. Needs
  CaptainCore Manager with AI Relay; without it the page shows a
  contact fallback.
- Upload, file, globe, card and sparkle icons.

### Changed

- The command palette search skips pages set to noindex in Rank Math,
  so unlisted pages stay unlisted.

## [1.0.8] — 2026-09-17

### Changed

- FAQ Fastmail referral now uses join.fastmail.com (the old
  ref.fm short link no longer resolves).

## [1.0.7] — 2026-09-09

### Changed

- Single posts no longer show the excerpt lede above the body. It
  repeated the opening paragraph. Blog cards and page heroes still
  use excerpts.

## [1.0.6] — 2026-09-07

### Changed

- Recommendations: Brian Gardner's block theme pick is now Suede
  (briangardner.com/suede) instead of Powder, whose domain lapsed.

## [1.0.5] — 2026-09-07

### Added

- "Why smaller is better" page layout (`why-smaller`): hero, to-scale
  host comparison chart, powered-by callout and the no-opt-out
  management grid.
- Recommendations page layout (`recommendations`): the old Websites /
  Plugins / Themes trio folded into one page. A filterable directory of
  web professionals (logos from the page's ACF `links` repeater, monogram
  fallback), the premium plugin licenses, theme picks plus independent
  shops, and a closing CTA. Copy lives in `anchor_recommendations()`,
  `anchor_recommended_pros()`, `anchor_recommended_plugins()` and
  `anchor_recommended_themes()`. The directory reads the page's own ACF
  repeater, then the legacy `hire-a-web-designer` page's, then the
  defaults, so an existing site needs no data migration; the ACF field
  group is also shown on any page using this layout.
- Legacy redirects: `/hire-a-web-designer/`, `/premium-plugins/` and
  `/picking-wordpress-themes/` 301 to their section on the new page
  (`anchor_legacy_redirects()`).
- Footer: Recommendations link under Hosting.

## [1.0.4] — 2026-08-24

### Added

- Theme toggle: click still switches light and dark only. Right-click
  opens System / Light / Dark, and the button shows a half-filled
  circle while following the OS. Preference is stored in the same
  `captaincore-theme` key the dashboard uses, so a pick in /account/
  is the pick on the marketing site (and the other way around).

### Fixed

- Gravity Forms 3.0 renders the submit as a `<button>` element instead
  of `<input type="submit">`, which left it browser-default styled.
  The global form-button rules now also target `.gform_button` by
  class, so both markups get the designed button.

## [1.0.3] — 2026-08-23

### Changed

- Homepage fleet preview uses Austin's own sites instead of fictional
  customer domains. Visits are last-7-day Fathom totals (refreshed in the
  background). Open site (and the domain name) open the live URL in a new tab.
  Core / theme / plugin meta is staged for the filter demo (five on the
  latest core, one a version behind) so + Filter stays a clean product
  preview rather than a dump of live installs. A window-image SVG sits
  under every screenshot thumb so a missing or 404 image never shows the
  browser's broken-image glyph. Pinning matches the console: a chip strip
  (pin icon, name pill, ✕) above the table instead of a 📌 after the domain.
  The Terminal tab is the Activity dock: idle prompt, @ Select target over
  the preview sites, Cookbook recipes that fill the input, and Run that
  streams against the chosen environments (no fake --sites=all). Target and
  cookbook pickers are position:fixed so they are not clipped by the
  console card. dismissed.fyi was swapped for wpregistry.io. Network
  status (footer and command palette) now points at
  https://status.anchor.host.

## [1.0.2] — 2026-08-22

### Added

- Brand page: social-avatar download group — the mark padded for circular
  crops (white, navy and transparent variants).

## [1.0.1] — 2026-08-22

### Changed

- Contact form: Name + Email pair up on one row via Gravity Forms ready
  classes (`gf_left_half` / `gf_right_half`); all legacy-markup fields now
  fill their container instead of GF's partial size widths.

## [1.0.0] — 2026-08-22

Initial release.

### Added

- Hosting plan calculator layout (`calculator`): pick a base plan, stack
  add-on steppers, live receipt with billing-cycle switching. Pricing stays
  sourced from `anchor_plans()` / `anchor_addon_rates()`.
- Private brand page layout (`brand`): logo previews, downloadable asset kit
  (marks, tile, outlined lockups, zip), palette documentation, type specimens
  and usage rules.
- WooCommerce theme support; Woo pages render through the default prose
  layout.

- Light/dark design token system with an explicit toggle that beats the OS
  setting, applied before first paint so there is no flash.
- Gravity Forms (legacy markup) styling mapped to the theme tokens — inputs,
  labels, radios, sections, validation states and the submit button follow
  the light/dark scheme on the subscribe and contact forms.
- Security documentation layout (`security-docs`): the full defense-in-depth
  reference as card sections plus alerting and schedule tables, kept in
  `anchor_security_docs()`. The marketing security page links to it.
- Command palette (`⌘K` / `/`) with static navigation, dashboard preview,
  account link, snippet and action commands, plus live post/page search over
  the `anchor/v1/palette` REST route.
- Front page: hero with the "Needs attention" dashboard panel in its all-clear
  state plus a "Handled for you" activity feed (mirroring the CaptainCore v3
  home screen — hands-off means the to-do list reads zero), headline stat
  band, the three arrangement cards, a tabbed dashboard preview console
  (fleet / security / terminal), infrastructure partners, quotes and a closing
  call to action.
- Homepage FAQ accordion (native `details`/`summary`, no JS) with FAQPage
  JSON-LD. Copy lives in `anchor_faq()`: email (Fastmail), who answers,
  infrastructure, free migrations, what's included, agencies vs one site,
  the bus factor plan, leaving with your sites, updates and backups, pricing.
- Plans page: pricing cards with a monthly/quarterly/yearly switch, a
  "size it yourself" calculator that picks the cheapest covering plan, add-on
  rates and the plan-includes grid.
- Blog: featured latest post, card grid, pagination and a subscribe action.
- Single post: centred header, hero image, prose column, author box and a
  category-matched "Keep reading" section.
- About, Security and Contact page layouts, each still rendering editor content.
- Page layout picker in the block editor sidebar, with slug-based fallback.
- Filterable content model in `inc/content.php` for every piece of copy.
- Editor styles mirroring the front-end prose column.
- `--ab-*` token bridge so Anchor Blocks follows the theme's colour scheme.
- Self-updater reading `manifest.json` from the GitHub repository.
