import test from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { planDeals, renderSummary, writeOutputs, RULES } from '../scripts/quote-deals.mjs';

const here = path.dirname(fileURLToPath(import.meta.url));
const examples = path.join(here, '..', 'examples');

function base(overrides = {}, dealOverrides = {}) {
  return {
    financialYear: '2026-27',
    gstRegistered: true,
    annualTurnover: 2500000,
    asOfDate: '2026-12-07',
    lateFeePctPerMonth: 1.5,
    floors: {},
    deals: [
      {
        id: 'D-1',
        brand: 'Acme',
        format: 'Instagram Reel',
        fee: 100000,
        barter: 0,
        commissionPct: 10,
        tdsSection: '194J',
        hours: 10,
        paymentDays: 30,
        usageRightsMonths: 6,
        invoiceDate: '2026-11-01',
        ...dealOverrides,
      },
    ],
    ...overrides,
  };
}

function plan(overrides = {}, dealOverrides = {}) {
  return planDeals(base(overrides, dealOverrides));
}

test('returns one row per deal and preserves identity fields', () => {
  const result = plan();
  assert.equal(result.rows.length, 1);
  assert.equal(result.rows[0].id, 'D-1');
  assert.equal(result.rows[0].brand, 'Acme');
  assert.equal(result.rows[0].format, 'Instagram Reel');
  assert.equal(result.summary.deals, 1);
  assert.equal(result.summary.brands, 1);
});

test('commission is charged on the cash fee only, not on barter', () => {
  const result = plan({}, { fee: 50000, barter: 20000, commissionPct: 20 });
  assert.equal(result.rows[0].commission, 10000);
});

test('GST is added on top of the fee when registered, and is zero when not', () => {
  const registered = plan();
  assert.equal(registered.rows[0].gst, 18000);
  assert.equal(registered.rows[0].invoiceTotal, 118000);

  const unregistered = plan({ gstRegistered: false });
  assert.equal(unregistered.rows[0].gst, 0);
  assert.equal(unregistered.rows[0].invoiceTotal, 100000);
  assert.equal(unregistered.rows[0].netAfterGst, 80000);
});

test('GST can be switched off per deal while the creator is registered', () => {
  const result = plan({}, { gstApplicable: false });
  assert.equal(result.rows[0].gst, 0);
  assert.equal(result.rows[0].invoiceTotal, 100000);
});

test('194J applies only once a brand crosses the ₹30,000 annual threshold', () => {
  const atThreshold = plan({
    deals: [
      { id: 'A', brand: 'Acme', format: 'Reel', fee: 15000, hours: 2, invoiceDate: '2026-11-01' },
      { id: 'B', brand: 'Acme', format: 'Reel', fee: 15000, hours: 2, invoiceDate: '2026-11-02' },
    ],
  });
  assert.equal(atThreshold.rows[0].tds194j, 0);
  assert.equal(atThreshold.rows[1].tds194j, 0);

  const aboveThreshold = plan({
    deals: [
      { id: 'A', brand: 'Acme', format: 'Reel', fee: 15001, hours: 2, invoiceDate: '2026-11-01' },
      { id: 'B', brand: 'Acme', format: 'Reel', fee: 15000, hours: 2, invoiceDate: '2026-11-02' },
    ],
  });
  assert.equal(aboveThreshold.rows[0].tds194j, 1500.1);
  assert.equal(aboveThreshold.rows[1].tds194j, 1500);
});

test('194J is skipped when the deal is marked none, even above the threshold', () => {
  const result = plan({}, { tdsSection: 'none' });
  assert.equal(result.rows[0].tds194j, 0);
  assert.equal(result.rows[0].netAfterGst, 90000);
});

test('194R applies to barter above ₹20,000 per brand per year', () => {
  const atThreshold = plan({}, { fee: 0, barter: 20000, tdsSection: 'none' });
  assert.equal(atThreshold.rows[0].tds194r, 0);

  const above = plan({}, { fee: 0, barter: 25000, tdsSection: 'none' });
  assert.equal(above.rows[0].tds194r, 2500);
  assert.ok(above.rows[0].flags.includes('TDS 194R on barter'));
});

test('194R does not apply to cash fees with no barter', () => {
  const result = plan({}, { fee: 500000, barter: 0 });
  assert.equal(result.rows[0].tds194r, 0);
});

