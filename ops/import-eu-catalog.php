<?php
if (PHP_SAPI !== 'cli') exit(1);
$mode = $argv[1] ?? '--check';
if (!in_array($mode, ['--check','--apply'], true)) exit(2);
$GLOBALS['wp_filter']['enable_maintenance_mode'][10][] = ['function'=>static fn()=>false,'accepted_args'=>0];
require dirname(__DIR__).'/wp-load.php';
function pe_require($value, string $context) {
    if (is_wp_error($value)) throw new RuntimeException($context.' '.$value->get_error_message());
    if (!$value) throw new RuntimeException($context);
    return $value;
}
$d = json_decode(file_get_contents(__DIR__.'/eu-catalog-map.json'), true, 512, JSON_THROW_ON_ERROR);
$labels = [];
foreach (file(__DIR__.'/eu-catalog-labels.tsv', FILE_IGNORE_NEW_LINES) as $line) {
    [$source,$en,$pl,$fr,$de] = explode('|',$line);
    $labels[$source] = compact('en','pl','fr','de');
}
$tax = 'product_cat';
$langs = ['uk','ru','en','pl','fr','de'];
$existing = $products = $duplicates = [];
foreach ($d['terms'] as $key=>$row) {
    if ($row[4] !== 'uk') continue;
    pe_require(isset($labels[$key]), "Labels $key");
    if ($key < 100) {
        $term = get_term($key,$tax);
        pe_require($term && !is_wp_error($term) && $term->slug === $row[0], "Original category $key");
        foreach ($langs as $lang) $existing[$key][$lang] = pe_require(pll_get_term($key,$lang), "Category translation $key $lang");
    }
}
foreach ($d['products'] as $id=>[$slug,$lang,$sku,$cats]) {
    if ($lang !== 'uk') continue;
    pe_require(get_post_type($id)==='product' && get_post_field('post_name',$id)===$slug, "Product identity $id");
    foreach ($langs as $target) {
        $pid = pe_require(pll_get_post($id,$target), "Product translation $id $target");
        pe_require(get_post_type($pid)==='product', "Product type $pid");
        if (isset($d['duplicates'][$id])) {
            $primary = pe_require(pll_get_post($d['duplicates'][$id],$target),"Duplicate target $pid");
            $duplicates[$pid]=$primary;
        } else {
            pe_require(get_post_status($pid)==='publish',"Product status $pid");
            $products[$id][$target]=$pid;
        }
    }
}
echo count($products)." product groups, ".count($duplicates)." duplicate translations, ".count($labels)." category groups on ".home_url()."\n";
if ($mode==='--check') exit;
$applied = false;
try {
    pe_require($wpdb->query('START TRANSACTION')!==false, 'Start transaction');
    $uaRoutes = array_replace(...array_values($d['groups']));
    $previousIds=get_option('pe_catalog_ids',[]);
    $ids = $parents = $old = $routes = $categoryRegional = $productRegional = [];
    $old = get_option('pe_catalog_redirects',[]);
    foreach ([false,true] as $children) {
        foreach ($labels as $source=>$names) {
            [$slug,$name,$parent,$description,$language,$ruId,$title,$meta] = $d['terms'][$source];
            if ((bool)$parent !== $children) continue;
            foreach ($langs as $target) {
                $r = $d['terms'][$target==='ru'?$ruId:$source];
                $name = $names[$target] ?? $r[1];
                $fallback = [
                    'en'=>"Compare the models, dimensions and cover options for your needs.",
                    'pl'=>"Porównaj modele, rozmiary i materiały poszewek przed wyborem.",
                    'fr'=>"Comparez les modèles, les dimensions et les matières des housses.",
                    'de'=>"Vergleichen Sie Modelle, Maße und Bezugsmaterialien vor der Auswahl.",
                ];
                $description = isset($names[$target]) ? "$name. ".$fallback[$target] : $r[3];
                $key = 'pe-'.sanitize_title($name).'-'.$target;
                $term = $existing[$source][$target] ?? $previousIds[$source][$target] ?? (get_term_by('slug',$key,$tax)->term_id ?? 0);
                $before = $term ? get_term_link((int)$term,$tax) : '';
                $args = ['name'=>$name,'description'=>$description,'parent'=>$ids[$parent][$target]??0];
                $saved = pe_require($term?wp_update_term($term,$tax,$args):wp_insert_term($name,$tax,$args+['slug'=>$key]),"Term $name");
                $id = $ids[$source][$target] = (int)$saved['term_id'];
                pll_set_term_language($id,$target);
                update_term_meta($id,'_pilloway_seo_title',$name.' | Pilloway');
                update_term_meta($id,'_pilloway_seo_description',isset($names[$target])?$description:$r[7]);
                $clean = sanitize_title(str_replace('™','',$name));
                $path = ($target==='uk'?'':$target.'/').($parent ? basename($routes[$ids[$parent][$target]]['path']).'/' : '').$clean;
                if ($target==='uk'||$target==='ru') $path=$uaRoutes[$target==='ru'?$ruId:$source]['path'];
                $routes[$id] = ['path'=>$path,'lang'=>$target,'parent'=>$ids[$parent][$target]??0];
                if (is_string($before)&&$before) $old[trim(wp_parse_url($before,PHP_URL_PATH),'/')]=$id;
            }
            pll_save_term_translations($ids[$source]);
            $regional = ['uk-UA'=>'https://pilloway.ua/'.$uaRoutes[$source]['path'].'/', 'ru-UA'=>'https://pilloway.ua/'.$uaRoutes[$ruId]['path'].'/'];
            foreach ($ids[$source] as $id) $categoryRegional[$id]=$regional;
        }
    }
    wp_defer_term_counting(true);
    foreach ($products as $source=>$translations) {
        $uaRU = pll_get_post($source,'ru');
        pe_require(isset($d['products'][$uaRU]), "Ukrainian Russian counterpart $source");
        foreach ($translations as $lang=>$id) {
            $categories = array_map(static fn($cat)=>(int)$ids[$cat][$lang],$d['products'][$source][3]);
            pe_require(wp_set_object_terms($id,$categories,$tax),"Terms on product $id");
            $productRegional[$id]=['uk-UA'=>'https://pilloway.ua/product/'.$d['products'][$source][0].'/', 'ru-UA'=>'https://pilloway.ua/ru/product/'.$d['products'][$uaRU][0].'/'];
        }
    }
    wp_defer_term_counting(false);
    $redirects = get_option('pe_product_redirects',[]);
    foreach ($duplicates as $duplicate=>$primary) {
        if (get_post_status($duplicate)==='draft') continue;
        pe_require(get_post_status($primary)==='publish',"Duplicate target status $primary");
        $redirects[trim(wp_parse_url(get_permalink($duplicate),PHP_URL_PATH),'/')]=$primary;
        foreach (get_comments(['post_id'=>$duplicate,'status'=>'all','type'=>'review']) as $review) {
            pe_require(wp_update_comment(['comment_ID'=>$review->comment_ID,'comment_post_ID'=>$primary],true),"Review ".$review->comment_ID);
        }
        pe_require(wp_update_post(['ID'=>$duplicate,'post_status'=>'draft'],true),"Draft $duplicate");
    }
    foreach ($routes as $route) unset($old[$route['path']]);
    pe_require(count(array_unique(array_column($routes,'path')))===228,'Duplicate category path');
    foreach (['routes'=>$routes,'redirects'=>$old,'product_redirects'=>$redirects,'category_regional'=>$categoryRegional,'product_regional'=>$productRegional,'ids'=>$ids] as $key=>$value) {
        update_option('pe_catalog_'.$key,$value,false);
    }
    update_option('pe_product_redirects',$redirects,false);
    $sizes=[];
    foreach ($d['sizes'] as $size=>$details) {
        foreach ($details['ids'] as $source) {
            foreach ($products[$source]??[] as $lang=>$id) $sizes[$size][$lang][]=$id;
        }
    }
    update_option('pe_catalog_sizes',$sizes,false);
    require __DIR__.'/publish-eu-catalog-guides.php';
    pe_require($wpdb->query('COMMIT')!==false,'Commit');
    $applied=true;
    echo "Committed ".count($routes)." categories and ".count($productRegional)." products.\n";
} finally {
    if (!$applied) {
        $wpdb->query('ROLLBACK');
        wp_cache_flush();
    }
}
