<?php
/** Plugin Name: Pilloway EU cart promotion */
defined( 'ABSPATH' ) || exit;

function pilloway_eu_coupon_form(): string {
    if ( ! pilloway_eu_coupon() ) {
        return '';
    }
    $label = pilloway_eu_copy( 'Промокод', 'Промокод' );
    $apply = pilloway_eu_copy( 'Застосувати', 'Применить' );
    return '<form class="pw-cart-coupon"><label>' . esc_html( $label )
        . '<span class="pw-cart-coupon-row"><input name="coupon_code" maxlength="100" autocomplete="off" required placeholder="'
        . esc_attr( PILLOWAY_EU_COUPON ) . '"><button type="submit">' . esc_html( $apply )
        . '</button></span></label><p class="pw-cart-coupon-status" role="status"></p>'
        . '<div class="pw-cart-coupon-summary"></div><ul class="pw-cart-coupons-applied"></ul></form>';
}

add_filter( 'render_block_woocommerce/mini-cart-footer-block', static function ( $html ) {
    return preg_replace( '/(<div\b[^>]*>)/', '$1' . pilloway_eu_coupon_form(), $html, 1 );
}, 30 );

add_action( 'wp', static function () {
    if ( pilloway_eu_coupon() && is_checkout() && ! is_wc_endpoint_url() ) {
        remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form', 10 );
        add_action( 'woocommerce_before_checkout_form', static function () {
            echo pilloway_eu_coupon_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        }, 10 );
    }
} );

add_action( 'wp_body_open', static function () {
    if ( ! pilloway_eu_coupon() ) {
        return;
    }
    echo '<div class="pw-promo-ribbon"><span aria-hidden="true">❄</span><strong>−30%</strong><span>'
        . esc_html( pilloway_eu_copy( 'Новорічний розпродаж за промокодом', 'Новогодняя распродажа по промокоду' ) )
        . '</span><b>' . esc_html( PILLOWAY_EU_COUPON ) . '</b><span aria-hidden="true">❄</span></div>';
}, 30 );

add_action( 'wp_enqueue_scripts', static function () {
    if ( ! pilloway_eu_coupon() ) {
        return;
    }
    wp_enqueue_style( 'pilloway-cart-promo', plugins_url( 'pilloway-cart-promo.css', __FILE__ ), [], filemtime( __DIR__ . '/pilloway-cart-promo.css' ) );
    wp_enqueue_script( 'pilloway-cart-promo', plugins_url( 'pilloway-cart-promo.js', __FILE__ ), [], filemtime( __DIR__ . '/pilloway-cart-promo.js' ), true );
    wp_localize_script( 'pilloway-cart-promo', 'pillowayCartPromo', [
        'api' => rest_url( 'wc/store/v1/cart' ),
        'locale' => str_replace( '_', '-', get_locale() ),
        'discount' => pilloway_eu_copy( 'Знижка', 'Скидка' ),
        'total' => pilloway_eu_copy( 'Разом', 'Итого' ),
        'remove' => pilloway_eu_copy( 'Видалити', 'Удалить' ),
        'applied' => pilloway_eu_copy( 'Промокод застосовано.', 'Промокод применён.' ),
        'removed' => pilloway_eu_copy( 'Промокод видалено.', 'Промокод удалён.' ),
        'error' => pilloway_eu_copy( 'Не вдалося оновити промокод. Перевірте код і спробуйте ще раз.', 'Не удалось обновить промокод. Проверьте код и попробуйте снова.' ),
    ] );
} );