test('net after GST subtracts commission, TDS and the GST that must be remitted', () => {
  const row = plan().rows[0];
  assert.equal(row.netReceivable, 98000);
  assert.equal(row.netAfterGst, 80000);
  assert.equal(row.effectiveHourly, 8000);
});

test('effective hourly rate reflects hours worked', () => {
  const row = plan({}, { hours: 16 }).rows[0];
  assert.equal(row.effectiveHourly, 5000);
});

test('due date, overdue days and status follow the payment terms', () => {
  const row = plan().rows[0];
  assert.equal(row.dueDate, '2026-12-01');
  assert.equal(row.daysOverdue, 6);
  assert.equal(row.status, 'overdue');
  assert.ok(row.flags.includes('overdue 6d'));

  const paid = plan({}, { receivedDate: '2026-11-20' }).rows[0];
  assert.equal(paid.status, 'paid');
  assert.equal(paid.daysOverdue, 0);

  const notYetDue = plan({ asOfDate: '2026-11-15' }).rows[0];
  assert.equal(notYetDue.status, 'outstanding');
  assert.equal(notYetDue.daysOverdue, 0);
});

test('late fee accrues per month of delay at the configured rate', () => {
  const row = plan().rows[0];
  // 100000 × 1.5% × 6/30
  assert.equal(row.lateFee, 300);

  const paidLate = plan({}, { receivedDate: '2026-12-31' }).rows[0];
  // due 2026-12-01 → 30 days late
  assert.equal(paidLate.daysOverdue, 30);
  assert.equal(paidLate.lateFee, 1500);
});

test('usage rights expiry is computed and flagged', () => {
  const row = plan().rows[0];
  assert.equal(row.rightsExpiry, '2027-05-01');
  assert.ok(!row.flags.includes('rights expired'));

  const expired = plan({}, { invoiceDate: '2026-01-01', usageRightsMonths: 6 }).rows[0];
  assert.equal(expired.rightsExpiry, '2026-07-01');
  assert.ok(expired.flags.includes('rights expired'));

  const noWindow = plan({}, { usageRightsMonths: 0 }).rows[0];
  assert.equal(noWindow.rightsExpiry, '');
  assert.ok(noWindow.flags.includes('no usage window'));
});

test('floor breach uses total deal value, including barter', () => {
  const floors = { 'Instagram Reel': 30000 };
  const above = plan({ floors }, { fee: 20000, barter: 15000, commissionPct: 0 });
  assert.ok(!above.rows[0].flags.some((f) => f.startsWith('below floor')));

  const below = plan({ floors }, { fee: 20000, barter: 5000, commissionPct: 0 });
  assert.ok(below.rows[0].flags.includes('below floor ₹30000/deal'));
});

test('brand summary aggregates fees, barter, TDS and outstanding amounts', () => {
  const result = plan({
    deals: [
      { id: 'A', brand: 'Acme', format: 'Reel', fee: 40000, barter: 0, hours: 5, invoiceDate: '2026-11-01', receivedDate: '2026-11-10' },
      { id: 'B', brand: 'Acme', format: 'Reel', fee: 20000, barter: 25000, hours: 5, invoiceDate: '2026-11-02' },
      { id: 'C', brand: 'Beta', format: 'Reel', fee: 10000, barter: 0, hours: 5, invoiceDate: '2026-11-03' },
    ],
  });
  const acme = result.brands.find((b) => b.brand === 'Acme');
  assert.equal(acme.deals, 2);
  assert.equal(acme.fees, 60000);
  assert.equal(acme.barter, 25000);
  assert.equal(acme.tds194j, 6000);
  assert.equal(acme.tds194r, 2500);
  assert.ok(acme.flags.includes('194J threshold crossed'));
  assert.ok(acme.flags.includes('194R threshold crossed'));

  const beta = result.brands.find((b) => b.brand === 'Beta');
  assert.equal(beta.tds194j, 0);
  assert.equal(beta.tds194r, 0);
});

