<?php defined('ABSPATH') || exit;
$icons=[
2=>'M20 15A9 9 0 019 3a9 9 0 1011 12ZM17 3v6m-3-3h6',
4=>'M12 2 3 6v6q0 6 9 10 9-4 9-10V6ZM8 12l3 3 5-6',
'M8 15 6 22l6-2 6 2-2-7M19 9a7 7 0 11-14 0 7 7 0 0114 0Z',
'M2 8 12 3l10 5-10 5ZM2 12l10 5 10-5M2 16l10 5 10-5'];
$icon=fn($i)=>'<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.55" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true"><path d="'.$icons[$i].'"/></svg>';
?>
<div class="pq alignwide">
<div class="pq-top">
<div class="pq-intro"><small>◷　<?=esc_html($t['test'])?></small>
<h1><?=esc_html($t['heading'])?></h1>
<p><?=esc_html($t['intro'])?></p>
<img width="800" height="530" src="<?=esc_url(plugins_url('../pilloway-beauty/wsmile-800.webp',__FILE__))?>" alt=""></div>
<div class="pq-box" data-endpoint="<?=esc_url(WC_AJAX::get_endpoint('pwq_buy'))?>" data-nonce="<?=wp_create_nonce('pwq')?>">
<div class="pq-line"><button type="button" disabled class="pq-back">← <?=esc_html($t['back'])?></button><span><?=esc_html(sprintf($t['progress'],1))?></span></div>
<progress max="4" value="1" aria-label="<?=esc_attr($t['test'])?>"></progress>
<?php foreach($steps as $id=>[$question,$options]): ?>
<section data-step="<?=$id?>" <?=$id==='start'?'':'hidden'?>><h2 tabindex="-1"><?=esc_html($question)?></h2>
<?php foreach($options as $key=>$label): $parts=explode('|',$label); ?>
<button type="button" class="pq-opt" data-next="<?=$key?>">
<?php if($id==='start'): ?><i aria-hidden="true"></i><?php endif; ?>
<span><b><?=esc_html($parts[0])?></b><?=isset($parts[1])?esc_html($parts[1]):''?></span></button>
<?php endforeach; ?></section>
<?php endforeach; ?>
<section data-step="shade" hidden><h2 tabindex="-1"><?=esc_html($t['shade'])?></h2>
<?php foreach(['silk','satin','lyocell','setS','setT'] as $key): ?>
<div data-shades="<?=$key?>" hidden><?php foreach($products[$key]??[] as $p): ?>
<button type="button" class="pq-chip" data-next="<?=$p['id']?>"><?=esc_html($p['color'])?></button>
<?php endforeach; ?></div><?php endforeach; ?></section>
<section data-step="result" hidden><h2 tabindex="-1"><?=esc_html($t['result'])?></h2><div class="pq-result"></div></section>
<button type="button" class="pq-reset" hidden><?=esc_html($t['reset'])?></button>
<noscript>JavaScript · <?=esc_html($t['sizeHint'])?></noscript>
</div></div>
<div class="pq-trust"><?php foreach([4=>$t['patent'],5=>$t['quality'],6=>$t['choice'],2=>$t['comfort']] as $i=>$text) echo '<div>'.$icon($i).$text.'</div>'; ?></div>
<h2><?=esc_html($t['how'])?></h2>
<div class="pq-grid">
<table id="sizes"><caption><?=esc_html($t['sizes'])?></caption>
<thead><tr><th><?=esc_html($t['pillow'])?></th><th><?=esc_html($t['childHeight'])?></th><th><?=esc_html($t['clothes'])?></th></tr></thead><tbody>
<?php foreach(['XXS','XS','S','M','L','XL'] as $k): ?>
<tr><th scope="row"><?=$k?></th><td><?=$size[$k]??'—'?></td><td><?=explode('|',$adult[$k]??'—')[0]?></td></tr>
<?php endforeach; ?></tbody></table>
<table><caption><?=esc_html($t['compareF'])?></caption><tbody>
<?php foreach($fabric as $line): [$name,$info]=explode('|',$line); ?>
<tr><th scope="row"><?=$name?></th><td><?=$info?></td></tr>
<?php endforeach; ?></tbody></table></div>
<p><?=esc_html($t['sizeHint'])?></p>
<h2><?=esc_html($t['faq'])?></h2>
<?php foreach($faq as $q=>$a): ?><details><summary><?=$q?></summary><p><?=$a?></p></details><?php endforeach; ?>
<script type="application/ld+json"><?=wp_json_encode(['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>$schema],JSON_HEX_TAG)?></script>
<script type="application/json" id="pq-text"><?=wp_json_encode($t,JSON_HEX_TAG|JSON_UNESCAPED_UNICODE)?></script>
<script type="application/json" id="pq-data"><?=wp_json_encode($products,JSON_HEX_TAG|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)?></script>
</div>
