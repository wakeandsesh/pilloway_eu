(() => {
    const config = window.pillowayCartModal;
    if (!config) return;

    function identify(url) {
        const address = new URL(url, location.href);
        return [address.origin, address.pathname.replace(/\/+$/, ''), address.searchParams.get('page_id')].join('|');
    }

    const cartUrls = new Set(config.urls.map(identify));
    const drawerIsOpen = () => Boolean(document.querySelector(
        '.wc-block-mini-cart__drawer[aria-modal="true"]:not([aria-hidden="true"])'
    ));

    async function openCheckoutCart() {
        if (document.querySelector('.pw-checkout-cart-dialog[open]')) return;

        const opener = document.activeElement;
        const dialog = document.createElement('dialog');
        dialog.className = 'pw-checkout-cart-dialog';
        const close = document.createElement('button');
        close.type = 'button';
        close.textContent = config.close;
        const heading = document.createElement('h2');
        heading.id = 'pw-checkout-cart-heading';
        heading.textContent = config.title;
        dialog.setAttribute('aria-labelledby', heading.id);
        const content = document.createElement('div');
        content.setAttribute('aria-live', 'polite');
        content.textContent = config.loading;
        dialog.append(close, heading, content);
        document.body.append(dialog);
        close.addEventListener('click', () => dialog.close());
        dialog.addEventListener('click', event => { if (event.target === dialog) dialog.close(); });
        dialog.addEventListener('close', () => {
            dialog.remove();
            opener?.focus();
        }, { once: true });
        dialog.showModal();

        try {
            const response = await fetch(config.api, { credentials: 'same-origin', cache: 'no-store' });
            if (!response.ok) throw new Error(config.error);
            const { items } = await response.json();
            content.replaceChildren();
            if (!items.length) {
                content.textContent = config.empty;
                return;
            }
            for (const item of items) {
                const row = document.createElement('p');
                const image = item.images?.[0];
                if (image) {
                    const thumbnail = document.createElement('img');
                    thumbnail.src = image.thumbnail || image.src;
                    thumbnail.alt = '';
                    thumbnail.width = thumbnail.height = 64;
                    row.append(thumbnail);
                }
                const name = new DOMParser().parseFromString(item.name, 'text/html').body.textContent;
                const label = document.createElement('span');
                label.textContent = item.quantity + ' × ' + name;
                row.append(label);
                content.append(row);
            }
            const coupon = document.querySelector('.pw-cart-coupon')?.cloneNode(true);
            if (coupon) {
                coupon.reset();
                coupon.querySelector('[role="status"]').textContent = '';
                content.append(coupon);
            }
            if (config.checkout) {
                const checkout = document.createElement('a');
                checkout.href = config.checkout;
                checkout.textContent = config.checkoutLabel;
                content.append(checkout);
            }
        } catch {
            content.textContent = config.error;
        }
    }

    let opening = false;
    function openCart() {
        if (drawerIsOpen() || opening) return;

        const button = document.querySelector('.wc-block-mini-cart__button:not([disabled])');
        if (!button) {
            openCheckoutCart();
            return;
        }

        opening = true;
        const deadline = Date.now() + 2500;
        const tryDrawer = () => {
            if (drawerIsOpen()) {
                opening = false;
                return;
            }
            if (Date.now() >= deadline) {
                opening = false;
                openCheckoutCart();
                return;
            }
            button.click();
            setTimeout(tryDrawer, 150);
        };
        tryDrawer();
    }

    document.addEventListener('click', event => {
        const link = event.target.closest?.('a[href]');
        if (!link || event.defaultPrevented || event.button !== 0
            || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        const url = new URL(link.href);
        if (!cartUrls.has(identify(url)) && !(
            url.origin === location.origin && url.searchParams.get('pilloway-cart') === 'open'
        )) return;

        event.preventDefault();
        openCart();
    }, true);

    document.body.addEventListener('wc-blocks_added_to_cart', openCart);

    function openFromUrl() {
        const url = new URL(location.href);
        if (url.searchParams.get('pilloway-cart') !== 'open') return;
        url.searchParams.delete('pilloway-cart');
        history.replaceState(history.state, '', url);
        openCart();
    }
    if (document.readyState === 'complete') openFromUrl();
    else window.addEventListener('load', openFromUrl, { once: true });
})();
