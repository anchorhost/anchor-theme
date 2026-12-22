<?php
/**
 * Marketing content model.
 *
 * Everything the design hardcodes lives here as a filterable array, so copy
 * changes never mean touching a template. Each function has a matching
 * `anchor_<name>` filter.
 *
 * @package AnchorTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Hosting plans. `m` is the monthly base price.
 */
function anchor_plans() {
	return apply_filters( 'anchor_plans', [
		[ 'name' => 'Basic',    'm' => 20,  'sites' => 1,  'gb' => 10, 'pv' => 100000 ],
		[ 'name' => 'Standard', 'm' => 50,  'sites' => 3,  'gb' => 15, 'pv' => 500000 ],
		[ 'name' => 'Business', 'm' => 100, 'sites' => 8,  'gb' => 20, 'pv' => 1000000 ],
		[ 'name' => 'Agency',   'm' => 200, 'sites' => 20, 'gb' => 30, 'pv' => 2000000 ],
	] );
}

/**
 * Which plan carries the "Most agencies" badge.
 */
function anchor_featured_plan() {
	return apply_filters( 'anchor_featured_plan', 'Business' );
}

/**
 * Overage pricing used by both the PHP render and the JS calculator.
 */
function anchor_addon_rates() {
	return apply_filters( 'anchor_addon_rates', [
		'site'      => 12.5,
		'storage'   => 10,
		'pageviews' => 100,
	] );
}

function anchor_billing_cycles() {
	return apply_filters( 'anchor_billing_cycles', [
		'monthly'   => [ 'label' => 'Monthly',   'mult' => 1,  'period' => '/mo',      'word' => 'monthly' ],
		'quarterly' => [ 'label' => 'Quarterly', 'mult' => 3,  'period' => '/quarter', 'word' => 'quarterly' ],
		'yearly'    => [ 'label' => 'Yearly',    'mult' => 12, 'period' => '/year',    'word' => 'yearly' ],
	] );
}

/**
 * What every plan includes. An item is a label, or [ label, href ] to link it.
 */
function anchor_plan_includes() {
	return apply_filters( 'anchor_plan_includes', [
		'Automated updates',
		'Nightly backups',
		'Security scanning',
		'Managed hosting',
		'HTTPS everywhere',
		'Free migration',
		[ 'label' => 'AI Relay', 'href' => '/ai-relay/' ],
		'Premium plugins',
		'Personal support',
	] );
}

/**
 * Hosting Plan Calculator page copy.
 */
function anchor_calculator_copy() {
	return apply_filters( 'anchor_calculator_copy', [
		'lede'         => 'Build your own plan: pick a base, stack on extras, and watch the total update as you go.',
		'plan_note'    => 'Each plan is a bundle of sites, storage and traffic. Start with the one closest to your portfolio.',
		'extras_note'  => 'Outgrow one dimension without re-platforming — every allowance can be extended on its own.',
		'summary_note' => 'The receipt updates live. Everything below is included no matter how you configure it.',
		'footnote'     => 'No setup fees, no contracts — plans can change or cancel at any time.',
	] );
}

/**
 * Brand page — palette documentation, type, usage rules and the asset kit.
 * Hex values here document the tokens in assets/css/theme.css; if a token
 * changes there, update it here too.
 */
function anchor_brand_kit() {
	return apply_filters( 'anchor_brand_kit', [
		'lede'   => 'The mark, wordmark, colour and type that make Anchor Hosting look like Anchor Hosting. Download the assets below — everything else on this page explains how to use them.',
		'colors' => [
			'light' => [
				[ 'name' => 'Navy',       'var' => '--navy',      'hex' => '#123E8C', 'use' => 'The brand colour. Mark, primary buttons, links.' ],
				[ 'name' => 'Ink',        'var' => '--text',      'hex' => '#15181D', 'use' => 'Headings and body text.' ],
				[ 'name' => 'Slate',      'var' => '--text-2',    'hex' => '#565C66', 'use' => 'Secondary text.' ],
				[ 'name' => 'Mist',       'var' => '--bg',        'hex' => '#F5F7FA', 'use' => 'Page background.' ],
				[ 'name' => 'Surface',    'var' => '--surface',   'hex' => '#FFFFFF', 'use' => 'Cards and panels.' ],
				[ 'name' => 'Border',     'var' => '--border',    'hex' => '#E3E7EE', 'use' => 'Hairlines and card edges.' ],
				[ 'name' => 'Good',       'var' => '--good',      'hex' => '#1C8A55', 'use' => 'Positive status.' ],
				[ 'name' => 'Warn',       'var' => '--warn',      'hex' => '#B0761B', 'use' => 'Caution status.' ],
				[ 'name' => 'Bad',        'var' => '--bad',       'hex' => '#BF3B2E', 'use' => 'Error status.' ],
			],
			'dark' => [
				[ 'name' => 'Sky',        'var' => '--navy',      'hex' => '#5C97F7', 'use' => 'The mark and actions on dark.' ],
				[ 'name' => 'Fog',        'var' => '--text',      'hex' => '#E9ECF1', 'use' => 'Headings and body text.' ],
				[ 'name' => 'Haze',       'var' => '--text-2',    'hex' => '#A3ACB9', 'use' => 'Secondary text.' ],
				[ 'name' => 'Depth',      'var' => '--bg',        'hex' => '#0B0E13', 'use' => 'Page background.' ],
				[ 'name' => 'Hull',       'var' => '--surface',   'hex' => '#141922', 'use' => 'Cards and panels.' ],
				[ 'name' => 'Seam',       'var' => '--border',    'hex' => '#242C39', 'use' => 'Hairlines and card edges.' ],
				[ 'name' => 'Good',       'var' => '--good',      'hex' => '#3FBE7F', 'use' => 'Positive status.' ],
				[ 'name' => 'Warn',       'var' => '--warn',      'hex' => '#E0A64A', 'use' => 'Caution status.' ],
				[ 'name' => 'Bad',        'var' => '--bad',       'hex' => '#EE7264', 'use' => 'Error status.' ],
			],
		],
		'usage'  => [
			'do'   => [
				'Use the bare navy mark on light surfaces, the white mark on navy, photos or dark surfaces.',
				'Scale the mark as a whole — the stroke weight is part of the drawing.',
				'Keep clearspace of at least half the mark&#8217;s height on every side.',
				'Set the wordmark in Plus Jakarta Sans Bold with −1% tracking, cap-height aligned to the mark.',
				'Use the rounded tile only where a square avatar or app icon is required.',
			],
			'dont' => [
				'Don&#8217;t redraw, outline, thicken or thin the anchor glyph.',
				'Don&#8217;t place the bare mark inside a tile of any other colour.',
				'Don&#8217;t retype the wordmark in another typeface or weight.',
				'Don&#8217;t introduce colours outside the palette on this page.',
				'Don&#8217;t use the mark smaller than 16px, or the lockup smaller than 24px tall.',
				'Don&#8217;t mix the retired 2015 logo with the current mark.',
			],
		],
	] );
}

/**
 * Hero copy.
 */
function anchor_hero() {
	return apply_filters( 'anchor_hero', [
		'flag'  => 'Hassle-free hosting for WordPress professionals',
		'since' => 'Since 2014',
		'title' => 'You build it.<br />I keep it running.',
		'lede'  => "I put as many layers as I can between your site and the server. Each one is someone, or now something, whose job is to deal with the server so you don't have to.",
	] );
}

/**
 * The home hero's layer stack, from "The Layers of Web Hosting": the layers
 * between a site and the server, top to bottom, and the problems that rise
 * from the server until the layer whose job it is stops them. Each claim is
 * from that post or "Cloudflare blocked PHP2Shell before PHP shipped a patch."
 * `icon` names an anchor_icon(); a threat's `item` is the line in its
 * layer's `list` that it lights up.
 */
function anchor_layers() {
	return apply_filters( 'anchor_layers', [
		'post'    => home_url( '/the-layers-of-web-hosting/' ),
		'label'  => 'The layers between you and the server',
		'ask'    => 'Who gets the 3 AM page?',
		// Top of the stack to the bottom.
		'layers' => [
			[
				'key'    => 'you',
				'tone'   => 'ink',
				'icon'   => 'site',
				'side'   => 'Your site',
				'name'   => 'You',
				'meta'   => 'Build the site, or bring the idea',
				'catch'  => 'Nothing reaches you',
				'who'    => 'Builder',
				'text'   => 'You build the site and work with your clients. Every layer under you exists so the server is never your problem.',
				'list'   => [
					[ 'Design, content, clients', 'yours' ],
					[ 'Server problems', 'handled by the layers below' ],
				],
			],
			[
				'key'    => 'anchor',
				'tone'   => 'violet',
				'icon'   => 'bot',
				'side'   => 'Anchor',
				'name'   => 'Austin + AI agents',
				'meta'   => 'Anchor Hosting',
				'catch'  => 'Catches crashes after updates',
				'who'    => 'Person + AI agents',
				'text'   => 'A person you can email, and AI agents on routines. They find problems, fix them and log what they did on your site’s timeline.',
				'list'   => [
					[ 'A crash after a plugin update', 'updated, rolled back or patched, then logged' ],
					[ 'Something no script saw coming', 'a person digs in' ],
				],
			],
			[
				'key'    => 'captaincore',
				'tone'   => 'navy',
				'icon'   => 'wheel',
				'name'   => 'CaptainCore',
				'meta'   => 'The platform behind Anchor',
				'catch'  => 'Catches backdoors, bad updates',
				'who'    => 'Software I run',
				'text'   => 'Runs updates on schedule with visual checks, takes nightly backups and compares plugin files across every site in the fleet.',
				'list'   => [
					[ 'A backdoored plugin update', 'caught by comparing files across the fleet' ],
					[ 'A layout broken by an update', 'flagged by visual checks' ],
				],
			],
			[
				'key'    => 'cloudflare',
				'tone'   => 'warn',
				'icon'   => 'cloud',
				'name'   => 'Cloudflare',
				'meta'   => 'Firewall at the edge',
				'catch'  => 'Catches PHP2Shell, bad bots',
				'who'    => 'Edge network',
				'text'   => 'Every Anchor site is served through Cloudflare. Its firewall sees each request before it reaches PHP, and can stop it there.',
				'list'   => [
					[ 'PHP2Shell', 'blocked before PHP shipped a patch' ],
					[ 'Bad bot traffic', 'filtered at the edge' ],
				],
			],
			[
				'key'    => 'kinsta',
				'tone'   => 'good',
				'icon'   => 'host',
				'name'   => 'Kinsta',
				'meta'   => 'Managed host',
				'catch'  => 'Catches outages, unpatched PHP',
				'who'    => 'Engineers on call',
				'text'   => 'Kinsta runs the servers underneath, with engineers whose job is to keep them healthy around the clock.',
				'list'   => [
					[ 'Unpatched PHP', 'patched builds rolled across the network' ],
					[ 'Server trouble at 3 AM', 'their engineers are on call' ],
				],
			],
			[
				'key'    => 'server',
				'tone'   => 'mute',
				'icon'   => 'server',
				'name'   => 'Server',
				'meta'   => 'In a cloud data center',
				'catch'  => 'Someone else’s problem',
				'who'    => 'Data center',
				'text'   => 'The actual hardware, in a cloud provider’s data center. With five layers above it, it’s someone else’s problem.',
				'list'   => [
					[ 'Hardware, power, network', 'the data center' ],
					[ 'Everything else', 'the layers above' ],
				],
			],
		],
		// Problems that rise from the server until a layer stops them. `item` is
		// the line in that layer's list it matches.
		'threats' => [
			[ 'label' => 'PHP2Shell', 'layer' => 'cloudflare', 'item' => 0, 'done' => 'Blocked', 'line' => 'PHP2Shell — blocked at Cloudflare before PHP shipped a patch.' ],
			[ 'label' => 'Crash after an update', 'layer' => 'anchor', 'item' => 0, 'done' => 'Rolled back', 'line' => 'A crash after a plugin update — rolled back by an agent and logged on your timeline.' ],
			[ 'label' => 'Backdoored plugin', 'layer' => 'captaincore', 'item' => 0, 'done' => 'Caught', 'line' => 'A backdoored plugin update — caught by comparing files across every site.' ],
			[ 'label' => 'Unpatched PHP', 'layer' => 'kinsta', 'item' => 0, 'done' => 'Patched', 'line' => 'Unpatched PHP — Kinsta rolled patched builds across its network.' ],
			[ 'label' => 'Bad bots', 'layer' => 'cloudflare', 'item' => 1, 'done' => 'Filtered', 'line' => 'Bad bot traffic — filtered at Cloudflare before it reaches PHP.' ],
			[ 'label' => 'Broken layout', 'layer' => 'captaincore', 'item' => 1, 'done' => 'Flagged', 'line' => 'A layout broken by an update — flagged by visual checks.' ],
			[ 'label' => 'Server fault, 3 AM', 'layer' => 'kinsta', 'item' => 1, 'done' => 'Handled', 'line' => 'A server fault at 3 AM — Kinsta’s engineers are on call.' ],
			[ 'label' => 'Something odd', 'layer' => 'anchor', 'item' => 1, 'done' => 'Looked at', 'line' => 'Something no script saw coming — a person digs in.' ],
		],
	] );
}

