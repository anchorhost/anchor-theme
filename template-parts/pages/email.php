<?php
/**
 * Email page layout: what Anchor Hosting does and does not do for email.
 * Written so an agency can send the link to a client who asks for "email".
 *
 * Hero → three mail routes (the visual) → do / don't → forwarding in the
 * dashboard (static mockup) with a live chat button → setting up an email
 * account → editor content → FAQ → closing call to action. Copy lives in
 * anchor_email(). Live chat is in the dashboard, so its button needs a login.
 *
 * @package AnchorTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$email   = anchor_email();
$content = trim( get_the_content() );
?>
<section class="page-hero email-hero">
	<div>
		<div class="eyebrow"><?php echo esc_html( $email['eyebrow'] ); ?></div>
		<h1 class="page-hero__title"><?php the_title(); ?></h1>
		<p class="page-hero__text"><?php echo esc_html( has_excerpt() ? get_the_excerpt() : $email['lede'] ); ?></p>
	</div>
</section>

<section class="wrap email-routes" aria-label="<?php esc_attr_e( 'Three kinds of email', 'anchor-theme' ); ?>">
	<?php foreach ( $email['routes'] as $route ) : ?>
		<article class="email-route" id="<?php echo esc_attr( $route['id'] ); ?>">
			<div class="email-route__about">
				<span class="email-route__price email-route__price--<?php echo esc_attr( $route['tone'] ); ?>"><?php echo esc_html( $route['price'] ); ?></span>
				<h2 class="email-route__title"><?php echo esc_html( $route['title'] ); ?></h2>
				<p class="email-route__text"><?php echo wp_kses( $route['text'], anchor_faq_allowed_html() ); ?></p>
			</div>

			<div class="email-route__map">
				<ol class="email-flow">
					<?php foreach ( $route['flow'] as $i => $node ) : ?>
						<?php if ( $i ) : ?>
							<li class="email-flow__link" aria-hidden="true"><?php echo anchor_icon( $route['two_way'] ? 'two-way' : 'arrow-right', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
						<?php endif; ?>
						<li class="email-flow__node<?php echo empty( $node['anchor'] ) ? '' : ' email-flow__node--anchor'; ?>">
							<span class="email-flow__icon"><?php echo anchor_icon( $node['icon'], 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<span class="email-flow__name"><?php echo esc_html( $node['name'] ); ?></span>
							<span class="email-flow__sub"><?php echo esc_html( $node['sub'] ); ?></span>
						</li>
					<?php endforeach; ?>
				</ol>
				<p class="email-route__note"><?php echo esc_html( $route['note'] ); ?></p>
			</div>
		</article>
	<?php endforeach; ?>
</section>

<section class="wrap section email-section">
	<div class="section-head__narrow">
		<div class="eyebrow"><?php echo esc_html( $email['scope']['eyebrow'] ); ?></div>
		<h2 class="section-title"><?php echo esc_html( $email['scope']['title'] ); ?></h2>
	</div>
	<div class="email-scope">
		<?php foreach ( [ 'do', 'dont' ] as $side ) : ?>
			<div class="info-card email-scope__card email-scope__card--<?php echo esc_attr( $side ); ?>">
				<h3 class="info-card__title"><?php echo esc_html( $email['scope'][ $side ]['title'] ); ?></h3>
				<ul class="email-scope__list">
					<?php foreach ( $email['scope'][ $side ]['items'] as $item ) : ?>
						<li>
							<span class="email-scope__mark" aria-hidden="true"><?php echo anchor_icon( 'do' === $side ? 'check' : 'close', 16, 2.4 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<span><strong><?php echo esc_html( $item['title'] ); ?></strong> <?php echo esc_html( $item['text'] ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endforeach; ?>
	</div>
</section>

<?php $diy = $email['diy']; ?>
<section class="wrap section email-section" id="forwards">
	<div class="section-head__narrow">
		<div class="eyebrow"><?php echo esc_html( $diy['eyebrow'] ); ?></div>
		<h2 class="section-title"><?php echo esc_html( $diy['title'] ); ?></h2>
		<p class="section-lede"><?php echo esc_html( $diy['text'] ); ?></p>
	</div>

	<div class="email-diy">
		<div class="console email-dash" role="img" aria-label="<?php esc_attr_e( 'Example of the Email forwarding screen in the Anchor Hosting dashboard: info@yourdomain.com and sales@yourdomain.com each forward to an existing inbox, and a third forward is being added.', 'anchor-theme' ); ?>">
			<div class="console__chrome">
				<div class="console__lights"><span></span><span></span><span></span></div>
				<div class="console__url"><?php echo esc_html( $diy['url'] ); ?></div>
				<span class="relay-demo__tag"><?php esc_html_e( 'Example', 'anchor-theme' ); ?></span>
			</div>
			<div class="email-dash__body">
				<div class="email-dash__domain"><?php echo esc_html( $diy['domain'] ); ?></div>
				<div class="email-dash__tabs">
					<?php foreach ( $diy['tabs'] as $tab ) : ?>
						<span<?php echo $tab === $diy['tab'] ? ' class="is-active"' : ''; ?>><?php echo esc_html( $tab ); ?></span>
					<?php endforeach; ?>
				</div>
				<div class="email-dash__list">
					<?php foreach ( $diy['rows'] as $row ) : ?>
						<div class="email-dash__row">
							<span class="email-dash__route">
								<span class="mono"><?php echo esc_html( $row['from'] ); ?></span>
								<span class="mono email-dash__to">&rarr; <?php echo esc_html( $row['to'] ); ?></span>
							</span>
							<span class="email-dash__status"><?php echo esc_html( $row['status'] ); ?></span>
							<span class="email-dash__edit"><?php esc_html_e( 'Edit', 'anchor-theme' ); ?></span>
						</div>
					<?php endforeach; ?>
					<div class="email-dash__add">
						<span class="email-dash__field mono"><?php echo esc_html( $diy['add']['alias'] ); ?></span>
						<span><?php esc_html_e( 'forwards to', 'anchor-theme' ); ?></span>
						<span class="email-dash__field email-dash__field--wide mono"><?php echo esc_html( $diy['add']['to'] ); ?></span>
						<span class="email-dash__btn"><?php esc_html_e( 'Add forward', 'anchor-theme' ); ?></span>
					</div>
				</div>
			</div>
		</div>

		<ol class="email-diy__steps">
			<?php foreach ( $diy['steps'] as $step ) : ?>
				<li>
					<div>
						<strong><?php echo esc_html( $step['title'] ); ?></strong>
						<p><?php echo esc_html( $step['text'] ); ?></p>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>

	<div class="email-chat">
		<div>
			<h3 class="email-chat__title"><?php echo esc_html( $diy['chat']['title'] ); ?></h3>
			<p class="email-chat__text"><?php echo esc_html( $diy['chat']['text'] ); ?></p>
		</div>
		<a class="btn btn--primary" href="<?php echo esc_url( home_url( $diy['chat']['href'] ) ); ?>">
			<?php echo anchor_icon( 'chat', 18, 2 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php echo esc_html( $diy['chat']['button'] ); ?>
		</a>
	</div>
</section>

<section class="wrap section email-section" id="setup">
	<div class="section-head__narrow">
		<div class="eyebrow"><?php echo esc_html( $email['setup']['eyebrow'] ); ?></div>
		<h2 class="section-title"><?php echo esc_html( $email['setup']['title'] ); ?></h2>
	</div>
	<ol class="email-steps">
		<?php foreach ( $email['setup']['steps'] as $step ) : ?>
			<li class="info-card">
				<div class="email-steps__who"><?php echo esc_html( $step['who'] ); ?></div>
				<h3 class="info-card__title"><?php echo esc_html( $step['title'] ); ?></h3>
				<p class="info-card__text"><?php echo wp_kses( $step['text'], anchor_faq_allowed_html() ); ?></p>
			</li>
		<?php endforeach; ?>
	</ol>
</section>

<?php if ( $content ) : ?>
	<div class="page-simple">
		<div class="prose"><?php the_content(); ?></div>
	</div>
<?php endif; ?>

<section class="wrap section section--faq email-faq">
	<div class="section-head__narrow">
		<div class="eyebrow"><?php esc_html_e( 'FAQ', 'anchor-theme' ); ?></div>
		<h2 class="section-title"><?php echo esc_html( $email['faq_title'] ); ?></h2>
	</div>
	<div class="faq">
		<?php foreach ( $email['faq'] as $item ) : ?>
			<details class="faq__item">
				<summary class="faq__q"><?php echo esc_html( $item['q'] ); ?></summary>
				<div class="faq__a"><p><?php echo wp_kses( $item['a'], anchor_faq_allowed_html() ); ?></p></div>
			</details>
		<?php endforeach; ?>
	</div>
</section>

<section class="cta">
	<div class="cta__inner">
		<div>
			<h2 class="cta__title"><?php echo esc_html( $email['close']['title'] ); ?></h2>
			<p class="cta__text"><?php echo esc_html( $email['close']['text'] ); ?></p>
			<div class="cta__actions">
				<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php echo esc_html( $email['close']['button'] ); ?></a>
			</div>
		</div>
	</div>
</section>
