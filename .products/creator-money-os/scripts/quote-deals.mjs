#!/usr/bin/env node
/**
 * Creator Money OS — deterministic brand-deal payout and compliance planner.
 * No dependencies, no network, no API keys.
 *
 * Usage:
 *   node scripts/quote-deals.mjs <deals.json> [out-prefix]
 *
 * Writes:
 *   <out-prefix>.csv         one row per deal
 *   <out-prefix>-brands.csv  one row per brand
 *
 * This is a planning and document-preparation aid, not tax advice.
 * Every rule carries a version and a date. Confirm with a CA before filing.
 */

import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

export const RULES = {
  version: '2026-27.1',
  asOf: '2026-12-07',
  tds194jRate: 10,
  tds194jThreshold: 30000,
  tds194rRate: 10,
  tds194rThreshold: 20000,
  gstRate: 18,
  gstThreshold: 2000000,
  lateFeePctPerMonth: 1.5,
  note:
    'FY 2026-27. From 1 April 2026 the Income-tax Act, 2025 consolidates TDS provisions into Section 393; ' +
    'the 10% rate and the ₹30,000 / ₹20,000 thresholds are carried over from 194J / 194R. ' +
    'Confirm the applicable section and threshold with your CA before filing.',
};

const SECTIONS = new Set(['194J', 'none']);
const DAY_MS = 86400000;

function assert(condition, message) {
  if (!condition) throw new Error(message);
}

function round2(value) {
  return Math.round(value * 100) / 100;
}

function text(value, fallback = '') {
  return String(value ?? fallback).trim();
}

function number(value, field) {
  const parsed = Number(value);
  assert(Number.isFinite(parsed), `${field} must be a number`);
  return parsed;
}

function isoDate(value, field) {
  const raw = text(value);
  assert(/^\d{4}-\d{2}-\d{2}$/.test(raw), `${field} must be YYYY-MM-DD`);
  const time = Date.parse(`${raw}T00:00:00Z`);
  assert(!Number.isNaN(time), `${field} is not a real date`);
  return raw;
}

function addDays(date, days) {
  return new Date(Date.parse(`${date}T00:00:00Z`) + days * DAY_MS).toISOString().slice(0, 10);
}

function addMonths(date, months) {
  const d = new Date(`${date}T00:00:00Z`);
  const day = d.getUTCDate();
  d.setUTCDate(1);
  d.setUTCMonth(d.getUTCMonth() + months);
  const last = new Date(Date.UTC(d.getUTCFullYear(), d.getUTCMonth() + 1, 0)).getUTCDate();
  d.setUTCDate(Math.min(day, last));
  return d.toISOString().slice(0, 10);
}

function diffDays(from, to) {
  return Math.round((Date.parse(`${to}T00:00:00Z`) - Date.parse(`${from}T00:00:00Z`)) / DAY_MS);
}

function csvCell(value) {
  return `"${String(value ?? '').replace(/"/g, '""')}"`;
}

function toCsv(headers, rows) {
  return [headers.map(csvCell).join(','), ...rows.map((row) => row.map(csvCell).join(','))].join('\n') + '\n';
}