/**
 * The "Needs attention" dashboard panel in the hero.
 *
 * Mirrors the CaptainCore v3 home screen's all-clear state: on a normal
 * morning the feed is empty — that IS the product. Rows with `clear` are
 * the empty-state row and don't count toward the badge.
 */
function anchor_attention_rows() {
	return apply_filters( 'anchor_attention_rows', [
		[
			'clear'       => true,
			'tone'        => 'good',
			'label'       => 'All clear, nothing needs attention',
			'action'      => 'View sites',
			'action_tone' => 'good',
		],
	] );
}

/**
 * The "Handled for you" feed under the all-clear row — the same numbers the
 * old to-do rows carried, recast as work that already happened.
 */
function anchor_handled_rows() {
	return apply_filters( 'anchor_handled_rows', [
		[
			'label' => 'Security threats patched',
			'meta'  => 'Fleet-wide, before anyone asks',
			'time'  => 'today',
		],
		[
			'label' => 'Plugins, themes and core updated',
			'meta'  => 'Every site, on schedule',
			'time'  => 'daily',
		],
		[
			'label' => 'Backups verified',
			'meta'  => 'Offsite, restorable anytime',
			'time'  => 'nightly',
		],
	] );
}

function anchor_glance_rows() {
	return apply_filters( 'anchor_glance_rows', [
		[ 'label' => 'Updates',        'value' => 'automatic' ],
		[ 'label' => 'Backups',        'value' => 'nightly' ],
		[ 'label' => 'Security scans', 'value' => 'continuous' ],
		[ 'label' => 'Migrations',     'value' => 'free' ],
	] );
}

function anchor_stats() {
	return apply_filters( 'anchor_stats', [
		[ 'value' => '3,000', 'label' => 'Sites under management', 'icon' => 'wheel' ],
		[ 'value' => '800+',   'label' => 'Customers since 2014', 'icon' => 'buoy' ],
		[ 'value' => '20+',    'label' => 'Plugin vulnerabilities disclosed', 'icon' => 'shield', 'modal' => 'cve-modal' ],
		[ 'value' => '3+',     'label' => 'Backdoor operations uncovered', 'icon' => 'bug', 'url' => home_url( '/tag/security-research/' ) ],
	] );
}

/**
 * Published CVE reports, from the same JSON feed austinginder.com renders.
 *
 * Cached in a transient for 12 hours; returns an empty array (and the
 * stat degrades to plain text) if the feed is unreachable.
 *
 * @return array{cves: array, total: int, wordfence_researcher_url: string, patchstack_researcher_url: string}|array
 */
function anchor_cve_reports() {
	$feed_url = apply_filters(
		'anchor_cve_reports_url',
		add_query_arg(
			'v',
			gmdate( 'YmdH' ),
			'https://austinginder.com/content/1/themes/austinginder-v2/assets/data/cve-reports.json'
		)
	);

	$cached = get_transient( 'anchor_cve_reports' );
	if ( is_array( $cached ) ) {
		return $cached;
	}

	$response = wp_remote_get( $feed_url, [ 'timeout' => 5 ] );
	if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
		// Cache the miss briefly so a dead feed doesn't slow every pageload.
		set_transient( 'anchor_cve_reports', [], 15 * MINUTE_IN_SECONDS );
		return [];
	}

	$data = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( empty( $data['cves'] ) || ! is_array( $data['cves'] ) ) {
		set_transient( 'anchor_cve_reports', [], 15 * MINUTE_IN_SECONDS );
		return [];
	}

	set_transient( 'anchor_cve_reports', $data, 12 * HOUR_IN_SECONDS );
	return $data;
}

/**
 * The three "arrangement" cards. `icon` is a filename in assets/icons/.
 */
function anchor_arrangement_cards() {
	return apply_filters( 'anchor_arrangement_cards', [
		[
			'icon'  => 'captain.svg',
			'alt'   => 'Captain at the helm',
			'title' => 'Hands-off',
			'text'  => 'DNS, domains, migrations, updates, security. Hand it off and it gets done. No portal diving, no plugin wrangling, no vendor ping-pong.',
		],
		[
			'icon'  => 'lighthouse.svg',
			'alt'   => 'Lighthouse',
			'title' => 'Proactive',
			'text'  => 'Security scanning, uptime monitoring and performance checks run continuously. Issues get caught and fixed before a client emails you about them.',
		],
		[
			'icon'  => 'proactive.svg',
			'alt'   => 'Charted course',
			'title' => 'Complete',
			'text'  => 'Plugin, theme and core updates on schedule. Nightly backups to redundant storage. Premium licenses included. No extra tools to buy.',
		],
	] );
}

/**
 * Dashboard preview — Austin's own sites (not customer domains).
 *
 * Names, URLs and visits are real. Core / theme / plugins are a staged
 * filter-demo set so + Filter looks like the product (latest core on
 * almost every row, one site a version behind, a small plugin/theme
 * vocabulary) rather than a dump of whatever is actually installed.
 * Screenshots and environments still overlay from CaptainCore when a
 * matching site exists. Visits overlay from Fathom (transient, 6h).
 */
function anchor_fleet_row_defaults() {
	return [
		[
			'site'      => 'minnadmin.com',
			'owner'     => 'Minn Admin',
			'url'       => 'https://minnadmin.com',
			'envs'      => [ 'Prod' ],
			'core'      => '7.0.3',
			'visits_n'  => 1272,
			'theme'     => 'astra',
			'fathom_id' => 'QFFNVRHW',
			'plugins'   => [
				'woocommerce'  => [ 'v' => '10.1.4', 's' => 'active' ],
				'gravityforms' => [ 'v' => '2.9.3', 's' => 'active' ],
			],
		],
		[
			'site'      => 'disembark.host',
			'owner'     => 'Disembark',
			'url'       => 'https://disembark.host',
			'envs'      => [ 'Prod' ],
			'core'      => '7.0.3',
			'visits_n'  => 12,
			'theme'     => 'astra',
			'fathom_id' => 'PMKXMQVJ',
			'plugins'   => [
				'woocommerce'         => [ 'v' => '10.0.2', 's' => 'active' ],
				'the-events-calendar' => [ 'v' => '6.9.1', 's' => 'active' ],
			],
		],
		[
			'site'      => 'wpregistry.io',
			'owner'     => 'WP Registry',
			'url'       => 'https://wpregistry.io',
			'envs'      => [ 'Prod' ],
			'core'      => '7.0.2',
			'visits_n'  => 0,
			'theme'     => 'bricks',
			'fathom_id' => 'QAQDOUCP',
			'plugins'   => [
				'woocommerce'  => [ 'v' => '10.1.2', 's' => 'active' ],
				'gravityforms' => [ 'v' => '2.9.3', 's' => 'inactive' ],
			],
		],
		[
			'site'      => 'captaincore.io',
			'owner'     => 'CaptainCore',
			'url'       => 'https://captaincore.io',
			'envs'      => [ 'Prod', 'Staging' ],
			'core'      => '7.0.3',
			'visits_n'  => 48,
			'theme'     => 'bricks',
			'fathom_id' => 'WCPXOTGO',
			'plugins'   => [
				'woocommerce' => [ 'v' => '10.1.4', 's' => 'active' ],
				'wordfence'   => [ 'v' => '8.1.0', 's' => 'active' ],
				'rank-math'   => [ 'v' => '1.0.230', 's' => 'active' ],
			],
		],
		[
			'site'      => 'cove.run',
			'owner'     => 'Cove',
			'url'       => 'https://cove.run',
			'envs'      => [ 'Prod' ],
			'core'      => '7.0.3',
			'visits_n'  => 74,
			'theme'     => 'astra',
			'fathom_id' => 'RDOTPKPA',
			'plugins'   => [
				'woocommerce'  => [ 'v' => '10.1.4', 's' => 'active' ],
				'gravityforms' => [ 'v' => '2.9.3', 's' => 'active' ],
			],
		],
		[
			'site'      => 'wpbeacon.io',
			'owner'     => 'WP Beacon',
			'url'       => 'https://wpbeacon.io',
			'envs'      => [ 'Prod' ],
			'core'      => '7.0.3',
			'visits_n'  => 351,
			'theme'     => 'generatepress',
			'fathom_id' => 'AXGGNMQC',
			'plugins'   => [
				'woocommerce' => [ 'v' => '10.1.4', 's' => 'active' ],
				'wordfence'   => [ 'v' => '8.1.0', 's' => 'active' ],
			],
		],
	];
}

function anchor_fleet_rows() {
	static $rows = null;
	if ( null !== $rows ) {
		return $rows;
	}

	$live = anchor_fleet_live_overlay();
	$out  = [];
	foreach ( anchor_fleet_row_defaults() as $row ) {
		$key = $row['site'];
		if ( isset( $live[ $key ] ) && is_array( $live[ $key ] ) ) {
			$row = array_merge( $row, $live[ $key ] );
		}
		$row['visits'] = number_format( (int) ( $row['visits_n'] ?? 0 ) );
		if ( empty( $row['url'] ) ) {
			$row['url'] = 'https://' . $row['site'];
		}
		$out[] = $row;
	}

	usort( $out, static function ( $a, $b ) {
		return strcasecmp( $a['site'], $b['site'] );
	} );

	$rows = apply_filters( 'anchor_fleet_rows', $out );
	return $rows;
}

/**
 * Overlay live CaptainCore + Fathom data onto the preview rows.
 *
 * CaptainCore reads are local SQL. Fathom visits ride a 6-hour transient;
 * a miss schedules a refresh and the hardcoded weekly snapshot is used
 * until it lands, so a cache miss never blocks the homepage.
 */
function anchor_fleet_live_overlay() {
	$overlay = anchor_fleet_captaincore_overlay();
	$visits  = get_transient( 'anchor_theme_fleet_visits' );

	if ( ! is_array( $visits ) ) {
		if ( class_exists( '\CaptainCore\Remote\Fathom' ) && ! get_transient( 'anchor_theme_fleet_visits_lock' ) ) {
			set_transient( 'anchor_theme_fleet_visits_lock', 1, 2 * MINUTE_IN_SECONDS );
			if ( ! wp_next_scheduled( 'anchor_theme_refresh_fleet_visits' ) ) {
				wp_schedule_single_event( time(), 'anchor_theme_refresh_fleet_visits' );
			}
		}
		$visits = [];
	}

	foreach ( $visits as $site => $n ) {
		if ( ! isset( $overlay[ $site ] ) ) {
			$overlay[ $site ] = [];
		}
		$overlay[ $site ]['visits_n'] = (int) $n;
	}

	return $overlay;
}

