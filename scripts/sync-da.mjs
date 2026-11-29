// Syncs daily prevailing market prices from DA Bantay Presyo into bantay-presyo-api.
// Usage: BANTAY_API_TOKEN=... node scripts/sync-da.mjs

const API_BASE = process.env.BANTAY_API_BASE || 'https://bantay-presyo-api.onrender.com/api/v1';
const TOKEN = process.env.BANTAY_API_TOKEN;
const DA_URL = 'https://bantaypresyo.da.gov.ph/';

if (!TOKEN) {
  console.error('Missing BANTAY_API_TOKEN');
  process.exit(1);
}

async function fetchJson(path, opts = {}) {
  const res = await fetch(`${API_BASE}${path}`, {
    ...opts,
    headers: {
      Accept: 'application/json',
      'Content-Type': 'application/json',
      ...(opts.headers || {}),
    },
  });
  if (!res.ok) {
    throw new Error(`${path} -> HTTP ${res.status}`);
  }
  return res.json();
}

async function main() {
  const [{ data: commodities }, { data: markets }] = await Promise.all([
    fetchJson('/commodities?per_page=100'),
    fetchJson('/markets?per_page=100'),
  ]);

  let html = '';
  try {
    const res = await fetch(DA_URL, { signal: AbortSignal.timeout(15000) });
    if (!res.ok) throw new Error(`DA HTTP ${res.status}`);
    html = await res.text();
  } catch (err) {
    console.warn(`Could not reach ${DA_URL}: ${err.message}`);
    process.exit(0);
  }

  const defaultMarket = markets[0];
  if (!defaultMarket) {
    console.log('No markets found in API.');
    return;
  }

  let posted = 0;
  for (const commodity of commodities) {
    const escaped = commodity.name.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    const re = new RegExp(`${escaped}[\\s\\S]{0,200}?(\\d+(?:\\.\\d{1,2})?)`, 'i');
    const match = html.match(re);
    if (!match) continue;

    const price = parseFloat(match[1]);
    if (!Number.isFinite(price) || price <= 0) continue;

    await fetchJson('/price-reports', {
      method: 'POST',
      headers: { Authorization: `Bearer ${TOKEN}` },
      body: JSON.stringify({
        commodity_id: commodity.id,
        market_id: defaultMarket.id,
        price,
      }),
    });
    posted++;
  }

  console.log(`Synced ${posted} DA price reports.`);
}

main().catch((err) => {
  console.error(err);
  process.exit(1);
});
