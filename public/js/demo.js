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
            output.innerHTML = `<div class="d-flex justify-content-between"><span>Gross</span><span>${money(f.gross)} EGP</span></div>
                <div class="d-flex justify-content-between"><span>Fees</span><span>- ${money(f.platform + f.cashier)} EGP</span></div>
                <div class="d-flex justify-content-between fw-bold fs-5 border-top pt-1"><span>She receives</span><span>${money(f.net)} EGP</span></div>`;
        });
    }

    // Ask before risky actions, then stop double submission
    document.addEventListener('submit', e => {
        const question = e.target.dataset.confirm;
        if (question && !confirm(question)) { e.preventDefault(); return; }
        if (e.target.dataset.sent) { e.preventDefault(); return; }
        e.target.dataset.sent = '1';
    });

    // Allow forms again after using the browser's back button
    window.addEventListener('pageshow', () => document.querySelectorAll('form').forEach(f => delete f.dataset.sent));

    document.querySelectorAll('[data-print]').forEach(b => b.addEventListener('click', () => window.print()));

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

// ---------- Visual extras (no effect on the money logic) ----------
if (typeof document !== 'undefined') {
    const root = document.documentElement;
    const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Light and dark mode, remembered in this browser
    const setTheme = theme => {
        root.dataset.bsTheme = theme;
        try { localStorage.setItem('theme', theme); } catch (e) { /* storage blocked */ }
    };
    document.querySelectorAll('[data-theme-toggle]').forEach(b =>
        b.addEventListener('click', () => setTheme(root.dataset.bsTheme === 'dark' ? 'light' : 'dark')));
    let themeBeforePrint;
    window.addEventListener('beforeprint', () => { themeBeforePrint = root.dataset.bsTheme; root.dataset.bsTheme = 'light'; });
    window.addEventListener('afterprint', () => { root.dataset.bsTheme = themeBeforePrint; });

    // Amount slider on the home page
    document.querySelectorAll('[data-range-for]').forEach(range => {
        const input = document.getElementById(range.dataset.rangeFor);
        const push = () => { input.value = range.value; input.dispatchEvent(new Event('input')); };
        range.addEventListener('input', push);
        input.addEventListener('input', () => { if (input.value) range.value = input.value; });
        push();
    });

    // Show or hide passwords
    document.querySelectorAll('input[type="password"]').forEach(input => {
        const group = document.createElement('div');
        group.className = 'input-group' + (input.classList.contains('mb-3') ? ' mb-3' : '');
        input.classList.remove('mb-3');
        input.before(group);
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'btn btn-outline-secondary';
        button.textContent = 'Show';
        button.addEventListener('click', () => {
            const hidden = input.type === 'password';
            input.type = hidden ? 'text' : 'password';
            button.textContent = hidden ? 'Hide' : 'Show';
        });
        group.append(input, button);
    });

    // Numbers on the stat cards count up
    if (!calm) {
        document.querySelectorAll('[data-count]').forEach(el => {
            const text = el.textContent.trim();
            const match = text.match(/^([\d,]+(\.\d+)?)(.*)$/);
            if (!match) return;
            const target = Number(match[1].replace(/,/g, ''));
            const digits = match[2] ? match[2].length - 1 : 0;
            const start = performance.now();
            const tick = now => {
                const p = Math.min((now - start) / 900, 1);
                el.textContent = p === 1 ? text
                    : (target * (1 - Math.pow(1 - p, 3))).toLocaleString('en-US', { minimumFractionDigits: digits, maximumFractionDigits: digits }) + match[3];
                if (p < 1) requestAnimationFrame(tick);
            };
            requestAnimationFrame(tick);
        });
    }

    // Interactive background: money drifting between linked points
    const canvas = document.getElementById('bg');
    if (canvas) {
        const ctx = canvas.getContext('2d');
        const symbols = ['$', 'E£', '$', '•', '•', '•'];
        const mouse = { x: -999, y: -999 };
        let width, height, dots = [], frame;

        const makeDot = (x = Math.random() * width, y = Math.random() * height) => ({
            x, y,
            vx: (Math.random() - .5) * .6,
            vy: (Math.random() - .5) * .6,
            size: 12 + Math.random() * 12,
            symbol: symbols[Math.floor(Math.random() * symbols.length)],
        });

        const resize = () => {
            const ratio = window.devicePixelRatio || 1;
            width = window.innerWidth;
            height = window.innerHeight;
            canvas.width = width * ratio;
            canvas.height = height * ratio;
            ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
            dots = Array.from({ length: Math.min(90, Math.floor(width * height / 16000)) }, () => makeDot());
            if (calm) draw();
        };

        const draw = () => {
            ctx.clearRect(0, 0, width, height);
            const color = root.dataset.bsTheme === 'dark' ? '102,211,184' : '11,107,87';
            dots.forEach((d, i) => {
                const dx = d.x - mouse.x, dy = d.y - mouse.y, gap = Math.hypot(dx, dy);
                if (gap < 130 && gap > 0) { d.x += dx / gap * 2; d.y += dy / gap * 2; }
                d.x = (d.x + d.vx + width) % width;
                d.y = (d.y + d.vy + height) % height;
                for (let j = i + 1; j < dots.length; j++) {
                    const far = Math.hypot(d.x - dots[j].x, d.y - dots[j].y);
                    if (far < 120) {
                        ctx.strokeStyle = `rgba(${color},${.16 * (1 - far / 120)})`;
                        ctx.beginPath(); ctx.moveTo(d.x, d.y); ctx.lineTo(dots[j].x, dots[j].y); ctx.stroke();
                    }
                }
                if (gap < 170) {
                    ctx.strokeStyle = `rgba(${color},${.35 * (1 - gap / 170)})`;
                    ctx.beginPath(); ctx.moveTo(d.x, d.y); ctx.lineTo(mouse.x, mouse.y); ctx.stroke();
                }
                ctx.fillStyle = `rgba(${color},.38)`;
                ctx.font = `bold ${d.size}px system-ui, sans-serif`;
                ctx.fillText(d.symbol, d.x, d.y);
            });
        };

        const loop = () => { draw(); frame = requestAnimationFrame(loop); };

        window.addEventListener('resize', resize);
        window.addEventListener('pointermove', e => { mouse.x = e.clientX; mouse.y = e.clientY; });
        document.addEventListener('pointerleave', () => { mouse.x = mouse.y = -999; });
        // A click drops a few coins
        window.addEventListener('pointerdown', e => {
            if (calm || e.target.closest('a, button, input, select, label, .card, table, nav')) return;
            for (let i = 0; i < 6; i++) dots.push(makeDot(e.clientX, e.clientY));
            dots = dots.slice(-120);
        });
        document.addEventListener('visibilitychange', () => {
            cancelAnimationFrame(frame);
            if (!document.hidden && !calm) loop();
        });

        resize();
        if (!calm) loop();
    }
}

