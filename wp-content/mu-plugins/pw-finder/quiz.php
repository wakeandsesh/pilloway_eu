<?php
defined('ABSPATH') || exit;
add_filter('render_block_pilloway/header-category-strip',function($html){
    return pwf_page() ? '' : $html;
});
add_action('wp_enqueue_scripts',function(){
    if (!pwf_page()) return;
    foreach(['css','js'] as $ext){
        $fn=$ext==='css'?'wp_enqueue_style':'wp_enqueue_script';
        $fn('pwq',plugins_url("quiz.$ext",__FILE__),[],filemtime(__DIR__."/quiz.$ext"),$ext==='css'?'all':true);
    }
});
add_filter('render_block_core/navigation',function($html){
    $link=static fn($url,$label)=>'<li class="wp-block-navigation-item"><a class="wp-block-navigation-item__content" href="'.esc_url($url).'">'.esc_html($label).'</a></li>';
    $finder=$link(pwf_url(),pwq_text()['nav']);
    if(str_contains($html,'wp-block-navigation__container')){
        return preg_replace('~<ul [^>]*wp-block-navigation__container[^>]*>~','$0'.$finder,$html,1);
    }
    // Polylang can render an empty navigation block for locales without an assigned menu.
    $items=$finder;
    foreach(['beauty-balance'=>'Beauty Balance®','correct-shape'=>'Correct Shape®','family-dream'=>'Family Dream®'] as $slug=>$label){
        $id=pilloway_eu_page_id($slug);
        if($id && get_post_status($id)==='publish') $items.=$link(get_permalink($id),$label);
    }
    return preg_replace('~(<div [^>]*wp-block-navigation__responsive-container-content[^>]*>)\s*</div>~',
        '$1<ul class="wp-block-navigation__container wp-block-navigation">'.$items.'</ul></div>',$html,1);
},100);
function pwq_banner(){
    echo '<a style="display:block;background:#e6f2ec;color:#173d34;text-align:center;padding:12px;font:600 15px/1.4 Manrope,sans-serif" href="'.esc_url(pwf_url()).'">'.esc_html(pwq_text()['nav'].' · '.pwq_text()['test']).' →</a>';
}
add_action('woocommerce_before_shop_loop','pwq_banner',5);

