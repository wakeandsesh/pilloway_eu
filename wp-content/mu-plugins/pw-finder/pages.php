<?php
defined('ABSPATH') || exit;

// Preserve existing page content and translations. Never replace a conflicting slug.
function pwf_install_pages() {
    if (!function_exists('pll_save_post_translations')) return new WP_Error('language','Polylang is required');
    $ids=[];
    $langs=pll_languages_list();
    if (!$langs) return new WP_Error('language','Configure the site languages first');
    foreach ($langs as $lang) {
        $slug=pwf_copy($lang)['slug'];
        if (!in_array($lang,['uk','ru','en','pl','fr','de'],true)) return new WP_Error('language','Unsupported language: '.$lang);
        $page=get_page_by_path($slug);
        if (!$page) continue;
        $assigned=pll_get_post_language($page->ID);
        if (!has_shortcode($page->post_content,'pilloway_finder') || $page->post_status!=='publish' || ($assigned && $assigned!==$lang))
            return new WP_Error('conflict','Check existing page: '.$slug);
        $ids[$lang]=$page->ID;
    }
    foreach ($ids as $id) {
        foreach (pll_get_post_translations($id) as $lang=>$linked)
            if ((int)($ids[$lang]??0)!==(int)$linked) return new WP_Error('conflict','Check page translations: '.$id);
    }
    foreach ($langs as $lang) {
        if (!isset($ids[$lang])) {
            $t=pwf_copy($lang);
            $id=wp_insert_post(['post_type'=>'page','post_title'=>$t['title'],'post_name'=>$t['slug'],'post_status'=>'publish',
                'post_content'=>'<!-- wp:shortcode -->[pilloway_finder]<!-- /wp:shortcode -->'],true);
            if (is_wp_error($id)) return $id;
            update_post_meta($id,'_wp_page_template','page-no-title');
            $ids[$lang]=$id;
        }
        if (!pll_get_post_language($ids[$lang])) pll_set_post_language($ids[$lang],$lang);
    }
    pll_save_post_translations($ids);
    update_option('pwf_pages_version',1,false);
    return $ids;
}
add_action('admin_init',function(){
    if (wp_doing_ajax() || !current_user_can('manage_options') || !current_user_can('publish_pages') || get_option('pwf_pages_version')) return;
    if (!add_option('pwf_install_lock',time(),'','no')) {
        if ((int)get_option('pwf_install_lock') < time()-300) delete_option('pwf_install_lock');
        return;
    }
    try {
        $result=pwf_install_pages();
        if (is_wp_error($result)) add_action('admin_notices',function() use ($result){
            echo '<div class="notice notice-error"><p>Pilloway: '.esc_html($result->get_error_message()).'</p></div>';
        });
    } finally { delete_option('pwf_install_lock'); }
},30);
