import test from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { analyseWeek, renderSummary, writeOutputs } from '../scripts/audit-week.mjs';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');

function makeDay(overrides = {}) {
  return {
    date: '2026-12-01',
    sleepHours: 7,
    jobHours: 8,
    meetingsHours: 2,
    commuteHours: 1,
    familyHours: 2,
    choresHours: 1,
    screenHours: 2,
    deepWorkHours: 1.5,
    peakWindow: 'morning',
    restDay: false,
    ...overrides,
  };
}

test('sample-week.json produces expected summary and flags', () => {
  const sample = JSON.parse(fs.readFileSync(path.join(ROOT, 'examples/sample-week.json'), 'utf8'));
  const result = analyseWeek(sample);

  assert.equal(result.rows.length, 7);
  assert.equal(result.summary.weekOf, '2026-12-01');
  assert.equal(result.summary.freeHours, 19);
  assert.equal(result.summary.deepHours, 6);
  assert.equal(result.summary.gap, 13);
  assert.equal(result.summary.utilisation, 31.6);
  assert.equal(result.summary.avgSleep, 6.9);
  assert.equal(result.summary.fragmentation, 37);
  assert.equal(result.summary.bestWindow, 'morning');
  assert.equal(result.summary.recommendedWeekly, 10);
  assert.equal(result.summary.sessionsPerWeek, 7);
  assert.equal(result.summary.thirtyDayProjection, 42.9);
  assert.equal(result.summary.restDays, 1);
  assert.ok(result.summary.flags.includes('deep work below target'));
  assert.ok(result.summary.flags.includes('most free hours unclaimed'));
  assert.ok(result.summary.flags.includes('screen above 3h on 3 days'));
});

test('committed example CSVs match a fresh run byte-for-byte', () => {
  const sample = JSON.parse(fs.readFileSync(path.join(ROOT, 'examples/sample-week.json'), 'utf8'));
  const result = analyseWeek(sample);
  const tmpDir = fs.mkdtempSync(path.join(os.tmpdir(), 'dw-os-'));
  const prefix = path.join(tmpDir, 'out');
  writeOutputs(result, prefix);

  const actualAudit = fs.readFileSync(`${prefix}.csv`, 'utf8');
  const actualPlan = fs.readFileSync(`${prefix}-plan.csv`, 'utf8');
  const committedAudit = fs.readFileSync(path.join(ROOT, 'examples/sample-week-audit.csv'), 'utf8');
  const committedPlan = fs.readFileSync(path.join(ROOT, 'examples/sample-week-audit-plan.csv'), 'utf8');

  assert.equal(actualAudit, committedAudit);
  assert.equal(actualPlan, committedPlan);
  fs.rmSync(tmpDir, { recursive: true, force: true });
});

test('output is deterministic and CSV headers stay stable', () => {
  const input = {
    weekOf: '2026-12-07',
    targetWeeklyDeepHours: 8,
    sleepTargetHours: 7,
    days: [makeDay({ date: '2026-12-08' }), makeDay({ date: '2026-12-07', peakWindow: 'evening', deepWorkHours: 2 })],
  };

  const first = analyseWeek(input);
  const second = analyseWeek(input);
  assert.deepEqual(first, second);
  assert.equal(first.rows[0].date, '2026-12-07');
  assert.equal(first.summary.bestWindow, 'evening');

  const tmpDir = fs.mkdtempSync(path.join(os.tmpdir(), 'dw-det-'));
  writeOutputs(first, path.join(tmpDir, 'w'));
  const csvHeader = fs.readFileSync(path.join(tmpDir, 'w.csv'), 'utf8').split('\n')[0];
  const planHeader = fs.readFileSync(path.join(tmpDir, 'w-plan.csv'), 'utf8').split('\n')[0];

  assert.equal(
    csvHeader,
    '"date","weekday","awake_hours","committed_hours","screen_hours","free_hours","deep_hours","utilisation_pct","fragmentation","peak_window","flags"',
  );
  assert.equal(planHeader, '"date","weekday","block","window","minutes","guard"');
  fs.rmSync(tmpDir, { recursive: true, force: true });
});