test('rejects malformed inputs with named errors and never writes partial output', () => {
  assert.throws(() => planDeals({ ...base(), financialYear: '2026' }), /financialYear/);
  assert.throws(() => planDeals({ ...base(), deals: [] }), /deals/);
  assert.throws(() => plan({}, { fee: -1 }), /fee cannot be negative/);
  assert.throws(() => plan({}, { hours: 0 }), /hours must be greater than 0/);
  assert.throws(() => plan({}, { commissionPct: 60 }), /commissionPct/);
  assert.throws(() => plan({}, { tdsSection: '194C' }), /tdsSection/);
  assert.throws(() => plan({}, { invoiceDate: '01-11-2026' }), /invoiceDate/);
  assert.throws(() => plan({}, { receivedDate: '2026-10-01' }), /receivedDate cannot be before/);
  assert.throws(() => plan({}, { paymentDays: 200 }), /paymentDays/);
  assert.throws(() => plan({}, { usageRightsMonths: 61 }), /usageRightsMonths/);
  assert.throws(
    () =>
      planDeals({
        ...base(),
        deals: [
          { id: 'X', brand: 'A', format: 'Reel', fee: 1000, hours: 1, invoiceDate: '2026-11-01' },
          { id: 'X', brand: 'B', format: 'Reel', fee: 1000, hours: 1, invoiceDate: '2026-11-01' },
        ],
      }),
    /duplicate deal id/,
  );
});

test('flags turnover above ₹20 lakh when GST is marked unregistered', () => {
  const result = plan({ gstRegistered: false, annualTurnover: 2500000 });
  assert.equal(result.summary.gstThresholdCrossed, true);
  assert.match(result.summary.gstRegistrationFlag, /turnover above/);
  assert.match(renderSummary(result.summary), /GST:/);
});

test('output is deterministic and CSV headers stay stable', () => {
  const first = planDeals(base());
  const second = planDeals(base());
  assert.deepEqual(first, second);

  const dir = fs.mkdtempSync(path.join(os.tmpdir(), 'cmo-'));
  const prefix = path.join(dir, 'out');
  writeOutputs(first, prefix);
  const csvA = fs.readFileSync(`${prefix}.csv`, 'utf8');
  writeOutputs(second, prefix);
  const csvB = fs.readFileSync(`${prefix}.csv`, 'utf8');
  assert.equal(csvA, csvB);

  const lines = csvA.trim().split('\n');
  assert.equal(lines[0], [
    'deal_id', 'brand', 'format', 'fee', 'barter', 'commission', 'gst', 'invoice_total',
    'tds_194j', 'tds_194r', 'net_receivable', 'net_after_gst', 'effective_hourly',
    'invoice_date', 'due_date', 'status', 'days_overdue', 'late_fee_accrued',
    'rights_expiry', 'flags',
  ].map((c) => `"${c}"`).join(','));
  for (const line of lines) {
    assert.equal((line.match(/","/g) || []).length + 1, 20);
    assert.ok(line.startsWith('"') && line.endsWith('"'));
  }

  const brandCsv = fs.readFileSync(`${prefix}-brands.csv`, 'utf8').trim().split('\n');
  assert.equal((brandCsv[0].match(/","/g) || []).length + 1, 11);

  fs.rmSync(dir, { recursive: true, force: true });
});

test('the committed example files match a fresh run', () => {
  const input = JSON.parse(fs.readFileSync(path.join(examples, 'sample-deals.json'), 'utf8'));
  const result = planDeals(input);
  const dir = fs.mkdtempSync(path.join(os.tmpdir(), 'cmo-example-'));
  const prefix = path.join(dir, 'sample-deal-quotes');
  writeOutputs(result, prefix);

  for (const file of ['sample-deal-quotes.csv', 'sample-deal-quotes-brands.csv']) {
    const committed = fs.readFileSync(path.join(examples, file), 'utf8');
    const fresh = fs.readFileSync(path.join(dir, file), 'utf8');
    assert.equal(committed, fresh, `${file} is out of sync with the script`);
  }

  assert.equal(result.summary.deals, 9);
  assert.equal(result.summary.brands, 7);
  assert.equal(result.summary.overdueDeals, 2);
  assert.equal(result.summary.oldestOverdueDays, 98);
  assert.equal(result.summary.rightsExpired, 1);
  assert.equal(result.summary.missingContracts, 1);
  assert.equal(result.summary.floorBreaches, 2);
  assert.equal(RULES.tds194jThreshold, 30000);
  assert.equal(RULES.tds194rThreshold, 20000);

  fs.rmSync(dir, { recursive: true, force: true });
});
