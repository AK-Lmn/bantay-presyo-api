<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bantay Presyo API</title>
    <link rel="icon" href="/favicon.ico" sizes="48x48">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml" sizes="any">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg: #0f1115;
            --surface: #161920;
            --surface-hover: #1b1f28;
            --border: rgba(244, 246, 250, 0.1);
            --text: #f4f6fa;
            --muted: #9aa3b2;
            --accent: #3b82f6;
            --good: #34d399;
            --warn: #fbbf24;
            --bad: #f87171;
            --ease: cubic-bezier(0.16, 1, 0.3, 1);
        }
        body {
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible, tr:focus-visible {
            outline: 2px solid var(--accent);
            outline-offset: 2px;
        }
        #fetch-bar {
            position: fixed;
            top: 0;
            left: 0;
            height: 2px;
            width: 0%;
            background: var(--accent);
            transition: width 350ms var(--ease), opacity 250ms ease;
            z-index: 50;
        }
        header {
            max-width: 960px;
            width: 100%;
            margin: 0 auto;
            padding: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border);
        }
        .brand { display: inline-flex; align-items: center; gap: 10px; font-weight: 600; font-size: 16px; letter-spacing: -0.01em; color: var(--text); text-decoration: none; }
        nav { display: flex; gap: 24px; align-items: center; }
        nav a { color: var(--muted); text-decoration: none; font-size: 14px; transition: color 150ms ease; }
        nav a:hover { color: var(--text); }
        main {
            max-width: 960px;
            width: 100%;
            margin: 0 auto;
            padding: 56px 24px;
            flex: 1;
        }
        @keyframes enter {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .anim {
            opacity: 0;
            animation: enter 480ms var(--ease) forwards;
        }
        .d1 { animation-delay: 40ms; }
        .d2 { animation-delay: 100ms; }
        .d3 { animation-delay: 160ms; }
        .d4 { animation-delay: 220ms; }
        .status-line {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 16px;
        }
        .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--good);
        }
        h1 {
            font-size: clamp(32px, 5vw, 48px);
            font-weight: 600;
            letter-spacing: -0.025em;
            line-height: 1.1;
            max-width: 680px;
        }
        .lead {
            margin-top: 16px;
            font-size: 18px;
            color: var(--muted);
            max-width: 600px;
        }
        .actions {
            margin-top: 28px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }
        .btn-primary {
            background: var(--text);
            color: var(--bg);
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            transition: opacity 150ms ease, transform 120ms ease;
        }
        .btn-primary:hover { opacity: 0.9; }
        .btn-primary:active { transform: scale(0.98); }
        .btn-secondary {
            background: var(--surface);
            color: var(--text);
            border: 1px solid var(--border);
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            transition: border-color 150ms ease, background-color 150ms ease, transform 120ms ease;
        }
        .btn-secondary:hover { border-color: rgba(244, 246, 250, 0.25); background: var(--surface-hover); }
        .btn-secondary:active { transform: scale(0.98); }
        .stats {
            margin-top: 40px;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }
        .stat {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 16px 20px;
        }
        .stat-label { font-size: 13px; color: var(--muted); }
        .stat-val {
            margin-top: 4px;
            font-size: 24px;
            font-weight: 600;
            font-variant-numeric: tabular-nums;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        }
        .panel {
            margin-top: 24px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }
        .panel-toolbar {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }
        .panel-title {
            font-size: 14px;
            font-weight: 500;
            color: var(--text);
        }
        .controls {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        input, select {
            background: var(--bg);
            color: var(--text);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 13px;
            transition: border-color 150ms ease;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        th {
            text-align: left;
            padding: 12px 20px;
            font-weight: 500;
            font-size: 12px;
            color: var(--muted);
            border-bottom: 1px solid var(--border);
        }
        tbody tr.data-row {
            cursor: pointer;
            transition: background-color 150ms ease;
            opacity: 0;
            animation: enter 360ms var(--ease) forwards;
        }
        tbody tr.data-row:hover { background: var(--surface-hover); }
        tbody tr.detail-row td {
            background: var(--bg);
            padding: 12px 20px;
            font-size: 13px;
            color: var(--muted);
            border-bottom: 1px solid var(--border);
        }
        .detail-links { display: flex; gap: 16px; flex-wrap: wrap; margin-top: 6px; }
        .detail-links a { color: var(--accent); text-decoration: none; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 12px; }
        .detail-links a:hover { text-decoration: underline; }
        td {
            padding: 14px 20px;
            border-bottom: 1px solid var(--border);
        }
        tr:last-child td { border-bottom: none; }
        .num {
            text-align: right;
            font-variant-numeric: tabular-nums;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        }
        .muted { color: var(--muted); }
        .good { color: var(--good); }
        .warn { color: var(--warn); }
        .bad { color: var(--bad); }
        .empty {
            padding: 32px 20px;
            text-align: center;
            color: var(--muted);
            font-size: 14px;
        }
        footer {
            max-width: 960px;
            width: 100%;
            margin: 0 auto;
            padding: 24px;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            color: var(--muted);
            font-size: 13px;
            gap: 16px;
            flex-wrap: wrap;
        }
        footer a { color: var(--muted); text-decoration: none; transition: color 150ms ease; }
        footer a:hover { color: var(--text); }
        @media (max-width: 640px) {
            header { gap: 12px; }
            nav { gap: 14px; }
            .stats { grid-template-columns: 1fr; }
            .hide-sm { display: none; }
            th, td { padding: 12px 14px; }
        }
        @media (prefers-reduced-motion: reduce) {
            .anim, tbody tr.data-row { animation: none; opacity: 1; }
            #fetch-bar, .btn-primary, .btn-secondary, tbody tr.data-row { transition: none; }
        }
    </style>
</head>
<body>
    <div id="fetch-bar" aria-hidden="true"></div>
    <header>
        <a href="/" class="brand"><img src="/favicon.svg" alt="" width="28" height="28">Bantay Presyo</a>
        <nav>
            <a href="/docs">Docs</a>
            <a href="/docs.openapi">OpenAPI</a>
            <a href="https://github.com/AK-Lmn/bantay-presyo-api" target="_blank" rel="noopener">GitHub</a>
        </nav>
    </header>
    <main>
        <div class="status-line anim d1">
            <span class="dot" aria-hidden="true"></span>
            <span>Live Market Data</span>
        </div>
        <h1 class="anim d1">Philippine market price monitor against DTI SRP</h1>
        <p class="lead anim d2">REST API for recording public market prices, tracking daily trends, and comparing crowd-sourced reports against official DTI suggested retail prices.</p>
        <div class="actions anim d3">
            <button type="button" class="btn-primary" id="open-report-btn">Report a Price</button>
            <a href="/docs" class="btn-secondary">Read API Docs</a>
            <a href="/api/v1/commodities" class="btn-secondary">JSON Endpoint</a>
        </div>

        <section class="stats anim d4" aria-label="Summary metrics">
            <div class="stat">
                <div class="stat-label">Tracked Goods</div>
                <div class="stat-val" id="stat-goods">{{ $stats['commodities_count'] ?? 0 }}</div>
            </div>
            <div class="stat">
                <div class="stat-label">Public Markets</div>
                <div class="stat-val" id="stat-markets">{{ $stats['markets_count'] ?? 0 }}</div>
            </div>
            <div class="stat">
                <div class="stat-label">Flagged (&gt;30% SRP)</div>
                <div class="stat-val" id="stat-flagged">{{ $stats['flagged_count'] ?? 0 }}</div>
            </div>
        </section>

        <section class="panel anim d4" aria-label="Live market price comparison">
            <div class="panel-toolbar">
                <span class="panel-title">Live Market Prices vs DTI SRP (7-day avg)</span>
                <div class="controls">
                    <input id="search" type="search" placeholder="Search commodity" aria-label="Search commodity">
                    <select id="category" aria-label="Filter by category">
                        <option value="">All categories</option>
                    </select>
                </div>
            </div>
            <div id="table-wrap">
                <div class="empty">Loading market data...</div>
            </div>
        </section>
    </main>
    <footer>
        <span>Bantay Presyo API · Built by <a href="https://aklmn.me" target="_blank" rel="noopener">aklmn</a></span>
        <a href="/up">Health: /up</a>
    </footer>

    <dialog id="report-modal" style="margin:auto;background:var(--surface);color:var(--text);border:1px solid var(--border);border-radius:12px;padding:24px;max-width:420px;width:90%;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
            <strong style="font-size:16px;">Report a Market Price</strong>
            <button type="button" id="close-report-btn" style="background:none;border:none;color:var(--muted);cursor:pointer;font-size:18px;" aria-label="Close">×</button>
        </div>
        <form id="report-form" style="display:flex;flex-direction:column;gap:12px;">
            <div id="auth-fields" style="display:flex;flex-direction:column;gap:10px;padding-bottom:12px;border-bottom:1px solid var(--border);">
                <input id="auth-email" type="email" placeholder="Email (verified account)" required>
                <input id="auth-password" type="password" placeholder="Password" required>
            </div>
            <select id="rep-commodity" required><option value="">Select commodity</option></select>
            <select id="rep-market" required><option value="">Select market</option></select>
            <input id="rep-price" type="number" step="0.01" min="0.01" placeholder="Price (PHP)" required>
            <div id="rep-status" style="font-size:13px;color:var(--muted);min-height:18px;"></div>
            <button type="submit" class="btn-primary" style="border:none;cursor:pointer;">Submit Report</button>
        </form>
    </dialog>

    <script>
        (async function () {
            const bar = document.getElementById('fetch-bar');
            const wrap = document.getElementById('table-wrap');
            const searchEl = document.getElementById('search');
            const catEl = document.getElementById('category');
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            let rows = [];
            let expandedId = null;
            let hasAnimated = false;

            function fmtPeso(val) {
                return val === null || val === undefined ? '—' : '₱' + Number(val).toFixed(2);
            }

            function tweenNumbers() {
                if (reduceMotion || hasAnimated) return;
                hasAnimated = true;
                const els = wrap.querySelectorAll('[data-val]');
                const duration = 420;
                const start = performance.now();
                function tick(now) {
                    const p = Math.min((now - start) / duration, 1);
                    const ease = 1 - Math.pow(1 - p, 3);
                    els.forEach(el => {
                        const target = parseFloat(el.dataset.val);
                        if (!isNaN(target)) {
                            el.textContent = '₱' + (target * ease).toFixed(2);
                        }
                    });
                    if (p < 1) requestAnimationFrame(tick);
                }
                requestAnimationFrame(tick);
            }

            function render() {
                const q = searchEl.value.trim().toLowerCase();
                const cat = catEl.value;
                const filtered = rows.filter(r =>
                    (!q || r.name.toLowerCase().includes(q)) &&
                    (!cat || r.category === cat)
                );

                if (!filtered.length) {
                    wrap.innerHTML = '<div class="empty">No matching commodities found.</div>';
                    return;
                }

                wrap.innerHTML = `
                    <table>
                        <thead>
                            <tr>
                                <th>Commodity</th>
                                <th class="hide-sm">Category</th>
                                <th class="num">DTI SRP</th>
                                <th class="num">Market Avg</th>
                                <th class="num">Diff</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${filtered.map((r, i) => {
                                const diff = r.percent_difference;
                                let diffText = '—';
                                let diffClass = 'muted';
                                if (diff !== null && diff !== undefined) {
                                    const sign = diff > 0 ? '+' : '';
                                    diffText = sign + Number(diff).toFixed(1) + '%';
                                    diffClass = diff > 30 ? 'bad' : diff > 0 ? 'warn' : 'good';
                                }
                                const delay = hasAnimated ? 0 : Math.min(i * 35, 280);
                                const isOpen = expandedId === r.id;
                                return `
                                    <tr class="data-row" tabindex="0" data-id="${r.id}" style="animation-delay:${delay}ms" aria-expanded="${isOpen}">
                                        <td>${r.name} <span class="muted">(${r.unit})</span></td>
                                        <td class="hide-sm muted">${r.category}</td>
                                        <td class="num muted" ${r.srp !== null ? `data-val="${r.srp}"` : ''}>${fmtPeso(r.srp)}</td>
                                        <td class="num" ${r.average_price !== null ? `data-val="${r.average_price}"` : ''}>${fmtPeso(r.average_price)}</td>
                                        <td class="num ${diffClass}">${diffText}</td>
                                    </tr>
                                    ${isOpen ? `
                                        <tr class="detail-row">
                                            <td colspan="5">
                                                <div>Reports (7d): ${r.report_count ?? 0} · Diff: ${r.difference !== null ? fmtPeso(r.difference) : '—'} · <span id="trend-${r.id}">Loading trend...</span></div>
                                                <div class="detail-links">
                                                    <a href="/api/v1/commodities/${r.id}/compare" target="_blank" rel="noopener">GET /compare</a>
                                                    <a href="/api/v1/commodities/${r.id}/trend" target="_blank" rel="noopener">GET /trend</a>
                                                    <a href="/api/v1/price-reports?commodity_id=${r.id}" target="_blank" rel="noopener">GET /price-reports</a>
                                                </div>
                                            </td>
                                        </tr>
                                    ` : ''}
                                `;
                            }).join('')}
                        </tbody>
                    </table>
                `;

                wrap.querySelectorAll('tr.data-row').forEach(tr => {
                    const toggle = async () => {
                        const id = Number(tr.dataset.id);
                        expandedId = expandedId === id ? null : id;
                        render();
                        if (expandedId === id) {
                            const el = document.getElementById(`trend-${id}`);
                            if (el) {
                                try {
                                    const tRes = await fetch(`/api/v1/commodities/${id}/trend`);
                                    const tJson = await tRes.json();
                                    const pts = tJson.data || [];
                                    if (!pts.length) {
                                        el.textContent = 'No trend points';
                                    } else {
                                        const min = Math.min(...pts.map(p => Number(p.min)));
                                        const max = Math.max(...pts.map(p => Number(p.max)));
                                        el.textContent = `Range: ${fmtPeso(min)} – ${fmtPeso(max)}`;
                                    }
                                } catch {
                                    el.textContent = 'Trend unavailable';
                                }
                            }
                        }
                    };
                    tr.addEventListener('click', toggle);
                    tr.addEventListener('keydown', e => {
                        if (e.key === 'Enter' || e.key === ' ') {
                            e.preventDefault();
                            toggle();
                        }
                    });
                });

                tweenNumbers();
            }

            try {
                bar.style.width = '40%';
                const [cRes, mRes] = await Promise.all([
                    fetch('/api/v1/commodities?per_page=50'),
                    fetch('/api/v1/markets?per_page=50')
                ]);
                const cJson = await cRes.json();
                const mJson = await mRes.json();
                const commodities = cJson.data || [];
                const markets = mJson.data || [];
                bar.style.width = '75%';

                document.getElementById('stat-goods').textContent = commodities.length;
                document.getElementById('stat-markets').textContent = markets.length;

                const categories = [...new Set(commodities.map(c => c.category))].sort();
                categories.forEach(c => {
                    const opt = document.createElement('option');
                    opt.value = c;
                    opt.textContent = c;
                    catEl.appendChild(opt);
                });

                rows = await Promise.all(commodities.map(async c => {
                    try {
                        const cmp = await fetch(`/api/v1/commodities/${c.id}/compare`);
                        const cmpJson = await cmp.json();
                        const d = cmpJson.data || {};
                        return {
                            ...c,
                            srp: d.srp?.price ?? null,
                            average_price: d.average_price ?? null,
                            difference: d.difference ?? null,
                            percent_difference: d.percent_difference ?? null,
                            report_count: d.report_count ?? 0,
                        };
                    } catch {
                        return { ...c, srp: null, average_price: null, difference: null, percent_difference: null, report_count: 0 };
                    }
                }));

                const flaggedCount = rows.filter(r => r.percent_difference !== null && r.percent_difference > 30).length;
                document.getElementById('stat-flagged').textContent = flaggedCount;

                bar.style.width = '100%';
                setTimeout(() => { bar.style.opacity = '0'; }, 200);

                searchEl.addEventListener('input', render);
                catEl.addEventListener('change', render);
                render();

                const modal = document.getElementById('report-modal');
                const repCom = document.getElementById('rep-commodity');
                const repMkt = document.getElementById('rep-market');
                const repStatus = document.getElementById('rep-status');
                commodities.forEach(c => {
                    const o = document.createElement('option');
                    o.value = c.id;
                    o.textContent = `${c.name} (${c.unit})`;
                    repCom.appendChild(o);
                });
                markets.forEach(m => {
                    const o = document.createElement('option');
                    o.value = m.id;
                    o.textContent = `${m.name} (${m.city})`;
                    repMkt.appendChild(o);
                });
                document.getElementById('open-report-btn').addEventListener('click', () => modal.showModal());
                document.getElementById('close-report-btn').addEventListener('click', () => modal.close());
                document.getElementById('report-form').addEventListener('submit', async e => {
                    e.preventDefault();
                    repStatus.style.color = 'var(--muted)';
                    repStatus.textContent = 'Submitting...';
                    try {
                        const loginRes = await fetch('/api/v1/auth/login', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                            body: JSON.stringify({
                                email: document.getElementById('auth-email').value,
                                password: document.getElementById('auth-password').value,
                            }),
                        });
                        const loginJson = await loginRes.json();
                        if (!loginRes.ok) throw new Error(loginJson.error?.message || 'Login failed');
                        const token = loginJson.data.token;
                        const repRes = await fetch('/api/v1/price-reports', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'Authorization': `Bearer ${token}`,
                            },
                            body: JSON.stringify({
                                commodity_id: Number(repCom.value),
                                market_id: Number(repMkt.value),
                                price: Number(document.getElementById('rep-price').value),
                            }),
                        });
                        const repJson = await repRes.json();
                        if (!repRes.ok) throw new Error(repJson.error?.message || 'Submission failed');
                        repStatus.style.color = 'var(--good)';
                        repStatus.textContent = repJson.data?.flagged ? 'Submitted (flagged >30% above SRP).' : 'Submitted.';
                        setTimeout(() => location.reload(), 900);
                    } catch (err) {
                        repStatus.style.color = 'var(--bad)';
                        repStatus.textContent = err.message;
                    }
                });
            } catch {
                bar.style.opacity = '0';
                wrap.innerHTML = '<div class="empty">Unable to load market data.</div>';
            }
        })();
    </script>
</body>
</html>