function anchor_fleet_captaincore_overlay() {
	$cached = get_transient( 'anchor_theme_fleet_cc' );
	if ( is_array( $cached ) ) {
		return $cached;
	}

	if ( ! class_exists( '\CaptainCore\Sites' ) || ! class_exists( '\CaptainCore\Environments' ) ) {
		return [];
	}

	$defaults = anchor_fleet_row_defaults();
	$names    = array_column( $defaults, 'site' );
	$sites    = \CaptainCore\Sites::where( [ 'name' => $names ] );
	if ( empty( $sites ) ) {
		return [];
	}

	$by_name = [];
	$ids     = [];
	foreach ( $sites as $site ) {
		$by_name[ $site->name ] = $site;
		$ids[]                  = $site->site_id;
	}

	$envs_all = \CaptainCore\Environments::where( [ 'site_id' => $ids ] );
	$by_site  = [];
	foreach ( (array) $envs_all as $env ) {
		$by_site[ $env->site_id ][] = $env;
	}

	$upload = rtrim( (string) get_option( 'options_remote_upload_uri' ), '/' );
	$out    = [];

	foreach ( $defaults as $row ) {
		$site = $by_name[ $row['site'] ] ?? null;
		if ( ! $site || empty( $by_site[ $site->site_id ] ) ) {
			continue;
		}

		$prod     = null;
		$env_chip = [];
		foreach ( $by_site[ $site->site_id ] as $env ) {
			$label = ( 'Production' === $env->environment ) ? 'Prod' : $env->environment;
			if ( $label ) {
				$env_chip[] = $label;
			}
			if ( 'Production' === $env->environment ) {
				$prod = $env;
			}
		}
		if ( ! $prod ) {
			$prod = $by_site[ $site->site_id ][0];
		}

		$details = json_decode( (string) $prod->details );
		$base    = ( is_object( $details ) && ! empty( $details->screenshot_base ) ) ? $details->screenshot_base : '';
		$shot    = ( $base && $upload ) ? "{$upload}/{$site->site}_{$site->site_id}/production/screenshots/{$base}_thumb-100.jpg" : '';

		// Core / theme / plugins stay staged on the row (the filter demo).
		// Only screenshot + environments come from the live site.
		$entry = [
			'envs' => $env_chip ?: $row['envs'],
		];
		if ( $shot ) {
			$entry['screenshot'] = $shot;
		}
		$out[ $row['site'] ] = $entry;
	}

	set_transient( 'anchor_theme_fleet_cc', $out, HOUR_IN_SECONDS );
	return $out;
}

function anchor_fleet_refresh_visits() {
	if ( ! class_exists( '\CaptainCore\Remote\Fathom' ) ) {
		return;
	}

	$from = gmdate( 'Y-m-d', strtotime( '-7 days' ) );
	$to   = gmdate( 'Y-m-d' );
	$out  = [];

	foreach ( anchor_fleet_row_defaults() as $row ) {
		if ( empty( $row['fathom_id'] ) ) {
			continue;
		}
		$res = \CaptainCore\Remote\Fathom::get(
			'aggregations',
			[
				'entity'     => 'pageview',
				'entity_id'  => $row['fathom_id'],
				'aggregates' => 'visits,uniques,pageviews',
				'date_from'  => $from,
				'date_to'    => $to,
			]
		);
		if ( is_array( $res ) && isset( $res[0]->visits ) ) {
			$out[ $row['site'] ] = (int) $res[0]->visits;
		}
	}

	if ( $out ) {
		set_transient( 'anchor_theme_fleet_visits', $out, 6 * HOUR_IN_SECONDS );
	}
	delete_transient( 'anchor_theme_fleet_visits_lock' );
}
add_action( 'anchor_theme_refresh_fleet_visits', 'anchor_fleet_refresh_visits' );

/**
 * Dashboard preview — the fleet filter bar. Facets and counts are derived
 * from the preview rows so they stay honest as the sites change. No default
 * chips: the table opens showing every site.
 */
function anchor_fleet_filters() {
	$rows = anchor_fleet_rows();

	$plugin_n = [];
	$theme_n  = [];
	$core_n   = [];
	$subs     = [];

	foreach ( $rows as $row ) {
		$theme = $row['theme'] ?? '';
		$core  = $row['core'] ?? '';
		if ( $theme ) {
			$theme_n[ $theme ] = ( $theme_n[ $theme ] ?? 0 ) + 1;
		}
		if ( $core ) {
			$core_n[ $core ] = ( $core_n[ $core ] ?? 0 ) + 1;
		}
		foreach ( ( $row['plugins'] ?? [] ) as $slug => $info ) {
			$plugin_n[ $slug ] = ( $plugin_n[ $slug ] ?? 0 ) + 1;
			if ( ! isset( $subs[ $slug ] ) ) {
				$subs[ $slug ] = [ 'versions' => [], 'statuses' => [] ];
			}
			$ver = $info['v'] ?? '';
			$st  = $info['s'] ?? 'inactive';
			if ( $ver ) {
				$subs[ $slug ]['versions'][ $ver ] = ( $subs[ $slug ]['versions'][ $ver ] ?? 0 ) + 1;
			}
			$subs[ $slug ]['statuses'][ $st ] = ( $subs[ $slug ]['statuses'][ $st ] ?? 0 ) + 1;
		}
	}

	arsort( $plugin_n );
	$plugin_n = array_slice( $plugin_n, 0, 6, true );
	arsort( $theme_n );
	arsort( $core_n );

	$opt = static function ( $map ) {
		$out = [];
		foreach ( $map as $name => $count ) {
			$out[] = [ 'name' => (string) $name, 'count' => (int) $count ];
		}
		return $out;
	};

	$sub_out = [];
	foreach ( $plugin_n as $slug => $_ ) {
		if ( empty( $subs[ $slug ] ) ) {
			continue;
		}
		arsort( $subs[ $slug ]['versions'] );
		$sub_out[ $slug ] = [
			'versions' => $opt( $subs[ $slug ]['versions'] ),
			'statuses' => $opt( $subs[ $slug ]['statuses'] ),
		];
	}

	return apply_filters( 'anchor_fleet_filters', [
		'search' => 'Filter sites…',
		'total'  => count( $rows ),
		'chips'  => [],
		'facets' => [
			'plugin' => [
				'label'   => 'Plugin',
				'options' => $opt( $plugin_n ),
			],
			'theme'  => [
				'label'   => 'Theme',
				'options' => $opt( $theme_n ),
			],
			'core'   => [
				'label'   => 'Core',
				'options' => $opt( $core_n ),
			],
		],
		'subs'   => $sub_out,
	] );
}

function anchor_threats() {
	return apply_filters( 'anchor_threats', [
		[ 'sev' => 'critical', 'cve' => 'CVE-2026-1188', 'name' => 'Arbitrary file upload in form builder',      'affected' => '412 sites affected',   'status' => 'Patched' ],
		[ 'sev' => 'critical', 'cve' => 'CVE-2026-0977', 'name' => 'Privilege escalation in membership add-on',  'affected' => '38 sites affected',    'status' => 'Patched' ],
		[ 'sev' => 'high',     'cve' => 'CVE-2026-0844', 'name' => 'Stored XSS in slider library',               'affected' => '1,204 sites affected', 'status' => 'Patched' ],
		[ 'sev' => 'high',     'cve' => 'CVE-2026-0712', 'name' => 'Unauthenticated option update',              'affected' => '96 sites affected',    'status' => 'Patched' ],
		[ 'sev' => 'medium',   'cve' => 'CVE-2026-0655', 'name' => 'Open redirect in SEO plugin',                'affected' => '1,271 sites affected', 'status' => 'Patched' ],
	] );
}

/**
 * Terminal pane — environments the mock @ picker can target, one per
 * fleet-row env (Prod, and Staging where the row has it).
 */
function anchor_terminal_targets() {
	$out = [];
	foreach ( anchor_fleet_rows() as $row ) {
		foreach ( $row['envs'] as $env ) {
			$out[] = [
				'id'      => $row['site'] . ':' . $env,
				'site'    => $row['site'],
				'env'     => $env,
				'label'   => $row['site'] . ' · ' . $env,
				'url'     => $row['url'] ?? ( 'https://' . $row['site'] ),
				'core'    => $row['core'],
				'plugins' => $row['plugins'] ?? [],
			];
		}
	}
	return apply_filters( 'anchor_terminal_targets', $out );
}

/**
 * Cookbook recipes for the mock terminal. Clicking one fills the input
 * (v3 never auto-runs). Commands are real WP-CLI; the selected targets
 * are what scopes them, not a fake --sites=all flag.
 */
function anchor_terminal_recipes() {
	return apply_filters( 'anchor_terminal_recipes', [
		[ 'title' => 'List active plugins', 'content' => 'wp plugin list --status=active', 'sub' => 'public recipe' ],
		[ 'title' => 'WordPress version',   'content' => 'wp core version',                'sub' => 'public recipe' ],
		[ 'title' => 'Home URL',            'content' => 'wp option get home',             'sub' => 'public recipe' ],
		[ 'title' => 'Update all plugins',  'content' => 'wp plugin update --all',         'sub' => 'public recipe' ],
	] );
}

function anchor_console_tabs() {
	return apply_filters( 'anchor_console_tabs', [
		'fleet'    => [ 'label' => 'Fleet',    'url' => 'anchor.host/account/sites' ],
		'security' => [ 'label' => 'Security', 'url' => 'anchor.host/account/security' ],
		'terminal' => [ 'label' => 'Terminal', 'url' => 'anchor.host/account/console' ],
	] );
}

/**
 * Infrastructure partner cards.
 */
function anchor_infrastructure() {
	return apply_filters( 'anchor_infrastructure', [
		[ 'kind' => 'Hosting',           'name' => 'Kinsta',           'icon' => 'kinsta.svg',     'url' => 'https://kinsta.com' ],
		[ 'kind' => 'Stats',             'name' => 'Fathom Analytics', 'icon' => 'fathom.svg',     'url' => 'https://usefathom.com' ],
		[ 'kind' => 'Longterm backups',  'name' => 'Backblaze B2',     'icon' => 'backblaze.svg',  'url' => 'https://www.backblaze.com/cloud-storage' ],
		[ 'kind' => 'DNS',               'name' => 'Constellix',       'icon' => 'constellix.svg', 'url' => 'https://constellix.com' ],
	] );
}

/**
 * Free tools section on the home page. All are made by Anchor and free
 * for anyone, Anchor customer or not. `icon` is a filename in assets/icons/.
 * An item with `terminal` lines takes the full row, with the terminal beside
 * its copy; the rest sit two across. Terminal lines are what the tool really
 * prints, trimmed. `type` is cmd, ok or empty.
 */
function anchor_free_tools() {
	return apply_filters( 'anchor_free_tools', [
		'eyebrow' => 'Free tools',
		'title'   => 'Free for everyone. Hosted here or not.',
		'lede'    => 'Three WordPress tools I build and give away. No license keys. No accounts. Download and go.',
		'perks'   => [ 'Free', 'No license key', 'No account' ],
		'items'   => [
			[
				'kind'   => 'Local development',
				'name'   => 'Cove',
				'icon'   => 'cove.svg',
				'text'   => 'Run WordPress on your own computer. One command adds a site, ready to work on.',
				'points' => [
					'HTTPS on every local site',
					'A database made for each site',
					'Outgoing email caught, never sent',
				],
				'meta'   => "macOS\u{00A0}·\u{00A0}Linux\u{00A0}·\u{00A0}WSL2",
				'label'  => 'Get Cove',
				'url'    => 'https://cove.run',
				'terminal' => [
					[ 'type' => 'cmd', 'text' => 'cove add myblog' ],
					[ 'type' => '', 'text' => 'Creating wordpress site: myblog.localhost' ],
					[ 'type' => '', 'text' => 'Creating database: cove_myblog' ],
					[ 'type' => '', 'text' => 'Installing WordPress...' ],
					[ 'type' => 'ok', 'text' => "Site 'myblog.localhost' created successfully!" ],
					[ 'type' => '', 'text' => 'URL: https://myblog.localhost/wp-admin' ],
				],
			],
			[
				'kind'   => 'Moving WordPress',
				'name'   => 'Disembark',
				'icon'   => 'disembark.svg',
				'text'   => 'Move a site to a new host, push staging live or pack a backup zip. Free, with no size cap.',
				'points' => [
					'Server to server, nothing in the middle',
					'Every old URL rewritten, even serialized',
					'A restore point before every change',
				],
				'meta'   => "WordPress plugin\u{00A0}·\u{00A0}Open source",
				'label'  => 'Get Disembark',
				'url'    => 'https://disembark.host',
			],
			[
				'kind'   => 'Spam protection',
				'name'   => 'Breakwater',
				'icon'   => 'breakwater.svg',
				'text'   => 'Stops spam on the forms you already use. Comes with every Anchor plan, and anyone can download it.',
				'points' => [
					'Gravity Forms, WPForms and more',
					'Runs entirely on your own site',
					'Nothing it holds is ever lost',
				],
				'meta'   => "WordPress plugin\u{00A0}·\u{00A0}Open source",
				'label'  => 'Get Breakwater',
				'url'    => 'https://breakwater.run',
			],
		],
	] );
}

