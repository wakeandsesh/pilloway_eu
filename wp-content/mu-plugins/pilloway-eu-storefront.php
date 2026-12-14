<?php
/** Plugin Name: Pilloway EU storefront */
defined( 'ABSPATH' ) || exit;

const PILLOWAY_EU_COUPON = 'EU30';

function pilloway_eu_language(): string {
    return function_exists( 'pll_current_language' ) ? ( pll_current_language( 'slug' ) ?: 'en' ) : 'en';
}

function pilloway_eu_copy( string $uk, string $ru ): string {
    static $copy;
    $copy ??= require __DIR__ . '/pilloway-collections/copy.php';
    $language = pilloway_eu_language();
    return match ( $language ) {
        'uk' => $uk,
        'ru' => $ru,
        default => $copy[ $uk ][ $language ] ?? $copy[ $uk ]['en'] ?? $uk,
    };
}

function pilloway_eu_page_id( string $slug ): int {
    $page = get_page_by_path( $slug );
    if ( ! $page ) {
        return 0;
    }
    return function_exists( 'pll_get_post' ) ? (int) pll_get_post( $page->ID, pilloway_eu_language() ) : (int) $page->ID;
}

function pilloway_eu_product_id( string $sku ): int {
    if ( ! function_exists( 'wc_get_product_id_by_sku' ) ) {
        return 0;
    }
    $id = wc_get_product_id_by_sku( $sku );
    return $id && function_exists( 'pll_get_post' ) ? (int) pll_get_post( $id, pilloway_eu_language() ) : (int) $id;
}

/**
 * Only advertise unconditional offers that can be quoted before checkout.
 * WooCommerce still validates the actual cart when a customer uses the code.
 */
function pilloway_eu_coupon(): ?WC_Coupon {
    if ( ! function_exists( 'wc_coupons_enabled' ) || ! wc_coupons_enabled() || 'EUR' !== get_woocommerce_currency() ) {
        return null;
    }
    $coupon = new WC_Coupon( PILLOWAY_EU_COUPON );
    if ( ! $coupon->get_id() || 'publish' !== get_post_status( $coupon->get_id() )
        || 'percent' !== $coupon->get_discount_type() || 30.0 !== (float) $coupon->get_amount()
        || ( $coupon->get_date_expires() && $coupon->get_date_expires()->getTimestamp() <= time() )
        || ( $coupon->get_usage_limit() && $coupon->get_usage_count() >= $coupon->get_usage_limit() )
        || $coupon->get_usage_limit_per_user() || $coupon->get_email_restrictions()
        || (float) $coupon->get_minimum_amount() > 0 || (float) $coupon->get_maximum_amount() > 0
        || $coupon->get_limit_usage_to_x_items() ) {
        return null;
    }
    return $coupon;
}

add_filter( 'template_include', static function ( $template ) {
    if ( ! is_page() ) {
        return $template;
    }
    $id = get_queried_object_id();
    $collection = get_page_template_slug( $id );
    foreach ( [ 'correct-shape', 'family-dream' ] as $slug ) {
        $file = 'page-' . $slug . '.php';
        if ( $file === $collection || $id === pilloway_eu_page_id( $slug ) ) {
            return __DIR__ . '/pilloway-collections/' . $file;
        }
    }
    return $template;
}, 90 );
