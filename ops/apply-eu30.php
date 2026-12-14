<?php
/** Run with PHP in the EU WordPress container. Pass --publish after editorial approval. */
if ( PHP_SAPI !== 'cli' ) {
    exit( 1 );
}
require dirname( __DIR__ ) . '/wp-load.php';

$host = wp_parse_url( home_url(), PHP_URL_HOST );
if ( ! function_exists( 'get_woocommerce_currency' ) || 'EUR' !== get_woocommerce_currency()
    || ! in_array( $host, [ 'pilloway.eu', 'www.pilloway.eu', 'localhost', '127.0.0.1' ], true )
    || ! function_exists( 'pll_save_post_translations' ) ) {
    throw new RuntimeException( 'Expected the Pilloway EU WooCommerce and Polylang installation.' );
}

$articles = require WP_CONTENT_DIR . '/mu-plugins/pilloway-holiday/articles.php';
$pages = [];
foreach ( array_keys( $articles ) as $language ) {
    foreach ( [ 'beauty-balance', 'correct-shape', 'family-dream' ] as $slug ) {
        $page = get_page_by_path( $slug );
        $translated = $page ? pll_get_post( $page->ID, $language ) : 0;
        if ( ! $translated ) {
            throw new RuntimeException( "Missing $slug ($language)." );
        }
        $pages[ $language ][ $slug ] = get_permalink( $translated );
    }
}

$coupon = new WC_Coupon( PILLOWAY_EU_COUPON );
$coupon->set_code( PILLOWAY_EU_COUPON );
$coupon->set_props( [
    'discount_type' => 'percent', 'amount' => 30,
    'individual_use' => true, 'exclude_sale_items' => false, 'free_shipping' => false,
    'date_expires' => null, 'usage_limit' => 0, 'usage_limit_per_user' => 0, 'limit_usage_to_x_items' => null,
    'minimum_amount' => 0, 'maximum_amount' => 0, 'email_restrictions' => [],
    'product_ids' => [], 'excluded_product_ids' => [], 'product_categories' => [], 'excluded_product_categories' => [],
] );
$coupon->save();
wp_update_post( [ 'ID' => $coupon->get_id(), 'post_status' => 'publish' ], true );
update_option( 'woocommerce_enable_coupons', 'yes' );

$publish = in_array( '--publish', $argv, true );
$translations = [];
$code = '<strong>' . esc_html( PILLOWAY_EU_COUPON ) . '</strong>';
$cover = content_url( 'mu-plugins/pilloway-holiday/blog-cover.webp' );
foreach ( $articles as $language => [ $title, $intro, $products, $description, $instructions, $terms, $choose ] ) {
    $slug = 'pilloway-new-year-' . $language;
    $existing = get_page_by_path( $slug, OBJECT, 'post' );
    $links = [];
    foreach ( $pages[ $language ] as $collection => $url ) {
        $name = [ 'beauty-balance' => 'Beauty Balance®', 'correct-shape' => 'Correct Shape®', 'family-dream' => 'Family Dream®' ][ $collection ];
        $links[] = '<li><a href="' . esc_url( $url ) . '">' . esc_html( $choose . ' ' . $name ) . '</a></li>';
    }
    $content = '<figure class="wp-block-image"><img src="' . esc_url( $cover ) . '" alt="' . esc_attr( $title ) . '"></figure>'
        . '<p>' . sprintf( esc_html( $intro ), $code ) . '</p>'
        . '<h2>' . esc_html( $products ) . '</h2><p>' . esc_html( $description ) . '</p><ul>' . implode( '', $links ) . '</ul>'
        . '<h2>' . esc_html( $instructions ) . '</h2><p>' . sprintf( esc_html( $terms ), $code ) . '</p>';
    $id = wp_insert_post( wp_slash( [
        'ID' => $existing->ID ?? 0, 'post_type' => 'post', 'post_name' => $slug, 'post_title' => $title,
        'post_status' => $publish ? 'publish' : ( $existing->post_status ?? 'draft' ),
        'post_content' => $content, 'post_excerpt' => sprintf( $intro, PILLOWAY_EU_COUPON ),
    ] ), true );
    if ( is_wp_error( $id ) ) {
        throw new RuntimeException( $id->get_error_message() );
    }
    pll_set_post_language( $id, $language );
    $translations[ $language ] = $id;
}
pll_save_post_translations( $translations );
do_action( 'litespeed_purge_all' );
printf( "%s, coupon %d, %d linked articles.\n", PILLOWAY_EU_COUPON, $coupon->get_id(), count( $translations ) );