/**
 * Customer quotes — verbatim excerpts from public Google reviews and
 * LinkedIn recommendations of Anchor Hosting. Trim by dropping whole
 * sentences, never by rewording. `url` (optional) links the name.
 */
function anchor_quotes() {
	return apply_filters( 'anchor_quotes', [
		[
			'text' => "We feel very confident in setting up our client's websites on Anchor's platform. A truly stress free hosting solution for agency owners looking to give their clients a great experience.",
			'name'   => 'Caleb Towers',
			'role'   => '★★★★★ · Google review',
			'avatar' => get_theme_file_uri( 'assets/img/quotes/caleb-towers.png' ),
		],
		[
			'text' => 'I highly recommend Anchor Hosting to my clients and network partners for WordPress web hosting. Owned by Austin Ginder, who is both local and exceptionally knowledgeable, Anchor Hosting has been invaluable for troubleshooting and handling server-side issues.',
			'name'   => 'Matt Brubaker',
			'role'   => "WordPress developer & designer\u{00A0}·\u{00A0}LinkedIn",
			'avatar' => get_theme_file_uri( 'assets/img/quotes/matt-brubaker.jpg' ),
			'url'    => 'https://mattbru.me',
		],
		[
			'text' => 'Anchor Hosting is the only hosting company I recommend. I have my website there, along with several of my clients. Austin is responsive and results-oriented.',
			'name'   => 'Justin Quinn',
			'role'   => '★★★★★ · Google review',
			'avatar' => get_theme_file_uri( 'assets/img/quotes/justin-quinn.png' ),
		],
		[
			'text' => "I can't say enough wonderful things about Austin and Anchor Hosting. I am left completely worry-free when I use Anchor for website hosting, both on my site and for clients' sites. All the back-end techy stuff is handled, particularly plugin management which can be a real pain.",
			'name'   => 'Susan Harper',
			'role'   => "Marketing communications partner\u{00A0}·\u{00A0}LinkedIn",
			'avatar' => get_theme_file_uri( 'assets/img/quotes/susan-harper.jpg' ),
			'url'    => 'https://sharpernet.com',
		],
		[
			'text' => 'Migrating our sites to Anchor Hosting was a breeze, off to great start. And the dashboard is super simple and user friendly! Highly recommend Austin.',
			'name'   => 'Michael Leone',
			'role'   => '★★★★★ · Google review',
			'avatar' => get_theme_file_uri( 'assets/img/quotes/michael-leone.jpg' ),
		],
	] );
}

/**
 * Heading above the customer quotes.
 */
function anchor_quotes_head() {
	return apply_filters( 'anchor_quotes_head', [
		'eyebrow' => 'Customers',
		'title'   => 'From people who host here.',
	] );
}

/**
 * Leave-a-review card rendered in the last cell of the quotes grid.
 */
function anchor_quotes_cta() {
	return apply_filters( 'anchor_quotes_cta', [
		'title' => 'Hosting with Anchor?',
		'body'  => 'A short review helps other WordPress folks find us.',
		'links' => [
			[ 'label' => 'Review on Google', 'url' => 'https://g.page/r/CV-qWIv9dGpKEBE/review' ],
			[ 'label' => 'Recommend on LinkedIn', 'url' => 'https://www.linkedin.com/in/austinginder/' ],
		],
	] );
}

/**
 * Homepage FAQ. Answers may contain a small HTML subset (links, emphasis);
 * the JSON-LD strip is generated from the same strings.
 *
 * @return array{eyebrow:string,title:string,lede:string,items:array<int,array{q:string,a:string}>}
 */
function anchor_faq() {
	return apply_filters( 'anchor_faq', [
		'eyebrow' => 'FAQ',
		'title'   => 'Fair questions.',
		'lede'    => 'The ones people actually ask before handing over a fleet.',
		'items'   => [
			[
				'q' => 'Do you provide email hosting?',
				'a' => 'We don\'t host mailboxes, but we do help with email. Forwarding is free, so info@yourdomain.com can go to an inbox you already have. If you want a real email account, pick any provider and we\'ll help you set it up. We recommend <a href="https://join.fastmail.com/9713c1ff" target="_blank" rel="noopener sponsored">Fastmail</a>. Email sent by your website goes out through Mailgun, included with your hosting. <a href="' . home_url( '/email/' ) . '">See what we do and don\'t do for email</a>.',
			],
			[
				'q' => 'Who answers when I write in?',
				'a' => 'Austin Ginder. Anchor has been run out of Lancaster, Pennsylvania since 2014. No support tiers, no offshore first line. The person who answers your email is the person who built the platform.',
			],
			[
				'q' => 'Where are the sites actually hosted?',
				'a' => 'On <a href="https://kinsta.com" target="_blank" rel="noopener">Kinsta</a>, with DNS on <a href="https://constellix.com" target="_blank" rel="noopener">Constellix</a> and long-term backups on <a href="https://www.backblaze.com/cloud-storage" target="_blank" rel="noopener">Backblaze B2</a>. Enterprise providers, chosen and managed for you. No reseller markup games.',
			],
			[
				'q' => 'Will you migrate my existing sites?',
				'a' => 'Yes, and it\'s free with every plan. I\'ll move the sites, not you. Most agencies are fully moved within a week.',
			],
			[
				'q' => 'What\'s included besides the server?',
				'a' => 'Automated plugin, theme and core updates. Nightly backups. Continuous security scanning. HTTPS on every domain. Premium plugin and theme licenses. Personal support. The dashboard is included, and the platform behind it (<a href="https://captaincore.io">CaptainCore</a>) is open source.',
			],
			[
				'q' => 'Is this for agencies, or can I host one site?',
				'a' => 'Both. Plans start at one site. The product is built for people who manage everyone else\'s WordPress: agencies, freelancers, and in-house teams who want the fleet in one place.',
			],
			[
				'q' => 'What happens if something happens to you?',
				'a' => 'A one-person host raises a fair question. There is a documented plan, escrowed access and a partner ready to take the helm. Written down, not implied. <a href="' . home_url( '/the-bus-factor-plan/' ) . '">Read the bus factor plan</a>.',
			],
			[
				'q' => 'Can I take my sites with me if I leave?',
				'a' => 'Yes. CaptainCore, the platform behind the dashboard, is open source. Take it with you if you ever leave. Most people do not.',
			],
			[
				'q' => 'How do updates and backups actually run?',
				'a' => 'Nightly backups go to redundant Backblaze B2 storage and are restorable per file. Plugin, theme and core updates run on a schedule: staging first, then production. When a serious vulnerability lands, the patch deploys to every affected site in parallel, not one support ticket at a time.',
			],
			[
				'q' => 'How is this priced?',
				'a' => 'By sites, storage and pageviews. Four plans from $20 a month, billed monthly, quarterly or yearly. Extra sites, storage and pageviews are add-ons if you outgrow a plan. The <a href="' . home_url( '/plans/' ) . '">plans page</a> has a calculator.',
			],
		],
	] );
}

/**
 * Allowed HTML inside FAQ answers.
 */
function anchor_faq_allowed_html() {
	return [
		'a'      => [
			'href'   => true,
			'target' => true,
			'rel'    => true,
		],
		'em'     => [],
		'strong' => [],
		'code'   => [],
		'br'     => [],
	];
}

function anchor_about_cards() {
	return apply_filters( 'anchor_about_cards', [
		[
			'title' => 'The bus factor plan',
			'body'  => 'A one-person host raises a fair question. There is a documented plan, escrowed access and a partner ready to take the helm.',
			'href'  => home_url( '/the-bus-factor-plan/' ),
		],
		[
			'title' => 'Open source',
			'body'  => 'CaptainCore, the platform behind the dashboard, is open source. Take it with you if you ever leave. Most people do not.',
			'href'  => 'https://captaincore.io',
		],
		[
			'title' => 'Giving back',
			'body'  => 'A share of revenue goes back to the WordPress ecosystem and to Lancaster nonprofits. Hosting money should stay useful.',
			'href'  => home_url( '/giving-back/' ),
		],
	] );
}

function anchor_sponsors() {
	return apply_filters( 'anchor_sponsors', [
		[
			'name'   => 'Aaron Jorbin',
			'handle' => 'aaronjorbin',
			'blurb'  => 'Independent WordPress core committer. Current priorities: build/test tools, PHP compatibility, minor releases, and security.',
		],
		[
			'name'   => 'Alain Schlesser',
			'handle' => 'schlessera',
			'blurb'  => 'Maintainer of WP-CLI, the command-line interface for WordPress, and a WordPress core contributor.',
		],
		[
			'name'   => 'Carl Alexander',
			'handle' => 'carlalexander',
			'blurb'  => 'WordPress engineer and educator. Helps keep independent open source work sustainable.',
		],
		[
			'name'   => 'Jonny Harris',
			'handle' => 'spacedmonkey',
			'blurb'  => 'WordPress core committer, working on the performance project.',
		],
	] );
}

function anchor_security_cards() {
	return apply_filters( 'anchor_security_cards', [
		[ 'tag' => 'daily',    'title' => 'Vulnerability scanning', 'body' => 'Every plugin, theme and core version checked against live vulnerability feeds. Affected sites are identified fleet-wide in minutes.' ],
		[ 'tag' => 'nightly',  'title' => 'File checksums',         'body' => 'Core, plugin and theme files verified against WordPress.org. Anything modified gets flagged and diffed.' ],
		[ 'tag' => 'nightly',  'title' => 'Offsite backups',        'body' => 'Full site and database snapshots to redundant Backblaze B2 storage, retained long-term and restorable per file.' ],
		[ 'tag' => 'always',   'title' => 'Uptime monitoring',      'body' => 'Global probes on every production environment. Downtime is investigated before the first client notices.' ],
		[ 'tag' => 'always',   'title' => 'HTTPS everywhere',       'body' => 'Certificates issued, renewed and enforced automatically across every domain and subdomain.' ],
		[ 'tag' => 'on event', 'title' => 'Fleet-wide patching',    'body' => 'When a serious vulnerability lands, the patch deploys to every affected site in parallel, not one support ticket at a time.' ],
	] );
}

/* --------------------------------------------------------------------------
 * Recommendations — one page replacing the old Websites / Plugins / Themes
 * trio. Section copy, the directory of web professionals, the premium
 * plugin licenses and the theme picks all live here.
 * ----------------------------------------------------------------------- */

function anchor_recommendations() {
	return apply_filters( 'anchor_recommendations', [
		'eyebrow' => 'Recommendations',
		'lede'    => 'Anchor\'s focus is hosting. When a project needs someone to design or build the site, or you\'re deciding what to build it with, these are the people and tools I point folks to.',
		'pros'    => [
			'id'      => 'web-professionals',
			'eyebrow' => 'Directory',
			'title'   => 'Web professionals I trust.',
			'lede'    => 'Designers, developers, writers and marketers who do good work. Most of them build on Anchor. None of them pay to be listed.',
		],
		'plugins' => [
			'id'      => 'plugins',
			'eyebrow' => 'Plugins',
			'title'   => 'Premium plugins, licenses included.',
			'lede'    => 'I maintain licenses for these premium plugins, which you can use on any site hosted here. Ask and I\'ll set them up.',
		],
		'themes'  => [
			'id'      => 'themes',
			'eyebrow' => 'Themes',
			'title'   => 'Buy from independent theme authors.',
			'lede'    => 'When picking a theme, buy from a reputable independent author. Fewer surprises, better support and updates that keep coming. If you just need a solid theme, start with one of these.',
			'classic' => 'Proven picks',
			'modern'  => 'Modern block themes',
			'more'    => 'Need more options? These shops have been around a long time.',
			'further' => [
				'label' => 'Kinsta\'s 16 fastest WordPress themes',
				'href'  => 'https://kinsta.com/blog/fastest-wordpress-theme/',
			],
			'note'    => [
				'text'   => 'You\'re welcome to pick any theme you\'d like. Reach out and I\'ll take care of purchasing and installing it on an active hosting plan.',
				'label'  => 'Reach out',
				'href'   => home_url( '/contact/' ),
			],
		],
		'cta'     => [
			'title'   => 'Want to be listed?',
			'text'    => 'If you build websites for other people and host them on Anchor, I\'d like to hear from you. Already have someone lined up? Hosting is the easy part.',
			'primary' => [ 'label' => 'Get in touch', 'href' => home_url( '/contact/' ) ],
			'ghost'   => [ 'label' => 'See plans',    'href' => home_url( '/plans/' ) ],
		],
	] );
}

