import assert from 'node:assert/strict';
import test from 'node:test';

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
