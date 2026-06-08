<?php
/**
 * Checkout Form — Cyberskins design (front-page style)
 *
 * Visual override only. Structure mirrors WooCommerce's default
 * checkout/form-checkout.php 1:1 — every core do_action hook is kept in the
 * same order, so billing/shipping fields, coupon, order review, payment
 * methods and the Place Order button all render & function natively.
 * We only add cyberskins wrappers (compact hero + 2-column grid) and classes.
 *
 * @see wp-content/plugins/woocommerce/templates/checkout/form-checkout.php
 * @package woodmart-child
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<!-- ── Compact hero (About Us style: title + description, no label, no 100vh) ── -->
<section class="co-hero" aria-label="Checkout">
    <div class="container co-hero__inner">
        <h1 class="co-hero__heading">Secure <em>Checkout</em></h1>
        <p class="co-hero__text">You're one step away. Confirm your details and pay securely — your CS2 skins are delivered instantly via Steam Trade Offer.</p>
    </div>
</section>

<div class="co-wrap">
    <div class="container">

        <?php do_action( 'woocommerce_before_checkout_form', $checkout ); ?>

        <?php
        // If checkout registration is disabled and not logged in, the user cannot checkout.
        if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
            echo '<p class="co-must-login">' . esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'woocommerce' ) ) ) . '</p>';
            echo '</div></div>';
            return;
        }
        ?>

        <form name="checkout" method="post" class="checkout woocommerce-checkout co-form" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data" aria-label="<?php echo esc_attr__( 'Checkout', 'woocommerce' ); ?>">

            <div class="co-grid">

                <!-- ══ LEFT: customer details (billing / shipping) ══ -->
                <div class="co-col co-col--form">
                    <?php if ( $checkout->get_checkout_fields() ) : ?>

                        <?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>

                        <div class="col2-set" id="customer_details">
                            <div class="col-1">
                                <?php do_action( 'woocommerce_checkout_billing' ); ?>
                            </div>

                            <div class="col-2">
                                <?php do_action( 'woocommerce_checkout_shipping' ); ?>
                            </div>
                        </div>

                        <?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>

                    <?php endif; ?>
                </div>

                <!-- ══ RIGHT: order summary + payment ══ -->
                <aside class="co-col co-col--review" aria-label="Order summary">
                    <div class="co-review-card">

                        <?php do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>

                        <h3 id="order_review_heading" class="co-review-heading"><?php esc_html_e( 'Your order', 'woocommerce' ); ?></h3>

                        <?php do_action( 'woocommerce_checkout_before_order_review' ); ?>

                        <div id="order_review" class="woocommerce-checkout-review-order">
                            <?php do_action( 'woocommerce_checkout_order_review' ); ?>
                        </div>

                        <?php do_action( 'woocommerce_checkout_after_order_review' ); ?>

                    </div>
                </aside>

            </div>

        </form>

        <?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>

    </div>
</div>