/**
 * Facets for the directory filter. `match` is tested (case-insensitively)
 * against each pro's tag string, so "Brand" catches both "Branding" and
 * "Brand Strategy". Facets nobody matches are not rendered.
 */
function anchor_recommended_pro_facets() {
	return apply_filters( 'anchor_recommended_pro_facets', [
		[ 'label' => 'Web',         'match' => 'web' ],
		[ 'label' => 'Branding',    'match' => 'brand' ],
		[ 'label' => 'Marketing',   'match' => 'marketing' ],
		[ 'label' => 'SEO',         'match' => 'seo' ],
		[ 'label' => 'Video',       'match' => 'video' ],
		[ 'label' => 'Print',       'match' => 'print' ],
		[ 'label' => 'Writing',     'match' => 'writing' ],
		[ 'label' => 'Maintenance', 'match' => 'maintenance' ],
	] );
}

/**
 * The directory. Each entry: name, url, tags (comma-separated) and an
 * optional `logo` attachment ID. The defaults below carry no logos; the
 * ACF "Website Recommendations" repeater on the page itself (the same
 * `links` field the old theme used) overrides the whole list when present,
 * so the directory stays editable from the page and logos come from the
 * media library.
 */
function anchor_recommended_pros_defaults() {
	return apply_filters( 'anchor_recommended_pros_defaults', [
		[ 'name' => 'Bachleda Studio',           'url' => 'https://bachleda.studio/',       'tags' => 'Branding, Web' ],
		[ 'name' => 'Brock Martin',              'url' => 'https://brockmartin.net/',       'tags' => 'Web Developer' ],
		[ 'name' => 'Brubaker Development',      'url' => 'https://mattbru.me/',            'tags' => 'Branding, Web, Web Developer' ],
		[ 'name' => 'Cascade WebWorks',          'url' => 'https://cascadewebworks.net/',   'tags' => 'Web, Video' ],
		[ 'name' => 'Corey Salzano',             'url' => 'https://coreysalzano.com/',      'tags' => 'Web Developer' ],
		[ 'name' => 'Gumption Design Co',        'url' => 'https://gumptiondesign.co/',     'tags' => 'Design, Branding, Web' ],
		[ 'name' => 'Improve & Grow',            'url' => 'https://improveandgrow.com/',    'tags' => 'Marketing & Brand Strategy, Business Development, Web, SEO' ],
		[ 'name' => 'Kern Co.',                  'url' => 'https://joshkern.co/',           'tags' => 'Web' ],
		[ 'name' => 'Kinectiv',                  'url' => 'https://getkinectiv.com/',       'tags' => 'Branding, Web, Marketing Strategy, Social Media' ],
		[ 'name' => 'Kyle Martin',               'url' => 'https://kylemart.in/',           'tags' => 'Web' ],
		[ 'name' => 'Lancaster Writer',          'url' => 'https://lancasterwriter.com/',   'tags' => 'Web, Writing' ],
		[ 'name' => 'Rachel Lynn Heisey Design', 'url' => 'https://rachelheisey.com/',      'tags' => 'Branding, Web, Print' ],
		[ 'name' => 'RedX Web Design',           'url' => 'https://redxwebdesign.com/',     'tags' => 'Web, SEO, Video' ],
		[ 'name' => 'So Good Lancaster',         'url' => 'https://sogoodlancaster.com/',   'tags' => 'Web, Marketing' ],
		[ 'name' => 'Stephen Sabatini',          'url' => 'https://stephensabatini.com/',   'tags' => 'Web Developer, SEO' ],
		[ 'name' => 'The Infantree',             'url' => 'https://infantree.com/',         'tags' => 'Branding, Web, Print' ],
		[ 'name' => 'WP Buffs',                  'url' => 'https://wpbuffs.com/',           'tags' => 'WordPress Maintenance' ],
		[ 'name' => 'WTM Digital',               'url' => 'https://www.wtmdigital.com/',    'tags' => 'Web, Marketing, SEO' ],
		[ 'name' => 'Yoder Design Co.',          'url' => 'https://yoderdesign.co/',        'tags' => 'Branding, Web, Print' ],
	] );
}

function anchor_recommended_pros( $post = null ) {
	$post = get_post( $post );

	// Source order: this page's own repeater, then the legacy "hire a web
	// designer" page (still holds the data on sites that predate this
	// layout, whatever its status), then the shipped defaults.
	$sources = [];
	if ( $post ) {
		$sources[] = $post->ID;
	}
	$legacy = get_page_by_path( anchor_legacy_pros_page_slug(), OBJECT, 'page' );
	if ( $legacy && ( ! $post || $legacy->ID !== $post->ID ) ) {
		$sources[] = $legacy->ID;
	}

	$rows = [];
	foreach ( $sources as $source_id ) {
		$rows = anchor_read_pros_repeater( $source_id );
		if ( $rows ) {
			break;
		}
	}

	if ( ! $rows ) {
		$rows = anchor_recommended_pros_defaults();
	}

	usort( $rows, function ( $a, $b ) {
		return strcasecmp( $a['name'], $b['name'] );
	} );

	return apply_filters( 'anchor_recommended_pros', $rows, $post );
}

/**
 * Slug of the page the ACF "Website Recommendations" repeater was
 * originally attached to.
 */
function anchor_legacy_pros_page_slug() {
	return apply_filters( 'anchor_legacy_pros_page_slug', 'hire-a-web-designer' );
}

/**
 * Read the ACF `links` repeater (name / link / tags / logo) off a post.
 */
function anchor_read_pros_repeater( $post_id ) {
	$rows  = [];
	$count = (int) get_post_meta( $post_id, 'links', true );

	for ( $i = 0; $i < $count; $i++ ) {
		$name = trim( (string) get_post_meta( $post_id, "links_{$i}_name", true ) );
		$url  = trim( (string) get_post_meta( $post_id, "links_{$i}_link", true ) );
		if ( ! $name || ! $url ) {
			continue;
		}
		$rows[] = [
			'name' => $name,
			'url'  => $url,
			'tags' => (string) get_post_meta( $post_id, "links_{$i}_tags", true ),
			'logo' => (int) get_post_meta( $post_id, "links_{$i}_logo", true ),
		];
	}

	return $rows;
}

/**
 * Premium plugin licenses maintained for hosted sites. `kind` is the job
 * the plugin does; `note` is an optional secondary link.
 */
function anchor_recommended_plugins() {
	return apply_filters( 'anchor_recommended_plugins', [
		[ 'kind' => 'Admin',           'name' => 'Admin Columns Pro',          'url' => 'https://www.admincolumns.com/' ],
		[ 'kind' => 'Calendar',        'name' => 'The Events Calendar Pro',    'url' => 'https://theeventscalendar.com/product/wordpress-events-calendar-pro/' ],
		[ 'kind' => 'Custom fields',   'name' => 'Advanced Custom Fields Pro', 'url' => 'https://www.advancedcustomfields.com/pro/' ],
		[ 'kind' => 'Domains',         'name' => 'WP Landing Kit',             'url' => 'https://themeisle.com/plugins/wp-landing-kit/' ],
		[ 'kind' => 'Email',           'name' => 'Gravity SMTP',               'url' => 'https://www.gravityforms.com/gravity-smtp/' ],
		[ 'kind' => 'Forms',           'name' => 'Gravity Forms',              'url' => 'https://www.gravityforms.com/' ],
		[ 'kind' => 'Membership',      'name' => 'MemberPress',                'url' => 'https://memberpress.com/' ],
		[ 'kind' => 'Optimization',    'name' => 'WP Rocket',                  'url' => 'https://wp-rocket.me/' ],
		[ 'kind' => 'Optimization',    'name' => 'WP Smush Pro',               'url' => 'https://wpmudev.com/project/wp-smush-pro/' ],
		[ 'kind' => 'Page builder',    'name' => 'Beaver Builder Pro',         'url' => 'https://www.wpbeaverbuilder.com/' ],
		[ 'kind' => 'Page builder',    'name' => 'Brizy Pro',                  'url' => 'https://www.brizy.io/' ],
		[ 'kind' => 'Page builder',    'name' => 'Elementor Pro',              'url' => 'https://elementor.com/' ],
		[ 'kind' => 'Spam protection', 'name' => 'CleanTalk',                  'url' => 'https://cleantalk.org/' ],
		[ 'kind' => 'Search',          'name' => 'SearchWP',                   'url' => 'https://searchwp.com/' ],
		[ 'kind' => 'Training',        'name' => 'WP101 Plugin',               'url' => 'https://wp101plugin.com/' ],
	] );
}

/**
 * Theme picks: `picks` (the classic picks), `block` (modern block themes)
 * and the longer list of independent theme `shops`. Each pick names its
 * author(s); `by_url` is optional.
 */
function anchor_recommended_themes() {
	return apply_filters( 'anchor_recommended_themes', [
		'picks' => [
			[ 'name' => 'Astra',         'url' => 'https://wpastra.com/',                    'by' => 'Brainstorm Force', 'by_url' => 'https://www.brainstormforce.com/' ],
			[ 'name' => 'Blocksy',       'url' => 'https://creativethemes.com/blocksy/',     'by' => 'Creative Themes',  'by_url' => 'https://creativethemes.com/blocksy/about/' ],
			[ 'name' => 'GeneratePress', 'url' => 'https://generatepress.com/',              'by' => 'Tom Usborne',      'by_url' => 'https://tomusborne.com/' ],
			[ 'name' => 'Go',            'url' => 'https://wordpress.org/themes/go/',        'by' => 'GoDaddy',          'by_url' => 'https://github.com/godaddy-wordpress' ],
			[ 'name' => 'Storefront',    'url' => 'https://wordpress.org/themes/storefront/', 'by' => 'WooCommerce',     'by_url' => 'https://woocommerce.com/' ],
		],
		'block' => [
			[ 'name' => 'Frost',  'url' => 'https://frostwp.com/',      'by' => 'WP Engine',                      'by_url' => 'https://wpengine.com/' ],
			[ 'name' => 'Ollie',  'url' => 'https://olliewp.com/',      'by' => 'Mike McAlister and Patrick Posner' ],
			[ 'name' => 'Suede',  'url' => 'https://briangardner.com/suede/', 'by' => 'Brian Gardner', 'by_url' => 'https://briangardner.com/' ],
		],
		'shops' => [
			[ 'name' => 'Elmastudio',        'url' => 'https://elmastudio.de/en/' ],
			[ 'name' => 'Graph Paper Press', 'url' => 'https://graphpaperpress.com/' ],
			[ 'name' => 'Press75',           'url' => 'https://press75.com/' ],
			[ 'name' => 'ProteusThemes',     'url' => 'https://www.proteusthemes.com/' ],
			[ 'name' => 'StudioPress',       'url' => 'https://www.studiopress.com/' ],
			[ 'name' => 'The Theme Foundry', 'url' => 'https://thethemefoundry.com/' ],
			[ 'name' => 'Theme Trust',       'url' => 'https://themetrust.com/' ],
			[ 'name' => 'Themetry',          'url' => 'https://themetry.com/' ],
		],
	] );
}

/**
 * Legacy URLs that 301 to the recommendations page. Keyed by the old page
 * slug; the value is the hash of the section that replaced it.
 */
function anchor_legacy_redirects() {
	return apply_filters( 'anchor_legacy_redirects', [
		'hire-a-web-designer'     => home_url( '/recommendations/#web-professionals' ),
		'premium-plugins'         => home_url( '/recommendations/#plugins' ),
		'picking-wordpress-themes' => home_url( '/recommendations/#themes' ),
	] );
}

/**
 * "Why smaller is better" — the head-to-head host comparison chart.
 *
 * `sites` is the numeric count used to scale the chart bars; `display` is
 * the label shown at the bar tip; `counts` says what the vendor's number
 * actually counts, since not everyone reports WordPress installs. Sources
 * render as footnotes under the chart.
 */
