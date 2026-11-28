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
            padding: 64px 24px;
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
            margin-top: 32px;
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
        .endpoints {
            margin-top: 64px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }
        .endpoints-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
            font-weight: 500;
            color: var(--muted);
        }
        .row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 20px;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
            gap: 16px;
        }
        .row:last-child { border-bottom: none; }
        .method {
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 12px;
            color: var(--accent);
            min-width: 48px;
        }
        .path {
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            color: var(--text);
            flex: 1;
        }
        .desc { color: var(--muted); font-size: 13px; }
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
        }
        footer a { color: var(--muted); text-decoration: none; }
        footer a:hover { color: var(--text); }
        @media (max-width: 640px) {
            .desc { display: none; }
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
            <a href="/api/v1/commodities" class="btn-secondary">Browse Commodities</a>
        </div>

        <section class="endpoints" aria-label="Core endpoints">
            <div class="endpoints-header">Core Endpoints (/api/v1)</div>
            <div class="row">
                <span class="method">GET</span>
                <span class="path">/api/v1/commodities</span>
                <span class="desc">List tracked basic goods</span>
            </div>
            <div class="row">
                <span class="method">GET</span>
                <span class="path">/api/v1/commodities/{id}/trend</span>
                <span class="desc">Daily avg, min, max prices</span>
            </div>
            <div class="row">
                <span class="method">GET</span>
                <span class="path">/api/v1/commodities/{id}/compare</span>
                <span class="desc">Market average vs DTI SRP</span>
            </div>
            <div class="row">
                <span class="method">POST</span>
                <span class="path">/api/v1/price-reports</span>
                <span class="desc">Submit market price report</span>
            </div>
            <div class="row">
                <span class="method">POST</span>
                <span class="path">/api/v1/srps/import</span>
                <span class="desc">Bulk import DTI SRP CSV</span>
            </div>
        </section>
    </main>
    <footer>
        <span>Bantay Presyo API · Built by <a href="https://aklmn.me" target="_blank" rel="noopener">aklmn</a></span>
        <a href="/up">Health: /up</a>
    </footer>
</body>
</html>
