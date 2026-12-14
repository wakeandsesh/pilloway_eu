<?php
/** Editorial sections for the Beauty Balance landing template. */
defined( 'ABSPATH' ) || exit;

$media = wp_get_upload_dir()['baseurl'];
$photo = static function ( $path, $alt, $width, $height ) use ( $media ) {
    printf( '<img src="%s" alt="%s" width="%d" height="%d" loading="lazy" decoding="async">',
        esc_url( $media . $path ), esc_attr( $alt ), $width, $height );
};
$editorial_photo = static function ( $key, $alt, $width, $height ) {
    $filename = pathinfo( $key, PATHINFO_EXTENSION ) ? $key : $key . '.webp';
    $url = plugins_url( 'pilloway-beauty/' . $filename, dirname( __DIR__ ) . '/pilloway-beauty-landing.php' );
    printf( '<img src="%s" alt="%s" width="%d" height="%d" loading="lazy" decoding="async">',
        esc_url( $url ), esc_attr( $alt ), $width, $height );
};
$faq = [
    [ $tr( 'Чим Beauty Balance® відрізняється від звичайної ортопедичної подушки?', 'Чем Beauty Balance® отличается от обычной ортопедической подушки?' ),
      $tr( 'Виїмка залишає більше простору для щоки та вуха під час сну на боці. Анатомічна форма підтримує голову та шию.', 'Выемка оставляет больше пространства для щеки и уха во время сна на боку. Анатомическая форма поддерживает голову и шею.' ) ],
    [ $tr( 'Як працює подушка проти зморшок сну?', 'Как работает подушка против морщин сна?' ),
      $tr( 'Під час сну на боці виїмка дає щоці більше простору й допомагає зменшити тиск на шкіру. Піна Memory Foam підлаштовується під контури голови та шиї.', 'Во время сна на боку выемка даёт щеке больше пространства и помогает уменьшить давление на кожу. Пена Memory Foam подстраивается под контуры головы и шеи.' ) ],
    [ $tr( 'Для чого потрібна виїмка під щоку?', 'Для чего нужна выемка под щёку?' ),
      $tr( 'Вона залишає простір для щоки й вуха, щоб зменшити прямий контакт із поверхнею подушки.', 'Она оставляет пространство для щеки и уха, чтобы уменьшить прямой контакт с поверхностью подушки.' ) ],
    [ $tr( 'Чи підходить подушка для сну на боці?', 'Подходит ли подушка для сна на боку?' ),
      $tr( 'Так. Під час сну на боці розташуйте щоку над виїмкою. Для сну на спині використовуйте центральну зону, щоб шия мала опору.', 'Да. Во время сна на боку расположите щёку над выемкой. Для сна на спине используйте центральную зону, чтобы у шеи была опора.' ) ],
    [ $tr( 'Яку наволочку краще обрати?', 'Какую наволочку лучше выбрать?' ),
      $tr( 'Сатин — гладка бавовняна тканина на щодень. Ліоцел м’який на дотик. Шовкова суміш має особливо гладку поверхню.', 'Сатин — гладкая хлопковая ткань на каждый день. Лиоцелл мягкий на ощупь. Шёлковая смесь отличается особенно гладкой поверхностью.' ) ],
    [ $tr( 'Як доглядати за подушкою та наволочкою?', 'Как ухаживать за подушкой и наволочкой?' ),
      $tr( 'Основа Memory Foam: не періть і не замочуйте піну. Локальні забруднення очищайте вологою серветкою, потім повністю висушіть на повітрі, подалі від батарей та прямого сонця. Наволочку перед очищенням зніміть. Сатин: ручне або делікатне машинне прання до 30 °C, сушіння в тіні. Lyocell: делікатний цикл до 30 °C, без машинного сушіння. Шовк: прання у мішку до 30 °C засобом для шовку, без віджиму та викручування; сушіть у тіні. Перед пранням звіртеся з етикеткою саме вашої наволочки.', 'Основа Memory Foam: не стирайте и не замачивайте пену. Локальные загрязнения очищайте влажной салфеткой, затем полностью высушите на воздухе, вдали от батарей и прямого солнца. Наволочку перед очисткой снимите. Сатин: ручная или деликатная машинная стирка до 30 °C, сушка в тени. Lyocell: деликатный цикл до 30 °C, без машинной сушки. Шёлк: стирка в мешке до 30 °C средством для шёлка, без отжима и выкручивания; сушите в тени. Перед стиркой сверьтесь с этикеткой именно вашей наволочки.' ) ],
];
$product_ids = array_values( array_unique( array_column( array_merge( ...array_values( $catalog ) ), 'id' ) ) );
$rating_total = 0;
$rating_count = 0;
$review_count = 0;
foreach ( $product_ids as $product_id ) {
    $review_product = wc_get_product( $product_id );
    if ( ! $review_product ) {
        continue;
    }
    $review_count += $review_product->get_review_count();
    foreach ( $review_product->get_rating_counts() as $stars => $count ) {
        $rating_total += (int) $stars * (int) $count;
        $rating_count += (int) $count;
    }
}
$reviews = $product_ids ? get_comments( [
    'post__in' => $product_ids, 'type' => 'review', 'status' => 'approve',
    'parent' => 0, 'number' => 6, 'orderby' => 'comment_date_gmt', 'order' => 'DESC',
] ) : [];
?>
<section class="bb-section bb-skin">
    <div class="bb-skin-copy">
        <h2><?php echo esc_html( $tr( 'Чому під час сну з’являються заломи на обличчі?', 'Почему во сне появляются заломы на лице?' ) ); ?></h2>
        <p><?php echo esc_html( $tr( 'Під час сну на боці щока торкається поверхні подушки. Тривалий тиск може залишати тимчасові сліди на шкірі після пробудження.', 'Во время сна на боку щека соприкасается с поверхностью подушки. Продолжительное давление может оставлять временные следы на коже после пробуждения.' ) ); ?></p>
    </div>
    <?php
    $skin_photo = plugins_url( 'pilloway-beauty/wsmile-', dirname( __DIR__ ) . '/pilloway-beauty-landing.php' );
    ?>
    <img src="<?php echo esc_url( $skin_photo . '800.webp' ); ?>"
        srcset="<?php echo esc_url( $skin_photo . '540.webp' ); ?> 540w, <?php echo esc_url( $skin_photo . '800.webp' ); ?> 800w"
        sizes="(max-width: 759px) calc(69vw - 20px), (max-width: 1210px) calc(69vw - 20px), 780px"
        alt="" width="800" height="530" loading="lazy" decoding="async">
    <p class="bb-skin-answer"><span aria-hidden="true">✓</span><span><strong>Beauty Balance®</strong> <?php echo esc_html( $tr( 'має анатомічну виїмку під щоку. Вона залишає більше простору для обличчя, зберігаючи опору для голови та шиї.', 'имеет анатомическую выемку под щёку. Она оставляет больше пространства для лица, сохраняя опору для головы и шеи.' ) ); ?></span></p>
