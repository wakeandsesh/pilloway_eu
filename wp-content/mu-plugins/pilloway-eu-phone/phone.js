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
        const initialCountry = quick ? '' : document.querySelector('#billing_country')?.value;
        const wrapper = document.createElement('div');
        wrapper.className = 'pw-phone-field';
        const picker = document.createElement('div');
        picker.className = 'pw-phone-country';
        const flag = document.createElement('img');
        flag.alt = '';
        flag.width = 20;
        flag.height = 15;
        const code = document.createElement('span');
        code.setAttribute('aria-hidden', 'true');
        const arrow = document.createElement('span');
        arrow.setAttribute('aria-hidden', 'true');
        arrow.textContent = '⌄';
        const select = document.createElement('select');
        select.name = quick ? 'phone_region' : 'pilloway_phone_region';
        select.setAttribute('aria-label', copy.countryLabel);
        select.add(new Option(copy.international, ''));
        ordered.forEach(({ region, code, name }) => select.add(new Option(name + ' (+' + code + ')', region)));

        const hint = document.createElement('small');
        hint.className = 'pw-phone-hint';
        hint.id = (input.id || 'pilloway-quick-phone') + '-hint';
        hint.textContent = quick ? copy.quick : copy.delivery;
        input.after(hint);
        input.before(wrapper);
        picker.append(flag, code, arrow, select);
        wrapper.append(picker, input);
        input.type = 'tel';
        input.autocomplete = 'tel';
        input.inputMode = 'tel';
        input.removeAttribute('maxlength');
        input.maxLength = 64;
        input.setAttribute('aria-describedby', [input.getAttribute('aria-describedby'), hint.id].filter(Boolean).join(' '));

        const state = { select, automatic: true, update: null };
        states.set(input, state);

        function update(region) {
            const data = regions[region];
            select.value = data ? region : '';
            code.textContent = data ? '+' + data.code : '+…';
            flag.hidden = !data;
            if (data) flag.src = flags + region.toLowerCase() + '.svg';
            picker.title = select.selectedOptions[0].text;
        }
        state.update = update;
        update(internationalRegion(input.value) ?? initialCountry);

        select.addEventListener('change', () => {
            state.automatic = false;
            update(select.value);
            input.setCustomValidity('');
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
        if (state?.automatic && !input.value.trim()) state.update(event.target.value);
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