function pwq_group($sku){
    if(preg_match('/^ВВ-103([34])\d$/u',$sku,$m)) return $m[1]==='4'?'mother':'lumbar';
    $prefix=['BB-1020'=>'satin','BB-1021'=>'lyocell','BB-1022'=>'silk','BB-1023'=>'setT','BB-1024'=>'setS',
        'CS-1001'=>'car','CS-1002'=>'seat','CS-1003'=>'back','CS-1004'=>'school','CS-1009'=>'travel',
        'BB-1036'=>'lash','BB-1029'=>'legs','BB-1031'=>'roll'];
    if(preg_match('/^[BC][BS]-\d{5}$/',$sku) && isset($prefix[substr($sku,0,7)])) return $prefix[substr($sku,0,7)];
    if(preg_match('/^FD-104([1-6])\d$/',$sku,$m)) return ['','XXS','XS','S','M','L','XL'][$m[1]];
    if(preg_match('/^(XXS|XS|S|M|L|XL)$/',$sku)) return 'case'.$sku;
    foreach(['CS-10072-'=>'schoolBig','CS-10073-'=>'schoolBig','ВВ-1042-'=>'mask','М1-186155'=>'silkCase','М1-164715'=>'tenCase','М1'=>'tenCase','BB-16471591'=>'faceSilk','0012'=>'faceTen'] as $start=>$group)
        if($sku===$start || ($start!=='М1' && str_starts_with($sku,$start))) return $group;
    return '';
}
function pwq_products(){
    global $wpdb;
    $rows=$wpdb->get_results("SELECT p.ID, m.meta_value sku FROM $wpdb->posts p JOIN $wpdb->postmeta m ON p.ID=m.post_id WHERE p.post_type='product' AND p.post_status='publish' AND m.meta_key='_sku' ORDER BY m.meta_value");
    $products=[];
    foreach($rows as $row){
        $key=pwq_group($row->sku);
        if(!$key || pll_get_post_language($row->ID)!==pilloway_eu_language()) continue;
        if(isset($products[$key]) && in_array($key,['silkCase','tenCase','faceSilk','faceTen','mask'])) continue;
        $p=wc_get_product($row->ID);
        if(!$p || !$p->is_type('simple') || !$p->is_purchasable() || !$p->is_in_stock()) continue;
        $products[$key][]=['id'=>$p->get_id(),'sku'=>$row->sku,'title'=>wp_strip_all_tags($p->get_name()),
            'color'=>mb_convert_case($p->get_attribute('pa_color')?:$row->sku,MB_CASE_TITLE),
            'promo'=>function_exists('pilloway_eu30_quote')?pilloway_eu30_quote($p):null,'price'=>wc_get_price_to_display($p),'url'=>$p->get_permalink(),
            'image'=>wp_get_attachment_image_url($p->get_image_id(),'woocommerce_thumbnail')?:wc_placeholder_img_src()];
    }
    return $products;
}
add_action('wc_ajax_pwq_buy',function(){
    check_ajax_referer('pwq','nonce');
    $ids=array_map('absint',(array)($_POST['items']??[]));
    if(!$ids || count($ids)>4) wp_send_json_error();
    $cart=WC()->cart;
    $before=$cart->get_cart();
    $coupons=$cart->get_applied_coupons();
    try{
        foreach($ids as $id){
            $p=wc_get_product($id);
            $key=$p?pwq_group($p->get_sku()):'';
            if(!$key || !$p->is_type('simple') || !apply_filters('woocommerce_add_to_cart_validation',true,$id,1) || !$cart->add_to_cart($id,1)) throw new Exception();
        }
        $cart->calculate_totals();
        if(!empty($_POST['promo']) && !$cart->has_discount('eu30')){
            if($coupons || !function_exists('pilloway_eu_coupon') || !pilloway_eu_coupon() || !$cart->apply_coupon('eu30')) throw new Exception('promo');
            $cart->calculate_totals();
        }
        wp_send_json_success(wc_get_cart_url());
    }catch(Throwable $e){
        $cart->set_cart_contents($before);
        $cart->set_applied_coupons($coupons);
        $cart->calculate_totals();
        wp_send_json_error($e->getMessage()==='promo'?'promo':'cart');
    }
});
function pwq_render(){
    $t=pwq_text();
    $products=pwq_products();
    $fabric=['silk'=>$t['silk'],
        'lyocell'=>$t['lyocell'],
        'satin'=>$t['satin'],
        'interlock'=>$t['interlock']];
    $size=['XXS'=>'80–100 см','XS'=>'100–125 см','S'=>'125–150 см'];
    if(!in_array(pilloway_eu_language(),['uk','ru'])) $size=['XXS'=>'80–100 cm','XS'=>'100–125 cm','S'=>'125–150 cm'];
    $adult=['S'=>$t['small'],'M'=>$t['medium'],'L'=>$t['large'],'XL'=>$t['xlarge']];
    $steps=[
      'start'=>[$t['goal'],[
        'beauty'=>$t['face'],
        'sitting'=>$t['sit'],
        'sleep'=>$t['sleep'],
        'special'=>$t['special']]],
      'beauty'=>[$t['pose'],['single'=>$t['side'],'set'=>$t['stomach']]],
      'single'=>[$t['fabric'],array_slice($fabric,0,3)],
      'set'=>[$t['setFabric'],['setS'=>$fabric['silk'],'setT'=>$fabric['lyocell']]],
      'sitting'=>[$t['where'],[
        'office'=>$t['desk'],'auto'=>$t['auto'],
        'school'=>$t['school'],'travel'=>$t['road']]],
      'sleep'=>[$t['who'],['kid'=>$t['child'],'adult'=>$t['adult']]],
      'kid'=>[$t['height'],array_slice($size,0,3)+['teenS'=>$t['teenS'],'teenM'=>$t['teenM']]],
      'adult'=>[$t['size'],$adult],
      'special'=>[$t['spec'],['mother'=>$t['preg'],'lash'=>$t['salon'],'legs'=>$t['knees'],'travel'=>$t['neck']]]
    ];
    foreach(['office'=>'seat','auto'=>'car'] as $where=>$seat)
        $steps[$where]=[$t['issue'],['back'=>$t['lower'],$seat=>$t['tail'],$seat.'Kit'=>$t['kit']]];
    foreach(['XXS','XS','S','M','L','XL'] as $k)
        $steps[$k]=[$t['feel'],['memory'=>$t['memory'],'hr'=>$t['hr']]];
    foreach(['S','M'] as $k) $steps['teen'.$k]=$steps[$k];
    $faq=[
        $t['q']=>$t['sizeHint'], $t['q2']=>$t['a2'], $t['lines']=>$t['linesA'],
        $t['tummy']=>$t['tummyA'], $t['chair']=>$t['chairA']
    ];
    $schema=[];
    foreach($faq as $q=>$a) $schema[]=['@type'=>'Question','name'=>$q,'acceptedAnswer'=>['@type'=>'Answer','text'=>$a]];
    ob_start();
    require __DIR__.'/view.php';
    return ob_get_clean();
}
