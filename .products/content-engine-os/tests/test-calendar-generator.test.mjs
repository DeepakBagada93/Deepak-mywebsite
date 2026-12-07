import { test } from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { generateCalendar, toCSV } from '../scripts/generate-calendar.mjs';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const root = path.resolve(__dirname, '..');

function loadBrief() {
  return JSON.parse(fs.readFileSync(path.join(root, 'examples/sample-brief.json'), 'utf8'));
}

function parseCSV(csv) {
  return csv
    .trim()
    .split('\n')
    .map((line) => {
      const cells = [];
      let cell = '';
      let quoted = false;
      for (let i = 0; i < line.length; i += 1) {
        const char = line[i];
        if (quoted) {
          if (char === '"') {
            if (line[i + 1] === '"') {
              cell += '"';
              i += 1;
            } else {
              quoted = false;
            }
          } else {
            cell += char;
          }
        } else if (char === '"') {
          quoted = true;
        } else if (char === ',') {
          cells.push(cell);
          cell = '';
        } else {
          cell += char;
        }
      }
      cells.push(cell);
      return cells;
    });
}

test('generates exactly 90 sequential days', () => {
  const { rows } = generateCalendar(loadBrief());
  assert.equal(rows.length, 90);
  const dates = rows.map((row) => new Date(`${row.date}T00:00:00Z`).getTime());
  for (let i = 1; i < dates.length; i += 1) {
    assert.equal(dates[i] - dates[i - 1], 86_400_000, `date gap at row ${i}`);
  }
  assert.equal(new Set(rows.map((row) => row.date)).size, 90);
});

test('publishing respects the cadence, including the mid-calendar upgrade', () => {
  const brief = loadBrief();
  const { rows } = generateCalendar(brief);
  for (let week = 1; week <= 13; week += 1) {
    const weekly = rows.filter((row) => row.week === week && row.status === 'publish').length;
    const active = (week - 1) * 7 >= brief.upgradeAfter ? brief.cadenceUpgrade : brief.cadence;
    assert.ok(weekly <= active, `week ${week} published ${weekly}, cap ${active}`);
    assert.ok(weekly >= active - 1, `week ${week} published ${weekly}, expected about ${active}`);
  }
});

test('pillar mix follows the declared weights', () => {
  const { rows } = generateCalendar(loadBrief());
  const published = rows.filter((row) => row.status === 'publish');
  const counts = published.reduce((acc, row) => {
    acc[row.pillar] = (acc[row.pillar] || 0) + 1;
    return acc;
  }, {});
  const total = published.length;
  for (const share of [['Teach', 0.4], ['Prove', 0.35], ['Story', 0.25]]) {
    const [name, expected] = share;
    const actual = (counts[name] || 0) / total;
    assert.ok(Math.abs(actual - expected) < 0.08, `${name} share ${actual.toFixed(2)} vs ${expected}`);
  }
});

test('never repeats the same pillar three times in a row', () => {
  const { rows } = generateCalendar(loadBrief());
  const pillars = rows.filter((row) => row.status === 'publish').map((row) => row.pillar);
  for (let i = 2; i < pillars.length; i += 1) {
    const triple = pillars[i] === pillars[i - 1] && pillars[i] === pillars[i - 2];
    assert.equal(triple, false, `three ${pillars[i]} in a row at index ${i}`);
  }
});

test('platforms rotate in the order declared in the brief', () => {
  const brief = loadBrief();
  const { rows } = generateCalendar(brief);
  const platforms = rows.filter((row) => row.status === 'publish').map((row) => row.platform);
  platforms.forEach((platform, index) => {
    assert.equal(platform, brief.platforms[index % brief.platforms.length]);
  });
});

test('fixed-date overlays are tagged and lunar dates are not invented', () => {
  const { rows } = generateCalendar(loadBrief());
  const jan1 = rows.find((row) => row.date === '2027-01-01');
  const jan26 = rows.find((row) => row.date === '2027-01-26');
  assert.equal(jan1.overlay, 'New Year / planning season');
  assert.equal(jan26.overlay, 'Republic Day');
  assert.ok(!rows.some((row) => /diwali|holi|eid|navratri/i.test(row.overlay)));
});

test('rest and batch rows carry no content fields', () => {
  const { rows } = generateCalendar(loadBrief());
  rows
    .filter((row) => row.status !== 'publish')
    .forEach((row) => {
      assert.equal(row.title, '');
      assert.equal(row.hook, '');
      assert.equal(row.pillar, '');
      assert.equal(row.platform, '');
      assert.equal(row.cta, '');
    });
});

test('output is deterministic', () => {
  const brief = loadBrief();
  const first = toCSV(generateCalendar(brief).rows);
  const second = toCSV(generateCalendar(brief).rows);
  assert.equal(first, second);
});

test('CSV has a stable header and valid row widths', () => {
  const csv = toCSV(generateCalendar(loadBrief()).rows);
  const table = parseCSV(csv);
  assert.deepEqual(table[0], ['date', 'weekday', 'week', 'status', 'pillar', 'platform', 'format', 'title', 'hook', 'cta', 'overlay', 'language']);
  assert.equal(table.length, 91);
  table.slice(1).forEach((row, index) => {
    assert.equal(row.length, 12, `row ${index + 2} has ${row.length} cells`);
  });
  assert.ok(csv.endsWith('\n'));
});

test('rejects pillar weights that do not total 100', () => {
  const brief = loadBrief();
  brief.pillars = [
    { name: 'Teach', weight: 50 },
    { name: 'Prove', weight: 50 },
    { name: 'Story', weight: 20 },
  ];
  assert.throws(() => generateCalendar(brief), /total 100/);
});

test('rejects a cadence outside 1-7', () => {
  const brief = loadBrief();
  brief.cadence = 9;
  assert.throws(() => generateCalendar(brief), /cadence/);
});