function anchor_host_comparison() {
	return apply_filters( 'anchor_host_comparison', [
		'eyebrow' => 'Scale',
		'title'   => 'This chart is to scale.',
		'lede'    => 'Sites under management, as reported by each host. Anchor is the thin line at the bottom. That\'s the point.',
		'note'    => 'Each figure is the company\'s own most recent public claim. They don\'t all count the same thing. Bluehost reports WordPress users. SiteGround reports domains. Kinsta reports businesses. GoDaddy\'s WordPress number dates to 2017. Rocket.net and Pressable don\'t publish a count at all. Mine is exact. ',
		'hosts'   => [
			[ 'name' => 'Bluehost',       'sites' => 5000000, 'display' => '5,000,000+',     'counts' => 'WordPress users, self-reported',       'source_url' => 'https://www.bluehost.com/about' ],
			[ 'name' => 'GoDaddy',        'sites' => 4000000, 'display' => '4,000,000+',     'counts' => 'WordPress sites, self-reported in 2017', 'source_url' => 'https://www.prnewswire.com/news-releases/godaddy-launches-pro-managed-wordpress-300537745.html' ],
			[ 'name' => 'SiteGround',     'sites' => 3000000, 'display' => '3,000,000+',     'counts' => 'domains, self-reported',               'source_url' => 'https://www.siteground.com/company' ],
			[ 'name' => 'WP Engine',      'sites' => 1500000, 'display' => '1,500,000+',     'counts' => 'websites, self-reported',              'source_url' => 'https://wpengine.com/wordpress/' ],
			[ 'name' => 'Kinsta',         'sites' => 230000,  'display' => '230,000+',       'counts' => 'businesses, self-reported',            'source_url' => 'https://kinsta.com/' ],
			[ 'name' => 'Rocket.net',     'sites' => 0,       'display' => 'not published',  'counts' => 'no public site count',                 'unknown' => true ],
			[ 'name' => 'Pressable',      'sites' => 0,       'display' => 'not published',  'counts' => 'no public site count',                 'unknown' => true ],
			[ 'name' => 'Anchor Hosting', 'sites' => 3000,    'display' => '3,000',          'counts' => 'WordPress sites, exact',               'us' => true ],
		],
	] );
}

/**
 * "Why smaller is better" — the infrastructure callout. Smaller does not
 * mean a rack in a basement: every Anchor site runs on the same enterprise
 * platforms the big managed hosts sell.
 */
function anchor_powered_by() {
	return apply_filters( 'anchor_powered_by', [
		'eyebrow'  => 'Infrastructure',
		'title'    => 'Powered by the big guys.',
		'lede'     => 'Every Anchor site runs on Kinsta or Rocket.net. That\'s the same enterprise infrastructure the giants advertise, right down to the data centers and CDN. Smaller doesn\'t mean weaker hardware. It means the same hardware, plus a person who actually manages the WordPress running on it.',
		'partners' => [
			[ 'kind' => 'Hosting', 'name' => 'Kinsta',     'icon' => 'kinsta.svg',       'url' => 'https://kinsta.com' ],
			[ 'kind' => 'Hosting', 'name' => 'Rocket.net', 'icon' => 'rocketdotnet.svg', 'url' => 'https://rocket.net' ],
		],
	] );
}

/**
 * "Why smaller is better" — everything included in management. There is no
 * opt-out tier: every site gets all of it.
 */
function anchor_managed_services() {
	return apply_filters( 'anchor_managed_services', [
		'eyebrow' => 'Fully managed',
		'title'   => 'There is no opt-out.',
		'lede'    => 'Every site is fully managed. Not as an add-on. Not as an upsell tier. This is what management means here, on all 3,000 sites:',
		'items'   => [
			[ 'tag' => 'ongoing',   'title' => 'PHP kept current',            'body' => 'Every site runs a modern, supported PHP version. I schedule and verify the upgrades. That job is never left to you.' ],
			[ 'tag' => 'as needed', 'title' => 'PHP compatibility fixes',     'body' => 'When a PHP upgrade breaks old plugin or theme code, I fix the code. The upgrade doesn\'t get skipped.' ],
			[ 'tag' => 'scheduled', 'title' => 'Plugin updates',              'body' => 'Plugins update on schedule across the fleet, with visual checks and rollbacks when an update misbehaves.' ],
			[ 'tag' => 'as needed', 'title' => 'Abandoned plugins patched',   'body' => 'When an author walks away from a plugin your site depends on, I patch it or fix it in place. It doesn\'t get left to rot.' ],
			[ 'tag' => 'scheduled', 'title' => 'Core updates',                'body' => 'WordPress core updates roll out to every site. Majors included, not just the security minors.' ],
			[ 'tag' => 'ahead',     'title' => 'Next-version core checks',    'body' => 'I test upcoming WordPress releases against the fleet before release day. Breaking changes get caught and fixed ahead of time.' ],
			[ 'tag' => 'day one',   'title' => 'Long-term backups',           'body' => 'Nightly offsite snapshots, retained long-term. Every previous version of your site since your first day is restorable.' ],
			[ 'tag' => 'as needed', 'title' => 'Security audits & cleanups',  'body' => 'Continuous scanning across the fleet. Hands-on audits when something looks wrong. Full cleanup if a site is ever compromised.' ],
			[ 'tag' => 'always',    'title' => 'Hardened defaults',           'body' => 'WordPress stops leaking usernames, and logins with known-compromised passwords are blocked. Every site, by default.' ],
			[ 'tag' => 'upstream',  'title' => 'Ecosystem reporting',         'body' => 'I report bugs to plugin and theme authors, and disclose security vulnerabilities through Wordfence and Patchstack. Fixing the ecosystem protects every WordPress site, not just ours.' ],
		],
	] );
}

/**
 * Security documentation — the full defense-in-depth reference behind the
 * marketing-level security page. Sections render as card grids; `alerts`
 * and `schedule` render as tables.
 */
function anchor_security_docs() {
	return apply_filters( 'anchor_security_docs', [
		'sections' => [
			[
				'kicker' => 'Continuous monitoring',
				'title'  => 'Always watching',
				'lede'   => 'Signals that run around the clock on every managed site.',
				'items'  => [
					[
						'tag'    => 'every quicksave',
						'title'  => 'Malware scan on code change',
						'body'   => "When a quicksave detects file changes in plugins, themes or mu-plugins, the changed files are scanned with Wordfence CLI and CaptainCore's own signature database.",
						'points' => [
							'Covers .php, .js, .html, .svg, .phtml and .phar files',
							'Built-in signatures for blockchain C2, self-hiding plugins, remote eval, SEO spam and more',
							'Findings trigger an immediate alert with site details and matched signatures',
						],
					],
					[
						'tag'    => 'daily',
						'title'  => 'WordPress core checksums',
						'body'   => 'Every site\'s core files are verified against official WordPress.org checksums.',
						'points' => [
							'Detects modified core files — potential backdoor injection',
							'Detects extra files that should not exist in core directories',
							'Alerts list each file path and modification type',
						],
					],
					[
						'tag'    => 'daily',
						'title'  => 'Homepage capture & injection detection',
						'body'   => 'Homepage captures are diffed for newly injected scripts and stylesheets.',
						'points' => [
							'Pattern-matched against a signature database of known malicious and safe domains',
							'Findings carry a severity: critical, high or medium',
						],
					],
					[
						'tag'    => 'daily',
						'title'  => 'Google Web Risk',
						'body'   => "Every production site's home URL is checked against Google's Web Risk API.",
						'points' => [
							'Malware and unwanted-software distribution',
							'Social engineering, including extended phishing detection',
						],
					],
					[
						'tag'    => 'every 5 min',
						'title'  => 'Uptime monitoring',
						'body'   => 'HTTP health checks against every monitored homepage, with retry logic across system and Cloudflare DNS.',
						'points' => [
							'Validates the HTTP status code and HTML integrity',
							'Escalating alerts: immediate, then 1h, 4h and 24h follow-ups',
							'Recovery notifications when a site comes back',
						],
					],
				],
			],
			[
				'kicker' => 'Baseline hardening',
				'title'  => 'Secure by default',
				'lede'   => 'Every site ships with the CaptainCore Helper must-use plugin, which applies hardening automatically.',
				'items'  => [
					[
						'tag'    => 'always on',
						'title'  => 'Hardening defaults',
						'body'   => 'Baseline protections applied to every site with no configuration.',
						'points' => [
							'User enumeration blocked: ?author= queries, the REST users endpoint, author sitemaps and oEmbed author URLs',
							'Generic login errors that never confirm whether a username exists',
							'WordPress version hidden from HTML and RSS output',
							'Empty author archives return 404 instead of confirming usernames',
							'Password reset requests limited by IP geolocation',
						],
					],
					[
						'tag'    => 'always on',
						'title'  => 'Security audit log',
						'body'   => 'A tamper-evident trail of security-critical events on every site, queryable via WP-CLI.',
						'points' => [
							'User lifecycle: registrations, deletions, role changes, password resets, super admin grants',
							'Plugin and theme installs, updates, activations and deletions — admin UI and WP-CLI',
							'Security-critical options, file-editor access, application passwords and code snippets',
						],
					],
				],
			],
			[
				'kicker' => 'Nightly automation',
				'title'  => 'While you sleep',
				'lede'   => 'Backups, versioning and updates run every night — and each quicksave feeds the malware scanner.',
				'items'  => [
					[
						'tag'    => 'daily 12:05 AM',
						'title'  => 'Nightly backups',
						'body'   => 'Full-site backups across all sites, 40 in parallel.',
						'points' => [
							'All previous backups retained indefinitely on efficient incremental storage',
							'A clean restore point is always available within 24 hours',
						],
					],
					[
						'tag'    => 'daily 12:15 AM',
						'title'  => 'Nightly quicksaves',
						'body'   => 'Versioned snapshots of all plugins, themes and mu-plugins, 16 in parallel.',
						'points' => [
							'Git-based versioning records exactly what changed and when',
							'Changed files are automatically scanned for malware',
						],
					],
					[
						'tag'    => 'Wed & Fri 6:15 AM',
						'title'  => 'Managed updates',
						'body'   => 'Plugin and theme updates on a staggered schedule for sites with updates enabled.',
						'points' => [
							'Staging updates Friday, production the following Wednesday',
							'The staging window catches issues before they reach production',
						],
					],
					[
						'tag'    => 'PHP EOL schedule',
						'title'  => 'PHP lifecycle',
						'body'   => 'The fleet is kept on actively supported PHP versions, tracked against the official end-of-life schedule.',
						'points' => [
							'Theme and plugin compatibility issues fixed before or during each upgrade',
							'Deprecations, fatals and breaking changes addressed fleet-wide',
						],
					],
				],
			],
			[
				'kicker' => 'Scheduled scans',
				'title'  => 'Deeper, on a cycle',
				'lede'   => 'Slower, deeper passes that catch what the continuous monitors might miss.',
				'items'  => [
					[
						'tag'    => '~20 sites/day',
						'title'  => 'Vulnerability audits',
						'body'   => 'Installed plugins and themes are audited against the Security Finder vulnerability database on a rolling cycle.',
						'points' => [
							'Component versions checked against known CVEs and CVSS scores',
							'Covers production and staging environments',
							'Findings filtered to critical and high severity for immediate attention',
						],
					],
					[
						'tag'    => 'weekly',
						'title'  => 'PHP error sweep',
						'body'   => 'The sites with the largest PHP error logs are analyzed and fixed in batches through the week.',
						'points' => [
							'Error patterns analyzed and targeted fixes applied',
							'Every fix logged to the site\'s process log for an audit trail',
						],
					],
				],
			],
			[
				'kicker' => 'Vulnerability response',
				'title'  => 'When something is found',
				'lede'   => 'Centralized tracking, targeted alerts, and fleet-wide remediation.',
				'items'  => [
					[
						'tag'    => 'continuous',
						'title'  => 'Threat tracking',
						'body'   => 'Security Finder maps vulnerabilities onto the fleet-wide component inventory.',
						'points' => [
							'Which sites run a vulnerable component, with direct remediation access',
							'Status workflow from tracking to investigating to resolved, with timestamped notes',
							'Resolution actions logged on each affected site',
						],
					],
					[
						'tag'    => 'as needed',
						'title'  => 'Fleet-wide patching',
						'body'   => 'When a critical vulnerability is confirmed, patched builds deploy to every affected site in parallel.',
						'points' => [
							'Patched plugin and theme zips stored permanently in cloud storage',
							'Deployed to up to 20 sites concurrently, each deployment verified and logged',
							'Affected sites identified automatically from Security Finder data',
						],
					],
					[
						'tag'    => 'on incident',
						'title'  => 'Malware cleanup',
						'body'   => 'Full-stack remediation for compromised sites.',
						'points' => [
							'Kills persistence mechanisms and removes malicious files',
							'Reinstalls WordPress core and resets credentials',
							'Verification loops run until the site checks out clean',
						],
					],
				],
			],
			[
				'kicker' => 'Incident response toolkit',
				'title'  => 'On-demand forensics',
				'lede'   => 'Investigation tooling built from real incident response, runnable per site or fleet-wide.',
				'items'  => [
					[
						'tag'    => 'on demand',
						'title'  => 'Malware hunt',
						'body'   => 'A standalone scanner with over 50 detection patterns.',
						'points' => [
							'Backdoors and web shells: eval chains, cookie- and IP-gated shells',
							'PHP hidden in uploads, images and CSS; malicious drop-in files',
							'Self-hiding and trojanized plugins, C2 domains, blockchain-based resolvers',
							'Obfuscation: hex encoding, chr() building, goto spaghetti, XOR loops',
						],
					],
					[
						'tag'    => 'on demand',
						'title'  => 'Timestamp forensics',
						'body'   => 'Finds files with forged modification times — a common anti-forensic technique.',
						'points' => [
							'Five-pass filtering eliminates migration artifacts and known-benign files',
							'Content-based backdoor detection on whatever remains',
						],
					],
					[
						'tag'    => 'on demand',
						'title'  => 'Role & capability audit',
						'body'   => 'Audits WordPress roles and users for unauthorized privilege escalation.',
						'points' => [
							'Dangerous capabilities on non-administrator roles',
							'Capabilities injected directly into user meta',
							'Default registration role and open-registration settings',
						],
					],
					[
						'tag'    => 'on demand',
						'title'  => 'Database scan',
						'body'   => 'Scans options, code snippets and widgets for executable code.',
						'points' => [
							'Credit card skimmers, obfuscated eval patterns, fake payment forms',
							'PHP backdoor functions and superglobal access in stored code',
						],
					],
					[
						'tag'    => 'every 6 hours',
						'title'  => 'Third-party script integrity',
						'body'   => 'Embedded third-party scripts are hash-verified on a schedule.',
						'points' => [
							'SHA256 comparison catches upstream supply-chain tampering',
							'Companion checks for uploads-directory PHP and security-log growth',
						],
					],
				],
			],
		],
		'alerts'   => [
			'title' => 'Alerting',
			'lede'  => 'Targeted email alerts for each threat scenario.',
			'head'  => [ 'Alert', 'Trigger', 'Details included' ],
			'rows'  => [
				[ 'Malware detection', 'Signature match on quicksave', 'Filename, signature name, description' ],
				[ 'Core checksum failure', 'Modified or unexpected core files', 'File paths, modification type' ],
				[ 'Injection detected', 'New script or stylesheet in homepage capture', 'Page, severity, injected element' ],
				[ 'Google Web Risk', 'URL flagged by the Web Risk API', 'Threat type, confidence' ],
				[ 'Uptime failure', 'Site unreachable or invalid HTML', 'HTTP code, error, escalation count' ],
				[ 'Default role changed', 'Suspicious default user role setting', 'Role name' ],
			],
		],
		'schedule' => [
			'title' => 'Schedule summary',
			'lede'  => 'Every check, its cadence, and what it covers.',
			'head'  => [ 'Check', 'Frequency', 'Scope' ],
			'rows'  => [
				[ 'Uptime monitoring', 'every 5 min', 'All monitored sites' ],
				[ 'Malware scan on code change', 'every quicksave', 'Changed files' ],
				[ 'Homepage capture & injection detection', 'daily', 'All sites' ],
				[ 'WordPress core checksums', 'daily', 'All sites' ],
				[ 'Google Web Risk check', 'daily', 'All production sites' ],
				[ 'Nightly backups', 'daily 12:05 AM', 'All sites (40 parallel)' ],
				[ 'Nightly quicksaves + malware scan', 'daily 12:15 AM', 'All sites (16 parallel)' ],
				[ 'Third-party script integrity', 'every 6 hours', 'Embedded analytics' ],
				[ 'PHP upgrades & compatibility fixes', 'follows PHP EOL schedule', 'All sites' ],
				[ 'Managed updates — staging', 'Fri 6:15 AM', 'Staging (updates on)' ],
				[ 'Managed updates — production', 'Wed 6:15 AM', 'Production (updates on)' ],
				[ 'Vulnerability audit', '~20 sites/day', 'Rolling fleet coverage' ],
				[ 'PHP error sweep', 'weekly, 3–4 batches', 'Top error-log sites' ],
				[ 'Security patch deploy', 'as needed', 'All affected sites' ],
				[ 'Malware hunt / forensic tools', 'on demand', 'Individual or fleet' ],
			],
		],
	] );
}

