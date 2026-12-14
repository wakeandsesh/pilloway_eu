<?php
/** Plugin Name: Pilloway EU checkout phone */
defined( 'ABSPATH' ) || exit;

spl_autoload_register( static function ( string $class ): void {
    $namespace = 'libphonenumber\\';
    if ( str_starts_with( $class, $namespace ) ) {
        $file = __DIR__ . '/pilloway-eu-phone/vendor/libphonenumber/'
            . str_replace( '\\', '/', substr( $class, strlen( $namespace ) ) ) . '.php';
        if ( is_file( $file ) ) {
            require $file;
        }
    }
} );

function pilloway_eu_phone_normalize( string $value, string $region = '' ): string {
    $value = trim( $value );
    if ( strlen( $value ) > 80 || ! preg_match( '/^\+?[0-9\s().\x{2010}-\x{2015}-]+$/Du', $value ) ) {
        return '';
    }
    $compact = preg_replace( '/[^0-9+]/', '', $value );
    if ( str_starts_with( $compact, '00' ) ) {
        $compact = '+' . substr( $compact, 2 );
    }

    $util = \libphonenumber\PhoneNumberUtil::getInstance();
    $region = strtoupper( $region );
    $region = $util->getCountryCodeForRegion( $region ) ? $region : null;
    try {
        $number = $util->parse( $compact, $region );
    } catch ( \libphonenumber\NumberParseException $error ) {
        return '';
    }
    return $util->isValidNumber( $number ) ? $util->format( $number, \libphonenumber\PhoneNumberFormat::E164 ) : '';
}

function pilloway_eu_phone_default_region( string $language = '' ): string {
    $defaults = [ 'uk' => 'UA', 'ru' => 'UA', 'en' => 'GB', 'pl' => 'PL', 'fr' => 'FR', 'de' => 'DE' ];
    return $defaults[ $language ?: pilloway_eu_language() ] ?? 'GB';
}

function pilloway_eu_phone_copy( string $language = '' ): array {
    $copy = [
        'uk' => [ 'Код країни телефону', 'Міжнародний номер', 'Вкажіть дійсний номер телефону з кодом країни або виберіть країну номера.', 'Для зв’язку щодо доставки.', 'Зателефонуємо, щоб підтвердити замовлення.' ],
        'ru' => [ 'Код страны телефона', 'Международный номер', 'Укажите действительный номер с кодом страны или выберите страну номера.', 'Для связи по доставке.', 'Позвоним, чтобы подтвердить заказ.' ],
        'en' => [ 'Phone country code', 'International number', 'Enter a valid phone number with its country code, or choose the country for your number.', 'For delivery updates.', 'We’ll call to confirm your order.' ],
        'pl' => [ 'Kod kraju numeru telefonu', 'Numer międzynarodowy', 'Wpisz prawidłowy numer z kodem kraju lub wybierz kraj numeru.', 'Do kontaktu w sprawie dostawy.', 'Zadzwonimy, aby potwierdzić zamówienie.' ],
        'fr' => [ 'Indicatif du numéro de téléphone', 'Numéro international', 'Saisissez un numéro valide avec son indicatif ou choisissez le pays du numéro.', 'Pour vous contacter au sujet de la livraison.', 'Nous vous appellerons pour confirmer votre commande.' ],
        'de' => [ 'Ländervorwahl der Telefonnummer', 'Internationale Nummer', 'Geben Sie eine gültige Nummer mit Ländervorwahl ein oder wählen Sie das Land der Nummer.', 'Für Rückfragen zur Lieferung.', 'Wir rufen Sie zur Bestätigung Ihrer Bestellung an.' ],
    ];
    return array_combine( [ 'countryLabel', 'international', 'error', 'delivery', 'quick' ], $copy[ $language ?: pilloway_eu_language() ] ?? $copy['en'] );
}

add_filter( 'woocommerce_checkout_posted_data', static function ( array $data ): array {
    $region = isset( $_POST['pilloway_phone_region'] ) && is_string( $_POST['pilloway_phone_region'] )
        ? sanitize_text_field( wp_unslash( $_POST['pilloway_phone_region'] ) )
        : pilloway_eu_phone_default_region( isset( $_POST['pilloway_phone_language'] ) && is_string( $_POST['pilloway_phone_language'] )
            ? sanitize_key( wp_unslash( $_POST['pilloway_phone_language'] ) )
            : '' );
    $normalized = pilloway_eu_phone_normalize( (string) ( $data['billing_phone'] ?? '' ), $region );
    if ( '' !== $normalized ) {
        $data['billing_phone'] = $normalized;
    }
    return $data;
} );

add_action( 'woocommerce_checkout_before_customer_details', static function () {
    printf( '<input type="hidden" name="pilloway_phone_language" value="%s">', esc_attr( pilloway_eu_language() ) );
} );

add_action( 'woocommerce_after_checkout_validation', static function ( array $data, WP_Error $errors ): void {
    $phone = (string) ( $data['billing_phone'] ?? '' );
    if ( '' !== trim( $phone ) && '' === pilloway_eu_phone_normalize( $phone ) ) {
        $errors->remove( 'billing_phone_validation' );
        $language = isset( $_POST['pilloway_phone_language'] ) && is_string( $_POST['pilloway_phone_language'] )
            ? sanitize_key( wp_unslash( $_POST['pilloway_phone_language'] ) )
            : '';
        $errors->add( 'billing_phone_validation', pilloway_eu_phone_copy( $language )['error'], [ 'id' => 'billing_phone' ] );
    }
}, 10, 2 );

add_action( 'wp_enqueue_scripts', static function () {
    if ( ! function_exists( 'WC' ) || ( ! class_exists( 'Pilloway_Quick_Checkout' ) && ! is_checkout() ) ) {
        return;
    }
    $folder = 'pilloway-eu-phone';
    $codes = [];
    $util = \libphonenumber\PhoneNumberUtil::getInstance();
    $names = WC()->countries->get_countries();
    foreach ( array_merge( pilloway_eu_pickup_countries(), [ 'UA' ] ) as $region ) {
        $codes[$region] = [ 'code' => (string) $util->getCountryCodeForRegion( $region ), 'name' => $names[$region] ];
    }

    wp_enqueue_style( $folder, plugins_url( "$folder/phone.css", __FILE__ ), [], filemtime( __DIR__ . "/$folder/phone.css" ) );
    wp_enqueue_script( $folder, plugins_url( "$folder/phone.js", __FILE__ ), [], filemtime( __DIR__ . "/$folder/phone.js" ), true );
    wp_localize_script( $folder, 'pillowayEuPhoneOptions', [
        'regions' => $codes,
        'flags' => plugins_url( "$folder/flags/", __FILE__ ),
        'lang' => pilloway_eu_language(),
        'defaultRegion' => pilloway_eu_phone_default_region(),
        'copy' => pilloway_eu_phone_copy(),
    ] );
}, 15 );
