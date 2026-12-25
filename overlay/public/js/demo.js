// Live fee preview (display only, PHP recalculates the real amounts)
function calculateFees(usdCents, rate, platformBps, cashierBps) {
    const gross = Math.floor(usdCents * rate / 100);
    const platform = Math.floor(gross * platformBps / 10000);
    const cashier = Math.floor(gross * cashierBps / 10000);
    return { gross, platform, cashier, net: gross - platform - cashier };
}

if (typeof document !== 'undefined') {
    const form = document.querySelector('[data-fee-form]');
    if (form) {
        const input = form.querySelector('[name="usd_amount"]');
        const output = form.querySelector('[data-fee-output]');
        const d = form.dataset;
        const money = v => (v / 100).toFixed(2);
        input.addEventListener('input', () => {
            const cents = Math.round(Number(input.value) * 100);
            if (!(cents > 0)) { output.textContent = ''; return; }
            const f = calculateFees(cents, +d.rate, +d.platform, +d.cashier);
            output.textContent = `Gross ${money(f.gross)} EGP, fees ${money(f.platform + f.cashier)} EGP, to wallet ${money(f.net)} EGP`;
        });
    }

    // Stop double submission (runs after any confirm() in the form's onsubmit)
    document.addEventListener('submit', e => {
        if (e.defaultPrevented) return;
        if (e.target.dataset.sent) { e.preventDefault(); return; }
        e.target.dataset.sent = '1';
    });

    // Reload the transfer page when its status changes
    const watch = document.querySelector('[data-status-url]');
    if (watch) {
        const timer = setInterval(async () => {
            const response = await fetch(watch.dataset.statusUrl, { headers: { Accept: 'application/json' } });
            if (!response.ok) return;
            const { status } = await response.json();
            const typing = document.activeElement && document.activeElement.tagName === 'INPUT';
            if (status !== watch.dataset.status && !typing) { clearInterval(timer); location.reload(); }
        }, 5000);
    }
}
