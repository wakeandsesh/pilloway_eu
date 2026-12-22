<?php
if (PHP_SAPI !== 'cli') exit;
require dirname(__DIR__).'/wp-load.php';
$source=json_decode(file_get_contents(__DIR__.'/eu-catalog-map.json'),true,512,JSON_THROW_ON_ERROR);
function pe_public(string $url): string {
    return 'https://pilloway.eu'.wp_parse_url($url,PHP_URL_PATH);
}
$map=[];
$uaRoutes=array_replace(...array_values($source['groups']));
foreach (get_option('pe_catalog_ids',[]) as $id=>$groups) {
    $paths=[];
    foreach ($groups as $lang=>$term) $paths[$lang]=pe_public(get_term_link($term));
    foreach ([$id,$source['terms'][$id][5]] as $ua) $map['/'.$uaRoutes[$ua]['path'].'/']=$paths;
}
foreach ($source['products'] as $id=>[$slug,$lang]) {
    if ($lang!=='uk'||isset($source['duplicates'][$id])) continue;
    $paths=[];
    foreach (pll_get_post_translations($id) as $locale=>$translation) $paths[$locale]=pe_public(get_permalink($translation));
    $ru=pll_get_post($id,'ru');
    $map['/product/'.$slug.'/']=$paths;
    $map['/ru/product/'.$source['products'][$ru][0].'/']=$paths;
}
echo json_encode($map,JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