</section>

<section class="bb-section bb-benefits-section">
    <h2><?php echo esc_html( $tr( 'Більше, ніж ортопедична подушка', 'Больше, чем ортопедическая подушка' ) ); ?></h2>
    <ul class="bb-benefits bb-benefits-detail">
        <?php foreach ( [
            [ 0, $tr( 'Проти зморшок і заломів', 'Против морщин и заломов' ), $tr( 'Anti-age догляд', 'Anti-age уход' ) ],
            [ 1, $tr( 'Виїмка під щоку', 'Выемка под щёку' ), $tr( 'Менше тиску на обличчя', 'Меньше давления на лицо' ) ],
            [ 2, $tr( 'Ортопедична підтримка', 'Ортопедическая поддержка' ), $tr( 'Опора для голови та шиї', 'Опора для головы и шеи' ) ],
            [ 3, $tr( 'Комфортний сон', 'Комфортный сон' ), $tr( 'На боці та на спині', 'На боку и на спине' ) ],
            [ 4, $tr( 'Ергономічна форма', 'Эргономичная форма' ), $tr( 'Анатомічний контур', 'Анатомический контур' ) ],
            [ 5, $tr( 'Дихаючі матеріали', 'Дышащие материалы' ), $tr( 'Комфортно всю ніч', 'Комфортно всю ночь' ) ],
            [ 6, $tr( 'Догляд за шкірою', 'Уход за кожей' ), $tr( 'Делікатний контакт', 'Деликатный контакт' ) ],
            [ 7, $tr( 'Легкий догляд', 'Простой уход' ), $tr( 'Знімна наволочка', 'Съёмная наволочка' ) ],
        ] as [ $icon, $benefit, $detail ] ) : ?>
            <li>
                <?php $benefit_art = 6 === $icon ? 'benefit-skin-care.webp' : 'benefit-' . $icon . '.webp'; ?>
                <img class="bb-benefit-art" width="156" height="118" alt="" loading="lazy" src="<?php echo esc_url( plugins_url( 'pilloway-beauty/' . $benefit_art, dirname( __DIR__ ) . '/pilloway-beauty-landing.php' ) ); ?>">
                <span><strong><?php echo esc_html( $benefit ); ?></strong><small><?php echo esc_html( $detail ); ?></small></span>
            </li>
        <?php endforeach; ?>
    </ul>
