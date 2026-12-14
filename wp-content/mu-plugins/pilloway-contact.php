<?php
/** Global Pilloway EU contact panel. */
defined( 'ABSPATH' ) || exit;

add_action( 'wp_footer', static function () {
    $tr = static fn( $uk, $ru ) => esc_html( pilloway_eu_copy( $uk, $ru ) );
    $contacts_id = pilloway_eu_page_id( 'kontakty' );
    $contact_content = $contacts_id ? get_post_field( 'post_content', $contacts_id ) : '';
    preg_match_all( '~href=["\x27](tel:[^"\x27]+)["\x27][^>]*>(.*?)</a>~is', $contact_content, $phones, PREG_SET_ORDER );
    preg_match( '~href=["\x27](viber:[^"\x27]+)["\x27]~i', $contact_content, $viber );
    preg_match( '~href=["\x27](mailto:[^"\x27]+)["\x27]~i', $contact_content, $email );
    preg_match( '~href=["\x27](https://wa\.me/[0-9]+)["\x27]~i', $contact_content, $whatsapp );
    if ( empty( $phones ) ) {
        return;
    }
    $product = function_exists( 'is_product' ) && is_product() ? wc_get_product( get_queried_object_id() ) : false;
    $context = [
        'page_type' => $product ? 'product' : ( is_front_page() ? 'home' : ( is_archive() ? 'catalog' : 'page' ) ),
    ];
    if ( $product ) {
        $context['product_id'] = (string) $product->get_id();
        $context['product_name'] = $product->get_name();
    }
    if ( empty( $viber[1] ) && stripos( $contact_content, 'Viber' ) !== false ) {
        foreach ( $phones as $phone ) {
            if ( $phone[1] !== $phones[0][1] ) {
                $number = preg_replace( '/[^0-9+]/', '', substr( $phone[1], 4 ) );
                $viber[1] = 'viber://chat?number=' . rawurlencode( $number );
                break;
            }
        }
    }
    ?>
    <aside id="pilloway-contact">
        <section id="pilloway-contact-panel" hidden aria-labelledby="pilloway-contact-title">
            <button type="button" data-close aria-label="<?php echo $tr( 'Закрити', 'Закрыть' ); ?>">×</button>
            <strong id="pilloway-contact-title"><?php echo $tr( 'Потрібна допомога?', 'Нужна помощь?' ); ?></strong>
            <p><?php echo $tr( 'Підкажемо, як обрати подушку, та відповімо на ваші запитання.', 'Поможем выбрать подушку и ответим на ваши вопросы.' ); ?></p>
            <a href="<?php echo esc_url( $phones[0][1], [ 'tel' ] ); ?>" data-channel="phone"><?php echo $tr( 'Зателефонувати', 'Позвонить' ); ?> · <?php echo esc_html( wp_strip_all_tags( $phones[0][2] ) ); ?></a>
            <?php if ( ! empty( $viber[1] ) ) : ?><a href="<?php echo esc_url( $viber[1], [ 'viber' ] ); ?>" data-channel="viber"><?php echo $tr( 'Написати у Viber', 'Написать в Viber' ); ?></a><?php endif; ?>
            <?php if ( ! empty( $whatsapp[1] ) ) : ?><a href="<?php echo esc_url( $whatsapp[1] ); ?>" data-channel="whatsapp"><?php echo $tr( 'Написати у WhatsApp', 'Написать в WhatsApp' ); ?></a><?php endif; ?>
            <?php if ( ! empty( $email[1] ) ) : ?><a href="<?php echo esc_url( $email[1] ); ?>" data-channel="email"><?php echo $tr( 'Написати на email', 'Написать на email' ); ?></a><?php endif; ?>
            <a href="<?php echo esc_url( $contacts_id ? get_permalink( $contacts_id ) : home_url( '/kontakty/' ) ); ?>"><?php echo $tr( 'Інші контакти', 'Другие контакты' ); ?></a>
        </section>
        <button type="button" data-toggle aria-expanded="false" aria-controls="pilloway-contact-panel" aria-label="<?php echo $tr( 'Зв’язатися з Pilloway', 'Связаться с Pilloway' ); ?>">
            <svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 3H4a1 1 0 0 0-1 1c0 9.4 7.6 17 17 17a1 1 0 0 0 1-1v-3l-5-2-2 2c-3-1.4-5.6-4-7-7l2-2Z"/></svg>
        </button>
        <span data-tip aria-hidden="true"><?php echo $tr( 'Потрібна консультація?', 'Нужна консультация?' ); ?></span>
    </aside>
    <style>
        #pilloway-contact{position:fixed;z-index:30;right:16px;bottom:calc(16px + max(env(safe-area-inset-bottom), var(--pilloway-sticky-height, 0px)) + var(--pilloway-checkout-offset, 0px));color:#15342c}
        body:has(.wc-block-mini-cart__drawer[aria-hidden="false"],[role="dialog"][aria-modal="true"][aria-hidden="false"]:not(.pswp),#pilloway-consent-banner:not([hidden]),dialog[open]:not(.pswp),.pswp.pswp--open) #pilloway-contact{visibility:hidden}
        #pilloway-contact [data-toggle]{display:grid;place-items:center;width:50px;height:50px;border:2px solid #fff9e9;border-radius:50%;background:#efd497;color:#183e30;box-shadow:0 3px 16px #102f3559;cursor:pointer}
        #pilloway-contact [data-toggle]:hover{background:#ffe4a5}
        #pilloway-contact [data-toggle]:focus-visible{outline:3px solid #267655;outline-offset:3px}
        #pilloway-contact-panel{position:absolute;right:0;bottom:56px;box-sizing:border-box;width:min(290px,calc(100vw - 32px));max-height:55vh;overflow:auto;background:white;border:1px solid #ddd;border-radius:16px;padding:16px;box-shadow:0 6px 24px #15342c22;font-size:15px}
        #pilloway-contact-panel a{display:flex;align-items:center;min-height:44px;color:inherit}
        #pilloway-contact-panel [data-close]{float:right;color:inherit;background:none;border:0;cursor:pointer;font-size:20px}
        #pilloway-contact [data-tip]{display:none}
        @media(hover:hover){#pilloway-contact [data-toggle][aria-expanded="false"]:is(:hover,:focus-visible)+[data-tip]{display:block;position:absolute;right:56px;bottom:10px;background:#15342c;color:white;padding:6px 10px;border-radius:6px;white-space:nowrap}}
    </style>
    <script>
        (() => {
            const root = document.getElementById('pilloway-contact');
            const context = <?php echo wp_json_encode( $context, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?>;
            const sticky = document.querySelector('.bb-sticky');
            if (sticky && typeof ResizeObserver === 'function') {
                const adjust = () => root.style.setProperty('--pilloway-sticky-height', sticky.getBoundingClientRect().height + 'px');
                new ResizeObserver(adjust).observe(sticky);
                adjust();
            }
            const primaryAction = document.querySelector('#place_order, .wc-proceed-to-checkout .checkout-button, .wc-block-cart__submit-button');
            if (primaryAction) {
                let frame = 0;
                const adjust = () => {
                    frame = 0;
                    const height = window.visualViewport?.height || window.innerHeight;
                    const rect = primaryAction.getBoundingClientRect();
                    const visible = rect.top < height && rect.bottom > 0;
                    const offset = visible ? Math.max(0, height - rect.top - 4) : 0;
                    root.style.setProperty('--pilloway-checkout-offset', offset + 'px');
                };
                const schedule = () => { if (!frame) frame = requestAnimationFrame(adjust); };
                window.addEventListener('scroll', schedule, {passive: true});
                window.addEventListener('resize', schedule, {passive: true});
                window.visualViewport?.addEventListener('resize', schedule, {passive: true});
                window.visualViewport?.addEventListener('scroll', schedule, {passive: true});
                if (typeof ResizeObserver === 'function') new ResizeObserver(schedule).observe(primaryAction);
                adjust();
            }
            const panel = root.querySelector('section');
            const toggle = root.querySelector('[data-toggle]');
            function track(event, channel) {
                if (!document.cookie.split(';').some(cookie => cookie.trim() === 'pilloway_consent=all')) return;
                window.dataLayer?.push({...context, event, contact_channel: channel, page_path: location.pathname});
            }
            function setOpen(open, focus = false) {
                panel.hidden = !open;
                toggle.setAttribute('aria-expanded', String(open));
                if (open) track('contact_widget_open');
                if (focus) (open ? panel.querySelector('a') : toggle).focus();
            }
            toggle.addEventListener('click', () => setOpen(panel.hidden, panel.hidden));
            root.querySelector('[data-close]').addEventListener('click', () => setOpen(false, true));
            document.addEventListener('click', event => {
                if (!panel.hidden && !root.contains(event.target)) setOpen(false);
            });
            document.addEventListener('keydown', event => {
                if (!panel.hidden && event.key === 'Escape') setOpen(false, root.contains(document.activeElement));
            });
            panel.addEventListener('click', event => {
                const channel = event.target.closest('[data-channel]')?.dataset.channel;
                if (channel) track(['viber', 'whatsapp'].includes(channel) ? 'contact_messenger_click' : 'contact_' + channel + '_click', channel);
            });
        })();
    </script>
    <?php
}, 40 );