function normaliseDeal(raw, index) {
  const where = `deals[${index}]`;
  assert(raw && typeof raw === 'object', `${where} must be an object`);
  const id = text(raw.id, `D-${String(index + 1).padStart(3, '0')}`);
  const brand = text(raw.brand);
  assert(brand, `${where}.brand is required`);
  const format = text(raw.format);
  assert(format, `${where}.format is required`);
  const fee = number(raw.fee ?? 0, `${where}.fee`);
  const barter = number(raw.barter ?? 0, `${where}.barter`);
  assert(fee >= 0, `${where}.fee cannot be negative`);
  assert(barter >= 0, `${where}.barter cannot be negative`);
  assert(fee + barter > 0, `${where} needs a fee or a barter value`);
  const hours = number(raw.hours, `${where}.hours`);
  assert(hours > 0, `${where}.hours must be greater than 0`);
  const commissionPct = number(raw.commissionPct ?? 0, `${where}.commissionPct`);
  assert(commissionPct >= 0 && commissionPct <= 50, `${where}.commissionPct must be between 0 and 50`);
  const tdsSection = text(raw.tdsSection, '194J');
  assert(SECTIONS.has(tdsSection), `${where}.tdsSection must be 194J or none`);
  const paymentDays = number(raw.paymentDays ?? 30, `${where}.paymentDays`);
  assert(paymentDays >= 0 && paymentDays <= 180, `${where}.paymentDays must be between 0 and 180`);
  const invoiceDate = isoDate(raw.invoiceDate, `${where}.invoiceDate`);
  const receivedDate = raw.receivedDate ? isoDate(raw.receivedDate, `${where}.receivedDate`) : null;
  if (receivedDate) assert(receivedDate >= invoiceDate, `${where}.receivedDate cannot be before invoiceDate`);
  const usageRightsMonths = number(raw.usageRightsMonths ?? 0, `${where}.usageRightsMonths`);
  assert(usageRightsMonths >= 0 && usageRightsMonths <= 60, `${where}.usageRightsMonths must be between 0 and 60`);
  const gstApplicable = raw.gstApplicable !== false;
  const contractOnFile = raw.contractOnFile !== false;
  return {
    id,
    brand,
    format,
    fee,
    barter,
    hours,
    commissionPct,
    tdsSection,
    paymentDays,
    invoiceDate,
    receivedDate,
    usageRightsMonths,
    gstApplicable,
    contractOnFile,
  };
}