</section>

<section class="bb-section bb-anatomy bb-color-zones">
    <h2><?php echo esc_html( $tr( 'Конструкція подушки: кольорові зони', 'Конструкция подушки: цветные зоны' ) ); ?></h2>
    <div class="bb-color-zone-layout">
        <figure class="bb-color-zone-image">
            <?php $zone_photo = plugins_url( 'pilloway-beauty/pilloway-zone-', dirname( __DIR__ ) . '/pilloway-beauty-landing.php' ); ?>
            <img src="<?php echo esc_url( $zone_photo . '1024.webp' ); ?>"
                srcset="<?php echo esc_url( $zone_photo . '540.webp' ); ?> 540w, <?php echo esc_url( $zone_photo . '1024.webp' ); ?> 1024w"
                sizes="(max-width: 759px) 92vw, 550px"
                alt="<?php echo esc_attr( $tr( 'Оригінальна кольорова схема зон Beauty Balance® з номерами', 'Оригинальная цветная схема зон Beauty Balance® с номерами' ) ); ?>"
                width="1024" height="775" loading="lazy" decoding="async">
        </figure>
        <ol class="bb-zone-legend">
            <li><span class="bb-zone-number" style="--zone-color:#83d5f5">1</span><span><?php echo esc_html( $tr( 'Виїмки для обличчя під час сну на боці', 'Выемки для лица во время сна на боку' ) ); ?></span></li>
            <li><span class="bb-zone-number" style="--zone-color:#a8ce38">2</span><span><?php echo esc_html( $tr( 'Зона фіксації голови під час сну на боці', 'Зона фиксации головы во время сна на боку' ) ); ?></span></li>
            <li><span class="bb-zone-number" style="--zone-color:#9da8d3">3</span><span><?php echo esc_html( $tr( 'Виїмка для голови під час сну на спині', 'Выемка для головы во время сна на спине' ) ); ?></span></li>
            <li><span class="bb-zone-number" style="--zone-color:#f7a7b9">4</span><span><?php echo esc_html( $tr( 'Міст підтримки шиї під час сну на спині', 'Мост поддержки шеи во время сна на спине' ) ); ?></span></li>
            <li><span class="bb-zone-number" style="--zone-color:#ce8ebe">5</span><span><?php echo esc_html( $tr( 'Валик підтримки шиї під час сну на боці — сторона L', 'Валик поддержки шеи во время сна на боку — сторона L' ) ); ?></span></li>
            <li><span class="bb-zone-number" style="--zone-color:#faa86b">6</span><span><?php echo esc_html( $tr( 'Валик підтримки шиї під час сну на боці — сторона M', 'Валик поддержки шеи во время сна на боку — сторона M' ) ); ?></span></li>
            <li><span class="bb-zone-number" style="--zone-color:#6776b8">7</span><span><?php echo esc_html( $tr( 'Виїмки під плечі (на сторонах L та M)', 'Выемки под плечи на сторонах L и M' ) ); ?></span></li>
            <li><span class="bb-zone-number" style="--zone-color:#00a651">8</span><span><?php echo esc_html( $tr( 'Виїмки для зменшення тиску на вуха', 'Выемки для уменьшения давления на уши' ) ); ?></span></li>
            <li><span class="bb-zone-number" style="--zone-color:#fab593">9</span><span><?php echo esc_html( $tr( 'Зона розподілу навантаження з потилиці', 'Зона распределения нагрузки с затылка' ) ); ?></span></li>
            <li><span class="bb-zone-number" style="--zone-color:#f1df4d">10</span><span><?php echo esc_html( $tr( 'Зона пасивного масажу шиї', 'Зона пассивного массажа шеи' ) ); ?></span></li>
        </ol>
    </div>
</section>

<section class="bb-section bb-memory">
    <?php $photo( '/beauty-balance/image/catalog/BB/memory_foam.webp', $tr( 'Піна з ефектом пам’яті', 'Пена с эффектом памяти' ), 256, 170 ); ?>
    <div><h2>Memory Foam</h2><p><?php echo esc_html( $tr( 'Адаптивна піна з ефектом пам’яті підлаштовується під контури голови та шиї.', 'Адаптивная пена с эффектом памяти подстраивается под контуры головы и шеи.' ) ); ?></p></div>
