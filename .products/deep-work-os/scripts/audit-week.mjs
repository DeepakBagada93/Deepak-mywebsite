#!/usr/bin/env node
/**
 * Deep Work OS — deterministic weekly time audit and capacity planner.
 * No dependencies, no network, no API keys.
 *
 * Usage:
 *   node scripts/audit-week.mjs <week.json> [out-prefix]
 *
 * Writes:
 *   <out-prefix>.csv        one row per day
 *   <out-prefix>-plan.csv   the recommended 90-minute blocks
 *
 * This is a planning aid. It measures what you logged, not what you intended.
 */

import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const PEAK_WINDOWS = ['morning', 'midday', 'evening', 'night'];
const SESSION_MINUTES = 90;
const SESSION_HOURS = SESSION_MINUTES / 60;
const DEFAULT_SLEEP_TARGET = 7;
const SCREEN_FLAG_HOURS = 3;
const MEETING_SHARE_FLAG = 0.4;
const UTILISATION_TARGET = 0.6;

function assert(condition, message) {
  if (!condition) throw new Error(message);
}

function round1(value) {
  return Math.round(value * 10) / 10;
}

function round2(value) {
  return Math.round(value * 100) / 100;
}

function text(value, fallback = '') {
  return String(value ?? fallback).trim();
}

function number(value, field, fallback) {
  if (value === undefined && fallback !== undefined) return fallback;
  const parsed = Number(value);
  assert(Number.isFinite(parsed), `${field} must be a number`);
  return parsed;
}

function isoDate(value, field) {
  const raw = text(value);
  assert(/^\d{4}-\d{2}-\d{2}$/.test(raw), `${field} must be YYYY-MM-DD`);
  assert(!Number.isNaN(Date.parse(`${raw}T00:00:00Z`)), `${field} is not a real date`);
  return raw;
}

function weekday(date) {
  return new Date(`${date}T00:00:00Z`).toLocaleDateString('en-US', {
    weekday: 'short',
    timeZone: 'UTC',
  });
}

function clamp(value, min, max) {
  return Math.min(max, Math.max(min, value));
}

function normaliseDay(raw, index) {
  const where = `days[${index}]`;
  assert(raw && typeof raw === 'object', `${where} must be an object`);
  const date = isoDate(raw.date, `${where}.date`);
  const sleepHours = number(raw.sleepHours, `${where}.sleepHours`);
  assert(sleepHours > 0 && sleepHours <= 14, `${where}.sleepHours must be between 0 and 14`);
  const fields = ['jobHours', 'meetingsHours', 'commuteHours', 'familyHours', 'choresHours', 'screenHours', 'deepWorkHours'];
  const values = {};
  for (const field of fields) {
    const value = number(raw[field] ?? 0, `${where}.${field}`);
    assert(value >= 0 && value <= 24, `${where}.${field} must be between 0 and 24`);
    values[field] = value;
  }
  const awake = 24 - sleepHours;
  const committed = values.jobHours + values.commuteHours + values.familyHours + values.choresHours;
  assert(committed <= awake, `${where} commitments (${round1(committed)}h) exceed awake hours (${round1(awake)}h)`);
  assert(values.deepWorkHours <= awake, `${where}.deepWorkHours cannot exceed awake hours`);
  assert(values.meetingsHours <= values.jobHours, `${where}.meetingsHours cannot exceed jobHours`);
  const peakWindow = text(raw.peakWindow, 'morning');
  assert(PEAK_WINDOWS.includes(peakWindow), `${where}.peakWindow must be one of ${PEAK_WINDOWS.join(', ')}`);
  return {
    date,
    sleepHours,
    ...values,
    awake,
    committed,
    peakWindow,
    restDay: raw.restDay === true,
  };
}

