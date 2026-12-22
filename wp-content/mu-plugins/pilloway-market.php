<?php
/**
 * Plugin Name: Pilloway regional homepage alternates
 */
defined('ABSPATH') || exit;

add_filter('pll_rel_hreflang_attributes', static function (array $alternates): array {
    if (!is_front_page()) {
        return $alternates;
    }
    $host = wp_parse_url(get_option('home'), PHP_URL_HOST);
    if (!in_array($host, ['pilloway.ua', 'pilloway.eu'], true)) {
        return $alternates;
    }
    return [
        'uk-UA' => 'https://pilloway.ua/',
        'ru-UA' => 'https://pilloway.ua/ru/',
        'uk' => 'https://pilloway.eu/',
        'ru' => 'https://pilloway.eu/ru/',
        'en' => 'https://pilloway.eu/en/',
        'pl' => 'https://pilloway.eu/pl/',
        'fr' => 'https://pilloway.eu/fr/',
        'de' => 'https://pilloway.eu/de/',
        'x-default' => 'https://pilloway.eu/en/',
    ];
}, 100);
