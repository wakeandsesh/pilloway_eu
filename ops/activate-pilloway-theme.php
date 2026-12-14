<?php
/** Activate the shared Pilloway storefront theme on EU without importing UA navigation or content. */
if ( PHP_SAPI !== 'cli' ) {
    exit( 1 );
}
require dirname( __DIR__ ) . '/wp-load.php';

$host = wp_parse_url( home_url(), PHP_URL_HOST );
if ( ! function_exists( 'get_woocommerce_currency' ) || 'EUR' !== get_woocommerce_currency()
    || ! in_array( $host, [ 'pilloway.eu', 'www.pilloway.eu', 'localhost', '127.0.0.1' ], true )
    || ! wp_get_theme( 'pilloway' )->exists() ) {
    throw new RuntimeException( 'Expected the EU WooCommerce installation with the Pilloway theme available.' );
}
if ( 'pilloway' !== get_stylesheet() && 'twentytwentyfive' !== get_stylesheet() ) {
    throw new RuntimeException( 'Unexpected active theme. Check its templates before switching.' );
}

// Share the EU template parts with the copied theme, including the existing localized footer.
$templates = get_posts( [
    'post_type' => [ 'wp_template', 'wp_template_part' ],
    'post_status' => 'any',
    'numberposts' => -1,
    'fields' => 'ids',
    'tax_query' => [ [ 'taxonomy' => 'wp_theme', 'field' => 'name', 'terms' => 'twentytwentyfive' ] ],
] );
foreach ( $templates as $id ) {
    $result = wp_set_object_terms( $id, 'pilloway', 'wp_theme', true );
    if ( is_wp_error( $result ) ) {
        throw new RuntimeException( $result->get_error_message() );
    }
}
$mods = get_option( 'theme_mods_twentytwentyfive', [] );
if ( 'pilloway' !== get_stylesheet() ) {
    if ( ! get_option( 'theme_mods_pilloway' ) ) {
        update_option( 'theme_mods_pilloway', $mods );
    }
    switch_theme( 'pilloway' );
}
do_action( 'litespeed_purge_all' );
echo "Pilloway theme enabled for EU.\n";