export function planDeals(input) {
  assert(input && typeof input === 'object', 'input must be an object');
  const financialYear = text(input.financialYear);
  assert(/^\d{4}-\d{2}$/.test(financialYear), 'financialYear must look like 2026-27');
  const gstRegistered = input.gstRegistered === true;
  const annualTurnover = number(input.annualTurnover ?? 0, 'annualTurnover');
  assert(annualTurnover >= 0, 'annualTurnover cannot be negative');
  const asOfDate = isoDate(input.asOfDate ?? RULES.asOf, 'asOfDate');
  const lateFeePctPerMonth = number(input.lateFeePctPerMonth ?? RULES.lateFeePctPerMonth, 'lateFeePctPerMonth');
  assert(lateFeePctPerMonth >= 0 && lateFeePctPerMonth <= 10, 'lateFeePctPerMonth must be between 0 and 10');
  const floors = input.floors && typeof input.floors === 'object' ? input.floors : {};
  for (const [format, value] of Object.entries(floors)) {
    assert(Number.isFinite(Number(value)) && Number(value) >= 0, `floors.${format} must be a number`);
  }

  assert(Array.isArray(input.deals) && input.deals.length > 0, 'deals must be a non-empty array');
  const deals = input.deals.map(normaliseDeal);

  const seen = new Set();
  for (const deal of deals) {
    assert(!seen.has(deal.id), `duplicate deal id: ${deal.id}`);
    seen.add(deal.id);
  }

  // Brand-level annual totals drive the TDS thresholds.
  const brandTotals = new Map();
  for (const deal of deals) {
    const current = brandTotals.get(deal.brand) ?? { fees: 0, barter: 0 };
    current.fees += deal.fee;
    current.barter += deal.barter;
    brandTotals.set(deal.brand, current);
  }

  const rows = deals.map((deal) => {
    const totals = brandTotals.get(deal.brand);
    const flags = [];

    const commission = round2((deal.fee * deal.commissionPct) / 100);

    const gstApplies = gstRegistered && deal.gstApplicable && deal.fee > 0;
    const gst = gstApplies ? round2((deal.fee * RULES.gstRate) / 100) : 0;
    const invoiceTotal = round2(deal.fee + gst);

    const tds194jApplies = deal.tdsSection === '194J' && totals.fees > RULES.tds194jThreshold;
    const tds194j = tds194jApplies ? round2((deal.fee * RULES.tds194jRate) / 100) : 0;
    if (tds194jApplies) flags.push('TDS 194J');

    const tds194rApplies = totals.barter > RULES.tds194rThreshold;
    const tds194r = tds194rApplies ? round2((deal.barter * RULES.tds194rRate) / 100) : 0;
    if (tds194rApplies && deal.barter > 0) flags.push('TDS 194R on barter');

    const netReceivable = round2(invoiceTotal - commission - tds194j);
    const netAfterGst = round2(netReceivable - gst);
    const effectiveHourly = round2(netAfterGst / deal.hours);

    const dueDate = addDays(deal.invoiceDate, deal.paymentDays);
    const referenceDate = deal.receivedDate ?? asOfDate;
    const daysOverdue = Math.max(0, diffDays(dueDate, referenceDate));
    const status = deal.receivedDate ? 'paid' : daysOverdue > 0 ? 'overdue' : 'outstanding';
    const lateFee = round2((deal.fee * lateFeePctPerMonth * daysOverdue) / (100 * 30));
    if (!deal.receivedDate && daysOverdue > 0) flags.push(`overdue ${daysOverdue}d`);
    if (deal.receivedDate && daysOverdue > 0) flags.push(`paid ${daysOverdue}d late`);

    const rightsExpiry = deal.usageRightsMonths > 0 ? addMonths(deal.invoiceDate, deal.usageRightsMonths) : '';
    if (deal.usageRightsMonths === 0) flags.push('no usage window');
    else if (rightsExpiry < asOfDate) flags.push('rights expired');

    const floor = Number(floors[deal.format] ?? 0);
    const dealValue = deal.fee + deal.barter;
    if (floor > 0 && dealValue < floor) flags.push(`below floor ₹${floor}/deal`);

    if (!deal.contractOnFile) flags.push('no contract on file');

    return {
      id: deal.id,
      brand: deal.brand,
      format: deal.format,
      fee: round2(deal.fee),
      barter: round2(deal.barter),
      commission,
      gst,
      invoiceTotal,
      tds194j,
      tds194r,
      netReceivable,
      netAfterGst,
      effectiveHourly,
      invoiceDate: deal.invoiceDate,
      dueDate,
      status,
      daysOverdue,
      lateFee,
      rightsExpiry,
      flags,
    };
  });

  const brands = [...brandTotals.entries()]
    .map(([brand, totals]) => {
      const brandRows = rows.filter((row) => row.brand === brand);
      const sum = (key) => round2(brandRows.reduce((acc, row) => acc + row[key], 0));
      const outstanding = round2(
        brandRows.filter((row) => row.status !== 'paid').reduce((acc, row) => acc + row.netReceivable, 0),
      );
      const overdue = round2(
        brandRows.filter((row) => row.status === 'overdue').reduce((acc, row) => acc + row.netReceivable, 0),
      );
      const flags = [];
      if (totals.fees > RULES.tds194jThreshold) flags.push('194J threshold crossed');
      if (totals.barter > RULES.tds194rThreshold) flags.push('194R threshold crossed');
      if (outstanding > 0) flags.push('amount outstanding');
      if (overdue > 0) flags.push('overdue');
      if (brandRows.some((row) => row.flags.includes('rights expired'))) flags.push('rights expired');
      if (brandRows.some((row) => row.flags.includes('no contract on file'))) flags.push('no contract');
      return {
        brand,
        deals: brandRows.length,
        fees: round2(totals.fees),
        barter: round2(totals.barter),
        gst: sum('gst'),
        tds194j: sum('tds194j'),
        tds194r: sum('tds194r'),
        net: sum('netAfterGst'),
        outstanding,
        overdue,
        flags,
      };
    })
    .sort((a, b) => b.fees - a.fees || a.brand.localeCompare(b.brand));

  const total = (key) => round2(rows.reduce((acc, row) => acc + row[key], 0));
  const summary = {
    financialYear,
    asOfDate,
    rulesVersion: RULES.version,
    deals: rows.length,
    brands: brands.length,
    fees: total('fee'),
    barter: total('barter'),
    commission: total('commission'),
    gst: total('gst'),
    invoiceTotal: total('invoiceTotal'),
    tds194j: total('tds194j'),
    tds194r: total('tds194r'),
    netAfterGst: total('netAfterGst'),
    outstanding: round2(rows.filter((r) => r.status !== 'paid').reduce((a, r) => a + r.netReceivable, 0)),
    overdue: round2(rows.filter((r) => r.status === 'overdue').reduce((a, r) => a + r.netReceivable, 0)),
    lateFeeAccrued: total('lateFee'),
    overdueDeals: rows.filter((r) => r.status === 'overdue').length,
    oldestOverdueDays: rows.reduce((max, r) => Math.max(max, r.status === 'overdue' ? r.daysOverdue : 0), 0),
    floorBreaches: rows.filter((r) => r.flags.some((f) => f.startsWith('below floor'))).length,
    rightsExpired: rows.filter((r) => r.flags.includes('rights expired')).length,
    missingContracts: rows.filter((r) => r.flags.includes('no contract on file')).length,
    gstRegistered,
    annualTurnover,
    gstThresholdCrossed: annualTurnover > RULES.gstThreshold,
    gstRegistrationFlag:
      !gstRegistered && annualTurnover > RULES.gstThreshold
        ? 'turnover above ₹20 lakh but gstRegistered is false'
        : '',
  };

  return { rows, brands, summary };
}

