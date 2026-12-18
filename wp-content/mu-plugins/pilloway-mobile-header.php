<?php
/** Plugin Name: Pilloway mobile header spacing */
defined('ABSPATH') || exit;
add_action('wp_head', static function () {
    ?>
    <style id="pilloway-mobile-menu-spacing">
    @media (max-width: 781px) {
        header .wp-block-navigation button.wp-block-navigation__responsive-container-open {
            box-sizing: content-box;
            padding: 10px !important;
            margin-inline-start: -10px;
            margin-inline-end: 2px;
        }
    }
    </style>
    <?php
}, 100);
