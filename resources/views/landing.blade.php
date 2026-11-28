<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bantay Presyo API</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg: #0f1115;
            --surface: #161920;
            --border: rgba(244, 246, 250, 0.1);
            --text: #f4f6fa;
            --muted: #9aa3b2;
            --accent: #3b82f6;
            --good: #34d399;
            --warn: #fbbf24;
            --bad: #f87171;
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
        .brand { font-weight: 600; font-size: 16px; letter-spacing: -0.01em; color: var(--text); text-decoration: none; }
        nav { display: flex; gap: 24px; align-items: center; }
        nav a { color: var(--muted); text-decoration: none; font-size: 14px; transition: color 150ms; }
        nav a:hover { color: var(--text); }
        main {
            max-width: 960px;
            width: 100%;
            margin: 0 auto;
            padding: 56px 24px;
            flex: 1;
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
            transition: opacity 150ms;
        }
        .btn-primary:hover { opacity: 0.9; }
        .btn-secondary {
            background: var(--surface);
            color: var(--text);
            border: 1px solid var(--border);
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            transition: border-color 150ms;
        }
        .btn-secondary:hover { border-color: rgba(244, 246, 250, 0.25); }
        .panel {
            margin-top: 56px;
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
            outline: none;
        }
        input:focus, select:focus { border-color: var(--accent); }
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
        footer a { color: var(--muted); text-decoration: none; }
        footer a:hover { color: var(--text); }
        @media (max-width: 640px) {
            .hide-sm { display: none; }
            th, td { padding: 12px 14px; }
        }
    </style>
</head>
<body>
    <header>
        <a href="/" class="brand">Bantay Presyo</a>
        <nav>
            <a href="/docs">Docs</a>
            <a href="/docs.openapi">OpenAPI</a>
            <a href="https://github.com/AK-Lmn/bantay-presyo-api" target="_blank" rel="noopener">GitHub</a>
        </nav>
    </header>
    <main>
        <h1>Philippine market price monitor against DTI SRP</h1>
        <p class="lead">REST API for recording public market prices, tracking daily trends, and comparing crowd-sourced reports against official DTI suggested retail prices.</p>
        <div class="actions">
            <a href="/docs" class="btn-primary">Read API Docs</a>
            <a href="/api/v1/commodities" class="btn-secondary">JSON Endpoint</a>
        </div>

        <section class="panel" aria-label="Live market price comparison">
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

    <script>
        (async function () {
            const wrap = document.getElementById('table-wrap');
            const searchEl = document.getElementById('search');
            const catEl = document.getElementById('category');
            let rows = [];

            function fmtPeso(val) {
                return val === null || val === undefined ? '—' : '₱' + Number(val).toFixed(2);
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
                            ${filtered.map(r => {
                                const diff = r.percent_difference;
                                let diffText = '—';
                                let diffClass = 'muted';
                                if (diff !== null && diff !== undefined) {
                                    const sign = diff > 0 ? '+' : '';
                                    diffText = sign + Number(diff).toFixed(1) + '%';
                                    diffClass = diff > 30 ? 'bad' : diff > 0 ? 'warn' : 'good';
                                }
                                return `
                                    <tr>
                                        <td>${r.name} <span class="muted">(${r.unit})</span></td>
                                        <td class="hide-sm muted">${r.category}</td>
                                        <td class="num muted">${fmtPeso(r.srp)}</td>
                                        <td class="num">${fmtPeso(r.average_price)}</td>
                                        <td class="num ${diffClass}">${diffText}</td>
                                    </tr>
                                `;
                            }).join('')}
                        </tbody>
                    </table>
                `;
            }

            try {
                const res = await fetch('/api/v1/commodities?per_page=50');
                const json = await res.json();
                const commodities = json.data || [];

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
                            srp: d.srp ?? null,
                            average_price: d.average_price ?? null,
                            percent_difference: d.percent_difference ?? null,
                        };
                    } catch {
                        return { ...c, srp: null, average_price: null, percent_difference: null };
                    }
                }));

                searchEl.addEventListener('input', render);
                catEl.addEventListener('change', render);
                render();
            } catch {
                wrap.innerHTML = '<div class="empty">Unable to load market data.</div>';
            }
        })();
    </script>
</body>
</html>
