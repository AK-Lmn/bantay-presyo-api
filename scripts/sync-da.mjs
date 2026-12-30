// Syncs DA Bantay Presyo prevailing prices from the PH in Numbers JSON dataset
// into bantay-presyo-api. PH in Numbers extracts the official DA Daily Price
// Index PDFs and links every observation back to its source PDF.
//
// Usage: BANTAY_API_TOKEN=... node scripts/sync-da.mjs
// Optional: SYNC_DAYS=7, PH_IN_NUMBERS_JSON_URL=https://.../v48.json,
//           BANTAY_API_BASE=https://bantay-presyo-api.onrender.com/api/v1,
//           DRY_RUN=1

const API_BASE = process.env.BANTAY_API_BASE || 'https://bantay-presyo-api.onrender.com/api/v1';
const TOKEN = process.env.BANTAY_API_TOKEN;
const SOURCES_URL = 'https://phinnumbers.com/sources/';
const AGGREGATE_MARKET = 'Selected NCR wet markets';
const SYNC_DAYS = Math.max(1, Number.parseInt(process.env.SYNC_DAYS || '7', 10) || 7);
const DRY_RUN = process.env.DRY_RUN === '1';

// Production commodity names differ slightly from the local seed names, so
// each mapping accepts both. Source names also changed across DA report
// layouts; match the stable commodity/category parts instead of one spelling.
export const MAPPINGS = [
  {
    targets: ['well-milled rice'],
    category: /^local commercial rice$/i,
    commodity: /^well milled(?: 1-19% bran streak)?$/i,
  },
  {
    targets: ['regular-milled rice'],
    category: /^local commercial rice$/i,
    commodity: /^regular milled(?: 20-40% bran streak)?$/i,
  },
  {
    targets: ['pork kasim'],
    category: /^pork$/i,
    commodity: /^(?:pork )?picnic shoulder \(kasim\), local(?: fresh or chilled)?$/i,
  },
  {
    targets: ['pork liempo'],
    category: /^pork$/i,
    commodity: /^(?:pork )?belly \(liempo\), local(?: fresh or chilled)?$/i,
  },
  {
    targets: ['whole chicken'],
    category: /^(?:poultry products|chicken)$/i,
    commodity: /^whole chicken, (?:unbranded(?: fresh or chilled, unbranded)?|local)$/i,
  },
  {
    targets: ['egg', 'chicken egg (medium)'],
    category: /^egg$/i,
    commodity: /^chicken egg \(white, medium\)(?: 56-60 grams\/pc)?$/i,
  },
  {
    targets: ['refined sugar'],
    category: /^other basic commodities$/i,
    commodity: /^sugar \(refined\)$/i,
  },
];

export function findDatasetUrl(html) {
  const match = html.match(/\/data\/da-bantay-presyo-ncr\/v\d+\.json/);
  return match ? new URL(match[0], SOURCES_URL).href : null;
}

export function selectObservations(dataset, days = SYNC_DAYS) {
  const latestPeriod = dataset?.dataset?.latestPeriod;
  const observations = Array.isArray(dataset?.observations) ? dataset.observations : [];
  if (!latestPeriod || observations.length === 0) {
    throw new Error('PH in Numbers dataset has no latestPeriod or observations');
  }

  const latest = new Date(`${latestPeriod}T00:00:00Z`);
  const earliest = new Date(latest);
  earliest.setUTCDate(earliest.getUTCDate() - (days - 1));
  const earliestPeriod = earliest.toISOString().slice(0, 10);

  const selected = new Map();
  for (const observation of observations) {
    if (observation.period < earliestPeriod || observation.period > latestPeriod) continue;
    if (observation.market !== 'selected-ncr-wet-markets') continue;

    const mapping = MAPPINGS.find(
      (candidate) =>
        candidate.category.test(observation.category || '') &&
        candidate.commodity.test(observation.commodity || ''),
    );
    if (!mapping) continue;

    const price = Number(observation.value);
    if (!Number.isFinite(price) || price <= 0) continue;

    // If a source revision produces duplicates, keep the last observation.
    selected.set(`${mapping.targets[0]}:${observation.period}`, {
      target: mapping.targets[0],
      targets: mapping.targets,
      period: observation.period,
      price,
      sourceCommodity: observation.commodity,
      sourceUrl: observation.provenance?.sourceUrl || null,
    });
  }

  return [...selected.values()].sort(
    (a, b) => a.period.localeCompare(b.period) || a.target.localeCompare(b.target),
  );
}

