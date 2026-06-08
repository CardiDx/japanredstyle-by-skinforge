<?php
/**
 * Empty cart page — Cyberskins CS2 design (woodmart-child override)
 *
 * The standard `woocommerce_cart_is_empty` hook (wc_empty_cart_message) and
 * the "Return to shop" logic/filters are preserved; only the markup/classes
 * are customised so the empty state matches the CS2 store design.
 *
 * Based on WooCommerce core cart/cart-empty.php @version 7.0.1
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 */

defined( 'ABSPATH' ) || exit;

// Core fires this only in cart.php; fire it here too so the Cyberskins hero
// (cs_cart_hero) and WooCommerce notices render consistently on the empty cart.
do_action( 'woocommerce_before_cart' );
?>
<section class="cart-body cart-body--empty">
	<div class="container">
		<div class="cart-empty-state">

			<div class="cart-empty-state__icon" aria-hidden="true">
				<svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
					<circle cx="9" cy="21" r="1"/>
					<circle cx="20" cy="21" r="1"/>
					<path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
				</svg>
			</div>

			<?php
			/*
			 * @hooked wc_empty_cart_message - 10
			 */
			do_action( 'woocommerce_cart_is_empty' );
			?>

			<?php if ( wc_get_page_id( 'shop' ) > 0 ) : ?>
				<p class="return-to-shop">
					<a class="btn-cs wc-backward" href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>">
						<?php
							/**
							 * Filter "Return To Shop" text.
							 *
							 * @since 4.6.0
							 * @param string $default_text Default text.
							 */
							echo esc_html( apply_filters( 'woocommerce_return_to_shop_text', __( 'Browse Skins', 'woocommerce' ) ) );
						?>
					</a>
				</p>
			<?php endif; ?>

		</div>
	</div>
</section>
