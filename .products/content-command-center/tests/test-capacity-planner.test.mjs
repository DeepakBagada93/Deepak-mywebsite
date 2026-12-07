import { test } from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { planCapacity, toClientsCSV, toTeamCSV } from '../scripts/plan-capacity.mjs';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const root = path.resolve(__dirname, '..');

function loadWorkspace() {
  return JSON.parse(fs.readFileSync(path.join(root, 'examples/sample-workspace.json'), 'utf8'));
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

test('returns one row per client and separates active from paused', () => {
  const { clients, summary } = planCapacity(loadWorkspace());
  assert.equal(clients.length, 6);
  assert.equal(summary.active_clients, 5);
  assert.equal(summary.paused_clients, 1);
  assert.equal(clients.find((row) => row.client === 'Sable Studio').status, 'paused');
});

test('computes capacity and billable hours per person', () => {
  const { people } = planCapacity(loadWorkspace());
  const byName = Object.fromEntries(people.map((row) => [row.person, row]));

  // 22 working days = 4.4 weeks; leave days cost 8 hours each.
  assert.equal(byName.Priya.capacity_hours, 160);
  assert.equal(byName.Priya.billable_hours, 112);
  assert.equal(byName.Arjun.capacity_hours, 176);
  assert.equal(byName.Arjun.billable_hours, 140.8);
  assert.equal(byName.Meera.capacity_hours, 124);
  assert.equal(byName.Meera.billable_hours, 93);
});

test('summarises utilisation, headroom and verdict', () => {
  const { summary } = planCapacity(loadWorkspace());
  assert.equal(summary.team_billable_hours, 345.8);
  assert.equal(summary.demand_hours, 315);
  assert.equal(summary.headroom_hours, 30.8);
  assert.equal(summary.utilisation_pct, 91.1);
  assert.equal(summary.verdict, 'tight');
});

test('computes revenue and blended hourly rate from active clients only', () => {
  const { summary } = planCapacity(loadWorkspace());
  assert.equal(summary.revenue, 365000);
  assert.equal(summary.blended_rate, 1159);
  assert.equal(summary.largest_client, 'Kaya Skincare');
  assert.equal(summary.largest_client_share_pct, 41.1);
});

test('computes revenue per hour and revenue share per client', () => {
  const { clients } = planCapacity(loadWorkspace());
  const kaya = clients.find((row) => row.client === 'Kaya Skincare');
  const tula = clients.find((row) => row.client === 'Tula Tea');
  assert.equal(kaya.revenue_per_hour, 1923);
  assert.equal(kaya.share_pct, 41.1);
  assert.equal(tula.revenue_per_hour, 700);
  assert.equal(tula.share_pct, 9.6);
});

test('flags concentration above 40 percent', () => {
  const { clients } = planCapacity(loadWorkspace());
  const kaya = clients.find((row) => row.client === 'Kaya Skincare');
  assert.match(kaya.flags, /concentration 41\.1%/);
});

test('flags retainers below the hourly floor', () => {
  const { clients } = planCapacity(loadWorkspace());
  const flagged = clients.filter((row) => row.flags.includes('below floor ₹900/h')).map((row) => row.client);
  assert.deepEqual(flagged, ['Loom & Loom', 'Tula Tea']);
});

test('flags payment risk beyond 45 days', () => {
  const { clients } = planCapacity(loadWorkspace());
  const nivaan = clients.find((row) => row.client === 'Nivaan Realty');
  assert.match(nivaan.flags, /payment risk net 60/);
  const brew = clients.find((row) => row.client === 'Brew & Co');
  assert.equal(brew.flags, '');
});

test('excludes paused clients from demand and revenue but still lists them', () => {
  const workspace = loadWorkspace();
  const paused = workspace.clients.find((client) => client.name === 'Sable Studio');
  paused.retainer = 999999;
  paused.hours = 500;
  const { summary, clients } = planCapacity(workspace);
  assert.equal(summary.revenue, 365000);
  assert.equal(summary.demand_hours, 315);
  assert.equal(clients.find((row) => row.client === 'Sable Studio').flags, 'paused');
});

test('computes per-person load and flags over-capacity', () => {
  const { people } = planCapacity(loadWorkspace());
  const byName = Object.fromEntries(people.map((row) => [row.person, row]));
  assert.equal(byName.Priya.assigned_hours, 75);
  assert.equal(byName.Priya.load_pct, 67);
  assert.equal(byName.Arjun.assigned_hours, 115);
  assert.equal(byName.Arjun.load_pct, 81.7);
  assert.equal(byName.Meera.assigned_hours, 125);
  assert.equal(byName.Meera.load_pct, 134.4);
  assert.match(byName.Meera.flags, /over capacity/);
});

test('flags client hours that no allocation covers', () => {
  const workspace = loadWorkspace();
  workspace.allocations = workspace.allocations.filter((row) => row.client !== 'Loom & Loom');
  const { clients, summary } = planCapacity(workspace);
  assert.equal(summary.unallocated_hours, 55);
  assert.match(clients.find((row) => row.client === 'Loom & Loom').flags, /unallocated 55h/);
});

test('answers whether a prospect fits the current headroom', () => {
  const { summary } = planCapacity(loadWorkspace());
  const rasa = summary.prospects.find((row) => row.name === 'Rasa Foods');
  const orbit = summary.prospects.find((row) => row.name === 'Orbit Finance');

  assert.equal(rasa.fits, true);
  assert.equal(rasa.hire_needed, 0);
  assert.match(rasa.note, /fits current headroom/);

  assert.equal(orbit.fits, false);
  assert.equal(orbit.hire_needed, 1);
  assert.match(orbit.note, /needs 1 more person/);
});

test('rejects malformed workspaces with named errors', () => {
  const base = loadWorkspace();

  assert.throws(() => planCapacity({ ...base, month: 'December' }), /month must be YYYY-MM/);
  assert.throws(() => planCapacity({ ...base, people: [] }), /people must be a non-empty array/);
  assert.throws(() => planCapacity({ ...base, clients: [] }), /clients must be a non-empty array/);
  assert.throws(
    () => planCapacity({ ...base, clients: [{ ...base.clients[0], retainer: -1 }] }),
    /retainer must be zero or more/,
  );
  assert.throws(
    () => planCapacity({ ...base, clients: [{ ...base.clients[0], owner: 'Ghost' }] }),
    /owner "Ghost" is not in workspace\.people/,
  );
  assert.throws(
    () => planCapacity({ ...base, allocations: [{ person: 'Priya', client: 'Kaya Skincare', hours: 999 }] }),
    /exceed the contracted 78 hours/,
  );
  assert.throws(() => planCapacity({ ...base, people: [{ ...base.people[0], hoursPerWeek: 0 }] }), /hoursPerWeek/);
});

test('output is deterministic', () => {
  const workspace = loadWorkspace();
  const first = planCapacity(workspace);
  const second = planCapacity(workspace);
  assert.equal(toClientsCSV(first.clients), toClientsCSV(second.clients));
  assert.equal(toTeamCSV(first.people), toTeamCSV(second.people));
  assert.equal(JSON.stringify(first.summary), JSON.stringify(second.summary));
});

test('CSV files have stable headers and consistent widths', () => {
  const { clients, people } = planCapacity(loadWorkspace());

  const clientTable = parseCSV(toClientsCSV(clients));
  assert.deepEqual(clientTable[0], [
    'client',
    'owner',
    'status',
    'retainer',
    'hours',
    'revenue_per_hour',
    'share_pct',
    'deliverables',
    'payment_days',
    'platforms',
    'flags',
  ]);
  assert.equal(clientTable.length, 7);
  clientTable.slice(1).forEach((row, index) => assert.equal(row.length, 11, `client row ${index + 2}`));

  const teamTable = parseCSV(toTeamCSV(people));
  assert.deepEqual(teamTable[0], [
    'person',
    'role',
    'capacity_hours',
    'billable_hours',
    'assigned_hours',
    'load_pct',
    'flags',
  ]);
  assert.equal(teamTable.length, 4);
  teamTable.slice(1).forEach((row, index) => assert.equal(row.length, 7, `team row ${index + 2}`));

  assert.ok(toClientsCSV(clients).endsWith('\n'));
  assert.ok(toTeamCSV(people).endsWith('\n'));
});

test('the generated example files are in sync with the script', () => {
  const { clients, people } = planCapacity(loadWorkspace());
  const clientFile = fs.readFileSync(path.join(root, 'examples/sample-capacity-plan.csv'), 'utf8');
  const teamFile = fs.readFileSync(path.join(root, 'examples/sample-capacity-plan-team.csv'), 'utf8');
  assert.equal(clientFile, toClientsCSV(clients));
  assert.equal(teamFile, toTeamCSV(people));
});
