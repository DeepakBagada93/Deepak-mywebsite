#!/usr/bin/env node
/**
 * Content Engine OS — deterministic 90-day calendar generator.
 * No dependencies, no network, no API keys.
 *
 * Usage:
 *   node scripts/generate-calendar.mjs <brief.json> [out.csv]
 */

import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const DAY_MS = 86_400_000;

/** Posting weekdays per cadence (0 = Sunday). */
const CADENCE_PATTERNS = {
  1: [3],
  2: [2, 4],
  3: [1, 3, 5],
  4: [1, 2, 4, 6],
  5: [1, 2, 3, 4, 5],
  6: [1, 2, 3, 4, 5, 6],
  7: [0, 1, 2, 3, 4, 5, 6],
};

/** Fixed-date overlays only. Lunar festivals must be verified by the buyer. */
const FIXED_OVERLAYS = {
  '01-01': 'New Year / planning season',
  '01-26': 'Republic Day',
  '02-14': "Valentine's Day",
  '03-08': "International Women's Day",
  '03-31': 'Financial year end',
  '04-01': 'New financial year',
  '08-15': 'Independence Day',
  '10-02': 'Gandhi Jayanti',
  '12-25': 'Christmas',
};

const MONTH_WINDOWS = {
  1: 'Job-switch and upskilling season',
  2: 'Board exam season begins',
  3: 'FY-end, appraisals and exams',
  4: 'Placement and internship prep',
  5: 'Summer internship season',
  6: 'Admissions window',
  7: 'Monsoon retainer season',
  8: 'Placement season begins',
  9: 'Festive prep begins',
  10: 'Diwali and festive commerce',
  11: 'Wedding season begins',
  12: 'Wedding season and year-end review',
};

const DEFAULT_FORMATS = {
  'Instagram Reels': ['Reel 30s', 'Reel 45s', 'Carousel 7-slide'],
  Instagram: ['Reel 30s', 'Carousel 7-slide', 'Story set 3'],
  'YouTube Shorts': ['Short 45s'],
  LinkedIn: ['Text post', 'Carousel PDF', 'Story post'],
  X: ['Thread 7 posts'],
  WhatsApp: ['Broadcast'],
  Newsletter: ['Email issue'],
};

const CTA_BY_GOAL = {
  reach: 'Save this and send it to one person who needs it.',
  leads: 'DM the word SYSTEM for the calendar.',
  sales: 'Link in bio — the full system is ₹2,999.',
  authority: 'Follow for the next teardown.',
};

const TITLE_TEMPLATES = {
  teach: (topic) => `${topic} — the 3-step version`,
  prove: (topic) => `${topic}: what actually happened`,
  story: (topic) => `${topic} (the part I don't post about)`,
};

const DEFAULT_HOOKS = {
  teach: (topic) => `Most people get ${topic} wrong in the first 10 seconds.`,
  prove: (topic) => `I tested ${topic}. The number surprised me.`,
  story: (topic) => `${topic} cost me more than the invoice showed.`,
};

function assert(condition, message) {
  if (!condition) throw new Error(message);
}

function parseISODate(value) {
  assert(/^\d{4}-\d{2}-\d{2}$/.test(value), `startDate must be YYYY-MM-DD, got "${value}"`);
  const [y, m, d] = value.split('-').map(Number);
  const date = new Date(Date.UTC(y, m - 1, d));
  assert(
    date.getUTCFullYear() === y && date.getUTCMonth() === m - 1 && date.getUTCDate() === d,
    `Invalid date "${value}"`,
  );
  return date;
}

function iso(date) {
  return date.toISOString().slice(0, 10);
}

function normalizePillars(pillars) {
  assert(Array.isArray(pillars) && pillars.length === 3, 'brief.pillars must contain exactly 3 pillars');
  const total = pillars.reduce((sum, p) => sum + Number(p.weight), 0);
  assert(Math.abs(total - 100) < 0.001, `pillar weights must total 100, got ${total}`);
  return pillars.map((p) => ({
    name: String(p.name),
    weight: Number(p.weight),
    key: String(p.name).toLowerCase(),
  }));
}

/** Smooth weighted round-robin: spreads pillars in proportion to their weights. */
function pillarSequence(pillars, length) {
  const current = pillars.map(() => 0);
  const total = pillars.reduce((sum, p) => sum + p.weight, 0);
  const out = [];
  for (let i = 0; i < length; i += 1) {
    let best = 0;
    pillars.forEach((p, index) => {
      current[index] += p.weight;
      if (current[index] > current[best]) best = index;
    });
    current[best] -= total;
    out.push(pillars[best]);
  }
  return out;
}

/**
 * Break any run of three identical pillars without changing the total counts.
 * Weighted scheduling can cluster when the cadence changes mid-calendar.
 */
function breakRuns(sequence) {
  const out = sequence.slice();
  const nameOf = (p) => p.name;
  for (let pass = 0; pass < 10; pass += 1) {
    let changed = false;
    for (let i = 2; i < out.length; i += 1) {
      if (nameOf(out[i]) !== nameOf(out[i - 1]) || nameOf(out[i]) !== nameOf(out[i - 2])) continue;
      let j = i + 1;
      while (j < out.length && nameOf(out[j]) === nameOf(out[i])) j += 1;
      if (j < out.length) {
        [out[i], out[j]] = [out[j], out[i]];
        changed = true;
      } else {
        let k = i - 3;
        while (k >= 0 && nameOf(out[k]) === nameOf(out[i])) k -= 1;
        if (k >= 0) {
          [out[i], out[k]] = [out[k], out[i]];
          changed = true;
        }
      }
    }
    if (!changed) break;
  }
  return out;
}

