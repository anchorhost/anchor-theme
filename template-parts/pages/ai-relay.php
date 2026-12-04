<?php
/**
 * AI Relay page layout: a marketing page. AI Relay comes with every Anchor
 * hosting plan and runs inside the customer dashboard (CaptainCore Manager,
 * /account/ai-relay/), so there is no form here.
 *
 * Hero with the three-step explainer → dashboard mockup (ai-relay/demo.php)
 * → editor content → what people ask for → FAQ → closing call to action. Copy lives in anchor_ai_relay().
 *
 * @package AnchorTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$relay   = anchor_ai_relay();
$content = trim( get_the_content() );
?>
<section class="page-hero relay-hero">

	<div>
		<div class="eyebrow"><?php echo esc_html( $relay['eyebrow'] ); ?></div>
		<h1 class="page-hero__title"><?php the_title(); ?></h1>

		<?php if ( has_excerpt() ) : ?>
			<p class="page-hero__text"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php else : ?>
			<p class="page-hero__text"><?php echo esc_html( $relay['lede'] ); ?></p>
		<?php endif; ?>

		<div class="relay-price">
			<span class="relay-price__free"><?php echo esc_html( $relay['price']['big'] ); ?></span>
			<span class="relay-price__then"><?php echo esc_html( $relay['price']['then'] ); ?></span>
			<span class="relay-price__note"><?php echo esc_html( $relay['price']['note'] ); ?></span>
		</div>

		<div class="relay-hero__ctas">
			<a class="btn btn--primary" href="<?php echo esc_url( home_url( $relay['cta']['primary']['href'] ) ); ?>">
				<?php echo anchor_icon( 'sparkle', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php echo esc_html( $relay['cta']['primary']['label'] ); ?>
			</a>
			<a class="btn btn--ghost" href="<?php echo esc_url( home_url( $relay['cta']['secondary']['href'] ) ); ?>"><?php echo esc_html( $relay['cta']['secondary']['label'] ); ?></a>
		</div>
	</div>

	<ol class="relay-steps">
		<?php foreach ( $relay['steps'] as $i => $step ) : ?>
			<li class="relay-step">
				<span class="relay-step__num mono"><?php echo esc_html( str_pad( $i + 1, 2, '0', STR_PAD_LEFT ) ); ?></span>
				<div>
					<div class="relay-step__title"><?php echo esc_html( $step['title'] ); ?></div>
					<p class="relay-step__text"><?php echo esc_html( $step['text'] ); ?></p>
				</div>
			</li>
		<?php endforeach; ?>
	</ol>

</section>

<?php get_template_part( 'template-parts/pages/ai-relay/demo', null, [ 'demo' => $relay['demo'] ] ); ?>

<?php if ( $content ) : ?>
	<div class="page-simple">
		<div class="prose"><?php the_content(); ?></div>
	</div>
<?php endif; ?>

<?php if ( $relay['asks'] ) : ?>
<section class="wrap section relay-asks">
	<div class="section-head__narrow">
		<div class="eyebrow"><?php echo esc_html( $relay['asks_head']['eyebrow'] ); ?></div>
		<h2 class="section-title"><?php echo esc_html( $relay['asks_head']['title'] ); ?></h2>
	</div>
	<div class="info-grid relay-asks__grid">
		<?php foreach ( $relay['asks'] as $ask ) : ?>
			<div class="info-card">
				<h3 class="info-card__title"><?php echo esc_html( $ask['title'] ); ?></h3>
				<p class="info-card__text"><?php echo esc_html( $ask['text'] ); ?></p>
			</div>
		<?php endforeach; ?>
	</div>
</section>
<?php endif; ?>

<?php if ( $relay['faq'] ) : ?>
<section class="wrap section section--faq relay-faq">
	<div class="section-head__narrow">
		<div class="eyebrow"><?php esc_html_e( 'The fine print', 'anchor-theme' ); ?></div>
		<h2 class="section-title"><?php echo esc_html( $relay['faq_title'] ); ?></h2>
	</div>
	<div class="faq">
		<?php foreach ( $relay['faq'] as $item ) : ?>
			<details class="faq__item">
				<summary class="faq__q"><?php echo esc_html( $item['q'] ); ?></summary>
				<div class="faq__a"><p><?php echo esc_html( $item['a'] ); ?></p></div>
			</details>
		<?php endforeach; ?>
	</div>
</section>
<?php endif; ?>

<section class="cta relay-close">
	<div class="cta__inner">
		<div>
			<h2 class="cta__title"><?php echo esc_html( $relay['close']['title'] ); ?></h2>
			<p class="cta__text"><?php echo esc_html( $relay['close']['text'] ); ?></p>
			<div class="cta__actions">
				<a class="btn btn--primary" href="<?php echo esc_url( home_url( $relay['cta']['secondary']['href'] ) ); ?>"><?php echo esc_html( $relay['close']['button'] ); ?></a>
				<a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Talk to us', 'anchor-theme' ); ?></a>
			</div>
		</div>
	</div>
</section>