/**
 * Company details used in the footer and on the contact page.
 */
function anchor_company() {
	return apply_filters( 'anchor_company', [
		'name'     => 'Anchor Hosting',
		'address'  => "342 N Queen St, Warehouse D<br />Lancaster, PA 17603",
		'account'  => home_url( '/account/' ),
		'status'   => 'https://status.anchor.host',
		'github'   => 'https://github.com/anchorhost/',
		'x'        => 'https://x.com/anchorhost',
	] );
}

/**
 * Footer columns. Falls back to these when no footer menu is assigned.
 */
function anchor_footer_columns() {
	$status = anchor_company()['status'];
	return apply_filters( 'anchor_footer_columns', [
		'footer-hosting' => [
			'title' => 'Hosting',
			'links' => [
				[ 'label' => 'Plans',                  'href' => home_url( '/plans/' ) ],
				[ 'label' => 'AI Relay',               'href' => home_url( '/ai-relay/' ) ],
				[ 'label' => 'Plan calculator',        'href' => home_url( '/hosting-plan-calculator/' ) ],
				[ 'label' => 'Email',                  'href' => home_url( '/email/' ) ],
				[ 'label' => 'For web professionals',  'href' => home_url( '/hosting-for-wordpress-professionals/' ) ],
				[ 'label' => 'Recommendations',        'href' => home_url( '/recommendations/' ) ],
				[ 'label' => 'Tech stack',             'href' => home_url( '/tech-stack/' ) ],
			],
		],
		'footer-company' => [
			'title' => 'Company',
			'links' => [
				[ 'label' => 'About',               'href' => home_url( '/about/' ) ],
				[ 'label' => 'The bus factor plan', 'href' => home_url( '/the-bus-factor-plan/' ) ],
				[ 'label' => 'Giving back',         'href' => home_url( '/giving-back/' ) ],
				[
					'label' => 'Blog',
					'href'  => home_url( '/blog/' ),
					'badge' => number_format_i18n( (int) wp_count_posts( 'post' )->publish ),
				],
			],
		],
		'footer-support' => [
			'title' => 'Support',
			'links' => [
				[ 'label' => 'Contact',        'href' => home_url( '/contact/' ) ],
				[ 'label' => 'FAQ',            'href' => home_url( '/#faq' ) ],
				[ 'label' => 'Network status', 'href' => $status ],
				[ 'label' => 'Security',       'href' => home_url( '/security/' ) ],
				[ 'label' => 'Terms',          'href' => home_url( '/terms/' ) ],
				[ 'label' => 'Privacy',        'href' => home_url( '/privacy/' ) ],
			],
		],
	] );
}

/**
 * Email page (template-parts/pages/email.php): what Anchor Hosting does and
 * does not do for email. Agencies send this link to clients, so it assumes no
 * technical background.
 *
 * Forwarding and an email provider cannot share a domain: turning forwarding
 * on replaces the domain's MX records (Domain::activate_email_forwarding() in
 * CaptainCore Manager). Keep the copy saying "one or the other".
 */
function anchor_email() {
	$fastmail = '<a href="https://join.fastmail.com/9713c1ff" target="_blank" rel="noopener sponsored">Fastmail</a>';
	return apply_filters( 'anchor_email', [
		'eyebrow' => 'Email',
		'lede'    => 'We don\'t host mailboxes. We do forward email for free, help you set up email accounts with a provider you pick, and handle the email your website sends.',
		// `anchor` marks the step Anchor Hosting runs.
		'routes'  => [
			[
				'id'      => 'forwarding',
				'price'   => 'Free',
				'tone'    => 'good',
				'title'   => 'Email forwarding',
				'text'    => 'An address at your domain that delivers to an inbox you already have.',
				'two_way' => false,
				'flow'    => [
					[ 'icon' => 'at', 'name' => 'Someone writes to', 'sub' => 'info@yourdomain.com' ],
					[ 'icon' => 'anchor', 'name' => 'Anchor Hosting', 'sub' => 'forwards it', 'anchor' => true ],
					[ 'icon' => 'mail', 'name' => 'Your current inbox', 'sub' => 'you@gmail.com' ],
				],
				'note'    => 'Receiving only. When you reply, people see your Gmail address.',
			],
			[
				'id'      => 'accounts',
				'price'   => 'You pay the provider',
				'tone'    => 'plain',
				'title'   => 'Email accounts',
				'text'    => 'A real inbox at your domain. Use any provider. We recommend ' . $fastmail . '.',
				'two_way' => true,
				'flow'    => [
					[ 'icon' => 'at', 'name' => 'You send and receive as', 'sub' => 'name@yourdomain.com' ],
					[ 'icon' => 'cloud', 'name' => 'Your email provider', 'sub' => 'hosts your inbox' ],
					[ 'icon' => 'mail', 'name' => 'Everyone else', 'sub' => 'sees your domain' ],
				],
				'note'    => 'We help you get started and connect the provider to your domain.',
			],
			[
				'id'      => 'website',
				'price'   => 'Included with hosting',
				'tone'    => 'good',
				'title'   => 'Website email',
				'text'    => 'Contact forms, receipts and password resets sent by your website.',
				'two_way' => false,
				'flow'    => [
					[ 'icon' => 'site', 'name' => 'Your website', 'sub' => 'sends a message' ],
					[ 'icon' => 'anchor', 'name' => 'Anchor Hosting', 'sub' => 'sends it with Mailgun', 'anchor' => true ],
					[ 'icon' => 'mail', 'name' => 'Any inbox', 'sub' => 'yours or a customer\'s' ],
				],
				'note'    => 'Mailgun is a dedicated sending service, so messages are far less likely to end up in spam.',
			],
		],
		'scope'   => [
			'eyebrow' => 'At a glance',
			'title'   => 'The short version.',
			'do'      => [
				'title' => 'We do',
				'items' => [
					[ 'title' => 'Forward email for free.', 'text' => 'Send info@yourdomain.com to one inbox or several.' ],
					[ 'title' => 'Help you set up email accounts.', 'text' => 'Fastmail, Google Workspace or any other provider.' ],
					[ 'title' => 'Make the domain and DNS changes.', 'text' => 'They point your domain at the provider you picked.' ],
					[ 'title' => 'Send your website\'s email.', 'text' => 'Mailgun is included with your hosting.' ],
				],
			],
			'dont'    => [
				'title' => 'We don\'t',
				'items' => [
					[ 'title' => 'Host email.', 'text' => 'Use a reputable email provider for that. We recommend Fastmail.' ],
					[ 'title' => 'Move your old email.', 'text' => 'Copying messages, contacts or calendars from an old provider is up to you and your new one.' ],
					[ 'title' => 'Bill you for email accounts.', 'text' => 'You own the account and pay the provider directly.' ],
					[ 'title' => 'Run your inbox.', 'text' => 'Passwords, storage and spam settings stay with your provider.' ],
				],
			],
		],
		// Mirrors the Email forwarding tab on a domain in CaptainCore Manager.
		'diy'     => [
			'eyebrow' => 'Email forwarding',
			'title'   => 'Set up forwards yourself.',
			'text'    => 'Forwarding is built into your Anchor Hosting dashboard. Add, change or remove an address whenever you like.',
			'url'     => 'anchor.host/account/domains',
			'domain'  => 'yourdomain.com',
			'tabs'    => [ 'DNS', 'Registrar', 'Email forwarding', 'Sending' ],
			'tab'     => 'Email forwarding',
			'rows'    => [
				[ 'from' => 'info@yourdomain.com', 'to' => 'you@gmail.com', 'status' => 'Verified' ],
				[ 'from' => 'sales@yourdomain.com', 'to' => 'you@gmail.com, teammate@example.com', 'status' => 'Verified' ],
			],
			'add'     => [ 'alias' => 'billing', 'to' => 'bookkeeper@example.com' ],
			'steps'   => [
				[ 'title' => 'Open your domain.', 'text' => 'Sign in, go to Domains and pick the one you want.' ],
				[ 'title' => 'Activate forwarding.', 'text' => 'It\'s on the Email forwarding tab. Already get email at this domain? Ask us first, because forwarding replaces it.' ],
				[ 'title' => 'Add a forward.', 'text' => 'Type the address you want and the inbox it should go to.' ],
			],
			'chat'    => [
				'title'  => 'Rather have us do it?',
				'text'   => 'Message us on live chat with the address you want and where it should go. We\'ll set it up for you.',
				'button' => 'Message us on live chat',
				'href'   => '/account/support/',
			],
		],
		'setup'   => [
			'eyebrow' => 'Email accounts',
			'title'   => 'Setting up an email account.',
			'steps'   => [
				[
					'who'   => 'You',
					'title' => 'Pick a provider.',
					'text'  => 'We recommend ' . $fastmail . '. Google Workspace is a good choice too, especially if you already work in Google Docs and Calendar.',
				],
				[
					'who'   => 'You',
					'title' => 'Create the account.',
					'text'  => 'Sign up and enter your billing details with the provider. The account is yours, not ours.',
				],
				[
					'who'   => 'Anchor Hosting',
					'title' => 'We connect your domain.',
					'text'  => 'Give us access and we add the DNS records, then make sure your email is working.',
				],
			],
		],
		'faq_title' => 'Email questions.',
		'faq'     => [
			[
				'q' => 'Can I send as name@yourdomain.com with forwarding?',
				'a' => 'No. Forwarding only brings email in. To send from your domain you need an email account with a provider like ' . $fastmail . ' or Google Workspace.',
			],
			[
				'q' => 'Can I use forwarding and email accounts on the same domain?',
				'a' => 'It\'s one or the other. A domain delivers its email to one place. Once you have email accounts, extra addresses like info@yourdomain.com are set up with that provider instead.',
			],
			[
				'q' => 'I don\'t know who handles my email now. Can you tell?',
				'a' => 'Usually, yes. Send us your domain name. Its DNS records show where your email is delivered, so we can tell you which provider to contact.',
			],
			[
				'q' => 'Will you move my old messages to a new provider?',
				'a' => 'No. We change the domain and DNS records so new email arrives at your new provider. For old messages, use your new provider\'s import tools or ask their support team. Do that before you close the old account.',
			],
			[
				'q' => 'Do I need an email account for my contact form to work?',
				'a' => 'No. Your website sends its own email through Mailgun, and form messages can go to any address you like.',
			],
			[
				'q' => 'Can my web designer handle this for me?',
				'a' => 'Yes. They can help you pick a provider and create the account, then bring us in for the DNS records.',
			],
			[
				'q' => 'How do I add or change a forward?',
				'a' => 'Open your domain in the <a href="' . home_url( '/account/' ) . '">Anchor Hosting dashboard</a> and go to Email forwarding. Or <a href="' . home_url( '/account/support/' ) . '">message us on live chat</a> and we\'ll do it for you.',
			],
		],
		'close'   => [
			'title'  => 'Not sure which one you need?',
			'text'   => 'Tell us your domain and what you\'d like to do. We\'ll point you in the right direction.',
			'button' => 'Ask about email',
		],
	] );
}

