<?php
// Run from the WordPress root. Use --publish to publish all translations.
if (PHP_SAPI !== 'cli') exit(1);
if ($argc > 2 || ($argc === 2 && $argv[1] !== '--publish')) exit("Expected --publish or no arguments.\n");
$_SERVER['HTTP_HOST'] = getenv('PILLOWAY_HOST') ?: 'pilloway.eu';
$_SERVER['REQUEST_URI'] = '/';
require dirname(__DIR__).'/wp-load.php';

function pwn_check($v, $message='WordPress error'){
    if(is_wp_error($v)) throw new RuntimeException($v->get_error_message());
    if(!$v) throw new RuntimeException($message);
    return $v;
}
function pwn_import($publish){
    pwn_check(function_exists('pwf_install_pages') && shortcode_exists('pilloway_finder') && function_exists('pll_languages_list') && function_exists('get_woocommerce_currency'), 'Install the current Pilloway Finder, WooCommerce and Polylang first.');
    $eu=true;
    $copy=[
        'uk' => <<<'COPY'
test-pilloway-yak-pidibraty-podushku
Як підібрати подушку для сну? У Pilloway з’явився тест
Новий тест Pilloway допоможе вибрати розмір Family Dream за зростом дитини або розміром одягу дорослого й порівняти два види піни.
Пройти тест і підібрати подушку
Ви вже обрали Family Dream® і відкрили дві вкладки. На фото подушки однакові, в обох назвах є літера M. То чому одна має позначку Memory Foam, а інша — HR? І чи точно вам потрібна M?
Ми додали на сайт короткий тест. Він окремо запитує про розмір і про те, як має відчуватися подушка під головою. Покажемо на прикладі, чому ці відповіді варто обдумати окремо.
# Як вибрати розмір Family Dream
Припустімо, ви носите одяг розміру M. У тесті оберіть подушку для сну, далі — для дорослого. Біля кожного розміру одягу є підказка. Для M вказана середня статура, для L — широкі плечі або жорсткий матрац. Якщо у вашій шафі є речі обох розмірів, ці деталі допоможуть визначитися.
Для дитячої подушки знадобиться зріст. Скажімо, ви купуєте подарунок племінниці. Замість того щоб вгадувати розмір за віком, уточніть, який у неї зараз зріст. За зросту 118 см оберіть діапазон 100–125 см. У лінійці Family Dream йому відповідає XS.
# Memory Foam чи HR? Згадайте свою подушку
Що вам подобається в подушці, на якій ви спали цієї ночі? Якщо любите, коли голова м’яко занурюється в подушку, придивіться до Memory Foam. Якщо ж ви часто підкладаєте долоню під подушку, бо хочеться пружнішої опори, порівняйте її з HR.
Щоб побачити різницю між двома варіантами одного розміру, пройдіть тест ще раз і змініть лише відповідь про пружність. Перед замовленням звірте габарити обраної моделі з вашою подушкою.
# А якщо шукаю подушку для роботи за столом?
Оберіть у першому питанні варіант для сидіння. Для офісного крісла можна окремо підібрати опору під поперек, подушку на сидіння або комплект. Простий орієнтир — куди ви зазвичай підкладаєте згорнутий плед, за спину чи на сидіння?
COPY,
        'ru' => <<<'COPY'
test-pilloway-kak-podobrat-podushku
Как выбрать подушку для сна? В Pilloway появился тест
Подберите размер Family Dream для взрослого или ребёнка и сравните Memory Foam и HR. Разбираем на примере, как работает новый тест Pilloway.
Подобрать подушку по ответам
Вы открыли две карточки Family Dream®. На фото подушки выглядят одинаково, на обеих стоит M. Только в одном названии есть Memory Foam, а в другом — HR. Как понять, на какой из них вам будет удобнее?
Мы добавили на сайт тест, который помогает разобраться с двумя вопросами по очереди. Сначала вы выбираете размер, а потом решаете, насколько мягкой должна быть подушка.
# Как подобрать размер Family Dream
Выберите подушку для сна и укажите, для кого её покупаете. Для взрослого ориентиром служит размер одежды. Если в вашем шкафу поровну футболок M и L, прочитайте подсказки рядом с ответами. Вариант M рассчитан на среднее телосложение, а рядом с L упоминаются широкие плечи или жёсткий матрас.
Для детской подушки уточните рост ребёнка. Например, при росте 118 см выбирайте диапазон 100–125 см. Ему соответствует Family Dream XS. Для подростков выше 150 см в тесте есть два отдельных варианта с подсказками по размеру одежды.
# Что выбрать, Memory Foam или HR?
Вспомните, как вы устраиваетесь на подушке вечером. Нравится, когда голова немного погружается в неё, а пена принимает форму головы? Посмотрите Memory Foam. Если хочется более упругой опоры, попробуйте вариант HR.
Можно открыть первую рекомендацию в соседней вкладке, пройти тест ещё раз и изменить только последний ответ. Так вы сравните две подушки одного размера с разным наполнением. Перед заказом сверьте габариты с подушкой, на которой вам удобно спать.
# А если нужна подушка на рабочее кресло?
Выберите вариант для сидения, затем укажите, что работаете за столом. Вспомните, куда вы обычно подкладываете свёрнутый плед. За спину? Посмотрите опору под поясницу. На стул? Начните с подушки на сиденье. В тесте можно выбрать и комплект.
COPY,
        'en' => <<<'COPY'
pilloway-pillow-finder-size-and-foam
Which pillow should I buy? Try the new Pilloway Pillow Finder
Find your Family Dream pillow size, compare Memory Foam with HR foam and see how the new Pilloway quiz sizes a child’s pillow by height.
Try the Pillow Finder
Two Family Dream® pillows are open in your browser. Both are size M. They look identical in the photos. One says Memory Foam and the other says HR. Which one will feel more like the pillow you loved at that little hotel last summer?
We’ve added a short quiz to Pilloway. It asks about size and feel separately, so you can keep the size you like and explore a different kind of support.
# How to pick a Family Dream pillow size
Start with the sleep option and choose who the pillow is for. For adults, the first clue is the size you wear. If half your shirts are M and the rest are L, read the notes beside those two choices. M corresponds to an average build. The L option mentions broad shoulders or a firm mattress.
Buying for a child? Check their height before you start. A child who’s 118 cm tall falls in the 100–125 cm range, which brings up Family Dream XS. Once a teenager is over 150 cm, the finder asks you to choose between two clothing sizes.
# Memory Foam or HR foam?
Think about the first few seconds after you put your head down. Do you like to sink in a little as the pillow takes your shape? Choose Memory Foam. If you prefer a firmer surface that pushes back, try HR foam.
Here’s a quick way to compare the two. Open the first recommendation in a new tab, repeat the quiz and change only the last answer. Now you can check both versions in the same size. Before ordering, compare the measurements with a pillow you already find comfortable.
# Can I use the finder for my desk chair?
Yes. Where do you usually put a folded towel when you’re working at a desk? Behind your back, or on the seat? Choose the sitting option, then the desk. You can look for a lumbar support, a seat cushion or a set that includes both.
COPY,
        'fr' => <<<'COPY'
test-pilloway-taille-oreiller
Quel oreiller choisir ? Essayez le nouveau test Pilloway
Trouvez la taille de votre oreiller Family Dream et comparez la mousse à mémoire de forme et la mousse HR avec le nouveau test Pilloway.
Trouver mon oreiller
Vous avez ouvert deux fiches produit. Même photo ou presque, même taille M, même gamme Family Dream®. Pourtant, l’un des oreillers est en mousse à mémoire de forme et l’autre en mousse HR. Lequel sera le plus souple sous la tête ?
Nous avons ajouté un petit questionnaire sur le site de Pilloway. Il vous aide à choisir d’abord la taille de votre oreiller, puis le type de mousse. Pratique si vous aimez les dimensions de votre oreiller actuel mais que vous le trouvez un peu trop ferme.
# Quelle taille choisir pour un oreiller Family Dream ?
Choisissez un oreiller pour dormir, puis indiquez à qui il est destiné. Pour un adulte, le test s’appuie sur la taille des vêtements. Vous portez tantôt du M, tantôt du L ? Lisez les indications à côté des deux réponses. Le M correspond à une corpulence moyenne. Le L est proposé notamment si vous avez les épaules larges ou si vous dormez sur un matelas ferme.
Pour un enfant, vérifiez combien il mesure. S’il fait 1,18 m, choisissez la tranche de 100 à 125 cm. Le test vous proposera un oreiller Family Dream XS. Pour les adolescents de plus de 1,50 m, deux réponses sont possibles selon la taille des vêtements.
# Mousse à mémoire de forme ou mousse HR ?
Repensez au moment où vous posez la tête sur l’oreiller. Vous aimez sentir votre tête s’enfoncer doucement dans la mousse ? Essayez la mémoire de forme. Si vous préférez un appui plus ferme avec davantage de ressort, regardez du côté de la mousse haute résilience (HR).
Ouvrez la première suggestion dans un nouvel onglet. Refaites le test en changeant uniquement la dernière réponse. Vous pourrez ainsi comparer les deux mousses pour une même taille. Avant de commander, vérifiez les dimensions en les comparant à celles d’un oreiller que vous aimez.
# Et pour une chaise de bureau ?
Quand vous travaillez longtemps à votre bureau, où glissez-vous une serviette pliée ? Dans le creux du dos ou sur l’assise ? Sélectionnez la position assise puis le bureau. Vous pourrez choisir un soutien lombaire, un coussin d’assise ou un ensemble réunissant les deux.
COPY,
        'de' => <<<'COPY'
pilloway-kissenfinder-groesse-schaumstoff
Welches Kopfkissen passt zu mir? Der neue Pilloway Kissenfinder
Mit dem Pilloway Kissenfinder die passende Größe für Family Dream finden und Memory-Schaum mit HR-Schaum vergleichen. Mit Beispiel für Kinderkissen.
Zum Kissenfinder
Zwei Kopfkissen von Family Dream® in Größe M, auf den Fotos kaum zu unterscheiden. Beim einen steht Memory-Schaum, beim anderen HR-Schaum. Welches gibt stärker nach, wenn Sie den Kopf darauflegen?
Auf unserer Website gibt es jetzt einen kurzen Test. Der Kissenfinder fragt zuerst nach der Größe und dann danach, wie sich das Kissen anfühlen soll. So können Sie auch gezielt nach einem festeren Kissen in Ihrer gewohnten Größe suchen.
# Welche Größe brauche ich bei Family Dream?
Wählen Sie ein Kissen zum Schlafen und geben Sie an, für wen es gedacht ist. Bei Erwachsenen hilft ein Blick auf die Kleidergröße. Im Schrank hängen T-Shirts in M und L? Dann lesen Sie die Hinweise neben den beiden Größen. M steht für einen mittleren Körperbau. Bei L finden Sie den Hinweis auf breite Schultern oder eine feste Matratze.
Bei Kindern zählt die Körpergröße. Ist Ihr Kind zum Beispiel 118 cm groß, wählen Sie die Spanne von 100 bis 125 cm. Das entspricht bei Family Dream der Größe XS. Für Jugendliche über 150 cm gibt es zwei Optionen, die sich nach der Kleidergröße richten.
# Memory-Schaum oder HR-Schaum?
Denken Sie an den Moment, in dem Sie abends den Kopf aufs Kissen legen. Wenn Sie gerne leicht einsinken und spüren, wie sich das Kissen anschmiegt, probieren Sie Memory-Schaum. Mögen Sie es lieber fester und elastischer, sehen Sie sich die Variante mit HR-Schaum an.
Öffnen Sie die erste Empfehlung in einem neuen Tab und ändern Sie beim zweiten Durchgang nur die letzte Antwort. So können Sie beide Varianten in derselben Größe vergleichen. Prüfen Sie vor dem Kauf die Maße anhand eines Kissens, auf dem Sie gut schlafen.
# Gibt es auch Kissen für den Bürostuhl?
Ja. Wo liegt bei Ihnen das zusammengerollte Handtuch, wenn Sie lange am Schreibtisch sitzen? Im Rücken oder auf der Sitzfläche? Wählen Sie im Test zunächst den Bereich Sitzen und dann den Büroarbeitsplatz. Dort finden Sie eine Lendenstütze, ein Sitzkissen oder beides als Set.
COPY,
        'pl' => <<<'COPY'
test-pilloway-jak-dobrac-poduszke
Jak dobrać poduszkę do spania? Nowy test Pilloway
Sprawdź, jak dobrać rozmiar poduszki Family Dream dla dorosłego i dziecka. Nowy test Pilloway pomoże też wybrać między pianką Memory a HR.
Dobierz poduszkę w teście
W dwóch kartach przeglądarki masz otwarte poduszki Family Dream®. Obie w rozmiarze M, na zdjęciach prawie identyczne. W nazwie jednej widnieje Memory Foam, a drugiej HR. Na której głowa zapadnie się nieco głębiej?
Na stronie Pilloway pojawił się krótki test. Najpierw pomaga dobrać rozmiar, a potem pyta o sprężystość poduszki. Przydaje się to zwłaszcza wtedy, gdy wymiary obecnej poduszki Ci odpowiadają, ale wolisz spać na czymś bardziej miękkim.
# Jak wybrać rozmiar poduszki Family Dream?
Wybierz poduszkę do spania i zaznacz, dla kogo jej szukasz. W przypadku dorosłych punktem wyjścia jest rozmiar ubrania. Masz w szafie tyle samo koszulek M co L? Zerknij na opisy obok odpowiedzi. Przy M znajdziesz informację o średniej budowie ciała, a przy L o szerokich ramionach lub twardym materacu.
Jeśli kupujesz poduszkę dla dziecka, sprawdź jego wzrost. Dla dziecka, które mierzy 118 cm, zaznacz przedział 100–125 cm. Odpowiada mu poduszka Family Dream XS. Dla nastolatków powyżej 150 cm wzrostu są dwie odpowiedzi zależne od rozmiaru ubrania.
# Pianka Memory czy HR?
Przypomnij sobie chwilę, gdy wieczorem kładziesz głowę na poduszce. Lubisz, gdy głowa lekko się zapada, a pianka dopasowuje się do jej kształtu? Sprawdź wersję Memory Foam. Jeśli wolisz nieco twardsze, sprężyste podparcie, zobacz wariant z pianką HR.
Otwórz pierwszą propozycję w osobnej karcie. Przejdź przez test ponownie i zmień tylko ostatnią odpowiedź. W ten sposób porównasz dwa wypełnienia w tym samym rozmiarze. Przed zamówieniem zestaw wymiary wybranego modelu z wymiarami poduszki, na której dobrze Ci się śpi.
# Czy test pomoże wybrać poduszkę na fotel biurowy?
Tak. Pomyśl, gdzie zwykle podkładasz złożony koc podczas pracy przy biurku. Za plecy czy na siedzisko? W teście wybierz poduszkę do siedzenia, a potem pracę przy biurku. Możesz dobrać podparcie lędźwiowe, poduszkę na siedzisko albo zestaw z obiema poduszkami.
COPY,
    ];
    pwn_check(get_woocommerce_currency()===($eu?'EUR':'UAH'),'Unexpected store currency');
    $langs=pwn_check(pll_languages_list(),'No languages');
    $rows=$ids=[];
    pwn_check(!array_diff($langs,array_keys($copy)) && !array_diff(array_keys($copy),$langs),'Unexpected Polylang languages');
    $cover=WP_CONTENT_DIR.'/mu-plugins/pilloway-beauty/wsmile-800.webp';
    pwn_check(is_readable($cover),'Missing finder cover');
    foreach($langs as $lang){
        $rows[$lang]=$row=explode("\n",$copy[$lang]);
        $hits=get_posts(['post_type'=>'post','post_status'=>array_values(get_post_stati()),'lang'=>'','numberposts'=>-1,'meta_key'=>'_pwn_article','meta_value'=>'finder-v1-'.$lang]);
        $existing=get_page_by_path($row[0],OBJECT,['post','page']);
        pwn_check(count($hits)<=1 && (!$existing || $existing->ID===($hits[0]->ID??0)), 'Slug conflict '.$row[0]);
        if($hits){
            $p=$hits[0];
            pwn_check(in_array($p->post_status,['publish','draft'],true) && pll_get_post_language($p->ID)===$lang,'Check article '.$p->ID);
            $ids[$lang]=$p->ID;
        }
    }
    foreach($ids as $id) foreach(pll_get_post_translations($id) as $l=>$linked)
        pwn_check((int)($ids[$l]??0)===(int)$linked,'Translation conflict '.$id);
    $pages=pwn_check(pwf_install_pages());
    require_once ABSPATH.'wp-admin/includes/file.php';
    require_once ABSPATH.'wp-admin/includes/image.php';
    require_once ABSPATH.'wp-admin/includes/media.php';
    $alt=['uk'=>'Сон на боці на білій подушці Pilloway','ru'=>'Сон на боку на белой подушке Pilloway','en'=>'Woman sleeping on her side on a white Pilloway pillow','de'=>'Frau schläft auf der Seite auf einem weißen Kissen von Pilloway','fr'=>'Femme dormant sur le côté sur un oreiller blanc Pilloway','pl'=>'Kobieta śpiąca na boku na białej poduszce Pilloway'];
    foreach($rows as $lang=>$row){
        [$slug,$title,$desc,$cta]=$row;
        $url=pwn_check(get_permalink($pages[$lang]));
        if(empty($ids[$lang])){
            $link='<p><strong><a href="'.esc_url($url).'">'.esc_html($cta).' →</a></strong></p>';
            $html='';
            foreach(array_slice($row,4) as $i=>$line){
                $html.=str_starts_with($line,'# ')?'<h2>'.esc_html(substr($line,2)).'</h2>':'<p>'.esc_html($line).'</p>';
                if($i===1) $html.=$link;
            }
            $id=$ids[$lang]=pwn_check(wp_insert_post(wp_slash(['post_title'=>$title,'post_name'=>$slug,'post_content'=>$html.$link,'post_excerpt'=>$desc,'post_status'=>'draft','meta_input'=>['_pwn_article'=>'finder-v1-'.$lang,'_yoast_wpseo_metadesc'=>$desc,'rank_math_description'=>$desc]]),true));
            pll_set_post_language($id,$lang);
            $cat=(int)get_option('default_category');
            $local=pll_get_term($cat,$lang);
            if($local) pwn_check(wp_set_post_categories($id,[$local]));
        }
        $id=$ids[$lang];
        pwn_check(pll_get_post_language($id)===$lang,'Language error '.$id);
        if(!has_post_thumbnail($id)){
            $tmp=wp_tempnam('pilloway-finder.webp');
            try{
                pwn_check(copy($cover,$tmp));
                $pic=pwn_check(media_handle_sideload(['name'=>$slug.'.webp','tmp_name'=>$tmp],$id,$alt[$lang]));
            }finally{if(is_file($tmp)) unlink($tmp);}
            if(pll_is_translated_post_type('attachment')) pll_set_post_language($pic,$lang);
            update_post_meta($pic,'_wp_attachment_image_alt',$alt[$lang]);
            pwn_check(set_post_thumbnail($id,$pic),'Thumbnail error '.$id);
        }
    }
    pll_save_post_translations($ids);
    foreach($ids as $id) foreach($ids as $l=>$target)
        pwn_check((int)pll_get_post($id,$l)===$target,'Translation error '.$id);
    $out=[];
    foreach($ids as $l=>$id){
        if($publish && get_post_status($id)==='draft'){
            pwn_check(wp_update_post(['ID'=>$id,'post_status'=>'publish'],true));
            pwn_check(get_post_status($id)==='publish','Publication failed '.$id);
            do_action('litespeed_purge_post',$id);
        }
        $out[]=$l.' '.get_post_status($id).' #'.$id.' '.get_permalink($id);
    }
    return implode("\n",$out);
}

$admins=get_users(['role'=>'administrator','number'=>1,'orderby'=>'ID','order'=>'ASC','fields'=>'ID']);
pwn_check($admins,'No administrator found');
wp_set_current_user($admins[0]);
pwn_check(add_option('pwn_import_lock',time(),'','no'),'Import already running');
try {
    echo pwn_import(in_array('--publish',$argv,true)).PHP_EOL;
} finally {
    delete_option('pwn_import_lock');
}
