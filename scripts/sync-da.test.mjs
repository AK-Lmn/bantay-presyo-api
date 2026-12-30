import assert from 'node:assert/strict';
import { execFile } from 'node:child_process';
import { createServer } from 'node:http';
import test from 'node:test';
import { fileURLToPath } from 'node:url';
import { promisify } from 'node:util';

import { findDatasetUrl, selectObservations } from './sync-da.mjs';

const observation = (period, category, commodity, value) => ({
  period,
  category,
  commodity,
  value: String(value),
  market: 'selected-ncr-wet-markets',
  provenance: { sourceUrl: 'https://www.da.gov.ph/example.pdf' },
});

test('finds the current versioned PH in Numbers dataset', () => {
  assert.equal(
    findDatasetUrl('<a href="/data/da-bantay-presyo-ncr/v49.json">Download</a>'),
    'https://phinnumbers.com/data/da-bantay-presyo-ncr/v49.json',
  );
});

test('selects mapped local prevailing prices inside the window', () => {
  const dataset = {
    dataset: { latestPeriod: '2026-12-14' },
    observations: [
      observation('2026-12-07', 'LOCAL COMMERCIAL RICE', 'Well Milled 1-19% bran streak', 1),
      observation('2026-12-14', 'LOCAL COMMERCIAL RICE', 'Well Milled 1-19% bran streak', 48.92),
      observation('2026-12-14', 'IMPORTED COMMERCIAL RICE', 'Well Milled 1-19% bran streak', 49.12),
      observation('2026-12-14', 'PORK', 'Picnic Shoulder (Kasim), Local Fresh or Chilled', 317.65),
      observation('2026-12-14', 'EGG', 'Chicken Egg (White, Medium) 56-60 grams/pc', 8.17),
      observation('2026-12-14', 'OTHER BASIC COMMODITIES', 'Sugar (Refined)', 81.26),
    ],
  };

  assert.deepEqual(
    selectObservations(dataset, 7).map(({ target, period, price }) => ({ target, period, price })),
    [
      { target: 'egg', period: '2026-12-14', price: 8.17 },
      { target: 'pork kasim', period: '2026-12-14', price: 317.65 },
      { target: 'refined sugar', period: '2026-12-14', price: 81.26 },
      { target: 'well-milled rice', period: '2026-12-14', price: 48.92 },
    ],
  );
});

/** Runs the script against a fake API that answers in the same shape as the real one. */
async function runSync(reports) {
  const commodities = [
    { id: 1, name: 'Well-milled rice' },
    { id: 2, name: 'Refined sugar' },
  ];
  const posted = [];
  const server = createServer(async (req, res) => {
    const url = new URL(req.url, 'http://localhost');
    const json = (body, status = 200) => {
      res.writeHead(status, { 'Content-Type': 'application/json' });
      res.end(JSON.stringify(body));
    };

    if (url.pathname === '/dataset') {
      return json({
        dataset: { latestPeriod: '2026-12-14' },
        observations: [
          observation('2026-12-13', 'LOCAL COMMERCIAL RICE', 'Well Milled', 48),
          observation('2026-12-14', 'LOCAL COMMERCIAL RICE', 'Well Milled', 49),
          observation('2026-12-14', 'OTHER BASIC COMMODITIES', 'Sugar (Refined)', 81),
        ],
      });
    }
    if (url.pathname === '/commodities') return json({ data: commodities });
    if (url.pathname === '/markets') return json({ data: [{ id: 9, name: 'Selected NCR wet markets' }] });
    if (req.method === 'POST') {
      let body = '';
      for await (const chunk of req) body += chunk;
      const { commodity_id: id, reported_at: at } = JSON.parse(body);
      posted.push(`${id}:${at.slice(0, 10)}`);
      return json({}, 201);
    }

    const page = Number(url.searchParams.get('page') || 1);
    const perPage = Number(url.searchParams.get('per_page'));
    return json({
      data: reports.slice((page - 1) * perPage, page * perPage),
      meta: { page, per_page: perPage, total: reports.length },
    });
  });

  await new Promise((resolve) => server.listen(0, '127.0.0.1', resolve));
  const base = `http://127.0.0.1:${server.address().port}`;
  try {
    await promisify(execFile)(process.execPath, [fileURLToPath(new URL('./sync-da.mjs', import.meta.url))], {
      env: { ...process.env, BANTAY_API_BASE: base, BANTAY_API_TOKEN: 'test', PH_IN_NUMBERS_JSON_URL: `${base}/dataset`, SYNC_DAYS: '7', DRY_RUN: '', NODE_USE_ENV_PROXY: '' },
    });
  } finally {
    server.close();
  }
  return posted;
}

const report = (commodityId, date) => ({ commodity: { id: commodityId }, reported_at: `${date}T04:00:00Z` });

test('posts every observation to an empty API', async () => {
  assert.deepEqual(await runSync([]), ['1:2026-12-13', '2:2026-12-14', '1:2026-12-14']);
});

test('posts only observations the API does not have yet', async () => {
  assert.deepEqual(await runSync([report(1, '2026-12-14'), report(1, '2026-12-13')]), ['2:2026-12-14']);
});

test('finds existing reports beyond the first page', async () => {
  const duplicates = Array.from({ length: 200 }, () => report(1, '2026-12-14'));

  assert.deepEqual(await runSync([...duplicates, report(2, '2026-12-14'), report(1, '2026-12-13')]), []);
});