/**
 * AI Relay page. AI Relay comes with every Anchor hosting plan: customers ask
 * for new pages, design changes, content and fixes on their sites from the
 * dashboard (CaptainCore Manager, /account/ai-relay/) and get a reply within
 * a day. The page is marketing only; there is no form.
 */
function anchor_ai_relay() {
	return apply_filters( 'anchor_ai_relay', [
		'eyebrow'   => 'AI Relay',
		'lede'      => 'Ask for anything on the sites you host with us. A new page, a redesign, fresh copy, a new feature. Send it from your dashboard, attach whatever helps, and get an answer within a day.',
		'price'     => [
			'big'  => '$0 extra',
			'then' => 'on every Anchor plan',
			'note' => 'Requests on the sites you host with us are part of your hosting. No quotes, no invoices.',
		],
		'cta'       => [
			'primary'   => [ 'label' => 'Open AI Relay', 'href' => '/account/ai-relay/' ],
			'secondary' => [ 'label' => 'See plans', 'href' => '/plans/' ],
		],
		'steps'     => [
			[
				'title' => 'Ask for anything.',
				'text'  => 'Describe what you want built or changed. Mention a site with @ and drop in photos, PDFs or a screenshot. Rough is fine.',
			],
			[
				'title' => 'We reply within a day.',
				'text'  => 'In your dashboard and by email. Answer the email and it lands in the same request.',
			],
			[
				'title' => 'Keep it going.',
				'text'  => 'We close a request when it is done. Reply to reopen it, or pin it to keep ongoing work in front of you.',
			],
		],
		// The dashboard mockup under the hero (template-parts/pages/ai-relay/demo.php).
		// Austin's own sites only, and the customer is "You": never a made-up
		// domain or person, which may turn out to be real.
		'demo'      => [
			'eyebrow'  => 'In your dashboard',
			'title'    => 'A request is a conversation.',
			'lede'     => 'Every ask gets its own thread with your files, our replies and where it stands. Mention a site with @ and we know exactly where to look. Go ahead, try it.',
			'url'      => 'anchor.host/account/ai-relay',
			// Each request is a full thread; the first one opens on load.
			'requests' => [
				[
					'title'    => 'Release notes page',
					'site'     => 'cove.run',
					'state'    => 'working',
					'when'     => '2h',
					'started'  => 'started today',
					'messages' => [
						[ 'kind' => 'customer', 'time' => '9:41 AM', 'text' => 'Could we add a release notes page to @cove.run? Same look as the home page. The notes are in the attached file.', 'file' => 'release-notes.md' ],
						[ 'kind' => 'event', 'text' => 'Austin is working on it · 10:02 AM' ],
						[ 'kind' => 'staff', 'time' => '11:20 AM', 'text' => 'On it. Here is a first pass at /changelog. Each release links to its download. Want the older releases on there too?', 'file' => 'changelog-preview.png' ],
						[ 'kind' => 'customer', 'time' => '11:34 AM', 'text' => 'Love it. Yes please, and could the heading say Release Notes?' ],
					],
				],
				[
					'title'    => 'Homepage refresh',
					'site'     => 'groddleafternoon.com',
					'state'    => 'answered',
					'when'     => 'Mon',
					'started'  => 'started Nov 3',
					'pinned'   => true,
					'messages' => [
						[ 'kind' => 'customer', 'time' => 'Nov 3', 'text' => 'Could the @groddleafternoon.com homepage feel more like the game? Bigger art, fewer words.', 'file' => 'homepage-ideas.pdf' ],
						[ 'kind' => 'staff', 'time' => 'Nov 4', 'text' => 'Here is a first pass: a full-width hero with the forest art and three short sections. Have a look and tell me what to change.', 'file' => 'homepage-v1.png' ],
						[ 'kind' => 'event', 'text' => 'Pinned by you · Nov 4' ],
						[ 'kind' => 'customer', 'time' => 'Nov 6', 'text' => 'Perfect. Can we keep going with a screenshots section after this?' ],
						[ 'kind' => 'staff', 'time' => 'Mon', 'text' => 'The hero and sections are live. Ongoing: next up is the screenshots.' ],
					],
				],
				[
					'title'    => 'New product screenshots',
					'site'     => 'minnadmin.com',
					'state'    => 'answered',
					'when'     => 'Fri',
					'started'  => 'started Thursday',
					'messages' => [
						[ 'kind' => 'customer', 'time' => 'Thu', 'text' => 'Could you swap the screenshots on @minnadmin.com for ones from the latest release? Dark mode too if you can.' ],
						[ 'kind' => 'event', 'text' => 'Austin is working on it · Thu' ],
						[ 'kind' => 'staff', 'time' => 'Fri', 'text' => 'All 12 screenshots are up. Have a look. Light and dark both switch with the page.', 'file' => 'screenshots.zip' ],
					],
				],
				[
					'title'    => 'Newsletter signup in the footer',
					'site'     => 'austinginder.com',
					'state'    => 'closed',
					'when'     => 'Oct 2',
					'started'  => 'started Sep 30',
					'messages' => [
						[ 'kind' => 'customer', 'time' => 'Sep 30', 'text' => 'Can we add a newsletter signup to the footer on @austinginder.com?' ],
						[ 'kind' => 'staff', 'time' => 'Oct 2', 'text' => 'Done and tested. New signups land in your list.' ],
						[ 'kind' => 'event', 'text' => 'Closed by Austin · Oct 2' ],
					],
				],
			],
			'states'   => [
				'open'     => 'Open',
				'working'  => 'Working on it',
				'answered' => 'Answered',
				'closed'   => 'Closed',
			],
			'staff'    => 'Austin',
			'draft'    => 'Same footer on @c',
			// Everything the @ picker and the site menu offer.
			'sites'    => [ 'austinginder.com', 'breakwater.run', 'captaincore.io', 'cove.run', 'disembark.host', 'groddleafternoon.com', 'minnadmin.com' ],
			'hint'     => 'Try it: type @ to mention a site. Enter sends.',
			'sent'     => 'Demo only, nothing was sent. In your dashboard this goes to our team, and we reply within a day.',
			'new'      => [
				'title'  => 'New request',
				'banner' => 'This is a demo. Nothing you type here is sent anywhere. Sign in to your dashboard to send a real request.',
				'intro'  => 'Tell us what you want built or changed. Pick the site, or mention one with @.',
			],
		],
		'asks_head' => [
			'eyebrow' => 'What people ask for',
			'title'   => 'Build or change something.',
		],
		'asks'      => [
			[
				'title' => 'A new page',
				'text'  => 'A team page, a services page, a landing page for a campaign. Send the copy or a rough outline.',
			],
			[
				'title' => 'A design refresh',
				'text'  => 'New colours, a cleaner header, a homepage that finally looks like this decade.',
			],
			[
				'title' => 'Content updates',
				'text'  => 'New prices, a new menu, new photos, a batch of posts moved over from somewhere else.',
			],
			[
				'title' => 'Forms and features',
				'text'  => 'A booking form, a newsletter signup, a map, a store section.',
			],
			[
				'title' => 'An old site, rebuilt',
				'text'  => 'A dated WordPress site, or one on another platform, rebuilt on modern WordPress.',
			],
			[
				'title' => 'Another site',
				'text'  => 'Starting something new? Ask in AI Relay. We build a preview, and it goes live on its own hosting plan.',
			],
		],
		'faq_title' => 'Included means included.',
		'faq'       => [
			[
				'q' => 'Does AI Relay cost extra?',
				'a' => 'No. It comes with every Anchor hosting plan, and requests on the sites you host with us are included. A brand new site goes live on its own plan, and you see the preview before anything is billed.',
			],
			[
				'q' => 'How fast do you reply?',
				'a' => 'Within a day, often sooner. AI Relay is for building and changing things. If something is broken or you need an answer right now, use chat instead.',
			],
			[
				'q' => 'How do I send a request?',
				'a' => 'Sign in to your dashboard and open AI Relay. Start a new request, describe what you want, attach files and send. Mention a site with @ so we know where to look.',
			],
			[
				'q' => 'Who does the work?',
				'a' => 'We do, with AI doing a lot of the heavy lifting. A real person reads every request and replies to you.',
			],
			[
				'q' => 'I am not hosting with Anchor yet.',
				'a' => 'Pick a plan and AI Relay comes with it. Want to talk it through first? Get in touch and tell us what you have in mind.',
			],
			[
				'q' => 'Do I own the site?',
				'a' => 'Yes. It is a standard WordPress install. You can edit everything in wp-admin, and if you ever leave, you take the whole thing with you.',
			],
		],
		'close'     => [
			'title'  => 'Your hosting already includes it.',
			'text'   => 'Every plan comes with AI Relay. Pick one and start asking.',
			'button' => 'See plans',
		],
	] );
}
