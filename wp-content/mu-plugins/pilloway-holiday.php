<?php
/**
 * Plugin Name: Pilloway seasonal collection
 * Description: Lightweight New Year selection on the EU storefront.
 */
defined( 'ABSPATH' ) || exit;

function pilloway_holiday_home(): bool {
    return is_front_page() && ! is_paged() && ! is_search() && ! isset( $_GET['ccf'] );
}
add_action( 'wp_enqueue_scripts', static function () {
    if ( ! pilloway_holiday_home() && ! is_page( array_filter( array_map( 'pilloway_eu_page_id', [ 'beauty-balance', 'correct-shape', 'family-dream' ] ) ) ) ) { return; }
    wp_enqueue_style( 'pilloway-holiday', plugins_url( 'pilloway-holiday.css', __FILE__ ), [], filemtime( __DIR__ . '/pilloway-holiday.css' ) );
} );
function pilloway_holiday_render( $html = '' ) {
    static $rendered = false;
    if ( $rendered || ! function_exists( 'wc_get_product' ) ) { return $html; }
    $rendered = true;
    $tr = 'pilloway_eu_copy';
    $items = [
        ['BB-10203', 'Beauty Balance®', $tr( 'Антивікова beauty-подушка, ортопедична, проти зморшок сну', 'Антивозрастная beauty-подушка, ортопедическая, против морщин сна' ), ''],
        ['FD-10464-2125985774-UK', 'Family Dream®', $tr( 'Ортопедична для сну, розміри для всієї родини XXS–XL', 'Ортопедическая для сна, размеры для всей семьи XXS–XL' ), ''],
        ['BB-10362', 'Beauty Balance® LASH', $tr( 'Для beauty-салонів та lash-майстрів, комплект із 3 подушок', 'Для beauty-салонов и lash-мастеров, комплект из 3 подушек' ), ''],
        ['BB-10403-2519273312-UK', 'Correct Shape®', $tr( 'Для комфортного сидіння', 'Для комфортного сидения' ), $tr( 'Профільована форма', 'Профилированная форма' )],
    ];
    $items[] = [ 'CS-10013', 'Correct Shape®', $tr( 'Для авто та офісу', 'Для авто и офиса' ), $tr( 'Комфорт у кріслі', 'Комфорт в кресле' ) ];
    $promotion = pilloway_eu_coupon();
    $certificate_id = pilloway_eu_page_id( 'patenty-ta-sertyfikaty' );
    ob_start();
    ?>
    <section class="pw-holiday" aria-labelledby="pw-holiday-title">
      <div class="pw-holiday-snow" aria-hidden="true">
      <?php for ( $flake = 0; $flake < 18; $flake++ ) :
          // Stable irregular distribution: cache-friendly and no animation JavaScript.
          $seed = hexdec( substr( md5( 'pilloway-snow-' . $flake ), 0, 7 ) );
          $snow_style = sprintf( '--snow-x:%s%%;--snow-size:%dpx;--snow-duration:%ss;--snow-delay:-%ss;--snow-drift:%dpx;--snow-opacity:%s',
              2 + ( $seed % 920 ) / 10, 20 + $seed % 15, 19 + $seed % 120 / 10,
              $seed % 240 / 10, $seed % 61 - 30, 0.20 + $seed % 13 / 100 );
          ?>
        <svg viewBox="0 0 32 32" style="<?php echo esc_attr( $snow_style ); ?>" focusable="false"><g fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="M16 2v28M4 9l24 14M4 23L28 9M12 5l4 4 4-4M12 27l4-4 4 4M5 14l5-1-1-5M27 18l-5 1 1 5M9 24l1-5-5-1M23 8l-1 5 5 1"/></g></svg>
      <?php endfor; ?>
      </div>
      <div class="pw-holiday-intro">
        <h2 id="pw-holiday-title"><?php echo esc_html( $tr( 'Комфортні подушки на всі випадки життя', 'Комфортные подушки на все случаи жизни' ) ); ?></h2>
        <div class="pw-holiday-mobile-scene" aria-hidden="true"></div>
        <p><?php echo esc_html( $tr( 'Даруйте затишок. Обирайте своє.', 'Дарите уют. Выбирайте своё.' ) ); ?></p>
        <?php if ( $certificate_id ) : ?><a class="pw-holiday-certificates" href="<?php echo esc_url( get_permalink( $certificate_id ) ); ?>"><?php echo esc_html( $tr( 'Патенти та сертифікати продукції', 'Патенты и сертификаты продукции' ) ); ?> <?php echo pilloway_arrow( 'up-right' ); ?></a><?php endif; ?>
        <?php if ( $promotion ) : ?>
        <p class="pw-holiday-sale"><?php echo esc_html( $tr( 'Новорічний розпродаж', 'Новогодняя распродажа' ) ); ?></p>
        <p class="pw-holiday-offer"><strong>−30%</strong> <?php echo esc_html( $tr( 'на подушки за промокодом', 'на подушки по промокоду' ) ); ?> <b><?php echo esc_html( PILLOWAY_EU_COUPON ); ?></b></p>
        <?php $article = get_page_by_path( 'pilloway-new-year-' . pilloway_eu_language(), OBJECT, 'post' ); ?>
        <?php if ( $article && 'publish' === $article->post_status ) : ?>
            <a href="<?php echo esc_url( get_permalink( $article ) ); ?>"><?php echo esc_html( get_the_title( $article ) ); ?></a>
        <?php endif; ?>
        <?php endif; ?>
        <a class="pw-holiday-choose" href="#pw-holiday-products"><?php echo esc_html( $tr( 'Обрати подушку', 'Выбрать подушку' ) ); ?> <?php echo pilloway_arrow( 'down' ); ?></a>
      </div>
      <?php if ( is_file( __DIR__ . '/pilloway-holiday/santa.webp' ) ) : ?>
      <img class="pw-holiday-santa" src="<?php echo esc_url( plugins_url( 'pilloway-holiday/santa.webp', __FILE__ ) ); ?>" alt="" width="600" height="800" fetchpriority="high" decoding="async">
      <span class="pw-holiday-magic-pillow" aria-hidden="true"></span>
      <?php endif; ?>
      <div class="pw-holiday-products" id="pw-holiday-products">
      <?php foreach ( $items as $position => [ $id, $name, $purpose, $detail ] ) :
          $id = pilloway_eu_product_id( $id );
          $product = wc_get_product( $id );
          if ( ! $product || 'publish' !== $product->get_status() ) { continue; }
          ?>
        <a class="pw-holiday-product pw-holiday-product-<?php echo (int) $position; ?>" href="<?php echo esc_url( $product->get_permalink() ); ?>">
          <span class="pw-holiday-object" aria-hidden="true"></span>
          <span class="pw-holiday-purpose"><?php echo esc_html( $purpose ); ?></span>
          <span class="pw-holiday-link"><?php echo esc_html( $tr( 'Обрати', 'Выбрать' ) ); ?> <?php echo pilloway_arrow( 'up-right' ); ?></span>
        </a>
      <?php endforeach; ?>
      </div>
    </section>
    <?php
    return ob_get_clean() . $html;
}
add_filter( 'render_block', static function ( $html, $block ) {
    return pilloway_holiday_home() && str_contains( $html, '<section class="pilloway-collections ' ) ? pilloway_holiday_render( $html ) : $html;
}, 20, 2 );
