<?php
/**
 * Catalog data for the Beauty Balance landing.
 */
defined( 'ABSPATH' ) || exit;

/**
 * Resolve the three pillow ranges from their UK WooCommerce product records.
 * Product translations and variation IDs are resolved at runtime.
 */
function pilloway_beauty_catalog(): array {
    // Reuse within this request only; prices, stock and language refresh on the next request.
    static $resolved = null;
    if ( null !== $resolved ) {
        return $resolved;
    }
    $ranges = [
        'satin'  => [395 => 'BB-10200', 1369 => 'BB-10201', 1371 => 'BB-10203', 1373 => 'BB-10202', 1375 => 'BB-10204', 1377 => 'BB-10205', 1379 => 'BB-10206'],
        'lyocell' => [333 => 'BB-10210', 1087 => 'BB-10211', 1089 => 'BB-10213', 1091 => 'BB-10214', 1093 => 'BB-10215', 1095 => 'BB-10212'],
        'silk'   => [331 => 'BB-10221', 1075 => 'BB-10222', 1077 => 'BB-10223', 1079 => 'BB-10226', 1081 => 'BB-10225', 1083 => 'PROM-2627219000-UK'],
    ];
    $catalog = array_fill_keys( array_keys( $ranges ), [] );
    if ( ! function_exists( 'wc_get_product' ) ) {
        return $catalog;
    }

    $coupon = pilloway_eu_coupon();
    foreach ( $ranges as $material => $ids ) {
        foreach ( $ids as $source_id => $sku ) {
            $id = pilloway_eu_product_id( $sku );
            $parent = $id ? wc_get_product( $id ) : false;
            if ( ! $parent || 'publish' !== $parent->get_status() ) {
                continue;
            }
            $children = $parent->is_type( 'variable' ) ? $parent->get_children() : [ $id ];
            foreach ( $children as $child ) {
                $product = (int) $child === (int) $id ? $parent : wc_get_product( $child );
                if ( ! $product || 'publish' !== $product->get_status() ) {
                    continue;
                }
                $image_id = $product->get_image_id() ?: $parent->get_image_id();
                $discount_price = null;
                if ( $coupon && '' !== $product->get_price()
                    && $coupon->is_valid_for_product( $product )
                    && ( ! $coupon->get_exclude_sale_items() || ! $product->is_on_sale() ) ) {
                    $discount_price = pilloway_eu30_quote( $product );
                }
                $color = $product->get_attribute( 'pa_kolir' ) ?: $product->get_attribute( 'pa_color' );
                $catalog[ $material ][] = [
                    'id' => (int) $id,
                    'sourceId' => (int) $source_id,
                    'variationId' => $product->is_type( 'variation' ) ? $product->get_id() : 0,
                    'attributes' => $product->is_type( 'variation' ) ? $product->get_variation_attributes() : [],
                    'sku' => $product->get_sku(),
                    'name' => $product->get_name(),
                    'color' => mb_convert_case( $color ?: trim( preg_replace( '/^.*(?:—|–)\s*/u', '', $product->get_name() ) ), MB_CASE_TITLE, 'UTF-8' ),
                    'image' => wp_get_attachment_image_url( $image_id, 'woocommerce_single' ) ?: '',
                    'srcset' => wp_get_attachment_image_srcset( $image_id, 'woocommerce_single' ) ?: '',
                    'price' => $product->get_price() === '' ? null : wc_get_price_to_display( $product ),
                    'promoPrice' => $discount_price,
                    'maxQuantity' => $product->get_max_purchase_quantity() < 0 ? 999 : $product->get_max_purchase_quantity(),
                    'available' => $product->is_purchasable() && $product->is_in_stock(),
                    'url' => $product->get_permalink(),
                ];
            }
        }
    }
    $resolved = $catalog;
    return $resolved;
}
