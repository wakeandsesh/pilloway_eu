<?php
/** Plugin Name: Pilloway EU catalog navigation and routes */
defined('ABSPATH') || exit;
function pe_routes(): array {return get_option('pe_catalog_routes',[]);}
function pe_url(string $path): string {return trailingslashit(get_option('home')).trim($path,'/').'/';}
add_filter('term_link',static function($url,$term,$taxonomy){
    $route = $taxonomy==='product_cat' ? pe_routes()[$term->term_id]??null : null;
    return $route ? pe_url($route['path']) : $url;
},99,3);
add_action('parse_request',static function($wp){
    $path=preg_replace('~/page/[0-9]+$~','',$wp->request);
    foreach (pe_routes() as $id=>$route) {
        if ($route['path']!==$path) continue;
        $vars=['product_cat'=>get_term($id,'product_cat')->slug,'lang'=>$route['lang']];
        if (preg_match('~/page/(\d+)$~',$wp->request,$m)) $vars['paged']=(int)$m[1];
        $wp->query_vars=$vars;
        break;
    }
},1);
add_action('template_redirect',static function(){
    global $wp;
    $path=preg_replace('~/page/[0-9]+$~','',$wp->request);
    $old=get_option('pe_catalog_redirects',[])[$path]??0;
    $product=get_option('pe_product_redirects',[])[$path]??0;
    if ($old && isset(pe_routes()[$old])) {
        wp_safe_redirect(add_query_arg(wp_unslash($_GET),pe_url(pe_routes()[$old]['path'].substr($wp->request,strlen($path)))),301);
        exit;
    }
    if ($product && get_post_status($product)==='publish') {
        wp_safe_redirect(get_permalink($product),301);
        exit;
    }
},0);
add_filter('pll_rel_hreflang_attributes',static function($alternates){
    if (is_paged() || $_GET) return $alternates;
    if (is_product_category()) $map=get_option('pe_catalog_category_regional',[]);
    elseif (is_product()) $map=get_option('pe_catalog_product_regional',[]);
    else return $alternates;
    return $alternates+($map[get_queried_object_id()]??[]);
},110);
function pe_tree(): array {
    $lang=pll_current_language();
    $ids=get_option('pe_catalog_ids',[]);
    $routes=pe_routes();
    $tree=[];
    foreach ([47,92,32,6615,57,6634,67,62,72,52,97] as $source) {
        $id=$ids[$source][$lang]??0;
        if (!$id) continue;
        $children=[];
        foreach ($routes as $child=>$r) if ($r['parent']===$id) $children[]=$child;
        $tree[$id]=$children;
    }
    return $tree;
}
function pe_link(int $id): string {
    $term=get_term($id,'product_cat');
    return '<a href="'.esc_url(get_term_link($term)).'"'.(is_product_category()&&get_queried_object_id()===$id?' aria-current="page"':'').'>'.esc_html($term->name).'</a>';
}
function pe_panel(): string {
    $groups=[];
    foreach (pe_tree() as $id=>$children) {
        $group='<div class="pc-group">'.pe_link($id);
        foreach ($children as $child) $group.=pe_link($child);
        $groups[]=$group.'</div>';
    }
    $html='<div class="pc-panel">';
    foreach ([[0,1,6],[2,3,4,7],[8,5],[9,10]] as $column) {
        $html.='<div>';
        foreach ($column as $index) $html.=$groups[$index]??'';
        $html.='</div>';
    }
    return $html.'</div>';
}
function pe_catalog_label(): string {
    return ['uk'=>'Каталог','ru'=>'Каталог','en'=>'Catalog','pl'=>'Katalog','fr'=>'Catalogue','de'=>'Katalog'][pll_current_language()]??'Catalog';
}
add_filter('render_block_pilloway/header-category-strip',static function($html){
    if (!pe_tree()) return $html;
    $keys=array_keys(pe_tree());
    $quick='';
    foreach ([1,0,2,7,9] as $slot) $quick.=pe_link($keys[$slot]);
    $label=esc_html(pe_catalog_label());
    return '<nav class="pc-bar alignwide" aria-label="'.$label.'"><details><summary><span aria-hidden="true">☰</span> '.$label.'</summary>'.pe_panel().'</details>'.$quick.'</nav>';
});
add_filter('render_block_pilloway/header-categories',static function($html){
    if (!pe_tree()) return $html;
    return '<li class="wp-block-navigation-item pilloway-nav-categories"><details class="pc-mobile pilloway-category-disclosure"><summary>'.esc_html(pe_catalog_label()).'</summary>'.pe_panel().'</details></li>';
});
add_action('wp',static function(){
    if (!pe_routes()) return;
    remove_filter('wp_nav_menu_items','pilloway_catalog_insert_header_categories_after_second_menu_item',20);
    if (is_front_page()) remove_action('wp_head','rel_canonical');
});
add_filter('render_block_core/query-title',static function($html){
    if (!is_product_category()) return $html;
    $id=get_queried_object_id();
    $route=pe_routes()[$id]??null;
    if (!$route) return $html;
    $links=$route['parent']?pe_link($route['parent']):'';
    foreach (pe_tree()[$route['parent']?:$id]??[] as $child) if ($child!==$id) $links.=pe_link($child);
    return $links?$html.'<nav class="pc-links alignwide" aria-label="'.esc_attr(pe_catalog_label()).'">'.$links.'</nav>':$html;
});
add_action('wp_head',function(){?>
<style>
.pc-bar,.pc-mobile .pc-panel{display:none}
.pc-panel,.pc-panel *, .pc-bar,.pc-bar *, .pc-links a{border-radius:0!important;box-sizing:border-box}
.pc-panel a,.pc-bar>a,.pc-links a{color:#345455;text-decoration:none;font-size:15px;line-height:1.4}
.pc-panel a{display:block;padding:5px 0}
.pc-panel .pc-group>a:first-child{color:#143536;font-size:17px;font-weight:700;margin-bottom:3px}
.pc-group+.pc-group{margin-top:18px;padding-top:14px;border-top:1px solid #dee9e7}
.pc-panel a:is(:hover,:focus-visible,[aria-current]),.pc-bar>a:hover,.pc-links a:hover{color:#006f6b;text-decoration:underline;text-underline-offset:4px}
.pc-links{display:flex;flex-wrap:wrap;gap:10px 24px}.pc-links a{border-bottom:1px solid #70a9a5;padding:6px 0}
@media(min-width:900px){
.pc-bar{position:relative;z-index:50;display:flex;align-items:center;justify-content:space-between;gap:12px;border-block:1px solid #d7e5e3;background:white;margin:0 auto 18px;width:min(96%,1280px);padding-right:2vw}
.pc-bar>details{position:static}
.pc-bar summary{display:flex;align-items:center;gap:14px;cursor:pointer;background:#106e6b;color:white;font-size:16px;font-weight:650;padding:14px 24px;list-style:none}
.pc-bar summary::-webkit-details-marker{display:none}
.pc-bar summary:after{content:"";width:7px;height:7px;border:solid white;border-width:0 1.5px 1.5px 0;transform:rotate(45deg) translateY(-2px)}
.pc-bar [open] summary:after{transform:rotate(225deg)}
.pc-bar summary:hover,.pc-bar [open] summary{background:#104d4b}
.pc-bar .pc-panel{position:absolute;inset:100% 0 auto;background:white;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:3vw;padding:24px 2vw 30px;border:1px solid #d7e5e3;box-shadow:0 12px 22px #102e3014;max-height:var(--pc-height,70vh);overflow:auto;text-align:left}
}
@media(max-width:899px){
.wp-block-navigation li.pilloway-nav-categories{order:-1}.wp-block-navigation .pc-mobile,.wp-block-navigation .pc-mobile summary{border-radius:0!important;cursor:pointer;font-weight:600}
.pc-mobile[open] .pc-panel{display:grid;gap:20px;max-height:58vh;overflow:auto;text-align:left;padding:12px}
.pc-mobile .pc-panel a{padding:9px 0}
}
</style>
<?php });
add_action('wp_footer',function(){?>
<script>
for(const d of document.querySelectorAll('.pc-bar details,.pc-mobile')){
 const s=d.querySelector('summary');
 function fit(){if(d.open)d.style.setProperty('--pc-height',Math.max(160,innerHeight-s.getBoundingClientRect().bottom-12)+'px')}
 d.addEventListener('toggle',fit);
 window.addEventListener('resize',fit);
 window.addEventListener('scroll',fit,{passive:true});
 document.addEventListener('click',e=>{if(!d.contains(e.target))d.open=false});
 document.addEventListener('keydown',e=>{if(e.key==='Escape'&&d.open){d.open=false;s.focus()}});
 d.addEventListener('focusout',e=>{if(e.relatedTarget&&!d.contains(e.relatedTarget))d.open=false});
}
</script>
<?php });
add_action('wp_head',static function(){
    if (!is_singular('post') || !( $description=get_post_meta(get_queried_object_id(),'_pilloway_seo_description',true))) return;
    echo '<meta name="description" content="'.esc_attr($description).'">'."\n";
    $schema=['@context'=>'https://schema.org','@type'=>'BlogPosting','headline'=>get_the_title(),'description'=>$description,'url'=>get_permalink(),'datePublished'=>get_the_date(DATE_W3C),'dateModified'=>get_the_modified_date(DATE_W3C),'inLanguage'=>get_bloginfo('language'),'publisher'=>['@type'=>'Organization','name'=>'Pilloway']];
    if ($image=get_the_post_thumbnail_url(null,'full')) $schema['image']=$image;
    echo '<script type="application/ld+json">'.wp_json_encode($schema,JSON_HEX_TAG|JSON_UNESCAPED_UNICODE).'</script>'."\n";
},3);
function pe_family_size(): string {
    $size=sanitize_text_field(wp_unslash($_GET['fd_size']??''));
    return in_array($size,['XXS','XS','S','M','L','XL'],true)?$size:'';
}
function pe_family_term(int $id): bool {
    $groups=get_option('pe_catalog_ids',[]);
    foreach ([92,77,87,6621] as $term) if (in_array($id,$groups[$term]??[],true)) return true;
    return false;
}
add_action('pre_get_posts',static function($query){
    if (is_admin() || !$query->is_main_query() || !$query->is_tax('product_cat') || !pe_family_size()) return;
    $term=$query->get_queried_object();
    if (!$term || !pe_family_term($term->term_id)) return;
    $ids=get_option('pe_catalog_sizes',[])[pe_family_size()][pll_current_language()]??[];
    $query->set('post__in',$ids?:[0]);
},85);
add_filter('wp_robots',static function($robots){
    if (is_product_category() && pe_family_size() && pe_family_term(get_queried_object_id())) $robots['noindex']=true;
    return $robots;
});
add_filter('render_block_core/query-title',static function($html){
    $id=get_queried_object_id();
    if (!is_product_category()||!pe_family_term($id)) return $html;
    $lang=pll_current_language();
    $name=['uk'=>'Розмір','ru'=>'Размер','en'=>'Size','pl'=>'Rozmiar','fr'=>'Taille','de'=>'Größe'][$lang];
    $all=['uk'=>'Усі','ru'=>'Все','en'=>'All','pl'=>'Wszystkie','fr'=>'Tous','de'=>'Alle'][$lang];
    $links='<a href="'.esc_url(get_term_link($id)).'">'.esc_html($all).'</a>';
    foreach (array_keys(get_option('pe_catalog_sizes',[])) as $size) {
        $links.='<a '.(pe_family_size()===$size?'aria-current="true" ':'').'href="'.esc_url(add_query_arg('fd_size',$size,get_term_link($id))).'">'.esc_html($size).'</a>';
    }
    return $html.'<nav class="pc-links alignwide" aria-label="'.esc_attr($name).'">'.$links.'</nav>';
});
