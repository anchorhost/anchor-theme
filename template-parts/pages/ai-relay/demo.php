<?php
/**
 * AI Relay page: a static HTML mockup of the AI Relay screen in the customer
 * dashboard. Illustrative only (Austin's own sites, the customer shown as You, from
 * anchor_ai_relay()['demo']), so the whole window is one labelled image to
 * assistive tech.
 *
 * @package AnchorTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$demo   = $args['demo'];
$states = $demo['states'];
$thread = $demo['thread'];

// Message text with "@example.com" shown as a site mention.
$mention = function ( $text ) {
	return preg_replace( '/(^|\s)@([a-z0-9.-]+\.[a-z]{2,})/i', '$1<span class="relay-demo__mention">@$2</span>', esc_html( $text ) );
};
$initials = function ( $name ) {
	$parts = preg_split( '/\s+/', trim( $name ) );
	return strtoupper( substr( $parts[0], 0, 1 ) . ( isset( $parts[1] ) ? substr( $parts[1], 0, 1 ) : '' ) );
};
?>
<section class="wrap section relay-demo-section">
	<div class="section-head__narrow">
		<div class="eyebrow"><?php echo esc_html( $demo['eyebrow'] ); ?></div>
		<h2 class="section-title"><?php echo esc_html( $demo['title'] ); ?></h2>
		<p class="section-lede"><?php echo esc_html( $demo['lede'] ); ?></p>
	</div>

	<div class="console relay-demo" role="img" aria-label="<?php esc_attr_e( 'The AI Relay screen in the Anchor dashboard: a list of requests with their status, and an open request where the customer asks for a class schedule page and Anchor replies with a first pass.', 'anchor-theme' ); ?>">

		<div class="console__chrome" aria-hidden="true">
			<div class="console__lights"><span></span><span></span><span></span></div>
			<div class="console__url"><?php echo esc_html( $demo['url'] ); ?></div>
		</div>

		<div class="relay-demo__body" aria-hidden="true">

			<aside class="relay-demo__list">
				<div class="relay-demo__listhead">
					<div>
						<div class="relay-demo__h"><?php esc_html_e( 'Your requests', 'anchor-theme' ); ?></div>
						<div class="relay-demo__sub"><?php esc_html_e( '3 active', 'anchor-theme' ); ?></div>
					</div>
					<span class="relay-demo__new"><?php esc_html_e( 'New request', 'anchor-theme' ); ?></span>
				</div>
				<div class="relay-demo__seg"><span class="is-on"><?php esc_html_e( 'Active', 'anchor-theme' ); ?></span><span><?php esc_html_e( 'Closed', 'anchor-theme' ); ?></span><span><?php esc_html_e( 'All', 'anchor-theme' ); ?></span></div>
				<?php foreach ( $demo['requests'] as $r ) : ?>
					<div class="relay-demo__row<?php echo ! empty( $r['active'] ) ? ' is-active' : ''; ?>">
						<div class="relay-demo__rowtop">
							<span class="relay-demo__rowtitle"><?php echo esc_html( $r['title'] ); ?></span>
							<span class="relay-demo__when mono"><?php echo esc_html( $r['when'] ); ?></span>
						</div>
						<div class="relay-demo__preview"><?php echo esc_html( $r['preview'] ); ?></div>
						<div class="relay-demo__chips">
							<span class="relay-demo__chip relay-demo__chip--<?php echo esc_attr( $r['state'] ); ?>"><?php echo esc_html( $states[ $r['state'] ] ); ?></span>
							<?php if ( ! empty( $r['pinned'] ) ) : ?>
								<span class="relay-demo__chip"><?php esc_html_e( 'Pinned', 'anchor-theme' ); ?></span>
							<?php endif; ?>
							<span class="relay-demo__chip"><?php echo esc_html( $r['site'] ); ?></span>
						</div>
					</div>
				<?php endforeach; ?>
			</aside>

			<div class="relay-demo__thread">
				<div class="relay-demo__head">
					<div class="relay-demo__headtext">
						<div class="relay-demo__subject">
							<?php echo esc_html( $thread['subject'] ); ?>
							<span class="relay-demo__chip relay-demo__chip--<?php echo esc_attr( $thread['state'] ); ?>"><?php echo esc_html( $states[ $thread['state'] ] ); ?></span>
						</div>
						<div class="relay-demo__sub"><?php echo esc_html( $thread['meta'] ); ?></div>
					</div>
					<span class="relay-demo__btn"><?php esc_html_e( 'Pin', 'anchor-theme' ); ?></span>
					<span class="relay-demo__btn"><?php esc_html_e( 'Close', 'anchor-theme' ); ?></span>
				</div>

				<div class="relay-demo__msgs">
					<?php foreach ( $thread['messages'] as $m ) : ?>
						<?php if ( 'event' === $m['kind'] ) : ?>
							<div class="relay-demo__event"><?php echo esc_html( $m['text'] ); ?></div>
							<?php continue; ?>
						<?php endif; ?>
						<div class="relay-demo__msg relay-demo__msg--<?php echo esc_attr( $m['kind'] ); ?>">
							<span class="relay-demo__av"><?php echo esc_html( $initials( $m['name'] ) ); ?></span>
							<div class="relay-demo__msgbody">
								<div class="relay-demo__byline">
									<strong><?php echo esc_html( $m['name'] ); ?></strong>
									<?php if ( 'staff' === $m['kind'] ) : ?>
										<span class="relay-demo__staff"><?php esc_html_e( 'Anchor', 'anchor-theme' ); ?></span>
									<?php endif; ?>
									<span class="mono"><?php echo esc_html( $m['time'] ); ?></span>
								</div>
								<p><?php echo $mention( $m['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside. ?></p>
								<?php if ( ! empty( $m['file'] ) ) : ?>
									<span class="relay-demo__file"><?php echo anchor_icon( 'file', 13 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $m['file'] ); ?></span>
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>

				<div class="relay-demo__composer">
					<div class="relay-demo__picker">
						<?php foreach ( $thread['picks'] as $i => $site ) : ?>
							<div class="relay-demo__pick<?php echo 0 === $i ? ' is-on' : ''; ?>"><?php echo anchor_icon( 'globe', 13 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $site ); ?></span><em><?php esc_html_e( 'Site', 'anchor-theme' ); ?></em></div>
						<?php endforeach; ?>
					</div>
					<div class="relay-demo__box">
						<span class="relay-demo__typed"><?php echo esc_html( $thread['draft'] ); ?><span class="relay-demo__caret"></span></span>
						<span class="relay-demo__send"><?php echo anchor_icon( 'arrow-right', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					</div>
					<div class="relay-demo__hint"><?php esc_html_e( '⌘+Enter sends. We reply within a day, here and by email.', 'anchor-theme' ); ?></div>
				</div>
			</div>

		</div>
	</div>
</section>