export function analyseWeek(input) {
  assert(input && typeof input === 'object', 'input must be an object');
  const weekOf = isoDate(input.weekOf, 'weekOf');
  const sleepTarget = number(input.sleepTargetHours ?? DEFAULT_SLEEP_TARGET, 'sleepTargetHours');
  assert(sleepTarget > 0 && sleepTarget <= 12, 'sleepTargetHours must be between 0 and 12');
  const targetWeeklyDeepHours = number(input.targetWeeklyDeepHours ?? 10, 'targetWeeklyDeepHours');
  assert(targetWeeklyDeepHours >= 0 && targetWeeklyDeepHours <= 80, 'targetWeeklyDeepHours must be between 0 and 80');
  assert(Array.isArray(input.days) && input.days.length >= 1 && input.days.length <= 14, 'days must contain 1 to 14 entries');

  const days = input.days.map(normaliseDay);
  const seen = new Set();
  for (const day of days) {
    assert(!seen.has(day.date), `duplicate date: ${day.date}`);
    seen.add(day.date);
  }
  days.sort((a, b) => a.date.localeCompare(b.date));

  const rows = days.map((day) => {
    const leaked = day.screenHours;
    const free = round2(day.awake - day.committed - leaked);
    const utilisation = free > 0 ? round1((day.deepWorkHours / free) * 100) : 0;
    const meetingShare = day.jobHours > 0 ? day.meetingsHours / day.jobHours : 0;
    const screenShare = clamp(day.screenHours / 6, 0, 1);
    const fragmentation = Math.round(clamp(meetingShare * 50 + screenShare * 50, 0, 100));

    const flags = [];
    if (day.sleepHours < sleepTarget - 0.5) flags.push(`sleep ${round1(day.sleepHours)}h`);
    if (meetingShare > MEETING_SHARE_FLAG) flags.push('meeting-heavy');
    if (day.screenHours > SCREEN_FLAG_HOURS) flags.push(`screen ${round1(day.screenHours)}h`);
    if (free < 0) flags.push('overcommitted');
    if (free >= SESSION_HOURS && day.deepWorkHours < 0.5) flags.push('free time, no deep work');
    if (day.restDay) flags.push('rest day');

    return {
      date: day.date,
      weekday: weekday(day.date),
      awake: round1(day.awake),
      committed: round1(day.committed),
      screen: round1(day.screenHours),
      free,
      deep: round1(day.deepWorkHours),
      utilisation,
      fragmentation,
      peakWindow: day.peakWindow,
      restDay: day.restDay,
      flags,
    };
  });

  const total = (key) => round2(rows.reduce((acc, row) => acc + row[key], 0));
  const freeHours = total('free');
  const deepHours = total('deep');
  const gap = round2(Math.max(0, freeHours - deepHours));
  const utilisation = freeHours > 0 ? round1((deepHours / freeHours) * 100) : 0;
  const avgSleep = round1(days.reduce((acc, day) => acc + day.sleepHours, 0) / days.length);
  const fragmentation = Math.round(rows.reduce((acc, row) => acc + row.fragmentation, 0) / rows.length);

  const windowTotals = Object.fromEntries(PEAK_WINDOWS.map((w) => [w, 0]));
  for (const row of rows) windowTotals[row.peakWindow] = round2(windowTotals[row.peakWindow] + row.deep);
  const bestWindow = PEAK_WINDOWS.reduce((best, current) =>
    windowTotals[current] > windowTotals[best] ? current : best,
  );

  const capacityTarget = round2(freeHours * UTILISATION_TARGET);
  const recommendedWeekly = round1(Math.min(targetWeeklyDeepHours, capacityTarget));
  const sessionsPerWeek = Math.max(0, Math.round(recommendedWeekly / SESSION_HOURS));
  const thirtyDayProjection = round1((recommendedWeekly * 30) / 7);
  const restDays = rows.filter((row) => row.restDay).length;

  const weekFlags = [];
  if (deepHours < targetWeeklyDeepHours) weekFlags.push('deep work below target');
  if (utilisation < 50) weekFlags.push('most free hours unclaimed');
  if (avgSleep < sleepTarget - 0.5) weekFlags.push('sleep below target');
  if (fragmentation >= 50) weekFlags.push('high fragmentation');
  if (restDays === 0) weekFlags.push('no rest day');
  const screenDays = rows.filter((row) => row.screen > SCREEN_FLAG_HOURS).length;
  if (screenDays > 0) weekFlags.push(`screen above ${SCREEN_FLAG_HOURS}h on ${screenDays} day${screenDays === 1 ? '' : 's'}`);
  const zeroDays = rows.filter((row) => row.deep < 0.5).length;
  if (zeroDays > 0) weekFlags.push(`${zeroDays} day${zeroDays === 1 ? '' : 's'} with no deep work`);
  if (windowTotals[bestWindow] === 0) weekFlags.push('no peak window logged');
  if (gap > 0) weekFlags.push(`unclaimed free time ${gap}h`);

  const plan = [];
  for (const row of rows) {
    if (row.restDay) continue;
    const blocks = Math.min(2, Math.floor(Math.max(0, row.free) / SESSION_HOURS));
    for (let block = 1; block <= blocks; block += 1) {
      plan.push({
        date: row.date,
        weekday: row.weekday,
        block,
        window: bestWindow,
        minutes: SESSION_MINUTES,
        guard: 'phone in another room, one task, shutdown note after',
      });
    }
  }

  const summary = {
    weekOf,
    days: rows.length,
    targetWeeklyDeepHours,
    sleepTarget,
    freeHours,
    deepHours,
    gap,
    utilisation,
    avgSleep,
    fragmentation,
    bestWindow,
    windowTotals,
    capacityTarget,
    recommendedWeekly,
    sessionsPerWeek,
    thirtyDayProjection,
    restDays,
    screenDays,
    zeroDays,
    flags: weekFlags,
  };

  return { rows, plan, summary };
}

