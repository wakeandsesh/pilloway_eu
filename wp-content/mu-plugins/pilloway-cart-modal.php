<?php
/** Plugin Name: Pilloway cart modal navigation */
defined( 'ABSPATH' ) || exit;

add_action( 'template_redirect', static function () {
    if ( ! function_exists( 'is_cart' ) || ! is_cart() || is_preview() ) {
        return;
    }
    $home = function_exists( 'pll_home_url' ) ? pll_home_url( pilloway_eu_language() ) : home_url( '/' );
    nocache_headers();
    if ( wp_safe_redirect( add_query_arg( 'pilloway-cart', 'open', $home ?: home_url( '/' ) ) ) ) {
        exit;
    }
}, 5 );

// A classic WooCommerce product form reloads the page after a successful add.
add_filter( 'woocommerce_add_to_cart_redirect', static function ( $url, $product = null ) {
    if ( ! $product instanceof WC_Product || wp_doing_ajax() ) {
        return $url;
    }
    $fallback = $product->get_permalink();
    $return_to = wp_validate_redirect( $url ?: wp_get_referer(), $fallback );
    return add_query_arg( 'pilloway-cart', 'open', remove_query_arg( 'add-to-cart', $return_to ) );
}, 20, 2 );

add_action( 'wp_enqueue_scripts', static function () {
    if ( ! function_exists( 'wc_get_cart_url' ) ) {
        return;
    }
    $urls = [ wc_get_cart_url() ];
    $page_id = wc_get_page_id( 'cart' );
    if ( $page_id > 0 && function_exists( 'pll_get_post_translations' ) ) {
        foreach ( pll_get_post_translations( $page_id ) as $translation ) {
            $url = get_permalink( $translation );
            if ( $url ) {
                $urls[] = $url;
            }
        }
    }

    $name = 'pilloway-cart-modal';
    wp_enqueue_style( $name, plugins_url( "$name.css", __FILE__ ), [], filemtime( __DIR__ . "/$name.css" ) );
    wp_enqueue_script( $name, plugins_url( "$name.js", __FILE__ ), [], filemtime( __DIR__ . "/$name.js" ), true );
    wp_localize_script( $name, 'pillowayCartModal', [
        'urls' => array_values( array_unique( $urls ) ),
        'api' => rest_url( 'wc/store/v1/cart' ),
        'checkout' => is_checkout() ? '' : wc_get_checkout_url(),
        'checkoutLabel' => __( 'Proceed to checkout', 'woocommerce' ),
        'title' => pilloway_eu_copy( 'Ваш кошик', 'Ваша корзина' ),
        'close' => pilloway_eu_copy( 'Закрити', 'Закрыть' ),
        'loading' => pilloway_eu_copy( 'Завантажуємо…', 'Загружаем…' ),
        'error' => pilloway_eu_copy( 'Не вдалося завантажити кошик.', 'Не удалось загрузить корзину.' ),
        'empty' => pilloway_eu_copy( 'Ваш кошик порожній.', 'Ваша корзина пуста.' ),
    ] );
} );

add_action( 'woocommerce_before_checkout_form', static function () {
    printf( '<p><a class="pw-checkout-cart-trigger" href="%s">%s</a></p>',
        esc_url( wc_get_cart_url() ), esc_html( pilloway_eu_copy( 'Ваш кошик', 'Ваша корзина' ) )
    );
}, 8 );
