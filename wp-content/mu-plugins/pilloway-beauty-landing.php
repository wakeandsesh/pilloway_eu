<?php
/** Beauty Balance editorial layout. */
defined( 'ABSPATH' ) || exit;

function pilloway_beauty_is_landing(): bool {
    return is_page() && get_queried_object_id() === pilloway_eu_page_id( 'beauty-balance' );
}

add_filter( 'the_content', static function ( $content ) {
    if ( ! pilloway_beauty_is_landing() || get_the_ID() !== get_queried_object_id() ) {
        return $content;
    }
    $tr = 'pilloway_eu_copy';
    $catalog = pilloway_beauty_catalog();
    $prices = array_column( array_filter( array_merge( ...array_values( $catalog ) ), static function ( $item ) {
        return $item['available'] && null !== $item['price'];
    } ), 'price' );
    $from = $prices ? esc_html( $tr( 'Від', 'От' ) ) . ' ' . wp_kses_post( wc_price( min( $prices ) ) ) : '';
    $from_promo = null;
    if ( $prices ) {
        foreach ( array_merge( ...array_values( $catalog ) ) as $offer ) {
            if ( $offer['available'] && $offer['price'] === min( $prices ) && null !== $offer['promoPrice'] ) {
                $from_promo = $offer['promoPrice'];
                break;
            }
        }
    }
    $promo_label = $tr( 'з промокодом', 'по промокоду' );
    $cta = $tr( 'Обрати свою подушку', 'Выбрать свою подушку' );
    $title = $tr( 'Ортопедична подушка проти зморшок сну', 'Ортопедическая подушка против морщин сна' );
    $materials = [
        'satin' => [ $tr( 'Сатин', 'Сатин' ), $tr( '100% бавовна із сатиновим переплетенням: гладка поверхня, м’який блиск і знайоме відчуття натуральної постільної білизни. Пропускає повітря та вбирає вологу. Знімну наволочку зручно прати — практичний варіант для щоденного сну на Beauty Balance®.', '100% хлопок с сатиновым переплетением: гладкая поверхность, мягкий блеск и знакомое ощущение натурального постельного белья. Пропускает воздух и впитывает влагу. Съёмную наволочку удобно стирать — практичный вариант для ежедневного сна на Beauty Balance®.' ) ],
        'lyocell' => [ 'Lyocell', $tr( 'Ліоцел — для тих, хто любить особливо м’яку тканину. Гладкі волокна приємні до обличчя, поглинають вологу та допомагають підтримувати відчуття сухості. Легка, шовковиста на дотик наволочка повторює анатомічний контур Beauty Balance®.', 'Лиоцелл — для тех, кто любит особенно мягкую ткань. Гладкие волокна приятны к лицу, поглощают влагу и помогают поддерживать ощущение сухости. Лёгкая, шелковистая на ощупь наволочка повторяет анатомический контур Beauty Balance®.' ) ],
        'silk' => [ $tr( 'Шовк', 'Шёлк' ), $tr( '95% натурального шовку та 5% еластану: делікатна, ковзка поверхня з виразним блиском. Волосся легко ковзає по тканині під час зміни положення, а еластан додає наволочці еластичності для посадки на Beauty Balance®. Вишуканий дотик, що потребує дбайливого прання.', '95% натурального шёлка и 5% эластана: деликатная, скользящая поверхность с выразительным блеском. Волосы легко скользят по ткани при смене положения, а эластан добавляет наволочке эластичности для посадки на Beauty Balance®. Изысканное прикосновение, которое требует бережной стирки.' ) ],
    ];
    $color_images = [
        395 => 'satin/aivori.jpeg', 1369 => 'satin/bez.jpeg', 1371 => 'satin/blak.jpeg',
        1375 => 'satin/pudra.jpeg', 1377 => 'satin/aqua.jpeg', 1379 => 'satin/gray.jpeg',
        333 => 'tencel/aivori.jpeg', 1087 => 'tencel/bez.jpeg', 1089 => 'tencel/pudra.jpeg',
        1091 => 'tencel/sma.jpeg', 1093 => 'tencel/smalta.jpeg', 1095 => 'tencel/laz.jpeg',
        331 => 'silk/aivori.jpeg', 1075 => 'silk/bez.jpeg', 1077 => 'silk/myat.jpeg',
        1079 => 'silk/grafit.jpeg', 1081 => 'silk/lavanda.jpeg', 1083 => 'silk/pudra.jpeg',
    ];
    $featured_colors = [ 'satin' => 395, 'lyocell' => 1089, 'silk' => 1077 ];
    $featured_items = [];
    $benefits = [
        $tr( 'Догляд за шкірою', 'Уход за кожей' ),
        $tr( 'Проти заломів уві сні', 'Против заломов во сне' ),
        $tr( 'Виїмка під щоку', 'Выемка под щёку' ),
        $tr( 'Ортопедична підтримка', 'Ортопедическая поддержка' ),
    ];
    $image = static function ( $key, $alt, $priority = 'auto' ) {
        $base = plugins_url( 'pilloway-beauty/hero-' . $key . '-full', __FILE__ );
        ?>
        <img src="<?php echo esc_url( $base . '-720.webp' ); ?>"
            srcset="<?php echo esc_url( $base . '-480.webp' ); ?> 480w, <?php echo esc_url( $base . '-720.webp' ); ?> 720w, <?php echo esc_url( $base . '-900.webp' ); ?> 900w"
            sizes="(max-width: 759px) 100vw, (max-width: 1330px) 50vw, 635px"
            alt="<?php echo esc_attr( $alt ); ?>" width="720" height="<?php echo 'ordinary' === $key ? 350 : 355; ?>"
            fetchpriority="<?php echo esc_attr( $priority ); ?>" decoding="async">
        <?php
    };

    ob_start();
    ?>
    <div class="pilloway-bb">
        <section class="bb-hero" aria-labelledby="bb-hero-title">
            <div class="bb-hero-media">
                <div class="bb-hero-copy">
                    <p class="bb-brand">Beauty Balance®</p>
                    <h1 id="bb-hero-title"><?php echo esc_html( $title ); ?></h1>
                    <p class="bb-intro"><?php echo esc_html( $tr( 'Ваш щоденний догляд проти ознак старіння (anti-age) — навіть під час сну. Спеціальна анатомічна виїмка під щоку допомагає зменшити тиск на шкіру обличчя, а Memory Foam забезпечує комфортну підтримку голови та шиї.', 'Ваш ежедневный уход против признаков старения (anti-age) — даже во время сна. Анатомическая выемка под щёку помогает уменьшить давление на кожу лица, а Memory Foam поддерживает голову и шею.' ) ); ?></p>
                </div>
                <div class="bb-comparison">
                    <figure><?php $image( 'ordinary', $tr( 'Щока торкається поверхні звичайної подушки', 'Щека соприкасается с обычной подушкой' ) ); ?><figcaption><b>×</b><?php echo esc_html( $tr( 'Звичайна подушка', 'Обычная подушка' ) ); ?></figcaption></figure>
                    <figure><?php $image( 'contour', $tr( 'Щока розміщена над виїмкою Beauty Balance', 'Щека расположена над выемкой Beauty Balance' ), 'high' ); ?><figcaption><b>✓</b>Beauty Balance®</figcaption></figure>
                </div>
                <div class="bb-hero-actions">
                    <ul class="bb-hero-icons">
                        <?php foreach ( $benefits as $index => $benefit ) : ?>
                            <li><img alt="" width="40" height="40" src="<?php echo esc_url( plugins_url( 'pilloway-beauty/hero-line-' . $index . '.webp', __FILE__ ) ); ?>"><?php echo esc_html( $benefit ); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php if ( $from ) : ?>
                        <div class="bb-offer">
                            <div><?php if ( null !== $from_promo ) : ?><del><?php echo wp_kses_post( wc_price( min( $prices ) ) ); ?></del><strong><?php echo esc_html( $tr( 'Від', 'От' ) ); ?> <?php echo wp_kses_post( wc_price( $from_promo ) ); ?></strong><?php else : ?><strong><?php echo $from; ?></strong><?php endif; ?></div>
                            <?php if ( null !== $from_promo ) : ?><span class="bb-tag"><img src="<?php echo esc_url( plugins_url( 'pilloway-beauty/coupon-mark.webp', __FILE__ ) ); ?>" alt="" width="19" height="19"><span><strong>−30%</strong> <?php echo esc_html( $promo_label ); ?> <span class="bb-coupon-badge"><?php echo esc_html( PILLOWAY_EU_COUPON ); ?></span></span></span><?php endif; ?>
                        </div>
                    <?php endif; ?>
                    <?php if ( null !== $from_promo ) : ?>
                        <button type="button" data-bb-copy disabled><?php echo esc_html( $tr( 'Скопіювати промокод', 'Скопировать промокод' ) ); ?></button>
                        <span class="bb-copy-status" role="status" data-success="<?php echo esc_attr( $tr( 'Промокод скопійовано.', 'Промокод скопирован.' ) ); ?>"></span>
                    <?php endif; ?>
                    <a class="bb-button" href="#choose-pillow"><?php echo esc_html( $cta ); ?><?php echo pilloway_arrow( 'right' ); ?></a>
                    <p class="bb-hero-note"><?php echo esc_html( $materials['satin'][0] . ' · Lyocell · ' . $materials['silk'][0] ); ?></p>
                </div>
            </div>
        </section>
        <section id="choose-pillow" class="bb-section">
            <h2><?php echo esc_html( $tr( 'Оберіть свою Beauty Balance®', 'Выберите свою Beauty Balance®' ) ); ?></h2>
            <p class="bb-section-lead"><?php echo esc_html( $tr( 'Одна анатомічна форма — три матеріали наволочки. Оберіть комфорт, який підходить саме вам.', 'Одна анатомическая форма — три материала наволочки. Выберите комфорт, который подходит именно вам.' ) ); ?></p>
            <div class="bb-material-rows">
                <?php foreach ( $materials as $key => [ $name, $desc ] ) :
                    $items = $catalog[ $key ];
                    $lead = $items[0] ?? null;
                    foreach ( $items as $candidate ) {
                        if ( $candidate['sourceId'] === $featured_colors[$key] ) {
                            $lead = $candidate;
                            break;
                        }
                    }
                    $lead_index = $lead ? array_search( $lead, $items, true ) : false;
                    $featured_items[$key] = $lead_index;
                    ?>
                    <article class="bb-material-row" data-material="<?php echo esc_attr( $key ); ?>" data-selected="<?php echo esc_attr( $lead_index ); ?>">
                        <?php
                        $card_image = $lead['image'] ?? '';
                        if ( $card_image ) : ?><figure class="bb-card-media"><img class="bb-card-photo" sizes="(max-width: 600px) 90vw, 360px" srcset="<?php echo esc_attr( $lead['srcset'] ); ?>" src="<?php echo esc_url( $card_image ); ?>" alt="<?php echo esc_attr( $lead['name'] ); ?>" width="320" height="320" loading="lazy" decoding="async"><span class="bb-photo-status" role="status"></span></figure><?php endif; ?>
                        <div class="bb-card-copy">
                            <h3>Beauty Balance® <?php echo esc_html( $name ); ?></h3>
                            <?php
                            $card_descriptions = [
                                'satin' => $tr( 'Щоденний комфорт. Гладенька бавовняна наволочка для щоденного сну.', 'Ежедневный комфорт. Гладкая хлопковая наволочка для ежедневного сна.' ),
                                'lyocell' => $tr( 'Ніжність та свіжість. М’яка ліоцелова наволочка, приємна до шкіри.', 'Нежность и свежесть. Мягкая лиоцелловая наволочка, приятная к коже.' ),
                                'silk' => $tr( 'Преміальний дотик. Делікатна шовкова поверхня з еластаном для комфортної посадки.', 'Премиальное прикосновение. Деликатная шёлковая поверхность с эластаном для удобной посадки.' ),
                            ];
                            ?>
                            <p class="bb-card-description"><?php echo esc_html( $card_descriptions[ $key ] ); ?></p>
                            <ul class="bb-material-facts">
                                <?php
                                $facts = [
                                    'satin' => [ $tr( '100% бавовна', '100% хлопок' ), $tr( 'Сатинове переплетення', 'Сатиновое переплетение' ) ],
                                    'lyocell' => [ '100% Lyocell', $tr( 'Ліоцелова наволочка', 'Лиоцелловая наволочка' ) ],
                                    'silk' => [ $tr( '95% шовку, 5% еластану', '95% шёлка, 5% эластана' ), $tr( 'Еластична посадка', 'Эластичная посадка' ) ],
                                ];
                                foreach ( $facts[ $key ] as $fact ) :
                                    ?><li><?php echo esc_html( $fact ); ?></li><?php
                                endforeach;
                                ?>
                                <li><?php echo esc_html( $tr( 'Знімна наволочка · прання до 30 °C', 'Съёмная наволочка · стирка до 30 °C' ) ); ?></li>
                            </ul>
                            <?php if ( isset( $lead['price'] ) ) : ?><div class="bb-card-price">
                                <strong><?php echo wp_kses_post( wc_price( $lead['price'] ) ); ?></strong>
                                <?php if ( null !== $lead['promoPrice'] ) : ?><small class="bb-card-promo"><span class="bb-card-promo-price"><?php echo wp_kses_post( wc_price( $lead['promoPrice'] ) ); ?></span><span class="bb-promo-label"><?php echo esc_html( $tr( '−30% новорічна знижка за промокодом', '−30% новогодняя скидка по промокоду' ) ); ?></span><span class="bb-coupon-badge"><?php echo esc_html( PILLOWAY_EU_COUPON ); ?></span></small><?php endif; ?>
                            </div><?php endif; ?>
                            <?php foreach ( $items as $index => $item ) :
                                $fabric = $color_images[ $item['sourceId'] ] ?? null;
                                if ( ! $item['variationId'] && $fabric ) {
                                    $swatch_file = 'fabric-' . str_replace( ['/', '.jpeg'], ['-', ''], $fabric ) . '.webp';
                                    if ( ! is_readable( __DIR__ . '/pilloway-beauty/' . $swatch_file ) ) {
                                        continue;
                                    }
                                    $catalog[$key][$index]['swatch'] = plugins_url( 'pilloway-beauty/' . $swatch_file, __FILE__ );
                                }
                            endforeach; ?>
                            <?php if ( ! empty( $catalog[ $key ] ) ) : ?>
                                <div class="bb-card-colors">
                                    <p class="bb-card-colors-label"><?php echo esc_html( $tr( 'Доступні кольори', 'Доступные цвета' ) ); ?></p>
                                    <div class="bb-card-swatches" role="group" aria-label="<?php echo esc_attr( $tr( 'Кольори наволочки', 'Цвета наволочки' ) ); ?>">
                                        <?php foreach ( $catalog[ $key ] as $index => $item ) :
                                            $color_name = $item['color'] ?: $item['name'];
                                            $swatch_image = $item['swatch'] ?? '';
                                            $is_selected = (int) $index === (int) $lead_index;
                                            $can_select = ! empty( $item['available'] ) && ! empty( $item['url'] );
                                            $color_label = $can_select ? $color_name : $color_name . ' · ' . $tr( 'Немає в наявності', 'Нет в наличии' );
                                            ?>
                                            <?php if ( $can_select ) : ?>
                                                <a class="bb-color-choice" href="<?php echo esc_url( $item['url'] ); ?>" data-choice-index="<?php echo esc_attr( $index ); ?>" aria-label="<?php echo esc_attr( $color_label ); ?>" title="<?php echo esc_attr( $color_label ); ?>"<?php if ( $is_selected ) : ?> aria-current="true"<?php endif; ?>>
                                            <?php else : ?>
                                                <span class="bb-color-choice is-unavailable" aria-disabled="true" aria-label="<?php echo esc_attr( $color_label ); ?>" title="<?php echo esc_attr( $color_label ); ?>">
                                            <?php endif; ?>
                                                    <?php if ( $swatch_image ) : ?><img src="<?php echo esc_url( $swatch_image ); ?>" alt="" width="64" height="44" loading="lazy" decoding="async"><?php else : ?><span class="bb-color-choice__sample" aria-hidden="true"></span><?php endif; ?>
                                                    <span class="bb-color-choice__name"><?php echo esc_html( $color_name ); ?></span>
                                            <?php if ( $can_select ) : ?></a><?php else : ?></span><?php endif; ?>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <?php if ( $lead ) : ?>
            <div class="bb-picker-actions">
                <button class="bb-button" type="button" disabled data-buy="cart"><?php echo esc_html( $tr( 'Купити', 'Купить' ) ); ?> <?php echo pilloway_arrow( 'right' ); ?></button>
                <button class="bb-button bb-quick" type="button" disabled data-buy="quick"><span aria-hidden="true">ϟ</span> <?php echo esc_html( $tr( 'Швидке замовлення', 'Быстрый заказ' ) ); ?></button>
            </div>
            <p class="bb-status" role="status"></p>
                            <a class="bb-details" href="<?php echo esc_url( $lead['url'] ); ?>"><?php echo esc_html( $tr( 'Детальніше про товар', 'Подробнее о товаре' ) ); ?></a>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
        <?php
        $entries = [];
        foreach ( array_merge( ...array_values( $catalog ) ) as $item ) {
            if ( ! $item['available'] || isset( $entries[ $item['url'] ] ) ) {
                continue;
            }
            $entries[ $item['url'] ] = [
                '@type' => 'ListItem',
                'position' => count( $entries ) + 1,
                'url' => $item['url'],
                'name' => $item['name'],
            ];
        }
        if ( $entries ) :
            $schema = [
                '@context' => 'https://schema.org',
                '@type' => 'ItemList',
                'name' => 'Beauty Balance®',
                'itemListElement' => array_values( $entries ),
            ];
            ?>
            <script type="application/ld+json"><?php echo wp_json_encode( $schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?></script>
        <?php endif; ?>
        <?php require __DIR__ . '/pilloway-beauty/sections.php'; ?>
        <?php $certificate_id = pilloway_eu_page_id( 'patenty-ta-sertyfikaty' ); ?>
        <?php if ( $certificate_id ) : ?>
            <p class="bb-section"><a href="<?php echo esc_url( get_permalink( $certificate_id ) ); ?>"><?php echo esc_html( $tr( 'Патенти та сертифікати продукції', 'Патенты и сертификаты продукции' ) ); ?></a></p>
        <?php endif; ?>
        <?php if ( $from ) : ?>
            <div class="bb-sticky" hidden>
                <div class="bb-sticky-price">
                    <?php if ( null !== $from_promo ) : ?>
                        <strong><?php echo esc_html( $tr( 'Від', 'От' ) ); ?> <?php echo wp_kses_post( wc_price( $from_promo ) ); ?></strong>
                        <small><span class="bb-promo-label"><?php echo esc_html( $promo_label ); ?></span> <span class="bb-coupon-badge"><?php echo esc_html( PILLOWAY_EU_COUPON ); ?></span></small>
                    <?php else : ?>
                        <strong><?php echo $from; ?></strong>
                    <?php endif; ?>
                </div>
                <a class="bb-button" href="#choose-pillow"><?php echo esc_html( $tr( 'Обрати подушку', 'Выбрать подушку' ) ); ?><?php echo pilloway_arrow( 'right' ); ?></a>
            </div>
        <?php endif; ?>

        <?php
        $client_catalog = array_map( static function ( $items ) {
            return array_map( static function ( $item ) {
                unset( $item['sourceId'], $item['swatch'], $item['pickerImage'] );
                return $item;
            }, $items );
        }, $catalog );
        $config = [
            'catalog' => $client_catalog,
            'endpoint' => rest_url( 'wc/store/v1/cart/add-item' ),
            'nonce' => wp_create_nonce( 'wc_store_api' ),
            'photoLoading' => $tr( 'Завантажуємо фото…', 'Загружаем фото…' ),
            'photoError' => $tr( 'Не вдалося завантажити фото. Спробувати ще раз.', 'Не удалось загрузить фото. Попробуйте ещё раз.' ),
            'promoLabel' => $tr( '−30% новорічна знижка за промокодом', '−30% новогодняя скидка по промокоду' ),
            'coupon' => PILLOWAY_EU_COUPON,
            'currency' => get_woocommerce_currency(),
            'decimals' => wc_get_price_decimals(),
            'tracker' => apply_filters( 'woocommerce_gtag_tracker_variable', 'gtag' ),
            'locale' => str_replace( '_', '-', get_locale() ),
            'stock' => $tr( 'У наявності', 'В наличии' ),
            'unavailable' => $tr( 'Немає в наявності', 'Нет в наличии' ),
            'busy' => $tr( 'Додаємо до кошика…', 'Добавляем в корзину…' ),
            'added' => $tr( 'Додано до кошика', 'Добавлено в корзину' ),
            'error' => $tr( 'Не вдалося додати товар. Спробуйте ще раз.', 'Не удалось добавить товар. Попробуйте ещё раз.' ),
        ];
        ?>
        <script type="application/json" class="bb-data"><?php echo wp_json_encode( $config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?></script>
    </div>
    <?php
    return ob_get_clean();
}, 20 );

add_action( 'wp_enqueue_scripts', static function () {
    if ( pilloway_beauty_is_landing() ) {
        wp_enqueue_style( 'pilloway-beauty-landing', plugins_url( 'pilloway-beauty-landing.css', __FILE__ ), [], (string) filemtime( __DIR__ . '/pilloway-beauty-landing.css' ) );
        wp_enqueue_script( 'pilloway-beauty-picker', plugins_url( 'pilloway-beauty-picker.js', __FILE__ ), [], (string) filemtime( __DIR__ . '/pilloway-beauty-picker.js' ), true );
    }
} );






add_action( 'wp_enqueue_scripts', static function () {
    if ( pilloway_beauty_is_landing() ) {
        // The catalog filter has no controls on this editorial landing.
        wp_dequeue_style( 'catcode-smart-filter' );
        wp_dequeue_script( 'catcode-smart-filter' );
        remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    }
}, 100 );

add_action( 'template_redirect', static function () {
    if ( pilloway_beauty_is_landing() ) {
        do_action( 'litespeed_control_set_nocache', 'Beauty Balance live prices and cart nonce' );
        nocache_headers();
    }
} );
