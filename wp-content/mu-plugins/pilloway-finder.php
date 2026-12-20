<?php
/** Plugin Name: Pilloway pillow finder */
defined('ABSPATH') || exit;

function pwf_copy($lang = null) {
    static $strings;
    if (!$strings) {
        foreach (file(__DIR__.'/pw-finder/strings.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            [$key, $uk, $ru, $en, $pl, $fr, $de] = explode('|', $line);
            foreach (compact('uk','ru','en','pl','fr','de') as $code => $text) $strings[$code][$key] = $text;
        }
    }
    return $strings[$lang ?: pll_current_language('slug')] ?? $strings['uk'];
}
function pwf_url() {
    $page = get_page_by_path(pwf_copy()['slug']);
    return $page && $page->post_status === 'publish' ? get_permalink($page) : '#pw-holiday-products';
}
function pwf_page() {
    return is_page() && has_shortcode((string)get_post_field('post_content',get_queried_object_id()),'pilloway_finder');
}
function pwq_text(){
    static $texts=[];
    $lang=pilloway_eu_language();
    if(!in_array($lang,['uk','ru','en','pl','fr','de'],true)) $lang='en';
    return $texts[$lang] ??= json_decode(file_get_contents(__DIR__."/pw-finder/$lang.json"),true) + pwf_copy($lang);
}
add_filter('pre_get_document_title',function($title){
    return pwf_page() ? pwq_text()['heading'].' · '.pwq_text()['test'] : $title;
},100);
add_action('wp_head',function(){
    if(pwf_page()) echo '<meta name="description" content="'.esc_attr(pwq_text()['intro']).'">';
},4);
require_once __DIR__.'/pw-finder/quiz.php';
require_once __DIR__.'/pw-finder/pages.php';
add_shortcode('pilloway_finder','pwq_render');

// Metadata for the finder announcement only.
add_action('wp_head',function(){
    if(!is_singular('post') || defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || defined('AIOSEO_VERSION')) return;
    $id=get_queried_object_id();
    if(!get_post_meta($id,'_pwn_article',true)) return;
    $desc=get_the_excerpt($id);
    echo '<meta name="description" content="'.esc_attr($desc).'">'.PHP_EOL;
    $data=['@context'=>'https://schema.org','@type'=>'BlogPosting','headline'=>get_the_title($id),'description'=>$desc,'url'=>get_permalink($id),'inLanguage'=>get_bloginfo('language'),'image'=>get_the_post_thumbnail_url($id,'full'),'datePublished'=>get_the_date('c',$id),'dateModified'=>get_the_modified_date('c',$id),'author'=>['@type'=>'Organization','name'=>'Pilloway','url'=>home_url('/')]];
    echo '<script type="application/ld+json">'.wp_json_encode($data,JSON_HEX_TAG).'</script>'.PHP_EOL;
},9);
