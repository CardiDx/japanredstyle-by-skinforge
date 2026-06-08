<?php
/**
 * 404 — Page Not Found · Cyberskins CS2 design (woodmart-child)
 * Matches the front-page dark gaming aesthetic: glitch 404, glow, noise, btn-cs.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
?>

<section class="cs-404" aria-labelledby="cs404Title">
	<span class="cs-404__noise" aria-hidden="true"></span>
	<span class="cs-404__glow" aria-hidden="true"></span>

	<div class="container cs-404__inner">

		<div class="cs-404__code" data-text="404" aria-hidden="true">404</div>

		<h1 class="cs-404__title" id="cs404Title">Skin <em>Not Found</em></h1>

		<p class="cs-404__text">
			The page you’re looking for has been traded away, deleted, or never existed.
			Let’s get you back to the good stuff.
		</p>

		<div class="cs-404__actions">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-cs cs-404__btn">
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9.5 12 3l9 6.5"/><path d="M5 10v10h14V10"/><path d="M9 20v-6h6v6"/></svg>
				Back to Home
			</a>
			<a href="<?php echo esc_url( $shop_url ); ?>" class="btn-cs-ghost cs-404__btn">
				Browse Skins
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
			</a>
		</div>

		<button type="button" class="cs-404__search" aria-haspopup="dialog" aria-controls="searchOverlay" id="headerSearchBtnAlt">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
			Search the catalog instead
		</button>

	</div>
</section>

<script>
/* Open the existing search overlay from the 404 search link */
(function () {
	var alt = document.getElementById('headerSearchBtnAlt');
	var trigger = document.getElementById('headerSearchBtn');
	if (alt && trigger) {
		alt.addEventListener('click', function () { trigger.click(); });
	}
})();
</script>

<?php
get_footer();
