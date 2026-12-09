(() => {
    const root = document.querySelector('.kw');
    if (!root) return;
    const detail = root.querySelector('.kw-detail');
    const money = new Intl.NumberFormat('id-ID', {style:'currency',currency:'IDR', minimumFractionDigits:0});
    let loading;
    let queueRequest;
    let activeUrl;
    let approved = false;

    function calculate() {
        const form = detail.querySelector('[data-bill]');
        if (!form?.elements.dibayar) return;
        let total = 0;
        form.querySelectorAll('[data-unit],[data-price]').forEach(field => {
            const subtotal = Number(field.value) * Number(field.dataset.unit ?? 1);
            field.closest('tr').querySelector('[data-sub]').textContent = money.format(subtotal);
            if (field.dataset.obat) {
                detail.querySelectorAll('[data-rx]').forEach(cell => {
                    if (cell.dataset.rx === field.dataset.obat) cell.textContent = field.value;
                });
            }
            total += subtotal;
        });
        total = Math.round(total * 100) / 100;
        detail.querySelectorAll('[data-total]').forEach(el => el.textContent = money.format(total));
        const paid = form.elements.dibayar;
        const cash = form.elements.metode.value === 'Tunai';
        paid.readOnly = !cash;
        if (!cash) paid.value = total;
        paid.min = total;
        form.querySelector('[data-change-row]').hidden = !cash;
        form.querySelector('[data-change]').textContent = money.format(Math.max(0, Number(paid.value) - total));
    }

    async function select(url) {
        loading?.abort();
        loading = new AbortController();
        activeUrl = new URL(url, location.href).href;
        approved = false;
        detail.setAttribute('aria-busy','true');
        detail.replaceChildren();
        root.querySelectorAll('[data-patient]').forEach(a => a.setAttribute('aria-current', String(a.href === activeUrl)));
        try {
            const response = await fetch(url, {signal:loading.signal, headers:{'X-Requested-With':'XMLHttpRequest'}});
            if (!response.ok || response.redirected) throw new Error();
            detail.innerHTML = await response.text();
            calculate();
        } catch (error) {
            if (error.name === 'AbortError') return;
            detail.textContent = 'Detail belum dapat dimuat. Pilih kembali pasien untuk mencoba lagi.';
        }
        detail.removeAttribute('aria-busy');
    }

    async function refresh(pageUrl) {
        const btn = root.querySelector('[data-refresh]');
        if (!btn || (queueRequest && !pageUrl)) return;
        queueRequest?.abort();
        const request = new AbortController();
        queueRequest = request;
        btn.disabled = true;
        try {
            const response = await fetch(pageUrl ?? location.href, {signal: request.signal});
            if (!response.ok || response.redirected) throw new Error();
            const page = new DOMParser().parseFromString(await response.text(), 'text/html');
            if (request.signal.aborted) return;
            if (!page.querySelector('.kw-patients')) throw new Error();
            const before = root.querySelector('[data-patient][aria-current=true]');
            const next = [...page.querySelectorAll('[data-patient]')].find(link => link.href === activeUrl);
            const statusChanged = !pageUrl && before && before.dataset.state !== next?.dataset.state;
            for (const selector of ['.page-overview dl','.kw-queue .kw-title h2','.kw-patients','.kw-pager']) {
                document.querySelector(selector).replaceWith(page.querySelector(selector));
            }
            root.querySelectorAll('[data-patient]').forEach(a => a.setAttribute('aria-current', String(a.href === activeUrl)));
            if (pageUrl) history.replaceState(history.state, '', pageUrl);
            if (statusChanged && before.href === activeUrl) select(activeUrl);
        } catch (error) {
            if (error.name === 'AbortError') return;
            if (pageUrl) root.querySelector('.kw-page-message').textContent = 'Halaman antrean gagal dimuat. Silakan coba lagi.';
            btn.title = 'Gagal menyegarkan. Klik untuk mencoba lagi.';
        } finally {
            if (queueRequest === request) {
                queueRequest = null;
                btn.disabled = false;
            }
        }
    }

    root.addEventListener('click', event => {
        const pageLink = event.target.closest('.kw-pager a');
        if (pageLink && !event.ctrlKey && !event.metaKey && !event.shiftKey && !event.altKey) {
            event.preventDefault();
            root.querySelector('.kw-page-message').textContent = '';
            refresh(pageLink.href);
            return;
        }
        const link = event.target.closest('[data-patient]');
        if (link && !event.ctrlKey && !event.metaKey && !matchMedia('(max-width:760px)').matches) {
            event.preventDefault();
            select(link.href);
        }
        if (event.target.closest('[data-refresh]')) refresh();
        const tab = event.target.closest('[data-tab]');
        if (tab) {
            detail.querySelectorAll('[data-pane]').forEach(el => el.hidden = el.dataset.pane !== tab.dataset.tab);
            detail.querySelectorAll('.kw-tabs button').forEach(el => el.setAttribute('aria-pressed', String(el.dataset.tab === tab.dataset.tab)));
        }
        const opener = event.target.closest('[data-dialog]');
        if (opener) document.getElementById(opener.dataset.dialog).showModal();
        if (event.target.closest('[data-confirm]')) {
            document.getElementById('kw-confirm').close();
            approved = true;
            detail.querySelector('[data-bill]').requestSubmit();
        }
        if (event.target.closest('[data-print]')) {
            document.querySelector('.kw-print-copy')?.remove();
            const copy = detail.querySelector('.kw-receipt').cloneNode(true);
            copy.classList.add('kw-print-copy');
            document.body.append(copy);
            window.print();
            copy.remove();
        }
    });
    root.addEventListener('submit', event => {
        if (!event.target.matches('[data-bill]')) return;
        if (!approved) {
            event.preventDefault();
            document.getElementById('kw-confirm').showModal();
        } else {
            event.target.querySelector('.kw-primary').disabled = true;
        }
    });
    root.addEventListener('input', calculate);
    root.addEventListener('change', calculate);
    if (root.dataset.selected) {
        select(root.dataset.selected);
    } else if (root.querySelector('[data-patient]') && !matchMedia('(max-width:760px)').matches) {
        select(root.querySelector('[data-patient]').href);
    } else {
        calculate();
    }
    if (root.hasAttribute('data-workspace')) {
        window.setInterval(() => {
            if (!document.hidden && !root.querySelector('dialog[open]')) refresh();
        }, 30000);
    }
})();