export function renderSummary(summary) {
  const lines = [
    `Week of ${summary.weekOf} · target ${summary.targetWeeklyDeepHours}h deep work`,
    `Free hours ${summary.freeHours} · actual deep ${summary.deepHours} (${summary.utilisation}% of free) · gap ${summary.gap}h`,
    `Sleep avg ${summary.avgSleep}h (target ${summary.sleepTarget}) · fragmentation ${summary.fragmentation}/100 · best window ${summary.bestWindow} (${summary.windowTotals[summary.bestWindow]}h logged)`,
    `Recommended ${summary.recommendedWeekly}h/week (${summary.sessionsPerWeek} sessions of 90 min) · 30-day projection ${summary.thirtyDayProjection}h`,
    `Flags: ${summary.flags.length ? summary.flags.join('; ') : 'none'}`,
  ];
  return lines.join('\n');
}

function csvCell(value) {
  return `"${String(value ?? '').replace(/"/g, '""')}"`;
}

function toCsv(headers, rows) {
  return [headers.map(csvCell).join(','), ...rows.map((row) => row.map(csvCell).join(','))].join('\n') + '\n';
}

export function writeOutputs(result, prefix) {
  const dayHeaders = [
    'date',
    'weekday',
    'awake_hours',
    'committed_hours',
    'screen_hours',
    'free_hours',
    'deep_hours',
    'utilisation_pct',
    'fragmentation',
    'peak_window',
    'flags',
  ];
  const dayRows = result.rows.map((row) => [
    row.date,
    row.weekday,
    row.awake,
    row.committed,
    row.screen,
    row.free,
    row.deep,
    row.utilisation,
    row.fragmentation,
    row.peakWindow,
    row.flags.join('; '),
  ]);

  const planHeaders = ['date', 'weekday', 'block', 'window', 'minutes', 'guard'];
  const planRows = result.plan.map((row) => [
    row.date,
    row.weekday,
    row.block,
    row.window,
    row.minutes,
    row.guard,
  ]);

  fs.writeFileSync(`${prefix}.csv`, toCsv(dayHeaders, dayRows));
  fs.writeFileSync(`${prefix}-plan.csv`, toCsv(planHeaders, planRows));
}

function main() {
  const [, , inputPath, prefixArg] = process.argv;
  if (!inputPath) {
    console.error('Usage: node scripts/audit-week.mjs <week.json> [out-prefix]');
    process.exit(1);
  }
  const prefix = prefixArg || path.join(path.dirname(inputPath), 'week-audit');
  const input = JSON.parse(fs.readFileSync(inputPath, 'utf8'));
  const result = analyseWeek(input);
  writeOutputs(result, prefix);
  console.log(renderSummary(result.summary));
  console.log(`Written: ${prefix}.csv`);
  console.log(`Written: ${prefix}-plan.csv`);
}

if (process.argv[1] && path.resolve(process.argv[1]) === fileURLToPath(import.meta.url)) {
  main();
}
