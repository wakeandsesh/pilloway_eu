<?php
/** Shared SVG arrows for Pilloway storefront components. */
defined( 'ABSPATH' ) || exit;

function pilloway_arrow( string $direction = 'right' ): string {
    if ( ! in_array( $direction, array( 'right', 'left', 'down', 'up-right' ), true ) ) {
        $direction = 'right';
    }
    return '<span class="pw-arrow pw-arrow--' . esc_attr( $direction ) . '" aria-hidden="true"></span>';
}

add_action( 'wp_enqueue_scripts', static function () {
    wp_enqueue_style( 'pilloway-arrow-icons', plugins_url( 'pilloway-icons/arrows.css', __FILE__ ), array(), filemtime( __DIR__ . '/pilloway-icons/arrows.css' ) );
} );
