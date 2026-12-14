(() => {
    const settings = window.pillowayEuPhoneOptions;
    if (!settings) return;

    const { regions, flags, lang, copy } = settings;
    const states = new WeakMap();
    const names = typeof Intl.DisplayNames === 'function' ? new Intl.DisplayNames([lang], { type: 'region' }) : null;
    const ordered = Object.entries(regions).map(([region, data]) => ({
        region, code: data.code, name: names?.of(region) || data.name,
    })).sort((a, b) => a.name.localeCompare(b.name, lang));

    function internationalRegion(value) {
        const number = value.trim().replace(/[\s().\u2010-\u2015-]+/gu, '');
        if (!/^(?:\+|00)/.test(number)) return null;
        const digits = number.replace(/^(?:\+|00)/, '');
        return ordered.find(({ code }) => digits.startsWith(code))?.region ?? '';
    }

    function attach(input) {
        if (!input || states.has(input)) return;
        const quick = input.name === 'phone';
        const defaults = { uk: 'UA', ru: 'UA', en: 'GB', pl: 'PL', fr: 'FR', de: 'DE' };
        const delivery = quick ? '' : document.querySelector('#billing_country')?.value;
        const initial = regions[delivery] ? delivery : defaults[lang] || 'GB';
        const wrapper = document.createElement('div');
        wrapper.className = 'pw-phone-field';
        const picker = document.createElement('button');
        picker.type = 'button';
        picker.className = 'pw-phone-country';
        picker.setAttribute('aria-expanded', 'false');
        const flag = document.createElement('img');
        flag.alt = '';
        flag.width = 20;
        flag.height = 15;
        const neutral = document.createElement('span');
        neutral.textContent = '+';
        neutral.setAttribute('aria-hidden', 'true');
        const arrow = document.createElement('span');
        arrow.setAttribute('aria-hidden', 'true');
        arrow.textContent = '⌄';
        const select = document.createElement('input');
        select.type = 'hidden';
        select.name = quick ? 'phone_region' : 'pilloway_phone_region';
        const menu = document.createElement('div');
        menu.className = 'pw-phone-options';
        menu.hidden = true;
        menu.id = (input.id || 'pilloway-quick-phone') + '-countries';
        menu.setAttribute('role', 'group');
        menu.setAttribute('aria-label', copy.countryLabel);
        picker.setAttribute('aria-controls', menu.id);

        const hint = document.createElement('small');
        hint.className = 'pw-phone-hint';
        hint.id = (input.id || 'pilloway-quick-phone') + '-hint';
        hint.textContent = quick ? copy.quick : copy.delivery;
        input.after(hint);
        input.before(wrapper);
        picker.append(flag, neutral, arrow);
        wrapper.append(picker, input, select, menu);
        input.type = 'tel';
        input.autocomplete = 'tel';
        input.inputMode = 'tel';
        input.removeAttribute('placeholder');
        input.maxLength = 64;
        input.setAttribute('aria-describedby', [input.getAttribute('aria-describedby'), hint.id].filter(Boolean).join(' '));

        const state = { select, automatic: true, code: '', update: null };
        states.set(input, state);

        function update(region, insertCode = false) {
            const data = regions[region];
            select.value = data ? region : '';
            state.code = data ? '+' + data.code : '';
            flag.hidden = !data;
            neutral.hidden = Boolean(data);
            if (data) flag.src = flags + region.toLowerCase() + '.svg';
            const name = data ? names?.of(region) || data.name : copy.international;
            picker.setAttribute('aria-label', copy.countryLabel + ': ' + name + ' ' + state.code);
            if (insertCode && data) input.value = state.code + ' ';
        }
        state.update = update;
        update(internationalRegion(input.value) ?? initial, !input.value.trim());

        function close(restoreFocus = false) {
            menu.hidden = true;
            picker.setAttribute('aria-expanded', 'false');
            if (restoreFocus) picker.focus();
        }

        picker.addEventListener('click', () => {
            if (!menu.hidden) {
                close();
                return;
            }
            if (!menu.childElementCount) {
                ordered.forEach(({ region, code, name }) => {
                    const option = document.createElement('button');
                    option.type = 'button';
                    option.dataset.region = region;
                    option.setAttribute('aria-label', name + ' +' + code);
                    const icon = document.createElement('img');
                    icon.alt = '';
                    icon.src = flags + region.toLowerCase() + '.svg';
                    option.append(icon, document.createTextNode('+' + code));
                    option.addEventListener('click', () => {
                        state.automatic = false;
                        const current = input.value.trim();
                        const previous = state.code;
                        const national = previous && current.startsWith(previous)
                            ? current.slice(previous.length).trimStart()
                            : (/^(?:\+|00)/.test(current) ? '' : current);
                        update(region, true);
                        input.value += national;
                        input.setCustomValidity('');
                        close();
                        input.focus();
                    });
                    menu.append(option);
                });
            }
            for (const option of menu.children) {
                option.setAttribute('aria-pressed', String(option.dataset.region === select.value));
            }
            menu.hidden = false;
            picker.setAttribute('aria-expanded', 'true');
            (menu.querySelector('[aria-pressed="true"]') || menu.firstElementChild)?.focus();
        });

        wrapper.addEventListener('keydown', event => {
            if (menu.hidden) return;
            if (event.key === 'Escape') {
                event.preventDefault();
                event.stopPropagation();
                close(true);
            }
            if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                event.preventDefault();
                const current = document.activeElement;
                (event.key === 'ArrowDown' ? current.nextElementSibling : current.previousElementSibling)?.focus();
            }
        });
        wrapper.addEventListener('focusout', event => {
            if (!wrapper.contains(event.relatedTarget)) close();
        });
        input.addEventListener('input', () => {
            input.setCustomValidity('');
            const region = internationalRegion(input.value);
            if (region !== null) update(region);
        });
    }

    document.addEventListener('change', event => {
        if (!event.target.matches?.('#billing_country')) return;
        const input = document.getElementById('billing_phone');
        const state = states.get(input);
        if (state?.automatic && regions[event.target.value] && (!input.value.trim() || input.value.trim() === state.code)) {
            state.update(event.target.value, true);
        }
    });

    document.addEventListener('submit', event => {
        const input = event.target.querySelector?.('#billing_phone, #pilloway-qc-phone');
        const state = states.get(input);
        if (!state) return;
        const raw = input.value.trim();
        const compact = raw.replace(/[\s().\u2010-\u2015-]+/gu, '');
        const international = /^(?:\+|00)/.test(compact);
        const digits = compact.replace(/^(?:\+|00)/, '');
        const valid = /^\d{4,15}$/.test(digits) && (international || state.select.value);
        input.setCustomValidity(!raw || valid ? '' : copy.error);
        if (!input.reportValidity()) {
            event.preventDefault();
            event.stopImmediatePropagation();
        }
    }, true);

    window.pillowayEuPhone = { attach };
    attach(document.getElementById('billing_phone'));
})();