function pickFormat(brief, platform, slot) {
  if (Array.isArray(brief.formats) && brief.formats.length) {
    return brief.formats[slot % brief.formats.length];
  }
  const list = DEFAULT_FORMATS[platform];
  assert(list, `No default formats for platform "${platform}". Add a "formats" array to the brief.`);
  return list[slot % list.length];
}

export function generateCalendar(brief) {
  assert(brief && typeof brief === 'object', 'brief must be an object');
  assert(brief.niche, 'brief.niche is required');
  assert(Array.isArray(brief.platforms) && brief.platforms.length > 0, 'brief.platforms must be a non-empty array');

  const days = Number(brief.days ?? 90);
  assert(Number.isInteger(days) && days > 0 && days <= 366, 'brief.days must be an integer between 1 and 366');

  const cadence = Number(brief.cadence ?? 5);
  assert(CADENCE_PATTERNS[cadence], 'brief.cadence must be an integer from 1 to 7');

  const cadenceUpgrade = Number(brief.cadenceUpgrade ?? cadence);
  assert(CADENCE_PATTERNS[cadenceUpgrade], 'brief.cadenceUpgrade must be an integer from 1 to 7');
  const upgradeAfter = Number(brief.upgradeAfter ?? days + 1);

  const start = parseISODate(brief.startDate ?? '2026-12-08');
  const pillars = normalizePillars(brief.pillars);
  const topics = Array.isArray(brief.topics) && brief.topics.length ? brief.topics : [brief.niche];
  const goal = CTA_BY_GOAL[brief.goal] ? brief.goal : 'reach';
  const language = brief.language ?? 'English';

  // Pass 1 — schedule the days.
  const plan = [];
  for (let i = 0; i < days; i += 1) {
    const date = new Date(start.getTime() + i * DAY_MS);
    const weekday = date.getUTCDay();
    const activeCadence = i >= upgradeAfter ? cadenceUpgrade : cadence;
    const postingDays = CADENCE_PATTERNS[activeCadence];
    const isPublish = postingDays.includes(weekday);
    const batchDay = (Math.min(...postingDays) + 6) % 7;
    const isBatch = !isPublish && weekday === batchDay && postingDays.length < 7;

    const monthKey = String(date.getUTCMonth() + 1).padStart(2, '0');
    const dayKey = `${monthKey}-${String(date.getUTCDate()).padStart(2, '0')}`;
    const fixed = FIXED_OVERLAYS[dayKey];

    plan.push({
      date: iso(date),
      weekday: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'][weekday],
      week: Math.floor(i / 7) + 1,
      status: isPublish ? 'publish' : isBatch ? 'batch' : 'rest',
      overlay: brief.overlays === false ? '' : fixed || MONTH_WINDOWS[date.getUTCMonth() + 1] || '',
      language,
    });
  }

  // Pass 2 — assign pillars across publish slots only, then break runs.
  const publishRows = plan.map((day, index) => (day.status === 'publish' ? index : -1)).filter((index) => index >= 0);
  const sequence = breakRuns(pillarSequence(pillars, publishRows.length));
  publishRows.forEach((rowIndex, slot) => {
    plan[rowIndex].pillar = sequence[slot];
  });

  // Pass 3 — write titles, hooks, formats and CTAs.
  const slotByRow = new Map(publishRows.map((rowIndex, slot) => [rowIndex, slot]));
  const rows = plan.map((day, index) => {
    if (day.status !== 'publish') {
      return { ...day, pillar: '', platform: '', format: '', title: '', hook: '', cta: '' };
    }
    const slot = slotByRow.get(index);
    const pillar = day.pillar;
    const topic = topics[slot % topics.length];
    const platform = brief.platforms[slot % brief.platforms.length];
    return {
      ...day,
      pillar: pillar.name,
      platform,
      format: pickFormat(brief, platform, slot),
      title: TITLE_TEMPLATES[pillar.key]?.(topic) ?? `${topic}`,
      hook: brief.hooks?.[slot % (brief.hooks.length || 1)] ?? DEFAULT_HOOKS[pillar.key]?.(topic) ?? `${topic}`,
      cta: CTA_BY_GOAL[goal],
    };
  });

  return { rows, meta: { niche: brief.niche, days, cadence, goal, startDate: iso(start), publishCount: publishRows.length } };
}

function escapeCell(value) {
  const text = String(value ?? '');
  return `"${text.replaceAll('"', '""')}"`;
}

export function toCSV(rows) {
  const headers = ['date', 'weekday', 'week', 'status', 'pillar', 'platform', 'format', 'title', 'hook', 'cta', 'overlay', 'language'];
  const lines = [headers.join(',')];
  rows.forEach((row) => lines.push(headers.map((key) => escapeCell(row[key])).join(',')));
  return `${lines.join('\n')}\n`;
}

function main() {
  const [briefPath, outPath = 'calendar.csv'] = process.argv.slice(2);
  if (!briefPath) {
    console.error('Usage: node scripts/generate-calendar.mjs <brief.json> [out.csv]');
    process.exit(1);
  }
  const brief = JSON.parse(fs.readFileSync(path.resolve(briefPath), 'utf8'));
  const { rows, meta } = generateCalendar(brief);
  fs.writeFileSync(path.resolve(outPath), toCSV(rows), 'utf8');
  const publishes = rows.filter((row) => row.status === 'publish').length;
  console.log(`Generated ${rows.length} days, ${publishes} publish slots → ${outPath}`);
  console.log(`Niche: ${meta.niche} · Cadence: ${meta.cadence}/week · Goal: ${meta.goal}`);
}

if (process.argv[1] && path.resolve(process.argv[1]) === path.resolve(fileURLToPath(import.meta.url))) {
  main();
}
