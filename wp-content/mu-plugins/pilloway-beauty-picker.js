(() => {
    const root = document.querySelector('.pilloway-bb');
    if (!root) return;
    const config = JSON.parse(root.querySelector('.bb-data').textContent);
    const money = new Intl.NumberFormat(config.locale, { style: 'currency', currency: config.currency, minimumFractionDigits: config.decimals, maximumFractionDigits: config.decimals });
    const copy = document.querySelector('[data-bb-copy]');
    if (copy && navigator.clipboard) {
        copy.disabled = false;
        copy.addEventListener('click', async () => {
            const message = document.querySelector('.bb-copy-status');
            try {
                await navigator.clipboard.writeText(config.coupon);
                message.textContent = message.dataset.success;
            } catch {
                message.textContent = config.coupon;
            }
        });
    }
    let nonce = config.nonce;

    const sticky = root.querySelector('.bb-sticky');
    const heroLink = root.querySelector('.bb-hero-actions .bb-button');
    if (sticky && heroLink) {
        const updateSticky = () => { sticky.hidden = heroLink.getBoundingClientRect().bottom >= 0; };
        let stickyFrame;
        window.addEventListener('scroll', () => {
            if (stickyFrame) return;
            stickyFrame = requestAnimationFrame(() => {
                stickyFrame = 0;
                updateSticky();
            });
        }, { passive: true });
        new ResizeObserver(updateSticky).observe(heroLink);
        updateSticky();
    }

    const list = { item_list_id: 'beauty_balance', item_list_name: 'Beauty Balance®' };
    function track(event, items, extra = {}) {
        const tracker = window[config.tracker];
        if (typeof tracker !== 'function' || !document.cookie.split(';').some(cookie => cookie.trim() === 'pilloway_consent=all')) return false;
        try { tracker('event', event, { ...list, ...extra, items: items.map(item => ({
            item_id: String(item.id),
            item_name: item.name,
            item_variant: item.color,
            price: item.price,
            quantity: extra.quantity || 1,
        })) }); return true; } catch { /* Tracking must not interrupt shopping. */ }
    }

    const reviews = root.querySelector('.bb-reviews');
    if (reviews) {
        for (const button of root.querySelectorAll('[data-review-step]')) {
            button.addEventListener('click', () => {
                const card = reviews.firstElementChild;
                const gap = parseFloat(getComputedStyle(reviews).columnGap) || 0;
                reviews.scrollBy({
                    left: Number(button.dataset.reviewStep) * (card.getBoundingClientRect().width + gap),
                    behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth',
                });
            });
        }
    }

    const catalogSection = root.querySelector('#choose-pillow');
    if (catalogSection) {
        let visible = false;
        let reported = false;
        const reportList = () => {
            if (!visible || reported) return;
            const items = Object.values(config.catalog).flat().filter(item => item.available);
            reported = items.length > 0 && track('view_item_list', items, { currency: config.currency });
        };
        new IntersectionObserver(entries => {
            visible = entries.some(entry => entry.isIntersecting);
            reportList();
        }).observe(catalogSection);
        window.addEventListener('pilloway:consent', reportList);
    }

    for (const card of root.querySelectorAll('.bb-material-row')) {
        const items = config.catalog[card.dataset.material] ?? [];
        let selected = items[Number(card.dataset.selected)];
        if (!selected) continue;
        let quantity = 1, busy = false, pending = false, revision = 0;
        let photo = card.querySelector('.bb-card-photo');
        const media = photo?.parentElement;
        const photoStatus = card.querySelector('.bb-photo-status');
        const status = card.querySelector('.bb-status');
        const options = [...card.querySelectorAll('a[data-choice-index]')];

        const buy = [...card.querySelectorAll('[data-buy]')];
        let renderedProduct;

        function render() {
            card.dataset.productId = String(selected.id);
            card.dataset.variationId = String(selected.variationId || 0);
            card.dataset.sku = selected.sku || '';
            const price = card.querySelector('.bb-card-price');
            if (price && renderedProduct !== selected) {
                const amount = document.createElement('strong');
                amount.textContent = money.format(selected.price);
                price.replaceChildren(amount);
                if (selected.promoPrice != null) {
                    const promo = document.createElement('small');
                    promo.className = 'bb-card-promo';
                    const value = document.createElement('span'); value.className = 'bb-card-promo-price'; value.textContent = money.format(selected.promoPrice);
                    const label = document.createElement('span'); label.className = 'bb-promo-label'; label.textContent = config.promoLabel;
                    const coupon = document.createElement('span'); coupon.className = 'bb-coupon-badge'; coupon.textContent = config.coupon;
                    promo.append(value, label, coupon);
                    price.append(promo);
                }
                renderedProduct = selected;
            }
            card.querySelector('.bb-details').href = selected.url;
            for (const button of buy) button.disabled = busy || pending || !selected.available;
            for (const option of options) {
                const current = items[Number(option.dataset.choiceIndex)] === selected;
                option.setAttribute('aria-current', String(current));
            }
        }

        for (const option of options) option.addEventListener('click', async event => {
            if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            if (busy) return;
            const item = items[Number(option.dataset.choiceIndex)];
            const token = ++revision;
            pending = item !== selected;
            for (const link of options) link.classList.toggle('bb-color-pending', pending && link === option);
            if (photoStatus) photoStatus.textContent = '';
            media?.setAttribute('aria-busy', String(pending));
            render();
            if (!pending) return;
            const indicator = setTimeout(() => {
                if (token === revision && photoStatus) photoStatus.textContent = config.photoLoading;
            }, 200);
            let timeout;
            try {
                if (!item.image || !photo) throw new Error('photo');
                const next = new Image(320, 320);
                next.className = photo.className;
                next.alt = item.name;
                next.sizes = photo.sizes;
                if (item.srcset) next.srcset = item.srcset;
                next.src = item.image;
                await Promise.race([next.decode(), new Promise((_, reject) => {
                    timeout = setTimeout(reject, 12000);
                })]);
                if (token !== revision) return;
                photo.replaceWith(next);
                photo = next;
                selected = item;
                quantity = Math.min(quantity, item.maxQuantity || 1);
                status.textContent = '';
                track('select_item', [item]);
                if (photoStatus) photoStatus.textContent = '';
            } catch {
                if (token === revision) {
                    const message = photoStatus || status;
                    const retry = document.createElement('button');
                    retry.type = 'button';
                    retry.className = 'bb-photo-retry';
                    retry.textContent = config.photoError;
                    retry.addEventListener('click', () => option.click(), { once: true });
                    message.replaceChildren(retry);
                }
            } finally {
                clearTimeout(indicator);
                clearTimeout(timeout);
                if (token === revision) {
                    pending = false;
                    for (const link of options) link.classList.remove('bb-color-pending');
                    media?.setAttribute('aria-busy', 'false');
                    render();
                }
            }
        });

        render();
    for (const button of buy) button.addEventListener('click', async () => {
        if (busy || pending || !selected.available) return;
        if (config.preview) {
            status.textContent = config.preview[button.dataset.buy].replace('{quantity}', quantity).replace('{color}', selected.color);
            return;
        }
        busy = true;
        render();
        status.textContent = config.busy;
        try {
            const controller = new AbortController();
            const requestTimeout = setTimeout(() => controller.abort(), 15000);
            let response;
            try { response = await fetch(config.endpoint, {
                signal: controller.signal,
                method: 'POST', credentials: 'same-origin',
                headers: { 'Content-Type': 'application/json', Nonce: nonce },
                body: JSON.stringify({
                    id: selected.variationId || selected.id, quantity,
                    variation: Object.entries(selected.attributes).map(([attribute, value]) => ({ attribute, value })),
                }),
            });
            } finally { clearTimeout(requestTimeout); }
            nonce = response.headers.get('Nonce') || nonce;
            if (!response.ok) throw new Error('cart');
            const cart = await response.json();
            const store = window.wp?.data?.dispatch('wc/store/cart');
            if (store?.receiveCart) store.receiveCart(cart);
            document.body.dispatchEvent(new CustomEvent('wc-blocks_added_to_cart', { bubbles: true }));
            status.textContent = config.added;
            const toggle = document.querySelector('.wc-block-mini-cart__button');
            if (toggle) toggle.click();
            if (button.dataset.buy === 'quick') {
                const deadline = Date.now() + 5000;
                const openQuick = () => {
                    const drawer = document.querySelector('.wc-block-mini-cart__drawer');
                    const quick = drawer?.querySelector('.pilloway-qc-open[type="button"]');
                    if (quick?.getClientRects().length && !drawer.classList.contains('pilloway-cart-updating')) {
                        quick.click();
                        return;
                    }
                    if (Date.now() < deadline) setTimeout(openQuick, 75);
                };
                setTimeout(openQuick, 75);
            }
        } catch {
            status.textContent = config.error;
        } finally {
            busy = false;
            render();
        }
    });
    }
})();