</section>

<section class="bb-section">
    <h2><?php echo esc_html( $tr( 'Сатин, ліоцел чи шовк — що обрати?', 'Сатин, ліоцел или шёлк — что выбрать?' ) ); ?></h2>
    <table class="bb-fabric-table">
        <caption class="bb-visually-hidden"><?php echo esc_html( $tr( 'Порівняння матеріалів наволочок', 'Сравнение материалов наволочек' ) ); ?></caption>
        <thead><tr><td></td>
            <?php foreach ( $materials as $key => [ $name ] ) : ?>
                <th scope="col">
                    <?php $sample_index = $featured_items[$key] ?? false; $sample = false !== $sample_index ? ( $catalog[$key][$sample_index]['swatch'] ?? '' ) : ''; if ( $sample ) : ?>
                        <img src="<?php echo esc_url( $sample ); ?>" alt="" width="96" height="72" loading="lazy">
                    <?php endif; ?>
                    <?php echo esc_html( $name ); ?>
                </th>
            <?php endforeach; ?>
        </tr></thead>
        <tbody>
            <?php foreach ( [
                [ $tr( 'Склад', 'Состав' ), $tr( '100% бавовна', '100% хлопок' ), $tr( 'Ліоцел', 'Лиоцелл' ), $tr( '95% шовку, 5% еластану', '95% шёлка, 5% эластана' ) ],
                [ $tr( 'Тактильні відчуття', 'Тактильные ощущения' ), $tr( 'Приємна на дотик', 'Приятная на ощупь' ), $tr( 'М’яка й делікатна', 'Мягкая и деликатная' ), $tr( 'Ніжна й легка', 'Нежная и лёгкая' ) ],
                [ $tr( 'Особли­вості догляду', 'Особенно­сти ухода' ), $tr( 'До 30 °C; сушити в тіні', 'До 30 °C; сушить в тени' ), $tr( 'Делікатний цикл до 30 °C; без сушарки', 'Деликатный цикл до 30 °C; без сушилки' ), $tr( 'У мішку; до 30 °C; без віджиму, сушити в тіні', 'В мешке; до 30 °C; без отжима, сушить в тени' ) ],
            ] as $row ) : $label = array_shift( $row ); ?>
                <tr><th scope="row"><?php echo esc_html( $label ); ?></th>
                    <?php foreach ( $row as $value ) : ?><td><?php echo esc_html( $value ); ?></td><?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>

<section class="bb-section bb-sleep">
    <h2><?php echo esc_html( $tr( 'Як правильно спати на Beauty Balance®?', 'Как правильно спать на Beauty Balance®?' ) ); ?></h2>
    <div class="bb-sleep-grid">
        <article><?php $editorial_photo( 'sleep-side', '', 720, 424 ); ?><div><h3><?php echo esc_html( $tr( 'Сон на боці', 'Сон на боку' ) ); ?></h3><p><?php echo esc_html( $tr( 'Розташуйте голову так, щоб щока й вухо були над виїмкою. Плече залишається на матраці.', 'Расположите щёку и ухо над выемкой. Плечо остаётся на матрасе.' ) ); ?></p></div></article>
        <article><?php $editorial_photo( 'sleep-back', '', 720, 424 ); ?><div><h3><?php echo esc_html( $tr( 'Сон на спині', 'Сон на спине' ) ); ?></h3><p><?php echo esc_html( $tr( 'Лягайте по центру, щоб шия мала опору, а плечі залишалися на матраці.', 'Лягте по центру, чтобы шея имела опору, а плечи оставались на матрасе.' ) ); ?></p></div></article>
    </div>
</section>

