<?php
if (PHP_SAPI !== 'cli') exit(1);
require dirname(__DIR__).'/wp-load.php';
$ids=get_option('pe_catalog_ids',[]);
if (count($ids)!==38) exit("Catalog missing\n");
$languages=['en','pl','fr','de'];
$count=0;
foreach (file(__DIR__.'/eu-catalog-details.tsv',FILE_IGNORE_NEW_LINES) as $line) {
    $fields=explode('|',$line);
    $source=array_shift($fields);
    foreach ($languages as $index=>$language) {
        $id=$ids[$source][$language];
        $term=get_term($id,'product_cat');
        $text=$fields[$index];
        $saved=wp_update_term($id,'product_cat',['description'=>$text]);
        if (is_wp_error($saved)) throw new RuntimeException($saved->get_error_message());
        update_term_meta($id,'_pilloway_seo_description',$term->name.'. '.$text);
        ++$count;
    }
}
echo "Installed $count category descriptions.\n";