async function fetchJson(url, opts = {}) {
  const res = await fetch(url, {
    ...opts,
    signal: AbortSignal.timeout(60_000),
    headers: {
      Accept: 'application/json',
      'Content-Type': 'application/json',
      ...(opts.headers || {}),
    },
  });
  if (!res.ok) throw new Error(`${url} -> HTTP ${res.status}`);
  return res.json();
}

async function loadDataset() {
  let datasetUrl = process.env.PH_IN_NUMBERS_JSON_URL;
  if (!datasetUrl) {
    const res = await fetch(SOURCES_URL, { signal: AbortSignal.timeout(30_000) });
    if (!res.ok) throw new Error(`${SOURCES_URL} -> HTTP ${res.status}`);
    datasetUrl = findDatasetUrl(await res.text());
    if (!datasetUrl) throw new Error('Could not find the DA Bantay Presyo JSON link on PH in Numbers');
  }

  console.log(`Dataset: ${datasetUrl}`);
  return fetchJson(datasetUrl);
}

async function fetchReports(marketId, from, to) {
  const reports = [];
  for (let page = 1; ; page++) {
    const { data, meta } = await fetchJson(
      `${API_BASE}/price-reports?market_id=${marketId}&from=${from}&to=${to}&per_page=100&page=${page}`,
    );
    reports.push(...data);
    if (data.length === 0 || reports.length >= meta.total) return reports;
  }
}

const sleep = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

async function main() {
  if (!TOKEN && !DRY_RUN) {
    console.error('Missing BANTAY_API_TOKEN');
    process.exit(1);
  }

  const [dataset, { data: commodities }, { data: markets }] = await Promise.all([
    loadDataset(),
    fetchJson(`${API_BASE}/commodities?per_page=100`),
    fetchJson(`${API_BASE}/markets?per_page=100`),
  ]);

  const market = markets.find(
    (candidate) => candidate.name.toLowerCase() === AGGREGATE_MARKET.toLowerCase(),
  );
  if (!market) {
    throw new Error(`Aggregate market "${AGGREGATE_MARKET}" is missing; deploy the migration first`);
  }

  const commodityByName = new Map(
    commodities.map((commodity) => [commodity.name.toLowerCase(), commodity]),
  );
  const observations = selectObservations(dataset);
  if (observations.length === 0) {
    throw new Error('No mapped DA observations found in the requested window');
  }

  const from = observations[0].period;
  const to = observations.at(-1).period;
  const existing = await fetchReports(market.id, from, to);
  const existingKeys = new Set(
    existing.map((report) => `${report.commodity.id}:${report.reported_at.slice(0, 10)}`),
  );

  let posted = 0;
  let skipped = 0;
  for (const observation of observations) {
    const commodity = observation.targets
      .map((target) => commodityByName.get(target))
      .find(Boolean);
    if (!commodity) {
      console.warn(`Skipping ${observation.target}: commodity is not in the API`);
      skipped++;
      continue;
    }

    if (existingKeys.has(`${commodity.id}:${observation.period}`)) {
      skipped++;
      continue;
    }

    const payload = {
      commodity_id: commodity.id,
      market_id: market.id,
      price: observation.price,
      // Noon Manila keeps the report on the DA observation date in UTC too.
      reported_at: `${observation.period}T12:00:00+08:00`,
    };

    if (DRY_RUN) {
      console.log(`DRY RUN ${observation.period} ${commodity.name}: ${observation.price}`);
    } else {
      // The API allows 10 reports/minute/user; pace a multi-day backfill.
      if (posted > 0 && posted % 9 === 0) await sleep(65_000);
      await fetchJson(`${API_BASE}/price-reports`, {
        method: 'POST',
        headers: { Authorization: `Bearer ${TOKEN}` },
        body: JSON.stringify(payload),
      });
      console.log(`Posted ${observation.period} ${commodity.name}: ${observation.price}`);
    }
    posted++;
  }

  console.log(
    `${DRY_RUN ? 'Would sync' : 'Synced'} ${posted} DA prevailing-price reports ` +
      `(${skipped} skipped, ${from} to ${to}).`,
  );
}

if (import.meta.url === `file://${process.argv[1]}`) {
  main().catch((err) => {
    console.error(err);
    process.exit(1);
  });
}