if (typeof document !== 'undefined') {
    const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;

    // A soft light follows the pointer over lifting cards
    document.querySelectorAll('.lift').forEach(card => card.addEventListener('pointermove', e => {
        const box = card.getBoundingClientRect();
        card.style.setProperty('--mx', `${e.clientX - box.left}px`);
        card.style.setProperty('--my', `${e.clientY - box.top}px`);
    }));

    // Sections appear as you scroll to them
    const hidden = document.querySelectorAll('[data-reveal]');
    if (!calm && 'IntersectionObserver' in window) {
        const watcher = new IntersectionObserver(entries => entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('shown');
            watcher.unobserve(entry.target);
        }), { threshold: .15 });
        hidden.forEach(el => { el.classList.add('reveal'); watcher.observe(el); });
    }

    // Success messages leave on their own
    document.querySelectorAll('.alert-success').forEach(alert => setTimeout(() => {
        alert.classList.add('leaving');
        setTimeout(() => alert.remove(), 450);
    }, 5000));

    // Confetti for a completed transfer
    if (!calm && document.querySelector('[data-status="completed"]')) {
        const colors = ['#0b6b57', '#2ea88c', '#ffd45a', '#0f7f8c'];
        for (let i = 0; i < 90; i++) {
            const piece = document.createElement('span');
            piece.className = 'confetti';
            piece.style.left = `${Math.random() * 100}vw`;
            piece.style.background = colors[i % colors.length];
            piece.style.animationDuration = `${2 + Math.random() * 2}s`;
            piece.style.animationDelay = `${Math.random() * .8}s`;
            piece.addEventListener('animationend', () => piece.remove());
            document.body.append(piece);
        }
    }
}
