<?php
/**
 * AI Relay page: a working HTML mockup of the AI Relay screen in the customer
 * dashboard, from anchor_ai_relay()['demo'] (Austin's own sites, the customer
 * shown as You). relay-demo.js makes it interactive: the request list
 * switches threads, Pin / Close / the Active-Closed-All filter work, the reply
 * box has the @site picker, and New request opens a form marked as a demo.
 * Nothing leaves the page.
 *
 * @package AnchorTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$demo   = $args['demo'];
$states = $demo['states'];
$reqs   = $demo['requests'];

// Message text with "@example.com" shown as a site mention.
$mention   = function ( $text ) {
	return preg_replace( '/(^|\s)@([a-z0-9.-]+\.[a-z]{2,})/i', '$1<span class="relay-demo__mention">@$2</span>', esc_html( $text ) );
};
$last_text = function ( $r ) {
	foreach ( array_reverse( $r['messages'] ) as $m ) {
		if ( 'event' !== $m['kind'] ) {
			return $m['text'];
		}
	}
	return '';
};
$active    = count( array_filter( $reqs, fn( $r ) => 'closed' !== $r['state'] || ! empty( $r['pinned'] ) ) );

// The reply box opens mid-typing on its draft, with the picker showing the
// sites that match (relay-demo.js filters the same way).
$q     = strtolower( (string) preg_replace( '/^.*@/', '', $demo['draft'] ) );
$picks = array_values( array_filter( $demo['sites'], fn( $site ) => 0 === strpos( $site, $q ) ) );

$config = [
	'sites'  => $demo['sites'],
	'states' => $states,
	'sent'   => $demo['sent'],
	'labels' => [
		/* translators: %d: number of active requests. */
		'active'   => __( '%d active', 'anchor-theme' ),
		'you'      => __( 'You', 'anchor-theme' ),
		'now'      => __( 'now', 'anchor-theme' ),
		'site'     => __( 'Site', 'anchor-theme' ),
		'started'  => __( 'started just now', 'anchor-theme' ),
		'pin'      => __( 'Pin', 'anchor-theme' ),
		'unpin'    => __( 'Unpin', 'anchor-theme' ),
		'close'    => __( 'Close', 'anchor-theme' ),
		'reopen'   => __( 'Reopen', 'anchor-theme' ),
		'pinchip'  => __( 'Pinned', 'anchor-theme' ),
		'pinned'   => __( 'Pinned by you', 'anchor-theme' ),
		'unpinned' => __( 'Unpinned by you', 'anchor-theme' ),
		'closed'   => __( 'Closed by you', 'anchor-theme' ),
		'reopened' => __( 'Reopened by you', 'anchor-theme' ),
	],
];
?>
<section class="wrap section relay-demo-section">
	<div class="section-head__narrow">
		<div class="eyebrow"><?php echo esc_html( $demo['eyebrow'] ); ?></div>
		<h2 class="section-title"><?php echo esc_html( $demo['title'] ); ?></h2>
		<p class="section-lede"><?php echo esc_html( $demo['lede'] ); ?></p>
	</div>

	<div class="console relay-demo" data-relay-demo aria-label="<?php esc_attr_e( 'Interactive demo of the AI Relay screen. Nothing you type is sent.', 'anchor-theme' ); ?>" role="region">
		<script type="application/json" data-relay-config><?php echo wp_json_encode( $config ); // phpcs:ignore WordPress.Security.EscapeOutput ?></script>
		<template data-relay-icon="globe"><?php echo anchor_icon( 'globe', 13 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></template>
		<template data-relay-icon="file"><?php echo anchor_icon( 'file', 13 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></template>

		<div class="console__chrome">
			<div class="console__lights" aria-hidden="true"><span></span><span></span><span></span></div>
			<div class="console__url" aria-hidden="true"><?php echo esc_html( $demo['url'] ); ?></div>
			<span class="relay-demo__tag"><?php esc_html_e( 'Interactive demo · nothing is sent', 'anchor-theme' ); ?></span>
		</div>

		<div class="relay-demo__body">

			<aside class="relay-demo__list">
				<div class="relay-demo__listhead">
					<div>
						<div class="relay-demo__h"><?php esc_html_e( 'Your requests', 'anchor-theme' ); ?></div>
						<div class="relay-demo__sub" data-relay-count><?php echo esc_html( sprintf( $config['labels']['active'], $active ) ); ?></div>
					</div>
					<button type="button" class="relay-demo__new" data-relay-new><?php esc_html_e( 'New request', 'anchor-theme' ); ?></button>
				</div>
				<div class="relay-demo__seg">
					<button type="button" class="is-on" aria-pressed="true" data-relay-filter="active"><?php esc_html_e( 'Active', 'anchor-theme' ); ?></button>
					<button type="button" aria-pressed="false" data-relay-filter="closed"><?php esc_html_e( 'Closed', 'anchor-theme' ); ?></button>
					<button type="button" aria-pressed="false" data-relay-filter="all"><?php esc_html_e( 'All', 'anchor-theme' ); ?></button>
				</div>
				<div class="relay-demo__rows" data-relay-rows>
					<?php foreach ( $reqs as $i => $r ) : ?>
						<?php $shown = 'closed' !== $r['state'] || ! empty( $r['pinned'] ); ?>
						<button type="button" class="relay-demo__row<?php echo 0 === $i ? ' is-active' : ''; ?>" aria-pressed="<?php echo 0 === $i ? 'true' : 'false'; ?>" data-thread="<?php echo (int) $i; ?>" data-state="<?php echo esc_attr( $r['state'] ); ?>" data-pinned="<?php echo empty( $r['pinned'] ) ? '0' : '1'; ?>"<?php echo $shown ? '' : ' hidden'; ?>>
							<span class="relay-demo__rowtop">
								<span class="relay-demo__rowtitle"><?php echo esc_html( $r['title'] ); ?></span>
								<span class="relay-demo__when mono" data-when><?php echo esc_html( $r['when'] ); ?></span>
							</span>
							<span class="relay-demo__preview" data-preview><?php echo esc_html( $last_text( $r ) ); ?></span>
							<span class="relay-demo__chips">
								<span class="relay-demo__chip relay-demo__chip--<?php echo esc_attr( $r['state'] ); ?>" data-chip-state><?php echo esc_html( $states[ $r['state'] ] ); ?></span>
								<span class="relay-demo__chip" data-chip-pin<?php echo empty( $r['pinned'] ) ? ' hidden' : ''; ?>><?php echo esc_html( $config['labels']['pinchip'] ); ?></span>
								<span class="relay-demo__chip"><?php echo esc_html( $r['site'] ); ?></span>
							</span>
						</button>
					<?php endforeach; ?>
				</div>
			</aside>

			<div class="relay-demo__thread" data-relay-panes>

				<?php foreach ( $reqs as $i => $r ) : ?>
					<div class="relay-demo__pane" data-pane="<?php echo (int) $i; ?>"<?php echo 0 === $i ? '' : ' hidden'; ?>>
						<div class="relay-demo__head">
							<div class="relay-demo__headtext">
								<div class="relay-demo__subject">
									<span class="relay-demo__subjtext"><?php echo esc_html( $r['title'] ); ?></span>
									<span class="relay-demo__chip relay-demo__chip--<?php echo esc_attr( $r['state'] ); ?>" data-chip-state><?php echo esc_html( $states[ $r['state'] ] ); ?></span>
								</div>
								<div class="relay-demo__sub"><?php echo esc_html( $r['site'] . ' · ' . $r['started'] ); ?></div>
							</div>
							<button type="button" class="relay-demo__btn" data-act="pin" aria-pressed="<?php echo empty( $r['pinned'] ) ? 'false' : 'true'; ?>"><?php echo esc_html( empty( $r['pinned'] ) ? $config['labels']['pin'] : $config['labels']['unpin'] ); ?></button>
							<button type="button" class="relay-demo__btn" data-act="close"><?php echo esc_html( 'closed' === $r['state'] ? $config['labels']['reopen'] : $config['labels']['close'] ); ?></button>
						</div>

						<div class="relay-demo__msgs" data-msgs aria-live="polite">
							<?php foreach ( $r['messages'] as $m ) : ?>
								<?php if ( 'event' === $m['kind'] ) : ?>
									<div class="relay-demo__event"><?php echo esc_html( $m['text'] ); ?></div>
									<?php continue; ?>
								<?php endif; ?>
								<?php $name = 'staff' === $m['kind'] ? $demo['staff'] : $config['labels']['you']; ?>
								<div class="relay-demo__msg relay-demo__msg--<?php echo esc_attr( $m['kind'] ); ?>">
									<span class="relay-demo__av" aria-hidden="true"><?php echo esc_html( substr( $name, 0, 1 ) ); ?></span>
									<div class="relay-demo__msgbody">
										<div class="relay-demo__byline">
											<strong><?php echo esc_html( $name ); ?></strong>
											<?php if ( 'staff' === $m['kind'] ) : ?>
												<span class="relay-demo__staff"><?php esc_html_e( 'Anchor', 'anchor-theme' ); ?></span>
											<?php endif; ?>
											<span class="mono"><?php echo esc_html( $m['time'] ); ?></span>
										</div>
										<p><?php echo $mention( $m['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside. ?></p>
										<?php if ( ! empty( $m['file'] ) ) : ?>
											<div class="relay-demo__files"><span class="relay-demo__file"><?php echo anchor_icon( 'file', 13 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $m['file'] ); ?></span></div>
										<?php endif; ?>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endforeach; ?>

				<div class="relay-demo__pane" data-pane="new" hidden>
					<div class="relay-demo__head">
						<div class="relay-demo__headtext">
							<div class="relay-demo__subject"><span class="relay-demo__subjtext"><?php echo esc_html( $demo['new']['title'] ); ?></span></div>
							<div class="relay-demo__sub"><?php echo esc_html( $demo['new']['intro'] ); ?></div>
						</div>
					</div>
					<form class="relay-demo__form" data-relay-form novalidate>
						<div class="relay-demo__banner" role="note"><?php echo esc_html( $demo['new']['banner'] ); ?></div>
						<label class="relay-demo__field">
							<span><?php esc_html_e( 'Site', 'anchor-theme' ); ?></span>
							<select name="site">
								<option value=""><?php esc_html_e( 'Choose a site', 'anchor-theme' ); ?></option>
								<?php foreach ( $demo['sites'] as $site ) : ?>
									<option value="<?php echo esc_attr( $site ); ?>"><?php echo esc_html( $site ); ?></option>
								<?php endforeach; ?>
							</select>
						</label>
						<label class="relay-demo__field">
							<span><?php esc_html_e( 'Subject', 'anchor-theme' ); ?> <em><?php esc_html_e( 'optional', 'anchor-theme' ); ?></em></span>
							<input type="text" name="subject" autocomplete="off" placeholder="<?php esc_attr_e( 'A short name for it, like Pricing page', 'anchor-theme' ); ?>">
						</label>
						<div class="relay-demo__field relay-demo__field--mention">
							<label for="relay-demo-details"><?php esc_html_e( 'What do you want built or changed?', 'anchor-theme' ); ?></label>
							<textarea id="relay-demo-details" name="details" rows="4" placeholder="<?php esc_attr_e( 'Describe it in your own words. Type @ to mention a site.', 'anchor-theme' ); ?>" aria-autocomplete="list"></textarea>
							<div class="relay-demo__picker relay-demo__picker--below" role="listbox" aria-label="<?php esc_attr_e( 'Sites', 'anchor-theme' ); ?>" data-relay-form-picker hidden></div>
						</div>
						<div class="relay-demo__field">
							<span><?php esc_html_e( 'Files', 'anchor-theme' ); ?> <em><?php esc_html_e( 'optional, they stay on your computer', 'anchor-theme' ); ?></em></span>
							<div class="relay-demo__attachrow">
								<label class="relay-demo__attach"><input type="file" multiple data-relay-files><?php esc_html_e( 'Attach files', 'anchor-theme' ); ?></label>
								<div class="relay-demo__files" data-relay-filelist></div>
							</div>
						</div>
						<div class="relay-demo__actions">
							<button type="submit" class="relay-demo__primary"><?php esc_html_e( 'Send request', 'anchor-theme' ); ?></button>
							<button type="button" class="relay-demo__btn" data-relay-cancel><?php esc_html_e( 'Cancel', 'anchor-theme' ); ?></button>
						</div>
					</form>
				</div>

				<div class="relay-demo__composer" data-relay-composer>
					<div class="relay-demo__picker" role="listbox" id="relay-demo-picker" aria-label="<?php esc_attr_e( 'Sites', 'anchor-theme' ); ?>" data-relay-picker<?php echo $picks ? '' : ' hidden'; ?>>
						<?php foreach ( $picks as $i => $site ) : ?>
							<div class="relay-demo__pick<?php echo 0 === $i ? ' is-on' : ''; ?>" role="option" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" data-site="<?php echo esc_attr( $site ); ?>"><?php echo anchor_icon( 'globe', 13 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $site ); ?></span><em><?php esc_html_e( 'Site', 'anchor-theme' ); ?></em></div>
						<?php endforeach; ?>
					</div>
					<div class="relay-demo__box">
						<input class="relay-demo__input" type="text" value="<?php echo esc_attr( $demo['draft'] ); ?>" autocomplete="off" spellcheck="false" aria-label="<?php esc_attr_e( 'Reply (demo, nothing is sent)', 'anchor-theme' ); ?>" aria-controls="relay-demo-picker" aria-autocomplete="list" data-relay-input>
						<button type="button" class="relay-demo__send" aria-label="<?php esc_attr_e( 'Send', 'anchor-theme' ); ?>" data-relay-send><?php echo anchor_icon( 'arrow-right', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
					</div>
					<div class="relay-demo__hint"><?php echo esc_html( $demo['hint'] ); ?></div>
				</div>

			</div>
		</div>
	</div>
</section>
