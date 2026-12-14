<?php
/**
 * Frontend-only EU30 quotes. Never changes product, coupon or feed prices.
 */
defined( 'ABSPATH' ) || exit;

function pilloway_eu30_quote( $product ): ?float {
    if ( ! $product instanceof WC_Product || 'EUR' !== get_woocommerce_currency()
        || ! function_exists( 'pilloway_eu_coupon' ) ) {
        return null;
    }
    static $coupon_checked = false, $coupon = null;
    if ( ! $coupon_checked ) {
        $coupon = pilloway_eu_coupon();
        $coupon_checked = true;
    }
    if ( ! $coupon || '' === $product->get_price()
        || ! $coupon->is_valid_for_product( $product )
        || ( $coupon->get_exclude_sale_items() && $product->is_on_sale() ) ) {
        return null;
    }
    // Match WooCommerce's one-item percentage discount and currency precision.
    // Round the discount, not the resulting price; these differ at half units.
    $price = (float) $product->get_price();
    $discount = wc_round_discount(
        $coupon->get_discount_amount( $price, array( 'data' => $product, 'quantity' => 1 ), true ),
        wc_get_price_decimals()
    );
    return (float) round(
        wc_get_price_to_display( $product, array( 'price' => max( 0, $price - $discount ) ) ),
        wc_get_price_decimals()
    );
}

function pilloway_eu30_badge( $product ): string {
    $price = pilloway_eu30_quote( $product );
    if ( null === $price || $product->is_type( array( 'variable', 'grouped', 'external' ) ) ) {
        return '';
    }
    return '<small class="pw-promo-price"><strong>' . wc_price( $price )
        . '</strong><span>' . esc_html( pilloway_eu_copy( '−30% новорічна знижка за промокодом', '−30% новогодняя скидка по промокоду' ) )
        . ' <b>' . esc_html( PILLOWAY_EU_COUPON ) . '</b></span></small>';
}

add_filter( 'woocommerce_get_price_html', function ( $html, $product ) {
    // Preserve administrative, checkout, email and machine-readable prices.
    if ( is_admin() || wp_doing_cron() || ( defined( 'WP_CLI' ) && WP_CLI )
        || ( defined( 'REST_REQUEST' ) && REST_REQUEST )
        || ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() ) )
        || doing_action( 'woocommerce_email_order_details' )
        || false !== strpos( $html, 'pw-promo-price' ) ) {
        return $html;
    }
    return $html . pilloway_eu30_badge( $product );
}, 25, 2 );

add_action( 'wp_enqueue_scripts', function () {
    if ( ! function_exists( 'get_woocommerce_currency' ) || 'EUR' !== get_woocommerce_currency() ) {
        return;
    }
    wp_enqueue_style( 'pilloway-promo-price', plugins_url( 'pilloway-promo-price.css', __FILE__ ), array(), filemtime( __DIR__ . '/pilloway-promo-price.css' ) );
}, 30 );
