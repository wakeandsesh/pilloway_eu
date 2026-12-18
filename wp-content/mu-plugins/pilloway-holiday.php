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
    wp_enqueue_script( 'pilloway-winter', plugins_url( 'pilloway-holiday/winter.js', __FILE__ ), [], filemtime( __DIR__ . '/pilloway-holiday/winter.js' ), true );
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
    $assets = plugins_url( 'pilloway-holiday/', __FILE__ );
    ob_start();
    ?>
    <section class="pw-holiday" aria-labelledby="pw-holiday-title">
      <svg aria-hidden="true" width="0" height="0" style="position:absolute"><defs><clipPath id="pw-contour" clipPathUnits="objectBoundingBox"><path transform="scale(.006024096 .00990099)" d="M10 42C11 32 23 26 35 26C48 26 57 33 72 32C93 31 95 15 113 15C127 15 130 29 142 34C154 40 159 46 155 60C152 73 147 75 132 76C108 76 93 83 80 91C68 99 56 99 45 85C35 71 22 74 15 64C11 58 10 48 10 42Z"/></clipPath></defs></svg>
      <div class="pw-teaser">
        <div><strong><?php echo esc_html( ([ 'en' => 'Which pillow suits you?', 'pl' => 'Która poduszka Ci odpowiada?', 'de' => 'Welches Kissen passt zu dir?', 'fr' => 'Quel oreiller vous convient ?' ][ pilloway_eu_language() ] ?? $tr( 'Яка подушка вам підійде?', 'Какая подушка вам подойдёт?' )) ); ?></strong>
          <?=esc_html(pwq_text()["test"])?><br>
          <?php echo esc_html( ([ 'en' => 'Instant results on screen, no calls.', 'pl' => 'Wynik od razu na ekranie, bez telefonów.', 'de' => 'Ergebnis sofort auf dem Bildschirm, ohne Anruf.', 'fr' => 'Résultat immédiat à l’écran, sans appel.' ][ pilloway_eu_language() ] ?? $tr( 'Результат одразу на екрані, без дзвінків.', 'Результат сразу на экране, без звонков.' )) ); ?>
        </div>
        <a href="<?php echo esc_url( pwf_url() ); ?>" class="pw-find"><?php echo esc_html( ([ 'en' => 'Find my pillow', 'pl' => 'Dobierz poduszkę', 'de' => 'Kissen finden', 'fr' => 'Trouver mon oreiller' ][ pilloway_eu_language() ] ?? $tr( 'Підібрати подушку', 'Подобрать подушку' )) ); ?> <svg class="pw-arrow" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12h17m-7-7 7 7-7 7"/></svg></a>
      </div>
      <div class="pw-scene">
        <div class="pw-snow" aria-hidden="true"></div>
        <picture aria-hidden="true">
          <source media="(max-width: 660px)" srcset="<?php echo esc_url( $assets . 'gift-mobile.webp' ); ?>">
          <img src="<?php echo esc_url( $assets . 'gift.webp' ); ?>" alt="" fetchpriority="high">
        </picture>
        <?php if ( $promotion ) : ?>
          <p class="pw-sale"><?php echo esc_html( $tr( 'Новорічний розпродаж', 'Новогодняя распродажа' ) ); ?></p>
        <?php endif; ?>
        <h2 id="pw-holiday-title"><?php echo esc_html( $tr( 'Комфортні подушки на всі випадки життя', 'Комфортные подушки на все случаи жизни' ) ); ?></h2>
        <?php if ( $promotion ) : ?>
          <strong class="pw-discount">−30%</strong>
          <span class="pw-code"><?php echo esc_html( ([ 'en' => 'with code', 'pl' => 'z kodem', 'de' => 'mit Code', 'fr' => 'avec le code' ][ pilloway_eu_language() ] ?? $tr( 'за промокодом', 'по промокоду' )) ); ?> <b><?php echo esc_html( PILLOWAY_EU_COUPON ); ?></b></span>
        <?php endif; ?>
        <a class="pw-choose" href="#pw-holiday-products"><?php echo esc_html( $tr( 'Обрати подушку', 'Выбрать подушку' ) ); ?> <svg class="pw-arrow" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12h17m-7-7 7 7-7 7"/></svg></a>
      </div>
      <div class="pw-holiday-products" id="pw-holiday-products">
      <?php foreach ( $items as $position => [ $id, $name, $purpose, $detail ] ) :
          $id = pilloway_eu_product_id( $id );
          $product = wc_get_product( $id );
          if ( ! $product || 'publish' !== $product->get_status() ) { continue; }
          ?>
        <a class="pw-holiday-product pw-holiday-product-<?php echo (int) $position; ?>" href="<?php echo esc_url( $product->get_permalink() ); ?>">
          <span class="pw-holiday-object" aria-hidden="true"></span>
          <span class="pw-holiday-purpose"><?php echo esc_html( $purpose ); ?></span>
          <span class="pw-next" aria-hidden="true"><svg class="pw-arrow" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12h17m-7-7 7 7-7 7"/></svg></span>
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