// Keep the review viewport aligned with its current card.
document.querySelectorAll('.pilloway-bb .bb-reviews').forEach(list => {
    const cards = [...list.children];
    if (!cards.length) return;
    const dots = document.createElement('div');
    dots.className = 'bb-review-dots';
    const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
    cards.forEach((card, index) => {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.setAttribute('aria-label', (document.documentElement.lang.startsWith('ru') ? 'Отзыв ' : 'Відгук ') + (index + 1));
        dot.addEventListener('click', () => list.scrollTo({
            left: card.offsetLeft - cards[0].offsetLeft,
            behavior: reducedMotion.matches ? 'instant' : 'smooth',
        }));
        dots.append(dot);
    });
    list.parentElement.append(dots);
    let frame = 0;
    const size = () => {
        frame = 0;
        const step = cards[1] ? cards[1].offsetLeft - cards[0].offsetLeft : list.clientWidth;
        const index = Math.max(0, Math.min(cards.length - 1, Math.round(list.scrollLeft / Math.max(1, step))));
        const height = innerWidth < 760 ? Math.ceil(cards[index].getBoundingClientRect().height) + 'px' : 'auto';
        if (list.style.height !== height) list.style.height = height;
        [...dots.children].forEach((dot, position) => dot.setAttribute('aria-current', String(position === index)));
    };
    const schedule = () => {
        if (!frame) frame = requestAnimationFrame(size);
    };
    list.addEventListener('scroll', schedule, { passive: true });
    const observer = new ResizeObserver(schedule);
    cards.forEach(card => observer.observe(card));
    window.addEventListener('resize', schedule, { passive: true });
    schedule();
});