<?php if ( $reviews ) : ?>
<section class="bb-section">
    <h2><?php echo esc_html( $tr( 'Що кажуть покупці Beauty Balance®', 'Что говорят покупатели Beauty Balance®' ) ); ?></h2>
    <?php if ( $rating_count ) : ?>
        <p class="bb-review-summary"><span class="bb-summary-stars" aria-hidden="true">★★★★★</span> <strong><?php echo esc_html( number_format_i18n( $rating_total / $rating_count, 1 ) . ' / 5' ); ?></strong>
            · <?php echo esc_html( $tr( 'Відгуків:', 'Отзывов:' ) . ' ' . number_format_i18n( $review_count ) ); ?>
        </p>
    <?php endif; ?>
    <p class="bb-review-link"><a href="<?php echo esc_url( get_permalink( $reviews[0]->comment_post_ID ) . '#reviews' ); ?>"><?php echo esc_html( $tr( 'Читати відгуки про товар', 'Читать отзывы о товаре' ) ); ?> <?php echo pilloway_arrow( 'right' ); ?></a></p>
    <div class="bb-reviews-shell">
        <div class="bb-reviews" id="bb-review-list" tabindex="0" role="region" aria-label="<?php echo esc_attr( $tr( 'Відгуки покупців', 'Отзывы покупателей' ) ); ?>">
            <?php foreach ( $reviews as $review ) :
                $rating = (int) get_comment_meta( $review->comment_ID, 'rating', true );
                $review_product = wc_get_product( $review->comment_post_ID );
                $review_image = $review_product ? wp_get_attachment_image_url( $review_product->get_image_id(), 'thumbnail' ) : false;
                ?>
                <article>
                    <?php if ( $review_image ) : ?><img src="<?php echo esc_url( $review_image ); ?>" width="80" height="80" loading="lazy" alt=""><?php endif; ?>
                    <div>
                        <h3><?php echo esc_html( $review->comment_author ); ?></h3>
                        <?php if ( $rating > 0 && $rating <= 5 ) : ?><span class="bb-review-rating" aria-label="<?php echo esc_attr( $rating . ' / 5' ); ?>"><?php echo esc_html( str_repeat( '★', $rating ) ); ?></span><?php endif; ?>
                        <time datetime="<?php echo esc_attr( get_comment_date( 'Y-m-d', $review ) ); ?>"><?php echo esc_html( get_comment_date( '', $review ) ); ?></time>
                        <?php if ( trim( $review->comment_content ) !== '' ) : ?><blockquote><?php echo esc_html( wp_trim_words( $review->comment_content, 34, "…" ) ); ?></blockquote><?php endif; ?>
                        <p class="bb-review-product"><?php echo esc_html( get_the_title( $review->comment_post_ID ) ); ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <?php if ( count( $reviews ) > 1 ) : ?>
            <div class="bb-review-nav">
                <button type="button" data-review-step="-1" aria-controls="bb-review-list" aria-label="<?php echo esc_attr( $tr( 'Попередній відгук', 'Предыдущий отзыв' ) ); ?>"><?php echo pilloway_arrow( 'left' ); ?></button>
                <button type="button" data-review-step="1" aria-controls="bb-review-list" aria-label="<?php echo esc_attr( $tr( 'Наступний відгук', 'Следующий отзыв' ) ); ?>"><?php echo pilloway_arrow( 'right' ); ?></button>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<section class="bb-section bb-faq">
    <h2><?php echo esc_html( $tr( 'Поширені запитання', 'Частые вопросы' ) ); ?></h2>
    <?php foreach ( $faq as [ $question, $answer ] ) : ?>
        <details><summary><?php echo esc_html( $question ); ?></summary><p><?php echo esc_html( $answer ); ?></p></details>
    <?php endforeach; ?>
</section>
<section class="bb-section bb-finale">
    <div class="bb-finale-poster">
        <?php $editorial_photo( 'finale-ivory', '', 800, 480 ); ?>
        <div class="bb-finale-copy">
            <h2><?php echo esc_html( $tr( 'Турбота про красу починається зі сну', 'Забота о красоте начинается со сна' ) ); ?></h2>
            <p><?php echo esc_html( $tr( 'Оберіть ортопедичну подушку Beauty Balance® з анатомічною виїмкою під щоку та наволочкою з матеріалу, який підходить саме вам.', 'Выберите ортопедическую подушку Beauty Balance® с анатомической выемкой под щёку и наволочкой из подходящего вам материала.' ) ); ?></p>
        </div>
    </div>
    <div class="bb-finale-purchase">
        <?php if ( $from ) : ?>
            <div class="bb-finale-price">
                <small><?php echo esc_html( $tr( 'Від', 'От' ) ); ?></small>
                <strong><?php echo wp_kses_post( wc_price( $from_promo ?? min( $prices ) ) ); ?></strong>
                <?php if ( null !== $from_promo ) : ?><small><?php echo esc_html( $promo_label ); ?></small><?php endif; ?>
            </div>
        <?php endif; ?>
        <a class="bb-button" href="#choose-pillow"><?php echo esc_html( $tr( 'Обрати подушку', 'Выбрать подушку' ) ); ?><?php echo pilloway_arrow( 'right' ); ?></a>
    </div>
</section>