export function renderSummary(summary) {
  const inr = (value) =>
    `₹${Number(value).toLocaleString('en-IN', { maximumFractionDigits: 0 })}`;
  const lines = [
    `FY ${summary.financialYear} · rules ${summary.rulesVersion} · as of ${summary.asOfDate}`,
    `${summary.deals} deals across ${summary.brands} brands · invoiced ${inr(summary.invoiceTotal)} (fee ${inr(summary.fees)} + GST ${inr(summary.gst)})`,
    `Net after commission and TDS ${inr(summary.netAfterGst)} · outstanding ${inr(summary.outstanding)} · overdue ${inr(summary.overdue)}`,
    `TDS 194J ${inr(summary.tds194j)} · TDS 194R on barter ${inr(summary.tds194r)} · late fee accrued ${inr(summary.lateFeeAccrued)}`,
    `Overdue deals ${summary.overdueDeals} (oldest ${summary.oldestOverdueDays}d) · below floor ${summary.floorBreaches} · rights expired ${summary.rightsExpired} · no contract ${summary.missingContracts}`,
  ];
  if (summary.gstRegistrationFlag) lines.push(`GST: ${summary.gstRegistrationFlag}`);
  lines.push('Planning aid, not tax advice. Confirm sections and thresholds with your CA.');
  return lines.join('\n');
}

export function writeOutputs(plan, prefix) {
  const dealHeaders = [
    'deal_id',
    'brand',
    'format',
    'fee',
    'barter',
    'commission',
    'gst',
    'invoice_total',
    'tds_194j',
    'tds_194r',
    'net_receivable',
    'net_after_gst',
    'effective_hourly',
    'invoice_date',
    'due_date',
    'status',
    'days_overdue',
    'late_fee_accrued',
    'rights_expiry',
    'flags',
  ];
  const dealRows = plan.rows.map((row) => [
    row.id,
    row.brand,
    row.format,
    row.fee,
    row.barter,
    row.commission,
    row.gst,
    row.invoiceTotal,
    row.tds194j,
    row.tds194r,
    row.netReceivable,
    row.netAfterGst,
    row.effectiveHourly,
    row.invoiceDate,
    row.dueDate,
    row.status,
    row.daysOverdue,
    row.lateFee,
    row.rightsExpiry,
    row.flags.join('; '),
  ]);

  const brandHeaders = [
    'brand',
    'deals',
    'fees',
    'barter',
    'gst',
    'tds_194j',
    'tds_194r',
    'net',
    'outstanding',
    'overdue',
    'flags',
  ];
  const brandRows = plan.brands.map((brand) => [
    brand.brand,
    brand.deals,
    brand.fees,
    brand.barter,
    brand.gst,
    brand.tds194j,
    brand.tds194r,
    brand.net,
    brand.outstanding,
    brand.overdue,
    brand.flags.join('; '),
  ]);

  fs.writeFileSync(`${prefix}.csv`, toCsv(dealHeaders, dealRows));
  fs.writeFileSync(`${prefix}-brands.csv`, toCsv(brandHeaders, brandRows));
}

function main() {
  const [, , inputPath, prefixArg] = process.argv;
  if (!inputPath) {
    console.error('Usage: node scripts/quote-deals.mjs <deals.json> [out-prefix]');
    process.exit(1);
  }
  const prefix = prefixArg || path.join(path.dirname(inputPath), 'deal-quotes');
  const input = JSON.parse(fs.readFileSync(inputPath, 'utf8'));
  const plan = planDeals(input);
  writeOutputs(plan, prefix);
  console.log(renderSummary(plan.summary));
  console.log(`Written: ${prefix}.csv`);
  console.log(`Written: ${prefix}-brands.csv`);
}

if (process.argv[1] && path.resolve(process.argv[1]) === fileURLToPath(import.meta.url)) {
  main();
}
