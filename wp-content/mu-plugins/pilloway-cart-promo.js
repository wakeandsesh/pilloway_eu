(() => {
    const config = window.pillowayCartPromo;
    if (!config) return;

    const forms = '.pw-cart-coupon';
    const initialized = new WeakSet();
    let pending = false;

    function render(form, cart) {
        const summary = form.querySelector('.pw-cart-coupon-summary');
        summary.replaceChildren();
        if (cart.coupons?.length) {
            const totals = cart.totals;
            const formatter = new Intl.NumberFormat(config.locale, { style: 'currency', currency: totals.currency_code });
            const money = amount => formatter.format(Number(amount) / 10 ** totals.currency_minor_unit);
            const discount = document.createElement('p');
            discount.textContent = config.discount + ' (' + cart.coupons.map(coupon => coupon.code.toUpperCase()).join(', ') + '): −' + money(totals.total_discount);
            const total = document.createElement('strong');
            total.textContent = config.total + ': ' + money(totals.total_price);
            summary.append(discount, total);
        }
        const list = form.querySelector('.pw-cart-coupons-applied');
        list.replaceChildren(...(cart.coupons ?? []).map(({ code }) => {
            const item = document.createElement('li');
            const button = document.createElement('button');
            button.type = 'button';
            button.dataset.removeCoupon = code;
            button.textContent = config.remove + ' ' + code.toUpperCase();
            item.append(button);
            return item;
        }));
    }

    async function refresh() {
        const response = await fetch(config.api, { cache: 'no-store', credentials: 'same-origin' });
        if (!response.ok) throw new Error(config.error);
        return { cart: await response.json(), nonce: response.headers.get('Nonce') };
    }

    function initialize() {
        const added = [...document.querySelectorAll(forms)].filter(form => !initialized.has(form));
        if (!added.length) return;
        added.forEach(form => initialized.add(form));
        refresh().then(({ cart }) => added.forEach(form => render(form, cart))).catch(() => {});
    }

    async function update(form, code, remove) {
        if (!code || pending) return;
        pending = true;
        form.setAttribute('aria-busy', 'true');
        const status = form.querySelector('[role="status"]');
        try {
            const { cart, nonce } = await refresh();
            const hasCode = (cart.coupons ?? []).some(coupon => coupon.code.toLowerCase() === code.toLowerCase());
            let updated = cart;
            if (remove === hasCode) {
                const endpoint = new URL(config.api);
                const action = remove ? '/remove-coupon' : '/apply-coupon';
                if (endpoint.searchParams.has('rest_route')) {
                    endpoint.searchParams.set('rest_route', endpoint.searchParams.get('rest_route') + action);
                } else {
                    endpoint.pathname += action;
                }
                const response = await fetch(endpoint, {
                    method: 'POST', credentials: 'same-origin',
                    headers: { 'Content-Type': 'application/json', Nonce: nonce || '' },
                    body: JSON.stringify({ code }),
                });
                if (!response.ok) throw new Error(config.error);
                updated = await response.json();
                window.wp?.data?.dispatch('wc/store/cart')?.receiveCart?.(updated);
                window.jQuery?.(document.body).trigger('update_checkout');
            }
            document.querySelectorAll(forms).forEach(current => render(current, updated));
            status.textContent = remove ? config.removed : config.applied;
            form.reset();
        } catch {
            status.textContent = config.error;
        } finally {
            pending = false;
            form.removeAttribute('aria-busy');
        }
    }

    new MutationObserver(initialize).observe(document.body, { childList: true, subtree: true });
    initialize();
    document.body.addEventListener('pilloway-cart-updated', () => {
        if (!document.querySelector(forms)) return;
        refresh().then(({ cart }) => {
            if (!pending) document.querySelectorAll(forms).forEach(form => render(form, cart));
        }).catch(() => {});
    });
    document.addEventListener('submit', event => {
        if (!event.target.matches(forms)) return;
        event.preventDefault();
        update(event.target, event.target.elements.coupon_code.value.trim(), false);
    });
    document.addEventListener('click', event => {
        const button = event.target.closest('[data-remove-coupon]');
        if (button) update(button.closest(forms), button.dataset.removeCoupon, true);
    });
})();
