<?php
if (!isset($ids, $d, $routes, $langs)) exit(1);
$guideCopy=[];
foreach (file(__DIR__.'/eu-guides.tsv',FILE_IGNORE_NEW_LINES) as $line) {
    [$source,$lang,$title,$intro,$detail]=explode('|',$line);
    $guideCopy[$source][$lang]=[$title,$intro,$detail];
}
foreach ([5923=>47,5927=>32,5933=>92] as $source=>$category) {
    $translations=[];
    $photo=$d['photos'][$source][0];
    $relative=$photo['file'];
    $file=wp_get_upload_dir()['basedir'].'/'.$relative;
    pe_require(is_file($file),"Guide cover $relative");
    foreach ($langs as $lang) {
        $sitePath=$routes[$ids[$category][$lang]]['path'];
        $original=$d['articles'][$lang==='ru'?$source+1:$source][2];
        if (isset($guideCopy[$source][$lang])) {
            [$title,$intro,$detail]=$guideCopy[$source][$lang];
            $original=[
                'post_title'=>$title,
                'post_name'=>sanitize_title($title),
                'post_excerpt'=>$intro,
                'post_content'=>'<p>'.esc_html($intro).'</p><p>'.esc_html($detail).'</p>',
            ];
        } else {
            $map=[];
            foreach ($d['groups'] as $group) foreach ($group as $uaId=>$route) {
                foreach ($ids as $ukId=>$terms) {
                    if ($uaId===$ukId || $uaId===$d['terms'][$ukId][5]) {
                        $map['href="/'.$route['path'].'/"']='href="'.esc_url(trailingslashit(get_option('home')).$routes[$terms[$lang]]['path'].'/').'"';
                    }
                }
            }
            $original['post_content']=strtr($original['post_content'],$map);
        }
        $original['post_content'].='<p><a href="'.esc_url(trailingslashit(get_option('home')).$sitePath.'/').'">'.esc_html(get_term($ids[$category][$lang])->name).'</a></p>';
        $known=get_page_by_path($original['post_name'],OBJECT,'post');
        $post=pe_require(wp_insert_post(wp_slash($original+['ID'=>$known->ID??0,'post_status'=>'publish','post_type'=>'post']),true),"Guide $source $lang");
        pll_set_post_language($post,$lang);
        $translations[$lang]=$post;
        update_post_meta($post,'_pilloway_seo_description',$original['post_excerpt']);
        $attachment=get_post_thumbnail_id($post);
        if (!$attachment) {
            $attachment=pe_require(wp_insert_attachment(['post_mime_type'=>'image/webp','post_title'=>$original['post_title'],'post_status'=>'inherit'],$file,$post,true),"Cover $source $lang");
            pll_set_post_language($attachment,$lang);
        }
        wp_update_attachment_metadata($attachment,$photo);
        update_post_meta($attachment,'_wp_attachment_image_alt',$original['post_title']);
        set_post_thumbnail($post,$attachment);
    }
    pll_save_post_translations($translations);
}