test('rest days receive zero scheduled blocks and missing rest day is flagged', () => {
  const withRest = analyseWeek({
    weekOf: '2026-12-01',
    days: [
      makeDay({ date: '2026-12-01', screenHours: 0, jobHours: 4, restDay: false }),
      makeDay({ date: '2026-12-02', screenHours: 0, jobHours: 0, meetingsHours: 0, restDay: true }),
    ],
  });
  assert.equal(withRest.plan.filter((b) => b.date === '2026-12-02').length, 0);
  assert.equal(withRest.plan.filter((b) => b.date === '2026-12-01').length, 2);
  assert.ok(!withRest.summary.flags.includes('no rest day'));

  const withoutRest = analyseWeek({
    weekOf: '2026-12-01',
    days: [makeDay({ date: '2026-12-01', restDay: false })],
  });
  assert.ok(withoutRest.summary.flags.includes('no rest day'));
});

test('daily flags trigger at exact thresholds', () => {
  const result = analyseWeek({
    weekOf: '2026-12-01',
    sleepTargetHours: 7,
    days: [
      makeDay({
        date: '2026-12-01',
        sleepHours: 6.4,
        jobHours: 10,
        meetingsHours: 5,
        commuteHours: 2,
        familyHours: 3,
        choresHours: 2,
        screenHours: 3.5,
        deepWorkHours: 0,
      }),
    ],
  });
  const flags = result.rows[0].flags;
  assert.ok(flags.includes('sleep 6.4h'));
  assert.ok(flags.includes('meeting-heavy'));
  assert.ok(flags.includes('screen 3.5h'));
  assert.ok(flags.includes('overcommitted'));
});

test('recommendedWeekly is capped by 60% of free hours', () => {
  const result = analyseWeek({
    weekOf: '2026-12-01',
    targetWeeklyDeepHours: 20,
    days: [makeDay({ date: '2026-12-01', sleepHours: 7, jobHours: 8, commuteHours: 2, familyHours: 2, choresHours: 1, screenHours: 2 })],
  });
  // awake 17, committed 13, screen 2 -> free 2.0 -> 60% = 1.2h
  assert.equal(result.summary.freeHours, 2);
  assert.equal(result.summary.capacityTarget, 1.2);
  assert.equal(result.summary.recommendedWeekly, 1.2);
});

test('renderSummary includes key metrics and flags', () => {
  const sample = JSON.parse(fs.readFileSync(path.join(ROOT, 'examples/sample-week.json'), 'utf8'));
  const { summary } = analyseWeek(sample);
  const text = renderSummary(summary);
  assert.match(text, /Week of 2026-12-01/);
  assert.match(text, /Free hours 19/);
  assert.match(text, /Recommended 10h\/week \(7 sessions of 90 min\)/);
});

test('invalid inputs throw descriptive errors', () => {
  assert.throws(() => analyseWeek({ weekOf: 'bad-date', days: [makeDay()] }), /YYYY-MM-DD/);
  assert.throws(
    () => analyseWeek({ weekOf: '2026-12-01', days: [makeDay(), makeDay()] }),
    /duplicate date/,
  );
  assert.throws(
    () => analyseWeek({ weekOf: '2026-12-01', days: [makeDay({ sleepHours: 8, jobHours: 15, commuteHours: 2 })] }),
    /exceed awake hours/,
  );
  assert.throws(
    () => analyseWeek({ weekOf: '2026-12-01', days: [makeDay({ jobHours: 4, meetingsHours: 5 })] }),
    /meetingsHours cannot exceed jobHours/,
  );
  assert.throws(
    () => analyseWeek({ weekOf: '2026-12-01', days: [makeDay({ peakWindow: 'dawn' })] }),
    /peakWindow must be one of/,
  );
  assert.throws(() => analyseWeek({ weekOf: '2026-12-01', days: [] }), /1 to 14 entries/);
});

test('audit-week.mjs makes no network calls and has no external dependencies', () => {
  const src = fs.readFileSync(path.join(ROOT, 'scripts/audit-week.mjs'), 'utf8');
  assert.doesNotMatch(src, /\bfetch\s*\(|node:http|node:https/);
  const imports = [...src.matchAll(/from\s+['"]([^'"]+)['"]/g)].map((m) => m[1]);
  for (const mod of imports) {
    assert.ok(mod.startsWith('node:'), `Unexpected non-builtin import: ${mod}`);
  }
});
